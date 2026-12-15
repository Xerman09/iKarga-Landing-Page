<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\Fleet;
use App\Services\FleetAuditReportExporter;
use App\Support\DateFormatter;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class GenerateFleetAuditReportJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $fleetId,
        public readonly string $format = 'csv',
        public readonly int $periodDays = 30,
        public readonly string $currency = 'PHP',
        public readonly string $timezone = DateFormatter::DEFAULT_TIMEZONE,
        public readonly ?int $requestedBy = null
    ) {
        $this->onQueue('exports');
    }

    public function handle(FleetAuditReportExporter $exporter): void
    {
        $fleet = Fleet::query()->where('is_deleted', false)->find($this->fleetId);
        if ($fleet === null) {
            return;
        }

        $format = strtolower($this->format) === 'pdf' ? 'pdf' : 'csv';
        $content = $format === 'pdf'
            ? $exporter->generatePdf($fleet, $this->periodDays, $this->currency, $this->timezone)
            : $exporter->generateCsv($fleet, $this->periodDays, $this->currency);

        $path = sprintf(
            'fleet-reports/%d/audit-%dd-%s.%s',
            $fleet->id,
            $this->periodDays,
            now()->format('YmdHis'),
            $format
        );

        Storage::disk('local')->put($path, $content);

        AuditLog::query()->create([
            'actor_id' => $this->requestedBy,
            'action' => 'fleet.report.generated',
            'auditable_type' => Fleet::class,
            'auditable_id' => $fleet->id,
            'new_values' => [
                'format' => $format,
                'period_days' => $this->periodDays,
                'storage_path' => $path,
            ],
        ]);
    }
}
