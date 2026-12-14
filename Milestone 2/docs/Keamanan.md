# Keamanan sisi server

## Alur autentikasi JWT

1. POST /api/auth/register memvalidasi nama, email dan kata sandi. AuthController menyimpan password_hash menggunakan Hash::make. Hanya id, nama dan email yang masuk ke objek profil.
2. POST /api/auth/login memeriksa akun aktif dan Hash::check. Permintaan yang berhasil memberikan data.access_token, token_type Bearer, expires_in 3600 dan profil. Registrasi dan login berbagi batas 30 permintaan per menit per IP.
3. Tokens::issue memakai HS256 dengan kunci hasil HKDF-SHA256 dari APP_KEY. Isi JWT mencakup iss, aud, sub, ver, iat dan exp. Sandi maupun hash tidak dimasukkan ke token. Token ditandatangani, sehingga isinya tetap perlu diperlakukan sebagai data yang dapat dibaca pemegang token.
4. Klien mengirim Authorization: Bearer <access_token> pada 26 rute privat. JwtSession membaca header dan Tokens::verify memeriksa format, algoritme, tanda tangan, waktu, penerbit, tujuan, ID dan versi. Middleware memeriksa akun aktif serta kecocokan token_version di tabel users. Kesalahan sesi memberi HTTP 401.
5. POST /api/auth/logout dan PATCH /api/me/password menaikkan token_version. Seluruh token lama akun tersebut berhenti berlaku. Setelah password diganti, pengguna masuk lagi. Tidak ada refresh token.
6. Token halaman uji disimpan sementara dalam memori JavaScript. Memuat ulang menghapus token pada halaman. Keluar mencabut sesi di server. Token dari versi aplikasi sebelum pemeriksaan aud harus diganti dengan login baru.

## Kepemilikan dan konsistensi

Ledger::owned menambahkan user_id yang berasal dari identitas terverifikasi. Objek akun lain menghasilkan 404 saat dibaca langsung. Referensi yang tidak dapat digunakan menghasilkan 422. Identitas yang dikirim melalui field tambahan ditolak. Operasi tulis privat mengunci baris pengguna dalam transaksi. Jika saldo terkini menjadi negatif, operasi dibatalkan.

## Injeksi SQL dan XSS

- Nilai pencarian dan penulisan dikirim melalui parameter Query Builder. Ledger hanya menerima nama tabel yang diizinkan. Kolom agregasi dan ekspresi SUM pada ReportController bersifat tetap. SQL migrasi berasal dari file proyek, tanpa data permintaan pengguna.
- Input::plain menolak karakter kontrol serta tanda sudut pada field teks. Tanggal, nominal, ID dan jenis transaksi memiliki aturan terpisah. ApiJson memeriksa tipe media, objek JSON dan batas 64 KiB.
- Data dari API ditampilkan melalui textContent dan value pada halaman uji. Router lokal membatasi sumber skrip dan CSS ke situs sendiri dengan Content Security Policy. API memberi respons JSON, no-store dan nosniff. Terapkan pengodean sesuai konteks bila antarmuka lain ditambahkan.
- Permintaan 59–61 membuktikan nama berapostrof dapat disimpan, masukan bertanda markup ditolak dan nama lama tetap utuh. Uji ini melengkapi pembacaan kode, tanpa menjamin semua kemungkinan celah telah diperiksa.

## Bukti

Jalankan php tests/check_jwt.php dari backend untuk tujuh pemeriksaan terpisah. Skrip memakai kunci sementara dan simulasi waktu di proses CLI tanpa mengubah waktu komputer atau data akun. Rincian tiap permintaan Postman tersedia dalam [koleksi](../postman/) dan [daftar permintaan](Daftar-permintaan.md).

Aplikasi memakai server lokal untuk demonstrasi. Gunakan HTTPS, kredensial basis data dengan hak minimum, dan pengelolaan rahasia yang sesuai bila akan dipasang pada layanan publik.

## Acuan teknis

- Laravel 13, Query Builder — https://laravel.com/docs/13.x/queries
- OWASP, REST Security Cheat Sheet — https://cheatsheetseries.owasp.org/cheatsheets/REST_Security_Cheat_Sheet.html
- OWASP, Cross Site Scripting Prevention Cheat Sheet — https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html
