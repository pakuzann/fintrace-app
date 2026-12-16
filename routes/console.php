<?php

use App\Jobs\GenerateWeeklySummaryJob;
use App\Jobs\SyncUserGmailJob;
use App\Models\User;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function () {
    User::whereNotNull('google_access_token')
        ->chunkById(50, function ($users) {
            foreach ($users as $user) {
                SyncUserGmailJob::dispatch($user, 'scheduled');
            }
        });
})->everyThreeHours()->name('fintrace-gmail-auto-sync')->withoutOverlapping();

Schedule::job(new GenerateWeeklySummaryJob())
    ->weeklyOn(1, '07:00')
    ->timezone('Asia/Jakarta')
    ->name('fintrace-weekly-summary')
    ->withoutOverlapping();