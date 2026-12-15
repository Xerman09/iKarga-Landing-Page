@props([
    'name' => null,
    'id' => null,
    'label' => null,
    'placeholder' => 'Select an option',
    'searchPlaceholder' => 'Search options...',
    'options' => [],
    'selected' => null,
    'emptyText' => 'No matching options found.',
])

@php
    $componentId = $id ?? 'searchable-select-'.\Illuminate\Support\Str::random(8);
    $normalizedOptions = collect($options)->map(function ($item, $key) {
        if (is_array($item) && array_key_exists('value', $item) && array_key_exists('label', $item)) {
            return [
                'value' => (string) $item['value'],
                'label' => (string) $item['label'],
            ];
        }

        return [
            'value' => (string) $key,
            'label' => (string) $item,
        ];
    })->values()->all();
@endphp

<div
    x-data="{
        open: false,
        search: '',
        selectedValue: @js($selected !== null ? (string) $selected : ''),
        options: @js($normalizedOptions),
        get filteredOptions() {
            const q = this.search.trim().toLowerCase();
            if (!q) return this.options;
            return this.options.filter((opt) => opt.label.toLowerCase().includes(q));
        },
        get selectedLabel() {
            const match = this.options.find((opt) => opt.value === this.selectedValue);
            return match ? match.label : '';
        },
        selectOption(value) {
            this.selectedValue = value;
            this.open = false;
            this.search = '';
            this.$dispatch('searchable-select-changed', { name: @js($name), value });
        },
        clear() {
            this.selectedValue = '';
            this.search = '';
            this.$dispatch('searchable-select-changed', { name: @js($name), value: '' });
        }
    }"
    x-on:click.outside="open = false"
    x-on:keydown.escape.window="open = false"
    {{ $attributes->merge(['class' => 'relative w-full']) }}
>
    @if ($label)
        <label for="{{ $componentId }}" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">
            {{ $label }}
        </label>
    @endif

    @if ($name)
        <input type="hidden" name="{{ $name }}" :value="selectedValue">
    @endif

    <div class="relative">
        <button
            id="{{ $componentId }}"
            type="button"
            x-on:click="open = !open; if (open) { $nextTick(() => $refs.searchInput.focus()); }"
            :aria-expanded="open.toString()"
            aria-haspopup="listbox"
            class="flex min-h-11 w-full items-center justify-between gap-2 rounded-md border border-border-subtle bg-bg-canvas py-2.5 pl-3.5 pr-14 text-left text-sm text-text-primary transition-colors hover:border-brand-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
        >
            <span
                x-text="selectedLabel || @js($placeholder)"
                :class="selectedLabel ? 'text-text-primary' : 'text-text-secondary'"
                class="truncate"
            ></span>
        </button>

        <button
            type="button"
            x-show="selectedValue !== ''"
            x-cloak
            x-on:click="clear()"
            aria-label="Clear selection"
            class="absolute right-8 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded text-text-secondary hover:bg-brand-tint hover:text-text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
        >
            <x-lucide-x class="h-3.5 w-3.5" aria-hidden="true" />
        </button>

        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-text-secondary" aria-hidden="true">
            <x-lucide-chevron-down
                class="h-4 w-4 transition-transform duration-150"
                x-bind:class="open ? 'rotate-180' : ''"
            />
        </span>
    </div>

    <div
        x-show="open"
        x-cloak
        x-transition
        role="listbox"
        class="absolute z-50 mt-1.5 w-full overflow-hidden rounded-lg border border-border-subtle bg-bg-surface shadow-lg"
    >
        <div class="border-b border-border-subtle p-2">
            <div class="relative">
                <x-lucide-search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" />
                <input
                    x-ref="searchInput"
                    x-model="search"
                    type="search"
                    placeholder="{{ $searchPlaceholder }}"
                    aria-label="{{ $searchPlaceholder }}"
                    class="w-full rounded-lg border border-border-subtle bg-bg-canvas py-2 pl-9 pr-3 text-sm text-text-primary placeholder:text-text-secondary focus:border-brand-primary focus:outline-none"
                >
            </div>
        </div>

        <ul class="max-h-60 overflow-y-auto p-1">
            <template x-for="option in filteredOptions" :key="option.value">
                <li>
                    <button
                        type="button"
                        role="option"
                        :aria-selected="(selectedValue === option.value).toString()"
                        x-on:click="selectOption(option.value)"
                        class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm transition-colors hover:bg-brand-tint"
                        :class="selectedValue === option.value ? 'bg-brand-tint font-medium text-brand-primary' : 'text-text-primary'"
                    >
                        <span x-text="option.label" class="truncate"></span>
                        <span x-show="selectedValue === option.value" x-cloak>
                            <x-lucide-check class="h-4 w-4 text-brand-primary" />
                        </span>
                    </button>
                </li>
            </template>

            <li x-show="filteredOptions.length === 0" x-cloak class="px-3 py-4 text-center text-sm text-text-secondary">
                {{ $emptyText }}
            </li>
        </ul>
    </div>
</div>
