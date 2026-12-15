<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class LegalController extends Controller
{
    public function privacy(): View
    {
        return view('legal.document', [
            'slug' => 'privacy',
            'title' => 'Privacy Policy (RA 10173 Compliant)',
            'effectiveDate' => 'December 15, 2026',
            'summary' => 'How iKarga (Powered by USIntellix) collects, processes, protects, and erases personal data in strict compliance with Republic Act No. 10173 (Data Privacy Act of 2012) and National Privacy Commission (NPC) guidelines.',
            'sections' => [
                [
                    'heading' => '1. Data We Collect & Lawful Basis',
                    'body' => 'We collect only the minimum data required to deliver real-time fuel price intelligence and fleet analytics: account identity (name, email), optional foreground GPS coordinates when searching nearby stations, refuel logs, and uploaded price board photos (stripped of EXIF/GPS metadata server-side). Processing relies on your explicit opt-in consent and contract performance.',
                ],
                [
                    'heading' => '2. Your Rights Under RA 10173',
                    'body' => 'You have the right to be informed, to access, to object, to rectify, to data portability, and to erasure/blocking. You may execute immediate self-serve PII anonymization and account deletion anytime from your Account Settings or via DELETE /api/v1/me.',
                ],
                [
                    'heading' => '3. Data Protection Officer (DPO) Contact',
                    'body' => 'Data Protection Officer — USIntellix / iKarga Philippines. Email: dpo@ikarga.ph | Compliance Portal: https://ikarga.ph/legal/privacy | NPC 72-Hour Breach Notification Desk: security@ikarga.ph.',
                ],
                [
                    'heading' => '4. Retention, Security & Encryption',
                    'body' => 'All credentials use Argon2id hashing, traffic is encrypted via TLS 1.3 with HSTS, and database backups are encrypted off-site with RPO <= 1 hour and RTO <= 4 hours. Core financial and audit records use soft deletes with PII cryptographic erasure upon account deletion.',
                ],
            ],
        ]);
    }

    public function terms(): View
    {
        return view('legal.document', [
            'slug' => 'terms',
            'title' => 'Terms of Service',
            'effectiveDate' => 'December 15, 2026',
            'summary' => 'Terms governing driver, station partner, fleet operator, and institutional pilot use of iKarga (Powered by USIntellix).',
            'sections' => [
                [
                    'heading' => '1. Service Scope & Fuel Price Transparency',
                    'body' => 'iKarga aggregates Tier 1 partner-verified pump prices, Tier 2 crowdsourced/OCR submissions, Tier 3 Google Places data, and Tier 4 DOE weekly baselines. Prices are labeled with their source and freshness timestamp; actual pump prices at the forecourt remain governed by the fuel retailer.',
                ],
                [
                    'heading' => '2. Acceptable Use & Anti-Abuse',
                    'body' => 'Users must submit truthful price reports and receipts. Automated scraping, deliberate price spoofing, or attempts to bypass tenant isolation or MFA controls result in immediate account suspension and token revocation.',
                ],
                [
                    'heading' => '3. B2B Fleet & Institutional Pilot Accounts',
                    'body' => 'Fleet managers, pilot viewers, and super administrators must maintain confirmed Multi-Factor Authentication (2FA) and are responsible for managing authorized drivers within their assigned fleet_id scope.',
                ],
            ],
        ]);
    }

    public function refund(): View
    {
        return view('legal.document', [
            'slug' => 'refund',
            'title' => 'Refund & Cancellation Policy',
            'effectiveDate' => 'December 15, 2026',
            'summary' => 'Transparent billing, cancellation, and refund terms for iKarga B2B Fleet SaaS subscriptions and Station Partner plans.',
            'sections' => [
                [
                    'heading' => '1. Free Driver Mobile App',
                    'body' => 'The iKarga Driver Mobile App is free for PUV drivers, commuters, and logistics drivers. No payment card is required for personal fuel price discovery or savings tracking.',
                ],
                [
                    'heading' => '2. B2B Fleet & Station Partner Subscriptions',
                    'body' => 'Paid fleet and partner subscriptions may be canceled at any time prior to the next billing cycle. New paid subscribers are eligible for a full refund within 14 calendar days of initial activation if fewer than 50 fleet audit exports or allowance disbursements have been processed.',
                ],
                [
                    'heading' => '3. Refund Processing',
                    'body' => 'Submit refund requests to billing@ikarga.ph with your Fleet Code and invoice reference. Approved refunds are returned to the original payment method within 7 to 10 business days.',
                ],
            ],
        ]);
    }

    public function cookies(): View
    {
        return view('legal.document', [
            'slug' => 'cookies',
            'title' => 'Cookie Policy',
            'effectiveDate' => 'December 15, 2026',
            'summary' => 'Details of strictly necessary, preference, and optional analytics cookies used across iKarga web portals.',
            'sections' => [
                [
                    'heading' => '1. Strictly Necessary Cookies',
                    'body' => 'We use HttpOnly, Secure, SameSite=Lax session and CSRF cookies (ikarga_session, XSRF-TOKEN) required for authentication, Sanctum SPA sessions, and MFA security. These cannot be disabled while signed in.',
                ],
                [
                    'heading' => '2. Preference Storage',
                    'body' => 'Local browser storage stores your selected Light/Dark theme (ikarga-theme) and your cookie consent choice (ikarga-cookie-consent).',
                ],
                [
                    'heading' => '3. Optional Analytics Cookies',
                    'body' => 'Non-essential analytics cookies are never enabled unless you explicitly click Accept Optional Analytics on the cookie consent banner. You may change or withdraw consent at any time.',
                ],
            ],
        ]);
    }
}
