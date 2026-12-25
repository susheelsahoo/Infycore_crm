<?php

namespace App\Events;

use App\Models\ChatConversationMember;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class ChatMessagesRead implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public readonly int $conversationId,
        public readonly int $readerId,
        public readonly int $lastReadMessageId,
    ) {}

    /** @return array<int, PrivateChannel> */
    public function broadcastOn(): array
    {
        return ChatConversationMember::query()
            ->where('conversation_id', $this->conversationId)
            ->whereHas('user', fn ($users) => $users->where('is_active', true))
            ->pluck('user_id')
            ->map(fn (int $userId) => new PrivateChannel("chat.user.{$userId}"))
            ->all();
    }

    public function broadcastAs(): string
    {
        return 'chat.messages.read';
    }

    /** @return array<string, int> */
    public function broadcastWith(): array
    {
        return [
            'conversation_id' => $this->conversationId,
            'reader_id' => $this->readerId,
            'last_read_message_id' => $this->lastReadMessageId,
        ];
    }
}
