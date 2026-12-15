@props([
    'title' => 'No records found',
    'description' => 'There are no items to display right now.',
    'ctaLabel' => null,
    'ctaHref' => null,
    'ctaAction' => null,
])

<div
    {{ $attributes->merge([
        'class' => 'flex flex-col items-center justify-center rounded-xl border border-dashed border-border-subtle bg-bg-surface px-6 py-12 text-center',
    ]) }}
>
    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-brand-tint text-brand-primary">
        @if (isset($icon))
            {{ $icon }}
        @else
            <x-lucide-inbox class="h-6 w-6" />
        @endif
    </div>

    <h3 class="text-base font-semibold text-text-primary">
        {{ $title }}
    </h3>

    <p class="mt-1.5 max-w-md text-sm text-text-secondary">
        {{ $description }}
    </p>

    @if ($ctaLabel && $ctaHref)
        <a
            href="{{ $ctaHref }}"
            class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
        >
            {{ $ctaLabel }}
        </a>
    @elseif ($ctaLabel && $ctaAction)
        <button
            type="button"
            wire:click="{{ $ctaAction }}"
            class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
        >
            {{ $ctaLabel }}
        </button>
    @elseif ($slot->isNotEmpty())
        <div class="mt-5">
            {{ $slot }}
        </div>
    @endif
</div>
