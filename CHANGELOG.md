# Changelog

All notable changes to **iKarga-Landing-Page** are documented in this file.

## [0.1.0] - 2026-12-15

### Added
- Initialized Laravel backend with Vite, Tailwind CSS v4, Livewire, and `blade-lucide-icons`.
- Configured `laravel/pint`, `larastan/larastan` (`phpstan.neon`), and `pestphp/pest` (`tests/Pest.php`).
- Set default application timezone to `Asia/Manila`.
- Added strict `.gitignore` and `.env.example` with PostgreSQL, Redis, Google Maps, Gemini, Turnstile, and Sentry placeholders.
- Implemented `GET /api/health` endpoint with Pest feature tests verifying database, cache, and queue connectivity.
- Defined USIntellix Blue semantic CSS tokens for Light and Dark Mode and configured `Plus Jakarta Sans`, `Inter`, and `JetBrains Mono` (`tabular-nums`) typography.
- Built reusable Blade UI components: `theme-toggle`, `searchable-select`, `skeleton-loader`, `empty-state`, and `error-state` with Pest render tests.
- Added starter `SYSTEM_DOCS.md`, `CHANGELOG.md`, and `ISSUES.md`.
