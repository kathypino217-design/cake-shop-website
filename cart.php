<?php
session_start();
require "config1.php"; // database connection

// Handle adding to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cake_id'], $_POST['qty'])) {
    $cake_id = (int) $_POST['cake_id'];
    $qty = max(1, (int) $_POST['qty']);

    // Fetch cake details
    $stmt = $pdo->prepare("SELECT * FROM cakes WHERE id = ?");
    $stmt->execute([$cake_id]);
    $cake = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cake) {
        // Initialize cart if not yet set
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // ✅ If same cake already exists, increase its quantity
        if (isset($_SESSION['cart'][$cake_id])) {
            $_SESSION['cart'][$cake_id]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$cake_id] = [
                'id'    => $cake['id'],
                'name'  => $cake['name'],
                'price' => $cake['price'],
                'image' => $cake['image'],
                'qty'   => $qty
            ];
        }
    }

    // Redirect to cart page to prevent resubmission
    header("Location: cart.php");
    exit;
}

// Build items and total
$items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $c) {
        $line = $c['price'] * $c['qty'];
        $items[] = [
            'id'    => $c['id'],
            'name'  => $c['name'],
            'price' => $c['price'],
            'image' => $c['image'],
            'qty'   => $c['qty'],
            'line'  => $line
        ];
        $total += $line;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Cart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4 text-center">🛒 Your Order</h2>

  <?php if (!$items): ?>
    <div class="alert alert-info text-center">
      Your cart is empty. <a href="cake_category.php" class="alert-link">Shop now</a>.
    </div>
  <?php else: ?>
    <div class="card shadow">
      <div class="card-body">
        <table class="table table-bordered align-middle text-center">
          <thead class="table-light">
            <tr>
              <th>Photo</th>
              <th>Cake</th>
              <th>Price</th>
              <th>Qty</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($items as $it): ?>
              <tr>
                <td><img src="<?= htmlspecialchars($it['image']) ?>" width="100" class="rounded" alt="cake"></td>
                <td><?= htmlspecialchars($it['name']) ?></td>
                <td>₱<?= number_format($it['price'], 2) ?></td>
                <td><?= $it['qty'] ?></td>
                <td>₱<?= number_format($it['line'], 2) ?></td>
              </tr>
            <?php endforeach; ?>

            <tr class="table-info">
              <td colspan="4" class="text-end"><b>Grand Total</b></td>
              <td><b>₱<?= number_format($total, 2) ?></b></td>
            </tr>
          </tbody>
        </table>

        <div class="d-flex justify-content-between">
          <a href="cake_category.php" class="btn btn-secondary">← Back to Shop</a>
          <a href="checkout.php" class="btn btn-success">Proceed to Checkout →</a>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
