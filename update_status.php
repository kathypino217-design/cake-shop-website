<?php
session_start();
require 'config1.php'; // Make sure this connects to your DB using $pdo

// Optional: Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo "Access denied";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get POST data safely
    $order_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';

    // Validate status
    $valid_statuses = ['pending', 'ready for pickup', 'ready for delivery', 'completed'];
    if (!in_array(strtolower($status), $valid_statuses)) {
        http_response_code(400);
        echo "Invalid status";
        exit;
    }

    // Update the order status
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $updated = $stmt->execute([$status, $order_id]);

    if ($updated) {
        echo "success";
    } else {
        http_response_code(500);
        echo "Failed to update status";
    }
} else {
    http_response_code(405);
    echo "Method not allowed";
}
?>
