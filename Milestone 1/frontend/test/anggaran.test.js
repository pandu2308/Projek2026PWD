import test from 'node:test'
import assert from 'node:assert/strict'
import { hitungAnggaran } from '../src/anggaran.js'

test('belum ada pengeluaran', () => {
  assert.deepEqual(hitungAnggaran(55000, 0), { sisa: 55000, terpakai: 0, kelebihan: 0 })
})

test('contoh anggaran dari pengujian transaksi', () => {
  const hasil = hitungAnggaran(55000, 25000)
  assert.equal(hasil.sisa, 30000)
  assert.equal(hasil.terpakai.toFixed(2), '45.45')
  assert.equal(hasil.kelebihan, 0)
})

test('tepat pada batas tidak dihitung sebagai kelebihan', () => {
  assert.deepEqual(hitungAnggaran(50000, 50000), { sisa: 0, terpakai: 100, kelebihan: 0 })
})

test('pemakaian 120% berarti kelebihan 20%', () => {
  assert.deepEqual(hitungAnggaran(50000, 60000), { sisa: -10000, terpakai: 120, kelebihan: 20 })
})

test('tolak batas nol, nilai negatif, pecahan dan angka di luar rentang', () => {
  for (const data of [[0, 0], [-1, 0], [5, -1], [0.5, 0], [5, NaN], [1e12, 1]]) {
    assert.throws(() => hitungAnggaran(...data), RangeError)
  }
})
