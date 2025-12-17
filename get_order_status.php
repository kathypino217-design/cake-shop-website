<?php
require 'config1.php';

$order_id = intval($_GET['order_id']);
$email = $_GET['email'];

$stmt = $conn->prepare("SELECT status FROM orders WHERE id = ? AND email = ?");
$stmt->bind_param("is", $order_id, $email);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

echo json_encode(['status' => $order['status'] ?? null]);
?>
