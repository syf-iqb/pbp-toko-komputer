<?php
session_start();
include '../koneksi/koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$valid_types = ['cpu', 'gpu', 'motherboard', 'psu', 'ram'];
$error   = '';
$success = '';

$sockets    = mysqli_fetch_all(mysqli_query($koneksi, "SELECT id, nama FROM sockets ORDER BY nama"), MYSQLI_ASSOC);
$ram_types  = mysqli_fetch_all(mysqli_query($koneksi, "SELECT id, nama FROM ram_types ORDER BY nama"), MYSQLI_ASSOC);

if (isset($_POST['tambah'])) {
    $part_type = $_POST['part_type'];

    if (!in_array($part_type, $valid_types)) {
        $error = 'Tipe komponen tidak valid.';
    } else {
        $nama  = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
        $harga = (float) $_POST['harga'];
        $stok  = (int)   $_POST['stok'];
        $foto  = null;

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK && $_FILES['foto']['size'] > 0) {
            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($_FILES['foto']['type'], $allowed)) {
                $error = 'Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.';
            } else {
                $ext  = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
                $foto = uniqid('produk_') . '.' . $ext;
                if (!move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/../uploads/' . $foto)) {
                    $error = 'Gagal upload gambar.';
                    $foto  = null;
                }
            }
        }

        if (!$error) {
            $foto_sql = $foto ? "'$foto'" : "NULL";

            if ($part_type === 'cpu') {
                $brand     = mysqli_real_escape_string($koneksi, $_POST['brand']);
                $socket_id = (int) $_POST['socket_id'];
                $cores     = (int) $_POST['cores'];
                $tdp       = (int) $_POST['tdp'];
                $q = "INSERT INTO cpu (nama, brand, socket_id, cores, tdp, harga, stok, foto)
                      VALUES ('$nama', '$brand', $socket_id, $cores, $tdp, $harga, $stok, $foto_sql)";

            } elseif ($part_type === 'gpu') {
                $chipset = mysqli_real_escape_string($koneksi, $_POST['chipset']);
                $vram    = (int) $_POST['vram_gb'];
                $tdp     = (int) $_POST['tdp'];
                $q = "INSERT INTO gpu (nama, chipset, vram_gb, tdp, harga, stok, foto)
                      VALUES ('$nama', '$chipset', $vram, $tdp, $harga, $stok, $foto_sql)";

            } elseif ($part_type === 'motherboard') {
                $socket_id    = (int) $_POST['socket_id'];
                $form_factor  = mysqli_real_escape_string($koneksi, $_POST['form_factor']);
                $ram_type_id  = (int) $_POST['ram_type_id'];
                $ram_slots    = (int) $_POST['ram_slots'];
                $max_ram_gb   = (int) $_POST['max_ram_gb'];
                $q = "INSERT INTO motherboard (nama, socket_id, form_factor, ram_type_id, ram_slots, max_ram_gb, harga, stok, foto)
                      VALUES ('$nama', $socket_id, '$form_factor', $ram_type_id, $ram_slots, $max_ram_gb, $harga, $stok, $foto_sql)";

            } elseif ($part_type === 'psu') {
                $wattage    = (int) $_POST['wattage'];
                $efficiency = mysqli_real_escape_string($koneksi, $_POST['efficiency']);
                $q = "INSERT INTO psu (nama, wattage, efficiency, harga, stok, foto)
                      VALUES ('$nama', $wattage, '$efficiency', $harga, $stok, $foto_sql)";

            } elseif ($part_type === 'ram') {
                $ram_type_id   = (int) $_POST['ram_type_id'];
                $jumlah_keping = (int) $_POST['jumlah_keping'];
                $kapasitas_gb  = (int) $_POST['kapasitas_gb'];
                $speed_mhz     = (int) $_POST['speed_mhz'];
                $q = "INSERT INTO ram (nama, ram_type_id, jumlah_keping, kapasitas_gb, speed_mhz, harga, stok, foto)
                      VALUES ('$nama', $ram_type_id, $jumlah_keping, $kapasitas_gb, $speed_mhz, $harga, $stok, $foto_sql)";
            }

            if (mysqli_query($koneksi, $q)) {
                header("Location: dashboard.php?success=1");
                exit;
            } else {
                $error = 'Gagal menyimpan: ' . mysqli_error($koneksi);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Tambah Produk - Admin</title>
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
                <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

<div class="container mt-4" style="max-width: 640px;">

    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="dashboard.php">Daftar Produk</a></li>
            <li class="breadcrumb-item active">Tambah Produk</li>
        </ol>
    </nav>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" id="formTambah">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tipe Komponen</label>
                    <select name="part_type" id="part_type" class="form-select" required onchange="tampilForm()">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="cpu"         <?= (($_POST['part_type'] ?? '') === 'cpu')         ? 'selected' : '' ?>>CPU</option>
                        <option value="gpu"         <?= (($_POST['part_type'] ?? '') === 'gpu')         ? 'selected' : '' ?>>GPU</option>
                        <option value="motherboard" <?= (($_POST['part_type'] ?? '') === 'motherboard') ? 'selected' : '' ?>>Motherboard</option>
                        <option value="psu"         <?= (($_POST['part_type'] ?? '') === 'psu')         ? 'selected' : '' ?>>PSU</option>
                        <option value="ram"         <?= (($_POST['part_type'] ?? '') === 'ram')         ? 'selected' : '' ?>>RAM</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                </div>

                <div id="spek-cpu" class="spek-section d-none">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Brand</label>
                            <input type="text" name="brand" class="form-control"
                                   value="<?= htmlspecialchars($_POST['brand'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Socket</label>
                            <select name="socket_id" class="form-select">
                                <?php foreach ($sockets as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= $s['nama'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jumlah Core</label>
                            <input type="number" name="cores" class="form-control" min="1"
                                   value="<?= $_POST['cores'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">TDP (Watt)</label>
                            <input type="number" name="tdp" class="form-control" min="0"
                                   value="<?= $_POST['tdp'] ?? '' ?>">
                        </div>
                    </div>
                </div>

                <div id="spek-gpu" class="spek-section d-none">
                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Chipset</label>
                            <input type="text" name="chipset" class="form-control"
                                   value="<?= htmlspecialchars($_POST['chipset'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">VRAM (GB)</label>
                            <input type="number" name="vram_gb" class="form-control" min="1"
                                   value="<?= $_POST['vram_gb'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">TDP (Watt)</label>
                            <input type="number" name="tdp" class="form-control" min="0"
                                   value="<?= $_POST['tdp'] ?? '' ?>">
                        </div>
                    </div>
                </div>

                <div id="spek-motherboard" class="spek-section d-none">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Socket</label>
                            <select name="socket_id" class="form-select">
                                <?php foreach ($sockets as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= $s['nama'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Form Factor</label>
                            <select name="form_factor" class="form-select">
                                <option value="ATX">ATX</option>
                                <option value="mATX">mATX</option>
                                <option value="ITX">ITX</option>
                                <option value="E-ATX">E-ATX</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipe RAM</label>
                            <select name="ram_type_id" class="form-select">
                                <?php foreach ($ram_types as $rt): ?>
                                    <option value="<?= $rt['id'] ?>"><?= $rt['nama'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Slot RAM</label>
                            <input type="number" name="ram_slots" class="form-control" min="1"
                                   value="<?= $_POST['ram_slots'] ?? '' ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Max RAM (GB)</label>
                            <input type="number" name="max_ram_gb" class="form-control" min="1"
                                   value="<?= $_POST['max_ram_gb'] ?? '' ?>">
                        </div>
                    </div>
                </div>

                <div id="spek-psu" class="spek-section d-none">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Wattage</label>
                            <input type="number" name="wattage" class="form-control" min="1"
                                   value="<?= $_POST['wattage'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Efisiensi</label>
                            <select name="efficiency" class="form-select">
                                <option value="plus">80 Plus</option>
                                <option value="bronze">Bronze</option>
                                <option value="silver">Silver</option>
                                <option value="gold">Gold</option>
                                <option value="platinum">Platinum</option>
                                <option value="titanium">Titanium</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div id="spek-ram" class="spek-section d-none">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tipe RAM</label>
                            <select name="ram_type_id" class="form-select">
                                <?php foreach ($ram_types as $rt): ?>
                                    <option value="<?= $rt['id'] ?>"><?= $rt['nama'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jumlah Keping</label>
                            <input type="number" name="jumlah_keping" class="form-control" min="1"
                                   value="<?= $_POST['jumlah_keping'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kapasitas Total (GB)</label>
                            <input type="number" name="kapasitas_gb" class="form-control" min="1"
                                   value="<?= $_POST['kapasitas_gb'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kecepatan (MHz)</label>
                            <input type="number" name="speed_mhz" class="form-control" min="1"
                                   value="<?= $_POST['speed_mhz'] ?? '' ?>">
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" min="0" required
                               value="<?= $_POST['harga'] ?? '' ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Stok</label>
                        <input type="number" name="stok" class="form-control" min="0" required
                               value="<?= $_POST['stok'] ?? '' ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto <small class="text-muted fw-normal">(opsional)</small></label>
                    <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="tambah" class="btn btn-primary px-4">Simpan</button>
                    <a href="dashboard.php" class="btn btn-outline-secondary px-4">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function tampilForm() {
    document.querySelectorAll('.spek-section').forEach(el => el.classList.add('d-none'));
    const tipe = document.getElementById('part_type').value;
    if (tipe) {
        const el = document.getElementById('spek-' + tipe);
        if (el) el.classList.remove('d-none');
    }
}
window.addEventListener('DOMContentLoaded', tampilForm);
</script>
</body>
</html>
