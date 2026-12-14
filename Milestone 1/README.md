# Milestone 1 · Perencanaan dan setup lingkungan

**DompetKu** · Tim BitByBit · Pemrograman Web Dinamis 2026

[Beranda proyek](../README.md) · [Rancangan sistem](Rancangan-Sistem.md) · [Pembagian tugas](Pembagian-Tugas.md) · [Lanjut ke M2](../Milestone%202/README.md)

## Dokumen Perencanaan & Desain Sistem (Milestone 1)

| Mata kuliah | Nama kelompok | Topik proyek |
| --- | --- | --- |
| Pemrograman Web Dinamis 2026 | Tim BitByBit | DompetKu · Sistem pengelolaan keuangan pribadi berbasis web |

## 1. Identitas Kelompok

| Posisi | Nama | NIM | Peran dalam proyek |
| --- | --- | --- | --- |
| Ketua | Pandu Pradana Putra | 2400018246 | Mengembangkan REST API Laravel dan autentikasi JWT serta mengoordinasikan integrasi. |
| Anggota 1 | Muhammad Rivan R | 2400018262 | Menyiapkan Vite dan mengembangkan antarmuka serta formulir transaksi. |
| Anggota 2 | Betrand Erlangga | 2400018294 | Merancang ERD, skema PostgreSQL dan kueri perhitungan saldo. |
| Anggota 3 | Erlangga Putra A | 2400018274 | Mengembangkan halaman pendukung, menguji integrasi dan mendokumentasikan hasilnya. |

[Rencana kerja dan hasil yang diperiksa per anggota](Pembagian-Tugas.md)

## 2. Rancangan Aplikasi Web

**Judul aplikasi** · DompetKu

**Deskripsi singkat**

DompetKu membantu pengguna mencatat arus kas, memindahkan uang antardompet dan memantau anggaran per kategori. M1 mendefinisikan perilaku aplikasi, merancang hubungan data dan menyiapkan proyek Vite. Rancangan ini diselaraskan dengan skema PostgreSQL yang dipakai pada M2.

Pengguna membuat akun, menyiapkan dompet, lalu mencatat pendapatan dan pengeluaran. Setiap akun memiliki kategori sendiri, misalnya Makan, Transportasi dan Hiburan. Pengguna dapat menentukan batas belanja setiap bulan dan melihat persentase yang sudah terpakai.

Sebagai contoh, jika batas Makan Rp50.000 dan pengeluaran mencapai Rp60.000, DompetKu menampilkan pemakaian **120%** atau kelebihan **Rp10.000 (20%)**. Transaksi tetap dapat dicatat selama saldo dompet mencukupi. Transfer antardompet hanya memindahkan saldo dan tidak menambah pendapatan bulanan.

### Stack teknologi

| Bagian | Teknologi dan fungsi |
| --- | --- |
| Backend | PHP 8.4 dan Laravel 13 menyediakan REST API dengan awalan `/api`. [Pustaka `firebase/php-jwt`](../Milestone%202/backend/composer.json) menangani penerbitan dan verifikasi JWT. |
| Frontend | HTML, CSS dan JavaScript dengan [Vite 8](frontend/package.json). Simulasi M1 menghitung anggaran langsung di peramban. |
| Basis data | PostgreSQL lokal menyimpan data tiap akun. Laravel mengaksesnya melalui `pdo_pgsql`. Tim memeriksa tabel dan hasil kueri dengan pgAdmin. |
| Pengujian | Node.js menjalankan uji perhitungan anggaran. Postman menguji permintaan dan respons API pada M2. |

Dalam rancangan aplikasi, klien mengirim data ke REST API dalam format JSON. Sesudah login, klien menyertakan JWT saat meminta data pribadi. Server memeriksa token dan membatasi kueri pada data pengguna yang sedang masuk. [Rancangan sistem](Rancangan-Sistem.md) menjelaskan alur transaksi dan tiga layar utama.

## 3. Desain Basis Data (ERD)

[Lihat diagram di halaman ini](#desain-basis-data) · [Buka ERD ukuran penuh](database/ERD-DompetKu.svg) · [Baca skema PostgreSQL](../Milestone%202/backend/database/sql/dompetku.sql)

### Skema relasi dasar

Satu baris pada tabel induk dapat terhubung dengan nol atau banyak baris pada tabel anak (1 ke banyak). Contohnya, akun baru dapat memiliki dompet tanpa transaksi.

| Induk | Anak | Arti relasi |
| --- | --- | --- |
| `users` | `wallets` | Satu pengguna dapat memiliki beberapa dompet. |
| `users` | `categories` | Setiap pengguna mengatur kategori miliknya. |
| `users` | `transactions` | Setiap transaksi dimiliki satu pengguna. |
| `users` | `budgets` | Satu pengguna dapat menetapkan anggaran untuk beberapa kategori dan bulan. |
| `wallets` | `transactions` | `wallet_id` menunjuk dompet utama pada setiap transaksi. |
| `wallets` | `transactions` | `destination_wallet_id` menunjuk dompet tujuan khusus transfer. |
| `categories` | `transactions` | Pemasukan dan pengeluaran memakai kategori yang sesuai jenisnya. Transfer tidak memakai kategori. |
| `categories` | `budgets` | Satu kategori pengeluaran dapat memiliki satu anggaran tiap bulan. |

### Struktur tabel awal

Kelima tabel berikut sudah diterapkan pada backend M2. Setiap tabel memiliki `id` bertipe `BIGINT` sebagai kunci utama yang dihasilkan otomatis, serta `created_at` dan `updated_at` bertipe `TIMESTAMPTZ` untuk mencatat waktu pembuatan dan perubahan. Pada empat tabel keuangan, `user_id` bertipe `BIGINT` merupakan kunci asing yang merujuk ke `users.id`.

#### 1. `users` · Akun dan autentikasi

| Kolom | Tipe PostgreSQL | Fungsi dan aturan |
| --- | --- | --- |
| `nama` | `VARCHAR(120)` | Nama pemilik akun. |
| `email` | `VARCHAR(255)` | Alamat login unik tanpa membedakan huruf besar dan kecil. |
| `password_hash` | `VARCHAR(255)` | Hash kata sandi, wajib tersedia untuk akun aktif. |
| `is_active` | `BOOLEAN` | Status akun, nilai awal `true`. |
| `token_version` | `INTEGER` | Versi sesi dimulai dari 1 dan bertambah saat pengguna keluar atau mengganti kata sandi. |

#### 2. `wallets` · Dompet

| Kolom | Tipe PostgreSQL | Fungsi dan aturan |
| --- | --- | --- |
| `nama` | `VARCHAR(80)` | Nama dompet harus unik untuk setiap pemilik. |
| `wallet_type` | `VARCHAR(16)` | Jenis dompet berupa `cash`, `bank` atau `ewallet`. |
| `opening_balance` | `NUMERIC(18,2)` | Saldo awal minimal nol dengan nilai bawaan nol. |
| `opening_date` | `DATE` | Tanggal pembukaan dompet. |
| `is_active` | `BOOLEAN` | Bernilai `true` saat dibuat dan `false` setelah diarsipkan. |

#### 3. `categories` · Kategori pemasukan dan pengeluaran

| Kolom | Tipe PostgreSQL | Fungsi dan aturan |
| --- | --- | --- |
| `nama` | `VARCHAR(80)` | Nama kategori, misalnya Gaji atau Makan. |
| `kind` | `VARCHAR(8)` | Jenis kategori berupa `income` atau `expense`. Gabungan pemilik, nama dan jenis harus unik. |
| `is_active` | `BOOLEAN` | Nilai awal `true`. Kategori dapat diarsipkan tanpa menghilangkan riwayatnya. |

#### 4. `transactions` · Transaksi keuangan

| Kolom | Tipe PostgreSQL | Fungsi dan aturan |
| --- | --- | --- |
| `wallet_id` | `BIGINT` | Dompet utama milik pengguna. Pada transfer, kolom ini menunjuk dompet asal. |
| `destination_wallet_id` | `BIGINT` | Wajib untuk transfer ke dompet lain milik pengguna yang sama. Kosong untuk transaksi lain. |
| `category_id` | `BIGINT` | Wajib untuk pemasukan dan pengeluaran. Kosong untuk transfer. |
| `kind` | `VARCHAR(8)` | Jenis transaksi berupa `income`, `expense` atau `transfer`. |
| `amount` | `NUMERIC(18,2)` | Nominal harus lebih besar dari nol. |
| `occurred_on` | `DATE` | Tanggal terjadinya transaksi. |
| `note` | `VARCHAR(500)` | Catatan opsional. |
| `deleted_at` | `TIMESTAMPTZ` | Waktu penghapusan logis. Transaksi yang telah dihapus tidak masuk perhitungan saldo. |

#### 5. `budgets` · Anggaran bulanan

| Kolom | Tipe PostgreSQL | Fungsi dan aturan |
| --- | --- | --- |
| `category_id` | `BIGINT` | Kategori pengeluaran milik pengguna. |
| `category_kind` | `VARCHAR(8)` | Nilai tetap `expense` agar hanya kategori pengeluaran yang menerima anggaran. |
| `period_start` | `DATE` | Tanggal pertama bulan anggaran. Kombinasi pemilik, kategori dan bulan harus unik. |
| `amount` | `NUMERIC(18,2)` | Batas pengeluaran harus lebih besar dari nol. |

Kunci asing gabungan menyertakan `user_id` saat transaksi merujuk ke dompet atau kategori dan saat anggaran merujuk ke kategori. Dengan demikian, transaksi satu akun tidak dapat memakai dompet akun lain. [Dokumentasi basis data](database/README.md) merinci pasangan kolom dan tiga *view* untuk saldo, arus kas dan realisasi anggaran.

## 4. Repositori & Inisialisasi Proyek

**Tautan repositori GitHub** · [pandu2308/Projek2026PWD](https://github.com/pandu2308/Projek2026PWD)

**Cabang utama** · `main`

**Inisialisasi frontend** · [Commit `c20fced` untuk Vite dan pengujian anggaran](https://github.com/pandu2308/Projek2026PWD/commit/c20fcede9d2b4c87c62f78e9ee5ff93c781c3d73)

**Akses dosen** · Ketua kelompok perlu memastikan dosen menerima undangan kolaborator melalui pengaturan repositori GitHub.

### Status setup lingkungan

- Tim memakai satu repositori (*monorepo*) dengan folder terpisah untuk setiap milestone. Kode sumber dan dokumentasi berada di cabang `main`.
- Pada **frontend M1**, Vite sudah diinisialisasi menggunakan Node.js dan npm. Kelima [tes perhitungan anggaran](frontend/test/anggaran.test.js) lulus dan perintah `npm run build` berhasil. [Petunjuk menjalankan Vite](#menjalankan-vite) tersedia di bawah.
- Pada **backend M2**, Laravel terhubung ke PostgreSQL lokal. [Migrasi](../Milestone%202/backend/database/migrations/2026_12_01_000000_create_dompetku.php) membuat lima tabel aplikasi dan tiga *view*. Pengujian memakai halaman lokal dan [koleksi Postman](../Milestone%202/postman/).
- Simulasi Vite masih memakai data contoh. Tim merencanakan **integrasi M3** untuk menghubungkan formulir dan ringkasan pengguna dengan API Laravel.

### Struktur folder repositori

Berikut folder dan berkas utama yang menghubungkan rancangan M1 dengan implementasi M2.

```text
Projek2026PWD/
├── Milestone 1/
│   ├── README.md                  # Laporan perencanaan dan desain
│   ├── Rancangan-Sistem.md        # Alur pengguna dan rancangan layar
│   ├── Pembagian-Tugas.md         # Peran dan rencana kerja tim
│   ├── database/
│   │   ├── ERD-DompetKu.svg       # Diagram relasi lima tabel
│   │   └── README.md              # Kunci, aturan data dan contoh kueri
│   └── frontend/
│       ├── index.html             # Halaman simulasi anggaran
│       ├── package.json           # Dependensi dan perintah npm
│       ├── package-lock.json      # Versi paket untuk instalasi ulang
│       ├── src/                   # Logika perhitungan dan tampilan
│       ├── test/                  # Pengujian perhitungan
│       ├── docs/                  # Gambar tampilan laptop dan ponsel
│       └── README.md              # Panduan penggunaan Vite
├── Milestone 2/
│   ├── backend/
│   │   ├── app/Http/Controllers/  # Pengolahan permintaan API
│   │   ├── app/Http/Middleware/   # Pemeriksaan JSON dan JWT
│   │   ├── app/Support/           # Token, validasi dan saldo
│   │   ├── database/migrations/   # Migrasi Laravel
│   │   ├── database/sql/          # Skema PostgreSQL
│   │   └── routes/api.php         # Daftar rute API
│   ├── docs/                      # Kontrak API dan keamanan
│   ├── postman/                   # Koleksi dan konfigurasi uji
│   ├── pengujian_postman/         # Laporan dan gambar hasil uji
│   └── README.md                  # Panduan menjalankan backend
├── .gitignore                     # Pengecualian berkas lokal
└── README.md                      # Beranda proyek
```

---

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
