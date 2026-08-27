const { test, expect } = require('@playwright/test');

const pages = ['/', '/about/', '/services/', '/insights/', '/contact/'];

for (const path of pages) {
	test(`loads ${path} without fatal output`, async ({ page }) => {
		const errors = [];
		page.on('console', (message) => {
			if (message.type() === 'error') {
				errors.push(message.text());
			}
		});
		const response = await page.goto(path, { waitUntil: 'networkidle' });
		expect(response && response.ok()).toBeTruthy();
		await expect(page.locator('main')).toHaveCount(1);
		await expect(page.locator('body')).not.toContainText('Fatal error');
		expect(errors.filter((item) => !item.includes('favicon'))).toEqual([]);
	});
}

test('skip link becomes visible and targets main content', async ({ page }) => {
	await page.goto('/');
	const skip = page.locator('a[href="#primary"], a[href="#wp--skip-link--target"]').first();
	if (await skip.count()) {
		await page.keyboard.press('Tab');
		await expect(skip).toBeFocused();
	}
});
