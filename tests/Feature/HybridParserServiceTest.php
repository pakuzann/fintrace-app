<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MerchantRule;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Services\HybridParserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HybridParserServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_regex_layer_parses_email_and_applies_merchant_rule(): void
    {
        Http::fake();

        $user = User::factory()->create();
        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'BCA Utama',
            'provider' => 'BCA',
            'type' => 'bank',
            'initial_balance' => 1000000,
        ]);
        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Food & Dining',
            'type' => 'expense',
        ]);
        MerchantRule::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'merchant_pattern' => 'WARUNG MBAK YANTI',
            'match_type' => 'contains',
            'is_active' => true,
        ]);

        $parser = app(HybridParserService::class);
        $stats = $parser->ingestPayloads($user, [
            [
                'gmail_message_id' => 'msg-regex-1',
                'wallet_id' => $wallet->id,
                'from' => 'bca@bca.co.id',
                'subject' => 'Notifikasi QRIS BCA',
                'date' => '2026-12-10 12:00:00',
                'spf_dkim_verified' => true,
                'raw_body' => 'Pembayaran QRIS berhasil. Merchant: Warung Mbak Yanti. Nominal: Rp 75.000,00',
            ],
        ]);

        $this->assertSame(1, $stats['created']);
        $this->assertSame(1, $stats['approved']);
        Http::assertNothingSent();

        $tx = Transaction::where('gmail_message_id', 'msg-regex-1')->firstOrFail();
        $this->assertSame('WARUNG MBAK YANTI', $tx->merchant_name);
        $this->assertEquals(75000.00, (float) $tx->amount);
        $this->assertSame('regex', $tx->parser_method);
        $this->assertSame($category->id, $tx->category_id);
        $this->assertSame('approved', $tx->review_status);
    }

    public function test_gemini_layer_batches_unparsed_emails_and_routes_low_confidence_to_review_queue(): void
    {
        config()->set('services.gemini.api_key', 'fake-test-key');
        config()->set('services.gemini.model', 'gemini-3.5-flash-lite');

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                [
                                    'gmail_message_id' => 'msg-ai-1',
                                    'merchant' => 'Studio Kreatif Nusantara',
                                    'amount' => 125000,
                                    'type' => 'expense',
                                    'confidence' => 92,
                                ],
                                [
                                    'gmail_message_id' => 'msg-ai-2',
                                    'merchant' => 'Promo Diskon 50%',
                                    'amount' => 10000,
                                    'type' => 'expense',
                                    'confidence' => 55,
                                ],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $user = User::factory()->create();
        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'BCA Utama',
            'provider' => 'BCA',
            'type' => 'bank',
            'initial_balance' => 1000000,
        ]);

        $parser = app(HybridParserService::class);
        $stats = $parser->ingestPayloads($user, [
            [
                'gmail_message_id' => 'msg-ai-1',
                'wallet_id' => $wallet->id,
                'from' => 'info@custombank.id',
                'subject' => 'Tagihan Kelas',
                'date' => '2026-12-10 13:00:00',
                'spf_dkim_verified' => true,
                'raw_body' => 'Terima kasih sudah bayar seratus dua puluh lima ribu rupiah di Studio Kreatif Nusantara.',
            ],
            [
                'gmail_message_id' => 'msg-ai-2',
                'wallet_id' => $wallet->id,
                'from' => 'promo@custombank.id',
                'subject' => 'Promo Akhir Tahun',
                'date' => '2026-12-10 13:05:00',
                'spf_dkim_verified' => true,
                'raw_body' => 'Dapatkan voucher potongan sepuluh ribu untuk belanja berikutnya.',
            ],
        ]);

        // 2 email non-regex harus dikirim dalam 1 request batch saja
        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => $request->hasHeader('x-goog-api-key', 'fake-test-key'));

        $this->assertSame(2, $stats['created']);
        $this->assertSame(1, $stats['approved']);
        $this->assertSame(1, $stats['pending_review']);

        $this->assertDatabaseHas('transactions', [
            'gmail_message_id' => 'msg-ai-1',
            'merchant_name' => 'STUDIO KREATIF NUSANTARA',
            'parser_method' => 'gemini',
            'review_status' => 'approved',
        ]);

        $this->assertDatabaseHas('transactions', [
            'gmail_message_id' => 'msg-ai-2',
            'parser_method' => 'gemini',
            'review_status' => 'pending_review',
        ]);
    }

    public function test_it_auto_deduplicates_internal_transfer_between_two_different_wallets(): void
    {
        Http::fake();

        $user = User::factory()->create();
        $bca = Wallet::create([
            'user_id' => $user->id,
            'name' => 'BCA Utama',
            'provider' => 'BCA',
            'type' => 'bank',
            'initial_balance' => 1000000,
        ]);
        $gopay = Wallet::create([
            'user_id' => $user->id,
            'name' => 'GoPay',
            'provider' => 'GoPay',
            'type' => 'e_wallet',
            'initial_balance' => 100000,
        ]);

        $parser = app(HybridParserService::class);
        $parser->ingestPayloads($user, [
            [
                'gmail_message_id' => 'msg-tf-out',
                'wallet_id' => $bca->id,
                'from' => 'bca@bca.co.id',
                'subject' => 'Transfer ke GoPay',
                'date' => '2026-12-10 14:00:00',
                'spf_dkim_verified' => true,
                'raw_body' => 'Pembayaran ke GOPAY berhasil. Nominal: Rp 200.000',
            ],
            [
                'gmail_message_id' => 'msg-tf-in',
                'wallet_id' => $gopay->id,
                'from' => 'no-reply@gojek.com',
                'subject' => 'Top Up GoPay Berhasil',
                'date' => '2026-12-10 14:03:00',
                'spf_dkim_verified' => true,
                'raw_body' => 'Top up berhasil diterima dari BCA sebesar Rp 200.000',
            ],
        ]);

        $txOut = Transaction::where('gmail_message_id', 'msg-tf-out')->firstOrFail();
        $txIn = Transaction::where('gmail_message_id', 'msg-tf-in')->firstOrFail();

        $this->assertTrue($txOut->is_internal_transfer);
        $this->assertTrue($txIn->is_internal_transfer);
        $this->assertSame($txIn->id, $txOut->transfer_pair_id);
        $this->assertSame($txOut->id, $txIn->transfer_pair_id);

        // Saldo kedua dompet tetap akurat: BCA berkurang 200rb, GoPay bertambah 200rb
        $this->assertEquals(800000.00, $bca->fresh()->current_balance);
        $this->assertEquals(300000.00, $gopay->fresh()->current_balance);
    }
}
