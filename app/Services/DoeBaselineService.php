<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\DoeBaseline;
use Carbon\Carbon;
use InvalidArgumentException;
use RuntimeException;

class DoeBaselineService
{
    /**
     * Supported Philippine fuel grades.
     *
     * @var list<string>
     */
    public const FUEL_GRADES = [
        'diesel',
        'unleaded_91',
        'premium_95',
        'premium_97',
        'kerosene',
    ];

    /**
     * Upsert weekly DOE prevailing retail baseline records.
     *
     * @param  list<array<string, mixed>>  $rows
     */
    public function importRows(array $rows): int
    {
        $imported = 0;

        foreach ($rows as $row) {
            $city = trim((string) ($row['city'] ?? ''));
            $fuelType = strtolower(trim((string) ($row['fuel_type'] ?? '')));
            $prevailingPrice = isset($row['prevailing_price']) ? (float) $row['prevailing_price'] : 0.0;

            if ($city === '' || ! in_array($fuelType, self::FUEL_GRADES, true) || $prevailingPrice <= 0.0) {
                throw new InvalidArgumentException(
                    sprintf('Invalid DOE baseline row: city="%s", fuel_type="%s", price="%s"', $city, $fuelType, (string) ($row['prevailing_price'] ?? ''))
                );
            }

            $brand = isset($row['brand']) && trim((string) $row['brand']) !== ''
                ? trim((string) $row['brand'])
                : null;

            $effectiveDate = isset($row['effective_date']) && trim((string) $row['effective_date']) !== ''
                ? Carbon::parse((string) $row['effective_date'])->toDateString()
                : now('Asia/Manila')->toDateString();

            DoeBaseline::query()->updateOrCreate(
                [
                    'city' => $city,
                    'brand' => $brand,
                    'fuel_type' => $fuelType,
                    'effective_date' => $effectiveDate,
                ],
                [
                    'province' => isset($row['province']) && trim((string) $row['province']) !== ''
                        ? trim((string) $row['province'])
                        : null,
                    'prevailing_price' => number_format($prevailingPrice, 2, '.', ''),
                    'min_price' => isset($row['min_price']) && $row['min_price'] !== ''
                        ? number_format((float) $row['min_price'], 2, '.', '')
                        : null,
                    'max_price' => isset($row['max_price']) && $row['max_price'] !== ''
                        ? number_format((float) $row['max_price'], 2, '.', '')
                        : null,
                    'weekly_delta' => number_format((float) ($row['weekly_delta'] ?? 0.0), 2, '.', ''),
                    'is_deleted' => false,
                ]
            );

            $imported++;
        }

        return $imported;
    }

    /**
     * Import weekly DOE prevailing prices from a CSV file with header row:
     * city,province,brand,fuel_type,prevailing_price,min_price,max_price,weekly_delta,effective_date
     */
    public function importFromCsv(string $filePath): int
    {
        if (! is_file($filePath) || ! is_readable($filePath)) {
            throw new RuntimeException(sprintf('DOE baseline CSV file is not readable: %s', $filePath));
        }

        $handle = fopen($filePath, 'rb');
        if ($handle === false) {
            throw new RuntimeException(sprintf('Unable to open DOE baseline CSV file: %s', $filePath));
        }

        $headers = fgetcsv($handle);
        if (! is_array($headers)) {
            fclose($handle);

            return 0;
        }

        $normalizedHeaders = array_map(
            fn (mixed $header): string => strtolower(trim((string) $header)),
            $headers
        );

        $rows = [];
        while (($data = fgetcsv($handle)) !== false) {
            if (count($data) !== count($normalizedHeaders)) {
                continue;
            }

            /** @var array<string, mixed> $assoc */
            $assoc = array_combine($normalizedHeaders, $data);
            $rows[] = $assoc;
        }

        fclose($handle);

        return $this->importRows($rows);
    }

    /**
     * Resolve the latest active DOE baseline for a city + fuel grade (preferring exact brand match).
     */
    public function getActiveBaseline(string $city, string $fuelType, ?string $brand = null): ?DoeBaseline
    {
        $fuelType = strtolower(trim($fuelType));

        if ($brand !== null && trim($brand) !== '') {
            $brandMatch = DoeBaseline::query()
                ->where('is_deleted', false)
                ->whereRaw('LOWER(city) = ?', [strtolower(trim($city))])
                ->whereRaw('LOWER(brand) = ?', [strtolower(trim($brand))])
                ->where('fuel_type', $fuelType)
                ->orderByDesc('effective_date')
                ->orderByDesc('id')
                ->first();

            if ($brandMatch !== null) {
                return $brandMatch;
            }
        }

        return DoeBaseline::query()
            ->where('is_deleted', false)
            ->whereRaw('LOWER(city) = ?', [strtolower(trim($city))])
            ->where('fuel_type', $fuelType)
            ->orderByDesc('effective_date')
            ->orderByDesc('id')
            ->first();
    }
}
