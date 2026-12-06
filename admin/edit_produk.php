<?php
session_start();
include '../koneksi/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$valid_types = ['cpu', 'gpu', 'motherboard', 'psu', 'ram'];

$part_type = isset($_GET['tipe']) ? $_GET['tipe'] : (isset($_POST['part_type']) ? $_POST['part_type'] : '');
$part_id   = isset($_GET['id'])   ? (int)$_GET['id']   : (isset($_POST['part_id'])   ? (int)$_POST['part_id']   : 0);

if (!in_array($part_type, $valid_types) || $part_id <= 0) {
    header("Location: dashboard.php");
    exit;
}

$tipe_esc = mysqli_real_escape_string($koneksi, $part_type);
$produk   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM `$tipe_esc` WHERE id = $part_id"));

if (!$produk) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if (isset($_POST['simpan'])) {
    $harga = (float) $_POST['harga'];
    $stok  = (int)   $_POST['stok'];
    $foto_baru = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK && $_FILES['foto']['size'] > 0) {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($_FILES['foto']['type'], $allowed)) {
            $error = 'Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.';
        } else {
            $ext       = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $foto_baru = uniqid('produk_') . '.' . $ext;
            $dest      = __DIR__ . '/../uploads/' . $foto_baru;
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $dest)) {
                $error     = 'Gagal mengupload gambar.';
                $foto_baru = null;
            }
        }
    }

    if (!$error) {
        if ($foto_baru) {
            if (!empty($produk['foto'])) {
                $lama = __DIR__ . '/../uploads/' . $produk['foto'];
                if (file_exists($lama)) unlink($lama);
            }
            $foto_sql = ", foto = '$foto_baru'";
        } else {
            $foto_sql = '';
        }

        $q = "UPDATE `$tipe_esc` SET harga = $harga, stok = $stok $foto_sql WHERE id = $part_id";
        if (mysqli_query($koneksi, $q)) {
            header("Location: dashboard.php?success=1");
            exit;
        } else {
            $error = 'Gagal menyimpan: ' . mysqli_error($koneksi);
        }
    }

    $produk['harga'] = $harga;
    $produk['stok']  = $stok;
}

$info_map = [
    'cpu'         => 'Brand: '        . ($produk['brand']       ?? '-'),
    'gpu'         => 'Chipset: '      . ($produk['chipset']     ?? '-'),
    'motherboard' => 'Form Factor: '  . ($produk['form_factor'] ?? '-'),
    'psu'         => ($produk['wattage'] ?? '0') . 'W - ' . strtoupper($produk['efficiency'] ?? ''),
    'ram'         => ($produk['kapasitas_gb'] ?? '0') . 'GB ' . ($produk['speed_mhz'] ?? '0') . 'MHz',
];
$label_info = [$part_type => $info_map[$part_type]];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit Produk - Admin</title>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">🖥️ ArTech Computer Shop — Admin</span>
    <div class="d-flex align-items-center gap-3">
        <span class="text-white">Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4" style="max-width: 600px;">

    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="dashboard.php">Daftar Produk</a></li>
            <li class="breadcrumb-item active">Edit Produk</li>
        </ol>
    </nav>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="d-flex align-items-start gap-3 mb-4">
                <?php
                $fallback = [
                    'cpu'         => '../style/asset/cpufoto.jpg',
                    'gpu'         => '../style/asset/vgafoto.jpg',
                    'motherboard' => '../style/asset/motherboardfoto.jpg',
                    'psu'         => '../style/asset/psufoto.jpg',
                    'ram'         => '../style/asset/ramfoto.jpg',
                ];
                $foto_src = (!empty($produk['foto']) && file_exists(__DIR__ . '/../uploads/' . $produk['foto']))
                    ? '../uploads/' . $produk['foto']
                    : $fallback[$part_type];
                ?>
                <img src="<?= $foto_src ?>" alt="foto"
                     style="width:100px;height:80px;object-fit:cover;border-radius:8px;">
                <div>
                    <span class="badge bg-secondary text-uppercase mb-1"><?= $part_type ?></span>
                    <h5 class="mb-0"><?= htmlspecialchars($produk['nama']) ?></h5>
                    <p class="text-muted small mb-0"><?= htmlspecialchars($info_map[$part_type]) ?></p>
                </div>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="part_type" value="<?= $part_type ?>">
                <input type="hidden" name="part_id"   value="<?= $part_id ?>">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control"
                           value="<?= $produk['harga'] ?>" min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stok" class="form-control"
                           value="<?= $produk['stok'] ?>" min="0" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Ganti Gambar</label>
                    <?php if (!empty($produk['foto']) && file_exists(__DIR__ . '/../uploads/' . $produk['foto'])): ?>
                        <div class="mb-2">
                            <img src="../uploads/<?= htmlspecialchars($produk['foto']) ?>"
                                 style="height:80px;border-radius:6px;" alt="gambar saat ini">
                            <p class="text-muted small mt-1 mb-0">Gambar saat ini. Kosongkan field di bawah jika tidak ingin diganti.</p>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-2">Belum ada gambar khusus.</p>
                    <?php endif; ?>
                    <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="simpan" class="btn btn-primary px-4">Simpan</button>
                    <a href="dashboard.php" class="btn btn-outline-secondary px-4">Batal</a>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
