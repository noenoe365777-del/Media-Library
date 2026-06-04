<?php

session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/App/Shared/Core/Database.php';

if (empty($_SESSION['user']['id'])) {
    header('Location: ' . BASE_URL . '/Public/index.php?page=login');
    exit;
}

$reservationId = (int)($_GET['reservation_id'] ?? 0);

if ($reservationId <= 0) {
    header('Location: ' . BASE_URL . '/Public/index.php?page=my-reservations');
    exit;
}

$db = App\Shared\Core\Database::getConnection();
$stmt = $db->prepare(
    'SELECT r.reservation_id, r.status, m.title AS media_title
     FROM reservations r
     INNER JOIN media m ON r.media_id = m.media_id
     WHERE r.reservation_id = ? AND r.user_id = ?'
);
$stmt->execute([
    $reservationId,
    $_SESSION['user']['id']
]);
$reservation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reservation || $reservation['status'] !== 'Approved') {
    header('Location: Public/index.php?page=my-reservations');
    exit;
}

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseUrl = 'http://' . $host . BASE_URL;

$session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => [[
        'price_data' => [
            'currency' => 'usd',
            'product_data' => [
                'name' => 'Reservation Payment: ' . ($reservation['media_title'] ?? 'Reserved Item'),
            ],
            'unit_amount' => 1000,
        ],
        'quantity' => 1,
    ]],
    'mode' => 'payment',
    'metadata' => [
        'reservation_id' => (string)$reservationId,
    ],
    'success_url' => $baseUrl . '/success.php?reservation_id=' . $reservationId . '&session_id={CHECKOUT_SESSION_ID}',
    'cancel_url' => $baseUrl . '/cancel.php',
]);

header('Location: ' . $session->url);
exit;