<?php
// Endpoint AJAX: for creating orders and retrieving Snap tokens.
session_start();
require_once '../koneksi/koneksi.php';
require_once '../koneksi/midtrans.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
header('Content-Type: application/json');

function out(array $arr, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($arr);
    exit;
}

if (empty($_SESSION['login']) || ($_SESSION['role'] ?? '') === 'admin') {
    out(['error' => 'Silakan login sebagai pelanggan.'], 401);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    out(['error' => 'Method tidak diizinkan.'], 405);
}

$user_id = (int) $_SESSION['user_id'];
$action  = $_POST['action'] ?? 'create';

if ($action === 'cancel') {
    $oid = (int) ($_SESSION['pending_order_id'] ?? 0);
    if ($oid) {
        $st = $koneksi->prepare("SELECT midtrans_order_id FROM orders WHERE id = ? AND user_id = ? AND status = 'pending'");
        $st->bind_param('ii', $oid, $user_id);
        $st->execute();
        $row = $st->get_result()->fetch_assoc();
        $st->close();

        if ($row) {
            if (!empty($row['midtrans_order_id'])) {
                try {
                    \Midtrans\Transaction::cancel($row['midtrans_order_id']);
                } catch (Throwable $e) {}
            }
            midtrans_cancel_local($koneksi, $oid);
        }
    }
    unset($_SESSION['pending_order_id']);
    out(['ok' => true]);
}

if (!empty($_SESSION['pending_order_id'])) {
    $oid = (int) $_SESSION['pending_order_id'];
    $st  = $koneksi->prepare(
        "SELECT snap_token, midtrans_order_id FROM orders
          WHERE id = ? AND user_id = ? AND status = 'pending' AND snap_token IS NOT NULL"
    );
    $st->bind_param('ii', $oid, $user_id);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    $st->close();
    if ($row) {
        out(['token' => $row['snap_token'], 'order_id' => $row['midtrans_order_id']]);
    }
    unset($_SESSION['pending_order_id']);
}

if (empty($_SESSION['keranjang'])) {
    out(['error' => 'Keranjang kosong.'], 400);
}

$items = [];
$total = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $tipe    = $item['part_type'] ?? '';
    $part_id = (int) ($item['part_id'] ?? 0);
    $qty     = (int) ($item['qty'] ?? 0);
    if (!in_array($tipe, MIDTRANS_PART_TYPES, true) || $qty <= 0) continue;

    $st = $koneksi->prepare("SELECT nama, harga, stok FROM `$tipe` WHERE id = ?");
    $st->bind_param('i', $part_id);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    $st->close();
    if (!$row) continue;

    if ($qty > (int) $row['stok']) $qty = (int) $row['stok'];
    if ($qty <= 0) continue;

    $harga   = (int) round($row['harga']);
    $items[] = ['tipe' => $tipe, 'part_id' => $part_id, 'nama' => $row['nama'], 'qty' => $qty, 'harga' => $harga];
    $total  += $qty * $harga;
}

if ($total <= 0) {
    out(['error' => 'Tidak ada item yang bisa dibeli (stok habis?).'], 400);
}

$order_id = 0;
try {
    $koneksi->begin_transaction();

    $st = $koneksi->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'pending')");
    $st->bind_param('ii', $user_id, $total);
    $st->execute();
    $order_id = (int) $koneksi->insert_id;
    $st->close();

    foreach ($items as $it) {
        $tipe = $it['tipe'];

        $st = $koneksi->prepare("UPDATE `$tipe` SET stok = stok - ? WHERE id = ? AND stok >= ?");
        $st->bind_param('iii', $it['qty'], $it['part_id'], $it['qty']);
        $st->execute();
        if ($st->affected_rows !== 1) {
            throw new RuntimeException('Stok "' . $it['nama'] . '" tidak mencukupi.');
        }
        $st->close();

        $st = $koneksi->prepare("SELECT id FROM products WHERE part_type = ? AND part_id = ?");
        $st->bind_param('si', $tipe, $it['part_id']);
        $st->execute();
        $p = $st->get_result()->fetch_assoc();
        $st->close();

        if ($p) {
            $pid = (int) $p['id'];
        } else {
            $st = $koneksi->prepare("INSERT INTO products (part_type, part_id, price, stock) VALUES (?, ?, ?, 0)");
            $st->bind_param('sii', $tipe, $it['part_id'], $it['harga']);
            $st->execute();
            $pid = (int) $koneksi->insert_id;
            $st->close();
        }

        $st = $koneksi->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $st->bind_param('iiii', $order_id, $pid, $it['qty'], $it['harga']);
        $st->execute();
        $st->close();
    }

    $koneksi->commit();
} catch (Throwable $e) {
    $koneksi->rollback();
    out(['error' => $e->getMessage()], 409);
}

$midtrans_order_id = 'TK-' . $order_id . '-' . time();

$item_details = [];
foreach ($items as $it) {
    $item_details[] = [
        'id'       => $it['tipe'] . '-' . $it['part_id'],
        'price'    => $it['harga'],
        'quantity' => $it['qty'],
        'name'     => mb_substr($it['nama'], 0, 50),
    ];
}

$payload = [
    'transaction_details' => [
        'order_id'     => $midtrans_order_id,
        'gross_amount' => $total,
    ],
    'item_details'     => $item_details,
    'customer_details' => [
        'first_name' => $_SESSION['username'] ?? 'Pelanggan',
    ],
];

try {
    $token = \Midtrans\Snap::getSnapToken($payload);
} catch (Throwable $e) {
    midtrans_cancel_local($koneksi, $order_id);
    out(['error' => $e->getMessage()], 502);
}

$st = $koneksi->prepare("UPDATE orders SET midtrans_order_id = ?, snap_token = ? WHERE id = ?");
$st->bind_param('ssi', $midtrans_order_id, $token, $order_id);
$st->execute();
$st->close();

$_SESSION['pending_order_id'] = $order_id;
$_SESSION['keranjang']        = [];

out(['token' => $token, 'order_id' => $midtrans_order_id]);
