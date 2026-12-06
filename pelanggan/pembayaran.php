    <?php
    session_start();

    // iki ojo diganti dadi require tok, ajur kabeh pembayaran e ngko
    // wes 2 kali loh dihapus
    require_once '../koneksi/koneksi.php';
    require_once '../koneksi/midtrans.php';

    if (!isset($_SESSION['login'])) {
        header("Location: ../index.php");
        exit;
    }
    if (($_SESSION['role'] ?? '') === 'admin') {
        header("Location: ../admin/dashboard.php");
        exit;
    }

    $user_id = (int) $_SESSION['user_id'];
    $rows    = [];
    $total   = 0;
    $pending = null;

    if (!empty($_SESSION['pending_order_id'])) {
        $oid = (int) $_SESSION['pending_order_id'];
        $st  = $koneksi->prepare("SELECT id, total, status FROM orders WHERE id = ? AND user_id = ?");
        $st->bind_param('ii', $oid, $user_id);
        $st->execute();
        $o = $st->get_result()->fetch_assoc();
        $st->close();

        if ($o && $o['status'] === 'pending') {
            $pending = $o;
            $total   = (float) $o['total'];

            $st = $koneksi->prepare(
                "SELECT oi.quantity, oi.price, p.part_type, p.part_id
                FROM order_items oi JOIN products p ON p.id = oi.product_id
                WHERE oi.order_id = ?"
            );
            $st->bind_param('i', $oid);
            $st->execute();
            foreach ($st->get_result()->fetch_all(MYSQLI_ASSOC) as $r) {
                $nama = '(produk)';
                if (in_array($r['part_type'], MIDTRANS_PART_TYPES, true)) {
                    $t = $r['part_type'];
                    $q = $koneksi->prepare("SELECT nama FROM `$t` WHERE id = ?");
                    $q->bind_param('i', $r['part_id']);
                    $q->execute();
                    $nama = $q->get_result()->fetch_assoc()['nama'] ?? $nama;
                    $q->close();
                }
                $rows[] = ['tipe' => $r['part_type'], 'nama' => $nama, 'qty' => $r['quantity'], 'harga' => $r['price']];
            }
            $st->close();
        } else {
            unset($_SESSION['pending_order_id']);
        }
    }

    if (!$pending) {
        if (empty($_SESSION['keranjang'])) {
            header("Location: keranjang.php");
            exit;
        }
        foreach ($_SESSION['keranjang'] as $item) {
            $tipe    = $item['part_type'] ?? '';
            $part_id = (int) ($item['part_id'] ?? 0);
            $qty     = (int) ($item['qty'] ?? 0);
            if (!in_array($tipe, MIDTRANS_PART_TYPES, true) || $qty <= 0) continue;
            $st = $koneksi->prepare("SELECT nama, harga, stok FROM `$tipe` WHERE id = ?");
            $st->bind_param('i', $part_id);
            $st->execute();
            $r = $st->get_result()->fetch_assoc();
            $st->close();
            if (!$r) continue;
            if ($qty > (int) $r['stok']) $qty = (int) $r['stok'];
            if ($qty <= 0) continue;
            $rows[] = ['tipe' => $tipe, 'nama' => $r['nama'], 'qty' => $qty, 'harga' => $r['harga']];
            $total += $qty * $r['harga'];
        }
        if (!$rows) {
            header("Location: keranjang.php");
            exit;
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Pembayaran - ArTech Computer Shop</title>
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
        <h4 class="mb-3">💳 Pembayaran</h4>

        <?php if ($pending): ?>
            <div class="alert alert-warning">
                Pesanan <b>#<?= (int) $pending['id'] ?></b> menunggu pembayaran.
                Klik <b>Bayar Sekarang</b> untuk melanjutkan.
            </div>
        <?php endif; ?>

        <div class="card mb-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead class="table-dark">
                        <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-end">Subtotal</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td>
                                <span class="badge bg-secondary text-uppercase me-1"><?= htmlspecialchars($r['tipe']) ?></span>
                                <?= htmlspecialchars($r['nama']) ?>
                            </td>
                            <td>Rp <?= number_format($r['harga'], 0, ',', '.') ?></td>
                            <td><?= (int) $r['qty'] ?></td>
                            <td class="text-end">Rp <?= number_format($r['qty'] * $r['harga'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <p class="fs-5 fw-bold text-end">Total: Rp <?= number_format($total, 0, ',', '.') ?></p>

        <div class="d-flex justify-content-end align-items-center gap-2">
            <?php if ($pending): ?>
                <button type="button" id="btnBatal" class="btn btn-outline-danger">Batalkan Pesanan</button>
            <?php else: ?>
                <a href="keranjang.php" class="btn btn-secondary">Kembali ke Keranjang</a>
            <?php endif; ?>
            <button type="button" id="btnBayar" class="btn btn-success px-4">Bayar Sekarang</button>
        </div>
    </div>

    <script src="<?= MIDTRANS_SNAP_JS ?>" data-client-key="<?= htmlspecialchars(MIDTRANS_CLIENT_KEY) ?>"></script>
    <script>
    const btnBayar = document.getElementById('btnBayar');
    const btnBatal = document.getElementById('btnBatal');

    function selesai(orderId) {
        location.href = 'midtrans_selesai.php?order_id=' + encodeURIComponent(orderId);
    }

    btnBayar.addEventListener('click', async () => {
        btnBayar.disabled = true;
        const fd = new FormData();
        fd.append('action', 'create');

        let data;
        try {
            const res = await fetch('midtrans_token.php', { method: 'POST', body: fd });
            data = await res.json();
        } catch (e) {
            alert('Gagal menghubungi server.');
            btnBayar.disabled = false;
            return;
        }

        if (!data.token) {
            alert(data.error || 'Gagal membuat transaksi.');
            btnBayar.disabled = false;
            return;
        }

        window.snap.pay(data.token, {
            onSuccess: () => selesai(data.order_id),
            onPending: () => selesai(data.order_id),
            onError:   () => { alert('Pembayaran gagal. Silakan coba lagi.'); location.reload(); },
            onClose:   () => location.reload()
        });
    });

    if (btnBatal) {
        btnBatal.addEventListener('click', async () => {
            if (!confirm('Batalkan pesanan ini? Stok akan dikembalikan.')) return;
            const fd = new FormData();
            fd.append('action', 'cancel');
            await fetch('midtrans_token.php', { method: 'POST', body: fd });
            location.href = 'keranjang.php';
        });
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
