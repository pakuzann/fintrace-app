<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'wallet_id',
        'category_id',
        'gmail_message_id',
        'type',
        'amount',
        'merchant_name',
        'description',
        'transaction_date',
        'source',
        'parser_method',
        'ai_confidence',
        'review_status',
        'is_internal_transfer',
        'transfer_pair_id',
        'masked_email_snippet',
        'spf_dkim_verified',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'datetime',
            'is_internal_transfer' => 'boolean',
            'spf_dkim_verified' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
