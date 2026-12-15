<section id="promo-manager" aria-labelledby="promo-manager-heading" class="rounded-2xl border border-border-subtle bg-bg-surface p-6">
    <div class="border-b border-border-subtle pb-4">
        <h2 id="promo-manager-heading" class="font-display text-lg font-bold text-text-primary">
            Fleet &amp; PUV Promo Manager
        </h2>
        <p class="mt-0.5 text-sm text-text-secondary">
            Create or pause targeted per-liter rebates and off-peak discounts for registered PUV cooperatives and fleets.
        </p>
    </div>

    @if ($statusMessage)
        <div role="status" class="mt-4 flex items-center gap-2.5 rounded-xl border border-status-savings/40 bg-status-savings/10 px-4 py-3 text-sm text-text-primary">
            <x-lucide-check-circle-2 class="h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
            <span>{{ $statusMessage }}</span>
        </div>
    @endif

    @if ($errorMessage)
        <div class="mt-4">
            <x-ui.error-state :message="$errorMessage" retry-action="createPromo" />
        </div>
    @endif

    <form wire:submit="createPromo" class="mt-5 grid grid-cols-1 gap-4 rounded-xl border border-border-subtle bg-bg-canvas p-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="sm:col-span-2">
            <label for="promo-title" class="mb-1 block text-xs font-semibold text-text-primary">Promo Title</label>
            <input
                id="promo-title"
                type="text"
                wire:model.defer="title"
                placeholder="e.g. PUV Morning Diesel Rebate"
                class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-surface px-3 py-2 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
            >
            @error('title')
                <p class="mt-1 text-xs text-status-danger">{{ $message }}</p>
            @enderror
        </div>

        <div
            x-on:searchable-select-changed="$wire.set('fuelType', $event.detail.value)"
        >
            <x-ui.searchable-select
                name="promo_fuel_type"
                label="Fuel Grade"
                search-placeholder="Filter fuel grades..."
                :options="$gradeOptions"
                :selected="$fuelType"
            />
        </div>

        <div>
            <label for="promo-discount" class="mb-1 block text-xs font-semibold text-text-primary">Discount / Liter (PHP)</label>
            <input
                id="promo-discount"
                type="number"
                step="0.05"
                min="0.10"
                max="50"
                wire:model.defer="discountPerLiter"
                class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-surface px-3 py-2 font-numeric text-sm text-text-primary focus:border-brand-primary focus:outline-none"
            >
            @error('discountPerLiter')
                <p class="mt-1 text-xs text-status-danger">{{ $message }}</p>
            @enderror
        </div>

        <div
            class="sm:col-span-2"
            x-on:searchable-select-changed="$wire.set('targetSegment', $event.detail.value)"
        >
            <x-ui.searchable-select
                name="promo_target_segment"
                label="Target Segment"
                search-placeholder="Filter target segments..."
                :options="$segmentOptions"
                :selected="$targetSegment"
            />
        </div>

        <div class="sm:col-span-2">
            <label for="promo-description" class="mb-1 block text-xs font-semibold text-text-primary">Terms / Eligibility (Optional)</label>
            <input
                id="promo-description"
                type="text"
                wire:model.defer="description"
                placeholder="Present cooperative ID or iKarga Fleet QR at pump"
                class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-surface px-3 py-2 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
            >
        </div>

        <div class="flex items-end justify-end sm:col-span-2 lg:col-span-4">
            <button
                type="submit"
                wire:loading.attr="disabled"
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
            >
                <x-lucide-plus-circle class="h-4 w-4" aria-hidden="true" />
                <span>Launch Promo</span>
            </button>
        </div>
    </form>

    <div wire:loading.delay wire:target="createPromo,togglePromo,deletePromo" class="mt-4">
        <x-ui.skeleton-loader :lines="3" :show-header="false" />
    </div>

    <div wire:loading.remove wire:target="createPromo,togglePromo,deletePromo" class="mt-5">
        @if ($promos === [])
            <x-ui.empty-state
                title="No promos configured"
                description="Create your first PUV cooperative or commercial fleet rebate above to attract repeat volume."
            />
        @else
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach ($promos as $promo)
                    <article class="flex flex-col justify-between rounded-xl border border-border-subtle bg-bg-canvas p-4">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-display text-base font-bold text-text-primary">{{ $promo['title'] }}</h3>
                                <span class="inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $promo['is_active'] ? 'bg-status-savings/15 text-status-savings' : 'bg-status-alert/15 text-status-alert' }}">
                                    {{ $promo['is_active'] ? 'Active' : 'Paused' }}
                                </span>
                            </div>
                            <p class="mt-1 font-numeric text-sm font-semibold text-brand-primary">
                                -{{ $promo['discount_formatted'] }}/L on {{ $promo['fuel_label'] }}
                            </p>
                            <p class="mt-1 text-xs text-text-secondary">{{ $promo['segment_label'] }}</p>
                            @if ($promo['description'])
                                <p class="mt-2 text-xs text-text-secondary">{{ $promo['description'] }}</p>
                            @endif
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-border-subtle pt-3">
                            <span class="text-xs text-text-secondary">{{ $promo['created_at_human'] }}</span>
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    wire:click="togglePromo({{ $promo['id'] }})"
                                    class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-border-subtle bg-bg-surface px-3 py-1.5 text-xs font-semibold text-text-primary hover:border-brand-primary hover:text-brand-primary"
                                >
                                    @if ($promo['is_active'])
                                        <x-lucide-pause-circle class="h-3.5 w-3.5" aria-hidden="true" />
                                        <span>Pause</span>
                                    @else
                                        <x-lucide-play-circle class="h-3.5 w-3.5" aria-hidden="true" />
                                        <span>Resume</span>
                                    @endif
                                </button>
                                <button
                                    type="button"
                                    wire:click="deletePromo({{ $promo['id'] }})"
                                    aria-label="Archive promo {{ $promo['title'] }}"
                                    class="inline-flex min-h-9 items-center gap-1 rounded-lg border border-status-danger/30 bg-bg-surface px-2.5 py-1.5 text-xs font-semibold text-status-danger hover:bg-status-danger/10"
                                >
                                    <x-lucide-trash-2 class="h-3.5 w-3.5" aria-hidden="true" />
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
