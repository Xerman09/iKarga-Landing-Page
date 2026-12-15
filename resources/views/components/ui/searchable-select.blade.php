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
    $selectedStr = $selected !== null ? (string) $selected : '';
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

    $selectedOption = collect($normalizedOptions)->firstWhere('value', $selectedStr);
    $initialLabel = is_array($selectedOption) ? $selectedOption['label'] : '';
@endphp

<div
    data-searchable-select
    data-placeholder="{{ $placeholder }}"
    {{ $attributes->merge(['class' => 'relative w-full']) }}
>
    @if ($label)
        <label for="{{ $componentId }}" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">
            {{ $label }}
        </label>
    @endif

    @if ($name)
        <input type="hidden" name="{{ $name }}" value="{{ $selectedStr }}" data-ss-input>
    @endif

    <div class="relative">
        <button
            id="{{ $componentId }}"
            type="button"
            data-ss-trigger
            aria-expanded="false"
            aria-haspopup="listbox"
            class="flex min-h-11 w-full cursor-pointer items-center justify-between gap-2 rounded-md border border-border-subtle bg-bg-canvas py-2.5 pl-3.5 pr-14 text-left text-sm text-text-primary transition-colors hover:border-brand-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
        >
            <span
                data-ss-label
                class="truncate {{ $initialLabel !== '' ? 'text-text-primary' : 'text-text-secondary' }}"
            >{{ $initialLabel !== '' ? $initialLabel : $placeholder }}</span>
        </button>

        <button
            type="button"
            data-ss-clear
            aria-label="Clear selection"
            class="{{ $selectedStr === '' ? 'hidden ' : '' }}absolute right-8 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded text-text-secondary hover:bg-brand-tint hover:text-text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary"
        >
            <x-lucide-x class="h-3.5 w-3.5" aria-hidden="true" />
        </button>

        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-text-secondary" aria-hidden="true">
            <x-lucide-chevron-down data-ss-chevron class="h-4 w-4 transition-transform duration-150" />
        </span>
    </div>

    <div
        data-ss-panel
        role="listbox"
        class="hidden absolute left-0 right-0 z-20 mt-1.5 w-full overflow-hidden rounded-lg border border-border-subtle bg-bg-surface shadow-lg"
    >
        <div class="border-b border-border-subtle p-2">
            <div class="relative">
                <x-lucide-search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" aria-hidden="true" />
                <input
                    data-ss-search
                    type="search"
                    placeholder="{{ $searchPlaceholder }}"
                    aria-label="{{ $searchPlaceholder }}"
                    class="w-full rounded-md border border-border-subtle bg-bg-canvas py-2 pl-9 pr-3 text-sm text-text-primary placeholder:text-text-secondary focus:border-brand-primary focus:outline-none"
                >
            </div>
        </div>

        <ul data-ss-list class="max-h-60 overflow-y-auto p-1">
            @foreach ($normalizedOptions as $option)
                @php $isSelected = $option['value'] === $selectedStr; @endphp
                <li data-ss-item data-value="{{ $option['value'] }}" data-label="{{ strtolower($option['label']) }}">
                    <button
                        type="button"
                        role="option"
                        data-ss-option
                        data-value="{{ $option['value'] }}"
                        data-label="{{ $option['label'] }}"
                        aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                        class="flex w-full cursor-pointer items-center justify-between rounded-md px-3 py-2 text-left text-sm transition-colors hover:bg-brand-tint {{ $isSelected ? 'bg-brand-tint font-medium text-brand-primary' : 'text-text-primary' }}"
                    >
                        <span class="truncate">{{ $option['label'] }}</span>
                        <span data-ss-check class="{{ $isSelected ? '' : 'hidden' }}" aria-hidden="true">
                            <x-lucide-check class="h-4 w-4 text-brand-primary" />
                        </span>
                    </button>
                </li>
            @endforeach

            <li data-ss-empty class="hidden px-3 py-4 text-center text-sm text-text-secondary">
                {{ $emptyText }}
            </li>
        </ul>
    </div>
</div>
