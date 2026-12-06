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

    if (isset($_POST['kirim_review'])) {
        $tipe_valid = ['cpu', 'gpu', 'motherboard', 'psu', 'ram'];
        [$rtype, $rid] = array_pad(explode('_', $_POST['produk'] ?? '', 2), 2, '');
        $rid      = (int) $rid;
        $rating   = (int) ($_POST['rating'] ?? 0);
        $komentar = trim($_POST['komentar'] ?? '');

        if (in_array($rtype, $tipe_valid) && $rid > 0 && $rating >= 1 && $rating <= 5 && $komentar !== '') {
            $r = mysqli_query($koneksi, "SELECT nama FROM `$rtype` WHERE id = $rid");
            if ($r && $p = mysqli_fetch_assoc($r)) {
                if (!isset($_SESSION['reviews'])) $_SESSION['reviews'] = [];

                array_unshift($_SESSION['reviews'], [
                    'part_type'   => $rtype,
                    'nama_produk' => $p['nama'],
                    'rating'      => $rating,
                    'komentar'    => $komentar,
                    'username'    => $_SESSION['username'],
                    'created_at'  => date('Y-m-d H:i:s'),
                ]);

                
                $_SESSION['reviews'] = array_slice($_SESSION['reviews'], 0, 20);
            }
        }
        header("Location: katalog.php?reviewed=1");
        exit;
    }

    $reviews = $_SESSION['reviews'] ?? [];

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

    if (isset($_GET['tampilan'])) {
        $_SESSION['tampilan'] = ($_GET['tampilan'] === 'grid') ? 'grid' : 'carousel';
    }
    $tampilan = $_SESSION['tampilan'] ?? 'carousel';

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
    }
        </style>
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
                <a href="keranjang.php" class="btn btn-outline-light btn-sm position-relative">
                    🛒 Keranjang (<?= $total_keranjang ?>)
                </a>
                <a href="../Fitur/compability.php" class="btn btn-outline-light btn-sm">🖥️ Cek Kompabilitas</a>
                <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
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

        <div class="mb-3 d-flex gap-2">
            <a href="?tipe=<?= $filter ?>&tampilan=carousel"
            class="btn btn-sm <?= $tampilan === 'carousel' ? 'btn-primary' : 'btn-outline-primary' ?>">Carousel</a>
            <a href="?tipe=<?= $filter ?>&tampilan=grid"
            class="btn btn-sm <?= $tampilan === 'grid' ? 'btn-primary' : 'btn-outline-primary' ?>">Grid</a>
        </div>

            <?php if ($tampilan === 'grid'): ?>

        <div class="row g-3">
        <?php foreach ($products as $row): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm <?= $row['stok'] == 0 ? 'stok-habis' : '' ?>">

                    <?php if ($row['foto'] && file_exists(__DIR__ . '/../uploads/' . $row['foto'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($row['foto']) ?>"
                            class="card-img-top" alt="<?= htmlspecialchars($row['nama']) ?>">
                    <?php else: ?>
                        <img src="<?= $fallback_img[$row['part_type']] ?>"
                            class="card-img-top" alt="<?= $row['part_type'] ?>">
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-secondary text-uppercase mb-1" style="width:fit-content;font-size:11px;">
                            <?= $row['part_type'] ?>
                        </span>
                        <h6 class="card-title mb-1"><?= htmlspecialchars($row['nama']) ?></h6>
                        <p class="text-muted small mb-2"><?= htmlspecialchars($row['info']) ?></p>

                        <p class="text-success fw-bold mt-auto mb-0">
                            Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                        </p>
                        <p class="<?= $row['stok'] == 0 ? 'text-danger' : 'text-muted' ?> small mb-2">
                            Stok: <?= $row['stok'] ?> <?= $row['stok'] == 0 ? '(Habis)' : '' ?>
                        </p>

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

        <?php else: ?>

        

        <div id="carouselKatalog" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">

            <?php foreach ($chunks as $i => $chunk): ?>
                <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                    <div class="row g-4 px-2 px-md-4">
                    <?php foreach ($chunk as $row): ?>
                        <div class="col-6 col-md-4">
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
                            <?= $i == 0 ? 'aria-current="true"' : '' ?>
                            aria-label="Slide <?= $i + 1 ?>"
                            style="width:10px;height:10px;padding:0;border-radius:50%;"
                            class="btn <?= $i === 0 ? 'btn-dark' : 'btn-outline-dark' ?>">
                    </button>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>
        </div>   

        <?php endif; ?>   

        
    </div>   

    <div class="container my-5" style="max-width: 850px;">
        <h4 class="mb-3">⭐ Review Produk</h4>

        <?php if (isset($_GET['reviewed'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Review berhasil dikirim.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="POST">
                    <div class="row g-2">
                        <div class="col-md-8">
                            <label class="form-label small mb-1">Produk</label>
                            <select name="produk" class="form-select" required>
                                <option value="">-- Pilih produk --</option>
                                <?php foreach ($products as $p): ?>
                                    <option value="<?= $p['part_type'] . '_' . $p['id'] ?>">
                                        [<?= strtoupper($p['part_type']) ?>] <?= htmlspecialchars($p['nama']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small mb-1">Rating</label>
                            <select name="rating" class="form-select" required>
                                <option value="5">★★★★★ (5)</option>
                                <option value="4">★★★★☆ (4)</option>
                                <option value="3">★★★☆☆ (3)</option>
                                <option value="2">★★☆☆☆ (2)</option>
                                <option value="1">★☆☆☆☆ (1)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small mb-1">Komentar</label>
                            <textarea name="komentar" class="form-control" rows="3"
                                    placeholder="Tulis pengalaman kamu..." required></textarea>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" name="kirim_review" class="btn btn-primary">Kirim Review</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if (empty($reviews)): ?>
            <p class="text-muted text-center">Belum ada review.</p>
        <?php else: ?>
            <div class="list-group shadow-sm">
            <?php foreach ($reviews as $rv): ?>
                <div class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <div>
                            <span class="badge bg-secondary text-uppercase me-1"><?= htmlspecialchars($rv['part_type']) ?></span>
                            <strong><?= htmlspecialchars($rv['nama_produk']) ?></strong>
                        </div>
                        <span class="text-warning"><?= str_repeat('★', $rv['rating']) . str_repeat('☆', 5 - $rv['rating']) ?></span>
                    </div>
                    <p class="mb-1 mt-1"><?= nl2br(htmlspecialchars($rv['komentar'])) ?></p>
                    <small class="text-muted">
                        oleh <?= htmlspecialchars($rv['username']) ?> · <?= date('d M Y H:i', strtotime($rv['created_at'])) ?>
                    </small>
                </div>
            <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.getElementById('carouselKatalog')?.addEventListener('slide.bs.carousel', function (e) {
        document.querySelectorAll('[data-bs-slide-to]').forEach(function (dot, i) {
            dot.classList.toggle('btn-dark', i === e.to);
            dot.classList.toggle('btn-outline-dark', i !== e.to);
        });
    });
    </script>



    </body>
    </html>
