<?php

declare(strict_types=1);

namespace App\Modules\Reservation\Presentation\Controllers;

use App\Shared\Core\Database;
use App\Shared\Core\InvoiceManager;

class InvoiceController
{
    public function __construct(
        private $service
    ) {}

    public function myInvoices(): void
    {
        if (empty($_SESSION['user']['id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $db = Database::getConnection();
        $invoices = InvoiceManager::getInvoicesForUser($db, (int)$_SESSION['user']['id']);
        $section = 'my-invoices';

        require BASE_PATH . '/App/Modules/Reservation/Presentation/Views/my-invoices.php';
    }

    public function viewInvoice(): void
    {
        $invoiceId = (int)($_GET['invoice_id'] ?? 0);
        $reservationId = (int)($_GET['reservation_id'] ?? 0);
        $db = Database::getConnection();
        $invoice = null;

        if (!empty($_SESSION['admin'])) {
            if ($invoiceId > 0) {
                $invoice = InvoiceManager::findInvoiceById($db, $invoiceId);
            }
        } elseif (!empty($_SESSION['user']['id'])) {
            $userId = (int)$_SESSION['user']['id'];

            if ($invoiceId > 0) {
                $invoice = InvoiceManager::getInvoiceForUser($db, $invoiceId, $userId);
            } elseif ($reservationId > 0) {
                $invoice = InvoiceManager::getInvoiceForReservation($db, $reservationId, $userId);
            }
        }

        if (!$invoice) {
            http_response_code(404);
            echo '<h1>Invoice not found</h1>';
            echo '<p>The invoice request could not be found or access was denied.</p>';
            exit;
        }

        $section = 'my-invoices';
        require BASE_PATH . '/App/Modules/Reservation/Presentation/Views/invoice-details.php';
    }

    public function adminInvoices(): void
    {
        if (empty($_SESSION['admin'])) {
            header('Location: index.php?page=admin-login');
            exit;
        }

        $db = Database::getConnection();
        $invoices = InvoiceManager::getAllInvoices($db);

        require BASE_PATH . '/App/Modules/Reservation/Presentation/Views/admin-invoices.php';
    }

    public function downloadInvoice(): void
    {
        $invoiceId = (int)($_GET['invoice_id'] ?? 0);
        if ($invoiceId <= 0) {
            http_response_code(404);
            echo 'Invalid invoice request.';
            exit;
        }

        $db = Database::getConnection();
        $invoice = null;

        if (!empty($_SESSION['admin'])) {
            $invoice = InvoiceManager::findInvoiceById($db, $invoiceId);
        } elseif (!empty($_SESSION['user']['id'])) {
            $invoice = InvoiceManager::getInvoiceForUser($db, $invoiceId, (int)$_SESSION['user']['id']);
        }

        if (!$invoice) {
            http_response_code(404);
            echo 'Invoice not found or access denied.';
            exit;
        }

        $binaryPdf = InvoiceManager::createPdf($invoice);

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="invoice-' . preg_replace('/[^A-Za-z0-9_-]/', '', $invoice['invoice_number']) . '.pdf"');
        header('Content-Length: ' . strlen($binaryPdf));
        echo $binaryPdf;
        exit;
    }
}
