@props([
    'label' => 'Toggle color theme',
])

<button
    type="button"
    data-theme-toggle
    onclick="window.ikargaToggleTheme && window.ikargaToggleTheme()"
    aria-pressed="false"
    aria-label="{{ $label }}"
    {{ $attributes->merge([
        'class' => 'inline-flex h-11 w-11 cursor-pointer items-center justify-center rounded-md border border-border-subtle bg-bg-surface text-text-primary transition-colors hover:bg-brand-tint focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary',
    ]) }}
>
    <span class="inline-flex items-center justify-center dark:hidden" aria-hidden="true">
        <x-lucide-moon class="h-5 w-5" />
    </span>
    <span class="hidden items-center justify-center dark:inline-flex" aria-hidden="true">
        <x-lucide-sun class="h-5 w-5" />
    </span>
</button>
