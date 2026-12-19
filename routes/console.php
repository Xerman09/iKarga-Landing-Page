<?php

declare(strict_types=1);

use App\Jobs\ApplyTuesdayPriceAdjustmentJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function (): void {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new ApplyTuesdayPriceAdjustmentJob)
    ->weeklyOn(2, '06:00')
    ->timezone('Asia/Manila')
    ->name('ikarga:tuesday-price-adjustment')
    ->withoutOverlapping();

Schedule::command('sanctum:prune-expired --hours=24')
    ->daily()
    ->timezone('Asia/Manila')
    ->name('ikarga:prune-expired-tokens');
