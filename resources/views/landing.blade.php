<x-layouts.app title="iKarga — Powered by USIntellix | Real-Time Fuel Price Intelligence">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-brand-primary focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white"
    >
        Skip to main content
    </a>

    <header
        x-data="{ mobileOpen: false }"
        class="sticky top-0 z-40 border-b border-border-subtle bg-bg-surface/95 backdrop-blur"
    >
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="/" class="flex items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-navy text-white">
                    <x-lucide-fuel class="h-5 w-5" aria-hidden="true" />
                </span>
                <span class="flex flex-col leading-tight">
                    <span class="font-display text-lg font-extrabold tracking-tight text-text-primary">iKarga</span>
                    <span class="text-xs font-medium text-text-secondary">Powered by USIntellix</span>
                </span>
            </a>

            <nav aria-label="Primary navigation" class="hidden items-center gap-6 md:flex">
                <a href="#drivers" class="text-sm font-medium text-text-secondary transition-colors hover:text-brand-primary">Drivers &amp; PUV</a>
                <a href="#fleet-roi" class="text-sm font-medium text-text-secondary transition-colors hover:text-brand-primary">Fleet ROI</a>
                <a href="#partners" class="text-sm font-medium text-text-secondary transition-colors hover:text-brand-primary">Station Partners</a>
                <a href="#pilot" class="text-sm font-medium text-text-secondary transition-colors hover:text-brand-primary">DOTr &amp; LGU Pilot</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <x-ui.theme-toggle />

                <a
                    href="/partner"
                    class="hidden min-h-10 items-center justify-center rounded-lg border border-border-subtle bg-bg-canvas px-3.5 py-2 text-sm font-semibold text-text-primary transition-colors hover:border-brand-primary hover:text-brand-primary sm:inline-flex"
                >
                    Partner Console
                </a>

                <a
                    href="#request-demo"
                    class="hidden min-h-10 items-center justify-center rounded-lg bg-brand-primary px-4 py-2 text-sm font-semibold text-white transition-opacity hover:opacity-90 sm:inline-flex"
                >
                    Request Demo
                </a>

                <button
                    type="button"
                    x-on:click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-label="Toggle navigation menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-border-subtle bg-bg-surface text-text-primary md:hidden"
                >
                    <x-lucide-menu x-show="!mobileOpen" class="h-5 w-5" aria-hidden="true" />
                    <x-lucide-x x-show="mobileOpen" x-cloak class="h-5 w-5" aria-hidden="true" />
                </button>
            </div>
        </div>

        <nav
            x-show="mobileOpen"
            x-cloak
            aria-label="Mobile navigation"
            class="border-t border-border-subtle bg-bg-surface px-4 py-3 md:hidden"
        >
            <div class="flex flex-col gap-2">
                <a href="#drivers" x-on:click="mobileOpen = false" class="rounded-lg px-3 py-2 text-sm font-medium text-text-primary hover:bg-brand-tint">Drivers &amp; PUV</a>
                <a href="#fleet-roi" x-on:click="mobileOpen = false" class="rounded-lg px-3 py-2 text-sm font-medium text-text-primary hover:bg-brand-tint">Fleet ROI Calculator</a>
                <a href="#partners" x-on:click="mobileOpen = false" class="rounded-lg px-3 py-2 text-sm font-medium text-text-primary hover:bg-brand-tint">Station Partners</a>
                <a href="#pilot" x-on:click="mobileOpen = false" class="rounded-lg px-3 py-2 text-sm font-medium text-text-primary hover:bg-brand-tint">DOTr &amp; LGU Pilot</a>
                <a href="/partner" class="rounded-lg px-3 py-2 text-sm font-semibold text-brand-primary hover:bg-brand-tint">Partner Console</a>
                <a href="{{ $apkDownloadUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-brand-primary bg-brand-tint px-4 py-2.5 text-sm font-semibold text-brand-primary">
                    <x-lucide-download class="h-4 w-4" aria-hidden="true" />
                    <span>Download Android App (APK)</span>
                </a>
                <a href="#request-demo" x-on:click="mobileOpen = false" class="mt-1 inline-flex min-h-11 items-center justify-center rounded-lg bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white">Request Demo</a>
            </div>
        </nav>
    </header>

    <main id="main-content" class="bg-bg-canvas text-text-primary">
        {{-- 1. Hero with Live Savings Estimator Widget --}}
        <section aria-labelledby="hero-heading" class="border-b border-border-subtle">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-20">
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-brand-tint px-3.5 py-1.5 text-xs font-semibold text-brand-primary">
                        <x-lucide-shield-check class="h-4 w-4" aria-hidden="true" />
                        <span>Philippines Real-Time Fuel Price Intelligence</span>
                    </div>

                    <h1 id="hero-heading" class="mt-5 font-display text-3xl font-extrabold tracking-tight text-text-primary sm:text-5xl">
                        Save on every liter with verified station prices and net detour savings.
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-text-secondary sm:text-lg">
                        iKarga combines Tier 1 partner-verified pump prices, AI-assisted driver crowdsourcing, and DOE weekly baselines so Filipino motorists, PUV operators, and commercial fleets never overpay at the pump.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a
                            href="{{ $apkDownloadUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-brand-primary px-5 py-3 text-sm font-semibold text-white transition-opacity hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
                        >
                            <x-lucide-download class="h-4 w-4" aria-hidden="true" />
                            <span>Download Android App (APK)</span>
                        </a>
                        <a
                            href="#request-demo"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-brand-primary bg-brand-tint px-5 py-3 text-sm font-semibold text-brand-primary transition-colors hover:bg-brand-primary hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
                        >
                            <span>Book a Fleet or Pilot Demo</span>
                            <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                        </a>
                        <a
                            href="#fleet-roi"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-border-subtle bg-bg-surface px-5 py-3 text-sm font-semibold text-text-primary transition-colors hover:border-brand-primary hover:text-brand-primary"
                        >
                            <x-lucide-calculator class="h-4 w-4" aria-hidden="true" />
                            <span>Calculate Fleet ROI</span>
                        </a>
                    </div>

                    <dl class="mt-10 grid grid-cols-3 gap-4 border-t border-border-subtle pt-6">
                        <div>
                            <dt class="text-xs font-medium text-text-secondary">Price Tiers</dt>
                            <dd class="mt-1 font-kpi text-xl font-bold text-text-primary">4-Tier</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-text-secondary">Tuesday Auto-Sync</dt>
                            <dd class="mt-1 font-numeric text-xl font-bold text-brand-primary">6:00 AM</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-text-secondary">Avg. Spread / L</dt>
                            <dd class="mt-1 font-numeric text-xl font-bold text-status-savings">₱2.50–₱6.00</dd>
                        </div>
                    </dl>
                </div>

                {{-- Live Savings Estimator Widget --}}
                <div
                    x-data="{
                        litersPerRefill: 35,
                        refillsPerWeek: 3,
                        savingsPerLiter: 3.50,
                        detourKm: 1.5,
                        kmPerLiter: 10,
                        pumpPrice: 56.50,
                        get grossPerRefill() {
                            return this.litersPerRefill * this.savingsPerLiter;
                        },
                        get detourCost() {
                            return ((this.detourKm * 2) / Math.max(1, this.kmPerLiter)) * this.pumpPrice;
                        },
                        get netPerRefill() {
                            return Math.max(0, this.grossPerRefill - this.detourCost);
                        },
                        get monthlyNet() {
                            return this.netPerRefill * this.refillsPerWeek * 4.33;
                        },
                        get annualNet() {
                            return this.monthlyNet * 12;
                        },
                        formatPhp(val) {
                            return '₱' + Number(val).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        }
                    }"
                    class="rounded-2xl border border-border-subtle bg-bg-surface p-6 shadow-sm lg:col-span-5"
                >
                    <div class="flex items-center justify-between gap-3 border-b border-border-subtle pb-4">
                        <div>
                            <h2 class="font-display text-lg font-bold text-text-primary">Live Net Savings Estimator</h2>
                            <p class="text-xs text-text-secondary">Accounts for round-trip detour fuel burn</p>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-status-savings/15 px-2.5 py-1 text-xs font-semibold text-status-savings">
                            <x-lucide-trending-down class="h-3.5 w-3.5" aria-hidden="true" />
                            <span>Live</span>
                        </span>
                    </div>

                    <div class="mt-5 space-y-4">
                        <div>
                            <div class="flex items-center justify-between text-sm">
                                <label for="hero-liters" class="font-medium text-text-primary">Refill Volume</label>
                                <span class="font-numeric font-semibold text-brand-primary" x-text="litersPerRefill + ' L'"></span>
                            </div>
                            <input
                                id="hero-liters"
                                type="range"
                                min="10"
                                max="100"
                                step="5"
                                x-model.number="litersPerRefill"
                                class="mt-2 w-full accent-brand-primary"
                            >
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-sm">
                                <label for="hero-spread" class="font-medium text-text-primary">Local Price Spread (per liter)</label>
                                <span class="font-numeric font-semibold text-brand-primary" x-text="'₱' + Number(savingsPerLiter).toFixed(2)"></span>
                            </div>
                            <input
                                id="hero-spread"
                                type="range"
                                min="1"
                                max="8"
                                step="0.25"
                                x-model.number="savingsPerLiter"
                                class="mt-2 w-full accent-brand-primary"
                            >
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="hero-refills" class="block text-xs font-medium text-text-secondary">Refills / Week</label>
                                <input
                                    id="hero-refills"
                                    type="number"
                                    min="1"
                                    max="14"
                                    x-model.number="refillsPerWeek"
                                    class="mt-1 w-full rounded-lg border border-border-subtle bg-bg-canvas px-3 py-2 font-numeric text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>
                            <div>
                                <label for="hero-detour" class="block text-xs font-medium text-text-secondary">One-Way Detour (km)</label>
                                <input
                                    id="hero-detour"
                                    type="number"
                                    min="0"
                                    max="10"
                                    step="0.5"
                                    x-model.number="detourKm"
                                    class="mt-1 w-full rounded-lg border border-border-subtle bg-bg-canvas px-3 py-2 font-numeric text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 rounded-xl bg-brand-tint p-4">
                        <div class="flex items-center justify-between text-xs text-text-secondary">
                            <span>Est. Net Savings / Refill</span>
                            <span class="font-numeric font-semibold text-text-primary" x-text="formatPhp(netPerRefill)"></span>
                        </div>
                        <div class="mt-3 grid grid-cols-2 gap-4 border-t border-border-subtle pt-3">
                            <div>
                                <p class="text-xs font-medium text-text-secondary">Monthly Net Savings</p>
                                <p class="mt-0.5 font-numeric text-xl font-bold text-status-savings" x-text="formatPhp(monthlyNet)"></p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-text-secondary">Annual Net Savings</p>
                                <p class="mt-0.5 font-numeric text-xl font-bold text-brand-primary" x-text="formatPhp(annualNet)"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Driver & PUV Benefits --}}
        <section id="drivers" aria-labelledby="drivers-heading" class="border-b border-border-subtle py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-accent">For Drivers &amp; PUV Operators</p>
                    <h2 id="drivers-heading" class="mt-2 font-display text-2xl font-bold text-text-primary sm:text-3xl">
                        Built for daily Philippine routes, jeepneys, TNVS, and delivery riders.
                    </h2>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <article class="rounded-xl border border-border-subtle bg-bg-surface p-6">
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-brand-tint text-brand-primary">
                            <x-lucide-map-pin class="h-5 w-5" aria-hidden="true" />
                        </div>
                        <h3 class="mt-4 font-display text-base font-bold text-text-primary">Net Detour Savings</h3>
                        <p class="mt-2 text-sm leading-relaxed text-text-secondary">
                            Ranks stations by true peso savings after deducting round-trip fuel burn—never chasing a cheaper pump that costs more to reach.
                        </p>
                    </article>

                    <article class="rounded-xl border border-border-subtle bg-bg-surface p-6">
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-brand-tint text-brand-primary">
                            <x-lucide-badge-check class="h-5 w-5" aria-hidden="true" />
                        </div>
                        <h3 class="mt-4 font-display text-base font-bold text-text-primary">4-Tier Source Clarity</h3>
                        <p class="mt-2 text-sm leading-relaxed text-text-secondary">
                            Every pump price clearly shows whether it is Partner Verified, AI OCR Verified, Google Places, or Tuesday DOE Estimated.
                        </p>
                    </article>

                    <article class="rounded-xl border border-border-subtle bg-bg-surface p-6">
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-brand-tint text-brand-primary">
                            <x-lucide-wifi-off class="h-5 w-5" aria-hidden="true" />
                        </div>
                        <h3 class="mt-4 font-display text-base font-bold text-text-primary">Offline Route Cache</h3>
                        <p class="mt-2 text-sm leading-relaxed text-text-secondary">
                            Cached corridor prices stay readable in low-signal areas, while logged refuels sync automatically once connectivity returns.
                        </p>
                    </article>

                    <article class="rounded-xl border border-border-subtle bg-bg-surface p-6">
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-brand-tint text-brand-primary">
                            <x-lucide-bell-ring class="h-5 w-5" aria-hidden="true" />
                        </div>
                        <h3 class="mt-4 font-display text-base font-bold text-text-primary">Tuesday Hike Alerts</h3>
                        <p class="mt-2 text-sm leading-relaxed text-text-secondary">
                            Automated advisories ahead of weekly 6:00 AM Tuesday oil adjustments help drivers time full-tank refills before price hikes.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        {{-- 3. Fleet Operator ROI Calculator (1 to 500+ vehicles) --}}
        <section id="fleet-roi" aria-labelledby="fleet-roi-heading" class="border-b border-border-subtle bg-bg-surface py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-brand-accent">B2B Fleet Management</p>
                        <h2 id="fleet-roi-heading" class="mt-2 font-display text-2xl font-bold text-text-primary sm:text-3xl">
                            Fleet Operator ROI Calculator (1 to 500+ Vehicles)
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-text-secondary">
                            Model how route-aligned station whitelisting, anomaly alerts, and digital fuel allowance liquidation cut fleet fuel spend across PUV cooperatives and logistics fleets.
                        </p>

                        <ul class="mt-6 space-y-3 text-sm text-text-primary">
                            <li class="flex items-start gap-2.5">
                                <x-lucide-check-circle-2 class="mt-0.5 h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
                                <span>Pin lowest-cost whitelisted stations along fixed delivery or franchise corridors.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <x-lucide-check-circle-2 class="mt-0.5 h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
                                <span>Flag off-route refueling, abnormal frequency, or sudden km/L drops automatically.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <x-lucide-check-circle-2 class="mt-0.5 h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
                                <span>Export audit-ready weekly and monthly CSV/PDF liquidation reports.</span>
                            </li>
                        </ul>
                    </div>

                    <div
                        x-data="{
                            vehicles: 50,
                            litersPerDay: 40,
                            operatingDaysPerMonth: 26,
                            pesoSavingsPerLiter: 3.00,
                            get monthlyLiters() {
                                return this.vehicles * this.litersPerDay * this.operatingDaysPerMonth;
                            },
                            get monthlySavings() {
                                return this.monthlyLiters * this.pesoSavingsPerLiter;
                            },
                            get annualSavings() {
                                return this.monthlySavings * 12;
                            },
                            formatPhp(val) {
                                return '₱' + Number(val).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                            }
                        }"
                        class="rounded-2xl border border-border-subtle bg-bg-canvas p-6 lg:col-span-7"
                    >
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <div class="flex items-center justify-between text-sm">
                                    <label for="roi-vehicles" class="font-semibold text-text-primary">Fleet Size (1 to 500+ vehicles)</label>
                                    <span class="font-numeric text-base font-bold text-brand-primary" x-text="vehicles + ' units'"></span>
                                </div>
                                <input
                                    id="roi-vehicles"
                                    type="range"
                                    min="1"
                                    max="500"
                                    step="1"
                                    x-model.number="vehicles"
                                    class="mt-2 w-full accent-brand-primary"
                                >
                                <div class="mt-1 flex justify-between font-numeric text-xs text-text-secondary">
                                    <span>1 unit</span>
                                    <span>100</span>
                                    <span>250</span>
                                    <span>500+ units</span>
                                </div>
                            </div>

                            <div>
                                <label for="roi-liters" class="block text-xs font-medium text-text-secondary">Avg. Liters / Vehicle / Day</label>
                                <input
                                    id="roi-liters"
                                    type="number"
                                    min="5"
                                    max="300"
                                    x-model.number="litersPerDay"
                                    class="mt-1 w-full rounded-lg border border-border-subtle bg-bg-surface px-3 py-2 font-numeric text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="roi-spread" class="block text-xs font-medium text-text-secondary">Avg. Savings / Liter (PHP)</label>
                                <input
                                    id="roi-spread"
                                    type="number"
                                    min="0.5"
                                    max="10"
                                    step="0.25"
                                    x-model.number="pesoSavingsPerLiter"
                                    class="mt-1 w-full rounded-lg border border-border-subtle bg-bg-surface px-3 py-2 font-numeric text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-1 gap-4 rounded-xl bg-brand-navy p-5 text-white sm:grid-cols-3">
                            <div>
                                <p class="text-xs text-slate-300">Monthly Volume</p>
                                <p class="mt-1 font-numeric text-lg font-bold" x-text="Number(monthlyLiters).toLocaleString('en-PH') + ' L'"></p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-300">Est. Monthly Savings</p>
                                <p class="mt-1 font-numeric text-lg font-bold text-status-savings" x-text="formatPhp(monthlySavings)"></p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-300">Est. Annual Savings</p>
                                <p class="mt-1 font-numeric text-lg font-bold text-brand-accent" x-text="formatPhp(annualSavings)"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. Station Partner Program & 5. DOTr/LGU Pilot Proposition --}}
        <section id="partners" aria-labelledby="partners-heading" class="border-b border-border-subtle py-16">
            <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
                <article class="rounded-2xl border border-border-subtle bg-bg-surface p-8">
                    <div class="inline-flex items-center gap-2 rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-primary">
                        <x-lucide-store class="h-4 w-4" aria-hidden="true" />
                        <span>Station Partner Program</span>
                    </div>
                    <h2 id="partners-heading" class="mt-4 font-display text-2xl font-bold text-text-primary">
                        Turn competitive pump prices into high-volume fleet foot traffic.
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-text-secondary">
                        Station managers publish real-time pump prices in seconds via the iKarga Partner Console—instantly earning the Tier 1 Partner Verified badge, launching targeted PUV/fleet rebates, and benchmarking against anonymized 3–5 km neighboring stations.
                    </p>
                    <div class="mt-6">
                        <a
                            href="/partner"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                        >
                            <span>Open Station Partner Console</span>
                            <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                        </a>
                    </div>
                </article>

                <article id="pilot" class="rounded-2xl border border-border-subtle bg-bg-surface p-8">
                    <div class="inline-flex items-center gap-2 rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-accent">
                        <x-lucide-landmark class="h-4 w-4" aria-hidden="true" />
                        <span>DOTr &amp; LGU Institutional Pilot</span>
                    </div>
                    <h2 class="mt-4 font-display text-2xl font-bold text-text-primary">
                        Structured 30-, 60-, and 90-day transport cooperative &amp; regional pilots.
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-text-secondary">
                        Designed for DOTr, LGUs, and transport cooperatives seeking verifiable fuel cost relief. Includes anonymized regional price transparency heatmaps, corridor spread analytics, and full RA 10173 (Philippine Data Privacy Act) compliance.
                    </p>
                    <div class="mt-6">
                        <a
                            href="#request-demo"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-border-subtle bg-bg-canvas px-4 py-2.5 text-sm font-semibold text-text-primary transition-colors hover:border-brand-primary hover:text-brand-primary"
                        >
                            <span>Request Pilot Brief</span>
                            <x-lucide-file-text class="h-4 w-4" aria-hidden="true" />
                        </a>
                    </div>
                </article>
            </div>
        </section>

        {{-- 6. Partner / Demo Request Form (Cloudflare Turnstile Protected) --}}
        <section id="request-demo" aria-labelledby="demo-heading" class="py-16">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-2xl border border-border-subtle bg-bg-surface p-6 sm:p-8">
                    <div class="text-center">
                        <p class="text-xs font-semibold uppercase tracking-wider text-brand-primary">Get Started with iKarga</p>
                        <h2 id="demo-heading" class="mt-2 font-display text-2xl font-bold text-text-primary sm:text-3xl">
                            Request a Fleet, Station Partner, or Institutional Pilot Demo
                        </h2>
                        <p class="mt-2 text-sm text-text-secondary">
                            Speak directly with the USIntellix onboarding team.
                        </p>
                    </div>

                    @if (session('demo_submitted'))
                        <div role="status" class="mt-6 flex items-start gap-3 rounded-xl border border-status-savings/40 bg-status-savings/10 p-4 text-sm text-text-primary">
                            <x-lucide-check-circle-2 class="mt-0.5 h-5 w-5 shrink-0 text-status-savings" aria-hidden="true" />
                            <span>{{ session('demo_submitted') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="mt-6 rounded-xl border border-status-danger/40 bg-status-danger/10 p-4 text-sm text-text-primary">
                            <p class="font-semibold text-status-danger">Please review the highlighted fields:</p>
                            <ul class="mt-1 list-disc pl-5 text-xs text-text-secondary">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('landing.demo-requests.store') }}" class="mt-6 space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="full_name" class="mb-1.5 block text-sm font-medium text-text-primary">Full Name</label>
                                <input
                                    id="full_name"
                                    name="full_name"
                                    type="text"
                                    required
                                    value="{{ old('full_name') }}"
                                    placeholder="Juan Dela Cruz"
                                    class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-medium text-text-primary">Work Email</label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    required
                                    value="{{ old('email') }}"
                                    placeholder="juan@company.ph"
                                    class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="organization" class="mb-1.5 block text-sm font-medium text-text-primary">Organization / Cooperative / Station</label>
                                <input
                                    id="organization"
                                    name="organization"
                                    type="text"
                                    required
                                    value="{{ old('organization') }}"
                                    placeholder="Metro Express Transport Coop"
                                    class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>

                            <div>
                                <x-ui.searchable-select
                                    name="inquiry_type"
                                    id="inquiry_type"
                                    label="Program Interest"
                                    placeholder="Select program"
                                    search-placeholder="Filter programs..."
                                    :options="$inquiryTypes"
                                    :selected="old('inquiry_type', 'fleet_operator')"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <x-ui.searchable-select
                                    name="city"
                                    id="city"
                                    label="Primary City / Hub"
                                    placeholder="Select city"
                                    search-placeholder="Search Philippine cities..."
                                    :options="$cities"
                                    :selected="old('city')"
                                />
                            </div>

                            <div>
                                <label for="fleet_size" class="mb-1.5 block text-sm font-medium text-text-primary">Fleet Size or Station Count (Optional)</label>
                                <input
                                    id="fleet_size"
                                    name="fleet_size"
                                    type="number"
                                    min="1"
                                    max="50000"
                                    value="{{ old('fleet_size') }}"
                                    placeholder="e.g. 45"
                                    class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-canvas px-3.5 py-2.5 font-numeric text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="message" class="mb-1.5 block text-sm font-medium text-text-primary">Project Notes (Optional)</label>
                            <textarea
                                id="message"
                                name="message"
                                rows="3"
                                placeholder="Tell us about your routes, stations, or pilot goals..."
                                class="w-full rounded-lg border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                            >{{ old('message') }}</textarea>
                        </div>

                        {{-- Explicit opt-in consent checkbox (never pre-checked, RA 10173 compliant) --}}
                        <div class="flex items-start gap-3">
                            <input
                                id="consent_accepted"
                                name="consent_accepted"
                                type="checkbox"
                                value="1"
                                required
                                class="mt-1 h-4 w-4 rounded border-border-subtle text-brand-primary focus:ring-brand-primary"
                            >
                            <label for="consent_accepted" class="text-xs leading-relaxed text-text-secondary">
                                I explicitly consent to USIntellix processing my contact information to respond to this inquiry in accordance with the Philippine Data Privacy Act (RA 10173).
                            </label>
                        </div>

                        {{-- Cloudflare Turnstile Widget --}}
                        @if ($turnstileSiteKey !== '' && $turnstileSiteKey !== 'your_cloudflare_turnstile_site_key_here')
                            <div class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}"></div>
                            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                        @endif

                        <button
                            type="submit"
                            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-primary px-5 py-3 text-sm font-semibold text-white transition-opacity hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
                        >
                            <span>Submit Demo Request</span>
                            <x-lucide-send class="h-4 w-4" aria-hidden="true" />
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-border-subtle bg-brand-navy text-white">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-10 sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <div>
                <p class="font-display text-base font-bold">iKarga — Powered by USIntellix</p>
                <p class="mt-1 text-sm text-slate-300">Real-Time Fuel Price Intelligence, Detour Savings &amp; Fleet Management Platform (Philippines)</p>
                <p class="mt-1 text-xs text-slate-300">RA 10173 Data Protection Officer: <a href="mailto:dpo@ikarga.ph" class="underline hover:text-white">dpo@ikarga.ph</a></p>
            </div>
            <div class="flex flex-col items-start gap-2 sm:items-end">
                <nav aria-label="Footer legal links" class="flex flex-wrap items-center gap-4 text-xs font-medium text-slate-200">
                    <a href="{{ $apkDownloadUrl }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-white underline-offset-4 hover:underline">Download Android APK</a>
                    <a href="{{ route('legal.privacy') }}" class="underline-offset-4 hover:underline">Privacy Policy</a>
                    <a href="{{ route('legal.terms') }}" class="underline-offset-4 hover:underline">Terms of Service</a>
                    <a href="{{ route('legal.refund') }}" class="underline-offset-4 hover:underline">Refund Policy</a>
                    <a href="{{ route('legal.cookies') }}" class="underline-offset-4 hover:underline">Cookie Policy</a>
                </nav>
                <p class="text-xs text-slate-300">&copy; {{ date('Y') }} USIntellix. All rights reserved.</p>
            </div>
        </div>
    </footer>
</x-layouts.app>
