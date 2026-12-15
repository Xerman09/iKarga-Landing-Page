<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class TurnstileVerifier
{
    public function verify(?string $token, ?string $remoteIp = null): bool
    {
        $secret = (string) config('services.turnstile.secret_key', '');

        // When no Turnstile secret is configured in local development, allow submission
        // while production strictly configures TURNSTILE_SECRET_KEY.
        if ($secret === '' || $secret === 'your_cloudflare_turnstile_secret_key_here') {
            return app()->environment('local', 'testing');
        }

        if ($token === null || trim($token) === '') {
            return false;
        }

        try {
            $verifyUrl = (string) config(
                'services.turnstile.verify_url',
                'https://challenges.cloudflare.com/turnstile/v0/siteverify'
            );

            $response = Http::asForm()
                ->timeout(10)
                ->post($verifyUrl, [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $remoteIp,
                ]);

            return $response->successful() && (bool) $response->json('success', false);
        } catch (Throwable) {
            return false;
        }
    }
}
