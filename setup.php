<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/App/Shared/Core/Database.php';

use inc\Database;

header('Content-Type: text/html; charset=utf-8');

echo '<h3>MediaLibrary setup</h3>';

try {
    $db = Database::getConnection();

    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INT NOT NULL AUTO_INCREMENT,
        username VARCHAR(100) NOT NULL,
        email VARCHAR(255) NOT NULL,
        password VARCHAR(255) NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY uniq_username (username),
        UNIQUE KEY uniq_email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

    echo '<p>`users` table created or already exists.</p>';

    // Insert a test user if it doesn't exist
    $testUser = 'test';
    $testEmail = 'test@example.com';
    $testPasswordPlain = 'password';
    $stmt = $db->prepare('SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1');
    $stmt->execute([':username' => $testUser, ':email' => $testEmail]);

    if ($stmt->fetch()) {
        echo '<p>Test user already exists (username: <strong>test</strong> / password: <strong>password</strong>).</p>';
    } else {
        $hash = password_hash($testPasswordPlain, PASSWORD_DEFAULT);
        $ins = $db->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
        $ins->execute([':username' => $testUser, ':email' => $testEmail, ':password' => $hash]);
        echo '<p>Inserted test user: <strong>test</strong> / <strong>password</strong>.</p>';
    }

    echo '<p>Setup complete. You can remove this file after running it.</p>';
} catch (Exception $e) {
    echo '<p style="color:red">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
}
