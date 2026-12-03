<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    private function resolveUser(Request $request): User
    {
        if ($request->user()) {
            return $request->user();
        }

        abort_unless(app()->isLocal(), 401, 'Unauthenticated.');

        return User::firstOrFail();
    }

    public function index(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);

        $query = $user->wallets()
            ->with(['senderWhitelists:id,wallet_id,sender_name,sender_email_or_domain,is_active'])
            ->withCount('transactions')
            ->latest();

        if ($request->boolean('active_only')) {
            $query->where('is_active', true);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'provider' => ['required', 'string', 'max:50'],
            'type' => ['required', 'in:bank,e_wallet,cash'],
            'account_label' => ['nullable', 'string', 'max:100'],
            'initial_balance' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $wallet = $user->wallets()->create([
            'name' => $validated['name'],
            'provider' => $validated['provider'],
            'type' => $validated['type'],
            'account_label' => $validated['account_label'] ?? null,
            'initial_balance' => $validated['initial_balance'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json([
            'message' => 'Wallet created successfully.',
            'data' => $wallet->load('senderWhitelists:id,wallet_id,sender_name,sender_email_or_domain,is_active'),
        ], 201);
    }

    public function show(Request $request, Wallet $wallet): JsonResponse
    {
        $user = $this->resolveUser($request);
        abort_unless($wallet->user_id === $user->id, 403, 'Unauthorized.');

        return response()->json([
            'data' => $wallet->load('senderWhitelists:id,wallet_id,sender_name,sender_email_or_domain,is_active')
                ->loadCount('transactions'),
        ]);
    }

    public function update(Request $request, Wallet $wallet): JsonResponse
    {
        $user = $this->resolveUser($request);
        abort_unless($wallet->user_id === $user->id, 403, 'Unauthorized.');

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'provider' => ['sometimes', 'required', 'string', 'max:50'],
            'type' => ['sometimes', 'required', 'in:bank,e_wallet,cash'],
            'account_label' => ['nullable', 'string', 'max:100'],
            'initial_balance' => ['sometimes', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $wallet->update($validated);

        return response()->json([
            'message' => 'Wallet updated successfully.',
            'data' => $wallet->fresh()->load('senderWhitelists:id,wallet_id,sender_name,sender_email_or_domain,is_active'),
        ]);
    }

    public function destroy(Request $request, Wallet $wallet): JsonResponse
    {
        $user = $this->resolveUser($request);
        abort_unless($wallet->user_id === $user->id, 403, 'Unauthorized.');

        if ($wallet->transactions()->exists()) {
            return response()->json([
                'message' => 'Cannot delete wallet with existing linked transactions. Set is_active to false instead.',
                'linked_transactions_count' => $wallet->transactions()->count(),
            ], 422);
        }

        $wallet->delete();

        return response()->json([
            'message' => 'Wallet deleted successfully.',
        ]);
    }
}