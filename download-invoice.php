<?php

session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/App/Shared/Core/Database.php';
require_once __DIR__ . '/App/Shared/Core/InvoiceManager.php';

$db = App\Shared\Core\Database::getConnection();
$invoiceId = (int)($_GET['invoice_id'] ?? 0);
$userId = (int)($_SESSION['user']['id'] ?? 0);
$admin = $_SESSION['admin'] ?? null;

if ($invoiceId <= 0) {
    http_response_code(404);
    echo 'Invalid invoice request.';
    exit;
}

$invoice = null;
if ($admin) {
    $invoice = App\Shared\Core\InvoiceManager::findInvoiceById($db, $invoiceId);
} elseif ($userId > 0) {
    $invoice = App\Shared\Core\InvoiceManager::getInvoiceForUser($db, $invoiceId, $userId);
}

if (!$invoice) {
    http_response_code(404);
    echo 'Invoice not found or access denied.';
    exit;
}

try {
    $filePath = App\Shared\Core\InvoiceManager::ensureInvoicePdfFile($db, $invoice);
} catch (Throwable $exception) {
    http_response_code(500);
    echo 'Unable to create invoice PDF: ' . htmlspecialchars($exception->getMessage());
    exit;
}

if (!is_file($filePath)) {
    http_response_code(500);
    echo 'Stored invoice PDF not found.';
    exit;
}

if (ob_get_level()) {
    ob_end_clean();
}

$fileName = basename($filePath);
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $fileName . '"');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
