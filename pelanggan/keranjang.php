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

if (isset($_POST['checkout']) && !empty($_SESSION['keranjang'])) {
    $user_id = $_SESSION['user_id'];
    $total   = 0;
    $items   = [];

    foreach ($_SESSION['keranjang'] as $key => $item) {
        $tipe    = mysqli_real_escape_string($koneksi, $item['part_type']);
        $part_id = (int) $item['part_id'];
        $qty     = (int) $item['qty'];

        $r = mysqli_query($koneksi, "SELECT harga, stok FROM `$tipe` WHERE id = $part_id");
        if ($r && $row = mysqli_fetch_assoc($r)) {
            if ($qty > $row['stok']) $qty = $row['stok'];
            if ($qty > 0) {
                $items[$key] = ['tipe' => $tipe, 'part_id' => $part_id, 'qty' => $qty, 'harga' => $row['harga']];
                $total += $qty * $row['harga'];
            }
        }
    }

    if ($total > 0) {
        mysqli_begin_transaction($koneksi);
        try {
            mysqli_query($koneksi, "INSERT INTO orders (user_id, total) VALUES ($user_id, $total)");
            $order_id = mysqli_insert_id($koneksi);

            foreach ($items as $item) {
                $tipe    = $item['tipe'];
                $part_id = $item['part_id'];
                $qty     = $item['qty'];
                $harga   = $item['harga'];

                $p = mysqli_query($koneksi, "SELECT id FROM products WHERE part_type = '$tipe' AND part_id = $part_id");
                if ($p && $prow = mysqli_fetch_assoc($p)) {
                    $pid = $prow['id'];
                } else {
                    mysqli_query($koneksi, "INSERT INTO products (part_type, part_id, price, stock) VALUES ('$tipe', $part_id, $harga, 0)");
                    $pid = mysqli_insert_id($koneksi);
                }

                mysqli_query($koneksi, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, $pid, $qty, $harga)");
                mysqli_query($koneksi, "UPDATE `$tipe` SET stok = stok - $qty WHERE id = $part_id");
            }

            mysqli_commit($koneksi);
            $_SESSION['keranjang'] = [];
            header("Location: keranjang.php?success=1");
            exit;
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
        }
    }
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
    <title>Keranjang - Toko Komputer</title>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">🖥️ Toko Komputer</span>
    <div class="d-flex align-items-center gap-3">
        <span class="text-white">Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="katalog.php" class="btn btn-outline-light btn-sm">← Lanjut Belanja</a>
        <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4" style="max-width: 850px;">

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Pesanan berhasil dibuat! Terima kasih sudah berbelanja.</div>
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

        <div class="d-flex justify-content-between align-items-center mt-3">
            <button type="submit" name="update" class="btn btn-outline-secondary">Update Keranjang</button>
            <div class="text-end">
                <p class="fs-5 fw-bold mb-2">Total: Rp <?= number_format($grand_total, 0, ',', '.') ?></p>
                
                <button type="button" class="btn btn-success px-4"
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
