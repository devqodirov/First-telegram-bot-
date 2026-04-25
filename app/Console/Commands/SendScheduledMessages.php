<?php

namespace App\Console\Commands;

use App\Models\ScheduledMessage;
use Illuminate\Console\Command;
use Telegram\Bot\Api;

class SendScheduledMessages extends Command
{
    protected $signature = 'telegram:send-scheduled';

    protected $description = 'Send scheduled messages';

    public function handle()
    {
        $messages = ScheduledMessage::where('is_sent', false)
            ->where('scheduled_at', '<=', now())
            ->get();

        $telegram = app(Api::class);

        foreach ($messages as $message) {
            try {
                $telegram->sendMessage([
                    'chat_id' => $message->user->telegram_id,
                    'text' => $message->message_text,
                ]);
                $message->update(['is_sent' => true]);
                $this->info("Sent message to user {$message->user->telegram_id}");
            } catch (Exception $e) {
                $this->error('Failed to send message: '.$e->getMessage());
            }
        }

        return 0;
    }
}
