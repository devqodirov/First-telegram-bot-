<?php

namespace App\Telegram\Commands;

use App\Models\TelegramUser;
use Telegram\Bot\Commands\Command;

class StartCommand extends Command
{
    protected string $name = 'start';

    protected string $description = 'Start command';

    public function handle()
    {
        $update = $this->getUpdate();
        $chat = $update->getMessage()?->getChat();

        if (! $chat) {
            return;
        }

        $user = TelegramUser::updateOrCreate(
            ['telegram_id' => $chat->getId()],
            [
                'first_name' => $chat->getFirstName(),
                'last_name' => $chat->getLastName(),
                'username' => $chat->getUsername(),
            ]
        );

        $keyboard = [
            [
                ['text' => '📋 Kategoriyalar'],
                ['text' => '📊 Statistika'],
            ],
            [
                ['text' => '✉️ Xabar yuborish'],
                ['text' => '⏰ Rejalashtirilgan xabarlar'],
            ],
        ];

        $this->replyWithMessage([
            'text' => 'Assalomu alaykum, '.$chat->getFirstName()."!Telegram Bot ga xush kelibsiz! 👋Quyidagi menyulardan birini tanlang:",
            'reply_markup' => json_encode(['keyboard' => $keyboard, 'resize_keyboard' => true]),
        ]);
    }
}
