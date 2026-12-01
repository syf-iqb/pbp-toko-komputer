const API = '/api/produk';
const $ = id => document.getElementById(id);
let barang = [];

const pilih = $('pilih'); 
const jumlah = $('jumlah');
const beli = $('beli');
const pesan = $('pesan');

function tampilPesan(teks) {
  pesan.textContent = teks;
}

async function muatData() {
  try {
    const res = await fetch(API);
    if (!res.ok) throw new Error('Gagal mengambil data');

    barang = await res.json();

    barang.forEach(item => {
      const elemenStok = $(`stok-${item.kode}`);
      if (elemenStok) {
      elemenStok.textContent = item.stok;
      }
    });
    
    pilih.innerHTML = '';
    barang.forEach(item => {
      const option = document.createElement('option');
      option.value = item.kode;
      option.textContent = `${item.nama}`;
      pilih.appendChild(option);
    });
  } catch (error) {
    tampilPesan(error.message);
  }
}

beli.addEventListener('click', async (e) => {
  e.preventDefault();
    const barangdipilih = pilih.value;
    const barangDipilih = barang.find(item => item.kode === barangdipilih);

    if (!barangDipilih) return;
        const banyak = parseInt(jumlah.value, 10) || 1;
    if (barangDipilih.stok < banyak) {
        tampilPesan(`Stok tidak mencukupi! Sisa stok: ${barangDipilih.stok}`);
    return;
    }
    const stokbaru = barangDipilih.stok - banyak;
    try {
        const url = `${API}/${encodeURIComponent(barangdipilih)}`;
        const res = await fetch(url, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ stok: stokbaru })
    });

    if (!res.ok) throw new Error('Gagal memperbarui stok');
        tampilPesan(`Berhasil membeli ${banyak} ${barangDipilih.nama}!`);
    jumlah.value = '';
    await muatData();
    } catch (err) {tampilPesan(err.message);}
});

muatData();