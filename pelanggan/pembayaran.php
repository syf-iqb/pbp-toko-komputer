<?php
session_start();
include '../koneksi/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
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
$error = '';


$grand_total = $_SESSION['grand_total'] ?? 0;


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Pembayaran - Toko Komputer</title>
</head>
<body>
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
        <h1 class="mb-4">Pembayaran</h1>
        <div class="alert alert-info">
            <p>Silakan lakukan pembayaran ke rekening berikut:</p>
            <ul>
                <li>Bank: BCA</li>
                <li>No. Rekening: 1234567890</li>
                <li>Atas Nama: Toko Komputer</li>
            </ul>
            <div class="mt-3">
                <label class="form-label fw-bold">pilih metode pembayaran:</label>
                <select class="form-select" id="metodePembayaran" onchange="updateMetodePembayaran()">
                    <option value="transfer">Bank Mandiri</option>
                    <option value="transfer">Bank BCA </option>
                </select>
            </div>
        </div>
          <form method="POST">
             <p class="fs-5 fw-bold mb-3 text-end">Total: Rp <?= number_format($grand_total, 0, ',', '.') ?></p>

              <div class="d-flex justify-content-end align-items-center gap-2">
             <a href="keranjang.php" class="btn btn-secondary">Kembali ke Keranjang</a>
             <button type="submit" name="checkout" class="btn btn-success px-4"
                onclick="return confirm('Konfirmasi pembayaran?')">
                 Konfirmasi Pembayaran
             </button>
            </div>
            </form>
        </div>
                
                
            </div>
        </form>
    </div>

</body>
</html>