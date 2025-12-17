<?php
require 'config1.php';

$date = $_GET['date'] ?? date("Y-m-d");

$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_date = ?");
$stmt->execute([$date]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($orders);
?>
