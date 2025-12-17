<?php
require 'config1.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize input
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);
    $cake_id = trim($_POST['cake']);
    $quantity = intval($_POST['quantity']);
    $message = trim($_POST['message']);

    // Handle image upload if exists
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/'; // Make sure this folder exists and is writable
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $filename = basename($_FILES['image']['name']);
        $targetFile = $uploadDir . time() . '_' . preg_replace("/[^a-zA-Z0-9\._-]/", "_", $filename);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = $targetFile;
        } else {
            echo "Error uploading image.";
            exit;
        }
    }

    $pickup_date = trim($_POST['pickup_date']);

// Insert order into database
$stmt = $pdo->prepare("INSERT INTO orders (name, email, address, contact, cake, quantity, message, image, pickup_date, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
$stmt->execute([$name, $email, $address, $contact, $cake_id, $quantity, $message, $imagePath, $pickup_date]);


    try {
        // Insert order into database
        $stmt = $pdo->prepare("INSERT INTO orders (name, email, address, contact, cake, quantity, message, image, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$name, $email, $address, $contact, $cake, $quantity, $message, $imagePath]);

        // Get the last inserted order id
        $orderId = $pdo->lastInsertId();

        // Redirect to receipt page
        header("Location: receipt.php?order_id=" . $orderId);
        exit;

    } catch (PDOException $e) {
        echo "Error saving order: " . $e->getMessage();
        exit;
    }


} else {
    echo "Invalid request.";
    exit;
}
?>
