<?php

namespace App\Http\Controllers;

use App\Http\Requests\Chat\MarkConversationReadRequest;
use App\Http\Requests\Chat\StoreChatMessageRequest;
use App\Http\Requests\Chat\StoreConversationMemberRequest;
use App\Http\Requests\Chat\StoreConversationRequest;
use App\Models\ChatConversation;
use App\Models\ChatMessageAttachment;
use App\Models\ChatMessage;
use App\Models\User;
use App\Services\ChatMessagingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatController extends Controller
{
    public function index(Request $request, ChatMessagingService $chat): View
    {
        Gate::authorize('viewAny', ChatConversation::class);
        $user = $request->user();
        $conversations = $chat->conversationsFor($user);
        $availableUsers = User::query()->where('is_active', true)->where('id', '<>', $user->id)->orderBy('name')->get(['id', 'name', 'role']);

        return view('chat.index', compact('conversations', 'availableUsers'));
    }

    public function show(Request $request, ChatConversation $conversation, ChatMessagingService $chat): View
    {
        Gate::authorize('view', $conversation);

        $user = $request->user();
        $conversation->load(['members:id,name,role', 'creator:id,name']);
        $messages = $chat->messages($conversation, $user);
        $unreadDividerMessageId = $messages->getCollection()
            ->first(fn (ChatMessage $message) => (bool) $message->is_unread)?->id;

        if ($messages->currentPage() === 1 && $messages->isNotEmpty()) {
            $chat->markRead($user, $conversation, $messages->last());
        }

        $conversations = $chat->conversationsFor($user);
        $availableUsers = User::query()->where('is_active', true)->where('id', '<>', $user->id)->orderBy('name')->get(['id', 'name', 'role']);
        $canManageMembers = Gate::allows('manageMembers', $conversation);

        return view('chat.index', compact('conversations', 'availableUsers', 'conversation', 'messages', 'canManageMembers', 'unreadDividerMessageId'));
    }

    public function storeConversation(StoreConversationRequest $request, ChatMessagingService $chat): RedirectResponse
    {
        Gate::authorize('create', ChatConversation::class);
        $conversation = $chat->createConversation($request->user(), $request->validated());

        return redirect()->route('chat.show', $conversation);
    }

    public function destroy(Request $request, ChatConversation $conversation, ChatMessagingService $chat): RedirectResponse
    {
        Gate::authorize('delete', $conversation);
        $chat->deleteConversation($request->user(), $conversation);

        return redirect()->route('chat.index')->with('status', 'Conversation deleted for all participants.');
    }

    public function leaveGroup(Request $request, ChatConversation $conversation, ChatMessagingService $chat): RedirectResponse
    {
        Gate::authorize('leaveGroup', $conversation);
        $chat->leaveGroup($request->user(), $conversation);

        return redirect()->route('chat.index')->with('status', 'You left the group.');
    }

    public function storeMessage(StoreChatMessageRequest $request, ChatConversation $conversation, ChatMessagingService $chat): JsonResponse|RedirectResponse
    {
        Gate::authorize('send', $conversation);
        $message = $chat->send(
            $request->user(),
            $conversation,
            $request->validated('body'),
            (array) $request->validated('attachments', []),
        );
        $messageData = [
            'id' => $message->id,
            'conversation_id' => $conversation->id,
            'sender_id' => $message->sender_id,
            'sender_name' => $message->sender?->name,
            'body' => $message->body,
            'created_at' => $message->created_at?->toIso8601String(),
            'time_label' => $message->created_at?->format('g:i A'),
            'attachments' => $message->attachments->map(fn (ChatMessageAttachment $attachment): array => [
                'id' => $attachment->id,
                'name' => $attachment->original_name,
                'size' => $attachment->size,
                'download_url' => route('chat.attachments.download', [$conversation, $message, $attachment]),
            ])->values(),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $messageData,
                'unread_count' => $chat->unreadCountFor($request->user()),
            ], 201);
        }

        return redirect()->route('chat.show', $conversation);
    }

    public function downloadAttachment(
        ChatConversation $conversation,
        ChatMessage $message,
        ChatMessageAttachment $attachment,
    ): StreamedResponse {
        Gate::authorize('view', $conversation);
        abort_unless(
            (int) $message->conversation_id === (int) $conversation->id
                && (int) $attachment->chat_message_id === (int) $message->id,
            404,
        );

        return Storage::disk('local')->download($attachment->path, $attachment->original_name, [
            'Content-Type' => $attachment->mime_type,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function markRead(MarkConversationReadRequest $request, ChatConversation $conversation, ChatMessagingService $chat): JsonResponse
    {
        Gate::authorize('view', $conversation);
        $message = ChatMessage::query()->findOrFail($request->validated('message_id'));
        $chat->markRead($request->user(), $conversation, $message);

        return response()->json([
            'read' => true,
            'unread_count' => $chat->unreadCountFor($request->user()),
        ]);
    }

    public function addMember(StoreConversationMemberRequest $request, ChatConversation $conversation, ChatMessagingService $chat): RedirectResponse
    {
        Gate::authorize('manageMembers', $conversation);
        $member = User::query()->where('is_active', true)->findOrFail($request->validated('user_id'));
        $chat->addMember($conversation, $member);

        return redirect()->route('chat.show', $conversation)->with('status', 'Member added to the group.');
    }

    public function removeMember(Request $request, ChatConversation $conversation, User $member, ChatMessagingService $chat): RedirectResponse
    {
        Gate::authorize('manageMembers', $conversation);
        $chat->removeMember($conversation, $member);

        return redirect()->route('chat.show', $conversation)->with('status', 'Member removed from the group.');
    }
}
