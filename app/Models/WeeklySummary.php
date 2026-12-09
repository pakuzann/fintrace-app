<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeeklySummary extends Model
{
    protected $fillable = [
        'user_id',
        'week_start_date',
        'week_end_date',
        'total_income',
        'total_expense',
        'sql_aggregates',
        'ai_narrative',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'week_start_date' => 'date',
            'week_end_date' => 'date',
            'total_income' => 'decimal:2',
            'total_expense' => 'decimal:2',
            'sql_aggregates' => 'array',
            'generated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}