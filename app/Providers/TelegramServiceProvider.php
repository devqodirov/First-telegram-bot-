<?php

namespace App\Providers;

use App\Telegram\Commands\StartCommand;
use Illuminate\Support\ServiceProvider;
use Telegram\Bot\Api;

class TelegramServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Api::class, function () {
            $token = config('telegram.bot_token');
            $api = new Api($token);
            $api->addCommand(StartCommand::class);

            return $api;
        });

        $this->app->alias(Api::class, 'telegram.bot');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/telegram.php' => config_path('telegram.php'),
        ]);
    }
}
