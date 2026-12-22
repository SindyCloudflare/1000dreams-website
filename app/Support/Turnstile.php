<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;

class Turnstile
{
    /**
     * Verify a Turnstile token received from the frontend.
     */
    public static function verify(?string $token): bool
    {
        if (! config('turnstile.enabled')) {
            return true;
        }

        $secretKey = config('turnstile.secret_key');

        if (! $token || ! $secretKey) {
            return false;
        }

        $response = Http::post(config('turnstile.verify_url'), [
            'secret' => $secretKey,
            'response' => $token,
        ]);

        if (! $response->successful()) {
            return false;
        }

        $data = $response->json();

        return (bool) ($data['success'] ?? false);
    }
}
