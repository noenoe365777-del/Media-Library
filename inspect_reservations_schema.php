<?php
$db = new PDO('mysql:host=localhost;dbname=database01;charset=utf8mb4','root','', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$stmt = $db->query("SHOW TABLES LIKE 'reservations'");
$tables = $stmt->fetchAll();
echo 'TABLES: ' . count($tables) . "\n";
if (count($tables)) {
    $stmt = $db->query('DESCRIBE reservations');
    foreach ($stmt->fetchAll() as $row) {
        echo implode(' | ', $row) . "\n";
    }
}
