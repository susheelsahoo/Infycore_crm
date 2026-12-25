<?php

namespace App\Console\Commands;

use App\Models\ChatMessage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PruneExpiredChatMessages extends Command
{
    protected $signature = 'chat:prune-expired-messages';

    protected $description = 'Delete chat messages older than the approved one-year retention period';

    public function handle(): int
    {
        $deleted = 0;

        ChatMessage::query()
            ->with('attachments:id,chat_message_id,path')
            ->where('created_at', '<', now()->subYear())
            ->chunkById(100, function ($messages) use (&$deleted): void {
                $messageIds = $messages->modelKeys();
                $paths = $messages->flatMap(fn (ChatMessage $message) => $message->attachments->pluck('path'))->all();

                $deleted += ChatMessage::query()->whereKey($messageIds)->delete();

                if ($paths === []) {
                    return;
                }

                try {
                    if (! Storage::disk('local')->delete($paths)) {
                        Log::warning('Some expired chat attachments could not be deleted.');
                    }
                } catch (\Throwable $exception) {
                    Log::warning('Expired chat attachments could not be deleted.', [
                        'exception' => $exception::class,
                    ]);
                }
            });

        $this->info("Deleted {$deleted} expired chat messages.");

        return self::SUCCESS;
    }
}
