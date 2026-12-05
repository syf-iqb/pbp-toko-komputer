<?php
require_once __DIR__ . '/midtrans_config.php';

const MIDTRANS_PART_TYPES = ['cpu', 'gpu', 'motherboard', 'psu', 'ram'];
function midtrans_restore_stock(mysqli $db, int $order_id): void
{
    $st = $db->prepare(
        "SELECT oi.quantity, p.part_type, p.part_id
           FROM order_items oi
           JOIN products p ON p.id = oi.product_id
          WHERE oi.order_id = ?"
    );
    $st->bind_param('i', $order_id);
    $st->execute();
    $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    $st->close();

    foreach ($rows as $r) {
        if (!in_array($r['part_type'], MIDTRANS_PART_TYPES, true)) continue;
        $tbl = $r['part_type'];
        $up  = $db->prepare("UPDATE `$tbl` SET stok = stok + ? WHERE id = ?");
        $qty = (int) $r['quantity'];
        $pid = (int) $r['part_id'];
        $up->bind_param('ii', $qty, $pid);
        $up->execute();
        $up->close();
    }
}

function midtrans_cancel_local(mysqli $db, int $order_id): bool
{
    $db->begin_transaction();
    $st = $db->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND status = 'pending'");
    $st->bind_param('i', $order_id);
    $st->execute();
    $changed = $st->affected_rows === 1;
    $st->close();
    if ($changed) midtrans_restore_stock($db, $order_id);
    $db->commit();
    return $changed;
}

function midtrans_apply_status(mysqli $db, array $trx): ?string
{
    $mid   = $trx['order_id'] ?? '';
    $ts    = $trx['transaction_status'] ?? '';
    $fraud = $trx['fraud_status'] ?? 'accept';
    $ptype = $trx['payment_type'] ?? null;

    $st = $db->prepare("SELECT id, status FROM orders WHERE midtrans_order_id = ?");
    $st->bind_param('s', $mid);
    $st->execute();
    $order = $st->get_result()->fetch_assoc();
    $st->close();
    if (!$order) return null;

    $oid = (int) $order['id'];

    if ($ts === 'settlement' || ($ts === 'capture' && $fraud === 'accept')) {
        $up = $db->prepare("UPDATE orders SET status = 'paid', payment_type = ? WHERE id = ? AND status = 'pending'");
        $up->bind_param('si', $ptype, $oid);
        $up->execute();
        $up->close();
    } elseif (in_array($ts, ['deny', 'cancel', 'expire', 'failure'], true)) {
        midtrans_cancel_local($db, $oid);
    } elseif ($ptype) {
        $up = $db->prepare("UPDATE orders SET payment_type = ? WHERE id = ? AND status = 'pending'");
        $up->bind_param('si', $ptype, $oid);
        $up->execute();
        $up->close();
    }

    $st = $db->prepare("SELECT status FROM orders WHERE id = ?");
    $st->bind_param('i', $oid);
    $st->execute();
    $status = $st->get_result()->fetch_assoc()['status'] ?? null;
    $st->close();
    return $status;
}
