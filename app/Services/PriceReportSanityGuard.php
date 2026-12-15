<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Station;

class PriceReportSanityGuard
{
    /**
     * Maximum allowed +/- deviation in PHP from the active city DOE baseline
     * before a report is automatically quarantined instead of publishing live.
     */
    public const MAX_DEVIATION_PHP = 9.00;

    public function __construct(
        private readonly DoeBaselineService $doeBaselineService
    ) {}

    /**
     * Evaluate submitted or OCR-extracted fuel prices against active city DOE baselines.
     *
     * @param  array<string, float>  $gradePrices
     * @return array{
     *     passed: bool,
     *     outliers: array<string, array{reported: float, baseline: float, deviation: float}>
     * }
     */
    public function evaluate(Station $station, array $gradePrices, float $maxDeviationPhp = self::MAX_DEVIATION_PHP): array
    {
        $outliers = [];

        foreach ($gradePrices as $grade => $reportedPrice) {
            $baseline = $this->doeBaselineService->getActiveBaseline($station->city, $grade, $station->brand);
            if ($baseline === null) {
                continue;
            }

            $baselinePrice = (float) $baseline->prevailing_price;
            $deviation = round(abs($reportedPrice - $baselinePrice), 2);

            if ($deviation > $maxDeviationPhp) {
                $outliers[$grade] = [
                    'reported' => round($reportedPrice, 2),
                    'baseline' => round($baselinePrice, 2),
                    'deviation' => $deviation,
                ];
            }
        }

        return [
            'passed' => $outliers === [],
            'outliers' => $outliers,
        ];
    }
}
