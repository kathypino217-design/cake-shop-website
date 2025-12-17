<?php
require "config1.php";
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$where = [];
$params = [];

if (!empty($_GET['q'])) {
    $where[] = "cakes.name LIKE :q";
    $params[':q'] = '%' . $_GET['q'] . '%';
}
if (!empty($_GET['cat'])) {
    $where[] = "category_id = :cat";
    $params[':cat'] = (int)$_GET['cat'];
}

$sql = "SELECT cakes.*, categories.name AS cat_name FROM cakes 
        LEFT JOIN categories ON cakes.category_id = categories.id";
if ($where) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY cakes.created_at DESC LIMIT 100";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cakes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>My Cake Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
/* Background with blur effect */
body {
  background: url('photos/background1.jpg') no-repeat center center fixed;
  background-size: cover;
  position: relative;
}

body::before {
  content: "";
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  backdrop-filter: blur(8px);
  background-color: rgba(255, 192, 203, 0.3); /* light pink overlay */
  z-index: -1;
}

/* Card styling */
.card {
  border: none;
  border-radius: 20px;
  overflow: hidden;
  background: #fff;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  height: 100%;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Image with 1:1.1 ratio */
.card-img-top {
  width: 100%;
  aspect-ratio: 1 / 1.1;  /* slightly taller than square */
  object-fit: cover;
  border-bottom: 3px solid pink;
}

/* Pink theme */
h1, h3 {
  color: #d63384;
}

.btn-primary {
  background-color: #d63384;
  border-color: #d63384;
}

.btn-primary:hover {
  background-color: #b02a6f;
  border-color: #b02a6f;
}

.btn-success {
  background-color: #ff69b4;
  border-color: #ff69b4;
}

.btn-success:hover {
  background-color: #e75480;
  border-color: #e75480;
}

.btn-outline-primary {
  color: #d63384;
  border-color: #d63384;
}

.btn-outline-primary:hover {
  background-color: #d63384;
  color: #fff;
}

</style>



</head>
<body class="bg-light">
<div class="container py-4">
  <h1 class="text-center text-primary mb-4">🎂 My Cake Shop</h1>

  <!-- Search & Filter -->
  <form method="get" class="row mb-4">
    <div class="col-md-5">
      <input name="q" class="form-control" placeholder="Search cakes..." value="<?= e($_GET['q'] ?? '') ?>">
    </div>
    <div class="col-md-4">
      <select name="cat" class="form-select">
        <option value="">All categories</option>
        <?php foreach($categories as $c): ?>
          <option value="<?= $c['id'] ?>" <?= (!empty($_GET['cat']) && $_GET['cat']==$c['id'])?'selected':'' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <button class="btn btn-primary w-100">Search</button>
    </div>
  </form>

  <!-- Cake Cards -->
  <?php
// Group cakes by category
$groupedCakes = [];
foreach ($cakes as $cake) {
    $groupedCakes[$cake['cat_name']][] = $cake;
}
?>

<!-- Cake Cards Grouped by Category -->
<?php foreach ($groupedCakes as $category => $cakesInCategory): ?>
  <h3 class="text-secondary mt-5 mb-3"><?= e($category) ?> Cakes</h3>
  <div class="row">
    <?php foreach ($cakesInCategory as $cake): ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <img src="<?= e($cake['image'] ?: 'placeholder.png') ?>" class="card-img-top" alt="cake">
          <div class="card-body">
            <h5 class="card-title"><?= e($cake['name']) ?></h5>
            <p class="card-text small text-muted"><?= e($cake['cat_name']) ?></p>
            <p><?= e(strlen($cake['description']) > 100 ? substr($cake['description'], 0, 100) . '...' : $cake['description']) ?></p>
            <h6 class="text-success">₱<?= number_format($cake['price'], 2) ?></h6>
          </div>
          <div class="card-footer bg-white">
            <form method="post" action="add_to_cart.php" class="d-flex">
              <input type="hidden" name="cake_id" value="<?= $cake['id'] ?>">
              <input type="hidden" name="name" value="<?= htmlspecialchars($cake['name']) ?>">
              <input type="hidden" name="price" value="<?= $cake['price'] ?>">
              <input type="hidden" name="image" value="<?= $cake['image'] ?>">
              <input type="number" name="qty" value="1" min="1" class="form-control me-2" style="width:80px">
              <button class="btn btn-success w-100">Place Order</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endforeach; ?>

  <div class="text-center mt-4">
    <a href="cart.php" class="btn btn-outline-primary">🛒 View Order</a>
    
  </div>
</div>
</body>
</html>
