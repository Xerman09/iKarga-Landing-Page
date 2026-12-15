<?php

declare(strict_types=1);

namespace App\Livewire\Fleet;

use App\Models\Fleet;
use App\Models\User;
use App\Services\FleetSavingsAggregator;
use App\Support\CurrencyFormatter;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\On;
use Livewire\Component;

class SavingsDashboard extends Component
{
    public int $fleetId;

    public int $periodDays = 30;

    public function mount(int $fleetId): void
    {
        $this->fleetId = $fleetId;
        $this->resolveAuthorizedFleet();
    }

    public function setPeriod(int $days): void
    {
        $this->periodDays = in_array($days, [7, 30, 60, 90], true) ? $days : 30;
    }

    #[On('fleet-vehicles-updated')]
    public function refreshSummary(): void
    {
        // Re-renders aggregated KPIs when vehicles change
    }

    public function render(FleetSavingsAggregator $aggregator): View
    {
        $fleet = $this->resolveAuthorizedFleet();

        /** @var User $user */
        $user = Auth::user();
        $currency = $user->currency ?: 'PHP';

        $from = now()->subDays($this->periodDays);
        $summary = $aggregator->summarizeFleet((int) $fleet->id, $from);

        return view('livewire.fleet.savings-dashboard', [
            'summary' => $summary,
            'currency' => $currency,
            'actualFormatted' => CurrencyFormatter::format($summary['actual_spend'], $currency),
            'baselineFormatted' => CurrencyFormatter::format($summary['baseline_spend'], $currency),
            'savingsFormatted' => CurrencyFormatter::format($summary['total_savings'], $currency),
        ]);
    }

    private function resolveAuthorizedFleet(): Fleet
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        $fleet = Fleet::query()
            ->where('is_deleted', false)
            ->findOrFail($this->fleetId);

        Gate::forUser($user)->authorize('view', $fleet);

        return $fleet;
    }
}
