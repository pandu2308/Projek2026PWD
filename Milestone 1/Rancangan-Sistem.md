# Rancangan sistem DompetKu

[Milestone 1](README.md) · [ERD dan aturan data](database/README.md) · [Kontrak API M2](../Milestone%202/docs/API.md)

## 1. Masalah dan tujuan

Pengguna yang membayar dengan uang tunai, rekening bank dan dompet elektronik perlu mengetahui dua hal setiap bulan. Berapa saldo yang masih tersedia di semua dompet? Berapa yang masih boleh dibelanjakan untuk tiap kategori?

DompetKu mencatat uang masuk dan keluar pada dompet yang dipilih. Jika pengguna memindahkan Rp10.000 dari tunai ke bank, saldo tiap dompet berubah, tetapi jumlah uang dan pendapatan bulan itu tetap. Pemisahan ini mencegah transfer dihitung sebagai pengeluaran atau pemasukan tambahan.

## 2. Pengguna dan lingkup

| Pengguna | Kebutuhan | Hasil yang diharapkan |
| --- | --- | --- |
| Pengunjung | Membuat akun atau masuk | Pendaftaran menerima nama, email dan kata sandi. Pengguna masuk memakai email dan kata sandi. |
| Pengguna yang sudah masuk | Menyiapkan dompet dan kategori | Akun baru memulai pencatatan tanpa transaksi. Pengguna bisa memberi nama kategori sendiri, seperti Makan dan Hiburan. |
| Pengguna yang sudah masuk | Mencatat, membaca, mengoreksi atau menghapus transaksi | Perubahan yang sah memperbarui saldo. Koreksi mempertahankan ID transaksi. |
| Pengguna yang sudah masuk | Mengatur batas bulanan dan mengecek pemakaian | Pengeluaran dibandingkan dengan batas kategori pada bulan yang dipilih. |
| Pengguna yang sudah masuk | Melihat ringkasan, mengubah profil atau keluar | Pengguna hanya melihat data sendiri. Keluar atau mengganti kata sandi mengakhiri sesi lama. |

Nominal merupakan catatan pribadi yang dimasukkan pengguna. Transfer hanya memindahkan saldo dalam pembukuan DompetKu. Sistem tidak mengirim uang melalui layanan bank.

## 3. Rancangan komponen

| Komponen | Tanggung jawab | Bukti di repositori |
| --- | --- | --- |
| Antarmuka awal | Menguji isian dan umpan balik persentase dengan data contoh di peramban | [Simulasi Vite M1](frontend/README.md) |
| Klien API | Mengirim permintaan JSON, menyertakan JWT dan menampilkan respons | [Halaman uji M2](../Milestone%202/uji.js) dan [Postman](../Milestone%202/postman/) |
| API Laravel | Memilih rute, memeriksa autentikasi, memvalidasi masukan, membatasi akses dan memproses transaksi | [Rute API](../Milestone%202/backend/routes/api.php) dan [pengendali](../Milestone%202/backend/app/Http/Controllers/) |
| PostgreSQL | Menjaga relasi pemilik dan menghitung saldo serta realisasi anggaran | [Lima tabel dan tiga view](database/README.md) |

Simulasi M1 berdiri sendiri. Akses data melalui API sudah dapat diuji dengan klien M2. Integrasi antarmuka pengguna dengan API menjadi pekerjaan M3.

## 4. Alur pencatatan pengeluaran

```mermaid
flowchart TD
    A["Kirim data pengeluaran"] --> B{"JWT berlaku?"}
    B -->|Tidak| C["Masuk kembali · 401"]
    B -->|Ya| D{"Isian dan pemilik sesuai?"}
    D -->|Tidak| E["Perbaiki isian · 422"]
    D -->|Ya| F{"Saldo cukup?"}
    F -->|Tidak| G["Batalkan perubahan · 422"]
    F -->|Ya| H["Simpan transaksi · 201"]
    H --> I["Perbarui saldo dan riwayat"]
    I --> J{"Anggaran kategori bulan ini"}
    J -->|Belum ada| K["Tawarkan pengaturan batas"]
    J -->|Dalam batas| L["Tampilkan sisa dan pemakaian"]
    J -->|Terlampaui| M["Tampilkan jumlah dan persentase kelebihan"]
```

*Gambar 1. Saldo dompet menentukan apakah pengeluaran dapat disimpan. Batas kategori menentukan keterangan yang ditampilkan setelah transaksi berhasil.*

## 5. Rancangan layar utama

| Layar | Isian atau tindakan | Umpan balik |
| --- | --- | --- |
| Daftar dan masuk | Nama saat daftar, email dan kata sandi | Tampilkan kesalahan pada isian. Setelah masuk, tampilkan data milik akun tersebut. |
| Ringkasan dan transaksi | Buat dompet, catat pendapatan bulan ini, pilih jenis transaksi dan isi nominal | Akun kosong menampilkan Rp0. Tampilkan saldo gabungan, pemasukan, pengeluaran dan riwayat setelah pencatatan. |
| Anggaran | Buat atau pilih kategori pengeluaran dan tentukan batas bulanan | Tampilkan nominal tersisa, tepat di batas atau kelebihan. Gunakan teks dan angka agar status tetap terbaca tanpa melihat warna. |

## 6. Contoh perhitungan

Seorang pengguna membuat dompet bersaldo awal Rp0, lalu mencatat pendapatan Rp1.000.000. Ia menetapkan batas Makan Rp250.000. Setelah membayar Rp200.000 dan Rp100.000 untuk makan, hasilnya sebagai berikut.

| Besaran | Perhitungan | Hasil |
| --- | --- | ---: |
| Saldo dompet | Rp1.000.000 − Rp300.000 | Rp700.000 |
| Sisa anggaran Makan | Rp250.000 − Rp300.000 | −Rp50.000 |
| Pemakaian | Rp300.000 ÷ Rp250.000 × 100% | 120% |
| Kelebihan | Rp50.000 ÷ Rp250.000 × 100% | 20% |

Tampilan memberi keterangan **Melebihi anggaran Rp50.000 (20%)**. Jika anggaran belum dibuat, halaman dapat menawarkan pembuatan anggaran tanpa menghitung persentase.

## 7. Perlindungan data dan kriteria penerimaan

- Simpan hash kata sandi. Respons profil hanya memuat ID, nama dan email. JWT berlaku satu jam dan tidak boleh ditulis di dokumentasi atau log publik.
- Periksa kepemilikan data pada server. Jika akun B meminta dompet milik A melalui ID, API mengembalikan 404 tanpa membuka isinya.
- Batalkan perubahan yang membuat saldo negatif. Setelah pembatalan, nilai saldo dan data transaksi sebelumnya harus tetap sama.
- Gunakan parameter kueri untuk nilai masukan, validasi kolom teks dan tampilkan data pengguna sebagai teks. Pesan gangguan server tidak boleh menampilkan detail koneksi.
- Bedakan kondisi memuat, data kosong, kegagalan validasi dan sesi berakhir pada antarmuka yang akan diintegrasikan.

Lihat [implementasi keamanan](../Milestone%202/docs/Keamanan.md), [daftar skenario](../Milestone%202/docs/Daftar-permintaan.md) dan [bukti pengujian M2](../Milestone%202/pengujian_postman/README.md) untuk menelusuri hasil penerapan rancangan ini.
