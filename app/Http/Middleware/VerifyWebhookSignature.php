<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyWebhookSignature
{
    public const MAX_SKEW_SECONDS = 300;

    /**
     * Verify HMAC-SHA256 webhook signature (X-iKarga-Signature + X-iKarga-Timestamp).
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $secret = (string) config('services.webhooks.signing_secret', '');
        if ($secret === '') {
            return ApiResponse::error('WEBHOOK_SECRET_UNCONFIGURED', 'Webhook signing secret is not configured.', 500);
        }

        $timestamp = (string) $request->header('X-iKarga-Timestamp', '');
        $signatureHeader = (string) $request->header('X-iKarga-Signature', '');

        if ($timestamp === '' || ! ctype_digit($timestamp) || $signatureHeader === '') {
            return ApiResponse::error('INVALID_WEBHOOK_SIGNATURE', 'Missing or malformed webhook signature headers.', 401);
        }

        if (abs(time() - (int) $timestamp) > self::MAX_SKEW_SECONDS) {
            return ApiResponse::error('WEBHOOK_TIMESTAMP_EXPIRED', 'Webhook timestamp is outside the allowed replay window.', 401);
        }

        $provided = str_starts_with($signatureHeader, 'sha256=')
            ? substr($signatureHeader, 7)
            : $signatureHeader;

        $expected = hash_hmac('sha256', $timestamp.'.'.$request->getContent(), $secret);

        if (! hash_equals($expected, $provided)) {
            return ApiResponse::error('INVALID_WEBHOOK_SIGNATURE', 'Webhook HMAC-SHA256 signature verification failed.', 401);
        }

        return $next($request);
    }
}
