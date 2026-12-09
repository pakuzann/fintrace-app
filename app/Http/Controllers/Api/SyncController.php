<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SyncUserGmailJob;
use App\Models\User;
use App\Services\GmailIngestionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    private function resolveUser(Request $request): User
    {
        if ($request->user()) {
            return $request->user();
        }

        abort_unless(app()->isLocal(), 401, 'Unauthenticated.');

        return User::whereNotNull('google_access_token')->firstOrFail();
    }

    public function syncNow(Request $request, GmailIngestionService $ingestionService): JsonResponse
    {
        $user = $this->resolveUser($request);

        if (! $user->google_access_token) {
            return response()->json([
                'message' => 'Gmail account is not connected.',
            ], 422);
        }

        // Gunakan ?immediate=true saat testing cepat tanpa menunggu queue worker
        if ($request->boolean('immediate')) {
            $log = $ingestionService->syncForUser($user, 'manual');

            return response()->json([
                'message' => 'Manual Gmail sync completed.',
                'sync_log' => $log,
            ]);
        }

        SyncUserGmailJob::dispatch($user, 'manual');

        return response()->json([
            'message' => 'Manual Gmail sync queued successfully.',
        ], 202);
    }
}