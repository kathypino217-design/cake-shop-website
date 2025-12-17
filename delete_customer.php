<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cakeshop";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database error");
}

$id = $_GET['id'] ?? 0;

if ($id == 0) {
    echo "Invalid ID";
    exit;
}

$sql = "DELETE FROM customers WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "Customer deleted";
} else {
    echo "Error deleting";
}

$stmt->close();
$conn->close();
?>
