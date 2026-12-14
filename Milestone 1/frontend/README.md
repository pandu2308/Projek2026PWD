# Simulasi anggaran DompetKu

[Milestone 1](../README.md) · [Rancangan sistem](../Rancangan-Sistem.md) · [Skema data](../database/README.md)

Halaman ini memperlihatkan cara DompetKu menghitung pemakaian anggaran satu kategori. Vite menjalankan halaman HTML, CSS dan JavaScript di komputer lokal. Semua perhitungan berlangsung di peramban. Memuat ulang halaman mengembalikan contoh awal.

![Simulasi dengan batas Rp55.000 dan pengeluaran Rp25.000](docs/simulasi.png)

*Gambar 1. Anggaran Makan terpakai 45,45%. Pengguna masih dapat membelanjakan Rp30.000 sebelum mencapai batas.*

## Menjalankan di VS Code

Gunakan Node.js 24 dan npm. Buka terminal di folder yang memuat berkas `package.json` ini. Jika terminal masih di akar repositori, jalankan `cd "Milestone 1/frontend"` terlebih dahulu.

```sh
npm ci
npm run dev
```

Buka alamat **Local** yang muncul di terminal, biasanya [127.0.0.1:5173](http://127.0.0.1:5173/). Gunakan `Ctrl+C` untuk menghentikan Vite. Simulasi bisa berjalan tanpa PHP atau PostgreSQL.

## Mencoba perhitungan

Pilih kategori, lalu isi angka rupiah bulat tanpa pemisah ribuan. Pilihan kategori memberi label pada satu simulasi. Untuk mencoba contoh terakhir, tekan **Coba melebihi batas**.

| Batas | Pengeluaran | Terpakai | Hasil |
| ---: | ---: | ---: | --- |
| Rp55.000 | Rp0 | 0% | Sisa Rp55.000 |
| Rp55.000 | Rp25.000 | 45,45% | Sisa Rp30.000 |
| Rp50.000 | Rp50.000 | 100% | Tepat di batas |
| Rp50.000 | Rp60.000 | 120% | Lebih Rp10.000 atau 20% |

<details>
<summary>Lihat contoh di layar ponsel</summary>

<img src="docs/melebihi-batas.png" width="320" alt="Simulasi di layar sempit menunjukkan pemakaian 120 persen dan kelebihan Rp10.000">

*Gambar 2. Batang terisi penuh, sedangkan teks tetap menunjukkan pemakaian 120%. Tombol Atur ulang mengembalikan kategori Makan dan nominal awal.*

</details>

## Memeriksa hasil

Jalankan dari direktori yang sama.

```sh
npm test
npm run build
npm run preview
```

- [Lima tes](test/anggaran.test.js) memeriksa pengeluaran nol, pemakaian sebagian, tepat di batas, kelebihan, serta masukan yang tidak sah.
- [Fungsi perhitungan](src/anggaran.js) menghasilkan sisa, persentase pemakaian dan persentase kelebihan. [Kode tampilan](src/main.js) menyesuaikan teks dan panjang batang saat angka berubah.
- Vite membuat folder `dist/` saat proses build. Buka alamat yang ditampilkan oleh perintah preview untuk memeriksa hasilnya.

Untuk mencoba penyimpanan transaksi dan autentikasi dengan server lokal, ikuti [panduan API M2](../../Milestone%202/README.md).
