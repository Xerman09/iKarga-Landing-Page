<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Fleet\FleetDashboardController;
use App\Http\Controllers\Fleet\FleetReportExportController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Partner\PartnerDashboardController;
use App\Http\Controllers\Pilot\PilotAnalyticsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::post('/demo-requests', [LandingController::class, 'storeDemoRequest'])
    ->middleware('throttle:auth')
    ->name('landing.demo-requests.store');

Route::middleware(['auth', 'partner.access'])
    ->prefix('partner')
    ->name('partner.')
    ->group(function (): void {
        Route::get('/', [PartnerDashboardController::class, 'index'])->name('dashboard');
    });

Route::middleware(['auth', 'admin.access', 'mfa.required'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/moderation', [ModerationController::class, 'index'])->name('moderation.index');
        Route::get('/moderation/reports/{priceReport}/photo', [ModerationController::class, 'photo'])
            ->name('moderation.photo');
    });

Route::middleware(['auth', 'fleet.access', 'mfa.required'])
    ->prefix('fleet')
    ->name('fleet.')
    ->group(function (): void {
        Route::get('/', [FleetDashboardController::class, 'index'])->name('dashboard');
        Route::get('/reports/export', [FleetReportExportController::class, 'export'])->name('reports.export');
    });

Route::middleware(['auth', 'pilot.access', 'mfa.required'])
    ->prefix('pilot')
    ->name('pilot.')
    ->group(function (): void {
        Route::get('/', [PilotAnalyticsController::class, 'index'])->name('analytics');
    });
