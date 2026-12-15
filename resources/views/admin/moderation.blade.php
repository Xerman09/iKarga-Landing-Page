<x-layouts.app title="Admin Moderation Queue | iKarga — Powered by USIntellix">
    <div class="min-h-screen bg-bg-canvas">
        <header class="border-b border-border-subtle bg-brand-navy text-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-primary text-white">
                        <x-lucide-shield-alert class="h-5 w-5" aria-hidden="true" />
                    </span>
                    <div>
                        <h1 class="font-display text-lg font-bold">iKarga Moderation Queue</h1>
                        <p class="text-xs text-slate-300">Review quarantined OCR photos, outlier prices, and abusive accounts</p>
                    </div>
                </div>
                <x-ui.theme-toggle class="border-white/15 bg-white/10 text-white hover:bg-white/20" />
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <livewire:admin.moderation-queue />
        </main>
    </div>
</x-layouts.app>
