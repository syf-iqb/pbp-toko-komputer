<?php
session_start();
require_once '../koneksi/koneksi.php';
require_once '../koneksi/midtrans.php';

if (empty($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$mid     = $_GET['order_id'] ?? '';

$st = $koneksi->prepare("SELECT id, status FROM orders WHERE midtrans_order_id = ? AND user_id = ?");
$st->bind_param('si', $mid, $user_id);
$st->execute();
$order = $st->get_result()->fetch_assoc();
$st->close();

if (!$order) {
    header("Location: keranjang.php");
    exit;
}

$status = $order['status'];
try {
    $trx    = \Midtrans\Transaction::status($mid);
    $status = midtrans_apply_status($koneksi, (array) $trx) ?? $status;
} catch (Throwable $e) {
}

if ($status !== 'pending') {
    unset($_SESSION['pending_order_id']);
}

header("Location: keranjang.php?bayar=" . urlencode($status));
exit;
