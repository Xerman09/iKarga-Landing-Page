<x-layouts.app :title="$title . ' — iKarga'">
    <div class="min-h-screen bg-bg-canvas text-text-primary">
        <header class="border-b border-border-subtle bg-bg-surface">
            <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-primary hover:underline">
                    <x-lucide-arrow-left class="h-4 w-4" aria-hidden="true" />
                    <span>Back to iKarga</span>
                </a>
                <nav aria-label="Legal documents" class="flex flex-wrap items-center gap-3 text-xs font-semibold">
                    <a href="{{ route('legal.privacy') }}" class="{{ $slug === 'privacy' ? 'text-brand-primary underline' : 'text-text-secondary hover:text-text-primary' }}">Privacy Policy</a>
                    <a href="{{ route('legal.terms') }}" class="{{ $slug === 'terms' ? 'text-brand-primary underline' : 'text-text-secondary hover:text-text-primary' }}">Terms of Service</a>
                    <a href="{{ route('legal.refund') }}" class="{{ $slug === 'refund' ? 'text-brand-primary underline' : 'text-text-secondary hover:text-text-primary' }}">Refund Policy</a>
                    <a href="{{ route('legal.cookies') }}" class="{{ $slug === 'cookies' ? 'text-brand-primary underline' : 'text-text-secondary hover:text-text-primary' }}">Cookie Policy</a>
                    <x-ui.theme-toggle />
                </nav>
            </div>
        </header>

        <main id="main-content" class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
            <article class="rounded-2xl border border-border-subtle bg-bg-surface p-6 shadow-sm sm:p-8">
                <p class="text-xs font-semibold uppercase tracking-wide text-brand-primary">
                    iKarga — Powered by USIntellix · Effective {{ $effectiveDate }}
                </p>
                <h1 class="mt-2 font-display text-2xl font-extrabold text-text-primary sm:text-3xl">
                    {{ $title }}
                </h1>
                <p class="mt-3 text-sm leading-relaxed text-text-secondary">
                    {{ $summary }}
                </p>

                <div class="mt-8 space-y-6">
                    @foreach ($sections as $section)
                        <section class="border-t border-border-subtle pt-5">
                            <h2 class="font-display text-lg font-bold text-text-primary">
                                {{ $section['heading'] }}
                            </h2>
                            <p class="mt-2 text-sm leading-relaxed text-text-secondary">
                                {{ $section['body'] }}
                            </p>
                        </section>
                    @endforeach
                </div>

                <aside aria-label="NPC Data Protection Officer Notice" class="mt-8 rounded-xl border border-border-subtle bg-brand-tint p-4">
                    <div class="flex items-start gap-3">
                        <x-lucide-shield-check class="mt-0.5 h-5 w-5 shrink-0 text-brand-primary" aria-hidden="true" />
                        <div class="text-xs leading-relaxed text-text-secondary">
                            <p class="font-semibold text-text-primary">NPC Data Privacy Notice (Republic Act No. 10173)</p>
                            <p class="mt-1">
                                Data Protection Officer (DPO): <strong class="text-text-primary">USIntellix Compliance Office</strong> ·
                                Email: <a href="mailto:dpo@ikarga.ph" class="font-semibold text-brand-primary underline">dpo@ikarga.ph</a>.
                                You may exercise your rights to access, rectify, export, or erase your personal data at any time.
                            </p>
                        </div>
                    </div>
                </aside>
            </article>
        </main>
    </div>
</x-layouts.app>
