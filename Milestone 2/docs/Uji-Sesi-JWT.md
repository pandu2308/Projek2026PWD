# Uji dua sesi JWT pada satu akun

Tes ini memeriksa apakah logout akun A mengakhiri kedua sesinya tanpa mengganggu akun B. Di [AuthController](../backend/app/Http/Controllers/AuthController.php), logout menaikkan `token_version` milik pengguna. [Tokens](../backend/app/Support/Tokens.php) menyertakan versi tersebut sebagai klaim `ver` saat login. Uji ini memeriksa hasilnya melalui API.

Jalankan [server lokal](../README.md) di port 8000 dengan **database uji khusus**. Setiap percobaan meninggalkan dua akun acak di database itu. Tidak ada kata sandi pribadi yang dibutuhkan. Gunakan PHP CLI 8.4.1 atau lebih baru dengan ekstensi `curl` aktif. Dari folder `Milestone 2`, jalankan perintah berikut di terminal kedua.

```powershell
php backend/tests/uji_sesi_jwt.php --db-uji
```

Bila memakai PHP portabel, ganti `php` dengan `.\php84\php.exe`. Dalam mode HTTP, skrip hanya menghubungi `127.0.0.1:8000` dan tidak menampilkan token atau kata sandi.

## Dua cara menjalankan pengujian

Mode HTTP menggunakan cURL tanpa proxy dan tanpa mengikuti pengalihan. Permintaan hanya dikirim sekali. Waktu tunggu koneksi 6 detik dan waktu maksimum per permintaan 60 detik. Sebelum mendaftarkan akun, skrip memeriksa apakah `GET /api/me` tanpa token menghasilkan JSON dengan status 401. Pemeriksaan awal ini terpisah dari 16 langkah.

Jika koneksi lokal bermasalah, mode Laravel mengirim objek permintaan langsung ke HTTP Kernel. Mode ini menjalankan rute, middleware JWT, controller dan PostgreSQL yang sama. Hasilnya menguji integrasi aplikasi dan tidak memverifikasi koneksi ke server di port 8000. Catat mode yang digunakan pada bukti pengujian.

Dalam paket lokal Pandu, jalankan `.\UJI_PANDU.bat` untuk HTTP atau `.\UJI_PANDU.bat laravel` untuk mode internal. Untuk menjalankan mode internal dari kode repo, gunakan folder `backend` yang telah dikonfigurasi dengan dependensi, kunci aplikasi, migrasi dan koneksi khusus uji. Pastikan `DB_HOST=127.0.0.1` dan `DB_DATABASE=dompetku_uji_sesi` di lingkungan proses. Skrip memeriksa koneksi database sebelum pengujian dan menolak cache konfigurasi. Jalankan `php tests/uji_sesi_jwt.php --db-uji --laravel`.

## Hasil yang diharapkan

| Langkah | Hasil yang diharapkan |
| --- | --- |
| 01–08 | Dua akun terdaftar. Kedua sesi A dan satu sesi B menampilkan profil masing-masing. |
| 09–11 | Logout A1 mengembalikan 204. Permintaan profil dengan A1 dan A2 sama-sama menerima 401. |
| 12–14 | Profil B tetap bisa dibaca. A bisa masuk kembali dan membuka profil sendiri. |
| 15–16 | Kedua sesi yang masih aktif ditutup dengan 204. |

Kode keluar 0 menandakan 16 langkah lulus. Bila pengujian berhenti, simpan nomor langkah, kode HTTP dan pesan singkat. Jika muncul 429, tunggu satu menit sebelum menjalankan seluruh pengujian kembali.
