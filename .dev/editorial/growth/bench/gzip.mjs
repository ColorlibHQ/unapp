/** Loopback-only compressed transport for the disposable WordPress fixture. */
import http from 'node:http';
import { gzipSync } from 'node:zlib';

export async function compressedServer(origin, address) {
	const url = new URL(address);
	const server = http.createServer(async (req, res) => {
		try {
			const target = new URL(req.url, origin);
			if (req.method !== 'GET' || target.origin !== new URL(origin).origin) {
				res.writeHead(400).end();
				return;
			}
			const response = await fetch(target, { redirect: 'manual', headers: { 'accept-encoding': 'identity' } });
			const type = response.headers.get('content-type') || 'application/octet-stream';
			const headers = { 'Content-Type': type };
			let body = Buffer.from(await response.arrayBuffer());
			if (/^(text\/|application\/(javascript|json))/.test(type)) {
				body = gzipSync(body.toString('utf8').replaceAll(origin, address));
				headers['Content-Encoding'] = 'gzip';
			}
			res.writeHead(response.status, headers).end(body);
		} catch (error) {
			console.error(error.message);
			res.writeHead(502).end();
		}
	});
	await new Promise((resolve, reject) => {
		server.once('error', reject);
		server.listen(Number(url.port), url.hostname, resolve);
	});
	return server;
}
