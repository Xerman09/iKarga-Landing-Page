<?php

declare(strict_types=1);

namespace App\Livewire\Partner;

use App\Models\AuditLog;
use App\Models\Station;
use App\Models\StationPromo;
use App\Models\User;
use App\Services\DoeBaselineService;
use App\Support\CurrencyFormatter;
use App\Support\DateFormatter;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;

class PromoManager extends Component
{
    public int $stationId;

    public string $title = '';

    public string $description = '';

    public string $fuelType = 'diesel';

    public string $discountPerLiter = '1.50';

    public string $targetSegment = 'puv_cooperative';

    public ?string $statusMessage = null;

    public ?string $errorMessage = null;

    /**
     * @var array<string, string>
     */
    public const TARGET_SEGMENTS = [
        'puv_cooperative' => 'Registered PUV Cooperatives',
        'commercial_fleet' => 'Commercial Fleets',
        'off_peak_drivers' => 'Off-Peak Drivers (10 PM - 5 AM)',
        'all_drivers' => 'All iKarga Drivers',
    ];

    public function mount(int $stationId): void
    {
        $this->stationId = $stationId;
        $this->resolveAuthorizedStation();
    }

    public function createPromo(): void
    {
        $this->statusMessage = null;
        $this->errorMessage = null;

        $station = $this->resolveAuthorizedStation();

        $validated = $this->validate([
            'title' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:500'],
            'fuelType' => ['required', 'string', Rule::in(DoeBaselineService::FUEL_GRADES)],
            'discountPerLiter' => ['required', 'numeric', 'min:0.10', 'max:50.00'],
            'targetSegment' => ['required', 'string', Rule::in(array_keys(self::TARGET_SEGMENTS))],
        ]);

        $promo = StationPromo::query()->create([
            'station_id' => $station->id,
            'title' => $validated['title'],
            'description' => $validated['description'] !== '' ? $validated['description'] : null,
            'fuel_type' => $validated['fuelType'],
            'discount_per_liter' => number_format((float) $validated['discountPerLiter'], 2, '.', ''),
            'target_segment' => $validated['targetSegment'],
            'is_active' => true,
        ]);

        AuditLog::query()->create([
            'actor_id' => Auth::id(),
            'action' => 'partner.promo.created',
            'auditable_type' => StationPromo::class,
            'auditable_id' => $promo->id,
            'new_values' => $promo->only(['title', 'fuel_type', 'discount_per_liter', 'target_segment', 'is_active']),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $this->reset(['title', 'description']);
        $this->statusMessage = sprintf('Created active promo "%s".', $promo->title);
    }

    public function togglePromo(int $promoId): void
    {
        $this->statusMessage = null;
        $this->errorMessage = null;

        $station = $this->resolveAuthorizedStation();

        /** @var User $user */
        $user = Auth::user();
        $promo = StationPromo::query()
            ->where('station_id', $station->id)
            ->where('is_deleted', false)
            ->findOrFail($promoId);

        Gate::forUser($user)->authorize('update', $promo);

        $oldState = $promo->is_active;
        $promo->is_active = ! $promo->is_active;
        $promo->save();

        AuditLog::query()->create([
            'actor_id' => Auth::id(),
            'action' => $promo->is_active ? 'partner.promo.resumed' : 'partner.promo.paused',
            'auditable_type' => StationPromo::class,
            'auditable_id' => $promo->id,
            'old_values' => ['is_active' => $oldState],
            'new_values' => ['is_active' => $promo->is_active],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $this->statusMessage = $promo->is_active
            ? sprintf('Resumed promo "%s".', $promo->title)
            : sprintf('Paused promo "%s".', $promo->title);
    }

    public function deletePromo(int $promoId): void
    {
        $this->statusMessage = null;
        $this->errorMessage = null;

        $station = $this->resolveAuthorizedStation();

        /** @var User $user */
        $user = Auth::user();
        $promo = StationPromo::query()
            ->where('station_id', $station->id)
            ->where('is_deleted', false)
            ->findOrFail($promoId);

        Gate::forUser($user)->authorize('delete', $promo);

        $promo->delete();

        AuditLog::query()->create([
            'actor_id' => Auth::id(),
            'action' => 'partner.promo.deleted',
            'auditable_type' => StationPromo::class,
            'auditable_id' => $promo->id,
            'old_values' => ['title' => $promo->title, 'is_active' => $promo->is_active],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $this->statusMessage = sprintf('Archived promo "%s".', $promo->title);
    }

    public function render(): View
    {
        $station = $this->resolveAuthorizedStation();

        /** @var User $user */
        $user = Auth::user();
        $timezone = $user->timezone ?: DateFormatter::DEFAULT_TIMEZONE;
        $currency = $user->currency ?: 'PHP';

        $promos = StationPromo::query()
            ->where('station_id', $station->id)
            ->where('is_deleted', false)
            ->orderByDesc('is_active')
            ->orderByDesc('created_at')
            ->get()
            ->map(function (StationPromo $promo) use ($timezone, $currency): array {
                return [
                    'id' => $promo->id,
                    'title' => $promo->title,
                    'description' => $promo->description,
                    'fuel_label' => LivePricePublisher::GRADE_LABELS[$promo->fuel_type ?? ''] ?? ucfirst((string) $promo->fuel_type),
                    'discount_formatted' => CurrencyFormatter::format((float) $promo->discount_per_liter, $currency),
                    'segment_label' => self::TARGET_SEGMENTS[$promo->target_segment] ?? $promo->target_segment,
                    'is_active' => $promo->is_active,
                    'created_at_human' => $promo->created_at !== null
                        ? DateFormatter::format($promo->created_at, $timezone)
                        : null,
                ];
            })
            ->all();

        return view('livewire.partner.promo-manager', [
            'promos' => $promos,
            'gradeOptions' => LivePricePublisher::GRADE_LABELS,
            'segmentOptions' => self::TARGET_SEGMENTS,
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

        Gate::forUser($user)->authorize('managePromos', $station);

        return $station;
    }
}
