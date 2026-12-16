<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Transaction::with(['wallet', 'category'])
            ->where('user_id', $request->user()->id);

        if ($request->filled('review_status')) {
            $query->where('review_status', $request->review_status);
        } else {
            $query->where('review_status', 'approved');
        }

        // <--- DIUBAH (1): tambah 'transfer'
        if ($request->filled('type') && in_array($request->type, ['income', 'expense', 'transfer'], true)) {
            $query->where('type', $request->type);
        }

        if ($request->filled('wallet_id')) {
            $query->where('wallet_id', $request->integer('wallet_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        // <--- DIUBAH (2): ganti ilike jadi LOWER(...) LIKE agar jalan di PostgreSQL & SQLite
        if ($request->filled('search')) {
            $keyword = '%' . mb_strtolower($request->search) . '%';
            $query->where(function ($q) use ($keyword) {
                $q->whereRaw('LOWER(merchant_name) LIKE ?', [$keyword])
                  ->orWhereRaw('LOWER(description) LIKE ?', [$keyword]);
            });
        }

        $perPage = min(max($request->integer('per_page', 20), 1), 100);

        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json($transactions);
    }

    public function store(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'wallet_id' => ['required', 'integer', 'exists:wallets,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'type' => ['required', Rule::in(['income', 'expense', 'transfer'])], // <--- DIUBAH (3)
            'amount' => ['required', 'numeric', 'min:0.01'],
            'merchant_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'transaction_date' => ['required', 'date'],
            'is_internal_transfer' => ['nullable', 'boolean'],
        ]);

        $walletOwned = Wallet::where('id', $validated['wallet_id'])
            ->where('user_id', $userId)
            ->exists();

        if (! $walletOwned) {
            return response()->json([
                'message' => 'Wallet tidak ditemukan atau bukan milikmu.',
            ], 422);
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

        $transaction = Transaction::create([
            'user_id' => $userId,
            'wallet_id' => $validated['wallet_id'],
            'category_id' => $validated['category_id'] ?? null,
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'merchant_name' => $validated['merchant_name'],
            'description' => $validated['description'] ?? null,
            'transaction_date' => $validated['transaction_date'],
            'source' => 'manual',
            'parser_method' => 'manual',
            'ai_confidence' => 100,
            'review_status' => 'approved',
            'is_internal_transfer' => $validated['is_internal_transfer'] ?? false,
            'spf_dkim_verified' => true,
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil dicatat.',
            'data' => $transaction->load(['wallet', 'category']),
        ], 201);
    }

    public function show(Request $request, Transaction $transaction): JsonResponse
    {
        if ($transaction->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke transaksi ini.',
            ], 403);
        }

        return response()->json([
            'data' => $transaction->load(['wallet', 'category']),
        ]);
    }

    public function update(Request $request, Transaction $transaction): JsonResponse
    {
        $userId = $request->user()->id;

        if ($transaction->user_id !== $userId) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke transaksi ini.',
            ], 403);
        }

        $validated = $request->validate([
            'wallet_id' => ['sometimes', 'required', 'integer', 'exists:wallets,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'type' => ['sometimes', 'required', Rule::in(['income', 'expense', 'transfer'])], // <--- DIUBAH (4)
            'amount' => ['sometimes', 'required', 'numeric', 'min:0.01'],
            'merchant_name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'transaction_date' => ['sometimes', 'required', 'date'],
            'is_internal_transfer' => ['sometimes', 'boolean'],
        ]);

        if (isset($validated['wallet_id'])) {
            $walletOwned = Wallet::where('id', $validated['wallet_id'])
                ->where('user_id', $userId)
                ->exists();

            if (! $walletOwned) {
                return response()->json([
                    'message' => 'Wallet tidak ditemukan atau bukan milikmu.',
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

        $transaction->update($validated);

        return response()->json([
            'message' => 'Transaksi berhasil diperbarui.',
            'data' => $transaction->fresh()->load(['wallet', 'category']),
        ]);
    }

    public function destroy(Request $request, Transaction $transaction): JsonResponse
    {
        if ($transaction->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke transaksi ini.',
            ], 403);
        }

        $transaction->delete();

        return response()->json([
            'message' => 'Transaksi berhasil dihapus.',
        ]);
    }
}