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
            <a href="/" class="flex items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary rounded-lg">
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
                <a href="#request-demo" x-on:click="mobileOpen = false" class="mt-1 inline-flex min-h-11 items-center justify-center rounded-lg bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white">Request Demo</a>
            </div>
        </nav>
    </header>

    <main id="main-content" class="bg-bg-canvas text-text-primary">
        <section class="relative overflow-hidden border-b border-border-subtle">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-brand-primary/20 bg-brand-tint px-3.5 py-1.5 text-xs font-semibold text-brand-primary">
                        <x-lucide-shield-check class="h-4 w-4" aria-hidden="true" />
                        <span>Philippines Real-Time Fuel Price Intelligence</span>
                    </div>
                    <h1 class="mt-5 font-display text-3xl font-extrabold tracking-tight text-text-primary sm:text-5xl">
                        Save on every liter with verified station prices and net detour savings.
                    </h1>
                    <p class="mt-5 text-base leading-relaxed text-text-secondary sm:text-lg">
                        iKarga combines partner-verified pump prices, AI-assisted crowdsourcing, and DOE weekly baselines so Filipino drivers, PUV cooperatives, and commercial fleets never overpay at the pump.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-border-subtle bg-brand-navy text-white">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 py-10 sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <div>
                <p class="font-display text-base font-bold">iKarga — Powered by USIntellix</p>
                <p class="mt-1 text-sm text-slate-300">Real-Time Fuel Price Intelligence, Detour Savings &amp; Fleet Management Platform (Philippines)</p>
            </div>
            <p class="text-xs text-slate-300">&copy; {{ date('Y') }} USIntellix. All rights reserved.</p>
        </div>
    </footer>
</x-layouts.app>
