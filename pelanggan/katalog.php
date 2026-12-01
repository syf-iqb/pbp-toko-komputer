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

if (isset($_POST['tambah_keranjang'])) {
    $part_type = $_POST['part_type'];
    $part_id   = (int) $_POST['part_id'];
    $key       = $part_type . '_' . $part_id;
    $qty       = max(1, (int) $_POST['qty']);

    if (!isset($_SESSION['keranjang'])) $_SESSION['keranjang'] = [];

    if (isset($_SESSION['keranjang'][$key])) {
        $_SESSION['keranjang'][$key]['qty'] += $qty;
    } else {
        $_SESSION['keranjang'][$key] = ['part_type' => $part_type, 'part_id' => $part_id, 'qty' => $qty];
    }
    header("Location: katalog.php?added=1");
    exit;
}

$filter      = isset($_GET['tipe']) ? $_GET['tipe'] : '';
$valid_types = ['cpu', 'gpu', 'motherboard', 'psu', 'ram'];

$queries = [
    'cpu'         => "SELECT id, nama, brand AS info, harga, stok, foto, deskripsi FROM cpu",
    'gpu'         => "SELECT id, nama, chipset AS info, harga, stok, foto, deskripsi FROM gpu",
    'motherboard' => "SELECT id, nama, form_factor AS info, harga, stok, foto, deskripsi FROM motherboard",
    'psu'         => "SELECT id, nama, CONCAT(wattage, 'W - ', efficiency) AS info, harga, stok, foto, deskripsi FROM psu",
    'ram'         => "SELECT id, nama, CONCAT(kapasitas_gb, 'GB ', speed_mhz, 'MHz') AS info, harga, stok, foto, deskripsi FROM ram",
];

$products    = [];
$types_show  = ($filter !== '' && in_array($filter, $valid_types)) ? [$filter] : $valid_types;

foreach ($types_show as $type) {
    $r = mysqli_query($koneksi, $queries[$type]);
    while ($row = mysqli_fetch_assoc($r)) {
        $row['part_type'] = $type;
        $products[]       = $row;
    }
}

$total_keranjang = 0;
if (!empty($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) $total_keranjang += $item['qty'];
}

$fallback_img = [
    'cpu'         => '../style/asset/cpufoto.jpg',
    'gpu'         => '../style/asset/vgafoto.jpg',
    'motherboard' => '../style/asset/motherboardfoto.jpg',
    'psu'         => '../style/asset/psufoto.jpg',
    'ram'         => '../style/asset/ramfoto.jpg',
];

$chunks      = array_chunk($products, 3);
$total_pages = count($chunks);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Katalog - Toko Komputer</title>
    <style>
        .card-img-top { height: 180px; object-fit: cover; }
        .no-img-box {
            height: 180px; background: #e9ecef;
            display: flex; align-items: center; justify-content: center;
            color: #6c757d; font-size: 13px; text-align: center;
        }
        .carousel-control-prev, .carousel-control-next { width: 44px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">🖥️ Toko Komputer</span>
    <div class="d-flex align-items-center gap-3">
        <span class="text-white">Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="keranjang.php" class="btn btn-outline-light btn-sm position-relative">
            🛒 Keranjang
            <?php if ($total_keranjang > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?= $total_keranjang ?>
                </span>
            <?php endif; ?>
        </a>
        <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <?php if (isset($_GET['added'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            Produk berhasil ditambahkan ke keranjang.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <h4 class="mb-3">Katalog Produk</h4>

    <div class="mb-4 d-flex gap-2 flex-wrap">
        <a href="katalog.php" class="btn btn-sm <?= $filter === '' ? 'btn-dark' : 'btn-outline-dark' ?>">Semua</a>
        <?php foreach ($valid_types as $t): ?>
            <a href="?tipe=<?= $t ?>" class="btn btn-sm <?= $filter === $t ? 'btn-dark' : 'btn-outline-dark' ?>">
                <?= strtoupper($t) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($products)): ?>
        <div class="text-center text-muted mt-5"><p>Belum ada produk tersedia.</p></div>
    <?php else: ?>

    <div id="carouselKatalog" class="carousel slide" data-bs-ride="false">
        <div class="carousel-inner">

        <?php foreach ($chunks as $i => $chunk): ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                <div class="row g-4 px-4">
                <?php foreach ($chunk as $row): ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">

                            <?php if ($row['foto'] && file_exists(__DIR__ . '/../uploads/' . $row['foto'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($row['foto']) ?>"
                                     class="card-img-top" alt="<?= htmlspecialchars($row['nama']) ?>">
                            <?php else: ?>
                                <img src="<?= $fallback_img[$row['part_type']] ?>"
                                     class="card-img-top" alt="<?= $row['part_type'] ?>">
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-secondary text-uppercase mb-1" style="width:fit-content;">
                                    <?= $row['part_type'] ?>
                                </span>
                                <h6 class="card-title mb-1"><?= htmlspecialchars($row['nama']) ?></h6>
                                <p class="text-muted small mb-2"><?= htmlspecialchars($row['info']) ?></p>

                                <p class="text-success fw-bold mt-auto mb-1">
                                    Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                                </p>
                                <p class="text-muted small mb-2">Stok: <?= $row['stok'] ?></p>

                                <?php if ($row['stok'] > 0): ?>
                                    <form method="POST">
                                        <input type="hidden" name="part_type" value="<?= $row['part_type'] ?>">
                                        <input type="hidden" name="part_id"   value="<?= $row['id'] ?>">
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="qty" value="1"
                                                   min="1" max="<?= $row['stok'] ?>" class="form-control">
                                            <button type="submit" name="tambah_keranjang" class="btn btn-primary">
                                                + Keranjang
                                            </button>
                                        </div>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm w-100" disabled>Stok Habis</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        </div>

        <?php if ($total_pages > 1): ?>
        <button class="carousel-control-prev" type="button"
                data-bs-target="#carouselKatalog" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
        </button>
        <button class="carousel-control-next" type="button"
                data-bs-target="#carouselKatalog" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
        </button>
        <div class="d-flex justify-content-center gap-1 mt-3">
            <?php for ($i = 0; $i < $total_pages; $i++): ?>
                <button type="button"
                        data-bs-target="#carouselKatalog"
                        data-bs-slide-to="<?= $i ?>"
                        style="width:10px;height:10px;padding:0;border-radius:50%;"
                        class="btn <?= $i === 0 ? 'btn-dark' : 'btn-outline-dark' ?>">
                </button>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    </div>

    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
