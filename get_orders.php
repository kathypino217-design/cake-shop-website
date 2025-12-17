<?php
require "config1.php";

$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 50");
$orders = $stmt->fetchAll();

echo json_encode($orders);
?>
