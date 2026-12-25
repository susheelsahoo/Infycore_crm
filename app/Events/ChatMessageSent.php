<?php

namespace App\Events;

use App\Models\ChatConversationMember;
use App\Models\ChatMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class ChatMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(public readonly ChatMessage $message) {}

    /** @return array<int, PrivateChannel> */
    public function broadcastOn(): array
    {
        return ChatConversationMember::query()
            ->where('conversation_id', $this->message->conversation_id)
            ->whereHas('user', fn ($users) => $users->where('is_active', true))
            ->pluck('user_id')
            ->map(fn (int $userId) => new PrivateChannel("chat.user.{$userId}"))
            ->all();
    }

    public function broadcastAs(): string
    {
        return 'chat.message.sent';
    }

    /** @return array<string, mixed> */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'sender_id' => $this->message->sender_id,
            'sender_name' => $this->message->sender?->name,
            'body' => $this->message->body,
            'created_at' => $this->message->created_at?->toIso8601String(),
            'attachments' => $this->message->attachments->map(fn ($attachment): array => [
                'id' => $attachment->id,
                'name' => $attachment->original_name,
                'size' => $attachment->size,
                'download_url' => route('chat.attachments.download', [
                    $this->message->conversation_id,
                    $this->message->id,
                    $attachment->id,
                ]),
            ])->values()->all(),
        ];
    }
}
