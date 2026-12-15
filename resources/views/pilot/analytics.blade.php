<x-layouts.app title="Institutional Pilot Evaluation | iKarga — Powered by USIntellix">
    <div class="min-h-screen bg-bg-canvas">
        <header class="border-b border-border-subtle bg-brand-navy text-white">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <img
                        src="{{ asset('images/ikarga-logo.png') }}"
                        alt="iKarga logo"
                        width="36"
                        height="36"
                        class="h-9 w-9 rounded-md bg-white p-0.5 object-contain"
                    >
                    <div>
                        <h1 class="font-display text-lg font-bold">iKarga Institutional Pilot Analytics</h1>
                        <p class="text-xs text-slate-300">DOTr / LGU &amp; Transport Cooperative 30-, 60-, and 90-Day Evaluation (Zero Driver PII)</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <nav aria-label="Pilot evaluation window" class="inline-flex rounded-lg bg-white/10 p-1">
                        @foreach ([30, 60, 90] as $days)
                            <a
                                href="{{ route('pilot.analytics', ['window' => $days]) }}"
                                class="min-h-9 rounded-md px-3 py-1.5 font-numeric text-xs font-semibold transition-colors {{ $windowDays === $days ? 'bg-brand-primary text-white' : 'text-slate-200 hover:bg-white/10' }}"
                            >
                                {{ $days }}-Day Pilot
                            </a>
                        @endforeach
                    </nav>
                    <x-ui.theme-toggle class="border-white/15 bg-white/10 text-white hover:bg-white/20" />
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
            <section aria-label="Pilot KPI summary" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-border-subtle bg-bg-surface p-5">
                    <p class="text-xs font-medium text-text-secondary">Pilot Window</p>
                    <p class="mt-1 font-kpi text-2xl font-bold text-text-primary">{{ $windowDays }} Days</p>
                    <p class="mt-1 text-xs text-text-secondary">{{ $kpis['participating_fleets'] }} active / {{ $kpis['registered_fleets'] }} enrolled coops</p>
                </div>

                <div class="rounded-2xl border border-border-subtle bg-bg-surface p-5">
                    <p class="text-xs font-medium text-text-secondary">Verified Refuel Volume</p>
                    <p class="mt-1 font-numeric text-2xl font-bold text-text-primary">{{ number_format($kpis['total_liters'], 1) }} L</p>
                    <p class="mt-1 text-xs text-text-secondary">{{ number_format($kpis['refuel_count']) }} anonymized transactions</p>
                </div>

                <div class="rounded-2xl border border-border-subtle bg-bg-surface p-5">
                    <p class="text-xs font-medium text-text-secondary">Total Actual Spend</p>
                    <p class="mt-1 font-numeric text-2xl font-bold text-brand-primary">{{ $kpis['actual_spend_formatted'] }}</p>
                    <p class="mt-1 text-xs text-text-secondary">Aggregated regional spend</p>
                </div>

                <div class="rounded-2xl border border-status-savings/30 bg-status-savings/10 p-5">
                    <p class="text-xs font-medium text-text-secondary">Cumulative Pilot Savings</p>
                    <p class="mt-1 font-numeric text-2xl font-bold text-status-savings">{{ $kpis['total_savings_formatted'] }}</p>
                    <p class="mt-1 text-xs text-text-secondary">Verified vs. city DOE baseline</p>
                </div>
            </section>

            <livewire:pilot.regional-price-heatmap />
        </main>
    </div>
</x-layouts.app>
