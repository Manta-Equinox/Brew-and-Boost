<?php
session_start();

$i = $_GET['i'];

if (isset($_SESSION['cart'][$i])) {
    unset($_SESSION['cart'][$i]);
}

header("Location: index.php#cart");
exit;
?>
