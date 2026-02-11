<?php
session_start();

/* ------------------------------
   VALIDATION
------------------------------ */
if (!isset($_POST['selectedItems']) || $_POST['selectedItems'] === "") {
    echo "<script>alert('No items selected.'); window.location='index.php#cart';</script>";
    exit;
}

$selectedIndexes = explode(",", $_POST['selectedItems']);

/* ------------------------------
   CUSTOMER INFO
------------------------------ */
$name   = $_POST['customer_name'];
$phone  = $_POST['phone'];
$type   = $_POST['order_type'];

$address  = $_POST['address']  ?? '';
$landmark = $_POST['landmark'] ?? '';

/* ------------------------------
   GATHER ORDER ITEMS
------------------------------ */
$items = [];
$total = 0;

foreach ($selectedIndexes as $i) {
    if (isset($_SESSION['cart'][$i])) {
        $item = $_SESSION['cart'][$i];
        $items[] = $item;

        $total += ($item['price'] * $item['qty']);
    }
}

/* ------------------------------
   REMOVE PURCHASED ITEMS FROM CART
------------------------------ */
foreach ($selectedIndexes as $i) {
    if (isset($_SESSION['cart'][$i])) {
        unset($_SESSION['cart'][$i]);
    }
}

// Re-index cart array
$_SESSION['cart'] = array_values($_SESSION['cart']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Summary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card p-4 shadow-sm">

        <h2 class="mb-4 text-center">Order Summary</h2>

        <!-- Customer Info -->
        <h4 class="mb-2">Customer Details</h4>
        <p><strong>Name:</strong> <?= htmlspecialchars($name) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
        <p><strong>Order Type:</strong> <?= ucfirst($type) ?></p>

        <?php if ($type === "delivery"): ?>
            <p><strong>Address:</strong> <?= htmlspecialchars($address) ?></p>
            <p><strong>Landmark:</strong> <?= htmlspecialchars($landmark) ?></p>
        <?php endif; ?>

        <hr>

        <!-- Item List -->
        <h4 class="mb-3">Items Ordered</h4>

        <ul class="list-group mb-3">
            <?php foreach ($items as $item): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?= $item['name'] ?> (x<?= $item['qty'] ?>)
                    <span>$<?= number_format($item['price'] * $item['qty'], 2) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>

        <h3 class="text-end mb-3">Total: $<?= number_format($total, 2) ?></h3>

        <!-- Finish / Return -->
        <div class="text-center">
            <a href="index.php#cart" class="btn btn-primary px-4">Return to Home</a>
        </div>

    </div>

</div>

</body>
</html>
