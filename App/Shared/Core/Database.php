<?php
namespace App\Shared\Core;
use PDO;
//System Path(for php)
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

// browser path (for css, js, images)
if (!defined('BASE_URL')) {
    define('BASE_URL', '/MediaLibrary');
}
class Database
{
    private static ?PDO $connection = null; // db driver
    private static string $host   = '127.0.0.1';
    private static string $dbname = 'Database01';
    private static string $user   = 'root';
    private static string $pass   = '';

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            self::$connection = new PDO(
                "mysql:host=" . self::$host . ";port=3306; dbname=" . self::$dbname . ";charset=utf8",
                self::$user,
                self::$pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

            self::ensureInvoiceSchema(self::$connection);
        }

        return self::$connection;
    }

    private static function ensureInvoiceSchema(PDO $db): void
    {
        $db->exec(
            'CREATE TABLE IF NOT EXISTS stripe_payments (
                payment_id INT AUTO_INCREMENT PRIMARY KEY,
                reservation_id INT NOT NULL,
                stripe_session_id VARCHAR(255) DEFAULT NULL,
                stripe_payment_intent_id VARCHAR(255) DEFAULT NULL,
                amount_cents INT NOT NULL,
                currency VARCHAR(20) NOT NULL DEFAULT "usd",
                status VARCHAR(50) NOT NULL DEFAULT "paid",
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX (reservation_id)
            )'
        );

        $db->exec(
            'CREATE TABLE IF NOT EXISTS invoices (
                invoice_id INT AUTO_INCREMENT PRIMARY KEY,
                reservation_id INT NOT NULL,
                payment_id INT DEFAULT NULL,
                invoice_number VARCHAR(100) NOT NULL UNIQUE,
                amount_cents INT NOT NULL,
                currency VARCHAR(20) NOT NULL DEFAULT "usd",
                pdf_path VARCHAR(1024) DEFAULT NULL,
                issued_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                due_date DATETIME DEFAULT NULL,
                INDEX (reservation_id),
                INDEX (payment_id)
            )'
        );

        $columnCheck = $db->query("SHOW COLUMNS FROM invoices LIKE 'pdf_path'");
        if ($columnCheck === false || $columnCheck->rowCount() === 0) {
            $db->exec('ALTER TABLE invoices ADD COLUMN pdf_path VARCHAR(1024) DEFAULT NULL');
        }
    }
}
