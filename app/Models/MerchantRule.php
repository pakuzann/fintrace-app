<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MerchantRule extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'merchant_pattern',
        'match_type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function matches(string $merchant): bool
    {
        if (! $this->is_active || $this->merchant_pattern === '') {
            return false;
        }

        return match ($this->match_type) {
            'exact' => strcasecmp(trim($merchant), trim($this->merchant_pattern)) === 0,
            'regex' => @preg_match('~' . str_replace('~', '\~', $this->merchant_pattern) . '~i', $merchant) === 1,
            default => str_contains(strtoupper($merchant), strtoupper($this->merchant_pattern)),
        };
    }
}