<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/App/Shared/Core/Database.php';
require_once __DIR__ . '/App/Shared/Core/InvoiceManager.php';

$payload = @file_get_contents('php://input');
$sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
$webhookSecret = getenv('STRIPE_WEBHOOK_SECRET') ?: '';

try {
    if ($webhookSecret !== '') {
        $event = \Stripe\Webhook::constructEvent(
            $payload,
            $sigHeader,
            $webhookSecret
        );
        $payloadData = json_decode(json_encode($event), true);
    } else {
        $payloadData = json_decode($payload, true);
        if (!is_array($payloadData)) {
            throw new RuntimeException('Invalid webhook payload.');
        }
    }
} catch (\Throwable $exception) {
    http_response_code(400);
    echo 'Webhook error: ' . $exception->getMessage();
    exit;
}

$eventType = $payloadData['type'] ?? '';
$object = $payloadData['data']['object'] ?? [];
$reservationId = intval($object['metadata']['reservation_id'] ?? 0);

if ($reservationId <= 0) {
    http_response_code(400);
    echo 'Missing reservation metadata.';
    exit;
}

$db = App\Shared\Core\Database::getConnection();

if ($eventType === 'checkout.session.completed') {
    $stripeSessionId = $object['id'] ?? '';
    $paymentIntentId = $object['payment_intent'] ?? '';
    $amountCents = intval($object['amount_total'] ?? ($object['amount_subtotal'] ?? 1000));
    $currency = $object['currency'] ?? 'usd';
    $customerEmail = $object['customer_details']['email'] ?? $object['customer_email'] ?? '';

    $db->prepare(
        'UPDATE reservations SET status = "Paid", paid_at = NOW() WHERE reservation_id = ?'
    )->execute([$reservationId]);

    $paymentId = App\Shared\Core\InvoiceManager::createPaymentRecord(
        $db,
        $reservationId,
        $stripeSessionId,
        $paymentIntentId,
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

    $invoice = App\Shared\Core\InvoiceManager::findInvoiceById($db, $invoiceId);
    if ($invoice) {
        App\Shared\Core\InvoiceManager::ensureInvoicePdfFile($db, $invoice);
    }

    if (!empty($customerEmail)) {
        App\Shared\Core\InvoiceManager::sendPaymentConfirmationEmail(
            $invoice ?: [],
            $customerEmail
        );
    }
}

http_response_code(200);
echo 'Webhook received';
