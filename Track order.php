<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cakeshop";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// When the form is submitted
$order = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $order_id = trim($_POST['order_id']);

    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND email = ?");
    $stmt->bind_param("is", $order_id, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Track Order | Waweng’s Deli Blends</title>
<link rel="stylesheet" href="cake.css">
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: #fff7f9;
}
.track-container {
  max-width: 700px;
  margin: 100px auto;
  background: white;
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.track-container h2 {
  text-align: center;
  color: #ff4d6d;
  margin-bottom: 25px;
}
.track-form {
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.track-form input, .track-form button {
  padding: 12px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 16px;
}
.track-form button {
  background: #ff4d6d;
  color: white;
  border: none;
  cursor: pointer;
  font-weight: bold;
  transition: 0.3s;
}
.track-form button:hover {
  background: #ff7993;
}
.status-timeline {
  display: flex;
  justify-content: space-between;
  margin-top: 40px;
  position: relative;
}
.status-timeline::before {
  content: '';
  position: absolute;
  top: 50%;
  left: 0;
  height: 5px;
  width: 100%;
  background: #eee;
  z-index: 1;
  transform: translateY(-50%);
  border-radius: 5px;
}
.status-step {
  text-align: center;
  position: relative;
  z-index: 2;
  width: 25%;
}
.status-step .circle {
  width: 40px;
  height: 40px;
  margin: 0 auto 10px;
  border-radius: 50%;
  background: #eee;
  line-height: 40px;
  color: white;
  font-weight: bold;
}
.status-step.active .circle {
  background: #ff4d6d;
}
.status-step span {
  font-size: 14px;
  font-weight: bold;
  color: #555;
}
.status-info {
  text-align: center;
  margin-top: 25px;
  font-size: 18px;
}
.back-button {
  text-align: center;
  margin-top: 30px;
}
.back-button a {
  text-decoration: none;
}
.back-button button {
  padding: 12px 20px;
  background: #ff4d6d;
  color: white;
  border: none;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
}
.back-button button:hover {
  background: #ff7993;
}
</style>
</head>
<body>

<header>
  <nav class="navbar">
    <div class="nav-left">
      <a href="cake.php" class="nav-logo"><h1 class="logo">🎂 Waweng’s Deli Blends</h1></a>
      <ul class="nav-menu">
        <li><a href="user_page.php">Home</a></li>
        <li><a href="user_page.php#about">About</a></li>
        <li><a href="user_page.php#menu">Menu</a></li>
        <li><a href="user_page.php#theme">Theme Cake</a></li>
        <li><a href="user_page.php#contact">Contact Us</a></li>
        <li><a href="track_order.php" class="active">Track Order</a></li>
      </ul>
    </div>
  </nav>
</header>

<div class="track-container">
  <h2>📦 Track Your Order</h2>

  <?php if (!$order): ?>
    <form class="track-form" method="post">
      <input type="text" name="order_id" placeholder="Enter Order ID" required>
      <input type="email" name="email" placeholder="Enter your Email" required>
      <button type="submit">Track Now</button>
    </form>
  <?php endif; ?>

  <?php if ($order): ?>
    <div class="status-info">
      <p><strong>Order ID:</strong> <?= htmlspecialchars($order['id']) ?></p>
      <p><strong>Status:</strong> <?= ucfirst(htmlspecialchars($order['status'])) ?></p>
    </div>

    <?php
    $status = strtolower($order['status']);
    $steps = ['pending', 'ready for pickup', 'ready for delivery', 'completed'];
    ?>
    <div class="status-timeline">
      <?php foreach ($steps as $step): ?>
        <div class="status-step <?= ($status == $step || array_search($step, $steps) <= array_search($status, $steps)) ? 'active' : '' ?>">
          <div class="circle">✓</div>
          <span><?= ucfirst($step) ?></span>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="back-button">
      <a href="user_page.php">
        <button>← Back to Home</button>
      </a>
    </div>

  <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <p style="text-align:center; color:#ff4d6d; margin-top:20px;">❌ No order found. Please check your Order ID or Email.</p>
  <?php endif; ?>
</div>

<script>
function refreshStatus() {
  const orderId = <?= json_encode($order['id'] ?? null) ?>;
  const email = <?= json_encode($order['email'] ?? null) ?>;

  if (!orderId || !email) return;

  fetch('get_order_status.php?order_id=' + orderId + '&email=' + email)
    .then(response => response.json())
    .then(data => {
      if (data.status) {
        document.querySelector('.status-info strong:nth-child(2)').nextSibling.textContent = data.status;
        const steps = ['pending', 'ready for pickup', 'ready for delivery', 'completed'];
        document.querySelectorAll('.status-step').forEach((el, i) => {
          if (i <= steps.indexOf(data.status.toLowerCase())) {
            el.classList.add('active');
          } else {
            el.classList.remove('active');
          }
        });
      }
    });
}

// Refresh every 5 seconds
setInterval(refreshStatus, 5000);
</script>

</body>
</html>
