<?php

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