/** Run from an isolated benchmark directory containing switch.php and site/. */
import { execFileSync } from 'node:child_process';
import fs from 'node:fs';
import { compressedServer } from './gzip.mjs';
import { createHash } from 'node:crypto';
import { pathToFileURL } from 'node:url';
import { createRequire } from 'node:module';
const root = process.env.LIGHTHOUSE_ROOT || execFileSync('npm', ['root', '-g'], { encoding: 'utf8' }).trim() + '/lighthouse/';
const { default: lighthouse } = await import(pathToFileURL(root + 'core/index.js'));
const { launch } = await import(pathToFileURL(createRequire(root + 'package.json').resolve('chrome-launcher')));
const origin = 'http://127.0.0.1:18864/';
const gzip = process.argv.includes('--gzip');
const url = gzip ? 'http://127.0.0.1:18865/' : origin;
const comparePreview = process.argv.includes('--preview');
const slots = ['generatepress', 'unapp', 'astra', 'kadence'];
if (comparePreview) slots.push('preview');
const themes = process.argv.includes('--unapp') ? ['unapp'] : slots;
const rounds = comparePreview ? 5 : 4;
const installed = 'site/wp-content/themes/unapp';
const parked = 'released-unapp';
const hashes = {};
if (comparePreview) {
	if (!fs.existsSync('preview/unapp/style.css') || fs.existsSync(parked) || themes.length !== 5)
		throw Error('Expected separate public and preview copies of Unapp');
	for (const slot of slots)
		hashes[slot] = createHash('sha256')
			.update(fs.readFileSync('zips/' + slot + '.zip'))
			.digest('hex');
}
const chrome = await launch({ chromeFlags: ['--headless=new', '--disable-extensions', '--no-first-run'] });
const results = [];
let server;
try {
	if (gzip) server = await compressedServer(origin, url);
	for (let round = 0; round < rounds; round++) {
		for (let i = 0; i < themes.length; i++) {
			const slot = themes[(i + round) % themes.length];
			const theme = slot === 'preview' ? 'unapp' : slot;
			// Keep both builds at the canonical theme path, including asset URLs.
			if (slot === 'preview') fs.renameSync(installed, parked);
			try {
				if (slot === 'preview') fs.renameSync('preview/unapp', installed);
				const active = execFileSync('php', ['switch.php', theme], { encoding: 'utf8' });
				const { stylesheet, version, wordpress } = JSON.parse(active);
				if (stylesheet !== theme || !version || !wordpress) throw Error(active);
				for (let j = 0; j < 2; j++) {
					const s = await (await fetch(url)).text();
					if (
						!s.includes('/themes/' + theme + '/') ||
						(theme === 'unapp' &&
							!s.includes('/unapp/style.css?ver=' + version + "'") &&
							!s.includes('/unapp/style.css?ver=' + version + '"') &&
							!(s.includes('id="unapp-style-inline-css"') && s.includes('Version: ' + version + '\n'))) ||
						!s.includes('studio-icon.png') ||
						!s.includes('Project dashboard') ||
						!s.includes('Book a consultation')
					)
						throw Error(theme + ' missing content ' + s.slice(0, 200));
					fs.writeFileSync(slot + (gzip ? '-gzip.html' : '.html'), s);
				}
				const { lhr } = await lighthouse(url, {
					port: chrome.port,
					onlyCategories: ['performance'],
					logLevel: 'error',
					output: 'json',
				});
				if (lhr.runtimeError) throw Error(lhr.runtimeError.message);
				const a = lhr.audits,
					requests = a['network-requests'].details.items;
				const network = requests.filter((r) => r.url.startsWith('http'));
				if (
					network.some((r) => r.statusCode !== 200 || r.url.includes('/favicon.ico') || !r.url.startsWith(url)) ||
					(gzip && !network.some((r) => r.url === url && r.transferSize < r.resourceSize)) ||
					!network.some((r) => r.url.endsWith('/sample.avif'))
				)
					throw Error('Failed fixture or unexpected redirect: ' + theme);
				const value = (k) => a[k].numericValue;
				const row = {
					theme,
					slot,
					version,
					wordpress,
					round: round + 1,
					score: Math.round(100 * lhr.categories.performance.score),
					lcp: value('largest-contentful-paint'),
					fcp: value('first-contentful-paint'),
					cls: value('cumulative-layout-shift'),
					tbt: value('total-blocking-time'),
					bytes: value('total-byte-weight'),
					requests: network.length,
					// WordPress loads this polyfill only when the OS lacks emoji support.
					// Keep it in both totals and identify it for the CI budget.
					emojiFallback: network
						.filter((r) => new URL(r.url).pathname === '/wp-includes/js/wp-emoji-release.min.js')
						.map((r) => r.transferSize),
					fonts: network.filter((r) => r.url.includes('.woff2')).map((r) => r.url.split('/').pop()),
					stylesheets: network.filter((r) => r.resourceType === 'Stylesheet').length,
					external: requests
						.filter((r) => r.url.startsWith('http') && !r.url.startsWith(url))
						.map((r) => new URL(r.url).host),
					failed: requests.filter((r) => r.statusCode >= 400).map((r) => r.url),
				};
				results.push(row);
				console.log(JSON.stringify(row));
				fs.writeFileSync(
					gzip ? 'bench-gzip.json' : 'bench.json',
					JSON.stringify(
						{
							gzip,
							hashes,
							lighthouse: lhr.lighthouseVersion,
							chrome: lhr.userAgent,
							formFactor: lhr.configSettings.formFactor,
							throttling: lhr.configSettings.throttling,
							results,
						},
						null,
						2,
					) + '\n',
				);
			} finally {
				if (slot === 'preview') {
					if (fs.existsSync(installed)) fs.renameSync(installed, 'preview/unapp');
					fs.renameSync(parked, installed);
				}
			}
		}
	}
} finally {
	server?.close();
	await chrome.kill();
}
