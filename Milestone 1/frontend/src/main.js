import { periksaKategori } from './kategori.js'
import { hitungAnggaran } from './anggaran.js'

const elemen = id => document.getElementById(id)
const form = document.querySelector('form')
const hasil = document.querySelector('section')
const batas = elemen('batas')
const belanja = elemen('belanja')
const format = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 })
const rupiah = angka => 'Rp' + format.format(angka)

function tampilkan() {
  elemen('nama').textContent = elemen('kategori').value
  if (!form.matches(':valid') || Number(batas.value) === 0) {
    hasil.dataset.status = 'kesalahan'
    elemen('status').textContent = 'Periksa angka'
    elemen('nilai').textContent = '—'
    elemen('batang').style.width = '0%'
    elemen('persen').textContent = 'Batas minimal Rp1. Pengeluaran boleh Rp0.'
    elemen('ringkas').textContent = 'Isi kedua kolom dengan angka bulat hingga 12 digit.'
    return
  }

  const limit = Number(batas.value)
  const total = Number(belanja.value)
  const { sisa, terpakai, kelebihan } = hitungAnggaran(limit, total)
  hasil.dataset.status = sisa < 0 ? 'lebih' : 'normal'
  elemen('status').textContent = sisa < 0 ? 'Melebihi anggaran' : sisa === 0 ? 'Tepat di batas' : 'Sisa anggaran'
  elemen('nilai').textContent = rupiah(Math.abs(sisa))
  elemen('batang').style.width = Math.min(terpakai, 100) + '%'
  const persen = kelebihan < 0.005 ? 'kurang dari 0,01' : format.format(kelebihan)
  elemen('persen').textContent = format.format(terpakai) + '% terpakai'
    + (sisa < 0 ? ' · lebih ' + persen + '%' : '')
  elemen('ringkas').textContent = rupiah(total) + ' dari ' + rupiah(limit)
}

form.addEventListener('input', tampilkan)
form.addEventListener('submit', event => event.preventDefault())
const pilihan = elemen('kategori')
const inputBaru = elemen('baru')
const pesanBaru = elemen('pesan-baru')
const panelBaru = elemen('panel-baru')
const petunjukBaru = pesanBaru.textContent

function pesanKategori(masalah) {
  pesanBaru.textContent = masalah || petunjukBaru
  pesanBaru.toggleAttribute('data-error', Boolean(masalah))
  inputBaru.setAttribute('aria-invalid', String(Boolean(masalah)))
}

function tambahKategori() {
  const daftar = Array.from(pilihan.options, opsi => opsi.value)
  const { nama, masalah } = periksaKategori(inputBaru.value, daftar)
  pesanKategori(masalah)
  if (masalah) {
    inputBaru.focus()
    return
  }
  const opsi = new Option(nama, nama, false, true)
  opsi.dataset.baru = 'true'
  pilihan.add(opsi)
  pilihan.value = nama
  inputBaru.value = ''
  panelBaru.open = false
  pilihan.focus()
  tampilkan()
}

elemen('tambah').addEventListener('click', tambahKategori)
inputBaru.addEventListener('input', () => pesanKategori())
inputBaru.addEventListener('keydown', event => {
  if (event.key === 'Enter' && !event.isComposing) {
    event.preventDefault()
    tambahKategori()
  }
})
form.addEventListener('reset', () => {
  pilihan.querySelectorAll('option[data-baru]').forEach(opsi => opsi.remove())
  panelBaru.open = false
  pesanKategori()
  setTimeout(tampilkan, 0)
})

elemen('contoh').addEventListener('click', () => {
  batas.value = '50000'
  belanja.value = '60000'
  tampilkan()
})
tampilkan()
