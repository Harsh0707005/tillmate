<?php
// Simple endpoint for QR code generation for cash payment
require_once __DIR__ . '/js/phpqrcode/qrlib.php';

// Generate payment URL with amount and order info
$amount = isset($_GET['amount']) ? $_GET['amount'] : '0';
$orderId = isset($_GET['order_id']) ? $_GET['order_id'] : 'POS-' . time();
$description = isset($_GET['description']) ? $_GET['description'] : 'Card Payment';
$subdomain = isset($_GET['subdomain']) ? $_GET['subdomain'] : 'tillmatepos';

// Log the received parameters for debugging
error_log("QR Code Generation - Amount: $amount, Order ID: $orderId, Description: $description, Subdomain: $subdomain");

// Build Powertranz payment URL using main domain
$baseUrl = 'https://usetillmate.com';
$url = $baseUrl . '/powertranz/payment?' . http_build_query([
    'amount' => $amount,
    'order_id' => $orderId,
    // 'description' => $description,
    'subdomain' => $subdomain
]);

// Output QR code as PNG
header('Content-Type: image/png');
QRcode::png($url, false, QR_ECLEVEL_L, 6, 2);
