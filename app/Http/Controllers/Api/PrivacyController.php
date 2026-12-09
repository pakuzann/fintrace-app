<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\GoogleTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrivacyController extends Controller
{
    public function __construct(private GoogleTokenService $googleTokenService) {}

    private function resolveUser(Request $request): User
    {
        if ($request->user()) {
            return $request->user();
        }

        abort_unless(app()->isLocal(), 401, 'Unauthenticated.');

        return User::firstOrFail();
    }

    public function revokeGmail(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);

        $this->googleTokenService->revokeToken($user);

        return response()->json([
            'message' => 'Gmail access revoked and OAuth tokens deleted.',
        ]);
    }

    public function deleteAllData(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);

        $this->googleTokenService->revokeToken($user);

        DB::transaction(function () use ($user) {
            // Hapus transactions lebih dulu karena foreign key wallet_id memakai restrictOnDelete
            $user->transactions()->delete();
            $user->senderWhitelists()->delete();
            $user->syncLogs()->delete();
            $user->wallets()->delete();
            $user->tokens()->delete();
            $user->delete();
        });

        return response()->json([
            'message' => 'All user data and Gmail permissions have been permanently deleted.',
        ]);
    }
}