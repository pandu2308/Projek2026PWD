# Laporan pengujian API DompetKu

**Milestone 2 · Backend API dan Keamanan Sisi Server**  
Tim BitByBit · Pemrograman Web Dinamis 2026 · 14 Desember 2026

**Semua 202 pemeriksaan lulus.** Postman menjalankan 69 permintaan dalam satu iterasi selama 1 menit 14 detik. Pengujian memeriksa perubahan saldo, kepemilikan data, masa berlaku sesi dan respons API saat menerima masukan yang salah atau mengalami gangguan.

[Kembali ke Milestone 2](../README.md) · [Daftar 69 permintaan](../docs/Daftar-permintaan.md) · [Panduan pengujian](../docs/Postman.md) · [Koleksi dan environment](../postman/)

![Postman Runner menampilkan 202 lulus, 0 gagal, 0 dilewati dan 0 kesalahan eksekusi](01-ringkasan-postman.png)

*Gambar 1. Hasil Postman di Windows pada pukul 07.43.33 WIB. Waktu respons rata-rata mencapai 1.014 ms.*

## Cakupan pengujian

Satu permintaan dapat memiliki beberapa pemeriksaan. Misalnya, ketika pengguna masuk, Postman memeriksa status HTTP, format JSON, masa berlaku JWT, isi profil dan aturan penyimpanan respons.

| Folder Postman | Nomor permintaan | Permintaan | Lulus |
| --- | ---: | ---: | ---: |
| 01 · [Akun dan sesi](#akun-dan-sesi) | 1–5 | 5 | 20 |
| 02 · [Dompet dan kategori](#dompet-dan-kategori) | 6–15 | 10 | 23 |
| 03 · [Transaksi dan anggaran](#transaksi-dan-anggaran) | 16–29 | 14 | 42 |
| 04 · [Validasi dan kepemilikan](#validasi-dan-kepemilikan) | 30–43 | 14 | 45 |
| 05 · [Penghapusan dan logout](#penghapusan-dan-logout) | 44–55 | 12 | 26 |
| 06 · [JWT dan perubahan kata sandi](#jwt-dan-perubahan-kata-sandi) | 56–68 | 13 | 42 |
| 07 · [Gangguan server](#gangguan-server) | 69 | 1 | 4 |
| **Total** | **1–69** | **69** | **202** |

Status HTTP 4xx dan 5xx menunjukkan respons API terhadap kondisi yang sengaja diuji. Postman menandai pemeriksaan dengan **PASS** jika status dan isi respons sesuai dengan hasil yang diharapkan.

<details>
<summary>Lihat pengaturan Postman Runner</summary>

![Sebanyak 69 dari 69 permintaan dipilih dalam satu iterasi](02-pengaturan-runner.png)

*Gambar 2. Koleksi DompetKu M2 berjalan dengan metode Local. Urutan permintaan dipertahankan agar token dan ID dari langkah sebelumnya tersedia.*

</details>

## Akun dan sesi

[AuthController](../backend/app/Http/Controllers/AuthController.php) menyimpan hash kata sandi saat registrasi dan memeriksa kecocokannya saat login. Postman menyimpan JWT dari `data.access_token` pada variabel lokal. Permintaan privat mengirim JWT melalui header `Authorization` dengan skema `Bearer`.

![Registrasi akun A dan pemeriksaan JWT hasil login](03-registrasi-dan-login.png)

*Gambar 3. API membuat akun dengan status 201 dan menerbitkan JWT dengan masa berlaku 3.600 detik saat login berhasil. Respons profil hanya memuat ID, nama dan email.*

<details>
<summary>Lihat perubahan profil dan akses tanpa token</summary>

![Perubahan nama profil dan respons 401 saat mengakses profil tanpa token](04-profil-dan-akses-tanpa-token.png)

*Gambar 4. Pengguna dapat mengubah nama dengan token yang valid. Permintaan GET /api/me tanpa token menghasilkan 401.*

</details>

## Dompet dan kategori

Dua dompet uji memisahkan saldo tunai dan bank. Kategori pemasukan dan pengeluaran dibedakan agar transaksi dapat dikelompokkan sesuai jenisnya.

![Pembuatan dan pembacaan daftar dompet](05-buat-dan-baca-dompet.png)

*Gambar 5. Akun A membuka dompet tunai dengan saldo Rp100.000, membuat dompet bank, lalu membaca daftar dompet.*

<details>
<summary>Lihat perubahan dompet, pengelolaan kategori dan pembuatan anggaran</summary>

![Perubahan nama dompet dan pembuatan dua kategori](06-ubah-dompet-dan-buat-kategori.png)

*Gambar 6. PATCH memperbarui nama dompet. Kedua permintaan POST untuk kategori pengeluaran dan pemasukan menghasilkan 201.*

![Perubahan nama kategori, pembacaan ulang dan penetapan anggaran](07-ubah-kategori-dan-pasang-anggaran.png)

*Gambar 7. Nama kategori yang baru tersimpan saat dibaca kembali. API kemudian menerima anggaran bulanan untuk kategori pengeluaran.*

</details>

## Transaksi dan anggaran

Saldo awal Rp100.000 bertambah Rp30.000. Pengeluaran semula Rp20.000, lalu dikoreksi menjadi Rp25.000. **Saldo setelah koreksi Rp105.000.** Transfer Rp10.000 dari tunai ke bank hanya memindahkan dana di antara kedua dompet itu.

| Tahap | Tunai | Bank | Total |
| --- | ---: | ---: | ---: |
| Saldo awal | Rp100.000 | Rp0 | Rp100.000 |
| Setelah pemasukan | Rp130.000 | Rp0 | Rp130.000 |
| Setelah pengeluaran awal | Rp110.000 | Rp0 | Rp110.000 |
| Setelah koreksi | Rp105.000 | Rp0 | Rp105.000 |
| Setelah transfer | Rp95.000 | Rp10.000 | **Rp105.000** |

<details>
<summary>Lihat batas anggaran dan pencatatan dua transaksi</summary>

![Batas anggaran Rp55.000 dan dua transaksi baru](08-batas-anggaran-dan-transaksi.png)

*Gambar 8. Akun A memperbarui anggaran menjadi Rp55.000. API menerima transaksi pemasukan dan pengeluaran dengan status 201.*

</details>

![Saldo tunai Rp95.000 dan bank Rp10.000 setelah transfer](09-transfer-tunai-ke-bank.png)

*Gambar 9. Dua permintaan GET mengonfirmasi saldo tiap dompet setelah API mencatat transfer.*

![Dashboard menunjukkan total Rp105.000 dan arus kas bersih Rp5.000](10-dashboard-dan-arus-kas.png)

*Gambar 10. Laporan Desember 2026 memperlihatkan pemasukan Rp30.000 dan pengeluaran Rp25.000. Selisihnya Rp5.000. Dashboard juga memperhitungkan saldo awal Rp100.000.*

![Pengeluaran Rp25.000 dan sisa anggaran Rp30.000](11-realisasi-anggaran.png)

*Gambar 11. Filter transaksi menemukan satu pengeluaran. Dari batas Rp55.000, akun A memakai Rp25.000 atau 45,45% dan menyisakan Rp30.000.*

## Validasi dan kepemilikan

[Input.php](../backend/app/Support/Input.php) memeriksa isian sebelum penyimpanan. [Ledger.php](../backend/app/Support/Ledger.php) membatasi kueri sesuai pengguna yang sedang masuk. Pengujian menggunakan akun B untuk memeriksa batas akses ke data akun A.

| Skenario | HTTP yang diharapkan | Hasil |
| --- | ---: | --- |
| JSON tidak lengkap | 400 | API menolak permintaan. |
| Jenis media salah | 415 | API meminta data JSON. |
| Email terdaftar | 409 | Pendaftaran kedua ditolak. |
| Nama berisi markup, nominal nol atau saldo tidak mencukupi | 422 | API menolak perubahan. |
| Akun B mengakses data akun A | 404 | API tidak mengembalikan data milik akun lain. |

![Tiga penolakan 422 untuk markup, nominal nol dan saldo tidak cukup](12-validasi-pengeluaran.png)

*Gambar 12. Uji koreksi gagal ketika perubahan akan membuat saldo negatif. Pemeriksaan berikutnya memastikan saldo tetap Rp95.000.*

![Batas akses antara akun A dan B serta penghapusan transaksi](13-kepemilikan-dan-hapus-transaksi.png)

*Gambar 13. Akun B menerima 404 saat mencoba mengubah transaksi A dan 422 ketika merujuk dompet A. Pemilik dapat menghapus transaksi dengan status 204. Pembacaan ulang menghasilkan 404.*

## Penghapusan dan logout

Penghapusan pengeluaran dan transfer mengembalikan total saldo akun A menjadi Rp130.000. Riwayat transaksi memakai penghapusan logis. Dompet dan kategori yang diarsipkan ditandai tidak aktif.

![Hapus transfer, periksa saldo bank, hapus anggaran dan arsipkan dompet](14-hapus-transfer-dan-arsip-dompet.png)

*Gambar 14. Setelah transfer dihapus, saldo bank kembali Rp0. API merespons penghapusan anggaran dan pengarsipan dompet dengan status 204.*

![Logout berhasil dan token lama ditolak](15-logout-dan-token-lama.png)

*Gambar 15. Setelah logout, penggunaan kembali token lama untuk membaca profil menghasilkan 401.*

## JWT dan perubahan kata sandi

[Tokens.php](../backend/app/Support/Tokens.php) menerbitkan dan memverifikasi JWT. [JwtSession.php](../backend/app/Http/Middleware/JwtSession.php) memeriksa akun aktif dan membandingkan versi token dengan `token_version` di PostgreSQL. Logout dan perubahan kata sandi menaikkan versi tersebut sehingga token sebelumnya tidak berlaku lagi.

<details>
<summary>Lihat JWT tidak valid, pemeriksaan pemilik dan validasi nama</summary>

![Login ulang berhasil, kemudian token tidak valid ditolak](16-login-ulang-dan-jwt-tidak-valid.png)

*Gambar 16. JWT hasil login berlaku satu jam. Permintaan berikutnya sengaja memakai token tidak valid dan menerima 401.*

![API menolak pemilik yang dikirim klien tetapi menerima nama berapostrof](17-pemilik-akun-dan-apostrof.png)

*Gambar 17. Server menolak kolom user_id tambahan dengan status 422. Nama dengan apostrof tersimpan utuh.*

![Nama tetap setelah penolakan markup dan perubahan kata sandi berhasil](18-validasi-nama-dan-ganti-sandi.png)

*Gambar 18. Masukan dengan tanda markup menghasilkan 422. Nama lama tetap tersimpan. Permintaan terpisah untuk mengganti kata sandi berhasil dengan status 204.*

</details>

![Token lama dan sandi lama gagal, login dengan sandi baru berhasil](19-token-dan-sandi-lama.png)

*Gambar 19. Setelah perubahan kata sandi, dua percobaan dengan kredensial lama menghasilkan 401. Login memakai sandi baru menghasilkan 200 dan JWT baru.*

![Token baru memberi akses ke profil dan kedua sesi diakhiri](20-akses-baru-dan-logout.png)

*Gambar 20. Profil yang diperoleh dengan token baru sesuai dengan akun A. Logout akun A dan B menghasilkan 204 tanpa isi respons.*

## Gangguan server

Server utama tetap berjalan di port `8000`. Server kedua di port `8001` memakai konfigurasi koneksi PostgreSQL yang sengaja gagal. Dengan cara ini, tim dapat menguji respons 500 sambil membiarkan database utama tetap aktif.

![Empat pemeriksaan lulus pada skenario database uji tidak tersedia](21-gangguan-database-500.png)

*Gambar 21. Permintaan login menerima HTTP 500 dan pesan JSON umum tanpa rincian internal. Keempat pemeriksaan pada skenario ini lulus.*

## Pemeriksaan tambahan

[Pengujian PHP](../backend/tests/check_jwt.php) memeriksa konfigurasi rute serta masa berlaku token dengan simulasi waktu. Hasil ini dihitung terpisah dari 202 pemeriksaan Postman.

![Tujuh pengujian JWT di terminal dan server uji pada port 8001](22-pemeriksaan-jwt-php.png)

*Gambar 22. Server menerima token satu detik sebelum kedaluwarsa dan menolaknya tepat saat kedaluwarsa. Token dengan kunci berbeda atau format tidak lengkap juga ditolak.*

## Kesimpulan

Semua skenario dalam koleksi lulus. Saldo setelah transfer sesuai dengan jumlah kedua dompet. Akun lain tidak dapat memperbarui transaksi pemilik, dan token lama ditolak setelah logout maupun perubahan kata sandi.

Pengujian masukan mencakup nama berapostrof, markup, nilai uang dan kolom yang tidak diizinkan. Kode memakai parameter kueri dan menampilkan teks lewat `textContent`. [Catatan keamanan](../docs/Keamanan.md) menjelaskan batas pengujian ini. Hasil tersebut hanya berlaku untuk skenario yang diperiksa.

**Sumber bukti.** Gambar 1–21 merupakan cuplikan pengujian Postman di Windows. Gambar 22 berasal dari terminal pengujian lokal. [Hasil 26 rute privat](../bukti/privat.txt), [tujuh pemeriksaan JWT](../bukti/jwt.txt) dan [rekap Newman per permintaan](../docs/Daftar-permintaan.md) berasal dari pengujian terpisah. ID yang dihasilkan database dapat berbeda antara pengujian.

[Kembali ke ringkasan](#laporan-pengujian-api-dompetku) · [Panduan menjalankan API](../README.md)
