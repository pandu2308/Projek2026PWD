// Nama mengikuti batas antarmuka simulasi. Label ditampilkan sebagai teks.
export function periksaKategori(input, daftar) {
  const rapikan = nilai => nilai.normalize('NFC').trim().replace(/\s+/gu, ' ')
  const nama = rapikan(input)
  if (!nama) return { masalah: 'Isi nama kategori dulu.' }
  if (nama.length > 40) return { masalah: 'Nama maksimal 40 karakter.' }
  if (/[<>\p{Cc}]/u.test(nama)) return { masalah: 'Gunakan teks biasa tanpa tanda < atau >.' }
  const kunci = nilai => rapikan(nilai).toLocaleLowerCase('id-ID')
  if (daftar.some(item => kunci(item) === kunci(nama))) {
    return { masalah: 'Kategori sudah ada. Pilih dari daftar di atas.' }
  }
  return { nama }
}
