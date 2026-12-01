const express = require('express');
const db = require('./database');
const app = express();

app.use(express.json());
app.use(express.static('public'));

app.get('/api/produk', async (req, res) => {
    try {
        const [rows] = await db.query('SELECT * FROM produk');
        res.json(rows);
    } catch (err) {
        res.status(500).json({ pesan: 'Gagal mengambil data' });
    }
});

app.post('/api/produk', async (req, res) => {
    const { kode, nama, harga, stok } = req.body;
    if (!kode || !nama || !harga || !stok)
        return res.status(400).json({ pesan: 'Isi semua kolom' });
    try {
        await db.execute(
            'INSERT INTO produk (kode,nama,harga,stok) VALUES (?,?,?,?)',
            [kode, nama, harga, stok]
        );
        res.status(201).json({ pesan: 'Data ditambahkan' });
    } catch (err) {
        res.status(400).json({ pesan: 'Kode sudah ada / data salah' });
    }
});

app.put('/api/produk/:kode', async (req, res) => {
    const { nama, harga, stok } = req.body;

    if (stok == null || stok < 0)
    return res.status(400).json({ pesan: 'isi kuantitas stok dengan benar' });
    try {
        const [hasil] = await db.execute(
            'UPDATE produk SET stok=? WHERE kode=?',
            [stok, req.params.kode]
        );
        if (!hasil.affectedRows) return res.sendStatus(404);
        res.json({ pesan: 'Data diperbarui' });
    } catch (err) { res.sendStatus(500); }

    if (!nama || !harga || !stok)
    return res.status(400).json({ pesan: 'Isi semua kolom' });
    try {
        const [hasil] = await db.execute(
            'UPDATE produk SET nama=?,harga=?,stok=? WHERE kode=?',
            [nama, harga, stok, req.params.kode]
        );
        if (!hasil.affectedRows) return res.sendStatus(404);
        res.json({ pesan: 'Data diperbarui' });
    } catch (err) { res.sendStatus(500); }
});

app.delete('/api/produk/:kode', async (req, res) => {
    try {
        const [hasil] = await db.execute(
            'DELETE FROM produk WHERE kode=?', [req.params.kode]
        );
        if (!hasil.affectedRows) return res.sendStatus(404);
        res.json({ pesan: 'Data dihapus' });
    } catch (err) { res.sendStatus(500); }
});

app.listen(3000, () => console.log('Server is up on 3000'));