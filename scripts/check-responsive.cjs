const assert = require('node:assert/strict');
const { chromium } = require('playwright');

async function checkLayout(browser, url, width) {
	const desktop = width >= 992;
	const page = await browser.newPage({
		viewport: { width, height: 900 },
		isMobile: !desktop,
		hasTouch: !desktop,
	});

	try {
		await page.goto(url);
		assert.equal(await page.evaluate(() => document.documentElement.clientWidth), width);
		assert.equal(await page.evaluate(() => document.documentElement.scrollWidth), width);

		const navigation = await page.locator('#sidebar').boundingBox();
		const submenuLink = await page.getByRole('link', { name: 'MVV Unterseite' }).boundingBox();
		const content = await page.locator('#content').boundingBox();
		const pictures = await page.locator('#side_pictures').boundingBox();
		const footer = await page.locator('#footer').boundingBox();
		const mobileHeader = page.locator('#mobile-header');
		assert.ok(submenuLink);
		assert.ok(await page.locator('#side_pictures img').isVisible());
		assert.ok(footer.y >= pictures.y + pictures.height);
		const iframe = await page.locator('#content iframe').boundingBox();
		assert.ok(iframe.x >= content.x && iframe.x + iframe.width <= content.x + content.width);

		if (desktop) {
			assert.ok(navigation.x < content.x && content.x < pictures.x);
			assert.equal(footer.width, 992);
			assert.ok(await mobileHeader.isHidden());
			return;
		}

		assert.ok(await mobileHeader.getByText('Musikverein Vilsingen e.V.').isVisible());
		const foundingYear = mobileHeader.getByText('Gegründet 1909');
		assert.ok(await foundingYear.isVisible());
		assert.ok(await foundingYear.evaluate(element => parseFloat(getComputedStyle(element).fontSize)) >= 16);
		assert.ok(submenuLink.height >= 44);
		assert.ok(content.y + content.height <= pictures.y);
		if (width <= 600) {
			assert.ok(navigation.y + navigation.height <= content.y);
		}

		for (const selector of ['#content img', '#content textarea', '#content table']) {
			const element = await page.locator(selector).boundingBox();
			assert.ok(element.x >= content.x && element.x + element.width <= content.x + content.width, selector);
		}
		assert.equal(await page.locator('#content textarea').evaluate(element => getComputedStyle(element).fontSize), '16px');
		if (width === 375) {
			await page.getByRole('link', { name: 'MVV Unterseite' }).tap();
			await page.getByRole('heading', { name: 'MVV Unterseite' }).waitFor({ state: 'visible' });
		}
	} finally {
		await page.close();
	}
}

async function checkCalendar(browser, url) {
	const page = await browser.newPage({ viewport: { width: 1280, height: 900 } });
	try {
		await page.goto(url);
		assert.ok(await page.locator('#side_pictures').isHidden());
		const calendar = await page.locator('#content iframe').boundingBox();
		const content = await page.locator('#content').boundingBox();
		assert.ok(calendar.width >= 700 && calendar.x + calendar.width <= content.x + content.width);
	} finally {
		await page.close();
	}
}

async function main() {
	const browser = await chromium.launch();
	try {
		for (const width of [320, 375, 768, 991, 992, 1280]) {
			await checkLayout(browser, process.argv[2], width);
			console.log(`Responsive layout: ${width}px`);
		}
		await checkCalendar(browser, process.argv[3]);
		console.log('Calendar retains its full width on desktop');
	} finally {
		await browser.close();
	}
}

main().catch(error => {
	console.error(error);
	process.exitCode = 1;
});
