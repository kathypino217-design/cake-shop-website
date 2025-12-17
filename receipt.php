<?php
require "config1.php";

if (!isset($_GET['order_id'])) {
    echo "Invalid receipt.";
    exit;
}

$order_id = intval($_GET['order_id']);

// --- Fetch order ---
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    echo "Receipt not found.";
    exit;
}

// --- Fetch items ---
$stmtItems = $pdo->prepare("SELECT oi.*, c.name, c.image FROM order_items oi 
                            JOIN cakes c ON oi.cake_id = c.id
                            WHERE order_id = ?");
$stmtItems->execute([$order_id]);
$items = $stmtItems->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Receipt #<?= $order_id ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


<style>
.btn-back {
    display: inline-block;
    padding: 10px 20px;
    background-color: #007bff;
    color: white !important;
    text-decoration: none;
    border-radius: 5px;
    transition: background 0.3s;
}

.btn-back:hover {
    background-color: #0056b3;
}

/* Add spacing below table */
.mt-4 {
    margin-top: 1.5rem;
}
</style>
</head>
<body onload="window.print()" class="p-4">

<h2>🧾 Order Receipt</h2>
<p><b>Order ID:</b> <?= $order_id ?></p>
<p><b>Name:</b> <?= htmlspecialchars($order['name']) ?></p>
<p><b>Email:</b> <?= htmlspecialchars($order['email']) ?></p>
<p><b>Address:</b> <?= htmlspecialchars($order['address']) ?></p>
<p><b>Contact:</b> <?= htmlspecialchars($order['contact']) ?></p>
<p><b>Message:</b> <?= htmlspecialchars($order['message']) ?></p>

<hr>

<h4>Order Items</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Cake</th>
            <th>Qty</th>
            
            <th>Price</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $grand = 0;
        foreach ($items as $i): 
            $line = $i['price'] * $i['quantity'];
            $grand += $line;
        ?>
        <tr>
            <td><?= htmlspecialchars($i['name']) ?></td>
            <td><?= $i['quantity'] ?></td>
            <td>₱<?= number_format($i['price'],2) ?></td>
            <td>₱<?= number_format($line,2) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr class="table-info">
            <td colspan="3"><b>Grand Total</b></td>
            <td><b>₱<?= number_format($grand,2) ?></b></td>
        </tr>
    </tbody>
</table>

<div class="mt-4">
    <a href="user_page.php" class="btn btn-primary">⬅ Back to Shop</a>
</div>


</body>
</html>
 

