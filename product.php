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
