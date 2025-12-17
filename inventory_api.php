<?php
require 'config1.php'; // PDO connection

$action = $_GET['action'] ?? '';

if ($action === 'fetch') {
    $stmt = $pdo->query("SELECT * FROM inventory ORDER BY id DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}

elseif ($action === 'add') {
    $data = json_decode(file_get_contents("php://input"), true);
    $name = $data['name'] ?? '';
    $quantity = (int)($data['quantity'] ?? 0);
    $category = $data['category'] ?? '';

    if ($name && $quantity && $category) {
        $status = ($quantity < 5) ? 'Low Stock' : 'In Stock';
        $stmt = $pdo->prepare("INSERT INTO inventory (name, quantity, category, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $quantity, $category, $status]);
        echo json_encode(['success' => true, 'message' => 'Item added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Missing data']);
    }
}

elseif ($action === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM inventory WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
    }
}
?>
