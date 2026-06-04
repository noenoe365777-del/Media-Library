<?php
$db = new PDO('mysql:host=localhost;dbname=database01;charset=utf8mb4','root','', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$procs = ['sp_recent_reservations', 'sp_recent_admin_activity'];
foreach ($procs as $proc) {
    echo "PROC $proc\n";
    try {
        $stmt = $db->query('SHOW CREATE PROCEDURE ' . $proc);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo ($row['Create Procedure'] ?? $row['Create Procedure ']) . "\n\n";
    } catch (PDOException $e) {
        echo 'ERROR: ' . $e->getMessage() . "\n\n";
    }
}
