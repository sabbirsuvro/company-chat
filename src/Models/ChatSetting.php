<?php

namespace SabbirAhmed\CompanyChat\Models;

use Illuminate\Database\Eloquent\Model;

class ChatSetting extends Model
{
    protected $fillable = [
        'bot_name',
        'welcome_message',
        'primary_color',
        'enable_google_fallback',
        'is_widget_active',
    ];

    protected $casts = [
        'enable_google_fallback' => 'boolean',
        'is_widget_active' => 'boolean',
    ];
}
