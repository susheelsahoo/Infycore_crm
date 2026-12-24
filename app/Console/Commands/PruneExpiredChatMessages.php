<?php

namespace App\Console\Commands;

use App\Models\ChatMessage;
use Illuminate\Console\Command;

class PruneExpiredChatMessages extends Command
{
    protected $signature = 'chat:prune-expired-messages';

    protected $description = 'Delete chat messages older than the approved one-year retention period';

    public function handle(): int
    {
        $deleted = ChatMessage::query()->where('created_at', '<', now()->subYear())->delete();
        $this->info("Deleted {$deleted} expired chat messages.");

        return self::SUCCESS;
    }
}
