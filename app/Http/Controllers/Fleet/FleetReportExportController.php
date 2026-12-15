<?php

declare(strict_types=1);

namespace App\Http\Controllers\Fleet;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateFleetAuditReportJob;
use App\Models\Fleet;
use App\Models\User;
use App\Services\FleetAuditReportExporter;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class FleetReportExportController extends Controller
{
    public function __construct(
        private readonly FleetAuditReportExporter $exporter
    ) {}

    public function export(Request $request): Response|JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $fleetId = $user->hasRole('super_admin') && $request->integer('fleet_id') > 0
            ? $request->integer('fleet_id')
            : (int) ($user->fleet_id ?? 0);

        $fleet = Fleet::query()->where('is_deleted', false)->findOrFail($fleetId);
        Gate::forUser($user)->authorize('view', $fleet);

        $format = strtolower((string) $request->query('format', 'csv')) === 'pdf' ? 'pdf' : 'csv';
        $periodParam = strtolower((string) $request->query('period', 'monthly'));
        $periodDays = $periodParam === 'weekly' ? 7 : 30;
        $currency = $user->currency ?: 'PHP';
        $timezone = $user->timezone ?: 'Asia/Manila';

        if ($request->boolean('queued') || $fleet->vehicles()->count() > 100) {
            GenerateFleetAuditReportJob::dispatch(
                fleetId: (int) $fleet->id,
                format: $format,
                periodDays: $periodDays,
                currency: $currency,
                timezone: $timezone,
                requestedBy: (int) $user->id
            );

            return ApiResponse::success([
                'queued' => true,
                'format' => $format,
                'period_days' => $periodDays,
            ], [], 202);
        }

        $filename = sprintf('ikarga-fleet-%s-%s.%s', strtolower($fleet->code), $periodParam, $format);

        if ($format === 'pdf') {
            $pdf = $this->exporter->generatePdf($fleet, $periodDays, $currency, $timezone);

            return response($pdf, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => sprintf('attachment; filename="%s"', $filename),
            ]);
        }

        $csv = $this->exporter->generateCsv($fleet, $periodDays, $currency);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => sprintf('attachment; filename="%s"', $filename),
        ]);
    }
}
