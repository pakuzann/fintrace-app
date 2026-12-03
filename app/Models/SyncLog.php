<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
=======
use Illuminate\Database\Eloquent\Relations\BelongsTo;
>>>>>>> 8358f144e290e81acceca669dd237b2c9893d224

class SyncLog extends Model
{
    protected $fillable = [
        'user_id',
        'trigger_type',
        'status',
        'emails_scanned',
        'transactions_created',
        'transactions_skipped',
        'error_message',
        'started_at',
        'finished_at',
    ];

<<<<<<< HEAD
    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
=======
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
>>>>>>> 8358f144e290e81acceca669dd237b2c9893d224
