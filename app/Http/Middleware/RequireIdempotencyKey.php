<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireIdempotencyKey
{
    /**
     * Strictly enforce a non-empty Idempotency-Key header on financial mutation endpoints.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('Idempotency-Key');

        if (! is_string($key) || strlen(trim($key)) < 8 || strlen(trim($key)) > 128) {
            return ApiResponse::error(
                'IDEMPOTENCY_KEY_REQUIRED',
                'A valid Idempotency-Key header (8 to 128 characters) is mandatory for this financial mutation.',
                400
            );
        }

        return $next($request);
    }
}
