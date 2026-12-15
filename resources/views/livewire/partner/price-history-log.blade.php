<section id="price-history" aria-labelledby="price-history-heading" class="rounded-2xl border border-border-subtle bg-bg-surface p-6">
    <div class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-4 sm:flex-row sm:items-center">
        <div>
            <h2 id="price-history-heading" class="font-display text-lg font-bold text-text-primary">
                Historical Price Change Log
            </h2>
            <p class="mt-0.5 text-xs text-text-secondary">
                All timestamps formatted in your timezone ({{ $timezone }}).
            </p>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <div
                class="w-full sm:w-48"
                x-on:searchable-select-changed="$wire.set('gradeFilter', $event.detail.value)"
            >
                <x-ui.searchable-select
                    name="history_grade_filter"
                    placeholder="All Fuel Grades"
                    search-placeholder="Filter fuel grades..."
                    :options="$gradeOptions"
                    :selected="$gradeFilter"
                />
            </div>

            <div class="relative">
                <x-lucide-search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" aria-hidden="true" />
                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Filter grade or source..."
                    aria-label="Filter price history by fuel grade or source"
                    class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-canvas py-2 pl-9 pr-3 text-sm text-text-primary placeholder:text-text-secondary focus:border-brand-primary focus:outline-none sm:w-56"
                >
            </div>
        </div>
    </div>

    @if ($errorMessage)
        <div class="mt-4">
            <x-ui.error-state :message="$errorMessage" retry-action="refreshHistory" />
        </div>
    @endif

    <div wire:loading.delay class="mt-4">
        <x-ui.skeleton-loader :lines="4" :show-header="false" />
    </div>

    <div wire:loading.remove class="mt-4">
        @if ($entries === [])
            <x-ui.empty-state
                title="No price history recorded yet"
                description="Publish your first Tier 1 fuel prices above to start tracking verified price changes."
            />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border-subtle text-left text-sm">
                    <thead>
                        <tr class="text-xs font-semibold uppercase tracking-wider text-text-secondary">
                            <th scope="col" class="py-3 pr-4">Fuel Grade</th>
                            <th scope="col" class="px-4 py-3">Price / Liter</th>
                            <th scope="col" class="px-4 py-3">Source Tier</th>
                            <th scope="col" class="py-3 pl-4">Published At ({{ $timezone }})</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @foreach ($entries as $entry)
                            <tr class="transition-colors hover:bg-brand-tint/60">
                                <td class="whitespace-nowrap py-3 pr-4 font-medium text-text-primary">
                                    {{ $entry['fuel_label'] }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-numeric font-semibold text-text-primary">
                                    {{ $entry['price_formatted'] }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $entry['tier'] === 1 ? 'bg-status-savings/15 text-status-savings' : 'bg-brand-tint text-brand-primary' }}">
                                        {{ $entry['source_label'] }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap py-3 pl-4 text-text-secondary">
                                    {{ $entry['timestamp_human'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>
