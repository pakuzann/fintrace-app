<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MerchantRule;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewQueueController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $items = Transaction::with(['wallet', 'category'])
            ->where('user_id', $request->user()->id)
            ->where('review_status', 'pending_review')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(20);

        return response()->json($items);
    }

    public function approve(Request $request, Transaction $transaction): JsonResponse
    {
        $userId = $request->user()->id;

        if ($transaction->user_id !== $userId) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke transaksi ini.',
            ], 403);
        }

        $validated = $request->validate([
            'wallet_id' => ['sometimes', 'integer', 'exists:wallets,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'type' => ['sometimes', Rule::in(['income', 'expense', 'transfer'])], // <--- DIUBAH
            'amount' => ['sometimes', 'numeric', 'min:0.01'],
            'merchant_name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_internal_transfer' => ['sometimes', 'boolean'],
            'create_rule' => ['nullable', 'boolean'],
        ]);

        if (isset($validated['wallet_id'])) {
            $walletOwned = Wallet::where('id', $validated['wallet_id'])
                ->where('user_id', $userId)
                ->exists();

            if (! $walletOwned) {
                return response()->json([
                    'message' => 'Wallet tidak valid atau bukan milikmu.',
                ], 422);
            }
        }

        if (! empty($validated['category_id'])) {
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
        }

        $updateData = collect($validated)->except('create_rule')->toArray();
        $updateData['review_status'] = 'approved';

        $transaction->update($updateData);
        $transaction->refresh();

        if (! empty($validated['create_rule']) && $transaction->category_id && $transaction->merchant_name) {
            MerchantRule::firstOrCreate(
                [
                    'user_id' => $userId,
                    'merchant_pattern' => $transaction->merchant_name,
                    'match_type' => 'contains',
                ],
                [
                    'category_id' => $transaction->category_id,
                    'is_active' => true,
                ]
            );
        }

        return response()->json([
            'message' => 'Transaksi disetujui dan masuk ke daftar transaksi.',
            'data' => $transaction->load(['wallet', 'category']),
        ]);
    }

    public function dismiss(Request $request, Transaction $transaction): JsonResponse
    {
        if ($transaction->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke transaksi ini.',
            ], 403);
        }

        $transaction->update([
            'review_status' => 'dismissed',
        ]);

        return response()->json([
            'message' => 'Transaksi diabaikan dari antrean review.',
            'data' => $transaction->fresh(),
        ]);
    }
}