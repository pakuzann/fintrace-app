<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subscription;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Subscription::with(['wallet', 'category'])
            ->where('user_id', $request->user()->id);

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->filled('billing_cycle') && in_array($request->billing_cycle, ['weekly', 'monthly', 'yearly'], true)) {
            $query->where('billing_cycle', $request->billing_cycle);
        }

        $subscriptions = $query
            ->orderBy('next_due_date')
            ->get();

        return response()->json([
            'data' => $subscriptions,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'wallet_id' => ['nullable', 'integer', 'exists:wallets,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'billing_cycle' => ['nullable', Rule::in(['weekly', 'monthly', 'yearly'])],
            'next_due_date' => ['required', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (! empty($validated['wallet_id'])) {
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

        $subscription = Subscription::create([
            'user_id' => $userId,
            'wallet_id' => $validated['wallet_id'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'name' => $validated['name'],
            'amount' => $validated['amount'],
            'billing_cycle' => $validated['billing_cycle'] ?? 'monthly',
            'next_due_date' => $validated['next_due_date'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json([
            'message' => 'Langganan berhasil ditambahkan.',
            'data' => $subscription->load(['wallet', 'category']),
        ], 201);
    }

    public function show(Request $request, Subscription $subscription): JsonResponse
    {
        if ($subscription->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke langganan ini.',
            ], 403);
        }

        return response()->json([
            'data' => $subscription->load(['wallet', 'category']),
        ]);
    }

    public function update(Request $request, Subscription $subscription): JsonResponse
    {
        $userId = $request->user()->id;

        if ($subscription->user_id !== $userId) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke langganan ini.',
            ], 403);
        }

        $validated = $request->validate([
            'wallet_id' => ['nullable', 'integer', 'exists:wallets,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'amount' => ['sometimes', 'required', 'numeric', 'min:0.01'],
            'billing_cycle' => ['sometimes', 'required', Rule::in(['weekly', 'monthly', 'yearly'])],
            'next_due_date' => ['sometimes', 'required', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if (! empty($validated['wallet_id'])) {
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

        if (isset($validated['amount']) && (float) $validated['amount'] !== (float) $subscription->amount) {
            $validated['previous_amount'] = $subscription->amount;
        }

        $subscription->update($validated);

        return response()->json([
            'message' => 'Langganan berhasil diperbarui.',
            'data' => $subscription->fresh()->load(['wallet', 'category']),
        ]);
    }

    public function destroy(Request $request, Subscription $subscription): JsonResponse
    {
        if ($subscription->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Kamu tidak punya akses ke langganan ini.',
            ], 403);
        }

        $subscription->delete();

        return response()->json([
            'message' => 'Langganan berhasil dihapus.',
        ]);
    }
}