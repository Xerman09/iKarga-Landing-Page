<?php

declare(strict_types=1);

namespace App\Support;

class CurrencyFormatter
{
    /**
     * Supported currency symbols keyed by ISO-4217 currency code.
     *
     * @var array<string, string>
     */
    public const SYMBOLS = [
        'PHP' => '₱',
        'USD' => '$',
        'EUR' => '€',
        'SGD' => 'S$',
        'JPY' => '¥',
        'GBP' => '£',
    ];

    public static function format(int|float|string $amount, string $currency = 'PHP', int $decimals = 2): string
    {
        $code = strtoupper(trim($currency));
        $symbol = self::SYMBOLS[$code] ?? ($code.' ');
        $numeric = (float) $amount;

        $isNegative = $numeric < 0;
        $formatted = number_format(abs($numeric), $decimals, '.', ',');

        return ($isNegative ? '-' : '').$symbol.$formatted;
    }

    public static function symbol(string $currency = 'PHP'): string
    {
        $code = strtoupper(trim($currency));

        return self::SYMBOLS[$code] ?? $code;
    }

    /**
     * @return list<string>
     */
    public static function supportedCodes(): array
    {
        return array_keys(self::SYMBOLS);
    }
}
