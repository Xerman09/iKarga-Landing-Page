<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\Carbon;
use DateTimeInterface;
use DateTimeZone;

class DateFormatter
{
    public const DEFAULT_TIMEZONE = 'Asia/Manila';

    public const HUMAN_DATETIME_FORMAT = 'M j, Y • g:i A';

    public const HUMAN_DATE_FORMAT = 'M j, Y';

    public static function format(
        DateTimeInterface|string $timestamp,
        ?string $timezone = null,
        string $format = self::HUMAN_DATETIME_FORMAT
    ): string {
        $tz = self::resolveTimezone($timezone);

        $carbon = $timestamp instanceof DateTimeInterface
            ? Carbon::instance($timestamp)
            : Carbon::parse($timestamp, 'UTC');

        return $carbon->copy()->setTimezone($tz)->format($format);
    }

    public static function formatDate(DateTimeInterface|string $timestamp, ?string $timezone = null): string
    {
        return self::format($timestamp, $timezone, self::HUMAN_DATE_FORMAT);
    }

    public static function resolveTimezone(?string $timezone): string
    {
        if ($timezone !== null && in_array($timezone, DateTimeZone::listIdentifiers(), true)) {
            return $timezone;
        }

        return (string) config('app.timezone', self::DEFAULT_TIMEZONE);
    }
}
