<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class ChatAccessRevoked implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public readonly int $userId,
        public readonly int $conversationId,
    ) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel("chat.user.{$this->userId}");
    }

    public function broadcastAs(): string
    {
        return 'chat.access.revoked';
    }

    /** @return array<string, int> */
    public function broadcastWith(): array
    {
        return ['conversation_id' => $this->conversationId];
    }
}
