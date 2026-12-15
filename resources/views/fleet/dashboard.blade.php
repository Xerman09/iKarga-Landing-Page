<x-layouts.app title="B2B Fleet Operator Portal | iKarga — Powered by USIntellix">
    <div class="flex min-h-screen flex-col lg:flex-row">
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
                        <span class="font-display text-base font-bold">iKarga Fleet</span>
                        <span class="text-xs text-slate-300">Powered by USIntellix</span>
                    </span>
                </a>
                <x-ui.theme-toggle class="border-white/15 bg-white/10 text-white hover:bg-white/20" />
            </div>

            <nav aria-label="Fleet portal navigation" class="space-y-1 p-4">
                <a href="#fleet-savings" class="flex items-center gap-2.5 rounded-lg bg-white/10 px-3 py-2.5 text-sm font-medium text-white">
                    <x-lucide-trending-down class="h-4 w-4" aria-hidden="true" />
                    <span>Savings Dashboard</span>
                </a>
                <a href="#fleet-vehicles" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                    <x-lucide-car class="h-4 w-4" aria-hidden="true" />
                    <span>Vehicles</span>
                </a>
                <a href="#fleet-corridors" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                    <x-lucide-route class="h-4 w-4" aria-hidden="true" />
                    <span>Whitelisted Stations</span>
                </a>
                <a href="#fleet-allowances" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white">
                    <x-lucide-wallet class="h-4 w-4" aria-hidden="true" />
                    <span>Fuel Allowances</span>
                </a>
            </nav>

            <div class="mt-auto border-t border-white/10 p-4 text-xs text-slate-300">
                <p class="font-semibold text-white">{{ $user->name }}</p>
                <p class="mt-0.5 truncate">{{ $user->email }}</p>
                <p class="mt-1 text-status-savings">MFA Verified Session</p>
            </div>
        </aside>

        <main class="flex-1 bg-bg-canvas p-4 sm:p-6 lg:p-8">
            <div class="mx-auto max-w-7xl space-y-6">
                <header class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-5 sm:flex-row sm:items-center">
                    <div>
                        <h1 class="font-display text-2xl font-bold text-text-primary">
                            {{ $fleet ? $fleet->name : 'Fleet Operator Portal' }}
                        </h1>
                        @if ($fleet)
                            <p class="mt-1 text-sm text-text-secondary">
                                Code: <span class="font-numeric font-semibold">{{ $fleet->code }}</span>
                                @if ($fleet->city)
                                    &middot; {{ $fleet->city }}
                                @endif
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <a
                                    href="{{ route('fleet.reports.export', ['format' => 'csv', 'period' => 'monthly', 'fleet_id' => $fleet->id]) }}"
                                    class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-border-subtle bg-bg-surface px-3 py-1.5 text-xs font-semibold text-text-primary hover:border-brand-primary hover:text-brand-primary"
                                >
                                    <x-lucide-file-spreadsheet class="h-3.5 w-3.5" aria-hidden="true" />
                                    <span>Export CSV</span>
                                </a>
                                <a
                                    href="{{ route('fleet.reports.export', ['format' => 'pdf', 'period' => 'monthly', 'fleet_id' => $fleet->id]) }}"
                                    class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-border-subtle bg-bg-surface px-3 py-1.5 text-xs font-semibold text-text-primary hover:border-brand-primary hover:text-brand-primary"
                                >
                                    <x-lucide-file-text class="h-3.5 w-3.5" aria-hidden="true" />
                                    <span>Export PDF</span>
                                </a>
                            </div>
                        @endif
                    </div>

                    @if (count($availableFleets) > 1)
                        <form method="GET" action="{{ route('fleet.dashboard') }}" class="flex w-full items-end gap-2 sm:w-80">
                            <div class="flex-1">
                                <x-ui.searchable-select
                                    name="fleet_id"
                                    label="Switch Fleet"
                                    search-placeholder="Search fleets..."
                                    :options="$availableFleets"
                                    :selected="$fleet ? (string) $fleet->id : null"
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

                @if ($fleet === null)
                    <x-ui.empty-state
                        title="No Fleet Assigned"
                        description="Your manager account is not yet linked to a fleet organization. Contact USIntellix Fleet Onboarding."
                        cta-label="Return to Landing Page"
                        cta-href="/"
                    />
                @else
                    <div id="fleet-workspace" class="space-y-6">
                        <livewire:fleet.savings-dashboard :fleet-id="$fleet->id" />
                        <livewire:fleet.vehicle-manager :fleet-id="$fleet->id" />
                        <livewire:fleet.corridor-whitelist-manager :fleet-id="$fleet->id" />
                    </div>
                @endif
            </div>
        </main>
    </div>
</x-layouts.app>
