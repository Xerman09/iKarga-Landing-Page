<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Fleet;
use App\Support\CurrencyFormatter;
use App\Support\DateFormatter;

class FleetAuditReportExporter
{
    public function __construct(
        private readonly FleetSavingsAggregator $aggregator
    ) {}

    public function generateCsv(Fleet $fleet, int $periodDays = 30, string $currency = 'PHP'): string
    {
        $summary = $this->aggregator->summarizeFleet((int) $fleet->id, now()->subDays($periodDays));

        $stream = fopen('php://temp', 'rb+');
        if ($stream === false) {
            return '';
        }

        fputcsv($stream, [
            'Fleet Name',
            'Fleet Code',
            'Period Days',
            'Unit Plate',
            'Vehicle Type',
            'Fuel Grade',
            'Driver',
            'Refuels',
            'Liters',
            'Actual Spend ('.$currency.')',
            'Baseline Spend ('.$currency.')',
            'Net Savings ('.$currency.')',
        ]);

        foreach ($summary['per_unit'] as $unit) {
            fputcsv($stream, [
                self::csvSafe($fleet->name),
                self::csvSafe($fleet->code),
                $periodDays,
                self::csvSafe($unit['plate_number']),
                self::csvSafe($unit['vehicle_type']),
                self::csvSafe($unit['fuel_type']),
                self::csvSafe($unit['driver_name'] ?? 'Unassigned'),
                $unit['refuel_count'],
                number_format($unit['liters'], 2, '.', ''),
                number_format($unit['actual_spend'], 2, '.', ''),
                number_format($unit['baseline_spend'], 2, '.', ''),
                number_format($unit['savings'], 2, '.', ''),
            ]);
        }

        fputcsv($stream, [
            self::csvSafe($fleet->name),
            self::csvSafe($fleet->code),
            $periodDays,
            'FLEET TOTAL',
            '',
            '',
            '',
            $summary['refuel_count'],
            number_format($summary['total_liters'], 2, '.', ''),
            number_format($summary['actual_spend'], 2, '.', ''),
            number_format($summary['baseline_spend'], 2, '.', ''),
            number_format($summary['total_savings'], 2, '.', ''),
        ]);

        rewind($stream);
        $csv = (string) stream_get_contents($stream);
        fclose($stream);

        return $csv;
    }

    /**
     * Neutralize spreadsheet formula injection (CWE-1236): a user-controlled text
     * cell starting with =, +, -, @, tab or carriage return is prefixed with a
     * single quote so Excel/Sheets treat it as text. Numeric values pass through.
     */
    public static function csvSafe(mixed $value): string
    {
        $text = (string) ($value ?? '');

        if ($text === '' || is_numeric($text)) {
            return $text;
        }

        return in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'".$text : $text;
    }

    /**
     * Generate a standards-compliant PDF 1.4 financial audit report.
     */
    public function generatePdf(
        Fleet $fleet,
        int $periodDays = 30,
        string $currency = 'PHP',
        string $timezone = DateFormatter::DEFAULT_TIMEZONE
    ): string {
        $summary = $this->aggregator->summarizeFleet((int) $fleet->id, now()->subDays($periodDays));
        $generatedAt = DateFormatter::format(now(), $timezone);

        $lines = [
            'iKarga Fleet Financial Audit Report (Powered by USIntellix)',
            sprintf('Fleet: %s (%s) | Window: Last %d Days | Generated: %s', $fleet->name, $fleet->code, $periodDays, $generatedAt),
            str_repeat('-', 86),
            sprintf(
                'Totals: %d Units | %d Refuels | %.2f L | Actual: %s | Baseline: %s | Net Savings: %s (%.2f%%)',
                $summary['vehicle_count'],
                $summary['refuel_count'],
                $summary['total_liters'],
                $this->asciiCurrency($summary['actual_spend'], $currency),
                $this->asciiCurrency($summary['baseline_spend'], $currency),
                $this->asciiCurrency($summary['total_savings'], $currency),
                $summary['savings_rate_pct']
            ),
            str_repeat('-', 86),
            'PLATE         | FUEL         | LITERS   | ACTUAL        | BASELINE      | SAVINGS',
        ];

        foreach (array_slice($summary['per_unit'], 0, 40) as $unit) {
            $lines[] = sprintf(
                '%-13s | %-12s | %8.2f | %-13s | %-13s | %s',
                substr($unit['plate_number'], 0, 13),
                substr($unit['fuel_type'], 0, 12),
                $unit['liters'],
                $this->asciiCurrency($unit['actual_spend'], $currency),
                $this->asciiCurrency($unit['baseline_spend'], $currency),
                $this->asciiCurrency($unit['savings'], $currency)
            );
        }

        return $this->buildMinimalPdf($lines);
    }

    private function asciiCurrency(float $amount, string $currency): string
    {
        $code = strtoupper($currency);
        $formatted = CurrencyFormatter::format($amount, $code);

        // Replace peso Unicode symbol with ASCII PHP for standard PDF Type1 Helvetica encoding
        return str_replace('₱', 'PHP ', $formatted);
    }

    /**
     * @param  list<string>  $lines
     */
    private function buildMinimalPdf(array $lines): string
    {
        $contentParts = ['BT', '/F1 9 Tf', '40 760 Td', '14 TL'];
        foreach ($lines as $index => $line) {
            $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            $contentParts[] = $index === 0 ? "({$escaped}) Tj" : "T* ({$escaped}) Tj";
        }
        $contentParts[] = 'ET';
        $stream = implode("\n", $contentParts)."\n";
        $streamLength = strlen($stream);

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            4 => "<< /Length {$streamLength} >>\nstream\n{$stream}endstream",
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }
}
