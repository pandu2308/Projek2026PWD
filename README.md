# DompetKu

**Tim BitByBit · Pemrograman Web Dinamis 2026**

DompetKu membantu pengguna mencatat pemasukan dan pengeluaran, memindahkan saldo antardompet, dan melihat sisa anggaran bulanan per kategori. Setiap akun memiliki catatan sendiri. Transfer memindahkan uang tanpa menambah pendapatan atau pengeluaran bulan berjalan.

[Perencanaan M1](Milestone%201/README.md) · [ERD](Milestone%201/database/ERD-DompetKu.svg) · [Backend M2](Milestone%202/README.md) · [Laporan pengujian](Milestone%202/pengujian_postman/README.md)

## Panduan memeriksa proyek

**Laporan M1 · Perencanaan dan desain sistem**

[1. Identitas kelompok](Milestone%201/README.md#1-identitas-kelompok) · [2. Rancangan aplikasi web](Milestone%201/README.md#2-rancangan-aplikasi-web) · [3. Desain basis data](Milestone%201/README.md#3-desain-basis-data-erd) · [4. Repositori dan inisialisasi](Milestone%201/README.md#4-repositori--inisialisasi-proyek)

| Tahap | Isi repositori | Bukti dan dokumentasi |
| --- | --- | --- |
| **[M1 · Perencanaan dan setup](Milestone%201/)** | Rancangan sistem, lima tabel berelasi, pembagian tugas dan inisialisasi Vite | [Alur pengguna](Milestone%201/Rancangan-Sistem.md) · [Desain data](Milestone%201/database/) · [Simulasi anggaran](Milestone%201/frontend/) |
| **[M2 · Backend API dan keamanan](Milestone%202/)** | API PHP dengan Laravel dan PostgreSQL, CRUD, autentikasi JWT, validasi dan pembatasan akses | [Kontrak API](Milestone%202/docs/API.md) · [Keamanan](Milestone%202/docs/Keamanan.md) · [Koleksi Postman](Milestone%202/postman/) |
| **M3 · Antarmuka dan integrasi** | Rencana pengembangan formulir, ringkasan dan pembaruan data melalui API | [Rencana kerja M3](Milestone%201/Pembagian-Tugas.md) |
| **M4 · Deployment dan skalabilitas** | Rencana penyiapan lingkungan rilis dan verifikasi aplikasi | [Rencana kerja M4](Milestone%201/Pembagian-Tugas.md) |

## Menjalankan DompetKu

Buka repositori di VS Code. Jika belum ada salinan lokal, jalankan perintah berikut di terminal.

```sh
git clone https://github.com/pandu2308/Projek2026PWD.git
cd Projek2026PWD
```

| Tujuan | Langkah awal |
| --- | --- |
| **Mencoba anggaran tanpa database** | Siapkan Node.js 24. Dari folder `Milestone 1/frontend`, jalankan `npm ci` lalu `npm run dev`. Ikuti [panduan Vite](Milestone%201/frontend/README.md) untuk menguji hasilnya. |
| **Menyimpan transaksi ke PostgreSQL** | Siapkan PHP 8.4.1 atau versi 8.x lebih baru, Composer 2 dan PostgreSQL. Ikuti [petunjuk Windows atau Bash](Milestone%202/README.md). Server utama berjalan di port `8000`. |
| **Mengulang uji API** | Gunakan database uji dan jalankan server kedua di port `8001` khusus simulasi gangguan. Ikuti [langkah Postman](Milestone%202/docs/Postman.md). |

Simpan kata sandi, token, `.env` dan `koneksi.ini` di komputer lokal. Gunakan berkas contoh yang disediakan untuk menyiapkan konfigurasi.

## Hasil pengujian M2

Pada 14 Desember 2026, Postman menjalankan **69 permintaan** dalam tujuh folder. **Seluruh 202 pemeriksaan lulus**, tanpa pemeriksaan gagal atau dilewati. Pengujian mencakup pemakaian JWT lama, akses ke data akun lain, masukan yang ditolak serta simulasi gangguan koneksi database.

[![Hasil Postman Runner dengan 202 pemeriksaan lulus](Milestone%202/pengujian_postman/01-ringkasan-postman.png)](Milestone%202/pengujian_postman/README.md)

*Gambar 1. Satu iterasi Postman di Windows berlangsung 1 menit 14 detik. Satu permintaan dapat memeriksa status HTTP dan beberapa nilai respons sekaligus.*

**[Buka laporan dan 22 gambar pengujian](Milestone%202/pengujian_postman/README.md)** · [Rincian 69 permintaan](Milestone%202/docs/Daftar-permintaan.md) · [Pemeriksaan JWT](Milestone%202/bukti/jwt.txt) · [Pemeriksaan 26 rute privat](Milestone%202/bukti/privat.txt)

## Tim BitByBit

| Nama | NIM | Tanggung jawab |
| --- | --- | --- |
| Pandu Pradana Putra | 2400018246 | Ketua dan pengembang backend |
| Muhammad Rivan R | 2400018262 | Pengembang frontend |
| Betrand Erlangga | 2400018294 | Pengembang basis data |
| Erlangga Putra A | 2400018274 | Pengembang halaman pendukung dan penguji integrasi |

[Detail tugas setiap anggota per milestone](Milestone%201/Pembagian-Tugas.md)
