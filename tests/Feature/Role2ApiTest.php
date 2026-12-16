<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class Role2ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_and_merchant_rules_crud_with_regex_validation(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // Buat kategori
        $catRes = $this->postJson('/api/categories', [
            'name' => 'Coffee',
            'type' => 'expense',
            'icon' => 'coffee',
            'color' => '#92400E',
        ])->assertCreated();

        $categoryId = $catRes->json('data.id');

        // Tolak pola regex tidak valid
        $this->postJson('/api/merchant-rules', [
            'category_id' => $categoryId,
            'merchant_pattern' => '[unclosed',
            'match_type' => 'regex',
        ])->assertStatus(422);

        // Terima pola regex valid
        $ruleRes = $this->postJson('/api/merchant-rules', [
            'category_id' => $categoryId,
            'merchant_pattern' => 'KOPI\s+KENANGAN',
            'match_type' => 'regex',
        ])->assertCreated();

        $ruleId = $ruleRes->json('data.id');

        $this->getJson('/api/merchant-rules')
            ->assertOk()
            ->assertJsonFragment(['id' => $ruleId]);

        $this->deleteJson("/api/merchant-rules/{$ruleId}")->assertOk();
        $this->deleteJson("/api/categories/{$categoryId}")->assertOk();
    }

    public function test_transactions_crud_search_and_review_queue_flow(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Cash',
            'provider' => 'Cash',
            'type' => 'cash',
            'initial_balance' => 500000,
        ]);
        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Dining',
            'type' => 'expense',
        ]);

        // Input transaksi manual
        $txRes = $this->postJson('/api/transactions', [
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'type' => 'expense',
            'amount' => 35000,
            'merchant_name' => 'Bakmi Jawa Pak Slamet',
            'transaction_date' => '2026-12-10 19:00:00',
        ])->assertCreated();

        $txId = $txRes->json('data.id');

        // Pencarian case-insensitive (harus jalan di SQLite & PostgreSQL)
        $this->getJson('/api/transactions?search=bakmi')
            ->assertOk()
            ->assertJsonFragment(['id' => $txId]);

        // Buat 2 transaksi pending_review untuk menguji Review Queue
        $pendingApprove = Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'type' => 'expense',
            'amount' => 45000,
            'merchant_name' => 'KEDAI KOPI SOLO',
            'transaction_date' => '2026-12-10 20:00:00',
            'source' => 'gmail',
            'parser_method' => 'gemini',
            'ai_confidence' => 65,
            'review_status' => 'pending_review',
        ]);

        $pendingDismiss = Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'type' => 'expense',
            'amount' => 1000,
            'merchant_name' => 'PROMO FLASH SALE',
            'transaction_date' => '2026-12-10 20:10:00',
            'source' => 'gmail',
            'parser_method' => 'gemini',
            'ai_confidence' => 30,
            'review_status' => 'pending_review',
        ]);

        $this->getJson('/api/review-queue')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        // Approve + buat MerchantRule otomatis
        $this->postJson("/api/review-queue/{$pendingApprove->id}/approve", [
            'category_id' => $category->id,
            'create_rule' => true,
        ])->assertOk();

        $this->assertDatabaseHas('transactions', [
            'id' => $pendingApprove->id,
            'review_status' => 'approved',
            'category_id' => $category->id,
        ]);
        $this->assertDatabaseHas('merchant_rules', [
            'user_id' => $user->id,
            'merchant_pattern' => 'KEDAI KOPI SOLO',
            'category_id' => $category->id,
        ]);

        // Dismiss promo
        $this->postJson("/api/review-queue/{$pendingDismiss->id}/dismiss")->assertOk();
        $this->assertDatabaseHas('transactions', [
            'id' => $pendingDismiss->id,
            'review_status' => 'dismissed',
        ]);
    }

    public function test_weekly_summary_generate_calculates_sql_aggregates_and_week_over_week(): void
    {
        config()->set('services.gemini.api_key', 'fake-test-key');

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => 'Minggu ini pemasukan Rp 1.000.000 dan pengeluaran Rp 150.000 (naik 50% dari minggu lalu). Pertahankan rasio tabunganmu.',
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'BCA Utama',
            'provider' => 'BCA',
            'type' => 'bank',
            'initial_balance' => 1000000,
        ]);
        $food = Category::create([
            'user_id' => $user->id,
            'name' => 'Food & Dining',
            'type' => 'expense',
        ]);

        // Transaksi minggu lalu (2026-11-30 s.d. 2026-12-06): expense 100.000
        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'category_id' => $food->id,
            'type' => 'expense',
            'amount' => 100000,
            'merchant_name' => 'GOFOOD',
            'transaction_date' => '2026-12-02 12:00:00',
            'review_status' => 'approved',
            'is_internal_transfer' => false,
        ]);

        // Transaksi minggu ini (2026-12-07 s.d. 2026-12-13): income 1.000.000, expense 150.000
        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'type' => 'income',
            'amount' => 1000000,
            'merchant_name' => 'GAJI',
            'transaction_date' => '2026-12-08 09:00:00',
            'review_status' => 'approved',
            'is_internal_transfer' => false,
        ]);
        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'category_id' => $food->id,
            'type' => 'expense',
            'amount' => 150000,
            'merchant_name' => 'KOPI KENANGAN',
            'transaction_date' => '2026-12-09 15:00:00',
            'review_status' => 'approved',
            'is_internal_transfer' => false,
        ]);

        // Transfer internal harus DIKECUALIKAN dari pengeluaran
        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'type' => 'expense',
            'amount' => 500000,
            'merchant_name' => 'TOPUP GOPAY',
            'transaction_date' => '2026-12-09 16:00:00',
            'review_status' => 'approved',
            'is_internal_transfer' => true,
        ]);

        $response = $this->postJson('/api/weekly-summaries/generate', [
            'week_start_date' => '2026-12-07',
            'week_end_date' => '2026-12-13',
        ])->assertCreated();

        $response->assertJsonPath('data.sql_aggregates.net_cashflow', 850000);
        $response->assertJsonPath('data.sql_aggregates.week_over_week.previous_expense', 100000);
        $response->assertJsonPath('data.sql_aggregates.week_over_week.expense_change_percent', 50);

        $this->getJson('/api/weekly-summaries/latest')->assertOk();
        $this->getJson('/api/weekly-summaries')->assertOk()->assertJsonCount(1, 'data');
    }
}
