# Changelog

All notable changes to **iKarga-Landing-Page** are documented in this file.

## [0.3.0] - 2026-12-15

### Added
- Built `GooglePlacesStationService` and `ikarga:sync-stations` Artisan command for Google Places API (New) station and opportunistic `fuelOptions` syncing.
- Built `LocalStationCacheService` enforcing local PostGIS (`ST_DWithin`/`ST_Distance`) reads so mobile map pans never call Google Places directly.
- Built `DoeBaselineService`, `ikarga:import-doe-baselines` CSV import command, and queued `ApplyTuesdayPriceAdjustmentJob` scheduled weekly on Tuesdays at `06:00` (`Asia/Manila`).
- Built `FuelPriceResolver` (4-tier precedence) and `DetourSavingsCalculator` (round-trip detour cost vs. gross/net savings).
- Built `GET /api/v1/stations/nearby` (filters, sorting, pagination) and `GET /api/v1/stations/{station}` (all fuel grades, active promos, price source label, human-readable freshness timestamp).
- Added Phase 2 Pest test suites covering Places sync, 4-tier resolution, Tuesday adjustment math, detour savings edge cases, and station APIs.

## [0.2.0] - 2026-12-15

### Added
- Enabled PostGIS extension migration and created `App\Traits\AuditableSoftDeletes` blocking hard deletes on core models.
- Created backward-compatible migrations (with tested `down()` rollbacks) and models for `users`, `fleets`, `vehicles`, `stations` (`GEOGRAPHY(POINT, 4326)`), `fuel_prices`, `price_reports`, `refuel_logs`, `station_promos`, `doe_baselines`, and `audit_logs`.
- Added PostGIS `GIST` index on `stations(location)` and composite indexes on `fuel_prices` and `refuel_logs`.
- Configured Laravel Sanctum (secure `HttpOnly`/`Secure`/`SameSite=Lax` cookies and revocable API tokens), `Argon2id` password hashing, Laravel Fortify mandatory MFA middleware (`mfa.required`) for privileged roles, and `throttle:auth` rate limiting.
- Installed Spatie Laravel Permission, seeded `driver`, `station_staff`, `fleet_manager`, `pilot_viewer`, and `super_admin` roles, and wrote strict ownership/tenant Policies (`RefuelLogPolicy`, `PriceReportPolicy`, `StationPolicy`, `FuelPricePolicy`, `StationPromoPolicy`, `FleetPolicy`, `VehiclePolicy`).
- Built `App\Support\ApiResponse`, `CurrencyFormatter`, `DateFormatter`, and `/api/v1` Auth & Profile endpoints with dedicated `FormRequest` classes.
- Added comprehensive Pest test suites for Auth API, MFA enforcement, RBAC/tenant isolation, auditable soft deletes, and localization helpers.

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
