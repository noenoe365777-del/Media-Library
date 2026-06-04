<?php

require '../App/Shared/Core/Database.php';

use inc\Database;

$db = Database::getConnection();

echo "Database Connected Successfully";