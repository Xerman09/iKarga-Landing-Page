<?php

declare(strict_types=1);

namespace App\Livewire\Partner;

use App\Models\FuelPrice;
use App\Models\Station;
use App\Models\User;
use App\Services\FuelPriceResolver;
use App\Support\CurrencyFormatter;
use App\Support\DateFormatter;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\On;
use Livewire\Component;

class PriceHistoryLog extends Component
{
    public int $stationId;

    public string $gradeFilter = '';

    public string $search = '';

    public ?string $errorMessage = null;

    public function mount(int $stationId): void
    {
        $this->stationId = $stationId;
        $this->resolveAuthorizedStation();
    }

    #[On('partner-prices-updated')]
    public function refreshHistory(): void
    {
        // Triggers Livewire re-render on price publication
    }

    public function render(): View
    {
        $station = $this->resolveAuthorizedStation();

        /** @var User $user */
        $user = Auth::user();
        $timezone = $user->timezone ?: DateFormatter::DEFAULT_TIMEZONE;
        $currency = $user->currency ?: 'PHP';

        $query = FuelPrice::query()
            ->where('station_id', $station->id)
            ->where('is_deleted', false)
            ->orderByDesc('verified_at')
            ->orderByDesc('id');

        if ($this->gradeFilter !== '') {
            $query->where('fuel_type', $this->gradeFilter);
        }

        if (trim($this->search) !== '') {
            $term = '%'.strtolower(trim($this->search)).'%';
            $query->where(function ($q) use ($term): void {
                $q->whereRaw('LOWER(fuel_type) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(source) LIKE ?', [$term]);
            });
        }

        $entries = $query->limit(25)->get()->map(function (FuelPrice $fp) use ($timezone, $currency): array {
            $timestamp = $fp->verified_at ?? $fp->created_at;

            return [
                'id' => $fp->id,
                'fuel_type' => $fp->fuel_type,
                'fuel_label' => LivePricePublisher::GRADE_LABELS[$fp->fuel_type] ?? ucfirst($fp->fuel_type),
                'price_formatted' => CurrencyFormatter::format((float) $fp->price, $currency),
                'source' => $fp->source,
                'source_label' => FuelPriceResolver::sourceLabel($fp->source),
                'tier' => FuelPriceResolver::tierForSource($fp->source),
                'timestamp_human' => $timestamp !== null
                    ? DateFormatter::format($timestamp, $timezone)
                    : 'Unknown',
            ];
        })->all();

        return view('livewire.partner.price-history-log', [
            'entries' => $entries,
            'timezone' => $timezone,
            'gradeOptions' => array_merge(['' => 'All Fuel Grades'], LivePricePublisher::GRADE_LABELS),
        ]);
    }

    private function resolveAuthorizedStation(): Station
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        $station = Station::query()
            ->where('is_deleted', false)
            ->findOrFail($this->stationId);

        Gate::forUser($user)->authorize('managePrices', $station);

        return $station;
    }
}
