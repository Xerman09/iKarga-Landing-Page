<section aria-labelledby="heatmap-heading" class="rounded-2xl border border-border-subtle bg-bg-surface p-6">
    <div class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-4 sm:flex-row sm:items-end">
        <div>
            <h2 id="heatmap-heading" class="font-display text-lg font-bold text-text-primary">
                Anonymized Regional Price Transparency Heatmap
            </h2>
            <p class="mt-0.5 text-xs text-text-secondary">
                City and corridor pump-price spreads (min, avg, max) aggregated with zero individual driver PII.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div
                class="w-full sm:w-48"
                x-on:searchable-select-changed="$wire.set('fuelType', $event.detail.value)"
            >
                <x-ui.searchable-select
                    name="heatmap_fuel_type"
                    label="Fuel Grade"
                    search-placeholder="Filter grades..."
                    :options="$gradeOptions"
                    :selected="$fuelType"
                />
            </div>

            <div class="w-full sm:w-56">
                <label for="heatmap-city-search" class="mb-1.5 block text-sm font-medium text-text-primary">Filter City</label>
                <input
                    id="heatmap-city-search"
                    type="search"
                    wire:model.live.debounce.300ms="citySearch"
                    placeholder="Search city..."
                    class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-canvas px-3 py-2 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                >
            </div>
        </div>
    </div>

    <div wire:loading.delay class="mt-4">
        <x-ui.skeleton-loader :lines="4" :show-header="false" />
    </div>

    <div wire:loading.remove class="mt-5">
        @if ($cells === [])
            <x-ui.empty-state
                title="No regional price data available"
                description="Once stations publish or sync prices for this fuel grade, anonymized city spreads will appear here."
            />
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($cells as $cell)
                    @php
                        $badgeClasses = match ($cell['intensity']) {
                            'high' => 'bg-status-danger/15 text-status-danger border-status-danger/30',
                            'moderate' => 'bg-status-alert/15 text-status-alert border-status-alert/30',
                            default => 'bg-status-savings/15 text-status-savings border-status-savings/30',
                        };
                    @endphp
                    <article class="rounded-xl border border-border-subtle bg-bg-canvas p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="font-display text-base font-bold text-text-primary">{{ $cell['city'] }}</h3>
                                <p class="text-xs text-text-secondary">
                                    {{ $cell['station_count'] }} {{ $cell['station_count'] === 1 ? 'station' : 'stations' }} observed
                                </p>
                            </div>
                            <span class="rounded-full border px-2.5 py-0.5 font-numeric text-xs font-bold {{ $badgeClasses }}">
                                Spread {{ $cell['spread_formatted'] }}
                            </span>
                        </div>

                        <dl class="mt-4 grid grid-cols-3 gap-2 border-t border-border-subtle pt-3 text-center">
                            <div>
                                <dt class="text-xs text-text-secondary">Min</dt>
                                <dd class="mt-0.5 font-numeric text-sm font-bold text-status-savings">{{ $cell['min_formatted'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-text-secondary">Avg</dt>
                                <dd class="mt-0.5 font-numeric text-sm font-bold text-text-primary">{{ $cell['avg_formatted'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-text-secondary">Max</dt>
                                <dd class="mt-0.5 font-numeric text-sm font-bold text-status-danger">{{ $cell['max_formatted'] }}</dd>
                            </div>
                        </dl>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
