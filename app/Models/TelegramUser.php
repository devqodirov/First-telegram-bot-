<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegramUser extends Model
{
    protected $fillable = [
        'telegram_id',
        'first_name',
        'last_name',
        'username',
        'language_code',
        'is_bot',
        'is_admin',
    ];

    protected $casts = [
        'is_bot' => 'boolean',
        'is_admin' => 'boolean',
    ];

    public function messages()
    {
        return $this->hasMany(TelegramMessage::class);
    }

    public function scheduledMessages()
    {
        return $this->hasMany(ScheduledMessage::class);
    }
}
