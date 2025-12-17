<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cake_id = $_POST['cake_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $qty = $_POST['qty'];

    // Make sure the cart exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // 🧠 FIX: Use the cake_id as the unique key in the session
    if (isset($_SESSION['cart'][$cake_id])) {
        // ✅ Add the quantity to the same product
        $_SESSION['cart'][$cake_id]['qty'] += $qty;
    } else {
        // ✅ Add as a new product
        $_SESSION['cart'][$cake_id] = [
            'id' => $cake_id,
            'name' => $name,
            'price' => $price,
            'image' => $image,
            'qty' => $qty
        ];
    }

    // Redirect to cart or the same page
    header("Location: cart.php");
    exit();
}
?>
