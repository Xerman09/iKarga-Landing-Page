<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

it('renders the reusable USIntellix UI Blade components without errors', function () {
    $themeToggle = Blade::render('<x-ui.theme-toggle />');
    expect($themeToggle)->toContain('Toggle color theme');

    $searchableSelect = Blade::render(
        '<x-ui.searchable-select name="fuel_type" label="Fuel Grade" :options="$options" />',
        ['options' => ['diesel' => 'Diesel', 'unleaded_91' => 'Unleaded 91']]
    );
    expect($searchableSelect)->toContain('Fuel Grade')->toContain('Search options...');

    $skeleton = Blade::render('<x-ui.skeleton-loader :lines="4" />');
    expect($skeleton)->toContain('role="status"');

    $empty = Blade::render('<x-ui.empty-state title="No stations nearby" cta-label="Expand Radius" cta-href="/stations" />');
    expect($empty)->toContain('No stations nearby')->toContain('Expand Radius');

    $error = Blade::render('<x-ui.error-state title="Connection lost" retry-label="Retry Sync" />');
    expect($error)->toContain('Connection lost')->toContain('Retry Sync');
});
