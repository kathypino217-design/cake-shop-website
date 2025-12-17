<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cakeshop";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// ✔ Change created_at → pickup_date
$query = "SELECT DISTINCT pickup_date FROM orders";
$result = $conn->query($query);

$dates = [];
while ($row = $result->fetch_assoc()) {
    $dates[] = $row['pickup_date'];
}

echo json_encode($dates);
?>

