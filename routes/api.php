<?php
use App\Http\Controllers\Api\SyncController;
use App\Http\Controllers\Api\GoogleAuthController;
use App\Http\Controllers\Api\PrivacyController;
use Illuminate\Support\Facades\Route;

// Google OAuth 2.0 (gmail.readonly)
Route::get('auth/google/redirect', [GoogleAuthController::class, 'redirect']);
Route::get('auth/google/callback', [GoogleAuthController::class, 'callback']);
Route::get('auth/me', [GoogleAuthController::class, 'me'])->middleware('auth:sanctum');

// Privacy Controls
Route::post('privacy/revoke-gmail', [PrivacyController::class, 'revokeGmail']);
Route::delete('privacy/delete-all-data', [PrivacyController::class, 'deleteAllData']);
Route::post('sync/now', [SyncController::class, 'syncNow']);