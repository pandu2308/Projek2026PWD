# Pembagian tugas Tim BitByBit

[Milestone 1](README.md) · [Rancangan sistem](Rancangan-Sistem.md) · [Dokumentasi API](../Milestone%202/docs/API.md)

Pembagian ini merupakan rencana kerja empat anggota Tim BitByBit. Riwayat commit dan pull request menunjukkan kontribusi aktual masing-masing anggota.

## Pandu Pradana Putra · 2400018246

**Ketua dan pengembang backend**

| Tahap | Tugas | Hasil yang diperiksa |
| --- | --- | --- |
| M1 | Susun alur akun dan transaksi, daftar rute, format permintaan dan aturan akses bersama tim. | Rancangan memisahkan rute publik dari rute privat. |
| M2 | Implementasikan API Laravel, JWT, validasi, pemeriksaan pemilik dan transaksi database. | Registrasi, login dan CRUD berfungsi. Token lama ditolak setelah logout. |
| M3 | Hubungkan alur masuk dan simpan transaksi dengan antarmuka bersama Rivan. | Ringkasan yang dibaca kembali sesuai dengan transaksi terakhir. |
| M4 | Atur konfigurasi server dan koordinasikan pengujian setelah rilis. | Server dapat dijalankan dari konfigurasi baru tanpa menyimpan rahasia di Git. |

## Muhammad Rivan R · 2400018262

**Pengembang frontend**

| Tahap | Tugas | Hasil yang diperiksa |
| --- | --- | --- |
| M1 | Siapkan Vite, rancang layar masuk dan buat simulasi batas kategori. | Build berhasil dan simulasi menampilkan sisa, tepat di batas serta kelebihan. |
| M2 | Cocokkan nama isian dan jenis data formulir dengan kontrak API bersama Pandu. | Isian nominal, tanggal, jenis transaksi dan pesan kesalahan memiliki padanan yang jelas. |
| M3 | Buat layar daftar, masuk, dompet, kategori dan transaksi. Hubungkan formulir ke API tanpa memuat ulang seluruh halaman. | Pengguna dapat menambah, mengoreksi dan menghapus catatan pada layar laptop serta ponsel. |
| M4 | Siapkan hasil build dan periksa pemuatan aset di server tujuan. | Halaman dan aset dapat dibuka kembali dari peramban baru. |

## Betrand Erlangga · 2400018294

**Pengembang basis data**

| Tahap | Tugas | Hasil yang diperiksa |
| --- | --- | --- |
| M1 | Rancang ERD, kunci asing, batas nominal, aturan pemilik dan periode anggaran. | Kelima tabel terhubung dan relasi transfer terlihat pada ERD. |
| M2 | Siapkan skema PostgreSQL, migrasi, indeks dan tiga view. | Saldo sesudah transfer, arus kas dan sisa anggaran cocok dengan perhitungan manual. |
| M3 | Cocokkan hasil filter bulan, kategori dan dompet pada antarmuka dengan kueri database. | Saldo tidak terhitung ganda dan transaksi yang dihapus tidak muncul dalam rekap. |
| M4 | Uji migrasi pada database kosong serta pencadangan dan pemulihan pada salinan uji. | Data uji dapat dipulihkan dan total saldonya sama. |

## Erlangga Putra A · 2400018274

**Pengembang halaman pendukung dan penguji integrasi**

| Tahap | Tugas | Hasil yang diperiksa |
| --- | --- | --- |
| M1 | Susun skenario akun kosong, anggaran terlampaui, transfer dan akses antar akun. | Setiap skenario memiliki masukan dan hasil yang diharapkan. |
| M2 | Jalankan koleksi Postman, periksa respons normal, 4xx dan 5xx, lalu pilih gambar bukti. | Setiap bukti menjelaskan skenario, status HTTP dan hasil pemeriksaan. |
| M3 | Buat halaman profil, ringkasan, riwayat dan anggaran bersama Rivan. Uji keadaan memuat, kosong dan gagal. | Perubahan nominal langsung memperbarui ringkasan dan tanda kelebihan anggaran. |
| M4 | Ulangi alur utama pada lingkungan rilis dan susun panduan demonstrasi. | Alur daftar hingga keluar dapat diulang, disertai catatan hasil dan perbaikan. |

## Cara bekerja di Git

1. Mulai dari `main` terbaru. Buat cabang pendek sesuai pekerjaan, misalnya `fitur/form-transaksi` atau `docs/erd`.
2. Periksa perubahan dengan `git diff`. Tambahkan berkas yang berkaitan dengan satu pekerjaan dan periksa `git diff --cached` sebelum commit.
3. Jelaskan perubahan, langkah uji dan hasilnya di pull request. Minta anggota yang memakai modul terkait untuk memeriksa hasilnya.
4. Setelah penggabungan, ulangi alur yang melibatkan lebih dari satu modul. Gunakan akun uji dan samarkan data pribadi pada gambar bukti.

Jika format transaksi berubah, Pandu dan Betrand memeriksa kontrak dan skema terlebih dahulu. Rivan menyesuaikan formulir, lalu Erlangga membandingkan angka di halaman, respons API dan hasil kueri.
