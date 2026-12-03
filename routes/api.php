<?php

use App\Http\Controllers\Api\SenderWhitelistController;
use App\Http\Controllers\Api\WalletController;
use Illuminate\Support\Facades\Route;

Route::apiResource('wallets', WalletController::class);

Route::get('sender-whitelists', [SenderWhitelistController::class, 'index']);
Route::post('sender-whitelists', [SenderWhitelistController::class, 'store']);
Route::put('sender-whitelists/{senderWhitelist}', [SenderWhitelistController::class, 'update']);
Route::patch('sender-whitelists/{senderWhitelist}', [SenderWhitelistController::class, 'update']);
Route::delete('sender-whitelists/{senderWhitelist}', [SenderWhitelistController::class, 'destroy']);

Route::patch('sync-settings', [SenderWhitelistController::class, 'updateSyncSettings']);
Route::get('sync-logs', [SenderWhitelistController::class, 'syncLogs']);