# DompetKu · Backend Milestone 2

**Pemrograman Web Dinamis 2026 · Tim BitByBit.** DompetKu mencatat pemasukan, pengeluaran, dan transfer antardompet pribadi. Paket ini berisi source REST API Laravel, migration PostgreSQL, dan koleksi Postman untuk mendemonstrasikan CRUD serta keamanan sisi server sesuai halaman 3 panduan proyek PWD.

## Jalankan di komputer tim

Siapkan PHP 8.3 atau lebih baru yang kompatibel dengan Laravel 13, Composer 2, dan PostgreSQL. Aktifkan ekstensi PHP `pdo_pgsql`, `mbstring`, `openssl`, dan `xml`. Jalankan perintah di terminal VS Code. Composer akan memeriksa kebutuhan ekstensi lain saat instalasi.

1. Ekstrak ZIP. Buka folder `DompetKu-M2`.
2. Di pgAdmin, buat **database PostgreSQL kosong** bernama `dompetku_m2`. Jika memakai terminal PostgreSQL, perintahnya `CREATE DATABASE dompetku_m2;`. Gunakan database lokal khusus proyek agar nama tabel tidak berbenturan.
3. Siapkan backend.

   ```sh
   cd backend
   composer install
   php -r "copy('.env.example', '.env');"
   php artisan key:generate
   ```

4. Buka `backend/.env`. Isi `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai PostgreSQL di komputermu. Contoh bawaan memakai database `dompetku_m2` di port 5432.
5. Buat tabel dan jalankan API.

   ```sh
   php artisan migrate
   php artisan route:list --path=api
   php artisan serve --host=127.0.0.1 --port=8000
   ```

6. Buka `http://127.0.0.1:8000/api/me`. Sebelum login, respons yang diharapkan adalah HTTP **401** dengan pesan **Silakan login.** Biarkan terminal server tetap terbuka saat menjalankan Postman.

Migration membuat lima tabel dan tiga view dari desain SQL tim. Akun dan transaksi uji dibuat oleh koleksi Postman. Simpan `composer.lock` yang dihasilkan instalasi pertama bersama source tim agar komputer berikutnya memakai versi dependensi yang sama.

## Coba alur lengkap lewat Postman

1. Di Postman Desktop pilih **Import**. Pilih kedua berkas JSON di folder `postman/`.
2. Pilih environment **DompetKu • Lokal**. Buka koleksi **DompetKu | M2 PWD 2026** lalu pilih **Run collection**. Jalankan folder 01 sampai 05 sesuai urutan.
3. Request pertama membuat identitas uji unik. Login mengisi token Bearer otomatis. Request berikutnya menyimpan ID dompet, kategori, transaksi, dan anggaran dari respons server ke environment lokal.
4. Periksa hasil assertion. Contoh alurnya mulai dari Rp100.000 di Tunai, pemasukan Rp30.000, dan pengeluaran yang dikoreksi menjadi Rp25.000. Setelah transfer Rp10.000 ke Bank, saldo Tunai seharusnya **Rp95.000**, saldo Bank **Rp10.000**, dan total **Rp105.000**. Anggaran Rp55.000 menyisakan **Rp30.000**.
5. Folder 04 memeriksa validasi serta akses antar-dua akun uji. Folder 05 menguji penghapusan, pengarsipan, dan pembatalan token setelah logout. Setiap run baru membuat dua akun uji baru.

### Menguji respons 500

Folder 06 memakai **instance API lokal kedua** dengan koneksi database yang sengaja diarahkan ke port kosong. Jika `faultBaseUrl` kosong, Postman melewati request itu. Untuk mendemonstrasikan respons 500, gunakan langkah berikut.

1. Biarkan server utama dan PostgreSQL menyala. Buka terminal baru di folder `backend`. Pastikan port 1 di loopback tidak menjalankan PostgreSQL. Jalankan satu perintah sesuai sistem operasi.

   **Windows PowerShell**

   ```powershell
   $env:DB_HOST = '127.0.0.1'
   $env:DB_PORT = '1'
   php -S 127.0.0.1:8001 -t public public/index.php
   ```

   **Linux atau macOS**

   ```sh
   DB_HOST=127.0.0.1 DB_PORT=1 php -S 127.0.0.1:8001 -t public public/index.php
   ```

2. Di environment Postman isi `faultBaseUrl` dengan `http://127.0.0.1:8001/api`. Jalankan **06 • Gangguan server lokal (5xx)**. Login uji membaca database dan memicu respons **500**. Assertion memeriksa pesan JSON generik. Untuk demonstrasi ini, gunakan konfigurasi lokal tanpa cache konfigurasi Laravel.
3. Selesai menguji, hentikan server kedua dengan Ctrl+C, tutup terminal itu, dan kosongkan `faultBaseUrl`. Server utama tetap dapat dipakai untuk demo biasa.

## Isi paket untuk tim

| Lokasi | Kegunaan |
| --- | --- |
| `backend/routes/api.php` | Daftar endpoint dan middleware JWT. |
| `backend/app/Http/Controllers/` | Akun, dompet, kategori, transaksi, anggaran, ringkasan, dan laporan bulanan. |
| `backend/app/Http/Middleware/` | Pemeriksaan JSON, autentikasi, dan transaksi database untuk operasi tulis. |
| `backend/app/Support/` | Validasi isian, token, pemeriksaan kepemilikan, dan saldo. |
| `backend/database/` | Migration beserta tabel dan view PostgreSQL. |
| `docs/API.md` | Kontrak request, respons, dan aturan bisnis. |
| `postman/` | Collection dengan assertion dan environment lokal kosong. |

Untuk penyerahan, tim dapat memasukkan folder `backend`, `docs`, dan `postman` ke repositori kelompok. Gunakan `.env.example` sebagai contoh konfigurasi. Simpan `.env` serta token hasil uji di komputer masing-masing. Frontend HTML/JS dari prototipe sebelumnya merupakan pekerjaan terpisah pada tahap integrasi M3.
