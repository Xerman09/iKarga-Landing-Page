<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pilot;

use App\Http\Controllers\Controller;
use App\Models\Fleet;
use App\Models\RefuelLog;
use App\Models\User;
use App\Support\CurrencyFormatter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PilotAnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $currency = $user->currency ?: 'PHP';

        $windowDays = (int) $request->query('window', '30');
        if (! in_array($windowDays, [30, 60, 90], true)) {
            $windowDays = 30;
        }

        $since = now()->subDays($windowDays);

        $aggregate = RefuelLog::query()
            ->where('is_deleted', false)
            ->where('created_at', '>=', $since)
            ->selectRaw('COUNT(*) as refuel_count')
            ->selectRaw('COUNT(DISTINCT fleet_id) as participating_fleets')
            ->selectRaw('SUM(liters) as total_liters')
            ->selectRaw('SUM(total_amount) as actual_spend')
            ->selectRaw('SUM(savings_amount) as total_savings')
            ->first();

        $totalLiters = round((float) ($aggregate->total_liters ?? 0.0), 2);
        $actualSpend = round((float) ($aggregate->actual_spend ?? 0.0), 2);
        $totalSavings = round((float) ($aggregate->total_savings ?? 0.0), 2);
        $refuelCount = (int) ($aggregate->refuel_count ?? 0);
        $participatingFleets = (int) ($aggregate->participating_fleets ?? 0);
        $registeredFleets = Fleet::query()->where('is_deleted', false)->count();

        return view('pilot.analytics', [
            'windowDays' => $windowDays,
            'currency' => $currency,
            'kpis' => [
                'refuel_count' => $refuelCount,
                'participating_fleets' => $participatingFleets,
                'registered_fleets' => $registeredFleets,
                'total_liters' => $totalLiters,
                'actual_spend_formatted' => CurrencyFormatter::format($actualSpend, $currency),
                'total_savings_formatted' => CurrencyFormatter::format($totalSavings, $currency),
            ],
        ]);
    }
}
