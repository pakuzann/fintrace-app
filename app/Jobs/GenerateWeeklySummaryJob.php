<?php

namespace App\Jobs;

use App\Models\Transaction;
use App\Models\User;
use App\Models\WeeklySummary;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GenerateWeeklySummaryJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public ?int $userId = null,
        public ?string $weekStartDate = null,
        public ?string $weekEndDate = null,
    ) {}

    public function handle(): void
    {
        $timezone = config('app.timezone') === 'UTC' ? 'Asia/Jakarta' : config('app.timezone', 'Asia/Jakarta');

        $start = $this->weekStartDate
            ? Carbon::parse($this->weekStartDate, $timezone)->startOfDay()
            : now($timezone)->subWeek()->startOfWeek(Carbon::MONDAY)->startOfDay();

        $end = $this->weekEndDate
            ? Carbon::parse($this->weekEndDate, $timezone)->endOfDay()
            : $start->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();

        if ($this->userId !== null) {
            $user = User::find($this->userId);
            if ($user) {
                $this->generateForUser($user, $start, $end);
            }

            return;
        }

        User::chunkById(50, function ($users) use ($start, $end) {
            foreach ($users as $user) {
                $this->generateForUser($user, $start, $end);
            }
        });
    }

    private function generateForUser(User $user, Carbon $start, Carbon $end): void
    {
        $baseQuery = Transaction::query()
            ->where('transactions.user_id', $user->id)
            ->where('transactions.review_status', 'approved')
            ->where('transactions.is_internal_transfer', false)
            ->whereBetween('transactions.transaction_date', [$start, $end]);

        $totals = (clone $baseQuery)
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS total_income,
                COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS total_expense,
                COUNT(*) AS transaction_count
            ")
            ->first();

        $totalIncome = (float) ($totals->total_income ?? 0);
        $totalExpense = (float) ($totals->total_expense ?? 0);
        $txCount = (int) ($totals->transaction_count ?? 0);

        // Hitung perbandingan Week-over-Week (minggu sebelumnya)
        $prevStart = $start->copy()->subWeek();
        $prevEnd = $end->copy()->subWeek();

        $prevTotals = Transaction::query()
            ->where('user_id', $user->id)
            ->where('review_status', 'approved')
            ->where('is_internal_transfer', false)
            ->whereBetween('transaction_date', [$prevStart, $prevEnd])
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS total_income,
                COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS total_expense
            ")
            ->first();

        $prevIncome = (float) ($prevTotals->total_income ?? 0);
        $prevExpense = (float) ($prevTotals->total_expense ?? 0);

        $weekOverWeek = [
            'previous_week_start' => $prevStart->toDateString(),
            'previous_week_end' => $prevEnd->toDateString(),
            'previous_income' => $prevIncome,
            'previous_expense' => $prevExpense,
            'income_change_amount' => round($totalIncome - $prevIncome, 2),
            'expense_change_amount' => round($totalExpense - $prevExpense, 2),
            'income_change_percent' => $prevIncome > 0 ? round((($totalIncome - $prevIncome) / $prevIncome) * 100, 1) : null,
            'expense_change_percent' => $prevExpense > 0 ? round((($totalExpense - $prevExpense) / $prevExpense) * 100, 1) : null,
        ];

        $byCategory = (clone $baseQuery)
            ->leftJoin('categories', 'transactions.category_id', '=', 'categories.id')
            ->select(
                DB::raw("COALESCE(categories.name, 'Tanpa Kategori') AS category_name"),
                'transactions.type',
                DB::raw('COUNT(*) AS count'),
                DB::raw('SUM(transactions.amount) AS total')
            )
            ->groupBy('categories.name', 'transactions.type')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'category' => $row->category_name,
                'type' => $row->type,
                'count' => (int) $row->count,
                'total' => (float) $row->total,
            ])
            ->values()
            ->all();

        $topMerchants = (clone $baseQuery)
            ->where('type', 'expense')
            ->select(
                'merchant_name',
                DB::raw('COUNT(*) AS count'),
                DB::raw('SUM(amount) AS total')
            )
            ->groupBy('merchant_name')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(fn ($row) => [
                'merchant' => $row->merchant_name,
                'count' => (int) $row->count,
                'total' => (float) $row->total,
            ])
            ->values()
            ->all();

        $sqlAggregates = [
            'transaction_count' => $txCount,
            'net_cashflow' => round($totalIncome - $totalExpense, 2),
            'week_over_week' => $weekOverWeek,
            'by_category' => $byCategory,
            'top_expense_merchants' => $topMerchants,
        ];

        $narrative = $this->generateNarrative(
            $start->toDateString(),
            $end->toDateString(),
            $totalIncome,
            $totalExpense,
            $sqlAggregates
        );

        // Sesuai unique(['user_id', 'week_start_date']) di migrasi
        WeeklySummary::updateOrCreate(
            [
                'user_id' => $user->id,
                'week_start_date' => $start->toDateString(),
            ],
            [
                'week_end_date' => $end->toDateString(),
                'total_income' => $totalIncome,
                'total_expense' => $totalExpense,
                'sql_aggregates' => $sqlAggregates,
                'ai_narrative' => $narrative,
                'generated_at' => now(),
            ]
        );
    }

    private function generateNarrative(
        string $startDate,
        string $endDate,
        float $totalIncome,
        float $totalExpense,
        array $aggregates
    ): string {
        if ($aggregates['transaction_count'] === 0) {
            return "Belum ada transaksi yang tercatat pada periode {$startDate} sampai {$endDate}.";
        }

        $apiKey = (string) config('services.gemini.api_key', '');
        $model = (string) config('services.gemini.model', 'gemini-3.5-flash-lite');
        $endpoint = rtrim((string) config('services.gemini.endpoint', 'https://generativelanguage.googleapis.com/v1beta/models/'), '/');

        $fallback = sprintf(
            'Periode %s s.d. %s: total pemasukan Rp %s dan pengeluaran Rp %s (%d transaksi).',
            $startDate,
            $endDate,
            number_format($totalIncome, 0, ',', '.'),
            number_format($totalExpense, 0, ',', '.'),
            $aggregates['transaction_count']
        );

        if ($apiKey === '' || str_starts_with($apiKey, 'your-')) {
            return $fallback;
        }

        $payloadJson = json_encode([
            'period' => "{$startDate} to {$endDate}",
            'total_income_idr' => $totalIncome,
            'total_expense_idr' => $totalExpense,
            'net_cashflow_idr' => $aggregates['net_cashflow'],
            'transaction_count' => $aggregates['transaction_count'],
            'week_over_week' => $aggregates['week_over_week'],
            'by_category' => $aggregates['by_category'],
            'top_expense_merchants' => $aggregates['top_expense_merchants'],
        ], JSON_UNESCAPED_UNICODE);

        $prompt = <<<PROMPT
Kamu adalah asisten keuangan pribadi Fintrace. Buat ringkasan mingguan singkat dalam bahasa Indonesia (maksimal 3 kalimat) berdasarkan data SQL terverifikasi berikut.
Aturan ketat:
- Gunakan HANYA angka yang ada di data JSON di bawah, jangan mengarang angka baru.
- Sebutkan perbandingan pemasukan vs pengeluaran, perubahan dibanding minggu lalu jika data previous_expense > 0, dan pos pengeluaran terbesar jika ada.
- Akhiri dengan 1 saran praktis singkat.

Data:
{$payloadJson}
PROMPT;

        try {
            $response = Http::timeout(20)
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->post("{$endpoint}/{$model}:generateContent", [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                            ],
                        ],
                    ],
                ]);

            if ($response->successful()) {
                $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                if (is_string($text) && trim($text) !== '') {
                    return trim($text);
                }
            } else {
                Log::warning('Gemini weekly narrative HTTP error.', [
                    'status' => $response->status(),
                    'body' => mb_substr($response->body(), 0, 300),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Gemini weekly narrative gagal, pakai fallback.', [
                'error' => $e->getMessage(),
            ]);
        }

        return $fallback;
    }
}
