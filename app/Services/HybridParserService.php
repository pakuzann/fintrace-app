<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HybridParserService
{
    private const GEMINI_BATCH_SIZE = 5;

    private const KNOWN_MERCHANTS = [
        'GOFOOD', 'GORIDE', 'GOCAR', 'GOPAY', 'GRABFOOD', 'GRABBIKE', 'GRABCAR', 'GRAB',
        'KOPI KENANGAN', 'STARBUCKS', 'MIXUE', 'INDOMARET', 'ALFAMART', 'ALFAMIDI',
        'PLN', 'TELKOMSEL', 'INDOSAT', 'XL AXIATA', 'BY.U', 'INDIHOME', 'BIZNET',
        'SHOPEE', 'SHOPEEPAY', 'TOKOPEDIA', 'LAZADA', 'BLIBLI', 'TIKTOK SHOP',
        'SPOTIFY', 'NETFLIX', 'YOUTUBE', 'DISNEY+', 'APPLE', 'GOOGLE',
        'OVO', 'DANA', 'LINKAJA', 'SEABANK', 'BCA', 'MANDIRI',
    ];

    public function __construct(private PiiMaskingService $sanitizer) {}

    /**
     * Proses kumpulan payload email dari GmailIngestionService ke tabel transactions.
     *
     * @return array{created: int, approved: int, pending_review: int, skipped: int}
     */
    public function ingestPayloads(User $user, array $ingestedPayloads): array
    {
        if (empty($ingestedPayloads)) {
            return ['created' => 0, 'approved' => 0, 'pending_review' => 0, 'skipped' => 0];
        }

        $created = 0;
        $approved = 0;
        $pendingReview = 0;
        $skipped = 0;

        // Preload sekali untuk menghindari N+1 query di dalam loop
        $messageIds = array_values(array_filter(array_column($ingestedPayloads, 'gmail_message_id')));
        $existingIds = array_flip(
            Transaction::whereIn('gmail_message_id', $messageIds)
                ->pluck('gmail_message_id')
                ->all()
        );
        $seenInBatch = [];

        $merchantRules = $user->merchantRules()->where('is_active', true)->get();
        $wallets = $user->wallets()->where('is_active', true)->get();

        $preparedItems = [];
        $geminiQueue = [];

        // Tahap 1: Sanitasi + Layer 1 Zero-Token Regex
        foreach ($ingestedPayloads as $index => $item) {
            $msgId = $item['gmail_message_id'] ?? null;
            if (! $msgId || isset($existingIds[$msgId]) || isset($seenInBatch[$msgId])) {
                $skipped++;
                continue;
            }
            $seenInBatch[$msgId] = true;

            $sender = (string) ($item['from'] ?? '');
            $subject = (string) ($item['subject'] ?? '');
            $rawText = trim(($subject !== '' ? "Subject: {$subject}\n" : '') . ($item['raw_body'] ?? ''));
            $cleanText = $this->sanitizer->sanitize($rawText);

            $regexParsed = $this->tryRegexParse($sender, $cleanText);

            $preparedItems[$index] = [
                'item' => $item,
                'msg_id' => $msgId,
                'sender' => $sender,
                'subject' => $subject,
                'clean_text' => $cleanText,
                'parsed' => $regexParsed,
            ];

            if ($regexParsed === null) {
                $geminiQueue[] = [
                    'index' => $index,
                    'gmail_message_id' => $msgId,
                    'sender' => $sender,
                    'clean_text' => $cleanText,
                ];
            }
        }

        // Tahap 2: Layer 2 Gemini Batched Structured JSON Output untuk email non-regex
        if (! empty($geminiQueue)) {
            foreach (array_chunk($geminiQueue, self::GEMINI_BATCH_SIZE) as $batch) {
                $batchResults = $this->callGeminiBatchParser($batch);

                foreach ($batch as $entry) {
                    $idx = $entry['index'];
                    $msgId = $entry['gmail_message_id'];
                    $preparedItems[$idx]['parsed'] = $batchResults[$msgId]
                        ?? $this->unparsedFallback($entry['sender'], $entry['clean_text']);
                }
            }
        }

        // Tahap 3: Simpan ke database + Rule Matching + Auto-Deduplikasi Transfer Internal
        foreach ($preparedItems as $entry) {
            $item = $entry['item'];
            $parsed = $entry['parsed'];
            $sender = $entry['sender'];
            $subject = $entry['subject'];

            $categoryId = $this->matchCategoryFromRules($merchantRules, $parsed['merchant_name']);
            $txDate = $this->parseDate($item['date'] ?? null);
            $walletId = $item['wallet_id']
                ?? $this->resolveWalletId($user, $wallets, $sender, (string) ($item['sender_name'] ?? ''));

            // Auto-Deduplikasi Transfer Internal:
            // Harus dompet berbeda, arah berlawanan (expense <-> income), nominal identik, selisih <= 15 menit
            $pairedTx = null;
            if ($parsed['amount'] > 0 && in_array($parsed['type'], ['expense', 'income'], true)) {
                $oppositeType = $parsed['type'] === 'expense' ? 'income' : 'expense';

                $pairedTx = Transaction::where('user_id', $user->id)
                    ->where('wallet_id', '!=', $walletId)
                    ->where('type', $oppositeType)
                    ->where('amount', $parsed['amount'])
                    ->whereNull('transfer_pair_id')
                    ->whereBetween('transaction_date', [
                        $txDate->copy()->subMinutes(15),
                        $txDate->copy()->addMinutes(15),
                    ])
                    ->first();
            }

            $isInternalTransfer = $pairedTx !== null || $parsed['type'] === 'transfer';
            $spfDkimVerified = (bool) ($item['spf_dkim_verified'] ?? false);
            $reviewStatus = ($parsed['ai_confidence'] >= 80 && $spfDkimVerified && $parsed['amount'] > 0)
                ? 'approved'
                : 'pending_review';

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $walletId,
                'category_id' => $categoryId,
                'gmail_message_id' => $entry['msg_id'],
                'type' => $parsed['type'],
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

            // Tandai transaksi pasangannya juga agar keduanya dikecualikan dari total budget & weekly summary
            if ($pairedTx !== null) {
                $pairedTx->update([
                    'is_internal_transfer' => true,
                    'transfer_pair_id' => $transaction->id,
                ]);
            }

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
     * Parsing 1 email langsung (berguna untuk testing via Tinker atau pemanggilan satuan).
     */
    public function parseEmail(string $sender, string $rawHtml, ?User $user = null): array
    {
        $cleanText = $this->sanitizer->sanitize($rawHtml);
        $parsed = $this->tryRegexParse($sender, $cleanText);

        if ($parsed === null) {
            $batchResult = $this->callGeminiBatchParser([
                [
                    'gmail_message_id' => 'single-email',
                    'sender' => $sender,
                    'clean_text' => $cleanText,
                ],
            ]);
            $parsed = $batchResult['single-email'] ?? $this->unparsedFallback($sender, $cleanText);
        }

        $rules = $user ? $user->merchantRules()->where('is_active', true)->get() : collect();
        $parsed['category_id'] = $user ? $this->matchCategoryFromRules($rules, $parsed['merchant_name']) : null;

        return $parsed;
    }

    /**
     * Layer 1: Zero-Token Regex untuk format notifikasi bank & e-wallet Indonesia.
     */
    private function tryRegexParse(string $sender, string $cleanText): ?array
    {
        $amount = $this->extractAmount($cleanText);
        if ($amount <= 0) {
            return null;
        }

        $merchant = $this->extractMerchant($cleanText);
        if ($merchant === null) {
            return null;
        }

        return [
            'merchant_name' => $merchant,
            'amount' => $amount,
            'type' => $this->detectTransactionType($cleanText),
            'ai_confidence' => 95,
            'parser_method' => 'regex',
            'masked_email_snippet' => mb_substr($cleanText, 0, 1500),
        ];
    }

    private function extractAmount(string $text): float
    {
        // Prioritas 1: nominal dengan label jelas (Nominal / Total / Jumlah / Sebesar)
        if (preg_match('/(?:Nominal|Jumlah|Total(?:\s+Bayar|\s+Pembayaran)?|Sebesar|Amount)\s*[:\-]?\s*(?:Rp\.?|IDR)\s*([\d.,]+)/i', $text, $m)) {
            return $this->parseIndonesianAmount($m[1]);
        }

        // Prioritas 2: format Rp / IDR pertama yang valid di body email
        if (preg_match('/(?:Rp\.?|IDR)\s*([\d]{1,3}(?:[.,]\d{3})+(?:[.,]\d{1,2})?|\d+(?:[.,]\d{1,2})?)/i', $text, $m)) {
            return $this->parseIndonesianAmount($m[1]);
        }

        return 0.0;
    }

    private function parseIndonesianAmount(string $rawNumber): float
    {
        $clean = trim($rawNumber);

        // Format Indonesia: 50.000 atau 1.250.500,50
        if (preg_match('/^\d{1,3}(?:\.\d{3})+(?:,\d{1,2})?$/', $clean)) {
            $normalized = str_replace(['.', ','], ['', '.'], $clean);

            return round((float) $normalized, 2);
        }

        // Format internasional: 50,000 atau 1,250,500.50
        if (preg_match('/^\d{1,3}(?:,\d{3})+(?:\.\d{1,2})?$/', $clean)) {
            $normalized = str_replace(',', '', $clean);

            return round((float) $normalized, 2);
        }

        // Angka polos dengan desimal koma: 50000,50
        if (preg_match('/^\d+,\d{1,2}$/', $clean)) {
            return round((float) str_replace(',', '.', $clean), 2);
        }

        // Angka polos: 50000 atau 50000.50
        $fallback = preg_replace('/[^\d.]/', '', $clean) ?? '0';

        return round((float) $fallback, 2);
    }

    private function extractMerchant(string $text): ?string
    {
        // Prioritas 1: label terstruktur pada notifikasi bank/e-wallet
        if (preg_match('/\b(?:Merchant|Nama\s+Merchant|Toko|Penerima|Kepada|Tujuan|Dari|Pengirim)\s*[:\-]\s*([^\n\r|;]{2,80}?)(?=(?:\.?\s+(?:Nominal|Jumlah|Total|Sebesar|Tanggal|Waktu|Status|Ref|Biaya|Saldo)\b|\s+(?:Rp\.?|IDR)\s*\d|\n|\r|\||;|$))/i', $text, $m)) {
            $candidate = trim(preg_replace('/\s+/', ' ', $m[1]) ?? $m[1]);
            $candidate = rtrim($candidate, " .,;:-");
            if ($candidate !== '' && ! preg_match('/^[\*\-\s]+$/', $candidate)) {
                return strtoupper(mb_substr($candidate, 0, 100));
            }
        }

        // Prioritas 2: daftar merchant/platform populer Indonesia
        $pattern = '/\b(' . implode('|', array_map(fn ($m) => preg_quote($m, '/'), self::KNOWN_MERCHANTS)) . ')\b/i';
        if (preg_match($pattern, $text, $m)) {
            return strtoupper(trim($m[1]));
        }

        return null;
    }

    private function detectTransactionType(string $text): string
    {
        $incomePatterns = [
            '/\b(?:dana\s+masuk|uang\s+masuk|transfer\s+masuk|berhasil\s+diterima|telah\s+diterima)\b/i',
            '/\b(?:top[\s\-]?up\s+berhasil|isi\s+saldo\s+berhasil|cashback|refund|setoran|kredit\s+rekening)\b/i',
        ];

        foreach ($incomePatterns as $pattern) {
            if (preg_match($pattern, $text) === 1) {
                return 'income';
            }
        }

        return 'expense';
    }

    /**
     * Layer 2: Kirim batch email ke Gemini API dengan Structured JSON Output.
     *
     * @param  array<int, array{gmail_message_id: string, sender: string, clean_text: string}>  $batch
     * @return array<string, array<string, mixed>>
     */
    private function callGeminiBatchParser(array $batch): array
    {
        $apiKey = (string) config('services.gemini.api_key', '');
        if ($apiKey === '' || str_starts_with($apiKey, 'your-')) {
            return [];
        }

        $model = (string) config('services.gemini.model', 'gemini-3.5-flash-lite');
        $endpoint = rtrim((string) config('services.gemini.endpoint', 'https://generativelanguage.googleapis.com/v1beta/models/'), '/');
        $url = "{$endpoint}/{$model}:generateContent";

        $emailPayload = array_map(fn (array $item) => [
            'gmail_message_id' => $item['gmail_message_id'],
            'sender' => $item['sender'],
            'body' => mb_substr($item['clean_text'], 0, 1200),
        ], $batch);

        $emailsJson = json_encode($emailPayload, JSON_UNESCAPED_UNICODE);

        $prompt = <<<PROMPT
Extract financial transaction details from the following sanitized Indonesian bank/e-wallet emails.
Rules:
- Return a strict JSON array with one object per email, matching each `gmail_message_id`.
- Object keys: `gmail_message_id` (string), `merchant` (string, concise merchant or counterparty name), `amount` (number in IDR, 0 if not a transaction/promo), `type` ("expense" for money leaving account including outgoing transfer/top-up, "income" for money entering account including incoming transfer/top-up/refund/cashback), `confidence` (integer 0-100; give < 70 for promotional/non-transaction emails or uncertain extractions).

Emails:
{$emailsJson}
PROMPT;

        $snippetsById = [];
        foreach ($batch as $item) {
            $snippetsById[$item['gmail_message_id']] = mb_substr($item['clean_text'], 0, 1500);
        }

        try {
            $response = Http::timeout(25)
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->post($url, [
                    'contents' => [['parts' => [['text' => $prompt]]]],
                    'generationConfig' => [
                        'responseMimeType' => 'application/json',
                    ],
                ]);

            if (! $response->successful()) {
                Log::warning('Gemini batch parser HTTP error.', [
                    'status' => $response->status(),
                    'body' => mb_substr($response->body(), 0, 300),
                ]);

                return [];
            }

            $jsonText = (string) $response->json('candidates.0.content.parts.0.text', '[]');
            $decoded = json_decode($jsonText, true);

            if (! is_array($decoded)) {
                return [];
            }

            // Jika Gemini mengembalikan single object alih-alih array of objects
            if (isset($decoded['gmail_message_id'])) {
                $decoded = [$decoded];
            }

            $results = [];
            foreach ($decoded as $row) {
                if (! is_array($row) || empty($row['gmail_message_id'])) {
                    continue;
                }

                $id = (string) $row['gmail_message_id'];
                if (! isset($snippetsById[$id])) {
                    continue;
                }

                $type = in_array($row['type'] ?? '', ['expense', 'income', 'transfer'], true)
                    ? $row['type']
                    : 'expense';

                $results[$id] = [
                    'merchant_name' => strtoupper(trim((string) ($row['merchant'] ?? 'UNKNOWN MERCHANT'))),
                    'amount' => max(0.0, round((float) ($row['amount'] ?? 0), 2)),
                    'type' => $type,
                    'ai_confidence' => max(0, min(100, (int) ($row['confidence'] ?? 70))),
                    'parser_method' => 'gemini',
                    'masked_email_snippet' => $snippetsById[$id],
                ];
            }

            return $results;
        } catch (\Throwable $e) {
            Log::warning('Gemini batch parser exception, fallback ke pending_review.', [
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }

    private function unparsedFallback(string $sender, string $cleanText): array
    {
        return [
            'merchant_name' => 'UNPARSED EMAIL (' . mb_substr($sender, 0, 60) . ')',
            'amount' => 0.0,
            'type' => 'expense',
            'ai_confidence' => 40,
            'parser_method' => 'gemini',
            'masked_email_snippet' => mb_substr($cleanText, 0, 1500),
        ];
    }

    private function matchCategoryFromRules(Collection $rules, string $merchant): ?int
    {
        foreach ($rules as $rule) {
            if ($rule->matches($merchant)) {
                return $rule->category_id;
            }
        }

        return null;
    }

    private function resolveWalletId(User $user, Collection &$wallets, string $sender, string $senderName = ''): int
    {
        $haystack = strtolower(str_replace(' ', '', $sender . ' ' . $senderName));

        foreach ($wallets as $wallet) {
            $providerKey = strtolower(str_replace(' ', '', (string) $wallet->provider));
            $nameKey = strtolower(str_replace(' ', '', (string) $wallet->name));

            if (($providerKey !== '' && str_contains($haystack, $providerKey)) ||
                ($nameKey !== '' && str_contains($haystack, $nameKey))) {
                return $wallet->id;
            }
        }

        $fallback = $wallets->first();
        if (! $fallback) {
            $fallback = Wallet::firstOrCreate(
                ['user_id' => $user->id, 'name' => 'Dompet Utama'],
                ['provider' => 'Cash', 'type' => 'cash', 'initial_balance' => 0, 'is_active' => true]
            );
            $wallets->push($fallback);
        }

        return $fallback->id;
    }

    private function parseDate(?string $dateHeader): Carbon
    {
        $timezone = config('app.timezone') === 'UTC' ? 'Asia/Jakarta' : config('app.timezone', 'Asia/Jakarta');

        if (! empty($dateHeader)) {
            try {
                return Carbon::parse($dateHeader)->setTimezone($timezone);
            } catch (\Throwable) {
                // Fall through
            }
        }

        return now($timezone);
    }
}