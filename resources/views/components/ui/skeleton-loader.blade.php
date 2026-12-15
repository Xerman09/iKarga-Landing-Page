@props([
    'lines' => 3,
    'showHeader' => true,
])

<div
    role="status"
    aria-live="polite"
    aria-label="Loading content"
    {{ $attributes->merge([
        'class' => 'animate-pulse rounded-xl border border-border-subtle bg-bg-surface p-5',
    ]) }}
>
    @if ($showHeader)
        <div class="mb-4 flex items-center justify-between gap-4">
            <div class="h-5 w-40 rounded-md bg-brand-tint"></div>
            <div class="h-5 w-20 rounded-full bg-brand-tint"></div>
        </div>
    @endif

    <div class="space-y-3">
        @for ($i = 0; $i < (int) $lines; $i++)
            <div class="h-4 rounded bg-brand-tint {{ $i === ((int) $lines - 1) ? 'w-2/3' : 'w-full' }}"></div>
        @endfor
    </div>

    <span class="sr-only">Loading...</span>
</div>
