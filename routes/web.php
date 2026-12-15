<?php

declare(strict_types=1);

use App\Http\Controllers\LandingController;
use App\Http\Controllers\Partner\PartnerDashboardController;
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
