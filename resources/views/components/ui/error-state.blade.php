@props([
    'title' => 'Unable to load data',
    'message' => 'Something went wrong while fetching this information. Please try again.',
    'retryLabel' => 'Try Again',
    'retryAction' => null,
    'retryHref' => null,
])

<div
    role="alert"
    {{ $attributes->merge([
        'class' => 'flex flex-col items-center justify-center rounded-xl border border-status-danger/30 bg-bg-surface px-6 py-10 text-center',
    ]) }}
>
    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-status-danger/10 text-status-danger">
        <x-lucide-alert-triangle class="h-6 w-6" />
    </div>

    <h3 class="text-base font-semibold text-text-primary">
        {{ $title }}
    </h3>

    <p class="mt-1.5 max-w-md text-sm text-text-secondary">
        {{ $message }}
    </p>

    @if ($retryAction)
        <button
            type="button"
            wire:click="{{ $retryAction }}"
            class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-border-subtle bg-bg-canvas px-4 py-2.5 text-sm font-semibold text-text-primary transition-colors hover:border-brand-primary hover:text-brand-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
        >
            <x-lucide-refresh-cw class="h-4 w-4" />
            <span>{{ $retryLabel }}</span>
        </button>
    @elseif ($retryHref)
        <a
            href="{{ $retryHref }}"
            class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-border-subtle bg-bg-canvas px-4 py-2.5 text-sm font-semibold text-text-primary transition-colors hover:border-brand-primary hover:text-brand-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
        >
            <x-lucide-refresh-cw class="h-4 w-4" />
            <span>{{ $retryLabel }}</span>
        </a>
    @elseif ($slot->isNotEmpty())
        <div class="mt-5">
            {{ $slot }}
        </div>
    @else
        <button
            type="button"
            onclick="window.location.reload()"
            class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-border-subtle bg-bg-canvas px-4 py-2.5 text-sm font-semibold text-text-primary transition-colors hover:border-brand-primary hover:text-brand-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
        >
            <x-lucide-refresh-cw class="h-4 w-4" />
            <span>{{ $retryLabel }}</span>
        </button>
    @endif
</div>
