<?php

namespace Tests\Feature;

use App\Models\SyncLog;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class Member1ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_protected_endpoints_require_sanctum_authentication(): void
    {
        $this->getJson('/api/wallets')->assertUnauthorized();
        $this->getJson('/api/sender-whitelists')->assertUnauthorized();
        $this->postJson('/api/sync/now')->assertUnauthorized();
        $this->postJson('/api/privacy/revoke-gmail')->assertUnauthorized();
        $this->deleteJson('/api/privacy/delete-all-data')->assertUnauthorized();
    }

    public function test_wallets_crud_and_delete_safeguard_against_linked_transactions(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        Sanctum::actingAs($user);

        // Create wallet
        $createResponse = $this->postJson('/api/wallets', [
            'name' => 'BCA Utama',
            'provider' => 'BCA',
            'type' => 'bank',
            'initial_balance' => 1000000,
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('data.name', 'BCA Utama');

        $walletId = $createResponse->json('data.id');

        // Read & update wallet
        $this->getJson('/api/wallets')->assertOk()->assertJsonCount(1, 'data');

        $this->patchJson("/api/wallets/{$walletId}", [
            'name' => 'BCA Tabungan',
            'is_active' => true,
        ])->assertOk()->assertJsonPath('data.name', 'BCA Tabungan');

        // Ownership check: user lain tidak boleh mengakses wallet ini
        Sanctum::actingAs($otherUser);
        $this->getJson("/api/wallets/{$walletId}")->assertForbidden();

        // Kembali ke pemilik asli & tambahkan transaksi terkait
        Sanctum::actingAs($user);
        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $walletId,
            'type' => 'expense',
            'amount' => 50000,
            'merchant_name' => 'Kopi Kenangan',
            'transaction_date' => now(),
            'source' => 'manual',
            'review_status' => 'approved',
        ]);

        // Safeguard: tidak boleh dihapus jika masih ada transaksi
        $this->deleteJson("/api/wallets/{$walletId}")
            ->assertStatus(422)
            ->assertJsonPath('linked_transactions_count', 1);

        // Buat wallet kedua tanpa transaksi -> harus bisa dihapus
        $emptyWallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'OVO Cadangan',
            'provider' => 'OVO',
            'type' => 'e_wallet',
            'initial_balance' => 0,
            'is_active' => true,
        ]);

        $this->deleteJson("/api/wallets/{$emptyWallet->id}")->assertOk();
        $this->assertDatabaseMissing('wallets', ['id' => $emptyWallet->id]);
    }

    public function test_sender_whitelists_crud_and_sync_logs(): void
    {
        $user = User::factory()->create(['sync_interval_hours' => 3]);
        Sanctum::actingAs($user);

        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'SeaBank',
            'provider' => 'SeaBank',
            'type' => 'bank',
            'initial_balance' => 500000,
        ]);

        // Create whitelist
        $createResponse = $this->postJson('/api/sender-whitelists', [
            'wallet_id' => $wallet->id,
            'sender_name' => 'SeaBank',
            'sender_email_or_domain' => 'alerts@seabank.co.id',
        ]);

        $createResponse->assertCreated();
        $whitelistId = $createResponse->json('data.id');

        // Duplicate sender untuk user yang sama harus ditolak (422)
        $this->postJson('/api/sender-whitelists', [
            'wallet_id' => $wallet->id,
            'sender_name' => 'SeaBank Duplikat',
            'sender_email_or_domain' => 'alerts@seabank.co.id',
        ])->assertStatus(422);

        // Update & Read index + sync_logs
        $this->patchJson("/api/sender-whitelists/{$whitelistId}", [
            'is_active' => false,
        ])->assertOk()->assertJsonPath('data.is_active', false);

        SyncLog::create([
            'user_id' => $user->id,
            'trigger_type' => 'manual',
            'status' => 'success',
            'emails_scanned' => 3,
            'transactions_created' => 2,
            'transactions_skipped' => 1,
            'started_at' => now(),
            'finished_at' => now(),
        ]);

        $this->getJson('/api/sender-whitelists')
            ->assertOk()
            ->assertJsonCount(1, 'whitelists')
            ->assertJsonCount(1, 'sync_logs');

        // Delete whitelist
        $this->deleteJson("/api/sender-whitelists/{$whitelistId}")->assertOk();
        $this->assertDatabaseMissing('sender_whitelists', ['id' => $whitelistId]);
    }

    public function test_privacy_revoke_gmail_and_delete_all_data(): void
    {
        Http::fake([
            'https://oauth2.googleapis.com/revoke' => Http::response([], 200),
        ]);

        $user = User::factory()->create([
            'google_access_token' => 'dummy-access-token',
            'google_refresh_token' => 'dummy-refresh-token',
            'google_token_expires_at' => now()->addHour(),
            'gmail_connected_at' => now(),
        ]);

        Sanctum::actingAs($user);

        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'GoPay',
            'provider' => 'GoPay',
            'type' => 'e_wallet',
            'initial_balance' => 100000,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'type' => 'expense',
            'amount' => 25000,
            'merchant_name' => 'GoFood',
            'transaction_date' => now(),
            'source' => 'gmail',
            'review_status' => 'approved',
        ]);

        // 1. Revoke Gmail Access
        $this->postJson('/api/privacy/revoke-gmail')->assertOk();

        $user->refresh();
        $this->assertNull($user->google_access_token);
        $this->assertNull($user->google_refresh_token);
        $this->assertNull($user->gmail_connected_at);

        // 2. Delete All User Data (harus bersih tanpa error foreign key)
        $this->deleteJson('/api/privacy/delete-all-data')->assertOk();

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('wallets', ['id' => $wallet->id]);
        $this->assertDatabaseCount('transactions', 0);
    }
}