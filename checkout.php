<?php
session_start();
require "config1.php";

// Make sure cart is not empty
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);
    $message = trim($_POST['message']);

    if ($address === "" || $contact === "" || $name === "" || $email === "") {
        $error = "All fields are required.";
    } else {
        // ✅ Handle uploaded image
        $imagePath = null;
        if (!empty($_FILES['image']['name'])) {
            $targetDir = "uploads/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            $imageName = time() . "_" . basename($_FILES['image']['name']);
            $targetFilePath = $targetDir . $imageName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
                $imagePath = $targetFilePath;
            }
        }

        // Calculate total
        $total = 0;
        foreach ($_SESSION['cart'] as $c) {
            $total += $c['price'] * $c['qty'];
        }

        // ✅ Insert order
        $stmt = $pdo->prepare("INSERT INTO orders (total, name, email, address, contact, message, image_path, status, created_at) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$total, $name, $email, $address, $contact, $message, $imagePath]);
        $order_id = $pdo->lastInsertId();

        // Get the order ID for the receipt
        $order_id = $pdo->lastInsertId();


        // Insert order items
        $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, cake_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($_SESSION['cart'] as $c) {
            $stmtItem->execute([$order_id, $c['id'], $c['qty'], $c['price']]);
        }

        // Clear cart
        unset($_SESSION['cart']);

        // Redirect to receipt page
header("Location: receipt.php?order_id=" . $order_id);
exit;

   
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Checkout</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .message-container {
      position: relative;
    }
    .camera-icon {
      position: absolute;
      right: 10px;
      bottom: 10px;
      font-size: 22px;
      cursor: pointer;
      opacity: 0.7;
    }
    .camera-icon:hover {
      opacity: 1;
    }
    input[type="file"] {
      display: none;
    }
  </style>
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow">
        <div class="card-body">
          <h2 class="mb-4">🧾 Checkout</h2>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>

          <!-- Order Summary -->
          <h5>Order Summary</h5>
          <table class="table table-bordered align-middle mb-4">
            <thead class="table-light">
              <tr><th>Photo</th><th>Cake</th><th>Price</th><th>Qty</th><th>Total</th></tr>
            </thead>
            <tbody>
              <?php 
              $grand = 0;
              foreach ($_SESSION['cart'] as $c): 
                $line = $c['price'] * $c['qty'];
                $grand += $line;
              ?>
                <tr>
                  <td><img src="<?= htmlspecialchars($c['image']) ?>" width="70"></td>
                  <td><?= htmlspecialchars($c['name']) ?></td>
                  <td>₱<?= number_format($c['price'],2) ?></td>
                  <td><?= $c['qty'] ?></td>
                  <td>₱<?= number_format($line,2) ?></td>
                </tr>
              <?php endforeach; ?>
              <tr class="table-info">
                <td colspan="4"><b>Grand Total</b></td>
                <td><b>₱<?= number_format($grand,2) ?></b></td>
              </tr>
            </tbody>
          </table>

          <!-- Delivery Details -->
          <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
              <label>Name</label>
              <textarea name="name" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
              <label>Email</label>
              <textarea name="email" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
              <label>Delivery Address</label>
              <textarea name="address" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
              <label>Contact Number</label>
              <input name="contact" class="form-control" required>
            </div>

            <!-- ✅ Message box with camera emoji -->
            <div class="mb-3 message-container">
              <label>Message</label>
              <textarea name="message" class="form-control" placeholder="Write a message (optional)"></textarea>
              <label for="imageUpload" class="camera-icon">📷</label>
              <input type="file" name="image" id="imageUpload" accept="image/*">
            </div>

            <button class="btn btn-primary w-100">Place Order</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Optional: show file name confirmation
  const imageInput = document.getElementById('imageUpload');
  imageInput.addEventListener('change', function() {
    if (this.files && this.files[0]) {
      alert("📸 Picture selected: " + this.files[0].name);
    }
  });
</script>
</body>
</html>

