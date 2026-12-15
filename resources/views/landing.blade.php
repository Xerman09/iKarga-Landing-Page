<x-layouts.app title="iKarga — Powered by USIntellix | Fuel Price Intelligence &amp; Fleet Operations">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-brand-primary focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white"
    >
        Skip to main content
    </a>

    {{-- Top USIntellix Global Enterprise Bar --}}
    <div class="border-b border-white/10 bg-[#050F1F] text-xs text-slate-300">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-6 gap-y-1.5 px-4 py-2 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                <a href="https://usintellix.com" target="_blank" rel="noopener noreferrer" class="font-display font-bold tracking-tight text-white hover:text-brand-accent">USIntellix</a>
                <span class="text-slate-400" aria-hidden="true">/</span>
                <span class="text-slate-200">Chicago, IL &amp; Las Piñas City, Philippines</span>
                <span class="hidden text-slate-400 sm:inline" aria-hidden="true">/</span>
                <a href="mailto:iask@usintellix.com" class="hidden text-slate-200 underline-offset-4 hover:text-white hover:underline sm:inline">iask@usintellix.com</a>
            </div>
            <div class="flex items-center gap-4 font-numeric text-[11px] text-slate-200">
                <span class="inline-flex items-center gap-1.5 rounded border border-emerald-400/30 bg-emerald-400/10 px-2 py-0.5 text-emerald-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                    <span>DOE AUTO-SYNC · TUE 06:00 PHT</span>
                </span>
                <a href="/fleet" class="hidden underline-offset-4 hover:text-white hover:underline md:inline">Fleet Portal</a>
                <a href="/pilot" class="hidden underline-offset-4 hover:text-white hover:underline md:inline">Pilot</a>
            </div>
        </div>
    </div>

    {{-- Sticky Enterprise Header (Responds cleanly to Light & Dark Mode) --}}
    <header class="sticky top-0 z-40 border-b border-border-subtle bg-bg-surface/95 text-text-primary backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="/" class="flex items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">
                <img
                    src="{{ asset('images/ikarga-mark.png') }}"
                    alt="iKarga — Powered by USIntellix logo"
                    width="40"
                    height="40"
                    class="h-10 w-10 object-contain"
                >
                <span class="flex flex-col leading-none">
                    <span class="font-display text-lg font-extrabold tracking-tight text-text-primary">iKarga</span>
                    <span class="mt-0.5 text-[11px] font-medium tracking-wide text-text-secondary">Powered by USIntellix</span>
                </span>
            </a>

            <nav aria-label="Primary navigation" class="hidden items-center gap-5 md:flex lg:gap-7">
                <a href="#estimator" class="text-sm font-medium text-text-secondary transition-colors hover:text-brand-primary">Estimator</a>
                <a href="#drivers" class="text-sm font-medium text-text-secondary transition-colors hover:text-brand-primary">Pricing</a>
                <a href="#fleet-roi" class="text-sm font-medium text-text-secondary transition-colors hover:text-brand-primary">Fleet</a>
                <a href="#partners" class="text-sm font-medium text-text-secondary transition-colors hover:text-brand-primary">Partners</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <x-ui.theme-toggle />

                <a
                    href="{{ route('login') }}"
                    class="hidden min-h-11 items-center justify-center rounded-md border border-border-subtle bg-bg-canvas px-4 py-2 text-sm font-semibold text-text-primary transition-colors hover:border-brand-primary hover:text-brand-primary sm:inline-flex"
                >
                    Sign In
                </a>

                <a
                    href="#request-demo"
                    class="hidden min-h-11 items-center justify-center rounded-md bg-brand-primary px-4 py-2 text-sm font-semibold text-white transition-opacity hover:opacity-90 sm:inline-flex"
                >
                    Book Demo
                </a>

                <button
                    type="button"
                    data-mobile-menu-toggle
                    aria-expanded="false"
                    aria-label="Toggle navigation menu"
                    class="inline-flex h-11 w-11 cursor-pointer items-center justify-center rounded-md border border-border-subtle bg-bg-surface text-text-primary md:hidden"
                >
                    <x-lucide-menu class="h-5 w-5" aria-hidden="true" />
                </button>
            </div>
        </div>

        <nav
            data-mobile-menu-panel
            aria-label="Mobile navigation"
            class="hidden border-t border-border-subtle bg-bg-surface px-4 py-3 md:hidden"
        >
            <div class="flex flex-col gap-1.5">
                <a href="#estimator" x-on:click="mobileOpen = false" class="flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-text-primary hover:bg-brand-tint">Estimator</a>
                <a href="#drivers" x-on:click="mobileOpen = false" class="flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-text-primary hover:bg-brand-tint">Pricing</a>
                <a href="#fleet-roi" x-on:click="mobileOpen = false" class="flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-text-primary hover:bg-brand-tint">Fleet</a>
                <a href="#partners" x-on:click="mobileOpen = false" class="flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-text-primary hover:bg-brand-tint">Partners</a>
                <a href="/partner" class="flex min-h-11 items-center rounded-md px-3 text-sm font-semibold text-brand-primary hover:bg-brand-tint">Partner Console</a>
                <a href="{{ $apkDownloadUrl }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-status-savings px-4 py-2.5 text-sm font-semibold text-white">
                    <x-lucide-download class="h-4 w-4" aria-hidden="true" />
                    <span>Download Android App (APK)</span>
                </a>
                <a href="#request-demo" x-on:click="mobileOpen = false" class="inline-flex min-h-11 items-center justify-center rounded-md bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white">Book a Fleet or Pilot Demo</a>
            </div>
        </nav>
    </header>

    <main id="main-content" class="bg-bg-canvas text-text-primary">
        {{-- 1. Full-Bleed USIntellix Architectural Hero (Adaptive Light & Dark Mode) --}}
        <section aria-labelledby="hero-heading" class="bg-enterprise-grid relative overflow-hidden border-b border-border-subtle bg-bg-canvas text-text-primary dark:border-white/10 dark:bg-[#07172E] dark:text-white">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <p class="border-l-2 border-brand-primary pl-3 font-numeric text-xs font-semibold uppercase tracking-[0.16em] text-brand-primary dark:border-brand-accent dark:text-brand-accent">
                            Smarter Fuel Intelligence by USIntellix
                        </p>

                        <h1 id="hero-heading" class="mt-5 font-display text-4xl font-extrabold leading-[1.06] tracking-[-0.03em] text-text-primary dark:text-white sm:text-5xl lg:text-6xl">
                            Real pump prices.<br>
                            <span class="text-brand-primary dark:text-brand-accent">Zero wasted detours.</span>
                        </h1>

                        <p class="mt-6 max-w-xl text-base leading-relaxed text-text-secondary dark:text-slate-300 sm:text-lg">
                            iKarga gives Philippine drivers, PUV cooperatives, and commercial fleets verified station pricing, round-trip detour savings math, and audit-grade fuel governance—engineered by USIntellix.
                        </p>

                        <div class="mt-9 flex flex-wrap items-center gap-3.5">
                            <a
                                href="{{ $apkDownloadUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-12 items-center justify-center gap-2.5 rounded-md bg-brand-primary px-6 py-3 text-sm font-bold text-white transition-opacity hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary dark:bg-emerald-500 dark:text-slate-950 dark:hover:bg-emerald-400"
                            >
                                <x-lucide-download class="h-4 w-4" aria-hidden="true" />
                                <span>Download Android App (APK)</span>
                            </a>

                            <a
                                href="#request-demo"
                                class="inline-flex min-h-12 items-center justify-center gap-2 rounded-md border border-border-subtle bg-bg-surface px-6 py-3 text-sm font-semibold text-text-primary transition-colors hover:border-brand-primary hover:text-brand-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary dark:border-white/25 dark:bg-white/5 dark:text-white dark:hover:border-white dark:hover:bg-white/10"
                            >
                                <span>Book a Fleet or Pilot Demo</span>
                                <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                            </a>
                        </div>

                        {{-- Scannable QR Code for Direct Android APK Download --}}
                        <div class="mt-6 inline-flex items-center gap-4 rounded-lg border border-border-subtle bg-bg-surface p-3 shadow-xs dark:border-white/15 dark:bg-white/5">
                            <a
                                href="{{ $apkDownloadUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="Scan or click QR code to download iKarga Android APK v1.0.0"
                                class="shrink-0 rounded-md bg-white p-1.5 ring-1 ring-slate-200 transition-transform hover:scale-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
                            >
                                <img
                                    src="{{ asset('images/ikarga-apk-qr.png') }}"
                                    alt="QR code to download iKarga Android App v1.0.0 APK"
                                    width="84"
                                    height="84"
                                    class="h-21 w-21 block"
                                >
                            </a>
                            <div class="min-w-0">
                                <p class="flex items-center gap-1.5 font-display text-xs font-bold text-text-primary dark:text-white">
                                    <x-lucide-qr-code class="h-3.5 w-3.5 text-brand-primary dark:text-brand-accent" aria-hidden="true" />
                                    <span>Scan to Download on Android</span>
                                </p>
                                <p class="mt-1 text-xs leading-snug text-text-secondary dark:text-slate-300">
                                    Point your phone camera at the QR code to get <strong class="font-numeric font-semibold text-text-primary dark:text-white">iKarga v1.0.0 APK</strong> (<span class="font-numeric">arm64-v8a</span>).
                                </p>
                            </div>
                        </div>

                        <div class="mt-10 grid grid-cols-1 gap-4 border-t border-border-subtle pt-6 dark:border-white/10 sm:grid-cols-3 sm:gap-6">
                            <div>
                                <p class="whitespace-nowrap font-numeric text-xl font-bold text-text-primary dark:text-white sm:text-2xl">4-Tier</p>
                                <p class="mt-1 text-xs text-text-secondary dark:text-slate-400">Verified Price Resolution</p>
                            </div>
                            <div>
                                <p class="whitespace-nowrap font-numeric text-xl font-bold text-status-savings sm:text-2xl">₱2.50–6.00</p>
                                <p class="mt-1 text-xs text-text-secondary dark:text-slate-400">Metro Manila Spread / L</p>
                            </div>
                            <div>
                                <p class="whitespace-nowrap font-numeric text-xl font-bold text-brand-primary dark:text-brand-accent sm:text-2xl">RA 10173</p>
                                <p class="mt-1 text-xs text-text-secondary dark:text-slate-400">NPC &amp; Audit Compliant</p>
                            </div>
                        </div>
                    </div>

                    {{-- Live Database-Backed NCR Corridor Telemetry Table (Interactive Fuel-Grade Tabs) --}}
                    <div class="lg:col-span-5">
                        <div
                            id="corridor-feed-card"
                            data-corridor-feeds='@json($corridorFeeds ?? [])'
                            class="overflow-hidden rounded-lg border border-border-subtle bg-bg-surface shadow-lg dark:border-white/15 dark:bg-[#0B1E3B] dark:shadow-2xl"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 bg-brand-navy px-4 py-3 dark:bg-[#061224]">
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-brand-accent" aria-hidden="true"></span>
                                    <span id="corridor-feed-title" class="font-numeric text-xs font-semibold uppercase tracking-wider text-white">Illustrative NCR Diesel Preview</span>
                                </div>
                                <div role="group" aria-label="Fuel grade selector" class="flex items-center gap-1.5">
                                    <button type="button" data-corridor-grade="diesel" aria-pressed="true" class="min-h-11 min-w-11 cursor-pointer rounded bg-brand-primary px-3 py-2 font-numeric text-xs font-semibold text-white transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent md:min-h-9">Diesel</button>
                                    <button type="button" data-corridor-grade="unleaded_91" aria-pressed="false" class="min-h-11 min-w-11 cursor-pointer rounded bg-white/10 px-3 py-2 font-numeric text-xs font-semibold text-slate-200 transition-colors hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent md:min-h-9">91</button>
                                    <button type="button" data-corridor-grade="premium_95" aria-pressed="false" class="min-h-11 min-w-11 cursor-pointer rounded bg-white/10 px-3 py-2 font-numeric text-xs font-semibold text-slate-200 transition-colors hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent md:min-h-9">95</button>
                                </div>
                            </div>

                            <div id="corridor-feed-rows" class="divide-y divide-border-subtle text-xs dark:divide-white/10">
                                <div class="flex items-center justify-between bg-emerald-500/10 px-4 py-3.5">
                                    <div>
                                        <p class="font-display text-sm font-bold text-text-primary dark:text-white">Cleanfuel C5 Pasig</p>
                                        <p class="mt-0.5 font-numeric text-[11px] font-semibold text-status-savings">TIER 1 PARTNER · +0.6 km detour</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-numeric text-base font-bold text-text-primary dark:text-white">₱54.10<span class="text-xs font-normal text-text-secondary dark:text-slate-400">/L</span></p>
                                        <p class="font-numeric text-[11px] font-semibold text-status-savings">Net +₱119.50</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between px-4 py-3.5">
                                    <div>
                                        <p class="font-display text-sm font-semibold text-text-primary dark:text-slate-100">Unioil Commonwealth QC</p>
                                        <p class="mt-0.5 font-numeric text-[11px] text-brand-primary dark:text-brand-accent">TIER 2 OCR VERIFIED · +1.1 km</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-numeric text-base font-bold text-text-primary dark:text-slate-100">₱54.85<span class="text-xs font-normal text-text-secondary dark:text-slate-400">/L</span></p>
                                        <p class="font-numeric text-[11px] font-semibold text-status-savings">Net +₱86.20</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between px-4 py-3.5">
                                    <div>
                                        <p class="font-display text-sm font-semibold text-text-primary dark:text-slate-100">Seaoil Ortigas Ave</p>
                                        <p class="mt-0.5 font-numeric text-[11px] text-text-secondary dark:text-slate-400">TIER 1 PARTNER · +0.4 km</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-numeric text-base font-bold text-text-primary dark:text-slate-100">₱55.40<span class="text-xs font-normal text-text-secondary dark:text-slate-400">/L</span></p>
                                        <p class="font-numeric text-[11px] font-semibold text-status-savings">Net +₱75.80</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between px-4 py-3.5 opacity-85">
                                    <div>
                                        <p class="font-display text-sm font-semibold text-text-secondary dark:text-slate-200">City DOE Baseline Average</p>
                                        <p class="mt-0.5 font-numeric text-[11px] text-status-alert">TIER 4 DOE PREVAILING</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-numeric text-base font-bold text-text-secondary dark:text-slate-300">₱57.90<span class="text-xs font-normal text-text-secondary dark:text-slate-400">/L</span></p>
                                        <p class="font-numeric text-[11px] text-text-secondary dark:text-slate-400">Benchmark</p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between border-t border-border-subtle bg-bg-canvas px-4 py-2.5 font-numeric text-[11px] text-text-secondary dark:border-white/10 dark:bg-[#061224] dark:text-slate-400">
                                <a href="https://www.doe.gov.ph/retail-pump-prices-metro-manila" target="_blank" rel="noopener noreferrer" class="underline-offset-4 hover:text-brand-primary hover:underline">Source: DOE NCR Monitor &amp; Verified Stations</a>
                                <span id="corridor-feed-status" class="font-semibold text-status-savings">DB Synced</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Section 01 — Interactive Live Net Savings Estimator & 4-Tier Engine --}}
        <section id="estimator" aria-labelledby="estimator-heading" class="border-b border-border-subtle bg-bg-surface py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12">
                    <div id="drivers" class="lg:col-span-6">
                        <p class="font-numeric text-xs font-semibold uppercase tracking-[0.14em] text-brand-primary">01 / Transparent Price Resolution</p>
                        <h2 id="estimator-heading" class="mt-3 font-display text-2xl font-extrabold tracking-tight text-text-primary sm:text-3xl">
                            Never chase a cheap pump that costs more to reach.
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-text-secondary">
                            Every station listing displays its exact verification tier, freshness timestamp, and true peso savings after deducting round-trip detour fuel burn. Outlier reports deviating beyond DOE baselines are automatically quarantined.
                        </p>

                        <ol class="mt-8 divide-y divide-border-subtle border-y border-border-subtle">
                            <li class="flex items-center justify-between gap-4 py-3.5">
                                <div>
                                    <p class="font-display text-sm font-bold text-text-primary">Tier 1 — Partner Verified</p>
                                    <p class="text-xs text-text-secondary">Direct station staff updates with hash-chained audit logs</p>
                                </div>
                                <span class="font-numeric text-xs font-semibold text-status-savings">LIVE</span>
                            </li>
                            <li class="flex items-center justify-between gap-4 py-3.5">
                                <div>
                                    <p class="font-display text-sm font-bold text-text-primary">Tier 2 — Gemini OCR &amp; Driver Verified</p>
                                    <p class="text-xs text-text-secondary">EXIF-stripped price board capture with DOE sanity guardrails</p>
                                </div>
                                <span class="font-numeric text-xs font-semibold text-brand-primary">OCR</span>
                            </li>
                            <li class="flex items-center justify-between gap-4 py-3.5">
                                <div>
                                    <p class="font-display text-sm font-bold text-text-primary">Tier 3 — Local PostGIS Places Cache</p>
                                    <p class="text-xs text-text-secondary">Zero client-side Google Places billing on map pans</p>
                                </div>
                                <span class="font-numeric text-xs font-semibold text-text-secondary">CACHED</span>
                            </li>
                            <li class="flex items-center justify-between gap-4 py-3.5">
                                <div>
                                    <p class="font-display text-sm font-bold text-text-primary">Tier 4 — Tuesday 6:00 AM DOE Delta</p>
                                    <p class="text-xs text-text-secondary">Automated weekly oil hike/rollback adjustment in Asia/Manila</p>
                                </div>
                                <span class="font-numeric text-xs font-semibold text-status-alert">AUTO</span>
                            </li>
                        </ol>
                    </div>

                    {{-- Live Net Savings Estimator (Single-source reactive JS controller in landing.js) --}}
                    <div class="overflow-hidden rounded-lg border border-border-subtle bg-bg-canvas lg:col-span-6">
                        <div class="flex items-center justify-between border-b border-border-subtle bg-bg-surface px-5 py-4">
                            <div>
                                <h3 class="font-display text-base font-bold text-text-primary">Live Net Savings Estimator</h3>
                                <p class="text-xs text-text-secondary">Test real detour math for your daily route</p>
                            </div>
                            <span class="font-numeric text-xs font-semibold text-brand-primary">PHP / L</span>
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
                                        value="35"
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
                                        value="3"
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
                                        value="3.50"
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
                                        value="1.5"
                                        class="mt-1.5 min-h-11 w-full rounded-md border border-border-subtle bg-bg-surface px-3 py-2 font-numeric text-sm font-semibold text-text-primary focus:border-brand-primary focus:outline-none"
                                    >
                                </div>
                            </div>

                            <dl class="divide-y divide-border-subtle rounded-md border border-border-subtle bg-bg-surface">
                                <div class="flex items-center justify-between px-4 py-2.5 text-xs">
                                    <dt class="text-text-secondary">Gross Pump Savings / Refill</dt>
                                    <dd id="out-est-gross" class="font-numeric font-semibold text-text-primary">₱122.50</dd>
                                </div>
                                <div class="flex items-center justify-between px-4 py-2.5 text-xs">
                                    <dt class="text-text-secondary">Round-Trip Detour Fuel Burn</dt>
                                    <dd id="out-est-detour" class="font-numeric font-semibold text-status-alert">-₱16.95</dd>
                                </div>
                                <div class="flex items-center justify-between bg-brand-tint/60 px-4 py-3 text-sm">
                                    <dt class="font-semibold text-text-primary">Net Savings / Refill</dt>
                                    <dd id="out-est-net" class="font-numeric text-base font-bold text-status-savings">₱105.55</dd>
                                </div>
                            </dl>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-md border border-border-subtle bg-bg-surface p-3.5">
                                    <p class="text-[11px] font-medium text-text-secondary">Estimated Monthly Net</p>
                                    <p id="out-est-monthly" class="mt-1 font-numeric text-lg font-bold text-brand-primary">₱1,371.09</p>
                                </div>
                                <div class="rounded-md border border-border-subtle bg-bg-surface p-3.5">
                                    <p class="text-[11px] font-medium text-text-secondary">Estimated Annual Net</p>
                                    <p id="out-est-annual" class="mt-1 font-numeric text-lg font-bold text-status-savings">₱16,453.13</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Section 02 — B2B Fleet Operator ROI Calculator --}}
        <section id="fleet-roi" aria-labelledby="fleet-roi-heading" class="border-b border-border-subtle bg-bg-canvas py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <p class="font-numeric text-xs font-semibold uppercase tracking-[0.14em] text-brand-primary">02 / B2B Fleet Governance</p>
                        <h2 id="fleet-roi-heading" class="mt-3 font-display text-2xl font-extrabold tracking-tight text-text-primary sm:text-3xl">
                            Fleet Operator ROI Calculator (1 to 500+ Vehicles)
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-text-secondary">
                            Eliminate off-route fuel spend and unverified receipts across vans, trucks, and PUV franchises. Built with mandatory MFA, PostgreSQL Row-Level Security, and idempotent allowance ledgers.
                        </p>

                        <ul class="mt-7 space-y-3 border-t border-border-subtle pt-6 text-sm text-text-secondary">
                            <li class="flex items-start gap-2.5">
                                <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
                                <span>Pin approved corridor stations straight to driver mobile apps</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
                                <span>Automatic anomaly flags for off-route stops, rapid refuels, and km/L drops</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-status-savings" aria-hidden="true" />
                                <span>Exportable weekly &amp; monthly CSV and PDF financial audit reports</span>
                            </li>
                        </ul>
                    </div>

                    <div class="overflow-hidden rounded-lg border border-border-subtle bg-bg-surface lg:col-span-7">
                        <div class="bg-brand-navy px-6 py-5 text-white">
                            <p class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-slate-300">Projected Annual Fleet Fuel Savings</p>
                            <p id="out-roi-annual" class="mt-1 font-numeric text-3xl font-extrabold text-emerald-400 sm:text-4xl">₱529,200.00</p>
                        </div>

                        <div class="space-y-6 p-6">
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <label for="roi-vehicles" class="font-semibold text-text-primary">Active Fleet Vehicles</label>
                                    <span id="out-roi-vehicles" class="font-numeric text-base font-bold text-brand-primary">35 units</span>
                                </div>
                                <input
                                    id="roi-vehicles"
                                    type="range"
                                    min="1"
                                    max="500"
                                    step="1"
                                    value="35"
                                    class="mt-2.5 h-2 w-full cursor-pointer accent-brand-primary"
                                >
                                <div class="mt-1 flex justify-between font-numeric text-[11px] text-text-secondary">
                                    <span>1 unit</span>
                                    <span>250 units</span>
                                    <span>500+ units</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="roi-liters" class="block text-xs font-medium text-text-secondary">Avg. Liters / Vehicle / Month</label>
                                    <input
                                        id="roi-liters"
                                        type="number"
                                        min="50"
                                        max="5000"
                                        step="10"
                                        value="420"
                                        class="mt-1.5 min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3 py-2 font-numeric text-sm font-semibold text-text-primary focus:border-brand-primary focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label for="roi-spread" class="block text-xs font-medium text-text-secondary">Target Savings (₱ / Liter)</label>
                                    <input
                                        id="roi-spread"
                                        type="number"
                                        min="0.5"
                                        max="10"
                                        step="0.25"
                                        value="3.00"
                                        class="mt-1.5 min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3 py-2 font-numeric text-sm font-semibold text-text-primary focus:border-brand-primary focus:outline-none"
                                    >
                                </div>
                            </div>

                            <dl class="grid grid-cols-1 gap-4 border-t border-border-subtle pt-5 sm:grid-cols-2">
                                <div>
                                    <dt class="text-xs text-text-secondary">Monthly Fuel Volume</dt>
                                    <dd id="out-roi-volume" class="mt-1 font-numeric text-lg font-bold text-text-primary">14,700 L</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-text-secondary">Estimated Monthly Savings</dt>
                                    <dd id="out-roi-monthly" class="mt-1 font-numeric text-lg font-bold text-brand-primary">₱44,100.00</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. Section 03 — Station Partner Program & DOTr / LGU Institutional Pilot --}}
        <section id="partners" aria-label="Station Partners and Institutional Pilots" class="border-b border-border-subtle bg-bg-surface">
            <div class="mx-auto grid max-w-7xl grid-cols-1 divide-y divide-border-subtle lg:grid-cols-2 lg:divide-x lg:divide-y-0">
                <article class="flex h-full flex-col px-4 py-14 sm:px-6 lg:px-10 lg:py-20">
                    <p class="font-numeric text-xs font-semibold uppercase tracking-[0.14em] text-brand-primary">03A / Station Partner Program</p>
                    <h2 class="mt-3 font-display text-2xl font-extrabold tracking-tight text-text-primary">
                        Publish verified Tier 1 pump prices and win recurring fleet volume.
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-text-secondary">
                        Station staff publish real-time rates across all five fuel grades, launch targeted PUV cooperative rebates, and benchmark against anonymized min/avg/max neighbor prices within a 3–5 km radius.
                    </p>
                    <div class="mt-auto pt-7">
                        <a
                            href="/partner"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                        >
                            <span>Open Station Partner Console</span>
                            <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                        </a>
                    </div>
                </article>

                <article id="pilot" class="flex h-full flex-col px-4 py-14 sm:px-6 lg:px-10 lg:py-20">
                    <p class="font-numeric text-xs font-semibold uppercase tracking-[0.14em] text-brand-accent">03B / DOTr &amp; LGU Institutional Pilot</p>
                    <h2 class="mt-3 font-display text-2xl font-extrabold tracking-tight text-text-primary">
                        Structured 30-, 60-, and 90-day cooperative &amp; regional evaluations.
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-text-secondary">
                        Built for DOTr, LGUs, and transport cooperatives requiring auditable fuel cost relief. Includes anonymized regional price transparency heatmaps, corridor spread metrics, and full RA 10173 compliance.
                    </p>
                    <div class="mt-auto pt-7">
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

        {{-- 5. Section 04 — Enterprise Onboarding & Demo Request --}}
        <section id="request-demo" aria-labelledby="demo-heading" class="py-16 lg:py-20">
            <div class="mx-auto grid max-w-7xl grid-cols-1 gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
                <div class="lg:col-span-5">
                    <p class="font-numeric text-xs font-semibold uppercase tracking-[0.14em] text-brand-primary">04 / Enterprise Onboarding</p>
                    <h2 id="demo-heading" class="mt-3 font-display text-2xl font-extrabold tracking-tight text-text-primary sm:text-3xl">
                        Request a Fleet, Station Partner, or Institutional Pilot Demo
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-text-secondary">
                        Speak directly with the USIntellix engineering and onboarding team to configure your fleet corridors, partner stations, or institutional pilot workspace.
                    </p>

                    <dl class="mt-8 divide-y divide-border-subtle border-y border-border-subtle text-sm">
                        <div class="py-4">
                            <dt class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-text-secondary">Philippine Operations</dt>
                            <dd class="mt-1 font-medium text-text-primary">Unit H, Solid Gold Bldg., Pulang Lupa Dos, Las Piñas City, Philippines</dd>
                            <dd class="mt-0.5 font-numeric text-xs text-text-secondary"><a href="tel:+639471980694" class="hover:text-brand-primary hover:underline">+63-947-198-0694</a></dd>
                        </div>
                        <div class="py-4">
                            <dt class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-text-secondary">United States Office</dt>
                            <dd class="mt-1 font-medium text-text-primary">5901 N Cicero Ave, Chicago, IL, USA</dd>
                            <dd class="mt-0.5 font-numeric text-xs text-text-secondary"><a href="tel:+13127575058" class="hover:text-brand-primary hover:underline">+1-312-757-5058</a></dd>
                        </div>
                        <div class="py-4">
                            <dt class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-text-secondary">Direct Contact &amp; DPO</dt>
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

                    <form method="POST" action="{{ route('landing.demo-requests.store') }}" class="space-y-6">
                        @csrf

                        <fieldset class="space-y-4">
                            <legend class="mb-2 w-full border-b border-border-subtle pb-2 font-numeric text-[11px] font-semibold uppercase tracking-wider text-brand-primary">
                                Step 1 of 2 — Contact Information
                            </legend>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="full_name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">
                                        Full Name <span class="text-status-danger" aria-hidden="true">*</span>
                                    </label>
                                    <input
                                        id="full_name"
                                        name="full_name"
                                        type="text"
                                        required
                                        autocomplete="name"
                                        value="{{ old('full_name') }}"
                                        placeholder="Juan Dela Cruz"
                                        class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                    >
                                </div>

                                <div>
                                    <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">
                                        Work Email <span class="text-status-danger" aria-hidden="true">*</span>
                                    </label>
                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        required
                                        autocomplete="email"
                                        value="{{ old('email') }}"
                                        placeholder="juan@company.ph"
                                        class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                    >
                                </div>
                            </div>

                            <div>
                                <label for="organization" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">
                                    Organization / Cooperative / Station <span class="text-status-danger" aria-hidden="true">*</span>
                                </label>
                                <input
                                    id="organization"
                                    name="organization"
                                    type="text"
                                    required
                                    autocomplete="organization"
                                    value="{{ old('organization') }}"
                                    placeholder="Metro Express Transport Coop"
                                    class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                >
                            </div>
                        </fieldset>

                        <fieldset class="space-y-4">
                            <legend class="mb-2 w-full border-b border-border-subtle pb-2 font-numeric text-[11px] font-semibold uppercase tracking-wider text-brand-primary">
                                Step 2 of 2 — Program &amp; Fleet Scope
                            </legend>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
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
                            </div>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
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

                                <div>
                                    <label for="message" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">Project Notes (Optional)</label>
                                    <input
                                        id="message"
                                        name="message"
                                        type="text"
                                        value="{{ old('message') }}"
                                        placeholder="Routes, station count, or pilot timeline..."
                                        class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                                    >
                                </div>
                            </div>
                        </fieldset>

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

    {{-- Enterprise USIntellix Footer (with clearance for fixed cookie consent banner) --}}
    <footer class="border-t border-white/10 bg-[#050F1F] pb-28 text-white sm:pb-20">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 border-b border-white/10 pb-10 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <div class="flex items-center gap-3">
                        <img
                            src="{{ asset('images/ikarga-mark.png') }}"
                            alt="iKarga logo"
                            width="44"
                            height="44"
                            class="h-11 w-11 object-contain"
                        >
                        <div>
                            <p class="font-display text-base font-extrabold tracking-tight">iKarga</p>
                            <p class="text-xs font-medium text-slate-300">Powered by USIntellix</p>
                        </div>
                    </div>
                    <p class="mt-3 text-xs leading-relaxed text-slate-400">
                        Real-Time Fuel Price Intelligence, Detour Savings &amp; Fleet Management Platform for the Philippines.
                    </p>
                </div>

                <div>
                    <p class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-slate-400">Platform Portals</p>
                    <ul class="mt-3 space-y-2 text-xs text-slate-200">
                        <li><a href="{{ $apkDownloadUrl }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-emerald-400 hover:underline">Download Android APK (v1.0.0)</a></li>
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
                        <li>Unit H, Solid Gold Bldg., Pulang Lupa Dos, Las Piñas City · <a href="tel:+639471980694" class="text-slate-200 hover:text-white hover:underline">+63-947-198-0694</a></li>
                        <li>5901 N Cicero Ave, Chicago, IL · <a href="tel:+13127575058" class="text-slate-200 hover:text-white hover:underline">+1-312-757-5058</a></li>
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
