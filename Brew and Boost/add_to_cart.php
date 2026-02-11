<?php
session_start();

// Initialize cart if empty
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    // Check if item already exists, then increase qty
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['name'] === $name) {
            $item['qty'] += 1;
            $found = true;
            break;
        }
    }

    // If not found, add as new item
    if (!$found) {
        $_SESSION['cart'][] = [
            "name"  => $name,
            "price" => $price,
            "image" => $image,
            "qty"   => 1      // 👈 important
        ];
    }
}

header("Location: index.php#cart");
exit;
?>
