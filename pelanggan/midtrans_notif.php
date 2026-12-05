<?php
// Webhook Midtrans (Payment Notification URL).
// in localhost it needs public URL (mis. ngrok), then fill in:
// Dashboard Sandbox > Settings > Configuration > Payment Notification URL
// Example: https://xxxx.ngrok-free.app/project/midtrans_notification.php
require_once '../koneksi/koneksi.php';
require_once '../koneksi/midtrans.php';

try {
    $notif = new \Midtrans\Notification();

    $trx = [
        'order_id'           => $notif->order_id,
        'transaction_status' => $notif->transaction_status,
        'fraud_status'       => $notif->fraud_status ?: 'accept',
        'payment_type'       => $notif->payment_type,
    ];
    midtrans_apply_status($koneksi, $trx);

    http_response_code(200);
    echo 'OK';
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Error';
}
