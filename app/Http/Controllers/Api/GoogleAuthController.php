<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->stateless()
            ->scopes([
                'openid',
                'profile',
                'email',
                'https://www.googleapis.com/auth/gmail.readonly',
            ])
            ->with([
                'access_type' => 'offline',
                'prompt' => 'consent select_account',
            ])
            ->redirect();
    }

    public function callback(): JsonResponse
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'google_id' => $googleUser->getId(),
                'name' => $googleUser->getName(),
                'avatar' => $googleUser->getAvatar(),
                'google_access_token' => $googleUser->token,
                'google_token_expires_at' => now()->addSeconds((int) ($googleUser->expiresIn ?? 3600)),
                'gmail_connected_at' => now(),
            ]
        );

        if (! empty($googleUser->refreshToken)) {
            $user->update([
                'google_refresh_token' => $googleUser->refreshToken,
            ]);
        }

        $apiToken = $user->createToken('fintrace-web')->plainTextToken;

        return response()->json([
            'message' => 'Google OAuth connected successfully.',
            'token' => $apiToken,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'gmail_connected_at' => $user->gmail_connected_at,
                'has_refresh_token' => ! empty($user->google_refresh_token),
            ],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'user' => $user,
            'gmail_connected' => ! empty($user->google_access_token),
        ]);
    }
}