<x-layouts.app title="iKarga — Powered by USIntellix | Fuel Price Intelligence &amp; Fleet Operations">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-brand-primary focus:px-4 py-2 focus:text-sm focus:font-semibold focus:text-white"
    >
        Skip to main content
    </a>

    {{-- USIntellix Enterprise Provenance Bar --}}
    <div class="border-b border-white/10 bg-brand-navy text-xs text-slate-300">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-6 gap-y-1.5 px-4 py-2 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                <span class="font-semibold text-white">USIntellix</span>
                <span class="text-slate-400">|</span>
                <span>Chicago, IL &amp; Las Piñas City, Philippines</span>
                <span class="hidden text-slate-400 sm:inline">|</span>
                <a href="https://usintellix.com" target="_blank" rel="noopener noreferrer" class="hidden text-slate-200 underline-offset-4 hover:text-white hover:underline sm:inline">usintellix.com</a>
            </div>
            <div class="flex items-center gap-4 font-numeric text-[11px] text-slate-200">
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-status-savings" aria-hidden="true"></span>
                    <span>DOE Sync: Tue 06:00 PHT</span>
                </span>
                <a href="/fleet" class="hidden hover:text-white hover:underline md:inline">Fleet Portal</a>
                <a href="/pilot" class="hidden hover:text-white hover:underline md:inline">Pilot Workspace</a>
            </div>
        </div>
    </div>

    {{-- Main Navigation Header --}}
    <header
        x-data="{ mobileOpen: false }"
        class="sticky top-0 z-40 border-b border-border-subtle bg-bg-surface/95 backdrop-blur"
    >
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="/" class="flex items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">
                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-brand-navy text-white">
                    <x-lucide-fuel class="h-4 w-4" aria-hidden="true" />
                </span>
                <span class="flex flex-col leading-none">
                    <span class="font-display text-lg font-extrabold tracking-tight text-text-primary">iKarga</span>
                    <span class="mt-0.5 text-[11px] font-medium tracking-wide text-text-secondary">Powered by USIntellix</span>
                </span>
            </a>

            <nav aria-label="Primary navigation" class="hidden items-center gap-7 md:flex">
                <a href="#drivers" class="text-sm font-medium text-text-secondary transition-colors hover:text-text-primary">Price Engine</a>
                <a href="#fleet-roi" class="text-sm font-medium text-text-secondary transition-colors hover:text-text-primary">Fleet ROI</a>
                <a href="#partners" class="text-sm font-medium text-text-secondary transition-colors hover:text-text-primary">Station Partners</a>
                <a href="#pilot" class="text-sm font-medium text-text-secondary transition-colors hover:text-text-primary">DOTr &amp; LGU Pilot</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <x-ui.theme-toggle />

                <a
                    href="/partner"
                    class="hidden min-h-10 items-center justify-center rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2 text-sm font-semibold text-text-primary transition-colors hover:border-brand-primary hover:text-brand-primary sm:inline-flex"
                >
                    Partner Console
                </a>

                <a
                    href="#request-demo"
                    class="hidden min-h-10 items-center justify-center rounded-md bg-brand-primary px-4 py-2 text-sm font-semibold text-white transition-opacity hover:opacity-90 sm:inline-flex"
                >
                    Book Demo
                </a>

                <button
                    type="button"
                    x-on:click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-label="Toggle navigation menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-border-subtle bg-bg-surface text-text-primary md:hidden"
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
            <div class="flex flex-col gap-1.5">
                <a href="#drivers" x-on:click="mobileOpen = false" class="rounded-md px-3 py-2 text-sm font-medium text-text-primary hover:bg-brand-tint">Price Engine &amp; Drivers</a>
                <a href="#fleet-roi" x-on:click="mobileOpen = false" class="rounded-md px-3 py-2 text-sm font-medium text-text-primary hover:bg-brand-tint">Fleet ROI Calculator</a>
                <a href="#partners" x-on:click="mobileOpen = false" class="rounded-md px-3 py-2 text-sm font-medium text-text-primary hover:bg-brand-tint">Station Partners</a>
                <a href="#pilot" x-on:click="mobileOpen = false" class="rounded-md px-3 py-2 text-sm font-medium text-text-primary hover:bg-brand-tint">DOTr &amp; LGU Pilot</a>
                <a href="/partner" class="rounded-md px-3 py-2 text-sm font-semibold text-brand-primary hover:bg-brand-tint">Partner Console</a>
                <a href="{{ $apkDownloadUrl }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex min-h-11 items-center justify-center gap-2 rounded-md border border-brand-primary bg-brand-tint px-4 py-2.5 text-sm font-semibold text-brand-primary">
                    <x-lucide-download class="h-4 w-4" aria-hidden="true" />
                    <span>Download Android App (APK)</span>
                </a>
                <a href="#request-demo" x-on:click="mobileOpen = false" class="inline-flex min-h-11 items-center justify-center rounded-md bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white">Book a Fleet or Pilot Demo</a>
            </div>
        </nav>
    </header>

    <main id="main-content" class="bg-bg-canvas text-text-primary">
        {{-- 1. Editorial Enterprise Hero + Precision Savings Instrument --}}
        <section aria-labelledby="hero-heading" class="border-b border-border-subtle bg-bg-surface">
            <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-12 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-20">
                <div class="lg:col-span-7">
                    <p class="border-l-2 border-brand-primary pl-3 font-numeric text-xs font-semibold uppercase tracking-[0.14em] text-brand-primary">
                        Philippine Fuel Price Intelligence &amp; Fleet Control
                    </p>

                    <h1 id="hero-heading" class="mt-5 font-display text-3xl font-extrabold leading-[1.08] tracking-[-0.03em] text-text-primary sm:text-5xl">
                        Stop overpaying at the pump. Verify real station prices before you detour.
                    </h1>

                    <p class="mt-6 max-w-xl text-base leading-relaxed text-text-secondary sm:text-lg">
                        Built by <strong class="font-semibold text-text-primary">USIntellix</strong> for Philippine routes—combining Tier 1 station-published rates, OCR-verified price boards, and Tuesday 6:00 AM DOE baselines with round-trip detour fuel math.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a
                            href="{{ $apkDownloadUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-brand-primary px-5 py-3 text-sm font-semibold text-white transition-opacity hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
                        >
                            <x-lucide-download class="h-4 w-4" aria-hidden="true" />
                            <span>Download Android App (APK)</span>
                        </a>
                        <a
                            href="#request-demo"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md border border-border-subtle bg-bg-canvas px-5 py-3 text-sm font-semibold text-text-primary transition-colors hover:border-brand-primary hover:text-brand-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
                        >
                            <span>Book a Fleet or Pilot Demo</span>
                            <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                        </a>
                    </div>

                    {{-- Metro Manila Corridor Benchmark Strip (Structured Telemetry, Zero Fluff) --}}
                    <div class="mt-10 border-t border-border-subtle pt-6">
                        <p class="font-numeric text-[11px] font-semibold uppercase tracking-[0.12em] text-text-secondary">
                            Typical Metro Manila Diesel Spread (EDSA · C5 · Commonwealth)
                        </p>
                        <dl class="mt-4 grid grid-cols-1 gap-px overflow-hidden rounded-md border border-border-subtle bg-border-subtle sm:grid-cols-3">
                            <div class="bg-bg-canvas p-4">
                                <dt class="text-xs font-medium text-text-secondary">Verified Lowest vs. City Avg</dt>
                                <dd class="mt-1 font-numeric text-xl font-bold text-status-savings">₱2.50–₱6.00 / L</dd>
                            </div>
                            <div class="bg-bg-canvas p-4">
                                <dt class="text-xs font-medium text-text-secondary">Price Source Precedence</dt>
                                <dd class="mt-1 font-kpi text-xl font-bold text-text-primary">4-Tier Audited</dd>
                            </div>
                            <div class="bg-bg-canvas p-4">
                                <dt class="text-xs font-medium text-text-secondary">Weekly DOE Auto-Adjust</dt>
                                <dd class="mt-1 font-numeric text-xl font-bold text-brand-primary">Tue 06:00 PHT</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                {{-- Precision Live Net Savings Estimator Instrument --}}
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
                    class="overflow-hidden rounded-lg border border-border-subtle bg-bg-canvas lg:col-span-5"
                >
                    <div class="flex items-center justify-between border-b border-white/10 bg-brand-navy px-5 py-3.5 text-white">
                        <div>
                            <h2 class="font-display text-sm font-bold tracking-tight">Live Net Savings Estimator</h2>
                            <p class="mt-0.5 text-[11px] text-slate-300">Gross pump spread minus round-trip detour burn</p>
                        </div>
                        <span class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-brand-accent">PHP / L</span>
                    </div>

                    <div class="space-y-4 p-5">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="est-liters" class="block text-xs font-medium text-text-secondary">Refill Volume (L)</label>
                                <input
                                    id="est-liters"
                                    type="number"
                                    min="5"
                                    max="300"
                                    step="1"
                                    x-model.number="litersPerRefill"
                                    class="mt-1.5 min-h-11 w-full rounded-md border border-border-subtle bg-bg-surface px-3 py-2 font-numeric text-sm font-semibold text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>
                            <div>
                                <label for="est-refills" class="block text-xs font-medium text-text-secondary">Refills / Week</label>
                                <input
                                    id="est-refills"
                                    type="number"
                                    min="1"
                                    max="14"
                                    step="1"
                                    x-model.number="refillsPerWeek"
                                    class="mt-1.5 min-h-11 w-full rounded-md border border-border-subtle bg-bg-surface px-3 py-2 font-numeric text-sm font-semibold text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="est-spread" class="block text-xs font-medium text-text-secondary">Price Spread (₱/L)</label>
                                <input
                                    id="est-spread"
                                    type="number"
                                    min="0.5"
                                    max="12"
                                    step="0.25"
                                    x-model.number="savingsPerLiter"
                                    class="mt-1.5 min-h-11 w-full rounded-md border border-border-subtle bg-bg-surface px-3 py-2 font-numeric text-sm font-semibold text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>
                            <div>
                                <label for="est-detour" class="block text-xs font-medium text-text-secondary">One-Way Detour (km)</label>
                                <input
                                    id="est-detour"
                                    type="number"
                                    min="0"
                                    max="20"
                                    step="0.5"
                                    x-model.number="detourKm"
                                    class="mt-1.5 min-h-11 w-full rounded-md border border-border-subtle bg-bg-surface px-3 py-2 font-numeric text-sm font-semibold text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>
                        </div>

                        <dl class="divide-y divide-border-subtle rounded-md border border-border-subtle bg-bg-surface">
                            <div class="flex items-center justify-between px-4 py-2.5 text-xs">
                                <dt class="text-text-secondary">Gross Pump Savings / Refill</dt>
                                <dd class="font-numeric font-semibold text-text-primary" x-text="formatPhp(grossPerRefill)"></dd>
                            </div>
                            <div class="flex items-center justify-between px-4 py-2.5 text-xs">
                                <dt class="text-text-secondary">Round-Trip Detour Fuel Burn</dt>
                                <dd class="font-numeric font-semibold text-status-alert" x-text="'-' + formatPhp(detourCost)"></dd>
                            </div>
                            <div class="flex items-center justify-between bg-brand-tint/60 px-4 py-3 text-sm">
                                <dt class="font-semibold text-text-primary">Net Savings / Refill</dt>
                                <dd class="font-numeric text-base font-bold text-status-savings" x-text="formatPhp(netPerRefill)"></dd>
                            </div>
                        </dl>

                        <div class="grid grid-cols-2 gap-3 pt-1">
                            <div class="rounded-md border border-border-subtle bg-bg-surface p-3">
                                <p class="text-[11px] font-medium text-text-secondary">Estimated Monthly Net</p>
                                <p class="mt-1 font-numeric text-lg font-bold text-brand-primary" x-text="formatPhp(monthlyNet)"></p>
                            </div>
                            <div class="rounded-md border border-border-subtle bg-bg-surface p-3">
                                <p class="text-[11px] font-medium text-text-secondary">Estimated Annual Net</p>
                                <p class="mt-1 font-numeric text-lg font-bold text-status-savings" x-text="formatPhp(annualNet)"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Section 01 — 4-Tier Price Engine & Driver Operations (Hairline Editorial Grid, Zero Slop Cards) --}}
        <section id="drivers" aria-labelledby="drivers-heading" class="border-b border-border-subtle py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <p class="font-numeric text-xs font-semibold uppercase tracking-[0.14em] text-brand-primary">01 / Price Resolution Engine</p>
                        <h2 id="drivers-heading" class="mt-3 font-display text-2xl font-extrabold tracking-tight text-text-primary sm:text-3xl">
                            Every pump price carries a verifiable source and freshness timestamp.
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-text-secondary">
                            No unverified crowdsourced noise. iKarga resolves station prices through a strict 4-tier hierarchy and automatically quarantines outlier reports deviating beyond DOE city baselines.
                        </p>

                        <ol class="mt-8 divide-y divide-border-subtle border-y border-border-subtle">
                            <li class="flex items-start justify-between gap-4 py-3.5">
                                <div>
                                    <p class="font-display text-sm font-bold text-text-primary">Tier 1 — Partner Verified</p>
                                    <p class="mt-0.5 text-xs text-text-secondary">Published directly by station staff with audit trail</p>
                                </div>
                                <span class="shrink-0 font-numeric text-xs font-semibold text-status-savings">LIVE</span>
                            </li>
                            <li class="flex items-start justify-between gap-4 py-3.5">
                                <div>
                                    <p class="font-display text-sm font-bold text-text-primary">Tier 2 — OCR &amp; Driver Verified</p>
                                    <p class="mt-0.5 text-xs text-text-secondary">Gemini vision price-board extraction with sanity guardrails</p>
                                </div>
                                <span class="shrink-0 font-numeric text-xs font-semibold text-brand-primary">EXIF-STRIPPED</span>
                            </li>
                            <li class="flex items-start justify-between gap-4 py-3.5">
                                <div>
                                    <p class="font-display text-sm font-bold text-text-primary">Tier 3 — Google Places Cache</p>
                                    <p class="mt-0.5 text-xs text-text-secondary">Opportunistic station pricing served from local PostGIS</p>
                                </div>
                                <span class="shrink-0 font-numeric text-xs font-semibold text-text-secondary">CACHED</span>
                            </li>
                            <li class="flex items-start justify-between gap-4 py-3.5">
                                <div>
                                    <p class="font-display text-sm font-bold text-text-primary">Tier 4 — DOE Tuesday Delta</p>
                                    <p class="mt-0.5 text-xs text-text-secondary">Automated 6:00 AM PHT weekly oil adjustment fallback</p>
                                </div>
                                <span class="shrink-0 font-numeric text-xs font-semibold text-status-alert">ESTIMATED</span>
                            </li>
                        </ol>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="divide-y divide-border-subtle rounded-lg border border-border-subtle bg-bg-surface">
                            <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-12">
                                <div class="sm:col-span-4">
                                    <p class="font-numeric text-xs font-semibold text-brand-accent">DETOUR MATH</p>
                                    <h3 class="mt-1 font-display text-base font-bold text-text-primary">Net Savings Ranking</h3>
                                </div>
                                <p class="text-sm leading-relaxed text-text-secondary sm:col-span-8">
                                    Ranks nearby stations by actual peso savings after deducting round-trip fuel burn based on your tank refill volume and vehicle efficiency—preventing costly detours for marginal pump discounts.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-12">
                                <div class="sm:col-span-4">
                                    <p class="font-numeric text-xs font-semibold text-brand-accent">OFFLINE RESILIENCE</p>
                                    <h3 class="mt-1 font-display text-base font-bold text-text-primary">Corridor Cache &amp; Sync</h3>
                                </div>
                                <p class="text-sm leading-relaxed text-text-secondary sm:col-span-8">
                                    Caches regular jeepney, TNVS, and delivery routes on-device so drivers can read station prices in dead zones. Offline refuel logs and price-board photos queue locally and sync automatically with idempotency keys.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-12">
                                <div class="sm:col-span-4">
                                    <p class="font-numeric text-xs font-semibold text-brand-accent">PRICE ADVISORIES</p>
                                    <h3 class="mt-1 font-display text-base font-bold text-text-primary">Tuesday 6:00 AM Alerts</h3>
                                </div>
                                <p class="text-sm leading-relaxed text-text-secondary sm:col-span-8">
                                    Push notifications warn drivers ahead of weekly Philippine oil price hikes or rollbacks so full-tank refills are timed before Tuesday morning adjustments take effect.
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-4 bg-bg-canvas px-6 py-4">
                                <p class="text-xs font-medium text-text-secondary">Free for PUV drivers, TNVS, and delivery riders · Android `arm64-v8a` optimized</p>
                                <a href="{{ $apkDownloadUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-primary underline-offset-4 hover:underline">
                                    <x-lucide-download class="h-3.5 w-3.5" aria-hidden="true" />
                                    <span>Get Android APK v1.0.0</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Section 02 — B2B Fleet Operator ROI Calculator (USIntellix Navy Enterprise Band) --}}
        <section id="fleet-roi" aria-labelledby="fleet-roi-heading" class="border-b border-white/10 bg-brand-navy py-16 text-white lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <p class="font-numeric text-xs font-semibold uppercase tracking-[0.14em] text-brand-accent">02 / B2B Fleet Operations</p>
                        <h2 id="fleet-roi-heading" class="mt-3 font-display text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                            Fleet Operator ROI Calculator (1 to 500+ Vehicles)
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-slate-300">
                            Control fuel leakage across logistics vans, trucks, and PUV cooperatives. Pin whitelisted corridor stations, enforce MFA + tenant isolation, disburse idempotent fuel allowances, and export weekly CSV/PDF audit trails.
                        </p>

                        <ul class="mt-8 space-y-3 border-t border-white/10 pt-6 text-sm text-slate-200">
                            <li class="flex items-start gap-3">
                                <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
                                <span>Route corridor station whitelisting pushed directly to driver apps</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
                                <span>Automated anomaly flags for off-route stops, rapid refuels, and km/L drops</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
                                <span>Idempotent allowance disbursement &amp; receipt liquidation ledgers</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
                                <span>Constant-query multi-vehicle dashboard built for 10 to 500+ units</span>
                            </li>
                        </ul>
                    </div>

                    <div
                        x-data="{
                            vehicles: 35,
                            litersPerVehicleMonth: 420,
                            savingsPerLiter: 3.00,
                            get monthlyLiters() {
                                return this.vehicles * this.litersPerVehicleMonth;
                            },
                            get monthlySavings() {
                                return this.monthlyLiters * this.savingsPerLiter;
                            },
                            get annualSavings() {
                                return this.monthlySavings * 12;
                            },
                            formatPhp(val) {
                                return '₱' + Number(val).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                            },
                            formatNum(val) {
                                return Number(val).toLocaleString('en-PH');
                            }
                        }"
                        class="rounded-lg border border-white/15 bg-white/5 p-6 sm:p-8 lg:col-span-7"
                    >
                        <div class="space-y-6">
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <label for="roi-vehicles" class="font-medium text-slate-200">Active Fleet Vehicles</label>
                                    <span class="font-numeric text-base font-bold text-white" x-text="vehicles + ' units'"></span>
                                </div>
                                <input
                                    id="roi-vehicles"
                                    type="range"
                                    min="1"
                                    max="500"
                                    step="1"
                                    x-model.number="vehicles"
                                    class="mt-2.5 h-2 w-full cursor-pointer accent-brand-accent"
                                >
                                <div class="mt-1 flex justify-between font-numeric text-[11px] text-slate-400">
                                    <span>1 unit</span>
                                    <span>250 units</span>
                                    <span>500+ units</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="roi-liters" class="block text-xs font-medium text-slate-300">Avg. Liters / Vehicle / Month</label>
                                    <input
                                        id="roi-liters"
                                        type="number"
                                        min="50"
                                        max="5000"
                                        step="10"
                                        x-model.number="litersPerVehicleMonth"
                                        class="mt-1.5 min-h-11 w-full rounded-md border border-white/20 bg-brand-navy px-3 py-2 font-numeric text-sm font-semibold text-white focus:border-brand-accent focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label for="roi-spread" class="block text-xs font-medium text-slate-300">Target Savings (₱ / Liter)</label>
                                    <input
                                        id="roi-spread"
                                        type="number"
                                        min="0.5"
                                        max="10"
                                        step="0.25"
                                        x-model.number="savingsPerLiter"
                                        class="mt-1.5 min-h-11 w-full rounded-md border border-white/20 bg-brand-navy px-3 py-2 font-numeric text-sm font-semibold text-white focus:border-brand-accent focus:outline-none"
                                    >
                                </div>
                            </div>

                            <dl class="grid grid-cols-1 gap-px overflow-hidden rounded-md border border-white/15 bg-white/15 sm:grid-cols-3">
                                <div class="bg-brand-navy p-4">
                                    <dt class="text-xs text-slate-300">Monthly Volume</dt>
                                    <dd class="mt-1 font-numeric text-lg font-bold text-white" x-text="formatNum(monthlyLiters) + ' L'"></dd>
                                </div>
                                <div class="bg-brand-navy p-4">
                                    <dt class="text-xs text-slate-300">Monthly Fleet Savings</dt>
                                    <dd class="mt-1 font-numeric text-lg font-bold text-brand-accent" x-text="formatPhp(monthlySavings)"></dd>
                                </div>
                                <div class="bg-brand-navy p-4">
                                    <dt class="text-xs text-slate-300">Annual Fleet Savings</dt>
                                    <dd class="mt-1 font-numeric text-lg font-bold text-status-savings" x-text="formatPhp(annualSavings)"></dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. Section 03 — Station Partners & DOTr / LGU Institutional Pilot (Architectural Split) --}}
        <section id="partners" aria-label="Station Partners and Institutional Pilots" class="border-b border-border-subtle bg-bg-surface">
            <div class="mx-auto grid max-w-7xl grid-cols-1 divide-y divide-border-subtle lg:grid-cols-2 lg:divide-x lg:divide-y-0">
                <article class="px-4 py-14 sm:px-6 lg:px-10 lg:py-20">
                    <p class="font-numeric text-xs font-semibold uppercase tracking-[0.14em] text-brand-primary">03A / Station Partner Program</p>
                    <h2 class="mt-3 font-display text-2xl font-extrabold tracking-tight text-text-primary">
                        Publish verified Tier 1 pump prices and attract high-volume fleets.
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-text-secondary">
                        Fuel station operators update all five grades in real time from the Partner Console, launch targeted PUV cooperative rebates, and benchmark against anonymized min/avg/max neighbor prices within 3–5 km.
                    </p>
                    <div class="mt-7">
                        <a
                            href="/partner"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                        >
                            <span>Open Station Partner Console</span>
                            <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                        </a>
                    </div>
                </article>

                <article id="pilot" class="px-4 py-14 sm:px-6 lg:px-10 lg:py-20">
                    <p class="font-numeric text-xs font-semibold uppercase tracking-[0.14em] text-brand-accent">03B / DOTr &amp; LGU Institutional Pilot</p>
                    <h2 class="mt-3 font-display text-2xl font-extrabold tracking-tight text-text-primary">
                        Structured 30-, 60-, and 90-day transport cooperative &amp; regional pilots.
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-text-secondary">
                        Built for DOTr, LGUs, and transport cooperatives requiring verifiable fuel cost relief. Includes anonymized regional price transparency heatmaps, corridor spread analytics, and full RA 10173 compliance with zero driver PII exposed.
                    </p>
                    <div class="mt-7">
                        <a
                            href="#request-demo"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md border border-border-subtle bg-bg-canvas px-4 py-2.5 text-sm font-semibold text-text-primary transition-colors hover:border-brand-primary hover:text-brand-primary"
                        >
                            <span>Request Pilot Brief</span>
                            <x-lucide-file-text class="h-4 w-4" aria-hidden="true" />
                        </a>
                    </div>
                </article>
            </div>
        </section>

        {{-- 5. Section 04 — Partner / Demo Request Form + USIntellix Direct Contact --}}
        <section id="request-demo" aria-labelledby="demo-heading" class="py-16 lg:py-20">
            <div class="mx-auto grid max-w-7xl grid-cols-1 gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                <div class="lg:col-span-5">
                    <p class="font-numeric text-xs font-semibold uppercase tracking-[0.14em] text-brand-primary">04 / Enterprise Onboarding</p>
                    <h2 id="demo-heading" class="mt-3 font-display text-2xl font-extrabold tracking-tight text-text-primary sm:text-3xl">
                        Request a Fleet, Station Partner, or Institutional Pilot Demo
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-text-secondary">
                        Work directly with the USIntellix engineering and onboarding team to configure your fleet corridors, partner stations, or 30/60/90-day institutional pilot.
                    </p>

                    <dl class="mt-8 divide-y divide-border-subtle border-y border-border-subtle text-sm">
                        <div class="py-4">
                            <dt class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-text-secondary">Philippine Operations</dt>
                            <dd class="mt-1 font-medium text-text-primary">Las Piñas City, Metro Manila, Philippines</dd>
                        </div>
                        <div class="py-4">
                            <dt class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-text-secondary">United States Office</dt>
                            <dd class="mt-1 font-medium text-text-primary">Chicago, Illinois, USA</dd>
                        </div>
                        <div class="py-4">
                            <dt class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-text-secondary">Direct Inquiries &amp; DPO</dt>
                            <dd class="mt-1 space-y-1 text-text-secondary">
                                <p>General: <a href="mailto:iask@usintellix.com" class="font-semibold text-brand-primary hover:underline">iask@usintellix.com</a></p>
                                <p>RA 10173 DPO: <a href="mailto:dpo@ikarga.ph" class="font-semibold text-brand-primary hover:underline">dpo@ikarga.ph</a></p>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-lg border border-border-subtle bg-bg-surface p-6 sm:p-8 lg:col-span-7">
                    @if (session('demo_submitted'))
                        <div role="status" class="mb-6 flex items-start gap-3 rounded-md border border-status-savings/40 bg-status-savings/10 p-4 text-sm text-text-primary">
                            <x-lucide-check-circle-2 class="mt-0.5 h-5 w-5 shrink-0 text-status-savings" aria-hidden="true" />
                            <span>{{ session('demo_submitted') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="mb-6 rounded-md border border-status-danger/40 bg-status-danger/10 p-4 text-sm text-text-primary">
                            <p class="font-semibold text-status-danger">Please review the highlighted fields:</p>
                            <ul class="mt-1 list-disc pl-5 text-xs text-text-secondary">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('landing.demo-requests.store') }}" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="full_name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">Full Name</label>
                                <input
                                    id="full_name"
                                    name="full_name"
                                    type="text"
                                    required
                                    value="{{ old('full_name') }}"
                                    placeholder="Juan Dela Cruz"
                                    class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">Work Email</label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    required
                                    value="{{ old('email') }}"
                                    placeholder="juan@company.ph"
                                    class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="organization" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">Organization / Cooperative / Station</label>
                                <input
                                    id="organization"
                                    name="organization"
                                    type="text"
                                    required
                                    value="{{ old('organization') }}"
                                    placeholder="Metro Express Transport Coop"
                                    class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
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
                                <label for="fleet_size" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">Fleet Size or Station Count (Optional)</label>
                                <input
                                    id="fleet_size"
                                    name="fleet_size"
                                    type="number"
                                    min="1"
                                    max="50000"
                                    value="{{ old('fleet_size') }}"
                                    placeholder="e.g. 45"
                                    class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 font-numeric text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="message" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">Project Notes (Optional)</label>
                            <textarea
                                id="message"
                                name="message"
                                rows="3"
                                placeholder="Routes, station count, or pilot timeline..."
                                class="w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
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
                            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-md bg-brand-primary px-5 py-3 text-sm font-semibold text-white transition-opacity hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
                        >
                            <span>Submit Demo Request</span>
                            <x-lucide-send class="h-4 w-4" aria-hidden="true" />
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    {{-- Enterprise USIntellix Footer --}}
    <footer class="border-t border-white/10 bg-brand-navy text-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 border-b border-white/10 pb-10 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="font-display text-base font-extrabold tracking-tight">iKarga</p>
                    <p class="mt-1 text-xs font-medium text-slate-300">Powered by USIntellix</p>
                    <p class="mt-3 text-xs leading-relaxed text-slate-300">
                        Real-Time Fuel Price Intelligence, Detour Savings &amp; Fleet Management Platform for the Philippines.
                    </p>
                </div>

                <div>
                    <p class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-slate-400">Platform Portals</p>
                    <ul class="mt-3 space-y-2 text-xs text-slate-200">
                        <li><a href="{{ $apkDownloadUrl }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-white hover:underline">Download Android APK (v1.0.0)</a></li>
                        <li><a href="/partner" class="hover:text-white hover:underline">Station Partner Console</a></li>
                        <li><a href="/fleet" class="hover:text-white hover:underline">B2B Fleet Operator Portal</a></li>
                        <li><a href="/pilot" class="hover:text-white hover:underline">Institutional Pilot Workspace</a></li>
                    </ul>
                </div>

                <div>
                    <p class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-slate-400">RA 10173 Legal &amp; Privacy</p>
                    <nav aria-label="Footer legal links" class="mt-3 flex flex-col space-y-2 text-xs text-slate-200">
                        <a href="{{ route('legal.privacy') }}" class="hover:text-white hover:underline">Privacy Policy</a>
                        <a href="{{ route('legal.terms') }}" class="hover:text-white hover:underline">Terms of Service</a>
                        <a href="{{ route('legal.refund') }}" class="hover:text-white hover:underline">Refund Policy</a>
                        <a href="{{ route('legal.cookies') }}" class="hover:text-white hover:underline">Cookie Policy</a>
                    </nav>
                </div>

                <div>
                    <p class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-slate-400">USIntellix Offices</p>
                    <ul class="mt-3 space-y-2 text-xs text-slate-300">
                        <li>Las Piñas City, Philippines</li>
                        <li>Chicago, Illinois, USA</li>
                        <li><a href="mailto:iask@usintellix.com" class="text-slate-200 hover:text-white hover:underline">iask@usintellix.com</a></li>
                        <li>DPO: <a href="mailto:dpo@ikarga.ph" class="text-slate-200 hover:text-white hover:underline">dpo@ikarga.ph</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-6 flex flex-col items-start justify-between gap-2 text-xs text-slate-400 sm:flex-row sm:items-center">
                <p>&copy; {{ date('Y') }} USIntellix. All rights reserved.</p>
                <p>Built on the USIntellix Enterprise Cloud &amp; Security Architecture.</p>
            </div>
        </div>
    </footer>
</x-layouts.app>
