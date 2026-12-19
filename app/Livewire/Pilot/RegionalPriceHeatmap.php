<?php

declare(strict_types=1);

namespace App\Livewire\Pilot;

use App\Livewire\Partner\LivePricePublisher;
use App\Models\User;
use App\Services\RegionalPriceHeatmapService;
use App\Support\CurrencyFormatter;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class RegionalPriceHeatmap extends Component
{
    public string $fuelType = 'diesel';

    public string $citySearch = '';

    public function mount(): void
    {
        $this->authorizedUser();
    }

    public function render(RegionalPriceHeatmapService $service): View
    {
        // Re-checked on every Livewire update request, which does not pass through
        // the /pilot route middleware.
        $user = $this->authorizedUser();
        $currency = $user->currency ?: 'PHP';

        $cells = $service->buildCitySpreads($this->fuelType, $this->citySearch);

        $formattedCells = array_map(function (array $cell) use ($currency): array {
            return array_merge($cell, [
                'min_formatted' => CurrencyFormatter::format($cell['min_price'], $currency),
                'avg_formatted' => CurrencyFormatter::format($cell['avg_price'], $currency),
                'max_formatted' => CurrencyFormatter::format($cell['max_price'], $currency),
                'spread_formatted' => CurrencyFormatter::format($cell['spread'], $currency),
            ]);
        }, $cells);

        return view('livewire.pilot.regional-price-heatmap', [
            'cells' => $formattedCells,
            'gradeOptions' => LivePricePublisher::GRADE_LABELS,
        ]);
    }

    /**
     * Mirror the /pilot route guard: pilot_viewer or super_admin with confirmed MFA.
     */
    private function authorizedUser(): User
    {
        $user = Auth::user();

        abort_unless(
            $user instanceof User
                && $user->hasAnyRole(['pilot_viewer', 'super_admin'])
                && (! $user->requiresMandatoryMfa() || $user->hasConfirmedMfa()),
            403,
            'Access restricted to authorized Institutional Pilot Viewers and Super Admins.'
        );

        return $user;
    }
}
