// Server statis lokal; bukan backend API atau koneksi ke SQL.
import { createServer } from 'node:http';
import { readFile } from 'node:fs/promises';
import { fileURLToPath } from 'node:url';

const port = Number(process.env.PORT || 3000);
if (!Number.isInteger(port) || port < 1 || port > 65535) {
  console.error('PORT harus berupa angka 1 sampai 65535.');
  process.exit(1);
}
const routes = new Map([
  ['/', ['index.html', 'text/html; charset=utf-8']],
  ['/index.html', ['index.html', 'text/html; charset=utf-8']],
  ['/assets/styles.css', ['assets/styles.css', 'text/css; charset=utf-8']],
  ['/assets/data.js', ['assets/data.js', 'text/javascript; charset=utf-8']],
  ['/assets/app.js', ['assets/app.js', 'text/javascript; charset=utf-8']],
]);
const server = createServer(async (req, res) => {
  if (!['GET', 'HEAD'].includes(req.method)) {
    res.writeHead(405, { Allow: 'GET, HEAD' }); res.end('Metode tidak didukung.'); return;
  }
  let pathname;
  try { pathname = new URL(req.url, 'http://localhost').pathname; }
  catch { res.writeHead(400); res.end('Alamat tidak valid.'); return; }
  const entry = routes.get(pathname);
  if (!entry) { res.writeHead(404); res.end('File tidak ditemukan.'); return; }
  try {
    const bytes = await readFile(fileURLToPath(new URL(entry[0], import.meta.url)));
    res.writeHead(200, { 'Content-Type': entry[1], 'X-Content-Type-Options': 'nosniff', 'Cache-Control': 'no-store' });
    res.end(req.method === 'HEAD' ? undefined : bytes);
  } catch { res.writeHead(500); res.end('File aplikasi tidak dapat dibaca.'); }
});
server.on('error', error => {
  if (error.code === 'EADDRINUSE') console.error('Port sudah dipakai. Tutup proses di port 3000 atau atur PORT lain.');
  else console.error('Server tidak dapat dimulai:', error.message);
  process.exitCode = 1;
});
server.listen(port, '127.0.0.1', () => console.log(`DompetKu berjalan di http://localhost:${port}\nTekan Ctrl+C untuk berhenti.`));
