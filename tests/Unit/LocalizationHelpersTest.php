<?php

declare(strict_types=1);

use App\Support\CurrencyFormatter;
use App\Support\DateFormatter;

it('formats currencies with thousand separators, 2 decimals, and proper symbols', function (): void {
    expect(CurrencyFormatter::format(1250, 'PHP'))->toBe('₱1,250.00');
    expect(CurrencyFormatter::format('1250.00', 'USD'))->toBe('$1,250.00');
    expect(CurrencyFormatter::format(-45.5, 'PHP'))->toBe('-₱45.50');
    expect(CurrencyFormatter::format(58.75, 'php'))->toBe('₱58.75');
});

it('converts UTC timestamps to the user timezone in human-readable format', function (): void {
    // 2026-12-14 22:00:00 UTC === 2026-12-15 06:00:00 Asia/Manila (UTC+8)
    $utcTimestamp = '2026-12-14 22:00:00';

    expect(DateFormatter::format($utcTimestamp, 'Asia/Manila'))
        ->toBe('Dec 15, 2026 • 6:00 AM');

    expect(DateFormatter::format($utcTimestamp, 'America/New_York'))
        ->toBe('Dec 14, 2026 • 5:00 PM');

    expect(DateFormatter::formatDate($utcTimestamp, 'Asia/Manila'))
        ->toBe('Dec 15, 2026');
});
