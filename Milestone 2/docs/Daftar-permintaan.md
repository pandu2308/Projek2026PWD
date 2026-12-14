# Daftar permintaan dan respons

Hasil berikut berasal dari satu iterasi Newman. Seluruh jalur memiliki awalan /api. Nama variabel dalam tanda kurung kurawal diisi saat koleksi berjalan.

## 01 • Akun dan sesi

| No. | Skenario | Metode dan rute | HTTP | Uji lulus |
| ---: | --- | --- | ---: | ---: |
| 1 | Daftarkan akun A | `POST /auth/register` | 201 | 3 |
| 2 | Login akun A | `POST /auth/login` | 200 | 5 |
| 3 | Baca profil | `GET /me` | 200 | 4 |
| 4 | Ubah nama profil | `PATCH /me` | 200 | 4 |
| 5 | Profil tanpa token | `GET /me` | 401 | 4 |

## 02 • Dompet dan kategori

| No. | Skenario | Metode dan rute | HTTP | Uji lulus |
| ---: | --- | --- | ---: | ---: |
| 6 | Buat dompet tunai | `POST /wallets` | 201 | 3 |
| 7 | Buat dompet bank | `POST /wallets` | 201 | 2 |
| 8 | Daftar dompet | `GET /wallets` | 200 | 2 |
| 9 | Baca dompet | `GET /wallets/{{wallet}}` | 200 | 2 |
| 10 | Ubah nama dompet | `PATCH /wallets/{{wallet}}` | 200 | 3 |
| 11 | Buat kategori pengeluaran | `POST /categories` | 201 | 2 |
| 12 | Buat kategori pemasukan | `POST /categories` | 201 | 2 |
| 13 | Daftar kategori | `GET /categories` | 200 | 2 |
| 14 | Ubah nama kategori | `PATCH /categories/{{cat}}` | 200 | 3 |
| 15 | Baca kategori | `GET /categories/{{cat}}` | 200 | 2 |

## 03 • Anggaran, pemasukan, pengeluaran, dan transfer

| No. | Skenario | Metode dan rute | HTTP | Uji lulus |
| ---: | --- | --- | ---: | ---: |
| 16 | Pasang anggaran bulanan | `POST /budgets` | 201 | 2 |
| 17 | Ubah batas anggaran | `PATCH /budgets/{{budget}}` | 200 | 3 |
| 18 | Catat pemasukan | `POST /transactions` | 201 | 2 |
| 19 | Catat pengeluaran | `POST /transactions` | 201 | 3 |
| 20 | Koreksi pengeluaran | `PATCH /transactions/{{expense}}` | 200 | 3 |
| 21 | Baca satu transaksi | `GET /transactions/{{expense}}` | 200 | 3 |
| 22 | Transfer tunai ke bank | `POST /transactions` | 201 | 2 |
| 23 | Cek saldo tunai sesudah transfer | `GET /wallets/{{wallet}}` | 200 | 3 |
| 24 | Cek saldo bank sesudah transfer | `GET /wallets/{{bank}}` | 200 | 3 |
| 25 | Cek total seluruh dompet | `GET /dashboard?month={{month}}` | 200 | 3 |
| 26 | Cek laporan arus kas | `GET /reports/monthly?month={{month}}` | 200 | 5 |
| 27 | Saring pengeluaran | `GET /transactions?kind=expense&month={{month}}&wallet_id={{wallet}}` | 200 | 3 |
| 28 | Daftar anggaran bulan terpilih | `GET /budgets?month={{month}}` | 200 | 2 |
| 29 | Cek realisasi dan sisa anggaran | `GET /budgets/{{budget}}` | 200 | 5 |

## 04 • Validasi dan kepemilikan (4xx)

| No. | Skenario | Metode dan rute | HTTP | Uji lulus |
| ---: | --- | --- | ---: | ---: |
| 30 | JSON tidak lengkap | `POST /categories` | 400 | 3 |
| 31 | Tipe media salah | `POST /categories` | 415 | 3 |
| 32 | Email sudah dipakai | `POST /auth/register` | 409 | 3 |
| 33 | Tolak teks dengan tanda markup | `PATCH /categories/{{cat}}` | 422 | 4 |
| 34 | Tolak nominal nol | `POST /transactions` | 422 | 3 |
| 35 | Tolak saldo kurang saat koreksi | `PATCH /transactions/{{expense}}` | 422 | 3 |
| 36 | Koreksi gagal mempertahankan saldo | `GET /wallets/{{wallet}}` | 200 | 3 |
| 37 | Transfer ke dompet yang sama | `POST /transactions` | 422 | 3 |
| 38 | Tolak kategori yang salah jenis | `POST /transactions` | 422 | 3 |
| 39 | Buat akun B | `POST /auth/register` | 201 | 3 |
| 40 | Login akun B | `POST /auth/login` | 200 | 5 |
| 41 | Akun B membaca dompet A | `GET /wallets/{{wallet}}` | 404 | 3 |
| 42 | Akun B mengubah transaksi A | `PATCH /transactions/{{expense}}` | 404 | 3 |
| 43 | Akun B merujuk dompet A | `POST /transactions` | 422 | 3 |

## 05 • Hapus, arsip, dan logout

| No. | Skenario | Metode dan rute | HTTP | Uji lulus |
| ---: | --- | --- | ---: | ---: |
| 44 | Hapus pengeluaran | `DELETE /transactions/{{expense}}` | 204 | 1 |
| 45 | Transaksi terhapus tidak tampil | `GET /transactions/{{expense}}` | 404 | 3 |
| 46 | Anggaran setelah hapus transaksi | `GET /budgets/{{budget}}` | 200 | 4 |
| 47 | Hapus transfer | `DELETE /transactions/{{transfer}}` | 204 | 1 |
| 48 | Saldo bank kembali nol | `GET /wallets/{{bank}}` | 200 | 3 |
| 49 | Hapus anggaran | `DELETE /budgets/{{budget}}` | 204 | 1 |
| 50 | Arsipkan dompet bank | `DELETE /wallets/{{bank}}` | 204 | 1 |
| 51 | Status arsip dompet | `GET /wallets/{{bank}}` | 200 | 3 |
| 52 | Arsipkan kategori konsumsi | `DELETE /categories/{{cat}}` | 204 | 1 |
| 53 | Status arsip kategori | `GET /categories/{{cat}}` | 200 | 3 |
| 54 | Logout | `POST /auth/logout` | 204 | 1 |
| 55 | Token lama sesudah logout | `GET /me` | 401 | 4 |

## 06 • JWT, perubahan sandi dan validasi masukan

| No. | Skenario | Metode dan rute | HTTP | Uji lulus |
| ---: | --- | --- | ---: | ---: |
| 56 | Login kembali setelah logout | `POST /auth/login` | 200 | 5 |
| 57 | JWT tidak valid ditolak | `GET /me` | 401 | 3 |
| 58 | Tolak penentuan pemilik oleh klien | `PATCH /me` | 422 | 4 |
| 59 | Nama dengan apostrof tersimpan utuh | `PATCH /me` | 200 | 3 |
| 60 | Tolak markup pada nama akun | `PATCH /me` | 422 | 4 |
| 61 | Nama tetap setelah validasi gagal | `GET /me` | 200 | 3 |
| 62 | Ganti kata sandi akun A | `PATCH /me/password` | 204 | 2 |
| 63 | Token lama setelah ganti kata sandi | `GET /me` | 401 | 3 |
| 64 | Kata sandi lama ditolak | `POST /auth/login` | 401 | 3 |
| 65 | Login dengan kata sandi baru | `POST /auth/login` | 200 | 5 |
| 66 | Akses privat dengan token baru | `GET /me` | 200 | 3 |
| 67 | Akhiri sesi baru akun A | `POST /auth/logout` | 204 | 2 |
| 68 | Akhiri sesi akun B | `POST /auth/logout` | 204 | 2 |

## 07 • Gangguan server lokal (5xx)

| No. | Skenario | Metode dan rute | HTTP | Uji lulus |
| ---: | --- | --- | ---: | ---: |
| 69 | Database uji tidak tersedia | `POST /auth/login` | 500 | 4 |
