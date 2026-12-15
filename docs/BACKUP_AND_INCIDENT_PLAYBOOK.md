# iKarga Backup, Disaster Recovery & Incident Response Playbook

**Product:** iKarga (Powered by USIntellix)
**Compliance Standard:** Republic Act No. 10173 (Philippine Data Privacy Act of 2012) & NPC Circular 16-03
**Recovery Objectives:** `RPO <= 1 hour` | `RTO <= 4 hours`

---

## 1. Automated Encrypted Off-Site Backups (`RPO <= 1h`, `RTO <= 4h`)

### 1.1 Backup Cadence & Architecture
- **PostgreSQL + PostGIS Continuous WAL Archiving:** WAL segments shipped every `15 minutes` via `pgBackRest` / managed Point-in-Time Recovery (PITR) to an immutable, region-separated object storage bucket (AES-256-GCM server-side + KMS customer-managed key).
- **Hourly Incremental & Daily Full Snapshots:** Automated full logical + physical snapshots at `02:00 Asia/Manila` daily, with hourly incrementals guaranteeing `RPO <= 1 hour`.
- **Retention:** 30 days hot PITR, 12 months cold monthly archival (encrypted, WORM object-lock enabled).
- **Redis / Horizon:** Queue jobs are idempotent (`Idempotency-Key`) and backed by AOF persistence (`appendfsync everysec`).

### 1.2 Quarterly Restore Drill (`RTO <= 4h`)
1. Provision isolated staging PostgreSQL + PostGIS instance (`0–30 min`).
2. Restore latest encrypted base backup + WAL replay to target timestamp (`30–120 min`).
3. Run schema/integrity checks:
   - `php artisan ikarga:verify-backup-readiness`
   - `GET /api/health` (must return HTTP `200`)
   - Verify `AuditLog::verifyChainIntegrity()` returns `true` (`120–180 min`).
4. Cut over DNS / load balancer health checks if executing a live failover (`180–240 min`).

---

## 2. Incident Response Playbook (Aligned with NPC 72-Hour Breach Reporting)

### Phase 1: Detection & Triage (`0 – 4 Hours`)
- Correlate alerts via `X-Correlation-ID` across centralized logs and Sentry (all PII redacted by `App\Support\PiiRedactor`).
- Declare incident severity (`SEV-1` if potential unauthorized access to PII or financial ledgers).
- Notify Data Protection Officer (`dpo@ikarga.ph`) and Engineering Lead immediately.

### Phase 2: Containment & Eradication (`4 – 12 Hours`)
- Revoke compromised Sanctum personal access tokens and rotate `WEBHOOK_SIGNING_SECRET`, `APP_KEY` (if exposed), and database credentials.
- Ban abusive accounts via `/admin/moderation` (immediately revokes active tokens).
- Verify PostgreSQL Row-Level Security (`fleet_isolation_policy`) and `SecurityHeadersMiddleware` status.

### Phase 3: Forensic Audit (`12 – 36 Hours`)
- Export hash-chained `audit_logs` and verify tamper-evidence via `AuditLog::verifyChainIntegrity()`.
- Determine scope: affected user count, categories of personal data, root cause, and remediation steps.

### Phase 4: Mandatory NPC & Data Subject Notification (`<= 72 Hours`)
- Under **NPC Circular 16-03**, if a personal data breach involves sensitive personal information or poses real risk of serious harm:
  1. Submit formal breach notification to the **National Privacy Commission (NPC)** within **72 hours** of knowledge of the breach.
  2. Notify affected data subjects within **72 hours** with clear remediation steps and DPO contact (`dpo@ikarga.ph`).
- Publish post-mortem in `ISSUES.md` and update automated regression tests before closing the incident.
