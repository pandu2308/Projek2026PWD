# DompetKu untuk VS Code

Contoh frontend pengelola keuangan pribadi milik Pandu Pradana Putra (2400018246).
Paket ini menggunakan HTML, CSS, dan JavaScript biasa sehingga dapat dicoba tanpa proses build.

## Menjalankan dari VS Code

1. Ekstrak `DompetKu_VSCode.zip` terlebih dahulu.
2. Di VS Code, pilih **File > Open Folder** lalu buka folder `DompetKu_VSCode`.
3. Jika Node.js tersedia, buka **Terminal > New Terminal** pada folder tersebut.
4. Jalankan:

```sh
npm start
```

5. Buka **http://localhost:3000** di browser. Tekan Ctrl+C pada terminal untuk menghentikan server.

Tidak perlu menjalankan `npm install` karena paket tidak memakai dependensi npm.
Perintah `npm run check` memeriksa sintaks JavaScript.

### Cara tanpa Node.js

Klik dua kali `index.html` dari File Explorer untuk membukanya di browser modern.
Untuk penyimpanan lokal yang lebih konsisten selama pengembangan, gunakan cara `npm start` di atas.
Jika browser menolak penyimpanan lokal, aplikasi tetap berjalan untuk sesi halaman saat itu dan menampilkan pesan.

## Isi paket

| File | Fungsi |
| --- | --- |
| `index.html` | Struktur halaman dan formulir. |
| `assets/styles.css` | Tema terang/gelap dan tata letak responsif. |
| `assets/data.js` | Data contoh tiga dompet, sembilan kategori, empat belas transaksi, dan enam anggaran. |
| `assets/app.js` | Navigasi, validasi, perhitungan saldo, anggaran, dan penyimpanan lokal. |
| `server.mjs` | Server statis lokal tanpa dependensi tambahan. |
| `package.json` | Perintah menjalankan dan memeriksa JavaScript. |
| `database/Contoh_Database_DompetKu.sql` | Contoh skema dan data PostgreSQL. |
| `docs/Rancangan_Lengkap_DompetKu_Pandu.docx` | Rancangan fitur, database, API, dan pengembangan berikutnya. |

## Yang bisa dicoba

- Menu Ringkasan, Transaksi, Anggaran, dan Dompet.
- Tambah pemasukan, pengeluaran, dan transfer antar dompet.
- Filter jenis transaksi.
- Saldo dan realisasi anggaran berubah setelah transaksi disimpan.
- Transfer mengurangi dompet asal dan menambah dompet tujuan tanpa mengubah total saldo.
- Data tambahan tersimpan di `localStorage` browser dan muncul lagi setelah refresh.
- Tombol **Reset data contoh** mengembalikan empat belas transaksi awal setelah konfirmasi.

Periode demo adalah **November 2026**, sehingga formulir menerima tanggal 1 sampai 30 November 2026.
Nominal pada demo memakai rupiah bulat. Dompet serta kategori sudah disiapkan sebagai data contoh.

## Pemeriksaan awal

| Nilai | Hasil pada data awal |
| --- | ---: |
| Saldo awal seluruh dompet | Rp750.000 |
| Pemasukan | Rp2.900.000 |
| Pengeluaran | Rp1.000.000 |
| Saldo seluruh dompet | Rp2.650.000 |
| Tunai | Rp653.000 |
| Bank | Rp1.700.000 |
| E-wallet | Rp297.000 |

Contoh uji: masukkan pengeluaran Makan Rp10.000 dari Tunai. Total saldo menjadi Rp2.640.000,
saldo Tunai Rp643.000, dan total pengeluaran Rp1.010.000. Transfer berikutnya Rp20.000 dari
Tunai ke E-wallet mempertahankan total saldo Rp2.640.000.

## Penyimpanan data

Data tersimpan pada browser dan origin yang sedang dipakai. Membuka lewat `file://`,
`http://localhost:3000`, atau port lain dapat menampilkan penyimpanan yang berbeda.
Menghapus data situs di browser juga menghapus catatan lokal pada versi ini.

## Hubungan dengan rancangan lengkap

Paket ini adalah prototipe frontend lokal. Rancangan Laravel, Next.js, registrasi/login,
API, CRUD dompet/kategori, ubah/hapus transaksi, serta laporan lengkap di dokumen Word
menjadi acuan pengembangan berikutnya dan belum menjadi kode backend dalam ZIP ini.

`server.mjs` hanya menyajikan file frontend. Aplikasi tidak terhubung ke Supabase atau database PostgreSQL.
File SQL merupakan contoh tersendiri untuk database uji dan belum dieksekusi pada server database.
Jalankan SQL sekali pada database uji bila ingin memeriksa skemanya; skema baru bernama `dompetku_demo`.
SQL sengaja tidak berisi password atau kredensial database. Akun contoh SQL nonaktif dan tanpa password.

## Jika tidak berjalan

- Pastikan ZIP sudah diekstrak, lalu jalankan perintah dari folder yang memiliki `package.json`.
- Jika `npm` atau `node` tidak dikenal, gunakan cara membuka `index.html` langsung atau pasang Node.js dari situs resminya.
- Jika port 3000 sedang dipakai, hentikan server sebelumnya. Di PowerShell dapat menggunakan `$env:PORT=3001; npm start`, lalu buka `http://localhost:3001`.
- Jika tampilan data contoh berubah karena percobaan, gunakan **Reset data contoh**.
