# Pengujian Postman dan Newman

## Sebelum menjalankan koleksi

1. Jalankan server utama DompetKu pada http://127.0.0.1:8000. Pastikan /api/me tanpa token menghasilkan HTTP 401 dan pesan “Silakan login.”
2. Siapkan server gangguan di terminal terpisah. Di Windows, jalankan `UJI_500.bat` dari folder `Milestone 2` setelah memasang dependensi. Untuk instalasi manual, gunakan perintah di bawah dari folder backend. Pastikan port 1 pada loopback tidak menjalankan PostgreSQL. Gunakan konfigurasi Laravel tanpa cache konfigurasi. Perintah hanya memengaruhi terminal kedua.

```powershell
$env:APP_DEBUG='false'
$env:DB_URL='pgsql://127.0.0.1:1/db_uji_tidak_tersedia'
$env:DB_HOST='127.0.0.1'
$env:DB_PORT='1'
php -S 127.0.0.1:8001 -t public public/index.php
```

Pada Linux atau macOS, dari folder backend:

```sh
DB_HOST=127.0.0.1 DB_PORT=1 DB_URL=pgsql://127.0.0.1:1/db_uji_tidak_tersedia APP_DEBUG=false php -S 127.0.0.1:8001 -t public public/index.php
```

## Menggunakan Postman Desktop

1. Pilih Import, lalu pilih kedua JSON dari direktori postman pada paket ini. Versi baru berisi tujuh folder. Hindari mencampur koleksi lama yang hanya memiliki enam folder.
2. Pilih environment **DompetKu M2 • Lokal**. baseUrl harus berisi http://127.0.0.1:8000/api dan faultBaseUrl harus berisi http://127.0.0.1:8001/api.
3. Buka **DompetKu M2 | API PHP dan JWT**, pilih Run collection dan jalankan satu iterasi dari folder 01 hingga 07 sesuai urutan. Jangan mengurutkan ulang atau menjalankan permintaan secara bersamaan.
4. Registrasi pertama menghasilkan email dan kata sandi acak khusus uji. Login menyimpan data.access_token secara otomatis. Permintaan privat mewarisi Bearer token dari koleksi. ID dari respons sebelumnya dipakai oleh permintaan berikutnya. Pengguna tidak perlu mengetik password PostgreSQL atau token ke Postman.
5. Buka hasil Run dan periksa jumlah pemeriksaan yang lulus dan gagal. Jangan tampilkan Authorization, token, kata sandi atau detail environment. Setelah selesai, hentikan server kedua dengan Ctrl+C lalu tutup terminalnya.

## Hasil yang diharapkan untuk satu iterasi

| Folder | Tujuan | Permintaan | Pemeriksaan |
| --- | --- | ---: | ---: |
| 01 | Akun, login dan profil | 5 | 20 |
| 02 | Dompet dan kategori | 10 | 23 |
| 03 | Anggaran, koreksi, transfer dan laporan | 14 | 42 |
| 04 | Kesalahan klien, validasi dan kepemilikan | 14 | 45 |
| 05 | Penghapusan, arsip dan logout | 12 | 26 |
| 06 | JWT, perubahan sandi dan validasi masukan | 13 | 42 |
| 07 | Gangguan koneksi lokal | 1 | 4 |
| **Total** | **Satu iterasi** | **69** | **202** |

Jika server kedua belum tersedia, pilih hanya folder 01–06 untuk pemeriksaan sementara. Targetnya 68 permintaan dan 198 pemeriksaan. Folder 07 bisa dijalankan sendiri saat server kedua aktif. Kegagalan koneksi HTTP ke port 8001 belum membuktikan penanganan HTTP 500. Server kedua harus hidup dan merespons dengan pesan JSON umum.

Permintaan 19 menambah pengeluaran Rp20.000. Nomor 20 mengubahnya menjadi Rp25.000. Nomor 25 memperlihatkan saldo Rp105.000 sebelum skenario hapus. Nomor 35 ditolak karena koreksi membuat saldo negatif. Nomor 41 menunjukkan isolasi akun. Nomor 55 dan 63 membuktikan penolakan token lama setelah logout dan ganti sandi. Nomor 69 mengembalikan HTTP 500 yang diharapkan.

Setelah folder 05, saldo akun uji A menjadi Rp130.000 karena pengeluaran dan transfer telah dihapus secara logis. Saldo akun pribadi dari uji manual tidak dipakai dalam perhitungan itu.

## Alternatif dengan Newman

Jika Newman sudah terpasang, jalankan dari folder proyek sambil membiarkan kedua server menyala.

```sh
newman run postman/DompetKu-M2.postman_collection.json -e postman/DompetKu-Lokal.postman_environment.json
```

Bila proses berhenti di tengah, bersihkan nilai token, tokenB, password dan passwordBaru pada environment uji. Mulai ulang dari folder 01. Folder 06 menghapus empat nilai rahasia setelah sesi kedua akun ditutup. Gunakan berkas JSON asli untuk pengumpulan. Riwayat permintaan serta ekspor mentah dapat memuat data autentikasi.

Rujukan penggunaan Collection Runner tersedia di https://learning.postman.com/docs/collections/running-collections/intro-to-collection-runs/
