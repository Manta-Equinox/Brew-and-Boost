<?php
session_start();

$i = $_GET['i'];
$action = $_GET['action'];

if (isset($_SESSION['cart'][$i])) {

    if ($action === "plus") {
        $_SESSION['cart'][$i]['qty']++;
    } elseif ($action === "minus") {
        $_SESSION['cart'][$i]['qty']--;
        if ($_SESSION['cart'][$i]['qty'] < 1) {
            unset($_SESSION['cart'][$i]);
        }
    }
}

header("Location: index.php#cart");
exit;
?>
