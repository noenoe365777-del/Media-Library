<?php

session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/App/Shared/Core/Database.php';
require_once __DIR__ . '/App/Shared/Core/InvoiceManager.php';

$db = App\Shared\Core\Database::getConnection();

$userId = (int)($_SESSION['user']['id'] ?? 0);
$admin = $_SESSION['admin'] ?? null;

$invoiceId = (int)($_GET['invoice_id'] ?? 0);
$reservationId = (int)($_GET['reservation_id'] ?? 0);

if (!$invoiceId && !$reservationId) {
    header('Location: ' . BASE_URL . '/Public/index.php?page=my-reservations');
    exit;
}

if ($invoiceId > 0 && $admin) {
    $invoice = App\Shared\Core\InvoiceManager::findInvoiceById($db, $invoiceId);
} elseif ($reservationId > 0 && $userId > 0) {
    $invoice = App\Shared\Core\InvoiceManager::getInvoiceForReservation($db, $reservationId, $userId);
} else {
    $invoice = null;
}

if (!$invoice) {
    http_response_code(404);
    echo '<h1>Invoice not found</h1>';
    echo '<p>The requested invoice could not be located.</p>';
    exit;
}

$hasPdf = !empty($invoice['pdf_path']);
$invoiceUrl = BASE_URL . '/download-invoice.php?invoice_id=' . (int)$invoice['invoice_id'];
$title = 'Invoice ' . htmlspecialchars($invoice['invoice_number']);
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 16px 40px rgba(0,0,0,.08); }
        h1 { margin-top: 0; }
        .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
        .meta div { background: #fafafa; border: 1px solid #e4e7eb; padding: 16px; border-radius: 10px; }
        .button { display: inline-block; padding: 12px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 8px; }
        .button:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
<div class="container">
    <h1>Invoice Details</h1>
    <p>Invoice Number: <strong><?= htmlspecialchars($invoice['invoice_number']) ?></strong></p>
    <div class="meta">
        <div>
            <strong>Reservation</strong><br>
            ID: <?= htmlspecialchars($invoice['reservation_id']) ?><br>
            Status: <?= htmlspecialchars($invoice['reservation_status'] ?? '-') ?><br>
            Paid at: <?= htmlspecialchars($invoice['paid_at'] ?? '-') ?><br>
        </div>
        <div>
            <strong>Item</strong><br>
            <?= htmlspecialchars($invoice['media_title'] ?? '-') ?><br>
            Amount: $<?= number_format((float)($invoice['amount_cents'] ?? 0) / 100, 2) ?><br>
            Currency: <?= strtoupper(htmlspecialchars($invoice['currency'] ?? 'usd')) ?><br>
        </div>
    </div>
    <a class="button" href="<?= htmlspecialchars($invoiceUrl) ?>">Download Invoice PDF</a>
    <p><?= $hasPdf ? 'PDF already generated and stored.' : 'PDF will be generated and stored when downloaded.' ?></p>
    <table>
        <tr><th>PDF Stored</th><td><?= $hasPdf ? 'Yes' : 'No' ?></td></tr>
        <tr><th>Issued</th><td><?= htmlspecialchars($invoice['issued_at'] ?? '-') ?></td></tr>
        <tr><th>Due Date</th><td><?= htmlspecialchars($invoice['due_date'] ?? '-') ?></td></tr>
        <tr><th>Stripe Session</th><td><?= htmlspecialchars($invoice['stripe_session_id'] ?? '-') ?></td></tr>
        <tr><th>Payment Intent</th><td><?= htmlspecialchars($invoice['stripe_payment_intent_id'] ?? '-') ?></td></tr>
    </table>
</div>
</body>
</html>
