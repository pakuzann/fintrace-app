<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SenderWhitelist extends Model
{
    protected $fillable = [
        'user_id',
        'wallet_id',
        'sender_name',
        'sender_email_or_domain',
        'is_active',
        'last_synced_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}