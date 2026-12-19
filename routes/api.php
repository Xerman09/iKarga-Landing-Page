<?php

declare(strict_types=1);

use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\V1\AccountDeletionController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\FleetAllowanceController;
use App\Http\Controllers\Api\V1\FleetWhitelistController;
use App\Http\Controllers\Api\V1\PriceReportController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\StationController;
use App\Support\ApiResponse;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class)->name('api.health');

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::prefix('auth')->name('auth.')->group(function (): void {
        Route::post('/register', [AuthController::class, 'register'])
            ->middleware('throttle:auth')
            ->name('register');

        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:auth')
            ->name('login');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->middleware('auth:sanctum')
            ->name('logout');
    });

    Route::get('/app/version', function () {
        return ApiResponse::success([
            'latest_version' => (string) config('services.mobile.latest_version', '1.0.4'),
            'min_supported_version' => '1.0.0',
            'release_notes' => (string) config('services.mobile.release_notes', ''),
        ]);
    })->name('app.version');

    Route::prefix('stations')->name('stations.')->group(function (): void {
        Route::get('/nearby', [StationController::class, 'nearby'])->name('nearby');
        Route::get('/{station}', [StationController::class, 'show'])->name('show');
    });

    Route::post('/webhooks/partner-feed', function () {
        return ApiResponse::success(['received' => true]);
    })->middleware('webhook.signed')->name('webhooks.partner-feed');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/me', [ProfileController::class, 'show'])->name('me.show');
        Route::patch('/me/preferences', [ProfileController::class, 'updatePreferences'])
            ->name('me.preferences.update');
        Route::delete('/me', [AccountDeletionController::class, 'destroy'])
            ->middleware('throttle:auth')
            ->name('me.destroy');

        Route::post('/stations/{station}/price-reports', [PriceReportController::class, 'store'])
            ->middleware('throttle:reports')
            ->name('stations.price-reports.store');

        Route::get('/fleet/whitelisted-stations', [FleetWhitelistController::class, 'index'])
            ->name('fleet.whitelisted-stations.index');

        Route::post('/fleet/allowances', [FleetAllowanceController::class, 'disburse'])
            ->middleware(['mfa.required', 'idempotency.required'])
            ->name('fleet.allowances.disburse');

        Route::post('/fleet/allowances/{allowance}/liquidate', [FleetAllowanceController::class, 'liquidate'])
            ->middleware(['idempotency.required'])
            ->name('fleet.allowances.liquidate');

        Route::post('/fleet/allowances/{allowance}/approve', [FleetAllowanceController::class, 'approve'])
            ->middleware(['mfa.required', 'idempotency.required'])
            ->name('fleet.allowances.approve');
    });
});
