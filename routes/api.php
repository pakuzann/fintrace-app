<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\GoogleAuthController;
use App\Http\Controllers\Api\MerchantRuleController;
use App\Http\Controllers\Api\PrivacyController;
use App\Http\Controllers\Api\ReviewQueueController;
use App\Http\Controllers\Api\SenderWhitelistController;
use App\Http\Controllers\Api\SyncController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\WeeklySummaryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BudgetController;
use App\Http\Controllers\Api\SubscriptionController;

// Public: Google OAuth 2.0 (gmail.readonly)
Route::get('auth/google/redirect', [GoogleAuthController::class, 'redirect']);
Route::get('auth/google/callback', [GoogleAuthController::class, 'callback']);

// Protected: Butuh Bearer Token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('auth/me', [GoogleAuthController::class, 'me']);
    // Member 3: Budgets & Subscriptions
    Route::apiResource('budgets', BudgetController::class);
    Route::apiResource('subscriptions', SubscriptionController::class);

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

    // Member 2: Categories, Merchant Rules, Transactions, Review Queue & Analytics
    Route::apiResource('categories', CategoryController::class)->except(['show']);
    Route::apiResource('merchant-rules', MerchantRuleController::class)->except(['show']);
    Route::apiResource('transactions', TransactionController::class);

    Route::get('review-queue', [ReviewQueueController::class, 'index']);
    Route::post('review-queue/{transaction}/approve', [ReviewQueueController::class, 'approve']);
    Route::post('review-queue/{transaction}/dismiss', [ReviewQueueController::class, 'dismiss']);

    Route::get('weekly-summaries', [WeeklySummaryController::class, 'index']);
    Route::get('weekly-summaries/latest', [WeeklySummaryController::class, 'latest']);
    Route::post('weekly-summaries/generate', [WeeklySummaryController::class, 'generate']);

    Route::get('weekly-summaries/{weeklySummary}/pdf', [WeeklySummaryController::class, 'downloadPdf']);
});