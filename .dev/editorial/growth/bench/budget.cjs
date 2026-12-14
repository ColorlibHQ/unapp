/** Check only the four cold mobile runs of the packaged default page. */
const assert = require('node:assert/strict');
const fs = require('node:fs');
const { results, formFactor, gzip } = JSON.parse(fs.readFileSync(process.argv[2] || 'bench.json', 'utf8'));
assert.equal(typeof gzip, 'boolean');
assert.equal(formFactor, 'mobile');
assert.deepEqual(results.map((row) => row.round), [1, 2, 3, 4]);
for (const row of results) {
	assert.equal(row.slot, 'unapp');
	assert.equal(row.version, results[0].version);
	assert.equal(row.wordpress, results[0].wordpress);
	assert.deepEqual(row.failed, []);
	assert.deepEqual(row.external, []);
	assert.deepEqual(row.fonts, ['poppins-600-latin.woff2']);
	for (const key of ['requests', 'bytes', 'cls', 'score', 'lcp', 'fcp', 'tbt']) {
		assert.ok(Number.isFinite(row[key]) && row[key] >= 0, 'Invalid metric ' + key);
	}
	const emoji = row.emojiFallback || [];
	assert.ok(Array.isArray(emoji) && emoji.length <= 1, 'Duplicate WordPress emoji fallback');
	const fallbackBytes = emoji[0] ?? 0;
	assert.ok(Number.isInteger(fallbackBytes) && fallbackBytes >= 0 && fallbackBytes <= (gzip ? 6500 : 24000));
	if (emoji.length) console.log('WordPress emoji fallback included in totals', fallbackBytes, 'bytes');
	assert.ok(row.requests > 0 && row.requests <= 7 + emoji.length, row.requests + ' HTTP requests');
	assert.ok(row.bytes > 0 && row.bytes <= (gzip ? 65000 : 165000 + fallbackBytes), row.bytes + ' transferred bytes');
	assert.ok(row.fcp > 0 && row.lcp >= row.fcp, 'Missing or inconsistent paint times');
	assert.ok(row.cls <= 0.05, 'Layout shift ' + row.cls);
}
const limits = gzip
	? { lcp: 1450, fcp: 1350, tbt: 100, score: 98 }
	: { lcp: 2000, fcp: 1850, tbt: 100, score: 97 };
for (const [key, limit] of Object.entries(limits)) {
	const values = results.map((row) => row[key]).sort((a, b) => a - b);
	const median = (values[1] + values[2]) / 2;
	console.log(key, median);
	assert.ok(key === 'score' ? median >= limit : median <= limit, key + ' outside budget ' + limit);
}
