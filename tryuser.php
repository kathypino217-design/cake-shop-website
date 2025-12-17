<?php
require 'config1.php';

// Fetch all categories with their cakes
$categories = $pdo->query("SELECT c.id AS category_id, c.name AS category_name, k.id AS cake_id, k.name AS cake_name 
                           FROM categories c 
                           LEFT JOIN cakes k ON k.category_id = c.id
                           ORDER BY c.name, k.name")->fetchAll(PDO::FETCH_ASSOC);

// Organize cakes under categories
$cat_cakes = [];
foreach ($categories as $row) {
    $cat_cakes[$row['category_name']][] = ['id' => $row['cake_id'], 'name' => $row['cake_name']];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Cake</title>
<style>
body { font-family: Arial; background: #ffdde1; padding: 30px; }
form { background: #fff; padding: 40px; border-radius: 10px; width: 350px; margin: auto; position: relative; }
input, select, textarea { width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
button { background: #ff4d6d; color: white; padding: 10px; border: none; width: 100%; cursor: pointer; border-radius: 5px; }
button:hover { background: #ff1f4d; }
a { background: #ff4d6d; color: white; padding: 10px; display: block; text-align: center; text-decoration: none; margin-top: 10px; border-radius: 5px; }
a:hover { background: #ff1f4d; }
.message-container { position: relative; }
.camera-icon { position: absolute; right: 10px; bottom: 10px; font-size: 20px; cursor: pointer; opacity: 0.7; }
.camera-icon:hover { opacity: 1; }
input[type="file"] { display: none; }
</style>
</head>
<body>
<h2 align="center">Cake Order Form</h2>

<form action="trysave.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" 
           pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" 
           title="Enter a valid email address" required>
    <input type="text" name="address" placeholder="Address" required>
    <input type="text" name="contact" placeholder="Contact" required>

    <!-- Pickup date -->
    <input type="date" name="pickup_date" placeholder="Pickup Date" required min="<?= date('Y-m-d') ?>">

    <!-- Category and Cake selection -->
    <select id="category" required>
        <option value="">Select Cake</option>
        <?php foreach ($cat_cakes as $cat_name => $cakes): ?>
            <option value="<?= htmlspecialchars($cat_name) ?>"><?= htmlspecialchars($cat_name) ?></option>
        <?php endforeach; ?>
    </select>

    
    <input type="number" name="quantity" placeholder="Quantity" required min="1">

    <div class="message-container">
        <textarea name="message" placeholder="Special Message (optional)"></textarea>
        <label for="imageUpload" class="camera-icon">📷</label>
        <input type="file" name="image" id="imageUpload" accept="image/*">
    </div>

    <button type="submit">Place Order</button>
</form>

<a href="cake shop.php">BACK</a>

<script>
// Cake filtering by category
const catCakes = <?= json_encode($cat_cakes) ?>;
const categorySelect = document.getElementById('category');
const cakeSelect = document.getElementById('cake');

categorySelect.addEventListener('change', function() {
    const cakes = catCakes[this.value] || [];
    cakeSelect.innerHTML = '<option value="">Select Cake</option>';
    cakes.forEach(c => {
        const option = document.createElement('option');
        option.value = c.name;
        option.textContent = c.name;
        cakeSelect.appendChild(option);
    });
});

// Image selection alert
const imageInput = document.getElementById('imageUpload');
imageInput.addEventListener('change', function() {
    if (this.files && this.files[0]) {
        alert("📸 Picture selected: " + this.files[0].name);
    }
});
</script>

</body>
</html>
