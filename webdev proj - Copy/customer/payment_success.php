<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id) {
    // Mark order as Paid in Laravel API
    $ch = curl_init("http://127.0.0.1:8000/api/orders/{$order_id}");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => 'PUT',
        CURLOPT_POSTFIELDS     => json_encode([
            'payment_status' => 'Paid',
            'status'         => 'preparing'
        ]),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Accept: application/json',
        ],
    ]);
 curl_exec($ch);
    curl_close($ch);

    // Update local MySQL so Pay Now button disappears
    $user = current_user();
    db_query(
        'UPDATE orders SET payment_status = ?, status = ? WHERE id = ? AND user_id = ?',
        ['Paid', 'preparing', $order_id, $user['id']]
    );
}

flash_set('success', 'Payment successful! Your order is being prepared.');
redirect(APP_URL . '/customer/orders.php');