# iKarga Production Deployment Guide

**Product:** iKarga (Powered by USIntellix)
**Stack:** PHP 8.3-FPM + Nginx + PostgreSQL 16 (PostGIS 3.4) + Redis 7 (AOF)

## 1. Environment Setup

1. Copy `.env.example` to `.env` on the production server and set strong secrets:
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://ikarga.ph`
   - `DB_CONNECTION=pgsql`, `DB_HOST=postgres`, `DB_DATABASE=ikarga`, `DB_USERNAME=ikarga`, `DB_PASSWORD=<strong-secret>`
   - `CACHE_STORE=redis`, `QUEUE_CONNECTION=redis`, `SESSION_DRIVER=redis`, `REDIS_HOST=redis`
   - `GOOGLE_MAPS_API_KEY`, `GEMINI_API_KEY`, `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY`, `WEBHOOK_SIGNING_SECRET`, `SENTRY_DSN`

## 2. Build & Launch Stack

```bash
docker compose -f docker-compose.prod.yml up -d --build
docker compose -f docker-compose.prod.yml exec app php artisan migrate --force
docker compose -f docker-compose.prod.yml exec app php artisan db:seed --class=RoleSeeder --force
docker compose -f docker-compose.prod.yml exec app php artisan config:cache
docker compose -f docker-compose.prod.yml exec app php artisan route:cache
docker compose -f docker-compose.prod.yml exec app php artisan view:cache
docker compose -f docker-compose.prod.yml exec app php artisan ikarga:verify-backup-readiness
```

## 3. Seed Live Philippine Stations & DOE Baselines

```bash
docker compose -f docker-compose.prod.yml exec app php artisan ikarga:import-doe-baselines database/seeders/data/doe_metro_manila_baseline.csv
docker compose -f docker-compose.prod.yml exec app php artisan ikarga:sync-stations --lat=14.5995 --lng=120.9842 --radius=15000
docker compose -f docker-compose.prod.yml exec app php artisan ikarga:go-live-check
```

## 4. Uptime Kuma & Health Monitoring

- **Health Endpoint:** `GET https://ikarga.ph/api/health`
- **Expected Response:** HTTP `200` JSON (`{"success": true}`) verifying PostgreSQL+PostGIS, Redis cache, and queue connectivity.
- **Recommended Interval:** Every `60 seconds` with `3` retries before alerting `security@ikarga.ph`.

## 5. Mobile APK Release Verification

- **GitHub Actions Build:** https://github.com/Xerman09/iKarga-Mobile-App/actions
- **Direct Release Download (`v1.0.0`):** https://github.com/Xerman09/iKarga-Mobile-App/releases/tag/v1.0.0
