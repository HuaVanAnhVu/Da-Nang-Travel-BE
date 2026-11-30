<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BotKnowledge extends Model
{
    protected $table = 'bot_knowledges';

    protected $fillable = [
        'title',
        'keywords',
        'content',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
