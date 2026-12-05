# 🖥️ ArTech
# DESKRIPSI
Website toko hardware komputer berbasis PHP native dan MySQL.
Pelanggan dapat membeli barang dagangan di katalog, dengan memasukkannya di keranjang lalu checkout dan melakukan pembayaran.
Admin dapat menambah, edit, atau menghapus barang dagangan yang ada.

# ⚙ FITUR
<table> 
  <tr> 
    <th align="center">👤 Pelanggan</th> 
    <th align="center">🛠️ Admin</th> 
    <th align="center">🔍 Cek Kompatibilitas</th> 
  </tr> 
  <tr> 
    <td valign="top"> 
      • Registrasi &amp; login<br> 
      • Katalog komponen (CPU, GPU, Motherboard, PSU, RAM)<br> 
      • Filter produk per tipe<br> 
      • Keranjang belanja<br> 
      • Checkout<br>
      • Pembayaran via midtrans (sandbox)<br>
      • Review &amp; rating produk 
    </td> 
    <td valign="top"> 
      • Dashboard daftar produk<br> 
      • Filter produk per tipe<br> 
      • Tambah produk<br> 
      • Edit harga, stok dan foto<br> 
      • Hapus produk 
    </td> 
    <td valign="top"> 
      • Cek kompatibilitas rakitan PC<br>  
      • Rekomendasi komponen pengganti otomatis 
    </td> 
  </tr> 
</table>

# 🚩 Cara Menjalankan

<ol>
  <li>
    Install <b>XAMPP</b> atau <b>WampServer</b>, lalu jalankan <b>Apache</b> dan <b>MySQL</b>.
  </li>
  <li>
    Download seluruh file pada repo ini (<b>Code → Download ZIP</b>), lalu ekstrak.
  </li>
  <li>
    Letakkan folder proyek di folder web server dengan nama bebas:
    <ul>
      <li>Jika menggunakan <b>XAMPP</b>, letakkan di folder <code>htdocs</code>, contoh: <code>htdocs/pbp-toko-komputer</code></li>
      <li>Jika menggunakan <b>WampServer</b>, letakkan di folder <code>www</code>, contoh: <code>www/pbp-toko-komputer</code></li>
    </ul>
  </li>
  <li>
    Buka phpMyAdmin (<code>http://localhost/phpmyadmin</code>), buat database bernama <code>fulldata</code>, lalu import file <code>database/fulldata.sql</code> yang ada di dalam folder repo dibagian database <code>...\database\fulldata.sql</code>.
  </li>
  <li>
    Buat akun di website midtrans <link>(https://midtrans.com/id)</link>.
  </li>
  <li>
    Buat server key melalui setting -> access key -> create server key.
  </li>
  <li>
    Simpan server key dan client key.
  </li>
  <li>
    Masukkan server key dan client key di file midtrans_config.php di folder koneksi.
  </li>
  <li>
    Buka <code>http://localhost/pbp-toko-komputer/</code> di browser.
  </li>
</ol>

# 📷 SCREENSHOTS
