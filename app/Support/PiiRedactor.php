<?php

declare(strict_types=1);

namespace App\Support;

class PiiRedactor
{
    /** @var list<string> */
    private const SENSITIVE_KEYS = [
        'password',
        'password_confirmation',
        'email',
        'phone',
        'mobile',
        'token',
        'access_token',
        'authorization',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'credit_card',
        'api_key',
        'secret',
    ];

    /**
     * Recursively redact PII and secrets from error log / Sentry context payloads.
     *
     * @param  array<string|int, mixed>  $payload
     * @return array<string|int, mixed>
     */
    public static function redact(array $payload): array
    {
        $sanitized = [];

        foreach ($payload as $key => $value) {
            $normalizedKey = strtolower((string) $key);

            if (in_array($normalizedKey, self::SENSITIVE_KEYS, true)) {
                $sanitized[$key] = '[REDACTED]';

                continue;
            }

            if (is_array($value)) {
                $sanitized[$key] = self::redact($value);

                continue;
            }

            if (is_string($value)) {
                $sanitized[$key] = self::redactString($value);

                continue;
            }

            $sanitized[$key] = $value;
        }

        return $sanitized;
    }

    public static function redactString(string $text): string
    {
        // Redact email addresses
        $text = (string) preg_replace('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', '[REDACTED_EMAIL]', $text);

        // Redact Bearer tokens
        $text = (string) preg_replace('/Bearer\s+[A-Za-z0-9\-._~+\/]+=*/i', 'Bearer [REDACTED_TOKEN]', $text);

        return $text;
    }
}
