@props([
    'label' => 'Toggle color theme',
])

<button
    type="button"
    x-data="{
        dark: document.documentElement.classList.contains('dark'),
        toggle() {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            document.documentElement.setAttribute('data-theme', this.dark ? 'dark' : 'light');
            try {
                localStorage.setItem('ikarga-theme', this.dark ? 'dark' : 'light');
            } catch (e) {
                // Ignore storage quota or privacy mode errors
            }
            window.dispatchEvent(new CustomEvent('ikarga-theme-changed', { detail: { dark: this.dark } }));
        }
    }"
    x-on:click="toggle()"
    :aria-pressed="dark.toString()"
    aria-label="{{ $label }}"
    {{ $attributes->merge([
        'class' => 'inline-flex h-10 w-10 items-center justify-center rounded-lg border border-border-subtle bg-bg-surface text-text-primary transition-colors hover:bg-brand-tint focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary',
    ]) }}
>
    <span x-show="!dark" x-cloak class="inline-flex items-center justify-center" aria-hidden="true">
        <x-lucide-moon class="h-5 w-5" />
    </span>
    <span x-show="dark" x-cloak class="inline-flex items-center justify-center" aria-hidden="true">
        <x-lucide-sun class="h-5 w-5" />
    </span>
</button>
