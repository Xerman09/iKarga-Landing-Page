# Issues & Technical Log (`ISSUES.md`)

Tracks encountered bugs, environment constraints, workarounds, and pending fixes across sessions.

## Open Items

### [ENV-001] Local PHP 8.2.12 vs Laravel 13 (PHP 8.3+)
- **Status:** Open (Workaround active)
- **Details:** Local XAMPP PHP CLI is `8.2.12`, whereas `laravel/laravel:^13.0` requires `php:^8.3`.
- **Workaround:** Bootstrapped with `laravel/laravel:^12.0` (`v12.77.0`) so Pint, Larastan, Pest, and Artisan run locally. Upgrade to Laravel 13 once the runtime is upgraded to PHP 8.3+.

### [ENV-002] Local PostgreSQL/PostGIS & Redis Services Not Running
- **Status:** Open (Environment setup)
- **Details:** No local PostgreSQL or Redis service is currently installed/running on the Windows workstation.
- **Workaround:** Local Pest tests use SQLite (`:memory:`) and array cache/sync queue drivers via `phpunit.xml`. Production `.env.example` targets `pgsql` and `redis`.
