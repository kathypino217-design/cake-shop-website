<?php
require 'config1.php';

// Handle Add Category
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$_POST['name']]);
    header("Location: categories.php");
    exit;
}

// Handle Delete Category
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: categories.php");
    exit;
}

$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin - Categories</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4">📂 Categories</h2>

  <!-- Add Category -->
  <form method="post" class="row g-3 mb-4">
    <div class="col-md-6">
      <input name="name" class="form-control" placeholder="Category name" required>
    </div>
    <div class="col-md-2">
      <button name="add" class="btn btn-primary w-100">Add</button>
    </div>
  </form>

  <!-- Category List -->
  <table class="table table-bordered">
    <thead class="table-light">
      <tr><th>ID</th><th>Name</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach($cats as $c): ?>
        <tr>
          <td><?= $c['id'] ?></td>
          <td><?= htmlspecialchars($c['name']) ?></td>
          <td>
            <a href="?delete=<?= $c['id'] ?>" onclick="return confirm('Delete category?')" class="btn btn-danger btn-sm">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <a href="adminS.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
  
</div>
</body>
</html>
