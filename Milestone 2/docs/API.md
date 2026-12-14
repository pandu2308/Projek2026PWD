# Kontrak REST API DompetKu

Alamat lokal bawaan adalah `http://127.0.0.1:8000/api`. Semua endpoint memakai JSON. POST dan PATCH memerlukan header `Content-Type: application/json` dan body objek. Kirim `{}` untuk logout. Selain daftar dan login, sertakan `Authorization: Bearer <access_token>`. Satu token berlaku satu jam. JWT membawa klaim iss, aud, sub, ver, iat dan exp. Login ulang diperlukan setelah beralih dari paket lama. Logout atau penggantian password membatalkan semua token terdahulu milik akun.

## Endpoint

| Metode dan rute | Isian atau perilaku |
| --- | --- |
| POST /auth/register | `nama`, `email`, `password`. Kembalikan profil, HTTP 201. |
| POST /auth/login | `email`, `password`. Kembalikan `data.access_token`, `token_type`, `expires_in`, dan `user`. |
| GET /me · PATCH /me | Baca profil atau ubah `nama`, `email`. |
| PATCH /me/password | Kirim `current_password` dan `password` baru. Setelah 204, login lagi. |
| POST /auth/logout | Akhiri sesi, HTTP 204. |
| GET /wallets · POST /wallets | Daftar dompet beserta status dan saldo, atau buat dompet. |
| GET · PATCH · DELETE /wallets/{id} | Baca, ubah sebagian, atau arsipkan. PATCH menerima pula `is_active`. |
| GET /categories · POST /categories | Daftar kategori atau buat dengan `nama` dan `kind`. |
| GET · PATCH · DELETE /categories/{id} | Baca, ubah `nama` atau `is_active`, atau arsipkan. |
| GET /transactions · POST /transactions | Daftar terbaru dahulu atau catat pemasukan, pengeluaran, atau transfer. Filter GET berupa `month=YYYY-MM`, `kind`, dan `wallet_id`. Filter dompet mencakup kedua sisi transfer. |
| GET · PATCH · DELETE /transactions/{id} | Baca, koreksi sebagian, atau hapus secara logis melalui `deleted_at`. |
| GET /budgets · POST /budgets | Daftar anggaran atau tetapkan batas bulanan. GET mendukung filter `month`. |
| GET · PATCH · DELETE /budgets/{id} | Baca pemakaian, ubah anggaran, atau hapus anggaran. |
| GET /dashboard?month=YYYY-MM | Saldo seluruh dompet saat ini, ringkasan arus kas dan realisasi anggaran bulan terpilih. |
| GET /reports/monthly?month=YYYY-MM | Ringkasan pemasukan, pengeluaran, arus kas bersih, dan rincian kategori. Bulan bawaan dashboard dan laporan mengikuti zona Asia/Jakarta. |

## Contoh body

Ganti ID contoh dengan ID yang dikembalikan API untuk akun yang sedang login. Nilai uang dalam request berupa **string desimal** dengan maksimal dua angka pecahan. Contoh `"25000.00"`.

**Buat dompet** melalui `POST /wallets`.

```json
{"nama":"Tunai","wallet_type":"cash","opening_date":"2026-11-01","opening_balance":"100000.00"}
```

**Buat kategori** melalui `POST /categories`.

```json
{"nama":"Makan","kind":"expense"}
```

**Catat pengeluaran** melalui `POST /transactions`. Untuk pemasukan, gunakan `kind: income` dan kategori pemasukan.

```json
{"wallet_id":1,"kind":"expense","category_id":3,"amount":"25000.00","occurred_on":"2026-11-08","note":"Makan siang"}
```

**Transfer** melalui `POST /transactions`. Kolom kategori boleh dihilangkan atau diisi null. Untuk mengubah transaksi lama menjadi transfer lewat PATCH, kirim `category_id` bernilai null secara eksplisit.

```json
{"wallet_id":1,"destination_wallet_id":2,"kind":"transfer","amount":"10000.00","occurred_on":"2026-11-08"}
```

**Buat anggaran** melalui `POST /budgets`. Gunakan hari pertama bulan tujuan dan ID kategori pengeluaran.

```json
{"category_id":3,"period_start":"2026-11-01","amount":"55000.00"}
```

## Aturan yang dapat diuji

- Password minimal delapan karakter, maksimal 72 byte. Email dinormalisasi menjadi huruf kecil. Nama dan catatan diperlakukan sebagai teks. Tanda markup dan karakter kontrol ditolak.
- Jenis dompet tersedia sebagai `cash`, `bank`, dan `ewallet`. Jenis kategori berupa `income` atau `expense`. Dompet dan kategori yang diarsipkan tetap bisa dibaca. Aktifkan kembali melalui PATCH untuk memakainya pada transaksi yang dibuat atau diedit.
- Nominal transaksi dan anggaran harus positif. Saldo awal boleh nol. Tanggal transaksi paling awal mengikuti tanggal buka tiap dompet terkait, dan paling akhir adalah hari ini.
- Saldo dompet adalah saldo awal ditambah pemasukan dan transfer masuk, lalu dikurangi pengeluaran dan transfer keluar. Cek saldo memakai saldo terkini setelah perubahan. Transfer memakai dua dompet berbeda milik pengguna dan dikeluarkan dari laporan arus kas.
- Setiap permintaan tulis privat mengunci baris pengguna dalam satu transaksi database. Jika perubahan membuat saldo terkini negatif, penyimpanan dibatalkan. Pengoreksian dan penghapusan pemasukan atau transfer juga memeriksa saldo yang terdampak.
- Satu kategori pengeluaran memiliki paling banyak satu anggaran per pengguna per bulan. `spent` menjumlahkan pengeluaran aktif, `remaining` adalah batas dikurangi realisasi, dan `used_percent` adalah persentase pemakaian.
- Identitas pengguna diambil dari JWT. Kueri terikat pada pemilik. Kolom request yang tidak terdaftar ditolak, termasuk `user_id`. Query Builder mengikat parameter SQL. Kata sandi disimpan sebagai hash, dan halaman demonstrasi menampilkan teks respons melalui textContent.

## Bentuk respons

| Status | Kapan muncul | Bentuk body |
| --- | --- | --- |
| 200 / 201 | Baca atau ubah / buat data | `{"data": ...}` berupa objek atau daftar. |
| 204 | Hapus, arsip, logout, atau ganti password berhasil | Body kosong. |
| 400 / 415 | JSON rusak / tipe konten tidak didukung | `{"message":"..."}` |
| 401 | Login gagal, token tidak ada, token kedaluwarsa, atau sesi dicabut | `{"message":"Silakan login."}` |
| 404 | ID tidak ada, transaksi terhapus, atau objek milik akun lain | `{"message":"Data atau rute tidak ditemukan."}` |
| 405 / 413 | Metode salah / body JSON melampaui 64 KiB | `{"message":"..."}` |
| 409 | Duplikat email, dompet, kategori, atau anggaran | `{"message":"Data dengan kunci yang sama sudah ada."}` |
| 422 | Isian atau aturan bisnis gagal | `{"message":"Periksa isian formulir.","errors":{"amount":["..."]}}` |
| 429 | Batas 30 permintaan registrasi/login per menit per IP terlampaui | `{"message":"Terlalu banyak permintaan."}` |
| 500 | Contohnya koneksi PostgreSQL gagal pada instance uji | `{"message":"Terjadi kesalahan di server."}` |

Contoh respons dashboard untuk alur pada folder 03 di Postman memiliki `data.total_balance` bernilai `"105000.00"`, sedangkan `data.summary.net_cashflow` bernilai `"5000.00"`. Selisihnya berasal dari saldo awal Rp100.000.
