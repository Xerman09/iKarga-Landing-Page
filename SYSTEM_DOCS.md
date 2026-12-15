# iKarga — Web, Portals & API System Documentation (`SYSTEM_DOCS.md`)

**Product:** iKarga (Powered by USIntellix)
**Current Version:** `0.1.0`
**Repository:** `https://github.com/Xerman09/iKarga-Landing-Page`

## 1. Architecture Overview

- **Backend Framework:** Laravel 12 (PHP 8.2+ locally; upgrade path to Laravel 13 on PHP 8.3+ tracked in `ISSUES.md`)
- **Frontend Stack:** Blade, Livewire 4, Tailwind CSS v4, Vite 6, `blade-lucide-icons`
- **Database & Cache Targets:** PostgreSQL + PostGIS (production), Redis + Horizon (cache & queues), SQLite/Array (local tests)
- **Default Timezone:** `Asia/Manila` (UTC+8)

## 2. Design System (USIntellix Blue)

All semantic color variables for Universal Light & Dark Mode are defined in `resources/css/app.css` and mapped into Tailwind v4 `@theme` tokens:
- Brand: `--brand-primary`, `--brand-navy`, `--brand-accent`, `--brand-tint`
- Surfaces & Text: `--bg-canvas`, `--bg-surface`, `--text-primary`, `--text-secondary`, `--border-subtle`
- Status: `--status-savings`, `--status-alert`, `--status-danger`
- Typography: `Plus Jakarta Sans` (headings/KPIs), `Inter` (body/controls), `JetBrains Mono` with `tabular-nums` (prices, liters, coordinates)

### Reusable UI Blade Components
- `x-layouts.app` (`resources/views/components/layouts/app.blade.php`)
- `x-ui.theme-toggle` (`resources/views/components/ui/theme-toggle.blade.php`)
- `x-ui.searchable-select` (`resources/views/components/ui/searchable-select.blade.php`)
- `x-ui.skeleton-loader` (`resources/views/components/ui/skeleton-loader.blade.php`)
- `x-ui.empty-state` (`resources/views/components/ui/empty-state.blade.php`)
- `x-ui.error-state` (`resources/views/components/ui/error-state.blade.php`)

## 3. API Endpoints

- `GET /api/health` (`App\Http\Controllers\Api\HealthController`): Verifies database, cache, and queue connectivity and returns HTTP `200` (`status: ok`) or HTTP `503` (`status: degraded`) using the `{ success, data, meta, error }` envelope.

## 4. Quality Gates

```bash
./vendor/bin/pint --test
./vendor/bin/phpstan analyse
php artisan test
npm run build
composer audit
npm audit
```
