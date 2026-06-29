<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Pluggable WhatsApp gateway. Disabled by default; when enabled it POSTs to a
 * configurable third-party gateway. Failures are logged, never thrown, so the
 * reminder pipeline is not blocked by a gateway outage.
 */
class WhatsAppService
{
    public function isEnabled(): bool
    {
        return (bool) config('services.whatsapp.enabled');
    }

    public function send(string $phone, string $message): bool
    {
        if (! $this->isEnabled()) {
            Log::info('WhatsApp disabled — message not sent', ['phone' => $phone]);

            return false;
        }

        $url = config('services.whatsapp.url');
        $token = config('services.whatsapp.token');

        if (empty($url)) {
            Log::warning('WhatsApp gateway URL not configured.');

            return false;
        }

        try {
            $response = Http::withToken($token)
                ->asJson()
                ->post($url, [
                    'phone' => $this->normalize($phone),
                    'message' => $message,
                ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('WhatsApp send failed', ['error' => $e->getMessage()]);

            return false;
        }
    }

    private function normalize(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }
}
