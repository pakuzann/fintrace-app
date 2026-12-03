<?php

namespace App\Models;

<<<<<<< HEAD
use Database\Factories\UserFactory;
=======
>>>>>>> 8358f144e290e81acceca669dd237b2c9893d224
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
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

<<<<<<< HEAD
    public function wallets()
=======
    public function wallets(): HasMany
>>>>>>> 8358f144e290e81acceca669dd237b2c9893d224
    {
        return $this->hasMany(Wallet::class);
    }

<<<<<<< HEAD
    public function senderWhitelists()
=======
    public function senderWhitelists(): HasMany
>>>>>>> 8358f144e290e81acceca669dd237b2c9893d224
    {
        return $this->hasMany(SenderWhitelist::class);
    }

<<<<<<< HEAD
    public function syncLogs()
    {
        return $this->hasMany(SyncLog::class);
    }
}
=======
    public function syncLogs(): HasMany
    {
        return $this->hasMany(SyncLog::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
>>>>>>> 8358f144e290e81acceca669dd237b2c9893d224
