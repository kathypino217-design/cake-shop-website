<?php
require "config1.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // Handle image upload
    $targetDir = "uploads/cakes/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        // Save product into DB
        $stmt = $pdo->prepare("INSERT INTO cakes (name, price, stock, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $price, $stock, $targetFile]);

        header("Location: admin_dashboard.php?success=1");
        exit;
    } else {
        echo "Error uploading image.";
    }
}
