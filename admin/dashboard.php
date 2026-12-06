<?php
session_start();
include '../koneksi/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$success = '';
$error   = '';

function uploadGambar($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK || $file['size'] === 0) return null;
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowed)) return null;
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = uniqid('produk_') . '.' . $ext;
    $dest     = __DIR__ . '/../uploads/' . $filename;
    if (move_uploaded_file($file['tmp_name'], $dest)) return $filename;
    return null;
}

function hapusFile($filename) {
    if ($filename) {
        $path = __DIR__ . '/../uploads/' . $filename;
        if (file_exists($path)) unlink($path);
    }
}

if (isset($_POST['edit_produk'])) {
    $part_type = mysqli_real_escape_string($koneksi, $_POST['part_type']);
    $part_id   = (int) $_POST['part_id'];
    $harga     = (float) $_POST['harga'];
    $stok      = (int) $_POST['stok'];

    $new_foto = uploadGambar($_FILES['foto'] ?? null);
    $foto_sql = '';

    if ($new_foto) {
        $r = mysqli_query($koneksi, "SELECT foto FROM `$part_type` WHERE id = $part_id");
        if ($r && $old = mysqli_fetch_assoc($r)) hapusFile($old['foto']);
        $foto_sql = ", foto = '$new_foto'";
    }

    $q = "UPDATE `$part_type` SET harga = $harga, stok = $stok $foto_sql WHERE id = $part_id";
    if (mysqli_query($koneksi, $q)) {
        $success = 'Produk berhasil diupdate.';
    } else {
        $error = 'Gagal update: ' . mysqli_error($koneksi);
    }
}

if (isset($_GET['reset_stok'])) {
    $part_type = mysqli_real_escape_string($koneksi, $_GET['tipe_reset']);
    $part_id   = (int) $_GET['reset_stok'];
    mysqli_query($koneksi, "UPDATE `$part_type` SET stok = 0 WHERE id = $part_id");
    header("Location: dashboard.php?deleted=1");
    exit;
}

if (isset($_GET['hapus'])) {
    $part_type = mysqli_real_escape_string($koneksi, $_GET['tipe_hapus'] ?? '');
    $part_id   = (int) ($_GET['hapus'] ?? 0);
    if (in_array($part_type, ['cpu','gpu','motherboard','psu','ram']) && $part_id > 0) {
        $r = mysqli_query($koneksi, "SELECT foto FROM `$part_type` WHERE id = $part_id");
        if ($r && $old = mysqli_fetch_assoc($r)) hapusFile($old['foto']);
        mysqli_query($koneksi, "DELETE FROM `$part_type` WHERE id = $part_id");
    }
    header("Location: dashboard.php?hapus_ok=1");
    exit;
}

if (isset($_GET['deleted']))  $success = 'Produk berhasil dihapus dari penjualan.';
if (isset($_GET['success']))  $success = 'Produk berhasil diupdate.';
if (isset($_GET['hapus_ok'])) $success = 'Produk berhasil dihapus.';

$valid_types = ['cpu', 'gpu', 'motherboard', 'psu', 'ram'];
$filter      = (isset($_GET['tipe']) && in_array($_GET['tipe'], $valid_types)) ? $_GET['tipe'] : '';

$queries_info = [
    'cpu'         => "SELECT id, nama, brand AS info, harga, stok, foto FROM cpu",
    'gpu'         => "SELECT id, nama, chipset AS info, harga, stok, foto FROM gpu",
    'motherboard' => "SELECT id, nama, form_factor AS info, harga, stok, foto FROM motherboard",
    'psu'         => "SELECT id, nama, CONCAT(wattage, 'W - ', efficiency) AS info, harga, stok, foto FROM psu",
    'ram'         => "SELECT id, nama, CONCAT(kapasitas_gb, 'GB ', speed_mhz, 'MHz') AS info, harga, stok, foto FROM ram",
];

$fallback_img = [
    'cpu'         => '../style/asset/cpufoto.jpg',
    'gpu'         => '../style/asset/vgafoto.jpg',
    'motherboard' => '../style/asset/motherboardfoto.jpg',
    'psu'         => '../style/asset/psufoto.jpg',
    'ram'         => '../style/asset/ramfoto.jpg',
];

$types_show = $filter !== '' ? [$filter] : $valid_types;
$all_parts  = [];

foreach ($types_show as $type) {
    $r = mysqli_query($koneksi, $queries_info[$type]);
    while ($row = mysqli_fetch_assoc($r)) {
        $row['part_type'] = $type;
        $all_parts[]      = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Dashboard Admin</title>
    <style>
        .card-img-top { height: 160px; object-fit: cover; }
        .card-overlay { position: absolute; top: 8px; right: 8px; display: flex; gap: 4px; }
        .card { position: relative; }
        .stok-habis { border: 2px dashed #dee2e6; opacity: .8; }
        @media (max-width: 576px) {
        .card-img-top { height: 120px; }
        .card-body { padding: 0.75rem; }
        .card-overlay .btn { padding: 0 6px; font-size: 12px; }
        }
    </style>
    
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-md navbar-dark bg-dark px-4">
        <span class="navbar-brand fw-bold">🖥️ ArTech Computer Shop - Admin</span>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuNav"
                aria-controls="menuNav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="menuNav">
            <div class="d-flex flex-column flex-md-row align-items-md-center gap-2 pt-3 pt-md-0">
                <span class="text-white">Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

<div class="container mt-4">

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Daftar Produk</h5>
        <a href="tambah_produk.php" class="btn btn-primary btn-sm">+ Tambah Produk</a>
    </div>

    <div class="mb-4 d-flex gap-2 flex-wrap">
        <a href="dashboard.php" class="btn btn-sm <?= $filter === '' ? 'btn-dark' : 'btn-outline-dark' ?>">Semua</a>
        <?php foreach ($valid_types as $t): ?>
            <a href="?tipe=<?= $t ?>" class="btn btn-sm <?= $filter === $t ? 'btn-dark' : 'btn-outline-dark' ?>">
                <?= strtoupper($t) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="row g-3">
    <?php foreach ($all_parts as $row): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100 shadow-sm <?= $row['stok'] == 0 ? 'stok-habis' : '' ?>">

                <?php if ($row['foto'] && file_exists(__DIR__ . '/../uploads/' . $row['foto'])): ?>
                    <img src="../uploads/<?= htmlspecialchars($row['foto']) ?>"
                         class="card-img-top" alt="<?= htmlspecialchars($row['nama']) ?>">
                <?php else: ?>
                    <img src="<?= $fallback_img[$row['part_type']] ?>"
                         class="card-img-top" alt="<?= $row['part_type'] ?>">
                <?php endif; ?>

                <div class="card-overlay">
                    <a href="edit_produk.php?tipe=<?= $row['part_type'] ?>&id=<?= $row['id'] ?>"
                       class="btn btn-warning btn-sm py-0 px-2">✏️</a>
                    <a href="?hapus=<?= $row['id'] ?>&tipe_hapus=<?= $row['part_type'] ?>"
                       class="btn btn-danger btn-sm py-0 px-2"
                       onclick="return confirm('Hapus <?= addslashes($row['nama']) ?> secara permanen?')">🗑️</a>
                </div>

                <div class="card-body d-flex flex-column">
                    <span class="badge bg-secondary text-uppercase mb-1" style="width:fit-content;font-size:11px;">
                        <?= $row['part_type'] ?>
                    </span>
                    <h6 class="card-title mb-1"><?= htmlspecialchars($row['nama']) ?></h6>
                    <p class="text-muted small mb-2"><?= htmlspecialchars($row['info']) ?></p>

                    <p class="text-success fw-bold mt-auto mb-0">
                        Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                    </p>
                    <p class="<?= $row['stok'] == 0 ? 'text-danger' : 'text-muted' ?> small mb-0">
                        Stok: <?= $row['stok'] ?> <?= $row['stok'] == 0 ? '(Habis)' : '' ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
