<?php
session_start();

if (!isset($_POST['selected'])) {
    echo "<script>alert('No items selected'); window.location='index.php#cart';</script>";
    exit;
}

// Items user selected
$selectedItems = $_POST['selected'];

// REMOVE SELECTED ITEMS FROM CART
foreach ($selectedItems as $index) {
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
    }
}

// Re-index array so cart indexes remain correct
$_SESSION['cart'] = array_values($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
</head>
<body>

<h2>Checkout</h2>

<form method="POST" action="place_order.php">

    <label>Name:</label>
    <input type="text" name="customer_name" required>

    <label>Phone:</label>
    <input type="text" name="phone" required>

    <label>Order Type:</label>
    <select name="order_type" required>
        <option value="pickup">Pickup</option>
        <option value="delivery">Delivery</option>
    </select>

    <!-- Pass selected items to place_order.php -->
    <input type="hidden" name="items" value="<?= implode(",", $selectedItems) ?>">

    <button type="submit">Confirm Order</button>

</form>

</body>
</html>
