<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegramCategory extends Model
{
    protected $fillable = [
        'name',
        'keyword',
        'description',
        'price',
        'duration',
    ];

    public function messages()
    {
        return $this->hasMany(TelegramMessage::class);
    }
}
