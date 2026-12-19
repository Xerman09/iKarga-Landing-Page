# iKarga — Web, Portals & API System Documentation (`SYSTEM_DOCS.md`)

**Product:** iKarga (Powered by USIntellix)
**Current Version:** `1.0.1`
**Repository:** `https://github.com/Xerman09/iKarga-Landing-Page`

## 1. Architecture Overview

- **Backend Framework:** Laravel 12 (PHP 8.2+ locally; upgrade path to Laravel 13 on PHP 8.3+ tracked in `ISSUES.md`)
- **Frontend Stack:** Blade, Livewire 4, Tailwind CSS v4, Vite 6, `blade-lucide-icons`
- **Database & Cache Targets:** PostgreSQL + PostGIS (production), Redis + Horizon (cache & queues), SQLite/Array (local tests)
- **Default Timezone:** `Asia/Manila` (UTC+8)

## 2. Core Database Schema & Soft Deletes

All core models use `App\Traits\AuditableSoftDeletes`, which automatically manages `is_deleted`, `deleted_at`, `deleted_by`, `created_by`, `updated_by`, `created_at`, and `updated_at`, and strictly blocks hard deletes (`forceDelete()` throws `LogicException`).

- `users`: Localization (`timezone`, `currency`, `default_fuel_type`), `reward_points`, tenant scopes (`fleet_id`, `station_id`), Fortify 2FA columns, audit soft deletes
- `fleets` & `vehicles`: Fleet organizations and vehicles (`plate_number`, `fuel_type`, `expected_km_per_liter`)
- `stations`: Fuel stations with PostGIS `GEOGRAPHY(POINT, 4326)` and `GIST` spatial index (`stations_location_gist_idx`)
- `fuel_prices`: Per-liter prices (`NUMERIC(10,2)`) with composite lookup index (`fuel_prices_lookup_idx`)
- `price_reports`: Crowdsourced and OCR submissions (`pending`, `approved`, `quarantined`, `rejected`)
- `refuel_logs`: Driver and fleet refuel records (`NUMERIC(10,2)` amounts, `idempotency_key`) with composite index (`refuel_logs_fleet_vehicle_idx`)
- `station_promos`, `doe_baselines`, `audit_logs`

## 3. Authentication, Security & RBAC

- **Password Hashing:** `Argon2id` enforced in `config/hashing.php`
- **Sessions & Tokens:** Laravel Sanctum (`HttpOnly`, `Secure`, `SameSite=Lax` cookies for web portals; revocable personal access tokens for mobile)
- **Mandatory MFA (Fortify):** `EnsurePrivilegedMfaEnabled` (`mfa.required`) enforces confirmed 2FA for `station_staff`, `fleet_manager`, `pilot_viewer`, and `super_admin` (applied to `/partner`, `/fleet`, `/pilot`, `/admin`, and re-applied on Livewire update requests via persistent middleware)
- **API Login Second Factor:** `POST /api/v1/auth/login` requires `mfa_code` (TOTP) or a single-use `recovery_code` for any user with confirmed 2FA, returning `401 MFA_CODE_REQUIRED` / `401 INVALID_MFA_CODE` otherwise. Users without 2FA (drivers) log in with password only.
- **Rate Limiting:** Named `throttle:auth` limiter (5 requests/min per normalized email + IP) applied to auth and OTP endpoints
- **RBAC Roles (`RoleSeeder`):** `driver`, `station_staff`, `fleet_manager`, `pilot_viewer`, `super_admin`
- **Tenant & Ownership Policies:** `RefuelLogPolicy`, `PriceReportPolicy`, `StationPolicy`, `FuelPricePolicy`, `StationPromoPolicy`, `FleetPolicy`, `VehiclePolicy`
- **Tenant Scope Source of Truth:** all policies delegate to `User::isSuperAdmin()`, `User::managesFleet()`, `User::managesStation()` and `User::owns()`. Livewire portals load and authorize Fleet/Station records through the `AuthorizesTenantRecords` trait (`authorizedFleet()` / `authorizedStation()`), which routes through these policies. Change tenant rules only in `User`.

## 4. Standardized API Contract & Localization

- `App\Support\ApiResponse`: Consistent `{ success, data, meta, error }` JSON envelope with offset & cursor pagination metadata
- `App\Support\CurrencyFormatter`: Locale-formatted currency strings (`PHP` -> `₱1,250.00`, `USD` -> `$1,250.00`)
- `App\Support\DateFormatter`: Converts UTC timestamps to the user's selected timezone (`Dec 15, 2026 • 6:00 AM`)

### API Endpoints
- `GET /api/health` — Database, cache, and queue connectivity probe
- `POST /api/v1/auth/register` (`throttle:auth`) — Register driver account + Sanctum token
- `POST /api/v1/auth/login` (`throttle:auth`) — Authenticate + Sanctum token
- `POST /api/v1/auth/logout` (`auth:sanctum`) — Revoke current access token
- `GET /api/v1/me` (`auth:sanctum`) — Authenticated user profile
- `PATCH /api/v1/me/preferences` (`auth:sanctum`) — Update `timezone`, `currency`, `default_fuel_type`
- `GET /api/v1/stations/nearby` — Geospatial PostGIS (`ST_DWithin`/`ST_Distance`) nearby station search with filters (`fuel_type`, `radius_km`, `is_24_hours`, `payment_method`, `brand`, `sort=price|net_savings|distance`) and pagination
- `GET /api/v1/stations/{station}` — Full station details, all resolved fuel grades, active promos, price source label, and human-readable freshness timestamp

## 5. Hybrid Fuel Price Engine & PostGIS Verification

- **Google Places Seeder:** `GooglePlacesStationService` + `php artisan ikarga:sync-stations --lat= --lng= --radius=` upserts stations and opportunistic `fuelOptions` prices (`source = 'google_places'`). Client map pans read exclusively from `LocalStationCacheService` (never Google Places).
- **DOE Baseline & Tuesday Auto-Adjust:** `DoeBaselineService` + `php artisan ikarga:import-doe-baselines {file}` and queued `ApplyTuesdayPriceAdjustmentJob` scheduled weekly on Tuesdays at `06:00` (`Asia/Manila`).
- **4-Tier Resolution:** `FuelPriceResolver` enforces `partner` (Tier 1) -> `ocr_verified`/`crowdsourced` (Tier 2) -> `google_places` (Tier 3) -> `estimated_tuesday_delta`/`doe_baseline` (Tier 4).
- **Net Detour Savings:** `DetourSavingsCalculator` calculates round-trip detour distance/fuel cost, gross savings vs. area average, and net savings (`gross_savings - detour_fuel_cost`).
- **PostGIS GIST Index Plan Check:** Run `LocalStationCacheService::postgisExplainSql()` against PostgreSQL+PostGIS to verify `Index Scan using stations_location_gist_idx` on `stations(location)`.

## 6. Public Landing Page & Station Partner Console

- **Public Landing Page (`GET /`, `POST /demo-requests`):**
  - Branded **iKarga — Powered by USIntellix** with Universal Light & Dark Mode and WCAG AA keyboard navigation.
  - Sections: Hero with Live Net Savings Estimator widget, Driver & PUV Benefits, Fleet Operator ROI Calculator (1 to 500+ vehicles), Station Partner Program, DOTr/LGU Institutional Pilot Proposition, and Partner/Demo Request Form (`DemoRequest` model, explicit RA 10173 consent checkbox, Cloudflare Turnstile verification via `TurnstileVerifier`).
- **Station Partner Console (`GET /partner`, middleware `auth` + `partner.access`):**
  - Restricted to `station_staff` (scoped strictly to their `station_id`) and `super_admin`.
  - Livewire components:
    - `App\Livewire\Partner\LivePricePublisher`: Real-time Tier 1 (`source = 'partner'`) publishing, automatic `is_partner_verified = true` promotion, and `audit_logs` recording.
    - `App\Livewire\Partner\PriceHistoryLog`: Historical price log with searchable fuel-grade filtering and timezone-aware human-readable timestamps.
    - `App\Livewire\Partner\PromoManager`: Fleet & PUV per-liter rebate CRUD (create, pause/resume, auditable soft-delete).
    - `App\Livewire\Partner\CompetitiveBenchmarking`: Anonymized 3–5 km min/avg/max local price benchmarking without exposing competitor names.

## 7. Crowdsourcing, Gemini Vision OCR & Admin Moderation (`v0.6.0`)

- **Upload Endpoint (`POST /api/v1/stations/{station}/price-reports`, `auth:sanctum`, `throttle:reports`):**
  - Strictly validates `image/jpeg`, `image/png`, `image/webp` up to `5 MB`, enforces `Idempotency-Key`, blocks banned accounts, and strips EXIF/GPS metadata server-side via `ImageSanitizerService`.
- **Async OCR Pipeline (`ProcessPriceBoardOcrJob` on `ocr` queue):**
  - Dispatches with exponential retry (`[15, 60, 180, 600]`) and dead-letter logging (`ocr.job.dead_letter`).
  - `GeminiPriceBoardOcrService` extracts structured JSON (`diesel`, `unleaded_91`, `premium_95`, `premium_97`, `kerosene`, `confidence_score`).
- **Sanity Guardrails & Moderation (`/admin/moderation`, `auth` + `admin.access` + `mfa.required`):**
  - `PriceReportSanityGuard` quarantines any price deviating beyond `±PHP 9.00` from the active city DOE baseline.
  - `PriceReportPublisherService` auto-publishes valid Tier 2 (`ocr_verified`/`crowdsourced`) prices and credits driver reward points idempotently.
  - `App\Livewire\Admin\ModerationQueue` lets MFA-verified `super_admin` moderators inspect quarantined photos, approve/reject reports, and ban abusive accounts (revoking API tokens).

## 8. B2B Fleet Operator Portal & Institutional Pilot Module (`v0.7.0`)

- **Fleet Operator Portal (`GET /fleet`, middleware `auth` + `fleet.access` + `mfa.required`):**
  - Strictly scoped to `fleet_manager` (own `fleet_id`) and `super_admin` with confirmed 2FA/MFA.
  - `App\Livewire\Fleet\VehicleManager`: Vehicle CRUD (plate number, type, fuel grade, assigned driver, expected `km/L`) with eager-loaded drivers and audit logs.
  - `App\Livewire\Fleet\SavingsDashboard` + `App\Services\FleetSavingsAggregator`: Constant-query (`<= 3` SQL queries) multi-vehicle actual vs. baseline spend aggregation (zero N+1 at 10–500+ units).
  - `App\Livewire\Fleet\CorridorWhitelistManager` + `GET /api/v1/fleet/whitelisted-stations`: Route corridor station whitelisting pushed to assigned drivers' mobile apps.
  - `App\Jobs\DetectFuelAnomalyJob` (`anomalies` queue): Flags `off_route_station`, `abnormal_frequency` (>= 3 refuels/24h), and `efficiency_drop` (< 70% expected `km/L`).
- **Fuel Allowances, Liquidation & Audit Exports:**
  - `POST /api/v1/fleet/allowances`, `/liquidate`, `/approve` protected by `idempotency.required` (`RequireIdempotencyKey`), `FuelAllowancePolicy`, and `FuelAllowanceService`.
  - Liquidation is accepted only from `issued` or `rejected` status (`FuelAllowance::LIQUIDATABLE_STATUSES`, checked under `lockForUpdate`); otherwise `409 ALLOWANCE_NOT_LIQUIDATABLE`. Approved allowances are final.
  - `GET /fleet/reports/export` (`format=csv|pdf`, `period=weekly|monthly`) powered by `FleetAuditReportExporter` with queued `GenerateFleetAuditReportJob` (`exports` queue) for large fleets.
- **Institutional & Pilot Evaluation Workspace (`GET /pilot`, middleware `auth` + `pilot.access` + `mfa.required`):**
  - Structured 30-, 60-, and 90-day pilot KPI rollups for transport cooperatives and DOTr/LGU partners.
  - `App\Livewire\Pilot\RegionalPriceHeatmap` + `App\Services\RegionalPriceHeatmapService`: Anonymized regional min/avg/max/spread fuel price transparency heatmaps with zero driver PII.

## 9. Legal Compliance, Security Hardening & Production Release (`v1.0.0`)

- **RA 10173 & Legal Compliance:**
  - Accessible policy routes `/legal/privacy`, `/legal/terms`, `/legal/refund`, `/legal/cookies` with DPO contact (`dpo@ikarga.ph`).
  - Global cookie consent banner (`<x-ui.cookie-consent-banner />`) and one-click email unsubscribe (`GET /unsubscribe/{token}`).
  - Self-serve account erasure (`DELETE /api/v1/me`, `POST /account/delete`, `AccountErasureService`) performing PII anonymization and token revocation while preserving soft-delete audit integrity.
- **Security Hardening & Infrastructure:**
  - `SecurityHeadersMiddleware`: CSP, HSTS, `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy`.
  - `CorrelationIdMiddleware` (`X-Correlation-ID`), `VerifyWebhookSignature` (HMAC-SHA256 + 300s replay guard), PostgreSQL RLS (`fleet_isolation_policy`), SHA-256 hash-chained `audit_logs` (`AuditLog::verifyChainIntegrity()`), and `PiiRedactor`.
  - Automated encrypted backup/DR runbook (`RPO <= 1h`, `RTO <= 4h`) and NPC 72-hour breach playbook in `docs/BACKUP_AND_INCIDENT_PLAYBOOK.md`, verified via `php artisan ikarga:verify-backup-readiness`.
- **E2E & Visual Regression:**
  - Playwright E2E suite (`tests/e2e/ikarga.spec.ts`) and Pest security/responsive/visual tests covering `1440px`, `768px`, and `375px` in Light and Dark modes.

## 10. Quality Gates

```bash
./vendor/bin/pint --test
./vendor/bin/phpstan analyse
php artisan test
npm run build
composer audit
npm audit
```
