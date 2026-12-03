<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'google_id',
        'name',
        'email',
        'avatar',
        'password',
        'google_access_token',
        'google_refresh_token',
        'google_token_expires_at',
        'sync_interval_hours',
        'last_synced_at',
        'gmail_connected_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'google_access_token',
        'google_refresh_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'google_access_token' => 'encrypted',
            'google_refresh_token' => 'encrypted',
            'google_token_expires_at' => 'datetime',
            'last_synced_at' => 'datetime',
            'gmail_connected_at' => 'datetime',
        ];
    }

    public function wallets()
    {
        return $this->hasMany(Wallet::class);
    }

    public function senderWhitelists()
    {
        return $this->hasMany(SenderWhitelist::class);
    }

    public function syncLogs()
    {
        return $this->hasMany(SyncLog::class);
    }
}