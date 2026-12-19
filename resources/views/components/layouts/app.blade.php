@props([
    'title' => 'iKarga — Real-Time Fuel Price Intelligence',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/ikarga-mark.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet"
    >

    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
        (function () {
            function applyTheme(theme) {
                var isDark = theme === 'dark';
                document.documentElement.classList.toggle('dark', isDark);
                document.documentElement.setAttribute('data-theme', isDark ? 'dark' : 'light');
                document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
                    btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                });
            }

            window.ikargaToggleTheme = function () {
                var next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
                applyTheme(next);
                try {
                    localStorage.setItem('ikarga-theme', next);
                } catch (e) {
                    // Ignore storage quota or privacy mode errors
                }
                window.dispatchEvent(new CustomEvent('ikarga-theme-changed', { detail: { dark: next === 'dark' } }));
            };

            // Delegated handlers replace inline onclick attributes, which a
            // nonce-based CSP blocks.
            document.addEventListener('click', function (event) {
                var target = event.target instanceof Element ? event.target : null;
                if (target === null) {
                    return;
                }
                if (target.closest('[data-theme-toggle]')) {
                    window.ikargaToggleTheme();
                } else if (target.closest('[data-reload-page]')) {
                    window.location.reload();
                }
            });

            try {
                var stored = localStorage.getItem('ikarga-theme');
                var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                var initial = stored === 'dark' || stored === 'light' ? stored : (prefersDark ? 'dark' : 'light');
                applyTheme(initial);
            } catch (e) {
                applyTheme('light');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-full bg-bg-canvas text-text-primary antialiased">
    {{ $slot }}

    <x-ui.cookie-consent-banner />

    @livewireScripts
</body>
</html>
