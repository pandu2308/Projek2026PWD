# DompetKu · Milestone 2

**Backend API dan keamanan sisi server** · Tim BitByBit · Pemrograman Web Dinamis 2026

DompetKu mencatat pemasukan, pengeluaran dan transfer antardompet. Pengguna dapat menetapkan anggaran bulanan per kategori, melihat sisa anggaran dan memeriksa arus kas. Laravel menangani 28 rute API dan PostgreSQL menyimpan data keuangan setiap akun.

[Daftar rute](backend/routes/api.php) · [Kontrak API](docs/API.md) · [Koleksi Postman](postman/DompetKu-M2.postman_collection.json) · [Environment lokal](postman/DompetKu-Lokal.postman_environment.json)

## Hasil pengujian

**[Buka laporan M2 dan 22 gambar bukti pengujian](pengujian_postman/README.md)**

Pada 14 Desember 2026, Postman menjalankan 69 permintaan dalam satu iterasi di Windows. Seluruh 202 pemeriksaan lulus. Skenario mencakup CRUD, validasi data, pembatasan akses antar akun, pencabutan JWT dan penanganan kesalahan 4xx serta 5xx.

[![Ringkasan Postman dengan 202 pemeriksaan lulus](pengujian_postman/01-ringkasan-postman.png)](pengujian_postman/README.md)

*Hasil Postman Runner pada 14 Desember 2026. Durasi 1 menit 14 detik, tanpa pemeriksaan gagal atau dilewati.*

## Implementasi

| Kebutuhan | Perilaku yang diperiksa | Kode dan dokumentasi |
| --- | --- | --- |
| Operasi CRUD | Pengguna membuat, membaca, mengubah dan menghapus atau mengarsipkan data miliknya. | [Controller](backend/app/Http/Controllers/) dan [skema PostgreSQL](backend/database/sql/dompetku.sql) |
| Autentikasi JWT | Registrasi dan login terbuka. Sebanyak 26 rute lain memerlukan token. Logout dan perubahan kata sandi membatalkan token lama. | [AuthController](backend/app/Http/Controllers/AuthController.php), [Tokens](backend/app/Support/Tokens.php) dan [JwtSession](backend/app/Http/Middleware/JwtSession.php) |
| Validasi dan kepemilikan | Server memeriksa bentuk JSON dan isian. Kueri menggunakan parameter dan membatasi data sesuai pemilik. | [Input](backend/app/Support/Input.php), [Ledger](backend/app/Support/Ledger.php) dan [keamanan](docs/Keamanan.md) |
| Penanganan kesalahan | API mengirim pesan JSON untuk kesalahan 4xx dan 5xx. Skenario 500 berjalan di server uji kedua. | [Respons API](backend/bootstrap/app.php) dan [69 skenario pengujian](docs/Daftar-permintaan.md) |

## Menjalankan aplikasi lokal

Siapkan PHP 8.4.1 atau versi 8.x yang lebih baru, Composer 2 dan PostgreSQL. Aktifkan ekstensi `pdo_pgsql`, `mbstring`, `openssl`, `fileinfo`, `dom`, `xml` dan `tokenizer`. Gunakan direktori kerja di luar direktori publik web.

### Windows

Buka PowerShell di folder `Milestone 2`. Pasang dependensi sesuai `composer.lock` dan salin templat konfigurasi jika belum ada.

```powershell
composer install --working-dir=backend --prefer-dist
if (!(Test-Path koneksi.ini)) { Copy-Item koneksi.example.ini koneksi.ini }
```

Sesuaikan `koneksi.ini` dengan nama database uji, akun PostgreSQL dan port lokal. Jalankan `.\JALANKAN.bat` dan masukkan kata sandi di terminal. Peluncur meminta konfirmasi jika database belum ada dan menjalankan migrasi pada database kosong. Buka [halaman uji lokal](http://127.0.0.1:8000/).

<details>
<summary>Instalasi manual dengan Bash dan berkas .env</summary>

Buat database uji PostgreSQL kosong, misalnya `dompetku_m2`. Dari folder `Milestone 2`, jalankan langkah berikut.

```bash
cd backend
composer install --prefer-dist
test -f .env || cp .env.example .env
php artisan config:clear
```

Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` dan `DB_PASSWORD` pada `backend/.env`. Jalankan `php artisan key:generate` hanya jika `APP_KEY` masih kosong.

```bash
php artisan migrate
php artisan route:list --path=api
php tests/check_jwt.php
php -S 127.0.0.1:8000 -t public ../router-lokal.php
```

</details>

## Menjalankan pengujian

1. Biarkan server utama aktif di port `8000`. Akses `GET /api/me` tanpa token seharusnya menghasilkan `401`.
2. Buka terminal kedua. Di Windows, jalankan `.\CEK_JWT.bat` lalu `.\UJI_500.bat` dari `Milestone 2`. Untuk Bash, ikuti [petunjuk server uji kedua](docs/Postman.md). Server di port `8001` khusus untuk simulasi gangguan.
3. Impor [kedua berkas JSON](postman/) ke Postman. Pilih **DompetKu M2 • Lokal** dan jalankan **DompetKu M2 | API PHP dan JWT** dari folder 01 hingga 07 secara berurutan, satu iterasi.
4. Bandingkan hasil dengan [daftar pemeriksaan](docs/Daftar-permintaan.md). Setelah selesai, tekan `Ctrl+C` di masing-masing terminal server.

Koleksi membuat dua akun uji per iterasi. Gunakan database uji. Simpan `.env`, `koneksi.ini`, token dan hasil ekspor mentah hanya di komputer lokal.
