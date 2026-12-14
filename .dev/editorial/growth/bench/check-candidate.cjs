/** Run in the disposable benchmark folder with the packaged Unapp candidate active. */
const { chromium } = require(process.env.PLAYWRIGHT_MODULE || 'playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const { execFileSync } = require('node:child_process');
(async () => {
	const browser = await chromium.launch({ executablePath: process.env.CHROME_PATH, headless: true });
	try {
		const page = await browser.newPage();
		const errors = [];
		page.on('pageerror', (err) => errors.push(err.message));
		page.on('response', (res) => {
			if (res.status() >= 400) errors.push(res.url());
		});
		const root = 'http://127.0.0.1:18864/';
		for (const width of [320, 390, 768, 1280]) {
			await page.setViewportSize({ width, height: 844 });
			await page.goto(root, { waitUntil: 'networkidle' });
			await page.evaluate(() => document.fonts.ready);
			assert.equal(await page.locator('h1').count(), 1);
			assert.equal(
				await page.locator('.wp-block-button__link').getAttribute('href'),
				'mailto:test@example.org',
			);
			assert.equal(await page.locator('link[rel="preload"][as=font]').count(), 1);
			for (const file of ['starter', 'pattern-layouts', 'pricing-toggle', 'search', 'image-styles', 'button-styles']) {
				assert.equal(await page.locator(`[id^="unapp-${file}-"]`).count(), 0, 'Unused CSS: ' + file);
			}
			assert.equal(
				await page
					.locator(
						'[id^="unapp-gallery-"],[id^="unapp-social-links-"],[id^="unapp-accordion-"],[id^="unapp-post-template-"],[id^="unapp-query-pagination-"],[id^="unapp-post-featured-image-"]',
					)
					.count(),
				0,
			);
			assert.equal(await page.locator('header a[href="#"]').count(), 0);
			assert.equal(await page.evaluate(() => document.documentElement.scrollWidth > innerWidth), false);
			assert.deepEqual(
				await page.evaluate(() =>
					performance
						.getEntriesByType('resource')
						.filter((r) => r.name.includes('woff2'))
						.map((r) => r.name.split('/').pop()),
				),
				['poppins-600-latin.woff2'],
			);
			await page.screenshot({ path: 'candidate-' + width + '.png', fullPage: true });
			const header = page.locator('header');
			assert.equal(await page.locator('#unapp-simple-navigation-js').count(), 1);
			assert.equal(await page.locator('script[src*="/script-modules/"]').count(), 0);
			const menu = header.locator('.wp-block-navigation__responsive-container-open');
			if (width < 1000) {
				assert.equal(await menu.getAttribute('aria-label'), 'Open menu');
				const dialog = header.getByRole('dialog', { name: 'Main menu' });
				const close = dialog.getByRole('button', { name: 'Close menu' });
				const link = dialog.getByRole('link');
				const focused = (target) => target.evaluate((button) => button === document.activeElement);
				await menu.focus();
				await page.keyboard.press('Enter');
				await dialog.waitFor({ timeout: 3000 });
				assert.equal(await menu.getAttribute('aria-expanded'), 'true');
				assert.ok(await focused(close));
				assert.equal(await link.getAttribute('href'), root);
				assert.ok(await link.evaluate((a) => {
					const box = a.getBoundingClientRect();
					return box.left >= 0 && box.right <= innerWidth && box.height >= 44 && a.scrollWidth <= a.clientWidth;
				}), 'Mobile link fits and remains tappable');
				await page.keyboard.press('Shift+Tab');
				assert.ok(await focused(link));
				await page.keyboard.press('Tab');
				assert.ok(await focused(close));
				await close.click({ timeout: 3000 });
				assert.ok(await focused(menu));
				await menu.click({ timeout: 3000 });
				await page.keyboard.press('Escape');
				assert.ok(await focused(menu), 'Escape returns focus');
				assert.equal(await menu.getAttribute('aria-expanded'), 'false');
				await menu.click();
				await link.evaluate((a) => { a.href = '#menu-test'; });
				await link.click();
				assert.equal(new URL(page.url()).hash, '#menu-test');
				assert.equal(await header.locator('dialog').count(), 0);
				await menu.click({ timeout: 3000 });
				await page.setViewportSize({ width: 1280, height: 844 });
				await dialog.waitFor({ state: 'detached', timeout: 3000 });
				assert.ok(await header.locator('nav a').first().isVisible());
				assert.equal(await page.locator('html.has-modal-open').count(), 0);
			} else assert.equal(await menu.isVisible(), false);
			console.log('passed menu, viewport, font, action', width);
		}
		const fallback = await browser.newPage({ viewport: { width: 320, height: 680 } });
		fallback.on('pageerror', (err) => errors.push(err.message));
		await fallback.addInitScript(() => { HTMLDialogElement.prototype.showModal = undefined; });
		await fallback.goto(root, { waitUntil: 'networkidle' });
		const opener = fallback.getByRole('button', { name: 'Open menu' });
		await opener.click({ timeout: 3000 });
		await fallback.locator('header .is-menu-open a').waitFor({ timeout: 3000 });
		await fallback.keyboard.press('Escape');
		assert.ok(await opener.evaluate((button) => button === document.activeElement));
		await fallback.close();
		console.log('passed mobile menu without showModal');
		// Confirm that an actual WordPress page hierarchy retains the core controller.
		const nested = execFileSync('php', ['menu-fixture.php'], { encoding: 'utf8' });
		await page.route(root, (route) => route.fulfill({ contentType: 'text/html', body: nested }));
		await page.setViewportSize({ width: 390, height: 844 });
		await page.goto(root, { waitUntil: 'networkidle' });
		assert.equal(await page.locator('#unapp-simple-navigation-js').count(), 0);
		assert.equal(await page.locator('script[id="@wordpress/block-library/navigation/view-js-module"]').count(), 1);
		const header = page.locator('header');
		const toggle = header.getByRole('button', { name: 'Open menu' });
		await toggle.click({ timeout: 3000 });
		await header.getByRole('link', { name: 'Studio projects' }).waitFor({ timeout: 3000 });
		await page.keyboard.press('Escape');
		await header.locator('.is-menu-open').waitFor({ state: 'hidden', timeout: 3000 });
		assert.ok(await toggle.evaluate((button) => button === document.activeElement));
		console.log('passed nested menu using core navigation');
		assert.deepEqual(errors, []);
		let n = 0;
		for (const f of [
			'style.css',
			...fs
				.readdirSync('site/wp-content/themes/unapp/assets/css')
				.filter((x) => x.endsWith('.css'))
				.map((x) => 'assets/css/' + x),
		]) {
			const sources = [process.argv[2], 'site/wp-content/themes/unapp'].map((p) =>
				fs.readFileSync(path.join(p, f), 'utf8'),
			);
			const [a, b] = await page.evaluate(
				(sources) =>
					sources.map((s) => {
						const sheet = new CSSStyleSheet();
						sheet.replaceSync(s);
						return [...sheet.cssRules].map((r) => r.cssText.replace(/\s+/g, ' '));
					}),
				sources,
			);
			assert.deepEqual(a, b, f);
			++n;
		}
		console.log(n, 'CSS files match via CSSOM');
	} finally {
		await browser.close();
	}
})().catch((err) => {
	console.error(err);
	process.exitCode = 1;
});
