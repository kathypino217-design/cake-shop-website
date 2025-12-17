<?php 
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "cakeshop"; 

$conn = new mysqli($servername, $username, $password, $dbname); 

if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
} 

// ✅ Fetch all orders
$result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Orders</title>
<link rel="stylesheet" href="tryadmin.css">
<style>
  body { font-family: Arial, sans-serif; background: #fff7f9; padding: 20px; }
  h2 { text-align: center; margin-bottom: 20px; color: #ff4d6d; }
  table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
  th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
  th { background-color: #ffb6c1; }
  img { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; cursor: pointer; transition: transform 0.2s; }
  img:hover { transform: scale(1.1); }
  select.status-select {
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
    background: #fff;
    font-weight: bold;
  }
  select.status-select:focus {
    outline: none;
    border-color: #ff4d6d;
    box-shadow: 0 0 3px #ff4d6d;
  }

  /* Modal Styles */
  .modal {
    display: none; 
    position: fixed; 
    z-index: 9999; 
    padding-top: 80px; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    overflow: auto; 
    background-color: rgba(0,0,0,0.8);
  }
  .modal-content {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 80%;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(255,255,255,0.3);
  }
  .close {
    position: absolute;
    top: 30px;
    right: 45px;
    color: white;
    font-size: 35px;
    font-weight: bold;
    cursor: pointer;
  }
  .close:hover { color: #ff4d6d; }
</style>
</head>
<body>
<h2>Admin Panel - Orders</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Address</th>
    <th>Contact</th>
    <th>Cake</th>
    <th>Qty</th>
    <th>Message</th>
    <th>Status</th>
    <th>Order Date</th>
  </tr>

  <?php while($row = $result->fetch_assoc()) { ?>
    <?php
      // ✅ Get cakes and quantities for this order
      $cakeInfo = "";
      $totalQty = 0; // <-- total quantity tracker

      $query = "
        SELECT c.name AS cake_name, c.image AS cake_image, oi.quantity
        FROM order_items oi
        JOIN cakes c ON oi.cake_id = c.id
        WHERE oi.order_id = {$row['id']}
      ";
      $items = $conn->query($query);

      if ($items && $items->num_rows > 0) {
        while ($item = $items->fetch_assoc()) {
          $cakeName = htmlspecialchars($item['cake_name']);
          $cakeImage = htmlspecialchars($item['cake_image']);
          $qty = (int)$item['quantity'];
          $totalQty += $qty; // ✅ Add up total qty

          $cakeInfo .= "
            <div style='margin-bottom: 5px;'>
              <img src='{$cakeImage}' class='clickable-img'><br>
              {$cakeName} (x{$qty})
            </div>";
        }
      } else {
        $cakeInfo = "<div>No cake data found</div>";
      }

      // ✅ Message image
      $msgImage = "";
      if (!empty($row['image_path'])) {
        $msgImage = "<br><img src='{$row['image_path']}' class='clickable-img'>";
      }
    ?>

    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['name']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= htmlspecialchars($row['address']) ?></td>
      <td><?= htmlspecialchars($row['contact']) ?></td>
      <td><?= $cakeInfo ?></td>
      <td><?= $totalQty ?></td> <!-- ✅ Fixed: Qty now shows total quantity -->
      <td><?= htmlspecialchars($row['message']) ?> <?= $msgImage ?></td>
     
      <td>
        <select class="status-select" data-id="<?= $row['id'] ?>">
          <option value="pending" <?= $row['status']=='pending'?'selected':'' ?>>🕒 Pending</option>
          <option value="ready for pickup" <?= $row['status']=='ready for pickup'?'selected':'' ?>>📦 Ready for Pickup</option>
          <option value="ready for delivery" <?= $row['status']=='ready for delivery'?'selected':'' ?>>🚚 Ready for Delivery</option>
          <option value="completed" <?= $row['status']=='completed'?'selected':'' ?>>✅ Completed</option>
        </select>
      </td>

      <td><?= htmlspecialchars($row['created_at']) ?></td>
    </tr>
  <?php } ?>
</table>

<!-- Image Modal -->
<div id="imageModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="modalImg">
</div>

<script>
// ✅ Image Modal Logic
const modal = document.getElementById("imageModal");
const modalImg = document.getElementById("modalImg");
const closeBtn = document.getElementsByClassName("close")[0];

document.querySelectorAll(".clickable-img").forEach(img => {
  img.addEventListener("click", function() {
    modal.style.display = "block";
    modalImg.src = this.src;
  });
});
closeBtn.onclick = () => modal.style.display = "none";
modal.onclick = e => { if (e.target === modal) modal.style.display = "none"; };

// ✅ AJAX Status Update
document.querySelectorAll(".status-select").forEach(select => {
  select.addEventListener("change", function() {
    const orderId = this.dataset.id;
    const newStatus = this.value;

    fetch("update_status.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "id=" + orderId + "&status=" + encodeURIComponent(newStatus)
    })
    .then(response => response.text())
    .then(data => {
      alert("✅ Status updated to: " + newStatus.toUpperCase());
    })
    .catch(err => alert("❌ Error updating status."));
  });
});
</script>

</body>
</html>
