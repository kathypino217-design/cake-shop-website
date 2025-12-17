<?php
require "config1.php";

$stmt = $pdo->query("SELECT * FROM products ORDER BY name");
$products = $stmt->fetchAll();

echo json_encode($products);
?>
