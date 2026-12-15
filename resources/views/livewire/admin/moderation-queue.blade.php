<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 rounded-2xl border border-border-subtle bg-bg-surface p-5 sm:flex-row sm:items-center">
        <div
            class="w-full sm:w-64"
            x-on:searchable-select-changed="$wire.set('statusFilter', $event.detail.value)"
        >
            <x-ui.searchable-select
                name="moderation_status"
                label="Queue Filter"
                search-placeholder="Filter statuses..."
                :options="$statusOptions"
                :selected="$statusFilter"
            />
        </div>

        <div class="w-full sm:w-72">
            <label for="moderation-search" class="mb-1.5 block text-sm font-medium text-text-primary">Search Station or Reporter</label>
            <div class="relative">
                <x-lucide-search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" aria-hidden="true" />
                <input
                    id="moderation-search"
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Station name or driver email..."
                    class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-canvas py-2 pl-9 pr-3 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                >
            </div>
        </div>
    </div>

    @if ($statusMessage)
        <div role="status" class="flex items-center gap-2.5 rounded-xl border border-status-savings/40 bg-status-savings/10 px-4 py-3 text-sm text-text-primary">
            <x-lucide-check-circle-2 class="h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
            <span>{{ $statusMessage }}</span>
        </div>
    @endif

    @if ($errorMessage)
        <x-ui.error-state :message="$errorMessage" />
    @endif

    <div wire:loading.delay>
        <x-ui.skeleton-loader :lines="4" />
    </div>

    <div wire:loading.remove>
        @if ($reports === [])
            <x-ui.empty-state
                title="Moderation queue is clear"
                description="No price reports match your current filter."
            />
        @else
            <div class="space-y-4">
                @foreach ($reports as $report)
                    <article class="rounded-2xl border border-border-subtle bg-bg-surface p-5">
                        <div class="flex flex-col justify-between gap-4 lg:flex-row">
                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-display text-base font-bold text-text-primary">
                                        Report #{{ $report['id'] }} — {{ $report['station_name'] }}
                                    </h2>
                                    <span class="rounded-full bg-status-alert/15 px-2.5 py-0.5 text-xs font-semibold text-status-alert">
                                        {{ strtoupper($report['status']) }}
                                    </span>
                                    @if ($report['user_banned'])
                                        <span class="rounded-full bg-status-danger/15 px-2.5 py-0.5 text-xs font-semibold text-status-danger">
                                            ACCOUNT BANNED
                                        </span>
                                    @endif
                                </div>

                                <p class="text-xs text-text-secondary">
                                    Submitted by {{ $report['user_name'] }} ({{ $report['user_email'] }}) &middot; {{ $report['created_at_human'] }}
                                </p>

                                @if ($report['moderation_notes'])
                                    <p class="rounded-lg bg-status-alert/10 px-3 py-2 text-xs text-text-primary">
                                        {{ $report['moderation_notes'] }}
                                    </p>
                                @endif

                                @if ($report['prices'] !== [])
                                    <div class="flex flex-wrap gap-2 pt-1">
                                        @foreach ($report['prices'] as $grade => $formatted)
                                            <span class="rounded-lg border border-border-subtle bg-bg-canvas px-2.5 py-1 font-numeric text-xs font-semibold text-text-primary">
                                                {{ strtoupper($grade) }}: {{ $formatted }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                @if ($report['has_photo'] && $report['photo_url'])
                                    <div class="pt-2">
                                        <a
                                            href="{{ $report['photo_url'] }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-primary hover:underline"
                                        >
                                            <x-lucide-image class="h-4 w-4" aria-hidden="true" />
                                            <span>Inspect Uploaded Price Board Photo</span>
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-2 lg:flex-col lg:items-end">
                                <button
                                    type="button"
                                    wire:click="approveReport({{ $report['id'] }})"
                                    class="inline-flex min-h-10 items-center gap-1.5 rounded-lg bg-status-savings px-3.5 py-2 text-xs font-semibold text-white hover:opacity-90"
                                >
                                    <x-lucide-check class="h-4 w-4" aria-hidden="true" />
                                    <span>Approve &amp; Publish</span>
                                </button>

                                <button
                                    type="button"
                                    wire:click="rejectReport({{ $report['id'] }})"
                                    class="inline-flex min-h-10 items-center gap-1.5 rounded-lg border border-border-subtle bg-bg-canvas px-3.5 py-2 text-xs font-semibold text-text-primary hover:border-status-danger hover:text-status-danger"
                                >
                                    <x-lucide-x class="h-4 w-4" aria-hidden="true" />
                                    <span>Reject</span>
                                </button>

                                @if (! $report['user_banned'])
                                    <button
                                        type="button"
                                        wire:click="banAccount({{ $report['user_id'] }})"
                                        class="inline-flex min-h-10 items-center gap-1.5 rounded-lg bg-status-danger px-3.5 py-2 text-xs font-semibold text-white hover:opacity-90"
                                    >
                                        <x-lucide-ban class="h-4 w-4" aria-hidden="true" />
                                        <span>Ban Account</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</div>
