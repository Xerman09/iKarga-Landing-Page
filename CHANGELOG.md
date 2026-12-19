# Changelog

All notable changes to **iKarga-Landing-Page** are documented in this file.

## [1.0.37] - 2026-12-19

### Fixed
- Landing footer: removed the permanent bottom padding under the copyright strip that left a large empty band after the cookie banner was dismissed. The banner now reserves its own height on the page only while it is visible.

## [1.0.36] - 2026-12-19

### Security
- VULN-039: Session payload encryption is now on by default (config default and .env.example SESSION_ENCRYPT=true). Deployed environments that set SESSION_ENCRYPT=false must flip it; existing sessions are reset once. (VULN-039)

## [1.0.35] - 2026-12-19

### Security
- VULN-036: VerifyWebhookSignature now records each verified signature with Cache::add for longer than the skew window and returns 409 WEBHOOK_REPLAYED for a repeated delivery. (VULN-036)

## [1.0.34] - 2026-12-19

### Security
- VULN-035: RegionalPriceHeatmap now re-checks pilot_viewer/super_admin role and confirmed MFA in mount() and on every render, since Livewire update requests bypass the /pilot route middleware. (VULN-035)

## [1.0.33] - 2026-12-19

### Security
- VULN-034: ImageSanitizerService now fails closed: when GD cannot decode and re-encode an upload it raises a 422 validation error (image or receipt) instead of storing the original bytes with EXIF/GPS intact. (VULN-034)

## [1.0.32] - 2026-12-19

### Security
- VULN-033: OCR now sends a Gemini system instruction that treats image text as data plus a strict responseSchema, and ProcessPriceBoardOcrJob only auto-publishes grades that have an active DOE baseline for the outlier guard; others are quarantined regardless of model-reported confidence. (VULN-033)

## [1.0.31] - 2026-12-19

### Security
- VULN-032: Removed reward_points, fleet_id, station_id, is_banned, banned_at, unsubscribe_token and anonymized_at from User $fillable; the moderation ban now uses forceFill and reward_points defaults to 0 in-model. (VULN-032)

## [1.0.30] - 2026-12-19

### Security
- VULN-029: Upgraded symfony/error-handler from 7.4.26 to 7.4.27, closing the exception placeholder in messages advisories. (VULN-029)

## [1.0.29] - 2026-12-19

### Security
- VULN-028: Upgraded symfony/routing from 7.4.26 to 7.4.27, closing the locale and optional-segment matching advisories. (VULN-028)

## [1.0.28] - 2026-12-19

### Security
- VULN-027: Upgraded symfony/mailer from 7.4.26 to 7.4.27, closing the SMTP bare LF smuggling advisories. (VULN-027)

## [1.0.27] - 2026-12-19

### Security
- VULN-024: Upgraded symfony/http-kernel from 7.4.26 to 7.4.27, closing the HttpCache ESI and cache poisoning advisories. (VULN-024)

## [1.0.26] - 2026-12-19

### Security
- VULN-026: Upgraded symfony/serializer from 7.4.26 to 7.4.27, closing the denormalization memory exhaustion advisories. (VULN-026)

## [1.0.25] - 2026-12-19

### Security
- VULN-025: Upgraded symfony/mime from 7.4.26 to 7.4.27, closing the header parsing DoS and address handling advisories. (VULN-025)

## [1.0.24] - 2026-12-19

### Security
- VULN-023: CSP script-src now uses a per-request nonce (Vite::useCspNonce, also picked up by Livewire) instead of 'unsafe-inline'; the layout and cookie banner scripts carry the nonce and inline onclick handlers on the theme toggle and error-state retry were replaced by delegated listeners. (VULN-023)

## [1.0.23] - 2026-12-19

### Security
- VULN-022: Allowance disbursement and liquidation idempotent replay is now scoped: a key used by another fleet, or for a different allowance, returns 409 IDEMPOTENCY_KEY_CONFLICT instead of replaying that record and its voucher_code. (VULN-022)

## [1.0.22] - 2026-12-19

### Security
- VULN-021: The Bluehost deploy job now runs in the production GitHub environment (configure required reviewers there to approve each deploy and its migrate --force), is serialized with a concurrency group, and pulls with --ff-only. (VULN-021)

## [1.0.21] - 2026-12-19

### Security
- VULN-020: Upgraded symfony/http-foundation from 7.4.26 to 7.4.27, closing the multipart FileBag and signed-URL parsing advisories. (VULN-020)

## [1.0.20] - 2026-12-19

### Security
- VULN-019: Price report idempotent replay now only returns reports owned by the caller; a key already used by another user returns 409 IDEMPOTENCY_KEY_CONFLICT without disclosing the report. (VULN-019)

## [1.0.19] - 2026-12-19

### Security
- VULN-018: CorrelationIdMiddleware now reuses a client X-Correlation-ID only when it matches 8-64 characters of letters, digits, dot, underscore or hyphen; anything else is replaced by a server UUID so clients cannot forge log lines. (VULN-018)

## [1.0.18] - 2026-12-19

### Security
- VULN-017: Upgraded guzzlehttp/guzzle from 7.18.0 to 7.19.1 (and guzzlehttp/psr7 patch) to close GHSA-jxpx-53gf-mvvw, where a proxy request header could be used as the HTTP proxy under CLI servers. (VULN-017)

## [1.0.17] - 2026-12-19

### Security
- VULN-016: Fleet audit CSV exports escape user-controlled text cells (fleet name/code, plate, vehicle type, fuel grade, driver) that start with `=`, `+`, `-`, `@`, tab or CR by prefixing a single quote. Numeric cells are unchanged.

## [1.0.16] - 2026-12-19

### Security
- VULN-015: Partner Tier 1 price publishing now runs `PriceReportSanityGuard`: any grade deviating more than PHP 9.00 from the active city DOE baseline is refused with a field error instead of going live.

## [1.0.15] - 2026-12-19

### Security
- VULN-014: `DisburseAllowanceRequest` now requires `driver_id` and `vehicle_id` to belong to the caller's own fleet (and not be soft-deleted), blocking cross-fleet allowance references.

## [1.0.14] - 2026-12-19

### Security
- VULN-013: Segregation of duties on fuel allowances: a new `fuel_allowances.liquidated_by` column records the submitter, and `FuelAllowancePolicy::approve` refuses approval by the submitter or by the allowance's own driver.

## [1.0.13] - 2026-12-19

### Security
- VULN-012: Banned accounts can no longer sign in: `POST /api/v1/auth/login` returns `403 ACCOUNT_BANNED`, and web login uses a `Fortify::authenticateUsing` callback that rejects banned and soft-deleted users.

## [1.0.12] - 2026-12-19

### Security
- VULN-011: Manual and Confirm Price reports earn points at most once per station and fuel grade every 6 hours (`REWARD_COOLDOWN_HOURS`) and at most 10 rewarded reports per rolling 24 hours (`DAILY_REWARDED_REPORT_CAP`). Prices are still published; only the reward is withheld.

## [1.0.11] - 2026-12-19

### Security
- VULN-010: A liquidation can no longer exceed the allowance amount: the controller rejects it before storing the receipt (`422 LIQUIDATION_EXCEEDS_ALLOWANCE`) and `FuelAllowanceService` re-checks under the row lock (compared in centavos).

## [1.0.10] - 2026-12-19

### Security
- VULN-009: Third-party GitHub Actions are pinned to full commit SHAs (`appleboy/ssh-action` v1.2.5 in the deploy workflow, `shivammathur/setup-php` 2.41.0 in CI), with Dependabot keeping the pins current. Mobile release workflow pinned in iKarga-Mobile-App 1.0.9.

## [1.0.9] - 2026-12-19

### Security
- VULN-008: The Gemini OCR client sends the API key in the `x-goog-api-key` header instead of the `?key=` query string, so it can no longer leak into exception messages, HTTP logs or `audit_logs`.

## [1.0.8] - 2026-12-19

### Security
- VULN-007: Account erasure now requires re-authentication. `DELETE /api/v1/me` needs the current `password` (`422 INVALID_PASSWORD` otherwise) and is throttled by `throttle:auth`; `POST /account/delete` validates `current_password:web`. Requires iKarga-Mobile-App 1.0.8+ for in-app deletion.

## [1.0.7] - 2026-12-19

### Security
- VULN-006: `station_staff` is now an MFA-required role and `/partner` carries `mfa.required`. `EnsurePrivilegedMfaEnabled` is registered as Livewire persistent middleware so component updates from MFA-protected pages are re-checked.

## [1.0.6] - 2026-12-19

### Security
- VULN-005: Password rules now reject passwords found in the Have I Been Pwned breach corpus (k-anonymity range API) for API registration and all Fortify password flows. Controlled by `AUTH_PASSWORD_BREACH_CHECK` (on by default, off in the test suite).

## [1.0.5] - 2026-12-19

### Security
- VULN-004: Sanctum personal access tokens now expire after 30 days (`SANCTUM_EXPIRATION`, minutes). Expired tokens are pruned daily via `sanctum:prune-expired`.

## [1.0.4] - 2026-12-19

### Security
- VULN-003: Liquidation approval now requires the allowance to be in `submitted` status (checked under the row lock). Approving an unsubmitted or already-approved allowance returns `409 ALLOWANCE_NOT_APPROVABLE`.

## [1.0.3] - 2026-12-19

### Security
- VULN-001 (High): `POST /api/v1/auth/login` no longer issues a bearer token to MFA-enrolled users on password alone. Users with confirmed 2FA must send a 6-digit `mfa_code` (TOTP) or a single-use `recovery_code`; otherwise the API returns `401 MFA_CODE_REQUIRED` or `401 INVALID_MFA_CODE` with `error.details.mfa_required = true`. Recovery codes are consumed on use.
- VULN-002 (High): fuel allowance liquidation is now only accepted from `issued` or `rejected` status (`FuelAllowance::LIQUIDATABLE_STATUSES`), checked under the row lock. Approved or under-review allowances return `409 ALLOWANCE_NOT_LIQUIDATABLE`, so an approved amount can no longer be overwritten. Idempotent replays of the original key still return the stored result.

### Added
- `tests/Feature/HighSeverityRemediationTest.php` covering both fixes.

## [1.0.2] - 2026-12-19

### Changed
- Centralized tenant scoping on the `User` model: `isSuperAdmin()`, `managesFleet()`, `managesStation()` and `owns()` are now the single source of truth for fleet/station/ownership checks.
- `FleetPolicy`, `VehiclePolicy`, `StationPolicy`, `FuelPricePolicy`, `StationPromoPolicy`, `FuelAllowancePolicy`, `RefuelLogPolicy` and `PriceReportPolicy` delegate to these methods instead of five duplicated private helpers. Authorization behavior is unchanged.
- Added `App\Livewire\Concerns\AuthorizesTenantRecords` (`authorizedFleet()` / `authorizedStation()`), replacing the copy-pasted resolver boilerplate in 7 fleet and partner Livewire components.

### Added
- `tests/Feature/UserTenantScopeTest.php` covering super_admin bypass, role-plus-assignment requirements, null/string ids, and the fleet-manager no-driver-fallback rule.

## [1.0.1] - 2026-12-15

### Added
- Added multi-stage production `Dockerfile` (Node 22 Vite builder + PHP 8.3-FPM with `pdo_pgsql`, `gd`, `redis`, `Asia/Manila` timezone).
- Added `docker-compose.prod.yml` orchestrating Nginx, PHP-FPM, Redis queue worker (`default,ocr,anomalies,exports`), Laravel scheduler, PostgreSQL 16 + PostGIS 3.4, and Redis 7 (AOF).
- Added Nginx server config (`docker/nginx/default.conf`) and `docs/DEPLOYMENT.md` with Uptime Kuma `/api/health` probe setup.

## [1.0.0] - 2026-12-15

### Added
- Published accessible RA 10173-compliant Privacy Policy (`/legal/privacy`), Terms of Service (`/legal/terms`), Refund Policy (`/legal/refund`), and Cookie Policy (`/legal/cookies`) with DPO contact (`dpo@ikarga.ph`).
- Added global Web Cookie Consent Banner (`<x-ui.cookie-consent-banner />`) and working one-click email unsubscribe (`GET /unsubscribe/{token}`).
- Implemented self-serve **Delete My Account & Data** workflow (`DELETE /api/v1/me`, `POST /account/delete`, `AccountErasureService`) performing PII anonymization, cryptographic credential erasure, and Sanctum token revocation.
- Enforced strict HTTP security headers globally (`SecurityHeadersMiddleware`: CSP, HSTS, `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy`) and `X-Correlation-ID` tracing (`CorrelationIdMiddleware`).
- Added PostgreSQL Row-Level Security (`fleet_isolation_policy`), HMAC-SHA256 webhook signature verification (`VerifyWebhookSignature`), tamper-evident SHA-256 hash-chained `audit_logs` (`AuditLog::verifyChainIntegrity()`), and centralized PII redaction (`PiiRedactor`).
- Documented encrypted off-site backup/DR runbook (`RPO <= 1h`, `RTO <= 4h`) and NPC 72-hour breach reporting playbook (`docs/BACKUP_AND_INCIDENT_PLAYBOOK.md`) with `php artisan ikarga:verify-backup-readiness`.
- Added Playwright E2E suite (`playwright.config.ts`, `tests/e2e/ikarga.spec.ts`), `SecurityAndComplianceTest.php`, and extended `ResponsiveAndThemeTest.php` across all portals.

### Fixed
- Guarded `RegionalPriceHeatmap` currency resolution against `null` user currency values, defaulting safely to `PHP`.

## [0.7.0] - 2026-12-15

### Added
- Built authenticated B2B Fleet Operator Portal (`/fleet`, middleware `auth` + `fleet.access` + `mfa.required`) with strict `fleet_id` multi-tenant isolation.
- Built Livewire `VehicleManager` (plate number, vehicle type, fuel grade, assigned driver, expected `km/L`) and `SavingsDashboard` backed by `FleetSavingsAggregator` (constant-query SQL aggregation, zero N+1 across 10–500+ units).
- Built Route Corridor Whitelisting (`fleet_whitelisted_stations`, `CorridorWhitelistManager`, and mobile API `GET /api/v1/fleet/whitelisted-stations`).
- Built `DetectFuelAnomalyJob` (`fuel_anomalies`) automatically flagging `off_route_station`, `abnormal_frequency` (>= 3 refuels/24h), and `efficiency_drop` (< 70% expected `km/L` or backwards odometer) with `danger` severity.
- Built Digital Fuel Allowances & Receipt Liquidation (`fuel_allowances`, `FuelAllowancePolicy`, `FuelAllowanceService`) with mandatory `Idempotency-Key` enforcement (`RequireIdempotencyKey` middleware) on `POST /api/v1/fleet/allowances`, `/liquidate`, and `/approve`.
- Built exportable weekly/monthly CSV and PDF financial audit reports (`GET /fleet/reports/export`, `FleetAuditReportExporter`, queued `GenerateFleetAuditReportJob` for large fleets).
- Built Institutional & Pilot Evaluation Workspace (`/pilot`, middleware `auth` + `pilot.access` + `mfa.required`) supporting 30-, 60-, and 90-day pilot windows and `RegionalPriceHeatmap` (anonymized city price spreads with zero driver PII).
- Added Phase 6 Pest test suite (`tests/Feature/FleetAndPilotTest.php`) verifying MFA, multi-tenant isolation, constant-query zero N+1 aggregation, corridor whitelisting, anomaly rules, idempotent financial ledgers, CSV/PDF/queued exports, and anonymized pilot heatmaps.

## [0.6.0] - 2026-12-15

### Added
- Built `POST /api/v1/stations/{station}/price-reports` with strict MIME/size validation (`jpeg`/`png`/`webp`, max `5 MB`), `throttle:reports` rate limiting, `Idempotency-Key` deduplication, and server-side EXIF stripping (`ImageSanitizerService`).
- Built `ProcessPriceBoardOcrJob` (queued on `ocr` with exponential retry and dead-letter logging) and `GeminiPriceBoardOcrService` extracting structured fuel grade JSON and confidence scores.
- Built `PriceReportSanityGuard` (±PHP 9.00 city DOE baseline outlier quarantine) and `PriceReportPublisherService` (Tier 2 auto-publishing + idempotent driver reward point crediting).
- Built MFA-protected Admin Moderation Queue (`/admin/moderation`, `EnsureSuperAdminRole` + `ModerationQueue`) to inspect quarantined photos, approve/reject reports, and ban abusive accounts.
- Added Phase 5 Pest integration tests mocking Gemini OCR responses (valid JSON, unreadable image, outlier quarantine, invalid MIME rejection, and moderation queue actions).

## [0.4.0] - 2026-12-15

### Added
- Built responsive public landing page (`/`) branded **iKarga — Powered by USIntellix** with Universal Light & Dark Mode, Hero Live Net Savings Estimator, Driver & PUV Benefits, Fleet Operator ROI Calculator (1 to 500+ vehicles), Station Partner Program, DOTr/LGU Pilot Proposition, and Turnstile-protected Partner/Demo Request form (`demo_requests`).
- Built authenticated Station Partner Console (`/partner`) restricted to `station_staff` and `super_admin` via `EnsurePartnerRole` middleware and strict station policies.
- Built Livewire partner components: `LivePricePublisher` (Tier 1 instant publishing + `audit_logs`), `PriceHistoryLog` (timezone-aware human-readable timestamps + searchable grade filter), `PromoManager` (Fleet & PUV rebate CRUD), and `CompetitiveBenchmarking` (anonymized 3–5 km neighbor min/avg/max comparison).
- Added Phase 3 Pest feature tests (`LandingPageTest`, `PartnerConsoleTest`, `ResponsiveAndThemeTest`) covering Turnstile verification, partner pricing, promo CRUD, cross-station isolation, and responsive/theme checks.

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
