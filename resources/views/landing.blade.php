<x-layouts.app title="iKarga — Powered by USIntellix | Smarter Fuel Intelligence">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-[#0044E9] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white"
    >
        Skip to main content
    </a>

    {{-- USIntellix Signature Sticky Navbar (Centered Nav + Pill CTA + Theme Toggle) --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 text-[#040A47] backdrop-blur dark:border-white/10 dark:bg-[#040A47]/95 dark:text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-2 px-3 py-2.5 sm:gap-4 sm:px-6 sm:py-3 lg:px-8">
            <a href="/" class="flex min-w-0 items-center gap-2.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0044E9] sm:gap-3">
                <img
                    src="{{ asset('images/ikarga-mark.png') }}"
                    alt="iKarga — Powered by USIntellix logo"
                    width="40"
                    height="40"
                    class="h-9 w-9 shrink-0 object-contain sm:h-10 sm:w-10"
                >
                <span class="flex min-w-0 flex-col leading-none">
                    <span class="font-display text-base font-extrabold tracking-tight text-[#040A47] dark:text-white sm:text-lg">iKarga</span>
                    <span class="mt-0.5 truncate text-[9px] font-semibold uppercase tracking-[0.11em] text-[#0044E9] dark:text-sky-400 sm:text-[10px] sm:tracking-[0.14em]">Powered by USIntellix</span>
                </span>
            </a>

            <nav aria-label="Primary navigation" class="hidden items-center gap-2 md:flex lg:gap-4">
                <a href="/" class="rounded-full border border-[#0044E9]/20 bg-[#EEF5FF] px-4 py-1.5 text-sm font-semibold text-[#0044E9] dark:border-white/20 dark:bg-white/10 dark:text-white">Home</a>
                <a href="#services" class="rounded-full px-3.5 py-1.5 text-sm font-medium text-slate-700 transition-colors hover:text-[#0044E9] dark:text-slate-200 dark:hover:text-white">Platform</a>
                <a href="#fleet-roi" class="rounded-full px-3.5 py-1.5 text-sm font-medium text-slate-700 transition-colors hover:text-[#0044E9] dark:text-slate-200 dark:hover:text-white">Fleet</a>
                <a href="#approach" class="rounded-full px-3.5 py-1.5 text-sm font-medium text-slate-700 transition-colors hover:text-[#0044E9] dark:text-slate-200 dark:hover:text-white">Pricing</a>
                <a href="#request-demo" class="rounded-full px-3.5 py-1.5 text-sm font-medium text-slate-700 transition-colors hover:text-[#0044E9] dark:text-slate-200 dark:hover:text-white">Contact</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">
                <x-ui.theme-toggle />

                <a
                    href="{{ route('login') }}"
                    class="hidden min-h-11 items-center justify-center rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-[#040A47] transition-colors hover:border-[#0044E9] hover:text-[#0044E9] dark:border-white/25 dark:text-white dark:hover:border-sky-400 sm:inline-flex"
                >
                    Sign In
                </a>

                <a
                    href="#request-demo"
                    class="hidden min-h-11 items-center justify-center gap-1.5 rounded-full bg-[#0044E9] px-5 py-2 text-xs font-bold uppercase tracking-wider text-white transition-colors hover:bg-blue-700 sm:inline-flex"
                >
                    <span>Get Started</span>
                    <x-lucide-arrow-up-right class="h-4 w-4" aria-hidden="true" />
                </a>

                <button
                    type="button"
                    data-mobile-menu-toggle
                    aria-expanded="false"
                    aria-label="Toggle navigation menu"
                    class="inline-flex h-11 w-11 cursor-pointer items-center justify-center rounded-md border border-slate-300 bg-white text-[#040A47] dark:border-white/20 dark:bg-white/10 dark:text-white md:hidden"
                >
                    <x-lucide-menu class="h-5 w-5" aria-hidden="true" />
                </button>
            </div>
        </div>

        <nav
            data-mobile-menu-panel
            aria-label="Mobile navigation"
            class="hidden max-h-[calc(100dvh-4.25rem)] overflow-y-auto border-t border-slate-200 bg-white px-4 py-3 dark:border-white/10 dark:bg-[#040A47] md:hidden"
        >
            <div class="flex flex-col gap-1.5">
                <a href="#services" class="flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-[#040A47] hover:bg-[#EEF5FF] dark:text-white dark:hover:bg-white/10">Platform</a>
                <a href="#fleet-roi" class="flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-[#040A47] hover:bg-[#EEF5FF] dark:text-white dark:hover:bg-white/10">Fleet ROI</a>
                <a href="#approach" class="flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-[#040A47] hover:bg-[#EEF5FF] dark:text-white dark:hover:bg-white/10">4-Tier Pricing</a>
                <a href="#faq" class="flex min-h-11 items-center rounded-md px-3 text-sm font-medium text-[#040A47] hover:bg-[#EEF5FF] dark:text-white dark:hover:bg-white/10">FAQ</a>
                <a href="{{ route('login') }}" class="flex min-h-11 items-center rounded-md px-3 text-sm font-semibold text-[#0044E9] hover:bg-[#EEF5FF] dark:text-sky-400 dark:hover:bg-white/10">Sign In</a>
                <a href="{{ $apkDownloadUrl }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-emerald-500 px-5 py-2.5 text-sm font-bold text-slate-950">
                    <x-lucide-download class="h-4 w-4" aria-hidden="true" />
                    <span>Download Android App (APK)</span>
                </a>
                <a href="#request-demo" class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-full bg-[#0044E9] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white">
                    <span>Get Started</span>
                    <x-lucide-arrow-up-right class="h-4 w-4" aria-hidden="true" />
                </a>
            </div>
        </nav>
    </header>

    <main id="main-content">
        {{-- 1. USIntellix Signature Deep Cosmic Royal Navy Hero (#040A47) --}}
        <section aria-labelledby="hero-heading" class="usx-navy-grid relative overflow-hidden text-white">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-20">
                <div class="grid grid-cols-1 items-center gap-8 sm:gap-12 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        {{-- USIntellix Circuit-Line Eyebrow --}}
                        <div class="inline-flex items-center gap-2">
                            <span class="font-numeric text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-200 sm:text-xs sm:tracking-[0.16em]">
                                FUEL PRICE INTELLIGENCE SOLUTION
                            </span>
                            <span class="hidden h-px w-10 bg-[#0052FF] sm:inline-block" aria-hidden="true"></span>
                            <span class="hidden h-2 w-2 rounded-full bg-[#0052FF] sm:inline-block" aria-hidden="true"></span>
                        </div>

                        <h1 id="hero-heading" class="mt-4 font-display text-[30px] font-extrabold leading-[1.12] tracking-[-0.02em] text-white sm:mt-5 sm:text-5xl lg:text-[54px] lg:leading-[1.08]">
                            Smarter <span class="text-[#1E6BFF]">FUEL INTELLIGENCE</span><br class="hidden sm:inline">
                            for Philippine Routes.
                        </h1>

                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-300 sm:mt-5 sm:text-base">
                            We deliver verified station pricing, round-trip detour savings math, and B2B fleet fuel control that optimize day-to-day Philippine transport operations.
                        </p>

                        {{-- USIntellix Connected Circuit Bullets --}}
                        <ul class="mt-5 space-y-2.5 text-sm font-medium text-white sm:mt-6">
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-[#1E6BFF] text-[#1E6BFF]" aria-hidden="true">
                                    <span class="h-2 w-2 rounded-full bg-[#1E6BFF]"></span>
                                </span>
                                <span>Verified 4-Tier Pump Pricing &amp; Tuesday 6:00 AM DOE Sync</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-[#1E6BFF] text-[#1E6BFF]" aria-hidden="true">
                                    <span class="h-2 w-2 rounded-full bg-[#1E6BFF]"></span>
                                </span>
                                <span>Net Detour Savings &amp; Audit-Grade Fleet Governance</span>
                            </li>
                        </ul>

                        {{-- USIntellix Dual Action Row: Pill CTA + Circular Green Phone Callout --}}
                        <div class="mt-7 flex flex-col items-stretch gap-4 sm:mt-8 sm:flex-row sm:flex-wrap sm:items-center sm:gap-5">
                            <a
                                href="{{ $apkDownloadUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-[#0044E9] px-6 py-3 text-xs font-bold uppercase tracking-wider text-white transition-colors hover:bg-blue-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 sm:w-auto sm:px-7"
                            >
                                <x-lucide-download class="h-4 w-4 shrink-0" aria-hidden="true" />
                                <span>Download Android App (APK)</span>
                            </a>

                            <a href="tel:+639471980694" class="group inline-flex items-center gap-3 self-start focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 sm:self-auto">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#3DD56D] text-[#040A47] transition-transform group-hover:scale-105 sm:h-12 sm:w-12">
                                    <x-lucide-phone class="h-5 w-5" aria-hidden="true" />
                                </span>
                                <span class="flex flex-col leading-tight">
                                    <span class="font-numeric text-[10px] font-semibold uppercase tracking-wider text-slate-300">Contact Us Now</span>
                                    <span class="mt-0.5 font-numeric text-sm font-bold text-white">+63 (947) 198-0694</span>
                                </span>
                            </a>
                        </div>

                        {{-- Scannable QR Code for Direct Android APK Download --}}
                        <div class="mt-6 flex w-full items-center gap-3.5 rounded-lg border border-white/15 bg-white/5 p-3 sm:mt-7 sm:inline-flex sm:w-auto sm:gap-4">
                            <a
                                href="{{ $apkDownloadUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="Scan or click QR code to download iKarga Android APK v1.0.0"
                                class="shrink-0 rounded-md bg-white p-1.5 transition-transform hover:scale-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400"
                            >
                                <img
                                    src="{{ asset('images/ikarga-apk-qr.png') }}"
                                    alt="QR code to download iKarga Android App v1.0.0 APK"
                                    width="80"
                                    height="80"
                                    class="block h-16 w-16 sm:h-20 sm:w-20"
                                >
                            </a>
                            <div class="min-w-0">
                                <p class="flex items-center gap-1.5 font-display text-xs font-bold text-white">
                                    <x-lucide-qr-code class="h-3.5 w-3.5 shrink-0 text-sky-400" aria-hidden="true" />
                                    <span>Scan to Download on Android</span>
                                </p>
                                <p class="mt-1 text-xs leading-snug text-slate-300">
                                    Point your phone camera here for <strong class="font-numeric font-semibold text-white">iKarga v1.0.0 APK</strong> (<span class="font-numeric">arm64-v8a</span>).
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Right Column: Live Database-Backed NCR Corridor Telemetry Console --}}
                    <div class="lg:col-span-5">
                        <div
                            id="corridor-feed-card"
                            data-corridor-feeds='@json($corridorFeeds ?? [])'
                            class="usx-chamfer overflow-hidden border border-[#1E6BFF]/40 bg-[#08135E]/95 shadow-2xl"
                        >
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 bg-[#050C42] px-3.5 py-3 pr-7 sm:px-5 sm:py-3.5 sm:pr-10">
                                <div class="flex min-w-0 items-center gap-2">
                                    <span class="h-2 w-2 shrink-0 rounded-full bg-emerald-400" aria-hidden="true"></span>
                                    <span id="corridor-feed-title" class="truncate font-numeric text-[11px] font-semibold uppercase tracking-wider text-white sm:text-xs">NCR Diesel Monitor</span>
                                </div>
                                <div role="group" aria-label="Fuel grade selector" class="flex flex-wrap items-center gap-1.5">
                                    <button type="button" data-corridor-grade="diesel" aria-pressed="true" class="min-h-11 min-w-11 cursor-pointer rounded-full bg-[#0044E9] px-3 py-1.5 font-numeric text-xs font-semibold text-white transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 md:min-h-8">Diesel</button>
                                    <button type="button" data-corridor-grade="unleaded_91" aria-pressed="false" class="min-h-11 min-w-11 cursor-pointer rounded-full bg-white/10 px-3 py-1.5 font-numeric text-xs font-semibold text-slate-200 transition-colors hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 md:min-h-8">91</button>
                                    <button type="button" data-corridor-grade="premium_95" aria-pressed="false" class="min-h-11 min-w-11 cursor-pointer rounded-full bg-white/10 px-3 py-1.5 font-numeric text-xs font-semibold text-slate-200 transition-colors hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 md:min-h-8">95</button>
                                </div>
                            </div>

                            <div id="corridor-feed-rows" class="divide-y divide-white/10 text-xs">
                                {{-- Populated live from DB via landing.js --}}
                            </div>

                            <div class="flex flex-col items-start justify-between gap-1.5 border-t border-white/10 bg-[#050C42] px-3.5 py-3 font-numeric text-[11px] text-slate-300 sm:flex-row sm:items-center sm:px-5">
                                <a href="https://www.doe.gov.ph/retail-pump-prices-metro-manila" target="_blank" rel="noopener noreferrer" class="underline-offset-4 hover:text-white hover:underline">Source: DOE NCR Monitor &amp; Verified Stations</a>
                                <span id="corridor-feed-status" class="shrink-0 font-semibold text-emerald-400">Live DB Synced</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. USIntellix Signature Royal Blue Featured Networks Strip (#0038C7 with Chamfered White Tiles) --}}
        <section aria-label="Tracked Philippine fuel networks" class="bg-[#0038C7] py-5 text-white sm:py-6">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-4 px-4 sm:gap-5 sm:px-6 lg:flex-row lg:items-center lg:px-8">
                <div class="shrink-0">
                    <p class="font-display text-sm font-bold leading-tight text-white">Tracked Philippine <br class="hidden lg:inline">Fuel Networks</p>
                </div>
                <div class="grid w-full grid-cols-2 gap-2.5 sm:grid-cols-3 sm:gap-3 lg:grid-cols-6">
                    @foreach (['Cleanfuel', 'Unioil', 'Petro Gazz', 'Seaoil', 'Petron', 'DOE Monitor'] as $brand)
                        <div class="usx-chamfer-sm flex min-h-11 items-center justify-center bg-white px-3 py-2 text-center font-display text-xs font-extrabold tracking-tight text-[#040A47] sm:min-h-12 sm:px-4 sm:py-2.5 sm:text-sm">
                            {{ $brand }}
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 3. USIntellix Signature Ice-Blue "How We Can Help You" Section (#EEF5FF + 45° Chamfered White Cards) --}}
        <section id="services" aria-labelledby="services-heading" class="bg-[#EEF5FF] py-12 text-[#040A47] dark:bg-[#0B1220] dark:text-white sm:py-16 lg:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <div class="inline-flex flex-col items-center">
                        <span class="font-numeric text-xs font-semibold uppercase tracking-[0.16em] text-[#040A47] dark:text-sky-400">OUR PLATFORM</span>
                        <span class="mt-1.5 flex items-center gap-1" aria-hidden="true">
                            <span class="h-px w-16 bg-[#0044E9]"></span>
                            <span class="h-1.5 w-1.5 rounded-full bg-[#0044E9]"></span>
                        </span>
                    </div>
                    <h2 id="services-heading" class="mt-3 font-display text-2xl font-extrabold tracking-tight text-[#040A47] dark:text-white sm:text-4xl">
                        How iKarga <span class="text-[#0044E9] dark:text-sky-400">Helps</span> You
                    </h2>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-5 sm:mt-12 sm:gap-7 md:grid-cols-2 lg:grid-cols-3">
                    {{-- Card 1: Drivers & PUV Operators --}}
                    <article class="usx-chamfer flex h-full flex-col bg-white p-5 shadow-sm dark:bg-[#111C30] sm:p-7">
                        <div class="text-[#0044E9] dark:text-sky-400">
                            <x-lucide-map-pin class="h-9 w-9" aria-hidden="true" />
                        </div>
                        <h3 class="mt-5 font-display text-xl font-extrabold text-[#040A47] dark:text-white">
                            Driver &amp; PUV Savings App
                        </h3>
                        <ul class="mt-5 space-y-2.5 text-sm text-slate-700 dark:text-slate-200">
                            <li class="flex items-center gap-2.5 rounded-md bg-[#EEF5FF] px-3.5 py-2.5 dark:bg-white/5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0044E9]" aria-hidden="true"></span>
                                <span>Net Detour Savings Ranking</span>
                            </li>
                            <li class="flex items-center gap-2.5 rounded-md bg-[#EEF5FF] px-3.5 py-2.5 dark:bg-white/5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0044E9]" aria-hidden="true"></span>
                                <span>Offline Route Price Cache</span>
                            </li>
                            <li class="flex items-center gap-2.5 rounded-md bg-[#EEF5FF] px-3.5 py-2.5 dark:bg-white/5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0044E9]" aria-hidden="true"></span>
                                <span>Gemini OCR Price Board Snap</span>
                            </li>
                            <li class="flex items-center gap-2.5 rounded-md bg-[#EEF5FF] px-3.5 py-2.5 dark:bg-white/5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0044E9]" aria-hidden="true"></span>
                                <span>Tuesday 6:00 AM Hike Alerts</span>
                            </li>
                        </ul>
                        <div class="mt-auto pt-6">
                            <a href="{{ $apkDownloadUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center gap-1.5 text-sm font-bold text-[#0044E9] hover:underline dark:text-sky-400">
                                <span>Download Android APK</span>
                                <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                            </a>
                        </div>
                    </article>

                    {{-- Card 2: Station Partner Program --}}
                    <article id="partners" class="usx-chamfer flex h-full flex-col bg-white p-5 shadow-sm dark:bg-[#111C30] sm:p-7">
                        <div class="text-[#0044E9] dark:text-sky-400">
                            <x-lucide-fuel class="h-9 w-9" aria-hidden="true" />
                        </div>
                        <h3 class="mt-5 font-display text-xl font-extrabold text-[#040A47] dark:text-white">
                            Station Partner Program
                        </h3>
                        <ul class="mt-5 space-y-2.5 text-sm text-slate-700 dark:text-slate-200">
                            <li class="flex items-center gap-2.5 rounded-md bg-[#EEF5FF] px-3.5 py-2.5 dark:bg-white/5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0044E9]" aria-hidden="true"></span>
                                <span>Instant Tier 1 Price Publishing</span>
                            </li>
                            <li class="flex items-center gap-2.5 rounded-md bg-[#EEF5FF] px-3.5 py-2.5 dark:bg-white/5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0044E9]" aria-hidden="true"></span>
                                <span>PUV &amp; Fleet Rebate Promos</span>
                            </li>
                            <li class="flex items-center gap-2.5 rounded-md bg-[#EEF5FF] px-3.5 py-2.5 dark:bg-white/5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0044E9]" aria-hidden="true"></span>
                                <span>3–5 km Anonymized Benchmarks</span>
                            </li>
                            <li class="flex items-center gap-2.5 rounded-md bg-[#EEF5FF] px-3.5 py-2.5 dark:bg-white/5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0044E9]" aria-hidden="true"></span>
                                <span>Tamper-Evident Audit Trail</span>
                            </li>
                        </ul>
                        <div class="mt-auto pt-6">
                            <a href="/partner" class="inline-flex min-h-11 items-center gap-1.5 text-sm font-bold text-[#0044E9] hover:underline dark:text-sky-400">
                                <span>Open Partner Console</span>
                                <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                            </a>
                        </div>
                    </article>

                    {{-- Card 3: DOTr & LGU Institutional Pilot + B2B Fleets --}}
                    <article id="pilot" class="usx-chamfer flex h-full flex-col bg-white p-5 shadow-sm dark:bg-[#111C30] sm:p-7">
                        <div class="text-[#0044E9] dark:text-sky-400">
                            <x-lucide-landmark class="h-9 w-9" aria-hidden="true" />
                        </div>
                        <h3 class="mt-5 font-display text-xl font-extrabold text-[#040A47] dark:text-white">
                            DOTr &amp; LGU Institutional Pilot
                        </h3>
                        <ul class="mt-5 space-y-2.5 text-sm text-slate-700 dark:text-slate-200">
                            <li class="flex items-center gap-2.5 rounded-md bg-[#EEF5FF] px-3.5 py-2.5 dark:bg-white/5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0044E9]" aria-hidden="true"></span>
                                <span>30-, 60- &amp; 90-Day Pilot Rollups</span>
                            </li>
                            <li class="flex items-center gap-2.5 rounded-md bg-[#EEF5FF] px-3.5 py-2.5 dark:bg-white/5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0044E9]" aria-hidden="true"></span>
                                <span>Regional Price Spread Heatmaps</span>
                            </li>
                            <li class="flex items-center gap-2.5 rounded-md bg-[#EEF5FF] px-3.5 py-2.5 dark:bg-white/5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0044E9]" aria-hidden="true"></span>
                                <span>Corridor Station Whitelisting</span>
                            </li>
                            <li class="flex items-center gap-2.5 rounded-md bg-[#EEF5FF] px-3.5 py-2.5 dark:bg-white/5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0044E9]" aria-hidden="true"></span>
                                <span>RA 10173 Zero-PII Analytics</span>
                            </li>
                        </ul>
                        <div class="mt-auto pt-6">
                            <a href="/pilot" class="inline-flex min-h-11 items-center gap-1.5 text-sm font-bold text-[#0044E9] hover:underline dark:text-sky-400">
                                <span>Open Pilot Workspace</span>
                                <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        {{-- 4. USIntellix Deep Navy Interactive Calculators Band (#040A47 + Chamfered White Instruments) --}}
        <section id="fleet-roi" aria-labelledby="calculators-heading" class="usx-navy-grid py-12 text-white sm:py-16 lg:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2">
                        <span class="font-numeric text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-300 sm:text-xs sm:tracking-[0.16em]">REAL-TIME TELEMETRY CALCULATORS</span>
                        <span class="hidden h-px w-10 bg-[#1E6BFF] sm:inline-block" aria-hidden="true"></span>
                        <span class="hidden h-1.5 w-1.5 rounded-full bg-[#1E6BFF] sm:inline-block" aria-hidden="true"></span>
                    </div>
                    <h2 id="calculators-heading" class="mt-3 font-display text-2xl font-extrabold tracking-tight text-white sm:text-4xl">
                        Calculate Your <span class="text-[#1E6BFF]">Fuel Savings</span>
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">
                        Estimate net driver savings after round-trip detour burn or project annual savings across 1 to 500+ commercial fleet vehicles.
                    </p>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-6 sm:mt-10 sm:gap-8 lg:grid-cols-12">
                    {{-- Live Net Savings Estimator --}}
                    <div id="estimator" class="usx-chamfer bg-white p-5 text-[#040A47] dark:bg-[#111C30] dark:text-white sm:p-6 lg:col-span-6">
                        <h3 class="pr-6 font-display text-lg font-extrabold text-[#040A47] dark:text-white">Live Net Savings Estimator</h3>
                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">Gross pump spread minus round-trip detour fuel cost</p>

                        <div class="mt-5 space-y-4">
                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 sm:gap-4">
                                <div>
                                    <label for="est-liters" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">Refill Volume (L)</label>
                                    <input id="est-liters" type="number" min="5" max="300" step="1" value="35" class="mt-1.5 min-h-11 w-full rounded-md border border-slate-300 bg-[#F8FAFC] px-3 py-2 font-numeric text-sm font-semibold text-[#040A47] focus:border-[#0044E9] focus:outline-none dark:border-white/15 dark:bg-[#0B1220] dark:text-white">
                                </div>
                                <div>
                                    <label for="est-refills" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">Refills / Week</label>
                                    <input id="est-refills" type="number" min="1" max="14" step="1" value="3" class="mt-1.5 min-h-11 w-full rounded-md border border-slate-300 bg-[#F8FAFC] px-3 py-2 font-numeric text-sm font-semibold text-[#040A47] focus:border-[#0044E9] focus:outline-none dark:border-white/15 dark:bg-[#0B1220] dark:text-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 sm:gap-4">
                                <div>
                                    <label for="est-spread" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">Price Spread (₱/L)</label>
                                    <input id="est-spread" type="number" min="0.5" max="12" step="0.25" value="3.50" class="mt-1.5 min-h-11 w-full rounded-md border border-slate-300 bg-[#F8FAFC] px-3 py-2 font-numeric text-sm font-semibold text-[#040A47] focus:border-[#0044E9] focus:outline-none dark:border-white/15 dark:bg-[#0B1220] dark:text-white">
                                </div>
                                <div>
                                    <label for="est-detour" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">One-Way Detour (km)</label>
                                    <input id="est-detour" type="number" min="0" max="20" step="0.5" value="1.5" class="mt-1.5 min-h-11 w-full rounded-md border border-slate-300 bg-[#F8FAFC] px-3 py-2 font-numeric text-sm font-semibold text-[#040A47] focus:border-[#0044E9] focus:outline-none dark:border-white/15 dark:bg-[#0B1220] dark:text-white">
                                </div>
                            </div>

                            <dl class="divide-y divide-slate-200 rounded-md border border-slate-200 bg-[#EEF5FF]/70 dark:divide-white/10 dark:border-white/10 dark:bg-[#0B1220]">
                                <div class="flex items-center justify-between gap-2 px-3.5 py-2.5 text-xs sm:px-4">
                                    <dt class="text-slate-600 dark:text-slate-300">Gross Pump Savings / Refill</dt>
                                    <dd id="out-est-gross" class="shrink-0 font-numeric font-semibold text-[#040A47] dark:text-white">₱122.50</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2 px-3.5 py-2.5 text-xs sm:px-4">
                                    <dt class="text-slate-600 dark:text-slate-300">Round-Trip Detour Fuel Burn</dt>
                                    <dd id="out-est-detour" class="shrink-0 font-numeric font-semibold text-amber-600 dark:text-amber-400">-₱16.95</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2 px-3.5 py-3 text-sm sm:px-4">
                                    <dt class="font-bold text-[#040A47] dark:text-white">Net Savings / Refill</dt>
                                    <dd id="out-est-net" class="shrink-0 font-numeric text-base font-extrabold text-emerald-600 dark:text-emerald-400">₱105.55</dd>
                                </div>
                            </dl>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="rounded-md bg-[#EEF5FF] p-3.5 dark:bg-[#0B1220]">
                                    <p class="text-[11px] font-medium text-slate-600 dark:text-slate-300">Estimated Monthly Net</p>
                                    <p id="out-est-monthly" class="mt-1 break-words font-numeric text-lg font-extrabold text-[#0044E9] dark:text-sky-400">₱1,371.09</p>
                                </div>
                                <div class="rounded-md bg-[#EEF5FF] p-3.5 dark:bg-[#0B1220]">
                                    <p class="text-[11px] font-medium text-slate-600 dark:text-slate-300">Estimated Annual Net</p>
                                    <p id="out-est-annual" class="mt-1 break-words font-numeric text-lg font-extrabold text-emerald-600 dark:text-emerald-400">₱16,453.13</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Fleet Operator ROI Calculator (1 to 500+ Vehicles) --}}
                    <div class="usx-chamfer bg-white p-5 text-[#040A47] dark:bg-[#111C30] dark:text-white sm:p-6 lg:col-span-6">
                        <h3 class="pr-6 font-display text-lg font-extrabold text-[#040A47] dark:text-white">Fleet Operator ROI Calculator (1 to 500+ Vehicles)</h3>
                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">Multi-vehicle spend control with corridor whitelisting &amp; anomaly alerts</p>

                        <div class="mt-5 space-y-5">
                            <div class="rounded-md bg-[#040A47] p-4 text-white">
                                <p class="font-numeric text-[11px] font-semibold uppercase tracking-wider text-slate-300">Projected Annual Fleet Savings</p>
                                <p id="out-roi-annual" class="mt-1 break-words font-numeric text-2xl font-extrabold text-[#3DD56D] sm:text-3xl">₱529,200.00</p>
                            </div>

                            <div>
                                <div class="flex items-center justify-between gap-2 text-sm">
                                    <label for="roi-vehicles" class="font-semibold text-[#040A47] dark:text-white">Active Fleet Vehicles</label>
                                    <span id="out-roi-vehicles" class="shrink-0 font-numeric text-base font-bold text-[#0044E9] dark:text-sky-400">35 units</span>
                                </div>
                                <input id="roi-vehicles" type="range" min="1" max="500" step="1" value="35" class="mt-2.5 h-2 w-full cursor-pointer accent-[#0044E9]">
                                <div class="mt-1 flex justify-between font-numeric text-[11px] text-slate-500 dark:text-slate-400">
                                    <span>1 unit</span>
                                    <span>250 units</span>
                                    <span>500+ units</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 sm:gap-4">
                                <div>
                                    <label for="roi-liters" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">Liters / Unit / Mo</label>
                                    <input id="roi-liters" type="number" min="50" max="5000" step="10" value="420" class="mt-1.5 min-h-11 w-full rounded-md border border-slate-300 bg-[#F8FAFC] px-3 py-2 font-numeric text-sm font-semibold text-[#040A47] focus:border-[#0044E9] focus:outline-none dark:border-white/15 dark:bg-[#0B1220] dark:text-white">
                                </div>
                                <div>
                                    <label for="roi-spread" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">Savings (₱ / L)</label>
                                    <input id="roi-spread" type="number" min="0.5" max="10" step="0.25" value="3.00" class="mt-1.5 min-h-11 w-full rounded-md border border-slate-300 bg-[#F8FAFC] px-3 py-2 font-numeric text-sm font-semibold text-[#040A47] focus:border-[#0044E9] focus:outline-none dark:border-white/15 dark:bg-[#0B1220] dark:text-white">
                                </div>
                            </div>

                            <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="rounded-md bg-[#EEF5FF] p-3.5 dark:bg-[#0B1220]">
                                    <dt class="text-[11px] font-medium text-slate-600 dark:text-slate-300">Monthly Volume</dt>
                                    <dd id="out-roi-volume" class="mt-1 break-words font-numeric text-lg font-extrabold text-[#040A47] dark:text-white">14,700 L</dd>
                                </div>
                                <div class="rounded-md bg-[#EEF5FF] p-3.5 dark:bg-[#0B1220]">
                                    <dt class="text-[11px] font-medium text-slate-600 dark:text-slate-300">Monthly Fleet Savings</dt>
                                    <dd id="out-roi-monthly" class="mt-1 break-words font-numeric text-lg font-extrabold text-[#0044E9] dark:text-sky-400">₱44,100.00</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 5. USIntellix Signature "Our Approach" Accordion + Stacked Oval Pills (#EEF5FF) --}}
        <section id="approach" aria-labelledby="approach-heading" class="bg-[#EEF5FF] py-12 text-[#040A47] dark:bg-[#0B1220] dark:text-white sm:py-16 lg:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" data-accordion-group>
                <div class="grid grid-cols-1 items-center gap-8 sm:gap-12 lg:grid-cols-12">
                    <div class="lg:col-span-6">
                        <p class="font-numeric text-xs font-semibold uppercase tracking-[0.16em] text-slate-600 dark:text-sky-400">WORKING PROCESS</p>
                        <h2 id="approach-heading" class="mt-2 font-display text-2xl font-extrabold tracking-tight text-[#040A47] dark:text-white sm:text-4xl">
                            Our <span class="text-[#0044E9] dark:text-sky-400">4-Tier Engine</span>
                        </h2>

                        <div class="mt-6 divide-y divide-slate-300/70 border-y border-slate-300/70 dark:divide-white/15 dark:border-white/15 sm:mt-8">
                            @php
                                $tiers = [
                                    ['01. Tier 1 — Partner Verified', 'Station staff publish real-time rates across all five grades directly from the Partner Console with instant audit-trail logging.'],
                                    ['02. Tier 2 — Gemini OCR & Driver Verified', 'Drivers snap roadside price pylons; EXIF metadata is stripped server-side and Gemini AI extracts structured JSON with automated DOE outlier quarantine.'],
                                    ['03. Tier 3 — Local PostGIS Cache', 'Station coordinates and opportunistic Google Places fuel options are cached locally in PostgreSQL + PostGIS (ST_DWithin) so mobile map pans never incur per-pan API billing.'],
                                    ['04. Tier 4 — Tuesday 6:00 AM DOE Auto-Sync', 'Every Tuesday at 06:00 Asia/Manila, queued Horizon workers apply announced DOE weekly oil rollbacks or hikes to stations awaiting fresher Tier 1–2 updates.'],
                                ];
                            @endphp

                            @foreach ($tiers as $index => [$title, $desc])
                                <div data-accordion-item class="py-3.5">
                                    <button
                                        type="button"
                                        data-accordion-trigger
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                        class="flex min-h-11 w-full cursor-pointer items-center justify-between gap-4 text-left font-display text-sm font-bold text-[#040A47] dark:text-white sm:text-base"
                                    >
                                        <span>{{ $title }}</span>
                                        <span data-accordion-icon class="shrink-0 font-numeric text-lg text-[#0044E9] dark:text-sky-400">{{ $index === 0 ? '−' : '+' }}</span>
                                    </button>
                                    <div data-accordion-body class="{{ $index === 0 ? '' : 'hidden ' }}mt-2.5 rounded-md bg-[#D6E6FF]/75 p-3.5 text-sm leading-relaxed text-slate-700 dark:bg-white/10 dark:text-slate-200 sm:p-4">
                                        {{ $desc }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- USIntellix Signature Stacked Interactive Oval Pills --}}
                    <div class="flex flex-col items-center justify-center lg:col-span-6">
                        @foreach (['Tier 1 — Partner Verified', 'Tier 2 — Gemini OCR Verified', 'Tier 3 — Local PostGIS Cache', 'Tier 4 — Tuesday DOE Auto-Sync'] as $idx => $pillLabel)
                            <button
                                type="button"
                                data-approach-pill
                                class="{{ $idx > 0 ? '-mt-2 sm:-mt-3 ' : '' }}flex min-h-14 w-full max-w-sm cursor-pointer items-center justify-center rounded-full border px-4 py-3 text-center font-display text-sm font-bold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0044E9] sm:min-h-16 sm:px-6 sm:py-4 sm:text-base {{ $idx === 0 ? 'bg-[#0044E9] text-white border-[#0044E9]' : 'bg-transparent text-[#040A47] border-[#040A47]/40 hover:border-[#0044E9] dark:text-slate-200 dark:border-white/25' }}"
                            >
                                {{ $pillLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- 6. USIntellix Signature FAQ Accordion Section ("Need Support?") --}}
        <section id="faq" aria-labelledby="faq-heading" class="border-t border-slate-200/80 bg-white py-12 text-[#040A47] dark:border-white/10 dark:bg-[#0D1629] dark:text-white sm:py-16 lg:py-20">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8" data-accordion-group>
                <div class="text-center">
                    <div class="inline-flex flex-col items-center">
                        <span class="font-numeric text-xs font-semibold uppercase tracking-[0.16em] text-slate-600 dark:text-sky-400">FREQUENTLY ASKED QUESTIONS</span>
                        <span class="mt-1.5 flex items-center gap-1" aria-hidden="true">
                            <span class="h-px w-16 bg-[#0044E9]"></span>
                            <span class="h-1.5 w-1.5 rounded-full bg-[#0044E9]"></span>
                        </span>
                    </div>
                    <h2 id="faq-heading" class="mt-3 font-display text-2xl font-extrabold tracking-tight text-[#040A47] dark:text-white sm:text-4xl">
                        Need <span class="text-[#0044E9] dark:text-sky-400">Support?</span>
                    </h2>
                </div>

                @php
                    $faqs = [
                        ['Q. How does iKarga verify gas station prices in the Philippines?', 'iKarga enforces a 4-tier hierarchy: Tier 1 direct station partner updates, Tier 2 Gemini Vision OCR & driver confirmations with automatic DOE outlier quarantine, Tier 3 local PostGIS cache, and Tier 4 Tuesday 6:00 AM DOE weekly baseline deltas.'],
                        ['Q. Is the iKarga Driver Mobile App free for PUV and delivery drivers?', 'Yes. The Android mobile app (arm64-v8a APK) is free for drivers, commuters, and transport cooperative members—including offline corridor caching, detour savings math, and refuel logging.'],
                        ['Q. How do B2B fleets prevent off-route refueling and receipt fraud?', 'Fleet managers pin approved corridor stations directly to driver apps, enforce idempotent digital fuel allowances, and receive automated anomaly alerts for off-route stops, rapid refuels, or sudden km/L drops.'],
                        ['Q. How does iKarga comply with the Philippine Data Privacy Act (RA 10173)?', 'iKarga enforces explicit opt-in consent, server-side EXIF/GPS stripping on uploaded photos, Argon2id hashing, mandatory MFA for privileged portals, hash-chained audit logs, and self-serve account erasure with PII anonymization.'],
                    ];
                @endphp

                <div class="mt-8 divide-y divide-slate-200 border-y border-slate-200 dark:divide-white/10 dark:border-white/10 sm:mt-10">
                    @foreach ($faqs as $idx => [$q, $a])
                        <div data-accordion-item class="py-3.5 sm:py-4">
                            <button
                                type="button"
                                data-accordion-trigger
                                aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                class="flex min-h-11 w-full cursor-pointer items-center justify-between gap-3 text-left font-display text-sm font-bold text-[#040A47] dark:text-white sm:gap-4 sm:text-lg"
                            >
                                <span>{{ $q }}</span>
                                <span data-accordion-icon class="flex h-8 w-8 shrink-0 items-center justify-center rounded bg-[#0044E9] font-numeric text-base font-bold text-white">{{ $idx === 0 ? '−' : '+' }}</span>
                            </button>
                            <div data-accordion-body class="{{ $idx === 0 ? '' : 'hidden ' }}mt-3 flex items-start gap-3 rounded-md bg-[#EEF5FF] p-4 text-sm leading-relaxed text-slate-700 dark:bg-white/5 dark:text-slate-200 sm:gap-4 sm:p-5">
                                <span class="shrink-0 font-display text-xl font-extrabold text-[#040A47] dark:text-sky-400 sm:text-2xl">A.</span>
                                <p>{{ $a }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 7. USIntellix Signature Split Contact & Demo Request ("YOU ARE HERE / Let's Start" + "LET'S CONNECT!") --}}
        <section id="request-demo" aria-labelledby="demo-heading" class="bg-[#EEF5FF] py-12 text-[#040A47] dark:bg-[#0B1220] dark:text-white sm:py-16 lg:py-24">
            <div class="mx-auto grid max-w-6xl grid-cols-1 gap-6 px-4 sm:gap-8 sm:px-6 lg:grid-cols-12 lg:px-8">
                {{-- Left White Card: "YOU ARE HERE — Let's Start" --}}
                <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-[#111C30] sm:p-7 lg:col-span-5">
                    <div class="inline-flex items-center gap-2">
                        <span class="font-numeric text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500 dark:text-sky-400">YOU ARE HERE</span>
                        <span class="h-px w-8 bg-[#0044E9]" aria-hidden="true"></span>
                        <span class="h-1.5 w-1.5 rounded-full bg-[#0044E9]" aria-hidden="true"></span>
                    </div>

                    <h2 class="mt-3 font-display text-2xl font-extrabold text-[#040A47] dark:text-white sm:text-3xl">Let&rsquo;s Start</h2>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                        Initiating Your Journey to Verified Fuel Savings and Fleet Control.
                    </p>

                    <ul class="mt-6 space-y-4 text-sm">
                        <li class="flex items-center gap-3.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#0044E9] text-white">
                                <x-lucide-phone class="h-4 w-4" aria-hidden="true" />
                            </span>
                            <div class="min-w-0">
                                <p class="font-numeric font-semibold text-[#040A47] dark:text-white"><a href="tel:+639471980694" class="hover:text-[#0044E9] hover:underline">+63-947-198-0694</a> (PH)</p>
                                <p class="font-numeric text-xs text-slate-500 dark:text-slate-400"><a href="tel:+13127575058" class="hover:text-[#0044E9] hover:underline">+1 (312) 757-5058</a> (US)</p>
                            </div>
                        </li>
                        <li class="flex items-center gap-3.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#0044E9] text-white">
                                <x-lucide-mail class="h-4 w-4" aria-hidden="true" />
                            </span>
                            <div class="min-w-0 break-words">
                                <p class="font-semibold text-[#040A47] dark:text-white"><a href="mailto:iask@usintellix.com" class="hover:text-[#0044E9] hover:underline">iask@usintellix.com</a></p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">DPO: <a href="mailto:dpo@ikarga.ph" class="hover:text-[#0044E9] hover:underline">dpo@ikarga.ph</a></p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#0044E9] text-white">
                                <x-lucide-map-pin class="h-4 w-4" aria-hidden="true" />
                            </span>
                            <div class="min-w-0 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                                <p class="font-semibold text-[#040A47] dark:text-white">Unit H, Solid Gold Bldg., Pulang Lupa Dos, Las Piñas City</p>
                                <p class="mt-0.5">5901 N Cicero Ave, Chicago, IL, USA</p>
                            </div>
                        </li>
                    </ul>

                    {{-- USIntellix 01-04 Numbered Onboarding Steps --}}
                    <ol class="mt-7 space-y-3 border-t border-slate-200 pt-6 text-sm dark:border-white/10">
                        @foreach (['Share your fleet or station requirements', 'Review corridors & DOE baseline fit', 'Configure 30/60/90-day pilot workspace', 'Launch drivers & live price monitoring'] as $stepIdx => $stepText)
                            <li class="flex items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-[#0044E9] font-numeric text-xs font-bold text-[#0044E9] dark:border-sky-400 dark:text-sky-400">
                                    0{{ $stepIdx + 1 }}
                                </span>
                                <span class="text-slate-700 dark:text-slate-200">{{ $stepText }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                {{-- Right White Card: "LET'S CONNECT!" Demo Request Form --}}
                <div class="rounded-2xl bg-white p-5 shadow-sm dark:bg-[#111C30] sm:p-7 lg:col-span-7">
                    <p class="font-numeric text-xs font-bold uppercase tracking-[0.14em] text-[#0044E9] dark:text-sky-400">LET&rsquo;S CONNECT!</p>
                    <h2 id="demo-heading" class="mt-2 font-display text-xl font-extrabold tracking-tight text-[#040A47] dark:text-white sm:text-2xl">
                        Request a Fleet, Station Partner, or Institutional Pilot Demo
                    </h2>

                    @if (session('demo_submitted'))
                        <div role="status" class="mt-5 flex items-start gap-3 rounded-md border border-emerald-500/40 bg-emerald-500/10 p-4 text-sm text-[#040A47] dark:text-white">
                            <x-lucide-check-circle-2 class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-400" aria-hidden="true" />
                            <span>{{ session('demo_submitted') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="mt-5 rounded-md border border-red-500/40 bg-red-500/10 p-4 text-sm text-[#040A47] dark:text-white">
                            <p class="font-semibold text-red-600 dark:text-red-400">Please review the highlighted fields:</p>
                            <ul class="mt-1 list-disc pl-5 text-xs text-slate-600 dark:text-slate-300">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('landing.demo-requests.store') }}" class="mt-6 space-y-5">
                        @csrf

                        <fieldset class="space-y-4">
                            <legend class="mb-1 w-full border-b border-slate-200 pb-1.5 font-numeric text-[11px] font-semibold uppercase tracking-wider text-[#0044E9] dark:border-white/10 dark:text-sky-400">
                                Step 1 of 2 — Contact Information
                            </legend>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="full_name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                                        Full Name <span class="text-red-600" aria-hidden="true">*</span>
                                    </label>
                                    <input id="full_name" name="full_name" type="text" required autocomplete="name" value="{{ old('full_name') }}" placeholder="Juan Dela Cruz" class="min-h-11 w-full rounded-md border border-slate-300 bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#040A47] focus:border-[#0044E9] focus:outline-none dark:border-white/15 dark:bg-[#0B1220] dark:text-white">
                                </div>

                                <div>
                                    <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                                        Work Email <span class="text-red-600" aria-hidden="true">*</span>
                                    </label>
                                    <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}" placeholder="juan@company.ph" class="min-h-11 w-full rounded-md border border-slate-300 bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#040A47] focus:border-[#0044E9] focus:outline-none dark:border-white/15 dark:bg-[#0B1220] dark:text-white">
                                </div>
                            </div>

                            <div>
                                <label for="organization" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">
                                    Organization / Cooperative / Station <span class="text-red-600" aria-hidden="true">*</span>
                                </label>
                                <input id="organization" name="organization" type="text" required autocomplete="organization" value="{{ old('organization') }}" placeholder="Metro Express Transport Coop" class="min-h-11 w-full rounded-md border border-slate-300 bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#040A47] focus:border-[#0044E9] focus:outline-none dark:border-white/15 dark:bg-[#0B1220] dark:text-white">
                            </div>
                        </fieldset>

                        <fieldset class="space-y-4">
                            <legend class="mb-1 w-full border-b border-slate-200 pb-1.5 font-numeric text-[11px] font-semibold uppercase tracking-wider text-[#0044E9] dark:border-white/10 dark:text-sky-400">
                                Step 2 of 2 — Program &amp; Fleet Scope
                            </legend>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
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

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="fleet_size" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">Fleet Size / Stations (Optional)</label>
                                    <input id="fleet_size" name="fleet_size" type="number" min="1" max="50000" value="{{ old('fleet_size') }}" placeholder="e.g. 45" class="min-h-11 w-full rounded-md border border-slate-300 bg-[#F8FAFC] px-3.5 py-2.5 font-numeric text-sm text-[#040A47] focus:border-[#0044E9] focus:outline-none dark:border-white/15 dark:bg-[#0B1220] dark:text-white">
                                </div>

                                <div>
                                    <label for="message" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-300">Project Notes (Optional)</label>
                                    <input id="message" name="message" type="text" value="{{ old('message') }}" placeholder="Routes, station count, or timeline..." class="min-h-11 w-full rounded-md border border-slate-300 bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#040A47] focus:border-[#0044E9] focus:outline-none dark:border-white/15 dark:bg-[#0B1220] dark:text-white">
                                </div>
                            </div>
                        </fieldset>

                        {{-- Explicit opt-in consent checkbox (never pre-checked, RA 10173 compliant) --}}
                        <div class="flex items-start gap-3">
                            <input id="consent_accepted" name="consent_accepted" type="checkbox" value="1" required class="mt-1 h-4 w-4 rounded border-slate-300 text-[#0044E9] focus:ring-[#0044E9]">
                            <label for="consent_accepted" class="text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                                I explicitly consent to USIntellix processing my contact information to respond to this inquiry in accordance with the Philippine Data Privacy Act (RA 10173).
                            </label>
                        </div>

                        @if ($turnstileSiteKey !== '' && $turnstileSiteKey !== 'your_cloudflare_turnstile_site_key_here')
                            <div class="overflow-x-auto">
                                <div class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}"></div>
                            </div>
                            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                        @endif

                        <button
                            type="submit"
                            class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-[#0044E9] px-7 py-3 text-xs font-bold uppercase tracking-wider text-white transition-colors hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0044E9] sm:w-auto"
                        >
                            <span>Send Request</span>
                            <x-lucide-arrow-up-right class="h-4 w-4" aria-hidden="true" />
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    {{-- USIntellix Signature Deep Cosmic Royal Navy Footer (#040A47) + Bottom Angled White Copyright Bar --}}
    <footer class="usx-navy-grid relative text-white">
        {{-- Capability Pill Strip (USIntellix Footer Motif) --}}
        <div class="border-b border-white/10 py-6 sm:py-8">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-2 px-4 sm:gap-3 sm:px-6 lg:px-8">
                @foreach (['Real-Time Fuel Prices', 'Net Detour Savings', 'Gemini Vision OCR', 'B2B Fleet Control', 'DOTr & LGU Pilots', 'RA 10173 Compliant'] as $cap)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-[11px] font-medium text-slate-200 sm:gap-2 sm:px-4 sm:py-2 sm:text-xs">
                        <x-lucide-check-circle-2 class="h-3.5 w-3.5 shrink-0 text-[#1E6BFF]" aria-hidden="true" />
                        <span>{{ $cap }}</span>
                    </span>
                @endforeach
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="font-numeric text-xs font-semibold uppercase tracking-wider text-slate-400">Company</p>
                    <ul class="mt-4 space-y-2.5 text-sm font-semibold text-white">
                        <li><a href="https://usintellix.com" target="_blank" rel="noopener noreferrer" class="hover:text-sky-400">About USIntellix</a></li>
                        <li><a href="{{ $apkDownloadUrl }}" target="_blank" rel="noopener noreferrer" class="text-emerald-400 hover:underline">Download Android APK (v1.0.0)</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-sky-400">Portal Sign In</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-sky-400">Create Driver Account</a></li>
                        <li><a href="#request-demo" class="hover:text-sky-400">Contact Us</a></li>
                    </ul>
                </div>

                <div>
                    <p class="font-numeric text-xs font-semibold uppercase tracking-wider text-slate-400">iKarga Systems</p>
                    <ul class="mt-4 space-y-2.5 text-sm font-semibold text-white">
                        <li><a href="/partner" class="hover:text-sky-400">Station Partner Console (SPC)</a></li>
                        <li><a href="/fleet" class="hover:text-sky-400">B2B Fleet Operator Portal (FOP)</a></li>
                        <li><a href="/pilot" class="hover:text-sky-400">Institutional Pilot Analytics (IPA)</a></li>
                        <li><a href="{{ route('legal.refund') }}" class="hover:text-sky-400">Refund Policy</a></li>
                        <li><a href="{{ route('legal.cookies') }}" class="hover:text-sky-400">Cookie Policy</a></li>
                    </ul>
                </div>

                <div>
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/ikarga-mark.png') }}" alt="iKarga logo" width="40" height="40" class="h-10 w-10 object-contain">
                        <div>
                            <p class="font-display text-base font-extrabold">iKarga</p>
                            <p class="text-xs text-slate-300">Powered by USIntellix</p>
                        </div>
                    </div>
                    <p class="mt-4 text-xs leading-relaxed text-slate-300">
                        Unit H, Solid Gold Bldg., Pulang Lupa Dos, Las Piñas City, Philippines · 5901 N Cicero Ave, Chicago, IL, USA.
                    </p>
                    <p class="mt-2 text-xs text-slate-300">
                        Email: <a href="mailto:iask@usintellix.com" class="font-semibold text-white hover:underline">iask@usintellix.com</a> · DPO: <a href="mailto:dpo@ikarga.ph" class="font-semibold text-white hover:underline">dpo@ikarga.ph</a>
                    </p>
                </div>
            </div>
        </div>

        {{-- USIntellix Bottom White Copyright Strip. Clearance for the fixed cookie banner is added by the banner itself, only while it is visible. --}}
        <div class="bg-white text-[#040A47] dark:bg-[#050C42] dark:text-slate-200">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-2 px-4 py-4 text-xs font-medium sm:flex-row sm:items-center sm:px-6 lg:px-8">
                <p>Copyright &copy; {{ date('Y') }} USIntellix &middot; iKarga Philippines. All Rights Reserved.</p>
                <nav aria-label="Footer legal links" class="flex flex-wrap items-center gap-4">
                    <a href="{{ route('legal.terms') }}" class="hover:text-[#0044E9] hover:underline">Terms of Service</a>
                    <span aria-hidden="true">&middot;</span>
                    <a href="{{ route('legal.privacy') }}" class="hover:text-[#0044E9] hover:underline">Privacy Policy</a>
                </nav>
            </div>
        </div>
    </footer>
</x-layouts.app>
