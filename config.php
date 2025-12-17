<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "user_db";

$conn = new mysqli($host, $user, $password, $database);

function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}


try {
    $pdo = new PDO("mysql:host=$host; dbname=$database; charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}

if ($conn->connect_error) {
    die("Connection failed: ". $conn->connect_error);

}

?>