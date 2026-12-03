<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SenderWhitelist;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SenderWhitelistController extends Controller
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

        $whitelists = $user->senderWhitelists()
            ->with('wallet:id,name,provider,type,is_active')
            ->latest()
            ->get();

        $recentSyncLogs = $user->syncLogs()
            ->latest('started_at')
            ->limit(20)
            ->get();

        return response()->json([
            'sync_settings' => [
                'sync_interval_hours' => $user->sync_interval_hours,
                'last_synced_at' => $user->last_synced_at,
                'gmail_connected_at' => $user->gmail_connected_at,
            ],
            'whitelists' => $whitelists,
            'sync_logs' => $recentSyncLogs,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);

        $validated = $request->validate([
            'wallet_id' => [
                'nullable',
                Rule::exists('wallets', 'id')->where('user_id', $user->id),
            ],
            'sender_name' => ['required', 'string', 'max:100'],
            'sender_email_or_domain' => [
                'required',
                'string',
                'max:150',
                Rule::unique('sender_whitelists', 'sender_email_or_domain')->where('user_id', $user->id),
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $whitelist = $user->senderWhitelists()->create([
            'wallet_id' => $validated['wallet_id'] ?? null,
            'sender_name' => $validated['sender_name'],
            'sender_email_or_domain' => strtolower(trim($validated['sender_email_or_domain'])),
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json([
            'message' => 'Sender added to whitelist successfully.',
            'data' => $whitelist->load('wallet:id,name,provider,type,is_active'),
        ], 201);
    }

    public function update(Request $request, SenderWhitelist $senderWhitelist): JsonResponse
    {
        $user = $this->resolveUser($request);
        abort_unless($senderWhitelist->user_id === $user->id, 403, 'Unauthorized.');

        $validated = $request->validate([
            'wallet_id' => [
                'nullable',
                Rule::exists('wallets', 'id')->where('user_id', $user->id),
            ],
            'sender_name' => ['sometimes', 'required', 'string', 'max:100'],
            'sender_email_or_domain' => [
                'sometimes',
                'required',
                'string',
                'max:150',
                Rule::unique('sender_whitelists', 'sender_email_or_domain')
                    ->where('user_id', $user->id)
                    ->ignore($senderWhitelist->id),
            ],
            'is_active' => ['sometimes', 'boolean'],
            'last_synced_at' => ['nullable', 'date'],
        ]);

        if (isset($validated['sender_email_or_domain'])) {
            $validated['sender_email_or_domain'] = strtolower(trim($validated['sender_email_or_domain']));
        }

        $senderWhitelist->update($validated);

        return response()->json([
            'message' => 'Sender whitelist updated successfully.',
            'data' => $senderWhitelist->fresh()->load('wallet:id,name,provider,type,is_active'),
        ]);
    }

    public function destroy(Request $request, SenderWhitelist $senderWhitelist): JsonResponse
    {
        $user = $this->resolveUser($request);
        abort_unless($senderWhitelist->user_id === $user->id, 403, 'Unauthorized.');

        $senderWhitelist->delete();

        return response()->json([
            'message' => 'Sender removed from whitelist successfully.',
        ]);
    }

    public function updateSyncSettings(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);

        $validated = $request->validate([
            'sync_interval_hours' => ['sometimes', 'integer', 'min:1', 'max:24'],
            'last_synced_at' => ['nullable', 'date'],
        ]);

        $user->update($validated);

        return response()->json([
            'message' => 'Sync settings updated successfully.',
            'sync_settings' => [
                'sync_interval_hours' => $user->sync_interval_hours,
                'last_synced_at' => $user->last_synced_at,
                'gmail_connected_at' => $user->gmail_connected_at,
            ],
        ]);
    }

    public function syncLogs(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);

        return response()->json(
            $user->syncLogs()->latest('started_at')->paginate(20)
        );
    }
}