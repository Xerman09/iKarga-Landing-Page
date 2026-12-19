<?php

declare(strict_types=1);

use App\Http\Controllers\AccountDeletionWebController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\AppDownloadController;
use App\Http\Controllers\Fleet\FleetDashboardController;
use App\Http\Controllers\Fleet\FleetReportExportController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\Partner\PartnerDashboardController;
use App\Http\Controllers\Pilot\PilotAnalyticsController;
use App\Http\Controllers\UnsubscribeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/download/android', [AppDownloadController::class, 'android'])->name('download.android');
Route::post('/demo-requests', [LandingController::class, 'storeDemoRequest'])
    ->middleware('throttle:auth')
    ->name('landing.demo-requests.store');

Route::prefix('legal')
    ->name('legal.')
    ->group(function (): void {
        Route::get('/privacy', [LegalController::class, 'privacy'])->name('privacy');
        Route::get('/terms', [LegalController::class, 'terms'])->name('terms');
        Route::get('/refund', [LegalController::class, 'refund'])->name('refund');
        Route::get('/cookies', [LegalController::class, 'cookies'])->name('cookies');
    });

Route::get('/unsubscribe/{token}', UnsubscribeController::class)->name('email.unsubscribe');

Route::middleware('auth')->post('/account/delete', [AccountDeletionWebController::class, 'destroy'])
    ->name('account.destroy');

Route::middleware(['auth', 'partner.access', 'mfa.required'])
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
