<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\GmailIngestionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncUserGmailJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(
        public User $user,
        public string $triggerType = 'scheduled'
    ) {}

    public function handle(GmailIngestionService $ingestionService): void
    {
        $ingestionService->syncForUser($this->user, $this->triggerType);
    }
}