<?php
require_once __DIR__ . '/../includes/functions.php';
session_boot();
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    flash_set('error', 'Invalid request.');
    redirect(APP_URL . '/customer/checkout.php');
}

$cart_details = cart_details();

if (empty($cart_details['items'])) {
    flash_set('error', 'Your cart is empty.');
    redirect(APP_URL . '/customer/menu.php');
}

$user       = current_user();
$order_type = in_array($_POST['order_type'] ?? '', ['dine-in', 'takeout']) ? $_POST['order_type'] : 'dine-in';
$notes      = sanitize_string($_POST['notes'] ?? '');
$total      = $cart_details['total'];

$items = array_map(fn($item) => [
    'product_id'   => $item['product_id'],
    'product_name' => $item['name'],
    'quantity'     => $item['quantity'],
    'price'        => $item['price'],
    'unit_price'   => $item['price'],
    'subtotal'     => $item['subtotal'],
], $cart_details['items']);

$payload = json_encode([
    'customer_name'  => $user['username'],
    'mobile'         => '',
    'payment_method' => 'Online',
    'total'          => $total,
    'status'         => 'pending',
    'payment_status' => 'Unpaid',
    'notes'          => $notes,
    'order_type'     => $order_type,
    'user_id'        => $user['id'],
    'items'          => $items,
]);

$ch = curl_init('http://127.0.0.1:8000/api/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Accept: application/json',
    ],
]);

$response = curl_exec($ch);
$error    = curl_error($ch);
curl_close($ch);

$data = json_decode($response, true);

if (!$error && isset($data['id'])) {
    cart_clear();
    flash_set('success', 'Order #' . str_pad($data['id'], 3, '0', STR_PAD_LEFT) . ' placed! Please complete your payment.');
    redirect(APP_URL . '/customer/payment.php?order_id=' . $data['id']);
} else {
    flash_set('error', 'Failed to place order. Please try again.');
    redirect(APP_URL . '/customer/checkout.php');
}