<?php

namespace App\Services;

use App\Models\SyncLog;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Throwable;

class GmailIngestionService
{
    private const GMAIL_API_BASE = 'https://gmail.googleapis.com/gmail/v1/users/me';

    public function __construct(
        private GoogleTokenService $tokenService,
        private HybridParserService $hybridParser,
    ) {}

    public function syncForUser(User $user, string $triggerType = 'scheduled'): SyncLog
    {
        $syncLog = $user->syncLogs()->create([
            'trigger_type' => $triggerType,
            'status' => 'running',
            'emails_scanned' => 0,
            'transactions_created' => 0,
            'transactions_skipped' => 0,
            'started_at' => now(),
        ]);

        try {
            $activeWhitelists = $user->senderWhitelists()
                ->where('is_active', true)
                ->get();

            if ($activeWhitelists->isEmpty()) {
                $syncLog->update([
                    'status' => 'success',
                    'finished_at' => now(),
                ]);

                return $syncLog->fresh();
            }

            $accessToken = $this->tokenService->getValidAccessToken($user);
            $query = $this->buildGmailQuery($activeWhitelists->pluck('sender_email_or_domain')->all(), $user->last_synced_at?->timestamp);

            $listResponse = Http::withToken($accessToken)
                ->get(self::GMAIL_API_BASE . '/messages', [
                    'q' => $query,
                    'maxResults' => 50,
                ]);

            if ($listResponse->failed()) {
                throw new \RuntimeException('Gmail list request failed: ' . $listResponse->body());
            }

            $messages = $listResponse->json('messages', []);
            $scanned = 0;
            $skipped = 0;
            $ingestedPayloads = [];

            foreach ($messages as $messageRef) {
                $messageId = $messageRef['id'];
                $scanned++;

                if (Transaction::where('gmail_message_id', $messageId)->exists()) {
                    $skipped++;
                    continue;
                }

                $detailResponse = Http::withToken($accessToken)
                    ->get(self::GMAIL_API_BASE . "/messages/{$messageId}", [
                        'format' => 'full',
                    ]);

                if ($detailResponse->failed()) {
                    $skipped++;
                    continue;
                }

                $payload = $detailResponse->json();
                $headers = $this->extractHeaders($payload['payload']['headers'] ?? []);

                if (! $this->passesSpfAndDkim($headers['authentication-results'] ?? '')) {
                    $skipped++;
                    continue;
                }

                $matchedWhitelist = $this->matchWhitelist($headers['from'] ?? '', $activeWhitelists);

                if (! $matchedWhitelist) {
                    $skipped++;
                    continue;
                }

                $ingestedPayloads[] = [
                    'gmail_message_id' => $messageId,
                    'wallet_id' => $matchedWhitelist->wallet_id,
                    'sender_name' => $matchedWhitelist->sender_name,
                    'from' => $headers['from'] ?? '',
                    'subject' => $headers['subject'] ?? '',
                    'date' => $headers['date'] ?? null,
                    'spf_dkim_verified' => true,
                    'raw_body' => $this->extractBody($payload['payload'] ?? []),
                ];

                $matchedWhitelist->update(['last_synced_at' => now()]);
            }

            $parserStats = $this->hybridParser->ingestPayloads($user, $ingestedPayloads);
            $user->update(['last_synced_at' => now()]);

            $syncLog->update([
                'status' => 'success',
                'emails_scanned' => $scanned,
                'transactions_created' => $parserStats['created'],
                'transactions_skipped' => $skipped + $parserStats['skipped'],
                'finished_at' => now(),
            ]);
        } catch (Throwable $e) {
            $syncLog->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'finished_at' => now(),
            ]);
        }

        return $syncLog->fresh();
    }

    private function buildGmailQuery(array $senders, ?int $afterTimestamp): string
    {
        $fromFilter = 'from:(' . implode(' OR ', $senders) . ')';

        if ($afterTimestamp) {
            return "{$fromFilter} after:{$afterTimestamp}";
        }

        return "{$fromFilter} newer_than:30d";
    }

    private function extractHeaders(array $headers): array
    {
        $map = [];
        $authResults = [];

        foreach ($headers as $header) {
            $name = strtolower($header['name'] ?? '');
            if ($name === '') {
                continue;
            }

            if ($name === 'authentication-results') {
                $authResults[] = $header['value'] ?? '';
                continue;
            }

            $map[$name] = $header['value'] ?? '';
        }

        // Ambil header Authentication-Results dari Google (mx.google.com) jika ada,
        // agar tidak tertimpa header internal milik gateway pengirim.
        $googleAuth = collect($authResults)->first(
            fn (string $value) => str_contains(strtolower($value), 'mx.google.com')
        );

        $map['authentication-results'] = $googleAuth ?? ($authResults[0] ?? '');

        return $map;
    }

    private function passesSpfAndDkim(string $authResults): bool
    {
        $normalized = strtolower($authResults);

        return str_contains($normalized, 'spf=pass')
            && str_contains($normalized, 'dkim=pass');
    }

    private function matchWhitelist(string $fromHeader, $whitelists)
    {
        $normalizedFrom = strtolower($fromHeader);

        return $whitelists->first(function ($item) use ($normalizedFrom) {
            return str_contains($normalizedFrom, strtolower($item->sender_email_or_domain));
        });
    }

    private function extractBody(array $payload): string
    {
        if (! empty($payload['body']['data'])) {
            return $this->decodeBase64Url($payload['body']['data']);
        }

        foreach ($payload['parts'] ?? [] as $part) {
            $mime = $part['mimeType'] ?? '';
            if (in_array($mime, ['text/plain', 'text/html'], true) && ! empty($part['body']['data'])) {
                return $this->decodeBase64Url($part['body']['data']);
            }
            if (! empty($part['parts'])) {
                $nested = $this->extractBody($part);
                if ($nested !== '') {
                    return $nested;
                }
            }
        }

        return '';
    }

    private function decodeBase64Url(string $data): string
    {
        return (string) base64_decode(strtr($data, '-_', '+/'));
    }
}