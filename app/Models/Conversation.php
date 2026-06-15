<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'token',
        'visitor_name',
        'visitor_contact',
        'status',
        'has_admin_reply',
        'last_message_at',
    ];

    protected $casts = [
        'has_admin_reply' => 'boolean',
        'last_message_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(ConversationMessage::class)->orderBy('created_at', 'asc');
    }

    public static function generateToken(): string
    {
        return \Str::random(32);
    }
}
