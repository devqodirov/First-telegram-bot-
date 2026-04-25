<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegramMessage extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'message_text',
        'message_type',
        'metadata',
        'is_read',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(TelegramUser::class);
    }

    public function category()
    {
        return $this->belongsTo(TelegramCategory::class);
    }
}
