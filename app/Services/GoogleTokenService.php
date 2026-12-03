<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleTokenService
{
    public function getValidAccessToken(User $user): string
    {
        if (! $user->google_access_token) {
            throw new RuntimeException('Gmail account is not connected.');
        }

        $isExpired = ! $user->google_token_expires_at
            || $user->google_token_expires_at->subMinutes(5)->isPast();

        if (! $isExpired) {
            return $user->google_access_token;
        }

        return $this->refreshAccessToken($user);
    }

    public function refreshAccessToken(User $user): string
    {
        if (! $user->google_refresh_token) {
            throw new RuntimeException('Missing Google refresh token. Please reconnect Gmail.');
        }

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'refresh_token' => $user->google_refresh_token,
            'grant_type' => 'refresh_token',
        ]);

        if ($response->failed()) {
            throw new RuntimeException('Failed to refresh Google access token: ' . $response->body());
        }

        $data = $response->json();

        $user->update([
            'google_access_token' => $data['access_token'],
            'google_token_expires_at' => now()->addSeconds((int) ($data['expires_in'] ?? 3600)),
        ]);

        return $data['access_token'];
    }

    public function revokeToken(User $user): void
    {
        $token = $user->google_refresh_token ?: $user->google_access_token;

        if ($token) {
            Http::asForm()->post('https://oauth2.googleapis.com/revoke', [
                'token' => $token,
            ]);
        }

        $user->update([
            'google_access_token' => null,
            'google_refresh_token' => null,
            'google_token_expires_at' => null,
            'gmail_connected_at' => null,
        ]);
    }
}