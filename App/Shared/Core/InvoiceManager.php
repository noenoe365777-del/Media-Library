<?php

declare(strict_types=1);

namespace App\Shared\Core;

use PDO;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class InvoiceManager
{
    public static function findInvoiceByReservation(PDO $db, int $reservationId): ?array
    {
        $stmt = $db->prepare(
            'SELECT i.*, p.stripe_session_id, p.stripe_payment_intent_id, p.status AS payment_status
             FROM invoices i
             LEFT JOIN stripe_payments p ON p.payment_id = i.payment_id
             WHERE i.reservation_id = ?
             LIMIT 1'
        );
        $stmt->execute([$reservationId]);

        $invoice = $stmt->fetch(PDO::FETCH_ASSOC);
        return $invoice ?: null;
    }

    public static function findInvoiceById(PDO $db, int $invoiceId): ?array
    {
        $stmt = $db->prepare(
            'SELECT i.*, p.stripe_session_id, p.stripe_payment_intent_id, p.status AS payment_status,
                    r.user_id, r.media_id, r.status AS reservation_status, r.paid_at, r.reservation_date,
                    m.title AS media_title
             FROM invoices i
             LEFT JOIN stripe_payments p ON p.payment_id = i.payment_id
             LEFT JOIN reservations r ON r.reservation_id = i.reservation_id
             LEFT JOIN media m ON m.media_id = r.media_id
             WHERE i.invoice_id = ?
             LIMIT 1'
        );
        $stmt->execute([$invoiceId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function createPaymentRecord(PDO $db, int $reservationId, string $stripeSessionId, string $stripePaymentIntentId, int $amountCents, string $currency = 'usd'): int
    {
        $stmt = $db->prepare(
            'SELECT payment_id
             FROM stripe_payments
             WHERE stripe_session_id = ?
                OR stripe_payment_intent_id = ?
                OR (reservation_id = ? AND amount_cents = ?)
             LIMIT 1'
        );
        $stmt->execute([
            $stripeSessionId,
            $stripePaymentIntentId,
            $reservationId,
            $amountCents,
        ]);

        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($existing) {
            return (int)$existing['payment_id'];
        }

        $insert = $db->prepare(
            'INSERT INTO stripe_payments
             (reservation_id, stripe_session_id, stripe_payment_intent_id, amount_cents, currency, status, created_at)
             VALUES (?, ?, ?, ?, ?, ?, NOW())'
        );
        $insert->execute([
            $reservationId,
            $stripeSessionId ?: null,
            $stripePaymentIntentId ?: null,
            $amountCents,
            strtolower($currency),
            'paid',
        ]);

        return (int)$db->lastInsertId();
    }

    public static function createInvoiceRecord(PDO $db, int $reservationId, int $paymentId, int $amountCents, string $currency = 'usd'): int
    {
        $existing = self::findInvoiceByReservation($db, $reservationId);
        if ($existing) {
            return (int)$existing['invoice_id'];
        }

        $insert = $db->prepare(
            'INSERT INTO invoices
             (reservation_id, payment_id, invoice_number, amount_cents, currency, issued_at, due_date)
             VALUES (?, ?, ?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY))'
        );

        $invoiceNumber = self::generateInvoiceNumber($db);
        $insert->execute([
            $reservationId,
            $paymentId,
            $invoiceNumber,
            $amountCents,
            strtolower($currency),
        ]);

        return (int)$db->lastInsertId();
    }

    public static function saveInvoicePdfPath(PDO $db, int $invoiceId, string $pdfPath): bool
    {
        $update = $db->prepare(
            'UPDATE invoices SET pdf_path = ? WHERE invoice_id = ?'
        );

        return $update->execute([$pdfPath, $invoiceId]);
    }

    public static function getInvoiceStorageDirectory(): string
    {
        $directory = dirname(__DIR__, 3) . '/storage/invoices';
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }
        return $directory;
    }

    public static function getInvoiceFileName(array $invoice): string
    {
        $invoiceNumber = preg_replace('/[^A-Za-z0-9_-]/', '', $invoice['invoice_number'] ?? 'invoice');
        return sprintf('invoice-%s.pdf', $invoiceNumber);
    }

    public static function getInvoiceFilePath(array $invoice): string
    {
        return self::getInvoiceStorageDirectory() . '/' . self::getInvoiceFileName($invoice);
    }

    public static function getInvoiceRelativeFilePath(array $invoice): string
    {
        return 'storage/invoices/' . self::getInvoiceFileName($invoice);
    }

    private static function resolveInvoicePdfPath(array $invoice): ?string
    {
        if (empty($invoice['pdf_path'])) {
            return null;
        }

        $pdfPath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $invoice['pdf_path']);
        if (preg_match('#^(?:[A-Za-z]:|\\\\|/)#', $pdfPath)) {
            return $pdfPath;
        }

        return dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . ltrim($pdfPath, DIRECTORY_SEPARATOR);
    }

    public static function ensureInvoicePdfFile(PDO $db, array $invoice): string
    {
        $savedPath = self::resolveInvoicePdfPath($invoice);
        if ($savedPath && is_file($savedPath)) {
            return $savedPath;
        }

        $binaryPdf = self::createPdf($invoice);
        $filePath = self::getInvoiceFilePath($invoice);
        if (file_put_contents($filePath, $binaryPdf) === false) {
            throw new \RuntimeException('Failed to write invoice PDF to storage.');
        }

        self::saveInvoicePdfPath($db, (int)$invoice['invoice_id'], self::getInvoiceRelativeFilePath($invoice));
        return $filePath;
    }

    public static function getInvoiceForReservation(PDO $db, int $reservationId, int $userId): ?array
    {
        $stmt = $db->prepare(
            'SELECT i.*, p.stripe_session_id, p.stripe_payment_intent_id, p.status AS payment_status,
                    r.user_id, r.media_id, r.status AS reservation_status, r.paid_at, r.reservation_date,
                    m.title AS media_title
             FROM invoices i
             LEFT JOIN stripe_payments p ON p.payment_id = i.payment_id
             LEFT JOIN reservations r ON r.reservation_id = i.reservation_id
             LEFT JOIN media m ON m.media_id = r.media_id
             WHERE i.reservation_id = ?
               AND r.user_id = ?
             LIMIT 1'
        );
        $stmt->execute([$reservationId, $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function getInvoicesForUser(PDO $db, int $userId): array
    {
        $stmt = $db->prepare(
            'SELECT i.*, p.stripe_session_id, p.stripe_payment_intent_id, p.status AS payment_status,
                    r.user_id, r.media_id, r.status AS reservation_status, r.paid_at, r.reservation_date,
                    m.title AS media_title
             FROM invoices i
             LEFT JOIN stripe_payments p ON p.payment_id = i.payment_id
             LEFT JOIN reservations r ON r.reservation_id = i.reservation_id
             LEFT JOIN media m ON m.media_id = r.media_id
             WHERE r.user_id = ?
             ORDER BY i.issued_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getInvoiceForUser(PDO $db, int $invoiceId, int $userId): ?array
    {
        $stmt = $db->prepare(
            'SELECT i.*, p.stripe_session_id, p.stripe_payment_intent_id, p.status AS payment_status,
                    r.user_id, r.media_id, r.status AS reservation_status, r.paid_at, r.reservation_date,
                    m.title AS media_title
             FROM invoices i
             LEFT JOIN stripe_payments p ON p.payment_id = i.payment_id
             LEFT JOIN reservations r ON r.reservation_id = i.reservation_id
             LEFT JOIN media m ON m.media_id = r.media_id
             WHERE i.invoice_id = ?
               AND r.user_id = ?
             LIMIT 1'
        );
        $stmt->execute([$invoiceId, $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function getAllInvoices(PDO $db): array
    {
        $stmt = $db->prepare(
            'SELECT i.*, p.stripe_session_id, p.stripe_payment_intent_id, p.status AS payment_status,
                    r.user_id, r.media_id, r.status AS reservation_status, r.paid_at, r.reservation_date,
                    m.title AS media_title
             FROM invoices i
             LEFT JOIN stripe_payments p ON p.payment_id = i.payment_id
             LEFT JOIN reservations r ON r.reservation_id = i.reservation_id
             LEFT JOIN media m ON m.media_id = r.media_id
             ORDER BY i.issued_at DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function generateInvoiceNumber(PDO $db): string
    {
        return sprintf(
            'INV-%s-%s',
            date('YmdHis'),
            strtoupper(substr(bin2hex(random_bytes(3)), 0, 6))
        );
    }

    public static function createPdf(array $invoice): string
    {
        $lines = [
            'Invoice: ' . ($invoice['invoice_number'] ?? 'N/A'),
            'Reservation ID: ' . ($invoice['reservation_id'] ?? 'N/A'),
            'Item: ' . ($invoice['media_title'] ?? 'N/A'),
            'Amount: $' . number_format((float)($invoice['amount_cents'] ?? 0) / 100, 2),
            'Currency: ' . strtoupper($invoice['currency'] ?? 'usd'),
            'Issued: ' . ($invoice['issued_at'] ?? date('Y-m-d H:i:s')),
            'Due Date: ' . ($invoice['due_date'] ?? date('Y-m-d H:i:s', strtotime('+30 days'))),
            'Payment Status: ' . ($invoice['payment_status'] ?? 'paid'),
            'Stripe Session: ' . ($invoice['stripe_session_id'] ?? '-'),
            'Payment Intent: ' . ($invoice['stripe_payment_intent_id'] ?? '-'),
        ];

        return self::buildPdf($lines);
    }

    public static function sendPaymentConfirmationEmail(array $invoice, string $recipientEmail): bool
    {
        $host = getenv('MAIL_HOST') ?: '';
        $user = getenv('MAIL_USERNAME') ?: getenv('MAIL_USER');
        $pass = getenv('MAIL_PASSWORD') ?: ''; 
        $from = getenv('MAIL_FROM') ?: 'no-reply@localhost';
        if (!$host || !$user || !$pass) {
            return false;
        }

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $host;
            $mail->SMTPAuth = true;
            $mail->Username = $user;
            $mail->Password = $pass;
            $mail->SMTPSecure = getenv('MAIL_ENCRYPTION') ?: 'tls';
            $mail->Port = (int)(getenv('MAIL_PORT') ?: 587);
            $mail->setFrom($from, 'MediaLibrary');
            $mail->addAddress($recipientEmail);
            $mail->Subject = 'Payment Confirmation and Invoice';
            $mail->Body = sprintf(
                "Your payment for reservation %s was successful. Your invoice number is %s.",
                $invoice['reservation_id'] ?? 'N/A',
                $invoice['invoice_number'] ?? 'N/A'
            );
            $mail->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    private static function buildPdf(array $lines): string
    {
        $stream = '';
        $y = 750;
        foreach ($lines as $line) {
            $escaped = self::escapePdfString($line);
            $stream .= "BT /F1 12 Tf 40 {$y} Td ({$escaped}) Tj ET\n";
            $y -= 18;
        }

        $objects = [];
        $objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $objects[] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $objects[] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj\n";
        $objects[] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
        $objects[] = "5 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n{$stream}endstream\nendobj\n";

        $offsets = [];
        $pdf = "%PDF-1.3\n";
        $position = strlen($pdf);

        foreach ($objects as $object) {
            $offsets[] = $position;
            $pdf .= $object;
            $position = strlen($pdf);
        }

        $xref = "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $xref .= sprintf('%010d 00000 n \n', $offset);
        }

        $trailer = "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n" . strlen($pdf) . "\n%%EOF";

        return $pdf . $xref . $trailer;
    }

    private static function escapePdfString(string $value): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $value);
    }
}
