<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatConversation extends Model
{
    protected $fillable = [
        'chat_content',
        'parsed_results',
    ];

    protected $casts = [
        'parsed_results' => 'array',
    ];
}
