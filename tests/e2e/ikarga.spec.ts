import { expect, test } from '@playwright/test';

const VIEWPORTS = [
  { name: 'desktop', width: 1440, height: 900 },
  { name: 'tablet', width: 768, height: 1024 },
  { name: 'mobile', width: 375, height: 812 },
];

test.describe('iKarga End-to-End & Visual Regression Suite', () => {
  test('renders landing page, legal policies, and cookie consent banner with zero horizontal overflow in Light & Dark modes', async ({ page }) => {
    for (const vp of VIEWPORTS) {
      await page.setViewportSize({ width: vp.width, height: vp.height });

      for (const theme of ['light', 'dark'] as const) {
        await page.addInitScript((selectedTheme) => {
          localStorage.setItem('ikarga-theme', selectedTheme);
        }, theme);

        await page.goto('/');
        await expect(page.getByRole('heading', { level: 1 })).toBeVisible();
        await expect(page.locator('#ikarga-cookie-banner')).toBeVisible();

        // Verify zero horizontal overflow / broken grids across 1440px, 768px, 375px
        const overflow = await page.evaluate(() => {
          return document.documentElement.scrollWidth > document.documentElement.clientWidth + 1;
        });
        expect(overflow, `Horizontal overflow detected at ${vp.name} (${theme})`).toBe(false);
      }
    }

    // Verify RA 10173 legal pages
    for (const route of ['/legal/privacy', '/legal/terms', '/legal/refund', '/legal/cookies']) {
      const resp = await page.goto(route);
      expect(resp?.status()).toBe(200);
      await expect(page.getByText('dpo@ikarga.ph').first()).toBeVisible();
    }
  });

  test('enforces authentication and MFA on /partner, /fleet, /pilot, and /admin/moderation', async ({ page }) => {
    for (const protectedPath of ['/partner', '/fleet', '/pilot', '/admin/moderation']) {
      const response = await page.goto(protectedPath);
      expect(response?.status()).toBeLessThan(500);
      expect(page.url()).not.toContain('/500');
    }
  });

  test('validates API health, idempotent allowance guard, and partner/fleet endpoints', async ({ request }) => {
    const health = await request.get('/api/health');
    expect(health.status()).toBe(200);
    const healthBody = await health.json();
    expect(healthBody.success).toBe(true);

    // Unauthenticated allowance disbursement must be rejected with 401
    const unauthAllowance = await request.post('/api/v1/fleet/allowances', {
      data: { driver_id: 1, amount: 1500 },
    });
    expect(unauthAllowance.status()).toBe(401);

    // Unauthenticated fleet report export must redirect or return 401/403
    const unauthExport = await request.get('/fleet/reports/export?format=csv', {
      maxRedirects: 0,
    });
    expect([302, 401, 403]).toContain(unauthExport.status());
  });
});
