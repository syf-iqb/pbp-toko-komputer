<?php
session_start();
include '../koneksi/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}
if ($_SESSION['role'] === 'admin') {
    header("Location: ../admin/dashboard.php");
    exit;
}

if (!isset($_SESSION['keranjang'])) $_SESSION['keranjang'] = [];

if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $key => $qty) {
        $qty = (int) $qty;
        if ($qty <= 0) {
            unset($_SESSION['keranjang'][$key]);
        } elseif (isset($_SESSION['keranjang'][$key])) {
            $_SESSION['keranjang'][$key]['qty'] = $qty;
        }
    }
    header("Location: keranjang.php");
    exit;
}

if (isset($_GET['hapus'])) {
    unset($_SESSION['keranjang'][$_GET['hapus']]);
    header("Location: keranjang.php");
    exit;
}

$items_detail = [];
$grand_total  = 0;


foreach ($_SESSION['keranjang'] as $key => $item) {
    $tipe    = mysqli_real_escape_string($koneksi, $item['part_type']);
    $part_id = (int) $item['part_id'];
    $qty     = (int) $item['qty'];

    $r = mysqli_query($koneksi, "SELECT nama, harga, stok FROM `$tipe` WHERE id = $part_id");
    if ($r && $row = mysqli_fetch_assoc($r)) {
        $sub          = $qty * $row['harga'];
        $grand_total += $sub;
        $items_detail[] = [
            'key'       => $key,
            'part_type' => $tipe,
            'nama'      => $row['nama'],
            'qty'       => $qty,
            'harga'     => $row['harga'],
            'stok'      => $row['stok'],
            'sub'       => $sub,
        ];
    }
}
$_SESSION['grand_total'] = $grand_total;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Keranjang - ArTech Computer Shop</title>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-md navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">🖥️ ArTech Computer Shop</span>

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#menuNav"
            aria-controls="menuNav" aria-expanded="false" aria-label="Buka menu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="menuNav">
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-2 pt-3 pt-md-0">
            <span class="text-white">Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="../pelanggan/katalog.php" class="btn btn-outline-light btn-sm">🛍️ Katalog</a>
            <a href="../Fitur/compability.php" class="btn btn-outline-light btn-sm">🖥️ Cek Kompabilitas</a>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>


<div class="container mt-4" style="max-width: 850px;">

    <?php $bayar = $_GET['bayar'] ?? ''; ?>
    <?php if ($bayar === 'paid'): ?>
        <div class="alert alert-success">Pembayaran berhasil! Terima kasih sudah berbelanja.</div>
    <?php elseif ($bayar === 'pending'): ?>
        <div class="alert alert-warning">Pembayaran belum selesai. Selesaikan pembayaranmu sebelum waktunya habis.</div>
    <?php elseif ($bayar === 'cancelled'): ?>
        <div class="alert alert-danger">Pembayaran gagal atau dibatalkan. Stok sudah dikembalikan.</div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['pending_order_id'])): ?>
        <div class="alert alert-warning d-flex justify-content-between align-items-center">
            <span>Kamu punya pesanan yang menunggu pembayaran.</span>
            <a href="pembayaran.php" class="btn btn-warning btn-sm">Lanjutkan Pembayaran</a>
        </div>
    <?php endif; ?>

    <h4 class="mb-3">🛒 Keranjang Belanja</h4>

    <?php if (empty($items_detail)): ?>
        <div class="text-center text-muted mt-5">
            <p>Keranjang kamu kosong.</p>
            <a href="katalog.php" class="btn btn-primary">Lihat Katalog</a>
        </div>
    <?php else: ?>

    <form method="POST">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Produk</th>
                            <th>Harga Satuan</th>
                            <th style="width:120px;">Jumlah</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items_detail as $item): ?>
                        <tr>
                            <td>
                                <span class="badge bg-secondary text-uppercase me-1"><?= $item['part_type'] ?></span>
                                <?= htmlspecialchars($item['nama']) ?>
                            </td>
                            <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                            <td>
                                <input type="number"
                                       name="qty[<?= htmlspecialchars($item['key']) ?>]"
                                       value="<?= $item['qty'] ?>"
                                       min="0" max="<?= $item['stok'] ?>"
                                       class="form-control form-control-sm">
                            </td>
                            <td>Rp <?= number_format($item['sub'], 0, ',', '.') ?></td>
                            <td>
                                <a href="?hapus=<?= urlencode($item['key']) ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Hapus item ini?')">✕</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <p class="fs-5 fw-bold text-end mt-3 mb-3">Total: Rp <?= number_format($grand_total, 0, ',', '.') ?></p>

        <div class="row g-2 justify-content-md-end">
            <div class="col-6 col-md-auto">
            <button type="submit" name="update" class="btn btn-outline-secondary w-100">
             Update Keranjang
            </button>
            </div>
            <div class="col-6 col-md-auto">
                <button type="button" class="btn btn-success px-md-4 w-100"
                onclick="if (confirm('Lanjutkan checkout?')) location.href='pembayaran.php'">
                 Pilih Metode Pembayaran
                </button>
            </div>
        </div>
        </form>

<?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
