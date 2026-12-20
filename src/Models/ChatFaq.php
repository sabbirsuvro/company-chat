<?php

namespace SabbirAhmed\CompanyChat\Models;

use Illuminate\Database\Eloquent\Model;

class ChatFaq extends Model
{
    protected $fillable = [
        'question',
        'keywords',
        'answer',
        'is_preset',
        'is_active',
    ];

    protected $casts = [
        'is_preset' => 'boolean',
        'is_active' => 'boolean',
    ];
}
