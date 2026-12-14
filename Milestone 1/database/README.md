# Desain basis data DompetKu

[Milestone 1](../README.md) · [Rancangan sistem](../Rancangan-Sistem.md) · [Skema SQL](../../Milestone%202/backend/database/sql/dompetku.sql) · [Migrasi Laravel](../../Milestone%202/backend/database/migrations/2026_12_01_000000_create_dompetku.php)

## Diagram relasi entitas

[![ERD DompetKu dengan lima tabel dan delapan relasi](ERD-DompetKu.svg)](ERD-DompetKu.svg)

*Gambar 1. Setiap akun memiliki dompet, kategori, transaksi dan anggarannya sendiri. Dua hubungan antara dompet dan transaksi membedakan dompet utama dari tujuan transfer. Klik diagram untuk memperbesar.*

Setiap garis menghubungkan dua tabel. Lingkaran berarti opsional, garis ganda berarti tepat satu, dan ujung bercabang menunjukkan banyak baris. Label FK juga menandai kolom yang menjadi bagian kunci asing gabungan.

## Lima tabel aplikasi

| Tabel | Satu baris mewakili | Aturan utama |
| --- | --- | --- |
| `users` | Satu akun | Email unik tanpa membedakan huruf besar dan kecil. Akun aktif wajib memiliki hash kata sandi. `token_version` dimulai dari 1. |
| `wallets` | Satu dompet tunai, bank, atau dompet elektronik | Nama unik per pengguna. Saldo pembukaan minimal nol. Tanggal pembukaan membatasi tanggal transaksi. |
| `categories` | Satu kategori pemasukan atau pengeluaran | Kombinasi pemilik, nama dan jenis kategori harus unik. |
| `transactions` | Satu pemasukan, pengeluaran atau transfer | Nominal positif. `occurred_on` adalah tanggal transaksi. Baris dengan `deleted_at` terisi dikeluarkan dari perhitungan. |
| `budgets` | Batas pengeluaran untuk satu kategori pada satu bulan | Nilai positif, kategori berjenis `expense` dan `period_start` selalu tanggal satu. Kombinasi pemilik, kategori dan bulan harus unik. |

Seluruh tabel memakai `id` bertipe `bigint` sebagai kunci utama. PostgreSQL menyimpan nilai uang sebagai `numeric(18,2)`. Tabel internal Laravel untuk pencatatan migrasi tidak termasuk dalam lima tabel aplikasi.

## Kepemilikan dan relasi

Keempat tabel keuangan memiliki `user_id` yang merujuk ke `users.id`. Empat relasi tambahan memakai kunci gabungan agar referensi tetap berada dalam akun yang sama.

| Kolom sumber | Kolom rujukan | Syarat |
| --- | --- | --- |
| `transactions(user_id, wallet_id)` | `wallets(user_id, id)` | Setiap transaksi memiliki satu dompet utama. |
| `transactions(user_id, destination_wallet_id)` | `wallets(user_id, id)` | Wajib pada transfer. Dompet tujuan harus berbeda dari dompet asal. |
| `transactions(user_id, category_id, kind)` | `categories(user_id, id, kind)` | Pemasukan dan pengeluaran memakai kategori dengan jenis yang sama. Transfer tidak memakai kategori. |
| `budgets(user_id, category_id, category_kind)` | `categories(user_id, id, kind)` | Anggaran hanya berlaku untuk kategori pengeluaran. |

Misalnya, akun B memiliki dompet sendiri, tetapi memilih kategori milik A. Walaupun ID kategori tersebut ada, kombinasi ID pengguna dan kategori tidak cocok. API menolak referensi itu dan kunci gabungan juga menjaga aturan tersebut di tingkat basis data.

## Tiga tampilan PostgreSQL

| View | Hasil perhitungan |
| --- | --- |
| `wallet_balances` | Saldo awal ditambah pemasukan dan transfer masuk, dikurangi pengeluaran dan transfer keluar. |
| `monthly_summary` | Total pemasukan, pengeluaran dan arus kas bersih per pengguna per bulan. Transfer tidak menambah pendapatan. |
| `budget_usage` | Batas, pengeluaran aktual, sisa dan persentase pemakaian per anggaran. Hanya transaksi selama bulan terkait yang dihitung. |

### Contoh pemeriksaan di pgAdmin

Jalankan kueri baca berikut pada database uji setelah membuat anggaran dan transaksi. Ganti angka 1 dengan ID akun uji dan sesuaikan bulan dengan tanggal transaksi.

```sql
SELECT category_name, budget_amount, spent, remaining, used_percent
FROM budget_usage
WHERE user_id = 1 AND period_start = DATE '2026-12-01'
ORDER BY category_name;
```

Untuk batas Rp55.000 dan pengeluaran Rp25.000, sisa seharusnya Rp30.000 dan pemakaian 45,45%. Jalankan pemeriksaan sebelum pengujian penghapusan di folder 05, karena langkah tersebut menghapus anggaran uji.

Skema dijaga di [satu berkas SQL](../../Milestone%202/backend/database/sql/dompetku.sql). Gunakan [panduan migrasi M2](../../Milestone%202/README.md) saat menyiapkan database. Menjalankan SQL yang sama dua kali dapat menimbulkan galat tabel sudah ada.
