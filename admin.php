<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Bakery Admin Dashboard</title>

  <link rel="stylesheet" href="admin1.css" />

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

      <li data-section="settings">Settings</li>

    </ul>

  </div>



  <div class="main-content">

    <header>

      <h1>Welcome, Admin!</h1>

    </header>

<!-- Dashboard Section -->
<section id="dashboard" class="dashboard-panel" style="display: block;">

  <h2>📊 Dashboard Overview</h2>
<?php

  require 'config1.php';

  // Fetch total orders
  $totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

  // Sales today
  $salesToday = $pdo->query("
    SELECT SUM(total) 
    FROM orders 
    WHERE DATE(created_at) = CURDATE()
  ")->fetchColumn();

  // Sales this month
  $salesMonth = $pdo->query("
    SELECT SUM(total) 
    FROM orders 
    WHERE MONTH(created_at) = MONTH(CURDATE())
    AND YEAR(created_at) = YEAR(CURDATE())
  ")->fetchColumn();

  // Low stock items
  $lowStock = $pdo->query("SELECT COUNT(*) FROM inventory WHERE quantity <= 5")->fetchColumn();

  // Top 5 cakes
  $topCakes = $pdo->query("
    SELECT cake, SUM(quantity) as total_sold 
    FROM orders 
    GROUP BY cake 
    ORDER BY total_sold DESC 
    LIMIT 5
  ")->fetchAll(PDO::FETCH_ASSOC);
  ?>

  <div class="stats-grid">
    <div class="stat-card">
      <h3>Total Orders</h3>
      <p><span><?= $totalOrders ?></span></p>
    </div>

    <div class="stat-card">
      <h3>Sales Today</h3>
      <p>₱<span><?= number_format($salesToday ?? 0, 2) ?></span></p>
    </div>

    <div class="stat-card">
      <h3>Sales This Month</h3>
      <p>₱<span><?= number_format($salesMonth ?? 0, 2) ?></span></p>
    </div>

    <div class="stat-card alert">
      <h3>Low Inventory</h3>
      <p><span><?= $lowStock ?></span> items</p>
    </div>
  </div>

  <div class="quick-actions">
    <h3>⚡ Quick Actions</h3>
    <button class="nav-btn" data-target="orders">View Orders</button>
    <button class="nav-btn" data-target="products">Add Product</button>
    <button class="nav-btn" data-target="inventory">Check Inventory</button>
  </div>

  <div class="top-products">
    <h3>🏆 Top-Selling Cakes</h3>
    <ul>
      <?php if (!empty($topCakes)): ?>
        <?php foreach ($topCakes as $cake): ?>
          <li><?= htmlspecialchars($cake['cake']) ?> — <?= $cake['total_sold'] ?> sold</li>
        <?php endforeach; ?>
      <?php else: ?>
        <li>No data yet</li>
      <?php endif; ?>
    </ul>
  </div>
 
 

</section>



    <!-- Orders Section -->

    <section id="orders" class="orders-panel" style="display: none;">

  <h2>📦 Orders Management</h2>



  <input type="text" id="order-search" placeholder="Search by customer..." />
<?php $servername = "localhost"; $username = "root"; $password = ""; $dbname = "cakeshop"; $conn = new mysqli($servername, $username, $password, $dbname); 
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); } $result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC"); ?> 
<!DOCTYPE html> <html lang="en"> 
  <head> 
    <meta charset="UTF-8"> 
    <title>Admin Panel</title> 
    <link rel="stylesheet" href="tryadmin.css"> </head>
 <body> 
  <h2>Admin Panel - Orders</h2> 
  <table> 
    <tr> 
      <th>ID</th> 
      <th>Name</th> 
      <th>Email</th> 
      <th>Address</th> 
      <th>Contact NUM</th> 
      <th>Cake</th> <th>Qty</th> 
      <th>Message</th> 
      <th>Status</th> 
      <th>Order Date</th> 
    </tr> 
    <?php while($row = $result->fetch_assoc()) { ?> 
      <tr> 
        <td><?= $row['id'] ?></td> 
        <td><?= $row['name'] ?></td> 
        <td><?= $row['email'] ?></td> 
        <td><?= $row['address'] ?></td> 
        <td><?= $row['contact'] ?></td> 
        <td><?= $row['cake'] ?></td> 
        <td><?= $row['quantity'] ?></td> 
        <td><?= $row['message'] ?></td> 
        <td><?= $row['status'] ?></td> 
        <td><?= $row['created_at'] ?></td> 
      </tr> 
      <?php } ?> 
    </table> 
  </body> 
  </html>

</section>



   <!-- Order Timeline Section -->

   <section id="order-timeline" class="calendar-panel" style="display: none;">

  <h2>📅 Order Timeline</h2>

  <div class="calendar-controls"> 
    <button id="prev-month">←</button> 
    <span id="calendar-month">September 2025</span> 
    <button id="next-month">→</button> </div> 
    <div class="calendar-grid" id="calendar-grid"> 
      
    <!-- Days will be injected here --> 
    </div> <div class="calendar-details" id="calendar-details"> 
      <h3>Orders on <span id="selected-date">—</span></h3> 
      <ul id="orders-list"> 
        <li>Select a date to view orders.</li> 
      </ul> 
 </div>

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

  <a href="dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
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

    <select id="ingredient-category">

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



  <input type="text" id="customer-search" placeholder="Search customers..." oninput="renderCustomers()" />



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



<div id="popup" class="popup"></div>

   

   <!-- Reports Section -->

<section id="reports" class="reports-panel" style="display: none;">

  <div class="section-box">

    <h2>📊 Bakery Reports</h2>

    <p class="subtext">Track performance and customer activity</p>



    <div class="report-filters">

      <button onclick="filterReports('today')">Today</button>

      <button onclick="filterReports('week')">This Week</button>

      <button onclick="filterReports('month')">This Month</button>

    </div>



    <div class="report-summary">

      <div class="report-card">🧁 Total Orders: <span id="total-orders">0</span></div>

      <div class="report-card">💰 Total Sales: ₱<span id="total-sales">0.00</span></div>

      <div class="report-card">🎂 Top Product: <span id="top-product">—</span></div>

      <div class="report-card">👤 Top Customer: <span id="top-customer">—</span></div>

    </div>



    <table>

      <thead>

        <tr>

          <th>Order #</th>

          <th>Customer</th>

          <th>Item</th>

          <th>Total</th>

          <th>Status</th>

        </tr>

      </thead>

      <tbody id="report-body"></tbody>

    </table>

    <p id="no-report-message" style="display: none;">No reports available for this range.</p>

  </div>

</section>



   <!-- temporary --> 

   <button onclick="injectSampleOrders()">Inject Sample Orders</button>

   

   <!-- Setting section --> 

   <section id="settings" class="settings-panel" style="display: none;">

  <div class="section-box">

    <h2>⚙️ Settings</h2>

    <p class="subtext">Customize your dashboard experience</p>



    <div class="setting-group">

      <label for="theme-toggle">🌈 Theme:</label>

      <select id="theme-toggle">

        <option value="light">Light</option>

        <option value="pastel">Pastel</option>

        <option value="dark">Dark</option>

      </select>

    </div>



    <div class="setting-group">

      <label for="notifications-toggle">🔔 Notifications:</label>

      <input type="checkbox" id="notifications-toggle" />

    </div>



    <div class="setting-group">

      <button onclick="resetPreferences()">Reset to Default</button>

    </div>

  </div>

</section>

   

  </div>



  <script src="admin1.js"></script>

</body>

</html>