<?php
require_once __DIR__ . '/../includes/functions.php';

$payload = file_get_contents('php://input');
$data = json_decode($payload, true);

$event_type = $data['data']['attributes']['type'] ?? '';

if ($event_type === 'link.payment.paid') {
    $description = $data['data']['attributes']['data']['attributes']['description'] ?? '';
    
    // Extract order ID from description "King's Cup Order #30"
    preg_match('/#(\d+)/', $description, $matches);
    $order_id = $matches[1] ?? null;

    if ($order_id) {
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
    }
}

http_response_code(200);
echo json_encode(['received' => true]);