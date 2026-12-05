<?php
// ================== MIDTRANS CONFIGURATION (SANDBOX) ==================
// key in : https://dashboard.sandbox.midtrans.com > Settings > Access Keys
// DONT UPLOAD THIS FILE WITH REAL KEYS TO GITHUB (upload to .gitignore).

require_once dirname(__FILE__) . '/../midtrans-php/Midtrans.php';

define('MIDTRANS_SERVER_KEY', ' YOUR SERVER KEY ');
define('MIDTRANS_CLIENT_KEY', ' YOUR CLIENT KEY');
define('MIDTRANS_IS_PRODUCTION', false);

\Midtrans\Config::$serverKey    = MIDTRANS_SERVER_KEY;
\Midtrans\Config::$isProduction = MIDTRANS_IS_PRODUCTION;
\Midtrans\Config::$isSanitized  = true;
\Midtrans\Config::$is3ds        = true;

define('MIDTRANS_SNAP_JS', MIDTRANS_IS_PRODUCTION
    ? 'https://app.midtrans.com/snap/snap.js'
    : 'https://app.sandbox.midtrans.com/snap/snap.js');
