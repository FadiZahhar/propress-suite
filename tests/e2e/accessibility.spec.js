const { test, expect } = require('@playwright/test');
const AxeBuilder = require('@axe-core/playwright').default;

test('homepage has no serious or critical automated violations', async ({ page }) => {
	await page.goto('/', { waitUntil: 'networkidle' });
	const results = await new AxeBuilder({ page }).analyze();
	const blocking = results.violations.filter((violation) => ['serious', 'critical'].includes(violation.impact));
	expect(blocking).toEqual([]);
});
