<section id="live-pricing" aria-labelledby="live-pricing-heading" class="rounded-2xl border border-border-subtle bg-bg-surface p-6">
    <div class="flex flex-col justify-between gap-3 border-b border-border-subtle pb-4 sm:flex-row sm:items-center">
        <div>
            <h2 id="live-pricing-heading" class="font-display text-lg font-bold text-text-primary">
                Instant Price Publishing (Tier 1)
            </h2>
            <p class="mt-0.5 text-sm text-text-secondary">
                Updates publish immediately to all iKarga drivers and promote your station to Tier 1 Partner Verified.
            </p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-primary">
            <x-lucide-zap class="h-3.5 w-3.5" aria-hidden="true" />
            <span>Real-Time Sync</span>
        </span>
    </div>

    @if ($statusMessage)
        <div role="status" class="mt-4 flex items-center gap-2.5 rounded-xl border border-status-savings/40 bg-status-savings/10 px-4 py-3 text-sm text-text-primary">
            <x-lucide-check-circle-2 class="h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
            <span>{{ $statusMessage }}</span>
        </div>
    @endif

    @if ($errorMessage)
        <div class="mt-4">
            <x-ui.error-state
                title="Price publish failed"
                :message="$errorMessage"
                retry-label="Retry Publish"
                retry-action="publish"
            />
        </div>
    @endif

    <form wire:submit="publish" class="mt-5">
        <div wire:loading.delay wire:target="publish" class="mb-4">
            <x-ui.skeleton-loader :lines="2" :show-header="false" />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($gradeLabels as $gradeKey => $gradeLabel)
                <div class="rounded-xl border border-border-subtle bg-bg-canvas p-4">
                    <label for="price-{{ $gradeKey }}" class="block text-xs font-semibold uppercase tracking-wider text-text-secondary">
                        {{ $gradeLabel }}
                    </label>
                    <div class="relative mt-2">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 font-numeric text-sm font-semibold text-text-secondary">₱</span>
                        <input
                            id="price-{{ $gradeKey }}"
                            type="number"
                            step="0.01"
                            min="1"
                            max="500"
                            wire:model.defer="prices.{{ $gradeKey }}"
                            placeholder="0.00"
                            class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-surface py-2 pl-7 pr-3 font-numeric text-base font-semibold text-text-primary focus:border-brand-primary focus:outline-none"
                        >
                    </div>
                    @error("prices.{$gradeKey}")
                        <p class="mt-1.5 text-xs text-status-danger">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>

        <div class="mt-5 flex items-center justify-end">
            <button
                type="submit"
                wire:loading.attr="disabled"
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90 disabled:opacity-60"
            >
                <x-lucide-upload-cloud class="h-4 w-4" aria-hidden="true" />
                <span wire:loading.remove wire:target="publish">Publish Tier 1 Prices</span>
                <span wire:loading wire:target="publish">Publishing...</span>
            </button>
        </div>
    </form>
</section>
