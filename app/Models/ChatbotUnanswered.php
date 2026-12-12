<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotUnanswered extends Model
{
    protected $table = 'chatbot_unanswered';

    protected $fillable = ['text', 'times_asked', 'last_asked_at'];

    protected $casts = [
        'times_asked' => 'integer',
        'last_asked_at' => 'datetime',
    ];
}
