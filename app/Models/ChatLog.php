<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatLog extends Model
{
    protected $table = 'chat_logs';

    protected $fillable = [
        'question',
        'answer',
        'provider',
        'model',
        'matched_places_count',
        'matched_tours_count',
        'matched_knowledge_count',
    ];
}
