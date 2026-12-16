<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()->id;
        $month = $request->integer('month', now()->month);
        $year = $request->integer('year', now()->year);

        $budgets = Budget::with('category')
            ->where('user_id', $userId)
            ->where('month', $month)
            ->where('year', $year)
            ->get()
            ->map(fn (Budget $budget) => $this->appendUsageStats($budget));

        return response()->json([
            'month' => $month,
            'year' => $year,
            'data' => $budgets,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'limit_amount' => ['required', 'numeric', 'min:0.01'],
            'alert_threshold_percent' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $categoryAllowed = Category::where('id', $validated['category_id'])
            ->where(function ($q) use ($userId) {
                $q->whereNull('user_id')->orWhere('user_id', $userId);
            })
            ->exists();

        if (! $categoryAllowed) {
            return response()->json([
                'message' => 'Kategori tidak valid atau bukan milikmu.',
            ], 422);
        }

        $exists = Budget::where('user_id', $userId)
            ->where('category_id', $validated['category_id'])
            ->where('month', $validated['month'])
            ->where('year', $validated['year'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Anggaran untuk kategori, bulan, dan tahun ini sudah ada.',
            ], 422);
        }

        $budget = Budget::create([
            'user_id' => $userId,
            'category_id' => $validated['category_id'],
            'month' => $validated['month'],
            'year' => $validated['year'],
            'limit_amount' => $validated['limit_amount'],
            'alert_threshold_percent' => $validated['alert_threshold_percent'] ?? 80,
        ]);

        return response()->json([
            'message' => 'Anggaran berhasil dibuat.',
            'data' => $this->appendUsageStats($budget->load('category')),
        ], 201);
    }

    public function show(Request $request, Budget $budget): JsonResponse
    {
        if ($budget->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke anggaran ini.',
            ], 403);
        }

        return response()->json([
            'data' => $this->appendUsageStats($budget->load('category')),
        ]);
    }

    public function update(Request $request, Budget $budget): JsonResponse
    {
        if ($budget->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke anggaran ini.',
            ], 403);
        }

        $validated = $request->validate([
            'limit_amount' => ['sometimes', 'required', 'numeric', 'min:0.01'],
            'alert_threshold_percent' => ['sometimes', 'required', 'integer', 'min:1', 'max:100'],
        ]);

        $budget->update($validated);

        return response()->json([
            'message' => 'Anggaran berhasil diperbarui.',
            'data' => $this->appendUsageStats($budget->fresh()->load('category')),
        ]);
    }

    public function destroy(Request $request, Budget $budget): JsonResponse
    {
        if ($budget->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke anggaran ini.',
            ], 403);
        }

        $budget->delete();

        return response()->json([
            'message' => 'Anggaran berhasil dihapus.',
        ]);
    }

    private function appendUsageStats(Budget $budget): array
    {
        $spent = (float) Transaction::where('user_id', $budget->user_id)
            ->where('category_id', $budget->category_id)
            ->where('type', 'expense')
            ->where('review_status', 'approved')
            ->where('is_internal_transfer', false)
            ->whereMonth('transaction_date', $budget->month)
            ->whereYear('transaction_date', $budget->year)
            ->sum('amount');

        $limit = (float) $budget->limit_amount;
        $usagePercent = $limit > 0 ? round(($spent / $limit) * 100, 1) : 0.0;

        return array_merge($budget->toArray(), [
            'spent_amount' => $spent,
            'remaining_amount' => max(0, $limit - $spent),
            'usage_percent' => $usagePercent,
            'is_over_threshold' => $usagePercent >= $budget->alert_threshold_percent,
            'is_exceeded' => $spent > $limit,
        ]);
    }
}