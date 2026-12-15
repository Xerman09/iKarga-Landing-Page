<?php

use App\Http\Middleware\CorrelationIdMiddleware;
use App\Http\Middleware\EnsureFleetRole;
use App\Http\Middleware\EnsurePartnerRole;
use App\Http\Middleware\EnsurePilotRole;
use App\Http\Middleware\EnsurePrivilegedMfaEnabled;
use App\Http\Middleware\EnsureSuperAdminRole;
use App\Http\Middleware\RequireIdempotencyKey;
use App\Http\Middleware\SecurityHeadersMiddleware;
use App\Http\Middleware\VerifyWebhookSignature;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->statefulApi();
        $middleware->append(CorrelationIdMiddleware::class);
        $middleware->append(SecurityHeadersMiddleware::class);
        $middleware->alias([
            'mfa.required' => EnsurePrivilegedMfaEnabled::class,
            'partner.access' => EnsurePartnerRole::class,
            'admin.access' => EnsureSuperAdminRole::class,
            'fleet.access' => EnsureFleetRole::class,
            'pilot.access' => EnsurePilotRole::class,
            'idempotency.required' => RequireIdempotencyKey::class,
            'webhook.signed' => VerifyWebhookSignature::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
