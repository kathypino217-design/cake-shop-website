<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}
 ?>


<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8" />
 <meta name="viewport" content="width=device-width, initial-scale=1.0" />
 <title>Bakery Admin Dashboard</title>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
 <link rel="stylesheet" href="adminS.css" />
</head>

<body>

  <div class="sidebar">

    <h2>🍰 Admin Panel</h2>

    <ul>

      <li class="active" data-section="dashboard">Dashboard</li>

      <li data-section="orders">Orders</li>

      <li data-section="order-timeline">Order Timeline</li>

      <li data-section="products">Products</li>

      <li data-section="inventory">Inventory</li>

      <li data-section="customers">Customers</li>

      <li data-section="reports">Reports</li>

      

    </ul>

  </div>



  <div class="main-content">

    <header>

      <h1>Welcome, Admin!</h1>

    </header>
<section id="dashboard" class="dashboard-panel">

<?php
// ---------------- DATABASE CONNECTION ----------------
$conn = new mysqli("localhost", "root", "", "cakeshop");
if ($conn->connect_error) {
    die("Database connection failed");
}

// ---------------- DASHBOARD METRICS ------------------

// Total Orders Today
$sql = "SELECT COUNT(*) AS total FROM orders WHERE DATE(created_at) = CURDATE()";
$res = $conn->query($sql);
$totalOrdersToday = ($res && $row = $res->fetch_assoc()) ? $row['total'] : 0;

// Sales Today (COMPLETED ONLY)
$sql = "SELECT COALESCE(SUM(total),0) AS sales 
        FROM orders 
        WHERE DATE(created_at) = CURDATE() 
        AND status = 'completed'";
$res = $conn->query($sql);
$salesToday = ($res && $row = $res->fetch_assoc()) ? $row['sales'] : 0;

// Sales This Month (FIXED)
$sql = "SELECT COALESCE(SUM(total),0) AS sales 
        FROM orders 
        WHERE status = 'completed'
        AND MONTH(created_at) = MONTH(CURDATE())
        AND YEAR(created_at) = YEAR(CURDATE())";
$res = $conn->query($sql);
$salesThisMonth = ($res && $row = $res->fetch_assoc()) ? $row['sales'] : 0;

// Low Inventory
$sql = "SELECT COUNT(*) AS low_stock FROM inventory WHERE quantity <= 5";
$res = $conn->query($sql);
$lowStockCount = ($res && $row = $res->fetch_assoc()) ? $row['low_stock'] : 0;

// Top Selling Cakes
$topCakes = [];
$sql = "
SELECT c.name, SUM(oi.quantity) AS total_qty
FROM order_items oi
JOIN cakes c ON oi.cake_id = c.id
GROUP BY oi.cake_id
ORDER BY total_qty DESC
LIMIT 5";
$res = $conn->query($sql);

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $topCakes[] = $row;
    }
}
?>

<h2>📊 Dashboard Overview</h2>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Orders </h3>
        <p><?= $totalOrdersToday ?></p>
    </div>

    <div class="stat-card">
        <h3>Sales Today</h3>
        <p>₱<?= number_format($salesToday, 2) ?></p>
    </div>

    <div class="stat-card">
        <h3>Sales This Month</h3>
        <p>₱<?= number_format($salesThisMonth, 2) ?></p>
    </div>

    <div class="stat-card alert">
        <h3>Low Inventory</h3>
        <p><?= $lowStockCount ?> items</p>
    </div>
</div>

<div class="top-products">
    <h3>🏆 Top-Selling Cakes</h3>
    <ul>
        <?php if (!empty($topCakes)): ?>
            <?php foreach ($topCakes as $cake): ?>
                <li>
                    <?= htmlspecialchars($cake['name']) ?> 
                    (<?= (int)$cake['total_qty'] ?> sold)
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>No sales data yet</li>
        <?php endif; ?>
    </ul>
</div>

</section>





<!-- Orders Section -->

<section id="orders" class="orders-panel" style="display: none;">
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
    <th>Pickup Date</th> <!-- ✅ Added -->
    <th>Status</th>
    <th>Order Date</th>
  </tr>

  <?php while($row = $result->fetch_assoc()) { ?>
    <?php
      // ✅ Get cakes and quantities for this order
      $cakeInfo = "";
      $totalQty = 0; 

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
          $totalQty += $qty;

          $cakeInfo .= "
            <div style='margin-bottom: 5px;'>
              <img src='{$cakeImage}' class='clickable-img'><br>
              {$cakeName} (x{$qty})
            </div>";
        }
      } else {
        $cakeInfo = "<div>No cake data found</div>";
      }

      // Message image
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
      <td><?= $totalQty ?></td>
      <td><?= htmlspecialchars($row['message']) ?> <?= $msgImage ?></td>

      <!-- ✅ NEW COLUMN HERE -->
      <td><?= htmlspecialchars($row['pickup_date']) ?></td>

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
// Image Modal Logic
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

// AJAX Status Update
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


</section>



<!-- Order Timeline Section -->

<section id="order-timeline" class="calendar-panel" style="display: none;">

<h2>📅 Order Timeline</h2>
<!doctype html>
 <html lang="en">
    <head>
        <meta charset="UTF-8">
<title>Admin Panel - Orders</title>
<link rel="stylesheet" href="tryadmin.css">
<style>
/* WEEKDAY LABELS */
.calendar-weekdays {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  text-align: center;
  font-weight: bold;
  margin-top: 10px;
  margin-bottom: 5px;
}

.calendar-weekdays div {
  padding: 8px 0;
  background: #ffe5ec;
  border-radius: 6px;
}

/* CALENDAR GRID */
.calendar-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 5px;
  margin: 15px 0;
}

.calendar-cell, .empty-cell {
  padding: 10px;
  text-align: center;
  border-radius: 6px;
  background: #f8f8f8;
  cursor: pointer;
}

.calendar-cell:hover {
  background: #ffe5ec;
}

.calendar-cell.has-order {
  background: #ffb6c1;
  font-weight: bold;
  color: white;
}

.calendar-controls {
  text-align: center;
  margin-bottom: 10px;
}

.calendar-details {
  margin-top: 20px;
  background: #fff;
  padding: 10px;
  border-radius: 6px;
  box-shadow: 0 1px 4px rgba(0,0,0,0.1);
}
</style>

    </head>
<body>
<div class="calendar-controls"> 
  <button id="prev-month">←</button> 
  <span id="calendar-month"></span> 
  <button id="next-month">→</button>
</div>

<!-- WEEKDAY LABELS -->
<div class="calendar-weekdays">
  <div>Mon</div>
  <div>Tue</div>
  <div>Wed</div>
  <div>Thu</div>
  <div>Fri</div>
  <div>Sat</div>
  <div>Sun</div>
</div>

<div class="calendar-grid" id="calendar-grid"></div>

<div class="calendar-details" id="calendar-details">
  <h3>Orders on <span id="selected-date">—</span></h3>
  <ul id="orders-list">
    <li>Select a date to view orders.</li>
  </ul>
</div>




<script>
// ------------------ 🗓 FIXED CALENDAR SYSTEM ------------------

const monthLabel = document.getElementById('calendar-month');
const grid = document.getElementById('calendar-grid');
const ordersList = document.getElementById('orders-list');
const selectedDateLabel = document.getElementById('selected-date');

let currentDate = new Date();

// Load all order dates
async function fetchOrderDates() {
  const res = await fetch('get_all_order_dates.php');
  return await res.json();
}

// Render calendar
async function renderCalendar() {
  const orderDates = await fetchOrderDates();
  const month = currentDate.getMonth();
  const year = currentDate.getFullYear();

  monthLabel.textContent = currentDate.toLocaleString('default', { month: 'long', year: 'numeric' });

  // Fix weekday: convert Sunday=0 → 6
  let firstDay = new Date(year, month, 1).getDay();
  firstDay = (firstDay === 0) ? 6 : firstDay - 1;

  const lastDate = new Date(year, month + 1, 0).getDate();

  grid.innerHTML = '';

  // Blank cells before the 1st day
  for (let i = 0; i < firstDay; i++) {
    const blank = document.createElement('div');
    blank.classList.add('empty-cell');
    grid.appendChild(blank);
  }

  // Add days
  for (let day = 1; day <= lastDate; day++) {
    const cell = document.createElement('div');
    cell.classList.add('calendar-cell');

    const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    cell.textContent = day;

    if (orderDates.includes(dateStr)) {
      cell.classList.add('has-order');
    }

    cell.addEventListener('click', () => showOrders(dateStr));
    grid.appendChild(cell);
  }
}

// Show orders when a date is clicked
async function showOrders(dateStr) {
  selectedDateLabel.textContent = dateStr;

  const res = await fetch(`get_orders_by_date.php?date=${dateStr}`);
  const orders = await res.json();

  ordersList.innerHTML = '';

  if (orders.length === 0) {
    ordersList.innerHTML = '<li>No orders on this date.</li>';
    return;
  }

  orders.forEach(o => {
    const li = document.createElement('li');
    li.textContent = `#${o.id} - ${o.name} (${o.status})`;
    ordersList.appendChild(li);
  });
}

// Navigation
document.getElementById('prev-month').addEventListener('click', () => {
  currentDate.setMonth(currentDate.getMonth() - 1);
  renderCalendar();
});

document.getElementById('next-month').addEventListener('click', () => {
  currentDate.setMonth(currentDate.getMonth() + 1);
  renderCalendar();
});

// Initialize
renderCalendar();
</script>
</body>
 </html>

</section>



<!-- Products section -->

<section id="products" class="products-panel" style="display: none;">

  <h2>🧁 Product Management</h2>
 <?php
 require 'config1.php';

 // Fetch categories for dropdown
 $cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);


 // Add Cake
 if (isset($_POST['add'])) {
    $imagePath = '';
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        $imagePath = $targetDir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath);
    }

    $stmt = $pdo->prepare("INSERT INTO cakes (category_id, name, description, price, image) VALUES (?,?,?,?,?)");
    $stmt->execute([
        $_POST['category_id'],
        $_POST['name'],
        $_POST['description'],
        $_POST['price'],
        $imagePath
    ]);
    header("Location: product.php");
    exit;
  }


 // Delete Cake
 if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM cakes WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: cakes.php");
    exit;
  }

 // List Cakes
 $sql = "SELECT cakes.*, categories.name AS cat_name FROM cakes 
        LEFT JOIN categories ON cakes.category_id = categories.id 
        ORDER BY cakes.created_at DESC";
 $cakes = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
 ?>
 <!doctype html>
 <html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin - Cakes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4">🎂 Cakes</h2>

  <!-- Add Cake -->
 <form method="post" enctype="multipart/form-data" class="row g-3 mb-4">

    <div class="col-md-3">
      <input name="name" class="form-control" placeholder="Cake name" required>
    </div>
    <div class="col-md-3">
      <select name="category_id" class="form-select" required>
        <option value="">Select Category</option>
        <?php foreach($cats as $c): ?>
          <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <input name="price" type="number" step="0.01" class="form-control" placeholder="Price" required>
    </div>
    <div class="col-md-2">
      <input type="file" name="image" class="form-control">

    </div>
    <div class="col-md-12">
      <textarea name="description" class="form-control" placeholder="Description"></textarea>
    </div>
    <div class="col-md-2">
      <button name="add" class="btn btn-primary w-100">Add Cake</button>
    </div>
  </form>

  <!-- Cake List -->
  <table class="table table-bordered">
    <thead class="table-light">
      <tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Image</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach($cakes as $cake): ?>
        <tr>
          <td><?= $cake['id'] ?></td>
          <td><?= htmlspecialchars($cake['name']) ?></td>
          <td><?= htmlspecialchars($cake['cat_name']) ?></td>
          <td>₱<?= number_format($cake['price'],2) ?></td>
          <td><img src="<?= htmlspecialchars($cake['image'] ?: 'placeholder.png') ?>" width="60"></td>
          <td>
            <a href="?delete=<?= $cake['id'] ?>" onclick="return confirm('Delete cake?')" class="btn btn-danger btn-sm">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  
  <a href="categories.php" class="btn btn-secondary">⬅ Go to Categories</a>
 </div>
 </body>
 </html>


</section>

<!-- Inventory Section -->

<section id="inventory" class="inventory-panel" style="display: none;">
  <h2>📦 Inventory Management</h2>

  <!-- Inventory Form -->
  <form id="inventory-form">
    <input type="text" id="ingredient-name" placeholder="Item Name" required />
    <input type="number" id="ingredient-quantity" placeholder="Quantity" required />
    <select id="ingredient-category" required>
      <option value="">Select Category</option>
      <option>Ingredient</option>
      <option>Packaging</option>
      <option>Tool</option>
      <option>Supply</option>
    </select>
    <button type="submit">Add Item</button>
  </form>

  <!-- Inventory Table -->
  <table class="inventory-table">
    <thead>
      <tr>
        <th>Item</th>
        <th>Quantity</th>
        <th>Category</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody id="inventory-body">
      <!-- Inventory items will be injected here -->
    </tbody>
  </table>
</section>



<!-- Customer section -->

<section id="customers" class="customer-panel" style="display: none;">

  <div class="section-box">

    <h2>👥 Customer Records</h2>
    <p class="subtext">Auto-generated from signups. Cash-only policy applies.</p>

    <!-- Search Bar -->
    <input 
        type="text" 
        id="customer-search" 
        placeholder="Search customers..." 
        oninput="renderCustomers()" 
    />

    <!-- Table -->
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody id="customer-body">
        <!-- Rows will be injected by JS -->
      </tbody>
    </table>

  </div>

  <!-- Popup for details -->
  <div id="popup" class="popup"></div>
</section>

<!-- Reports Section -->

<section id="reports" class="reports-panel" style="display: none;">

<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "cakeshop"; 

$conn = new mysqli($servername, $username, $password, $dbname); 

if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

// Get date range filter
$range = $_GET['range'] ?? 'today';
$where = "";
if ($range === "today") {
    $where = "DATE(o.created_at) = CURDATE()";
} elseif ($range === "week") {
    $where = "YEARWEEK(o.created_at, 1) = YEARWEEK(CURDATE(), 1)";
} elseif ($range === "month") {
    $where = "MONTH(o.created_at) = MONTH(CURDATE()) AND YEAR(o.created_at) = YEAR(CURDATE())";
}

// Fetch orders
$orderQuery = "
SELECT o.*, c.name AS cake_name, oi.quantity
FROM orders o
LEFT JOIN order_items oi ON o.id = oi.order_id
LEFT JOIN cakes c ON oi.cake_id = c.id
" . ($where ? "WHERE $where" : "") . "
ORDER BY o.created_at DESC
";
$result = $conn->query($orderQuery);

// ------------------ Calculate Report Summary ------------------
$totalOrders = 0;
$totalSales = 0;
$topProducts = [];
$topCustomers = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $totalOrders++;
        $totalSales += (float)$row['total'] ?? 0; // total column in orders table
        $topCustomers[$row['name']] = ($topCustomers[$row['name']] ?? 0) + 1;
        if ($row['cake_name']) {
            $topProducts[$row['cake_name']] = ($topProducts[$row['cake_name']] ?? 0) + (int)$row['quantity'];
        }
    }
}

// Top product
arsort($topProducts);
$topProduct = key($topProducts) ?? '—';

// Top customer
arsort($topCustomers);
$topCustomer = key($topCustomers) ?? '—';

// Re-run query for table since we iterated above
$result = $conn->query($orderQuery);
?>



<div class="section-box">
    <h2>📊 Bakery Reports</h2>
    <p class="subtext">Track performance and customer activity</p>

   
     <div class="report-filters">
      <button onclick="filterReports('today')">Today</button>
      <button onclick="filterReports('week')">This Week</button>
      <button onclick="filterReports('month')">This Month</button>
    </div>

    <div class="report-summary">
      <div class="report-card">🧁 Total Orders: <span id="total-orders"><?= $totalOrders ?></span></div>
      <div class="report-card">💰 Total Sales: ₱<span id="total-sales"><?= number_format($totalSales,2) ?></span></div>
      <div class="report-card">🎂 Top Product: <span id="top-product"><?= htmlspecialchars($topProduct) ?></span></div>
      <div class="report-card">👤 Top Customer: <span id="top-customer"><?= htmlspecialchars($topCustomer) ?></span></div>
    </div>

    <table>
      <thead>
        <tr>
          <th>Order #</th>
          <th>Customer</th>
          <th>Item</th>
          <th>Qty</th>
          <th>Total</th>
          <th>Status</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody id="report-body">
        <?php
        if ($result && $result->num_rows > 0) {
            $ordersGrouped = [];
            while($row = $result->fetch_assoc()){
                $ordersGrouped[$row['id']]['info'] = $row;
                $ordersGrouped[$row['id']]['items'][] = $row;
            }

            foreach($ordersGrouped as $orderId => $data){
                $row = $data['info'];
                $itemsHtml = '';
                $totalQty = 0;
                foreach($data['items'] as $item){
                    $qty = (int)$item['quantity'];
                    $totalQty += $qty;
                    $itemsHtml .= htmlspecialchars($item['cake_name']) . " (x$qty)<br>";
                }
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>".htmlspecialchars($row['name'])."</td>
                        <td>$itemsHtml</td>
                        <td>$totalQty</td>
                        <td>₱".number_format($row['total'],2)."</td>
                        <td>".htmlspecialchars($row['status'])."</td>
                        <td>".htmlspecialchars($row['created_at'])."</td>
                      </tr>";
            }
        } else {
            echo '<tr><td colspan="7">No reports available for this range.</td></tr>';
        }
        ?>
      </tbody>
    </table>
</div>
</section>

 

   

 <script src="inventory.js"></script>
 <script src="admin1.js"></script>

 

</body>

</html>



