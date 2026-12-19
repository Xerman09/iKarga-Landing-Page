<?php

declare(strict_types=1);

namespace App\Livewire\Partner;

use App\Livewire\Concerns\AuthorizesTenantRecords;
use App\Models\AuditLog;
use App\Models\FuelPrice;
use App\Models\Station;
use App\Services\DoeBaselineService;
use App\Services\FuelPriceResolver;
use App\Services\PriceReportSanityGuard;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Throwable;

class LivePricePublisher extends Component
{
    use AuthorizesTenantRecords;

    public int $stationId;

    /**
     * @var array<string, string>
     */
    public array $prices = [];

    public ?string $statusMessage = null;

    public ?string $errorMessage = null;

    /**
     * @var array<string, string>
     */
    public const GRADE_LABELS = [
        'diesel' => 'Diesel',
        'unleaded_91' => 'Unleaded 91',
        'premium_95' => 'Premium 95',
        'premium_97' => 'Premium 97',
        'kerosene' => 'Kerosene',
    ];

    public function mount(int $stationId, FuelPriceResolver $resolver): void
    {
        $this->stationId = $stationId;
        $station = $this->resolveAuthorizedStation();

        $resolved = $resolver->resolveAllGrades($station);
        foreach (DoeBaselineService::FUEL_GRADES as $grade) {
            $this->prices[$grade] = isset($resolved[$grade])
                ? number_format($resolved[$grade]['price'], 2, '.', '')
                : '';
        }
    }

    public function publish(FuelPriceResolver $resolver, PriceReportSanityGuard $sanityGuard): void
    {
        $this->statusMessage = null;
        $this->errorMessage = null;

        $station = $this->resolveAuthorizedStation();

        $rules = [];
        foreach (DoeBaselineService::FUEL_GRADES as $grade) {
            $rules["prices.{$grade}"] = ['nullable', 'numeric', 'min:1', 'max:500'];
        }

        $validated = $this->validate($rules);
        /** @var array<string, string|int|float|null> $submitted */
        $submitted = $validated['prices'] ?? [];

        $nonEmpty = array_filter(
            $submitted,
            fn (mixed $value): bool => $value !== null && $value !== ''
        );

        if ($nonEmpty === []) {
            $this->addError('prices.diesel', 'Enter at least one fuel grade price to publish.');

            return;
        }

        // Tier 1 prices go live instantly, so they must pass the same DOE
        // outlier guard that quarantines crowdsourced and OCR reports.
        $evaluation = $sanityGuard->evaluate(
            $station,
            array_map(fn (mixed $value): float => (float) $value, $nonEmpty)
        );

        if (! $evaluation['passed']) {
            foreach ($evaluation['outliers'] as $grade => $outlier) {
                $this->addError("prices.{$grade}", sprintf(
                    'PHP %s differs from the DOE baseline of PHP %s by more than PHP %s. Check the price before publishing.',
                    number_format($outlier['reported'], 2),
                    number_format($outlier['baseline'], 2),
                    number_format(PriceReportSanityGuard::MAX_DEVIATION_PHP, 2)
                ));
            }

            return;
        }

        $previousResolved = $resolver->resolveAllGrades($station);
        $oldValues = [];
        foreach ($previousResolved as $grade => $entry) {
            $oldValues[$grade] = $entry['price'];
        }

        $newValues = [];
        $now = now();

        try {
            DB::transaction(function () use ($station, $nonEmpty, $now, $oldValues, &$newValues): void {
                foreach ($nonEmpty as $grade => $rawPrice) {
                    $formatted = number_format((float) $rawPrice, 2, '.', '');
                    $newValues[$grade] = (float) $formatted;

                    FuelPrice::query()->create([
                        'station_id' => $station->id,
                        'fuel_type' => $grade,
                        'price' => $formatted,
                        'source' => 'partner',
                        'verified_at' => $now,
                        'expires_at' => $now->copy()->addDays(7),
                    ]);
                }

                if (! $station->is_partner_verified) {
                    $station->is_partner_verified = true;
                    $station->save();
                }

                AuditLog::query()->create([
                    'actor_id' => Auth::id(),
                    'action' => 'partner.prices.published',
                    'auditable_type' => Station::class,
                    'auditable_id' => $station->id,
                    'old_values' => $oldValues,
                    'new_values' => $newValues,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);
            });
        } catch (Throwable) {
            $this->errorMessage = 'Unable to publish prices right now. Please retry.';

            return;
        }

        $this->statusMessage = sprintf(
            'Published %d Tier 1 Partner Verified fuel %s for %s.',
            count($newValues),
            count($newValues) === 1 ? 'price' : 'prices',
            $station->name
        );

        $this->dispatch('partner-prices-updated');
    }

    public function render(): View
    {
        return view('livewire.partner.live-price-publisher', [
            'gradeLabels' => self::GRADE_LABELS,
        ]);
    }

    private function resolveAuthorizedStation(): Station
    {
        return $this->authorizedStation($this->stationId, 'managePrices');
    }
}
