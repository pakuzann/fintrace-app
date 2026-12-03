<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
=======
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
>>>>>>> 8358f144e290e81acceca669dd237b2c9893d224

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'provider',
        'type',
        'account_label',
        'initial_balance',
        'is_active',
    ];

<<<<<<< HEAD
    protected $casts = [
        'initial_balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function user()
=======
    protected $appends = ['current_balance'];

    protected function casts(): array
    {
        return [
            'initial_balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
>>>>>>> 8358f144e290e81acceca669dd237b2c9893d224
    {
        return $this->belongsTo(User::class);
    }

<<<<<<< HEAD
    public function senderWhitelists()
    {
        return $this->hasMany(SenderWhitelist::class);
    }
}
=======
    public function senderWhitelists(): HasMany
    {
        return $this->hasMany(SenderWhitelist::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function getCurrentBalanceAttribute(): float
    {
        $income = (float) $this->transactions()
            ->where('type', 'income')
            ->where('review_status', 'approved')
            ->sum('amount');

        $expense = (float) $this->transactions()
            ->where('type', 'expense')
            ->where('review_status', 'approved')
            ->sum('amount');

        return round((float) $this->initial_balance + $income - $expense, 2);
    }
}
>>>>>>> 8358f144e290e81acceca669dd237b2c9893d224
