<?php

namespace App\Services;

use App\Events\ChatAccessRevoked;
use App\Events\ChatMessageSent;
use App\Models\ChatConversation;
use App\Models\ChatConversationMember;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ChatMessagingService
{
    public function unreadCountFor(User $user): int
    {
        return (int) DB::table('chat_conversation_members as members')
            ->join('chat_messages as messages', function (JoinClause $join): void {
                $join->on('messages.conversation_id', '=', 'members.conversation_id')
                    ->whereRaw('messages.id > COALESCE(members.last_read_message_id, 0)');
            })
            ->where('members.user_id', $user->id)
            ->where('messages.sender_id', '<>', $user->id)
            ->where(function (QueryBuilder $query): void {
                $query->where(function (QueryBuilder $query): void {
                    $query->whereNotNull('members.last_read_message_id')
                        ->whereColumn('messages.id', '>', 'members.last_read_message_id');
                })->orWhere(function (QueryBuilder $query): void {
                    $query->whereNull('members.last_read_message_id')
                        ->where(fn (QueryBuilder $query) => $query->whereNull('members.last_read_at')
                            ->orWhereColumn('messages.created_at', '>', 'members.last_read_at'));
                });
            })
            ->count();
    }

    /** @return Collection<int, ChatConversation> */
    public function conversationsFor(User $user): Collection
    {
        return ChatConversation::query()
            ->whereHas('members', fn (Builder $members) => $members->whereKey($user->id))
            ->with([
                'members:id,name,role',
                'latestMessage.sender:id,name',
            ])
            ->withCount(['messages as unread_count' => fn (Builder $messages) => $messages
                ->where('sender_id', '<>', $user->id)
                ->whereRaw(
                    'chat_messages.id > COALESCE((SELECT last_read_message_id FROM chat_conversation_members WHERE conversation_id = chat_messages.conversation_id AND user_id = ?), 0)',
                    [$user->id],
                )
                ->whereRaw(
                    '((SELECT last_read_message_id FROM chat_conversation_members WHERE conversation_id = chat_messages.conversation_id AND user_id = ?) IS NOT NULL OR chat_messages.created_at > COALESCE((SELECT last_read_at FROM chat_conversation_members WHERE conversation_id = chat_messages.conversation_id AND user_id = ?), ?))',
                    [$user->id, $user->id, '1970-01-01 00:00:00'],
                )])
            ->orderByDesc('updated_at')
            ->get();
    }

    /** @return LengthAwarePaginator<int, ChatMessage> */
    public function messages(ChatConversation $conversation): LengthAwarePaginator
    {
        $messages = $conversation->messages()
            ->with('sender:id,name')
            ->orderByDesc('id')
            ->paginate(50, ['*'], 'messagesPage');

        $messages->setCollection($messages->getCollection()->reverse()->values());

        return $messages;
    }

    /** @param array<string, mixed> $data */
    public function createConversation(User $actor, array $data): ChatConversation
    {
        if ($data['type'] === 'direct') {
            $recipientId = (int) $data['recipient_user_id'];
            $userIds = [(int) $actor->id, $recipientId];
            sort($userIds);
            $directKey = implode(':', $userIds);

            return DB::transaction(function () use ($actor, $userIds, $directKey): ChatConversation {
                $activeUserIds = User::query()->whereKey($userIds)->where('is_active', true)
                    ->orderBy('id')->lockForUpdate()->pluck('id')->map(fn ($id): int => (int) $id)->all();

                if (count($activeUserIds) !== 2) {
                    throw ValidationException::withMessages(['recipient_user_id' => 'Both participants must have active accounts.']);
                }

                $conversation = ChatConversation::query()->firstOrCreate(
                    ['direct_key' => $directKey],
                    ['type' => 'direct', 'created_by' => $actor->id],
                );

                foreach ($userIds as $userId) {
                    $conversation->membershipRows()->firstOrCreate(
                        ['user_id' => $userId],
                        ['joined_at' => now()],
                    );
                }

                return $conversation;
            });
        }

        $memberIds = collect($data['member_ids'])->map(fn ($id): int => (int) $id)->unique()->values();

        if ($memberIds->contains((int) $actor->id)) {
            throw ValidationException::withMessages(['member_ids' => 'Select other active users to add to the group.']);
        }

        return DB::transaction(function () use ($actor, $data, $memberIds): ChatConversation {
            $requiredUserIds = $memberIds->concat([(int) $actor->id])->unique()->values()->all();
            $activeUserCount = User::query()->whereKey($requiredUserIds)->where('is_active', true)
                ->orderBy('id')->lockForUpdate()->pluck('id')->count();

            if ($activeUserCount !== count($requiredUserIds)) {
                throw ValidationException::withMessages(['member_ids' => 'All group members must have active accounts.']);
            }

            $conversation = ChatConversation::query()->create([
                'type' => 'group',
                'title' => trim($data['title']),
                'created_by' => $actor->id,
            ]);
            $conversation->membershipRows()->create(['user_id' => $actor->id, 'joined_at' => now()]);

            foreach ($memberIds as $memberId) {
                $conversation->membershipRows()->create(['user_id' => $memberId, 'joined_at' => now()]);
            }

            return $conversation;
        });
    }

    public function send(User $sender, ChatConversation $conversation, string $body): ChatMessage
    {
        $message = DB::transaction(function () use ($sender, $conversation, $body): ChatMessage {
            $lockedConversation = ChatConversation::query()->lockForUpdate()->findOrFail($conversation->id);
            $membership = $lockedConversation->membershipRows()->where('user_id', $sender->id)->lockForUpdate()->first();
            $activeSender = User::query()->whereKey($sender->id)->lockForUpdate()->value('is_active');

            if (! $membership || ! $activeSender) {
                throw ValidationException::withMessages(['conversation' => 'You no longer have access to this conversation.']);
            }

            $message = $lockedConversation->messages()->create([
                'sender_id' => $sender->id,
                'body' => trim($body),
            ]);
            $membership->update(['last_read_message_id' => $message->id, 'last_read_at' => $message->created_at]);
            $lockedConversation->touch();

            return $message->load('sender:id,name');
        });

        try {
            broadcast(new ChatMessageSent($message));
        } catch (\Throwable $exception) {
            Log::warning('Chat message was saved but could not be broadcast.', [
                'message_id' => $message->id,
                'conversation_id' => $message->conversation_id,
                'exception' => $exception::class,
            ]);
        }

        return $message;
    }

    public function markRead(User $user, ChatConversation $conversation, ChatMessage $message): void
    {
        ChatConversationMember::query()
            ->where('conversation_id', $conversation->id)
            ->where('user_id', $user->id)
            ->where(fn (Builder $query) => $query->whereNull('last_read_message_id')->orWhere('last_read_message_id', '<', $message->id))
            ->update(['last_read_message_id' => $message->id, 'last_read_at' => $message->created_at, 'updated_at' => now()]);
    }

    public function addMember(ChatConversation $conversation, User $member): void
    {
        DB::transaction(function () use ($conversation, $member): void {
            $conversation = ChatConversation::query()->lockForUpdate()->findOrFail($conversation->id);
            $activeMember = User::query()->whereKey($member->id)->where('is_active', true)->lockForUpdate()->first(['id']) !== null;

            if (! $activeMember) {
                throw ValidationException::withMessages(['user_id' => 'The selected user does not have an active account.']);
            }

            if ($conversation->membershipRows()->where('user_id', $member->id)->exists()) {
                return;
            }

            if ($conversation->membershipRows()->count() >= 50) {
                throw ValidationException::withMessages(['user_id' => 'Groups can have up to 50 active members.']);
            }

            $latestMessage = $conversation->messages()->latest('id')->first(['id', 'created_at']);
            $conversation->membershipRows()->create([
                'user_id' => $member->id,
                'last_read_message_id' => $latestMessage?->id,
                'last_read_at' => $latestMessage?->created_at,
                'joined_at' => now(),
            ]);
        });
    }

    public function removeMember(ChatConversation $conversation, User $member): void
    {
        if ((int) $conversation->created_by === (int) $member->id) {
            throw ValidationException::withMessages(['user_id' => 'The group creator must remain a member.']);
        }

        $removed = DB::transaction(function () use ($conversation, $member): bool {
            $conversation = ChatConversation::query()->lockForUpdate()->findOrFail($conversation->id);

            $deleted = $conversation->membershipRows()->where('user_id', $member->id)->delete();

            if ($deleted === 0) {
                throw (new ModelNotFoundException)->setModel(ChatConversationMember::class);
            }

            return true;
        });

        if ($removed) {
            try {
                broadcast(new ChatAccessRevoked($member->id, $conversation->id));
            } catch (\Throwable $exception) {
                Log::warning('Chat membership was removed but its live access notice could not be broadcast.', [
                    'conversation_id' => $conversation->id,
                    'user_id' => $member->id,
                    'exception' => $exception::class,
                ]);
            }
        }
    }
}
