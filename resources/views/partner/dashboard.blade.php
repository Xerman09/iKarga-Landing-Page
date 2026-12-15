<x-layouts.app title="Station Partner Console | iKarga — Powered by USIntellix">
    <div class="flex min-h-screen flex-col lg:flex-row">
        {{-- Institutional Navy Sidebar --}}
        <aside class="w-full shrink-0 bg-brand-navy text-white lg:w-64">
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
                <a href="/" class="flex items-center gap-2.5">
                    <img
                        src="{{ asset('images/ikarga-logo.png') }}"
                        alt="iKarga logo"
                        width="36"
                        height="36"
                        class="h-9 w-9 rounded-md bg-white p-0.5 object-contain"
                    >
                    <span class="flex flex-col leading-tight">
                        <span class="font-display text-base font-bold">iKarga Partner</span>
                        <span class="text-xs text-slate-300">Powered by USIntellix</span>
                    </span>
                </a>
                <x-ui.theme-toggle class="border-white/15 bg-white/10 text-white hover:bg-white/20" />
            </div>

            <nav aria-label="Partner console navigation" class="space-y-1 p-4">
                <a href="#live-pricing" class="flex items-center gap-2.5 rounded-lg bg-white/10 px-3 py-2.5 text-sm font-medium text-white">
                    <x-lucide-gauge class="h-4 w-4" aria-hidden="true" />
                    <span>Live Pump Pricing</span>
                </a>
                <a href="#price-history" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                    <x-lucide-history class="h-4 w-4" aria-hidden="true" />
                    <span>Price Change Log</span>
                </a>
                <a href="#promo-manager" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                    <x-lucide-tag class="h-4 w-4" aria-hidden="true" />
                    <span>Fleet &amp; PUV Promos</span>
                </a>
                <a href="#benchmarking" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                    <x-lucide-bar-chart-3 class="h-4 w-4" aria-hidden="true" />
                    <span>Local Benchmarking</span>
                </a>
            </nav>

            <div class="mt-auto border-t border-white/10 p-4 text-xs text-slate-300">
                <p class="font-semibold text-white">{{ $user->name }}</p>
                <p class="mt-0.5 truncate">{{ $user->email }}</p>
                <p class="mt-1 text-slate-400">Timezone: {{ $user->timezone }}</p>
            </div>
        </aside>

        {{-- Main Portal Content --}}
        <main class="flex-1 bg-bg-canvas p-4 sm:p-6 lg:p-8">
            <div class="mx-auto max-w-6xl space-y-6">
                <header class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-5 sm:flex-row sm:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="font-display text-2xl font-bold text-text-primary">
                                {{ $station ? $station->name : 'Station Partner Console' }}
                            </h1>
                            @if ($station && $station->is_partner_verified)
                                <span class="inline-flex items-center gap-1 rounded-full bg-status-savings/15 px-2.5 py-1 text-xs font-semibold text-status-savings">
                                    <x-lucide-badge-check class="h-3.5 w-3.5" aria-hidden="true" />
                                    <span>Tier 1 Partner Verified</span>
                                </span>
                            @endif
                        </div>
                        @if ($station)
                            <p class="mt-1 text-sm text-text-secondary">
                                {{ $station->brand }} &middot; {{ $station->address }}, {{ $station->city }}
                            </p>
                        @endif
                    </div>

                    @if (count($availableStations) > 1)
                        <form method="GET" action="{{ route('partner.dashboard') }}" class="flex w-full items-end gap-2 sm:w-80">
                            <div class="flex-1">
                                <x-ui.searchable-select
                                    name="station_id"
                                    label="Switch Station"
                                    search-placeholder="Search stations..."
                                    :options="$availableStations"
                                    :selected="$station ? (string) $station->id : null"
                                />
                            </div>
                            <button
                                type="submit"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-brand-primary px-4 py-2 text-sm font-semibold text-white hover:opacity-90"
                            >
                                Load
                            </button>
                        </form>
                    @endif
                </header>

                @if ($station === null)
                    <x-ui.empty-state
                        title="No Station Assigned"
                        description="Your account is not yet linked to a fuel station. Contact USIntellix Partner Support to assign your station."
                        cta-label="Return to Landing Page"
                        cta-href="/"
                    />
                @else
                    <livewire:partner.live-price-publisher :station-id="$station->id" />
                    <livewire:partner.competitive-benchmarking :station-id="$station->id" />
                    <livewire:partner.promo-manager :station-id="$station->id" />
                    <livewire:partner.price-history-log :station-id="$station->id" />
                @endif
            </div>
        </main>
    </div>
</x-layouts.app>
