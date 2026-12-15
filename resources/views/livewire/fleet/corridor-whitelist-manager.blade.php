<section id="fleet-corridors" aria-labelledby="fleet-corridors-heading" class="rounded-2xl border border-border-subtle bg-bg-surface p-6">
    <div class="border-b border-border-subtle pb-4">
        <h2 id="fleet-corridors-heading" class="font-display text-lg font-bold text-text-primary">
            Route Corridor Whitelisting
        </h2>
        <p class="mt-0.5 text-xs text-text-secondary">
            Pin approved lowest-cost stations along fixed PUV franchises or delivery routes and push them to drivers' mobile apps.
        </p>
    </div>

    @if ($statusMessage)
        <div role="status" class="mt-4 flex items-center gap-2 rounded-xl border border-status-savings/40 bg-status-savings/10 px-4 py-3 text-sm text-text-primary">
            <x-lucide-check-circle-2 class="h-4 w-4 text-status-savings" aria-hidden="true" />
            <span>{{ $statusMessage }}</span>
        </div>
    @endif

    <form wire:submit="pinStation" class="mt-5 grid grid-cols-1 gap-4 rounded-xl border border-border-subtle bg-bg-canvas p-4 sm:grid-cols-3">
        <div>
            <label for="corridor-name" class="mb-1 block text-xs font-semibold text-text-primary">Route / Franchise Corridor</label>
            <input
                id="corridor-name"
                type="text"
                wire:model.defer="corridorName"
                placeholder="e.g. Cubao - Divisoria PUV"
                class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-surface px-3 py-2 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
            >
            @error('corridorName')
                <p class="mt-1 text-xs text-status-danger">{{ $message }}</p>
            @enderror
        </div>

        <div x-on:searchable-select-changed="$wire.set('stationId', $event.detail.value)">
            <x-ui.searchable-select
                name="whitelist_station_id"
                label="Approved Station"
                placeholder="Select station"
                search-placeholder="Search stations..."
                :options="$stationOptions"
                :selected="$stationId"
            />
            @error('stationId')
                <p class="mt-1 text-xs text-status-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-end">
            <button
                type="submit"
                class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90"
            >
                <x-lucide-pin class="h-4 w-4" aria-hidden="true" />
                <span>Pin Corridor Station</span>
            </button>
        </div>
    </form>

    <div class="mt-5">
        @if ($pinned->isEmpty())
            <x-ui.empty-state
                title="No whitelisted stations pinned"
                description="Pin your approved route stations above so assigned drivers see them highlighted in the mobile app."
            />
        @else
            <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                @foreach ($pinned as $item)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-border-subtle bg-bg-canvas p-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-brand-accent">{{ $item->corridor_name }}</p>
                            <p class="mt-0.5 font-display text-sm font-bold text-text-primary">
                                {{ $item->station ? $item->station->name : 'Station #'.$item->station_id }}
                            </p>
                            @if ($item->station)
                                <p class="text-xs text-text-secondary">{{ $item->station->brand }} &middot; {{ $item->station->city }}</p>
                            @endif
                        </div>
                        <button
                            type="button"
                            wire:click="removePin({{ $item->id }})"
                            class="text-xs font-semibold text-status-danger hover:underline"
                        >
                            Remove
                        </button>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
