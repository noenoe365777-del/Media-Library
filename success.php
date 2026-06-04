<?php

session_start();

require_once 'config.php';
require_once 'App/Shared/Core/Database.php';
require_once 'App/Shared/Core/InvoiceManager.php';

$reservationId = (int)($_GET['reservation_id'] ?? 0);
$sessionId = trim($_GET['session_id'] ?? '');
$message = 'Your payment has been processed successfully. Thank you for your reservation.';
$invoiceButton = '';

if ($reservationId > 0) {
    $db = App\Shared\Core\Database::getConnection();
    $stmt = $db->prepare('SELECT reservation_id, status FROM reservations WHERE reservation_id = ?');
    $stmt->execute([$reservationId]);
    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($reservation) {
        $amountCents = 1000;
        $currency = 'usd';
        $stripePaymentIntentId = '';

        if ($sessionId !== '') {
            try {
                $stripeSession = \Stripe\Checkout\Session::retrieve($sessionId);
                $amountCents = (int)($stripeSession->amount_total ?? $amountCents);
                $currency = $stripeSession->currency ?? $currency;
                $stripePaymentIntentId = (string)($stripeSession->payment_intent ?? '');
            } catch (\Throwable $e) {
                // Continue with fallback values.
            }
        }

        if ($reservation['status'] === 'Approved') {
            $update = $db->prepare('UPDATE reservations SET status = "Paid", paid_at = NOW() WHERE reservation_id = ?');
            $update->execute([$reservationId]);
            $message = 'Your payment has been processed successfully. Your reservation is now paid.';
        } elseif ($reservation['status'] === 'Paid') {
            $message = 'Your reservation is already marked as paid.';
        }

        $paymentId = App\Shared\Core\InvoiceManager::createPaymentRecord(
            $db,
            $reservationId,
            $sessionId,
            $stripePaymentIntentId,
            $amountCents,
            $currency
        );
        $invoiceId = App\Shared\Core\InvoiceManager::createInvoiceRecord(
            $db,
            $reservationId,
            $paymentId,
            $amountCents,
            $currency
        );

        if ($invoiceId > 0) {
            $invoiceButton = '<a href="' . BASE_URL . '/Public/index.php?page=invoice&invoice_id=' . (int)$invoiceId . '" class="btn-home">View Invoice</a>';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Payment Successful</title>

<!-- Auto Redirect After 3 Seconds -->
<meta http-equiv="refresh"
      content="3;url=/MediaLibrary/Public/index.php?page=my-reservations">

<style>

body{
    margin:0;
    padding:0;
    font-family:Arial, sans-serif;
    background:#f4f6f9;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.success-card{
    background:white;
    width:500px;
    max-width:90%;
    text-align:center;
    padding:50px 40px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,.1);
}

.success-icon{
    width:100px;
    height:100px;
    margin:0 auto 20px;
    border-radius:50%;
    background:#28a745;
    color:white;
    font-size:50px;
    display:flex;
    align-items:center;
    justify-content:center;
}

.success-title{
    font-size:32px;
    color:#28a745;
    margin-bottom:15px;
}

.success-message{
    color:#666;
    font-size:16px;
    line-height:1.7;
    margin-bottom:30px;
}

.btn-home{
    display:inline-block;
    padding:14px 28px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    transition:.3s;
}

.btn-home:hover{
    background:#0056b3;
}

.redirect-text{
    margin-top:20px;
    color:#999;
    font-size:14px;
}

</style>

</head>

<body>

<div class="success-card">

    <div class="success-icon">
        ✓
    </div>

    <h1 class="success-title">
        Payment Successful!
    </h1>

    <p class="success-message">
        <?= htmlspecialchars($message) ?>
    </p>

    <a href="/MediaLibrary/Public/index.php?page=my-reservations"
       class="btn-home">
        Go To My Reservations
    </a>

    <?= $invoiceButton ?>

    <p class="redirect-text">
        Redirecting automatically in 3 seconds...
    </p>

</div>

</body>
</html>