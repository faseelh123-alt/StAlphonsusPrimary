<?php
$host = '127.0.0.1';     // safer than 'localhost'
$user = 'root';
$pass = '';              // or your actual root password
$db   = 'stalphonsus';   // ✅ correct name
$port = 3306;            // change to 3307 if XAMPP uses that

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db, $port);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die("DB connect failed: " . $e->getMessage());
}