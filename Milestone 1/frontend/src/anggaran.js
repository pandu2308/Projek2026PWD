// Simulasi M1 menggunakan rupiah bulat, maksimal 12 digit per isian.
export function hitungAnggaran(batas, belanja) {
  const valid = n => Number.isInteger(n) && n >= 0 && n < 1e12
  if (!valid(batas) || batas === 0 || !valid(belanja)) {
    throw new RangeError('Batas harus positif dan pengeluaran minimal nol.')
  }

  const sisa = batas - belanja
  return {
    sisa,
    terpakai: (belanja / batas) * 100,
    kelebihan: (Math.max(0, -sisa) / batas) * 100,
  }
}
