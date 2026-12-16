import test from 'node:test'
import assert from 'node:assert/strict'
import { periksaKategori } from '../src/kategori.js'

const cek = nama => periksaKategori(nama, ['Makan', 'Alat Tulis', 'Kafé'])

test('spasi luar dan spasi berulang dirapikan', () => {
  assert.equal(cek('  Buku   Kuliah  ').nama, 'Buku Kuliah')
})
test('nama kosong ditolak', () => {
  assert.match(cek('   ').masalah, /Isi nama/)
})
test('nama yang sudah ada ditolak meski ejaan kapital atau spasi berbeda', () => {
  for (const nama of ['mAKAn', '  ALAT   tulis ', 'KAFe\u0301']) {
    assert.match(cek(nama).masalah, /sudah ada/)
  }
})
test('nama dengan tanda kurung sudut ditolak', () => {
  assert.match(cek('<b>Buku</b>').masalah, /teks biasa/)
})
test('40 karakter diterima dan 41 ditolak', () => {
  assert.equal(cek('a'.repeat(40)).nama.length, 40)
  assert.match(cek('a'.repeat(41)).masalah, /40 karakter/)
})
test('nama dengan apostrof atau ampersand tetap utuh', () => {
  assert.equal(cek("Buku & Al-Qur'an").nama, "Buku & Al-Qur'an")
})
