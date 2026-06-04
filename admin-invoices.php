<?php

session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/App/Shared/Core/Database.php';
require_once __DIR__ . '/App/Shared/Core/InvoiceManager.php';

if (empty($_SESSION['admin'])) {
    header('Location: ' . BASE_URL . '/Public/index.php?page=admin-login');
    exit;
}

$db = App\Shared\Core\Database::getConnection();
$invoices = App\Shared\Core\InvoiceManager::getAllInvoices($db);
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Invoices</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f6f9; margin:0; padding:24px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; background: #ef7d7d; box-shadow: 0 8px 24px rgba(0,0,0,.08); }
        th, td { padding: 14px 16px; border-bottom: 1px solid #e7e7e7; }
        th { background: #f7f8fb; text-align: left; }
        a.button { display: inline-block; padding: 10px 18px; background: #007bff; color: #fff; text-decoration: none; border-radius: 8px; }
        a.button:hover { background: #0056b3; }
    </style>
</head>
<body>
<div class="container">
    <h1>All Invoices</h1>
    <p>Review payment and invoice activity across reservations.</p>
    <table>
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Reservation</th>
                <th>Item</th>
                <th>User ID</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Issued</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($invoices as $invoice): ?>
                <tr>
                    <td><?= htmlspecialchars($invoice['invoice_number']) ?></td>
                    <td><?= htmlspecialchars($invoice['reservation_id']) ?></td>
                    <td><?= htmlspecialchars($invoice['media_title'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($invoice['user_id'] ?? '-') ?></td>
                    <td>$<?= number_format((float)($invoice['amount_cents'] ?? 0) / 100, 2) ?></td>
                    <td><?= htmlspecialchars($invoice['reservation_status'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($invoice['issued_at'] ?? '-') ?></td>
                    <td>
                        <a class="button" href="<?= BASE_URL ?>/invoice.php?invoice_id=<?= (int)$invoice['invoice_id'] ?>">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
