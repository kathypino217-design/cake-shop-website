<?php
require "config1.php"; // your database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['reservation_date'];
    $name = $_POST['customer_name'];
    $event = $_POST['event_type'];
    $cake = $_POST['cake_details'];

    $stmt = $pdo->prepare("INSERT INTO reservations (reservation_date, customer_name, event_type, cake_details) VALUES (?, ?, ?, ?)");
    $success = $stmt->execute([$date, $name, $event, $cake]);

    echo json_encode(['success' => $success]);
}
?>
