<?php
$pageTitle = 'My Invoices';
require BASE_PATH . '/view/layout/header.php';
?>

<style>
.invoice-container { max-width:1200px; margin:40px auto; padding:20px; }
.invoice-header { margin-bottom:25px; }
.invoice-header h2 { margin:0; font-size:32px; color:#2c3e50; }
.invoice-header p { color:#7f8c8d; margin-top:8px; }
.invoice-card { background:#fff; border-radius:15px; box-shadow:0 8px 25px rgba(0,0,0,.08); overflow:hidden; }
.invoice-table { width:100%; border-collapse:collapse; }
.invoice-table th { background:#f8f9fa; padding:18px; text-align:left; font-size:15px; font-weight:600; color:#495057; }
.invoice-table td { padding:18px; border-top:1px solid #ececec; }
.invoice-table tr:hover { background:#fafafa; }
.btn-view { background:#0d6efd; color:white; text-decoration:none; padding:10px 16px; border-radius:8px; font-size:14px; }
.btn-view:hover { background:#0b5ed7; }
.empty-box { background:white; padding:40px; border-radius:15px; text-align:center; box-shadow:0 8px 25px rgba(0,0,0,.08); }
</style>

<div class="invoice-container">
    <div class="invoice-header">
        <h2>My Invoices</h2>
        <p>Review your completed payments and download invoices.</p>
    </div>

    <?php if (!empty($invoices)): ?>
        <div class="invoice-card">
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Reservation</th>
                        <th>Item</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Issued</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoices as $invoice): ?>
                        <tr>
                            <td><?= htmlspecialchars($invoice['invoice_number']) ?></td>
                            <td><?= htmlspecialchars($invoice['reservation_id']) ?></td>
                            <td><?= htmlspecialchars($invoice['media_title'] ?? '-') ?></td>
                            <td>$<?= number_format((float)($invoice['amount_cents'] ?? 0) / 100, 2) ?></td>
                            <td><?= htmlspecialchars($invoice['reservation_status'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($invoice['issued_at'] ?? '-') ?></td>
                            <td>
                                <a class="btn-view" href="<?= BASE_URL ?>/Public/index.php?page=invoice&invoice_id=<?= (int)$invoice['invoice_id'] ?>">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-box">
            <h3>No invoices found</h3>
            <p>Once payment is complete, your invoice will appear here.</p>
            <a class="btn-view" href="<?= BASE_URL ?>/Public/index.php?page=my-reservations">View Reservations</a>
        </div>
    <?php endif; ?>
</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>
