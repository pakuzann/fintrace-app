<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class HybridParserService
{
    public function __construct(private PiiMaskingService $sanitizer) {}

    /**
     * Proses kumpulan payload email dari GmailIngestionService ke tabel transactions.
     *
     * @return array{created: int, approved: int, pending_review: int, skipped: int}
     */
    public function ingestPayloads(User $user, array $ingestedPayloads): array
    {
        $created = 0;
        $approved = 0;
        $pendingReview = 0;
        $skipped = 0;

        foreach ($ingestedPayloads as $item) {
            $msgId = $item['gmail_message_id'] ?? null;
            if (! $msgId || Transaction::where('gmail_message_id', $msgId)->exists()) {
                $skipped++;
                continue;
            }

            $sender = $item['from'] ?? '';
            $subject = $item['subject'] ?? '';
            $rawText = trim(($subject ? "Subject: {$subject}\n" : '') . ($item['raw_body'] ?? ''));

            $parsed = $this->parseEmail($sender, $rawText, $user);
            $txDate = $this->parseDate($item['date'] ?? null);

            $walletId = $item['wallet_id']
                ?? $this->resolveWalletId($user, $sender, $item['sender_name'] ?? '');

            // Auto-Deduplikasi Transfer Internal (±15 menit dengan nominal identik)
            $pairedTx = $parsed['amount'] > 0
                ? Transaction::where('user_id', $user->id)
                    ->where('amount', $parsed['amount'])
                    ->whereBetween('transaction_date', [
                        $txDate->copy()->subMinutes(15),
                        $txDate->copy()->addMinutes(15),
                    ])
                    ->first()
                : null;

            $isInternalTransfer = $pairedTx !== null;
            $spfDkimVerified = (bool) ($item['spf_dkim_verified'] ?? false);
            $reviewStatus = ($parsed['ai_confidence'] >= 80 && $spfDkimVerified && $parsed['amount'] > 0)
                ? 'approved'
                : 'pending_review';

            Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $walletId,
                'category_id' => $parsed['category_id'],
                'gmail_message_id' => $msgId,
                'type' => $isInternalTransfer ? 'transfer' : $parsed['type'],
                'amount' => $parsed['amount'],
                'merchant_name' => $parsed['merchant_name'],
                'description' => $subject !== '' ? $subject : "Email dari {$sender}",
                'transaction_date' => $txDate,
                'source' => 'gmail',
                'parser_method' => $parsed['parser_method'],
                'ai_confidence' => $parsed['ai_confidence'],
                'review_status' => $reviewStatus,
                'is_internal_transfer' => $isInternalTransfer,
                'transfer_pair_id' => $pairedTx?->id,
                'masked_email_snippet' => $parsed['masked_email_snippet'],
                'spf_dkim_verified' => $spfDkimVerified,
            ]);

            $created++;
            if ($reviewStatus === 'approved') {
                $approved++;
            } else {
                $pendingReview++;
            }
        }

        return [
            'created' => $created,
            'approved' => $approved,
            'pending_review' => $pendingReview,
            'skipped' => $skipped,
        ];
    }

    /**
     * Layer 1: Zero-Token Regex -> Layer 2: Gemini Structured JSON Fallback -> MerchantRule matching.
     */
    public function parseEmail(string $sender, string $rawHtml, ?User $user = null): array
    {
        $cleanText = $this->sanitizer->sanitize($rawHtml);

        if (preg_match('/(GOFOOD|GORIDE|GRAB|KOPI KENANGAN|INDOMARET|ALFAMART|PLN|TELKOMSEL|SHOPEE|TOKOPEDIA|SPOTIFY|NETFLIX).*?(?:Rp|IDR)\s?([\d\.]+)/is', $cleanText, $m)) {
            $amount = (float) str_replace('.', '', $m[2]);
            $parsed = [
                'merchant_name' => strtoupper(trim($m[1])),
                'amount' => $amount,
                'type' => 'expense',
                'ai_confidence' => 98,
                'parser_method' => 'regex',
                'masked_email_snippet' => mb_substr($cleanText, 0, 1500),
            ];
        } else {
            $parsed = $this->callGeminiParser($sender, $cleanText);
        }

        $parsed['category_id'] = $user ? $this->matchCategoryFromRules($user, $parsed['merchant_name']) : null;

        return $parsed;
    }

    private function matchCategoryFromRules(User $user, string $merchant): ?int
    {
        foreach ($user->merchantRules()->where('is_active', true)->get() as $rule) {
            if ($rule->matches($merchant)) {
                return $rule->category_id;
            }
        }

        return null;
    }

    private function resolveWalletId(User $user, string $sender, string $senderName = ''): int
    {
        $haystack = strtolower(str_replace(' ', '', $sender . ' ' . $senderName));

        foreach ($user->wallets()->where('is_active', true)->get() as $wallet) {
            $providerKey = strtolower(str_replace(' ', '', (string) $wallet->provider));
            $nameKey = strtolower(str_replace(' ', '', (string) $wallet->name));

            if (($providerKey !== '' && str_contains($haystack, $providerKey)) ||
                ($nameKey !== '' && str_contains($haystack, $nameKey))) {
                return $wallet->id;
            }
        }

        $fallback = $user->wallets()->where('is_active', true)->first()
            ?? Wallet::firstOrCreate(
                ['user_id' => $user->id, 'name' => 'Dompet Utama'],
                ['provider' => 'Cash', 'type' => 'cash', 'initial_balance' => 0, 'is_active' => true]
            );

        return $fallback->id;
    }

    private function callGeminiParser(string $sender, string $cleanText): array
    {
        $apiKey = config('services.gemini.api_key');
        if (empty($apiKey) || str_starts_with((string) $apiKey, 'your-')) {
            return [
                'merchant_name' => 'UNPARSED EMAIL (' . mb_substr($sender, 0, 60) . ')',
                'amount' => 0,
                'type' => 'expense',
                'ai_confidence' => 40,
                'parser_method' => 'gemini',
                'masked_email_snippet' => mb_substr($cleanText, 0, 1500),
            ];
        }

        $model = config('services.gemini.model', 'gemini-2.5-flash-lite');
        $url = config('services.gemini.endpoint') . "{$model}:generateContent?key={$apiKey}";

        $prompt = "Extract financial transaction details from this sanitized Indonesian bank notification email. Return strict JSON with keys: merchant (string), amount (number), type (expense|income|transfer), confidence (0-100).\n\nSender: {$sender}\nBody:\n{$cleanText}";

        try {
            $response = Http::timeout(15)->post($url, [
                'contents' => [['parts' => [['text' => $prompt]]]],
                'generationConfig' => ['responseMimeType' => 'application/json'],
            ]);

            if ($response->successful()) {
                $jsonText = $response->json('candidates.0.content.parts.0.text', '{}');
                $parsed = json_decode($jsonText, true) ?? [];
                $type = in_array($parsed['type'] ?? '', ['expense', 'income', 'transfer'], true)
                    ? $parsed['type']
                    : 'expense';

                return [
                    'merchant_name' => strtoupper($parsed['merchant'] ?? 'UNKNOWN MERCHANT'),
                    'amount' => (float) ($parsed['amount'] ?? 0),
                    'type' => $type,
                    'ai_confidence' => max(0, min(100, (int) ($parsed['confidence'] ?? 70))),
                    'parser_method' => 'gemini',
                    'masked_email_snippet' => mb_substr($cleanText, 0, 1500),
                ];
            }
        } catch (\Throwable) {
            // Fall through to pending_review fallback
        }

        return [
            'merchant_name' => 'UNPARSED EMAIL (' . mb_substr($sender, 0, 60) . ')',
            'amount' => 0,
            'type' => 'expense',
            'ai_confidence' => 40,
            'parser_method' => 'gemini',
            'masked_email_snippet' => mb_substr($cleanText, 0, 1500),
        ];
    }

    private function parseDate(?string $dateHeader): Carbon
    {
        if (! empty($dateHeader)) {
            try {
                return Carbon::parse($dateHeader)->setTimezone(config('app.timezone', 'Asia/Jakarta'));
            } catch (\Throwable) {
                // Fall through
            }
        }

        return now(config('app.timezone', 'Asia/Jakarta'));
    }
}