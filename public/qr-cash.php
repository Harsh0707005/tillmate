<?php
// Simple endpoint for QR code generation for cash payment
require_once __DIR__ . '/js/phpqrcode/qrlib.php';

// Customizable URL for QR code
$url = isset($_GET['url']) ? $_GET['url'] : 'https://google.com';

// Output QR code as PNG
header('Content-Type: image/png');
QRcode::png($url, false, QR_ECLEVEL_L, 6, 2);
