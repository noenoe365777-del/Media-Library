<?php
$pageTitle = 'Invoice Details';
require BASE_PATH . '/view/layout/header.php';
?>

<style>
.invoice-details { max-width:900px; margin:40px auto; padding:20px; }
.invoice-card { background:#fff; border-radius:15px; box-shadow:0 8px 25px rgba(0,0,0,.08); padding:32px; }
.invoice-card h2 { margin-top:0; color:#2c3e50; }
.invoice-meta { display:grid; grid-template-columns:1fr 1fr; gap:18px; margin:24px 0; }
.invoice-meta div { padding:18px; background:#f8f9fa; border-radius:12px; }
.invoice-table { width:100%; border-collapse:collapse; margin-top:16px; }
.invoice-table th, .invoice-table td { text-align:left; padding:12px; border-bottom:1px solid #e9ecef; }
.btn-download { display:inline-block; padding:12px 20px; background:#0d6efd; color:#fff; text-decoration:none; border-radius:8px; }
.btn-download:hover { background:#0b5ed7; }
</style>

<div class="invoice-details">
    <div class="invoice-card">
        <h2>Invoice <?= htmlspecialchars($invoice['invoice_number']) ?></h2>
        <p>Reservation ID: <?= htmlspecialchars($invoice['reservation_id']) ?></p>

        <div class="invoice-meta">
            <div>
                <strong>Item</strong><br>
                <?= htmlspecialchars($invoice['media_title'] ?? '-') ?>
            </div>
            <div>
                <strong>Amount</strong><br>
                $<?= number_format((float)($invoice['amount_cents'] ?? 0) / 100, 2) ?> <?= strtoupper(htmlspecialchars($invoice['currency'] ?? 'usd')) ?>
            </div>
            <div>
                <strong>Status</strong><br>
                <?= htmlspecialchars($invoice['reservation_status'] ?? '-') ?>
            </div>
            <div>
                <strong>Issued</strong><br>
                <?= htmlspecialchars($invoice['issued_at'] ?? '-') ?>
            </div>
        </div>

        <table class="invoice-table">
            <tr><th>Invoice Number</th><td><?= htmlspecialchars($invoice['invoice_number']) ?></td></tr>
            <tr><th>Reservation ID</th><td><?= htmlspecialchars($invoice['reservation_id']) ?></td></tr>
            <tr><th>Payment Status</th><td><?= htmlspecialchars($invoice['payment_status'] ?? '-') ?></td></tr>
            <tr><th>Stripe Session</th><td><?= htmlspecialchars($invoice['stripe_session_id'] ?? '-') ?></td></tr>
            <tr><th>Payment Intent</th><td><?= htmlspecialchars($invoice['stripe_payment_intent_id'] ?? '-') ?></td></tr>
            <tr><th>Due Date</th><td><?= htmlspecialchars($invoice['due_date'] ?? '-') ?></td></tr>
        </table>

        <a class="btn-download" href="<?= BASE_URL ?>/Public/index.php?page=download-invoice&invoice_id=<?= (int)$invoice['invoice_id'] ?>">Download Invoice PDF</a>
    </div>
</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>
