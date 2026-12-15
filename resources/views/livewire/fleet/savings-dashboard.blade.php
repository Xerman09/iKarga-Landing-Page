<section id="fleet-savings" aria-labelledby="fleet-savings-heading" class="rounded-2xl border border-border-subtle bg-bg-surface p-6">
    <div class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-4 sm:flex-row sm:items-center">
        <div>
            <h2 id="fleet-savings-heading" class="font-display text-lg font-bold text-text-primary">
                Multi-Vehicle Savings Dashboard
            </h2>
            <p class="mt-0.5 text-xs text-text-secondary">
                Actual spend vs. city DOE baseline across {{ $summary['vehicle_count'] }} fleet units (last {{ $periodDays }} days).
            </p>
        </div>

        <div role="group" aria-label="Savings window" class="inline-flex rounded-lg border border-border-subtle bg-bg-canvas p-1">
            @foreach ([7, 30, 60, 90] as $days)
                <button
                    type="button"
                    wire:click="setPeriod({{ $days }})"
                    class="min-h-9 rounded-md px-3 py-1.5 font-numeric text-xs font-semibold transition-colors {{ $periodDays === $days ? 'bg-brand-primary text-white' : 'text-text-secondary hover:text-text-primary' }}"
                >
                    {{ $days }}d
                </button>
            @endforeach
        </div>
    </div>

    <div wire:loading.delay wire:target="setPeriod" class="mt-4">
        <x-ui.skeleton-loader :lines="4" :show-header="false" />
    </div>

    <div wire:loading.remove wire:target="setPeriod" class="mt-5 space-y-5">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-border-subtle bg-bg-canvas p-4">
                <p class="text-xs font-medium text-text-secondary">Actual Fleet Spend</p>
                <p class="mt-1 font-numeric text-xl font-bold text-text-primary">{{ $actualFormatted }}</p>
            </div>
            <div class="rounded-xl border border-border-subtle bg-bg-canvas p-4">
                <p class="text-xs font-medium text-text-secondary">City Baseline Spend</p>
                <p class="mt-1 font-numeric text-xl font-bold text-text-secondary">{{ $baselineFormatted }}</p>
            </div>
            <div class="rounded-xl border border-status-savings/30 bg-status-savings/10 p-4">
                <p class="text-xs font-medium text-text-secondary">Net Fleet Savings</p>
                <p class="mt-1 font-numeric text-xl font-bold text-status-savings">{{ $savingsFormatted }}</p>
            </div>
            <div class="rounded-xl border border-border-subtle bg-brand-tint p-4">
                <p class="text-xs font-medium text-text-secondary">Total Volume / Savings %</p>
                <p class="mt-1 font-numeric text-xl font-bold text-brand-primary">
                    {{ number_format($summary['total_liters'], 1) }} L ({{ number_format($summary['savings_rate_pct'], 2) }}%)
                </p>
            </div>
        </div>

        @if ($summary['per_unit'] === [])
            <x-ui.empty-state
                title="No fleet units tracked yet"
                description="Register vehicles below to aggregate per-unit spend and savings."
            />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border-subtle text-left text-sm">
                    <thead>
                        <tr class="text-xs font-semibold uppercase tracking-wider text-text-secondary">
                            <th scope="col" class="py-3 pr-4">Unit Plate</th>
                            <th scope="col" class="px-4 py-3">Driver</th>
                            <th scope="col" class="px-4 py-3">Refuels</th>
                            <th scope="col" class="px-4 py-3">Volume</th>
                            <th scope="col" class="px-4 py-3">Actual Spend</th>
                            <th scope="col" class="px-4 py-3">Baseline Spend</th>
                            <th scope="col" class="py-3 pl-4 text-right">Net Savings</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @foreach ($summary['per_unit'] as $unit)
                            <tr class="hover:bg-brand-tint/60">
                                <td class="whitespace-nowrap py-3 pr-4 font-numeric font-bold text-text-primary">
                                    {{ $unit['plate_number'] }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-text-secondary">
                                    {{ $unit['driver_name'] ?? 'Unassigned' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-numeric text-text-secondary">
                                    {{ $unit['refuel_count'] }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-numeric text-text-primary">
                                    {{ number_format($unit['liters'], 2) }} L
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-numeric text-text-primary">
                                    {{ \App\Support\CurrencyFormatter::format($unit['actual_spend'], $currency) }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-numeric text-text-secondary">
                                    {{ \App\Support\CurrencyFormatter::format($unit['baseline_spend'], $currency) }}
                                </td>
                                <td class="whitespace-nowrap py-3 pl-4 text-right font-numeric font-semibold {{ $unit['savings'] >= 0 ? 'text-status-savings' : 'text-status-danger' }}">
                                    {{ \App\Support\CurrencyFormatter::format($unit['savings'], $currency) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>
