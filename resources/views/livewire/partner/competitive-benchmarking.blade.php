<section id="benchmarking" aria-labelledby="benchmarking-heading" class="rounded-2xl border border-border-subtle bg-bg-surface p-6">
    <div class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-4 sm:flex-row sm:items-center">
        <div>
            <h2 id="benchmarking-heading" class="font-display text-lg font-bold text-text-primary">
                Anonymized Competitive Benchmarking
            </h2>
            <p class="mt-0.5 text-xs text-text-secondary">
                Compares your current pump prices against anonymized min, avg, and max prices of {{ $neighborCount }} neighboring {{ $neighborCount === 1 ? 'station' : 'stations' }} within {{ $radiusKm }} km.
            </p>
        </div>

        <div role="group" aria-label="Benchmarking radius selector" class="inline-flex rounded-lg border border-border-subtle bg-bg-canvas p-1">
            @foreach ([3, 4, 5] as $km)
                <button
                    type="button"
                    wire:click="setRadius({{ $km }})"
                    class="min-h-9 rounded-md px-3 py-1.5 font-numeric text-xs font-semibold transition-colors {{ $radiusKm === $km ? 'bg-brand-primary text-white' : 'text-text-secondary hover:text-text-primary' }}"
                >
                    {{ $km }} km
                </button>
            @endforeach
        </div>
    </div>

    @if ($errorMessage)
        <div class="mt-4">
            <x-ui.error-state :message="$errorMessage" retry-action="refreshBenchmarks" />
        </div>
    @endif

    <div wire:loading.delay wire:target="setRadius" class="mt-4">
        <x-ui.skeleton-loader :lines="4" :show-header="false" />
    </div>

    <div wire:loading.remove wire:target="setRadius" class="mt-4">
        @if (! $hasCoordinates)
            <x-ui.empty-state
                title="Station GPS coordinates not configured"
                description="Add your station latitude and longitude to unlock anonymized 3 km to 5 km competitive benchmarking."
            />
        @elseif ($rows === [])
            <x-ui.empty-state
                title="No neighboring price benchmarks within {{ $radiusKm }} km"
                description="Try expanding your radius to 5 km or publish your initial fuel prices above."
            />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border-subtle text-left text-sm">
                    <thead>
                        <tr class="text-xs font-semibold uppercase tracking-wider text-text-secondary">
                            <th scope="col" class="py-3 pr-4">Fuel Grade</th>
                            <th scope="col" class="px-4 py-3">Your Price</th>
                            <th scope="col" class="px-4 py-3">Area Min</th>
                            <th scope="col" class="px-4 py-3">Area Avg</th>
                            <th scope="col" class="px-4 py-3">Area Max</th>
                            <th scope="col" class="py-3 pl-4">Vs. Area Avg</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @foreach ($rows as $row)
                            <tr class="transition-colors hover:bg-brand-tint/60">
                                <td class="whitespace-nowrap py-3 pr-4 font-medium text-text-primary">
                                    {{ $row['label'] }}
                                    <span class="ml-1 text-xs text-text-secondary">({{ $row['sample_size'] }} peers)</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-numeric font-bold text-text-primary">
                                    {{ $row['own_formatted'] }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-numeric text-status-savings">
                                    {{ $row['min_formatted'] }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-numeric text-text-secondary">
                                    {{ $row['avg_formatted'] }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-numeric text-status-danger">
                                    {{ $row['max_formatted'] }}
                                </td>
                                <td class="whitespace-nowrap py-3 pl-4 font-numeric font-semibold {{ $row['delta_vs_avg'] !== null && $row['delta_vs_avg'] <= 0 ? 'text-status-savings' : 'text-status-alert' }}">
                                    {{ $row['delta_formatted'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>
