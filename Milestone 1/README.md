# Milestone 1 · Perencanaan dan setup lingkungan

**DompetKu** · Tim BitByBit · Pemrograman Web Dinamis 2026

[Beranda proyek](../README.md) · [Rancangan sistem](Rancangan-Sistem.md) · [Pembagian tugas](Pembagian-Tugas.md) · [Lanjut ke M2](../Milestone%202/README.md)

DompetKu membantu pengguna mencatat arus kas, memindahkan uang antardompet dan memantau anggaran per kategori. M1 mendefinisikan perilaku aplikasi, merancang hubungan data dan menyiapkan proyek Vite. Rancangan ini diselaraskan dengan skema PostgreSQL yang dipakai pada M2.

## Berkas penilaian

| Komponen | Berkas dan hal yang dapat diperiksa |
| --- | --- |
| Rancangan sistem | [Kebutuhan, alur transaksi dan rancangan tiga layar](Rancangan-Sistem.md) |
| Desain basis data | [ERD lima tabel](database/ERD-DompetKu.svg) dan [penjelasan relasi, kunci serta contoh kueri](database/README.md) |
| Kolaborasi Git | [Pembagian tugas empat anggota dan alur kerja](Pembagian-Tugas.md), [riwayat proyek](https://github.com/pandu2308/Projek2026PWD/commits/main/) dan [commit inisialisasi Vite](https://github.com/pandu2308/Projek2026PWD/commit/c20fcede9d2b4c87c62f78e9ee5ff93c781c3d73) |
| Persiapan frontend | [Proyek Vite](frontend/), [daftar dependensi](frontend/package.json), [versi terkunci](frontend/package-lock.json) dan [petunjuk pengujian](frontend/README.md) |

## Desain basis data

[![Diagram yang menghubungkan users, wallets, categories, transactions dan budgets](database/ERD-DompetKu.svg)](database/ERD-DompetKu.svg)

*Gambar 1. Satu akun dapat memiliki banyak dompet dan kategori. Transaksi transfer mencatat dua dompet, sedangkan anggaran mengacu pada satu kategori pengeluaran per bulan.*

[Penjelasan setiap hubungan](database/README.md) · [Skema SQL yang dipakai oleh Laravel](../Milestone%202/backend/database/sql/dompetku.sql)

## Menjalankan Vite

Gunakan Node.js 24 dan npm. Mulai dari direktori utama `Projek2026PWD` di terminal VS Code.

```sh
cd "Milestone 1/frontend"
npm ci
npm test
npm run build
npm run dev
```

Buka alamat **Local** yang ditampilkan Vite. Pada contoh awal, pengeluaran Rp25.000 dari batas Rp55.000 menyisakan Rp30.000. Pilih **Coba melebihi batas** untuk melihat pemakaian 120% dan kelebihan 20%.

[![Halaman simulasi anggaran Vite di layar laptop](frontend/docs/simulasi.png)](frontend/README.md)

*Gambar 2. Persentase dan nominal mengikuti masukan pengguna. Simulasi M1 berjalan di peramban dan tidak mengubah data PostgreSQL.*

Untuk mencoba alur pendaftaran, login JWT dan pencatatan transaksi ke database, buka [panduan menjalankan backend M2](../Milestone%202/README.md).
