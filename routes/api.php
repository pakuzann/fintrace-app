<?php

use App\Http\Controllers\Api\GoogleAuthController;
use App\Http\Controllers\Api\PrivacyController;
use App\Http\Controllers\Api\SenderWhitelistController;
use App\Http\Controllers\Api\SyncController;
use App\Http\Controllers\Api\WalletController;
use Illuminate\Support\Facades\Route;

// Google OAuth 2.0 (gmail.readonly)
Route::get('auth/google/redirect', [GoogleAuthController::class, 'redirect']);
Route::get('auth/google/callback', [GoogleAuthController::class, 'callback']);
Route::get('auth/me', [GoogleAuthController::class, 'me'])->middleware('auth:sanctum');

// Privacy Controls
Route::post('privacy/revoke-gmail', [PrivacyController::class, 'revokeGmail']);
Route::delete('privacy/delete-all-data', [PrivacyController::class, 'deleteAllData']);

// Gmail Manual Sync
Route::post('sync/now', [SyncController::class, 'syncNow']);

// Member 1 CRUD Modules
Route::apiResource('wallets', WalletController::class);

Route::get('sender-whitelists', [SenderWhitelistController::class, 'index']);
Route::post('sender-whitelists', [SenderWhitelistController::class, 'store']);
Route::put('sender-whitelists/{senderWhitelist}', [SenderWhitelistController::class, 'update']);
Route::patch('sender-whitelists/{senderWhitelist}', [SenderWhitelistController::class, 'update']);
Route::delete('sender-whitelists/{senderWhitelist}', [SenderWhitelistController::class, 'destroy']);

Route::patch('sync-settings', [SenderWhitelistController::class, 'updateSyncSettings']);
Route::get('sync-logs', [SenderWhitelistController::class, 'syncLogs']);