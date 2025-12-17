<?php
$host = "127.0.0.1";   // or "localhost"
$db   = "cakeshop";    // your database name
$user = "root";        // your MySQL username
$pass = "";            // your MySQL password (empty in XAMPP by default)
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";



function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}


?>
