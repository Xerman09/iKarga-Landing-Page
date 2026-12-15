<x-layouts.app title="Unsubscribed — iKarga">
    <main id="main-content" class="mx-auto flex min-h-screen max-w-xl items-center px-4 py-12">
        <section class="w-full rounded-2xl border border-border-subtle bg-bg-surface p-8 text-center shadow-sm">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-brand-tint text-status-savings">
                <x-lucide-check-circle-2 class="h-6 w-6" aria-hidden="true" />
            </div>
            <h1 class="mt-4 font-display text-2xl font-bold text-text-primary">
                You Are Unsubscribed
            </h1>
            <p class="mt-2 text-sm text-text-secondary">
                We have immediately opted <strong class="text-text-primary">{{ $email }}</strong> out of optional marketing and promotional emails in accordance with RA 10173.
            </p>
            <p class="mt-2 text-xs text-text-secondary">
                Essential security and MFA notifications will still be delivered when required. Questions? Contact <a href="mailto:dpo@ikarga.ph" class="font-semibold text-brand-primary underline">dpo@ikarga.ph</a>.
            </p>
            <a
                href="{{ route('landing') }}"
                class="mt-6 inline-flex min-h-11 items-center justify-center rounded-lg bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white hover:opacity-90"
            >
                Return to iKarga
            </a>
        </section>
    </main>
</x-layouts.app>
