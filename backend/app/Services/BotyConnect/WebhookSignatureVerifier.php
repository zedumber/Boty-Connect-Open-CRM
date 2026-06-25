<?php

namespace App\Services\BotyConnect;

class WebhookSignatureVerifier
{
    public function verify(
        string $rawBody,
        string $timestamp,
        string $signature,
        string $secret,
    ): bool {
        if (! ctype_digit($timestamp)) {
            return false;
        }

        if (abs(now()->timestamp - (int) $timestamp) > config('services.boty_connect.webhook_tolerance')) {
            return false;
        }

        $expected = hash_hmac('sha256', "{$timestamp}.{$rawBody}", $secret);

        return hash_equals($expected, $signature);
    }
}
