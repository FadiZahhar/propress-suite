const { test, expect } = require('@playwright/test');

test('site editor loads for an authenticated administrator', async ({ page }) => {
	await page.goto('/wp-login.php');
	await page.locator('#user_login').fill(process.env.WP_ADMIN_USER || 'admin');
	await page.locator('#user_pass').fill(process.env.WP_ADMIN_PASSWORD || 'password');
	await page.locator('#wp-submit').click();
	await page.goto('/wp-admin/site-editor.php');
	await expect(page.locator('body')).not.toContainText('There has been a critical error');
});
