<?php
if (!isset($_SESSION)) session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* Fix missing qty issues */
foreach ($_SESSION['cart'] as $i => $item) {
    if (!isset($item['qty'])) {
        $_SESSION['cart'][$i]['qty'] = 1;
    }
}
?>

<section id="cart" class="cart-section container py-5">
    <h2 class="text-center mb-4">Your Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <p class="text-center">Your cart is empty.</p>

    <?php else: ?>

    <!-- SELECT ALL -->
    <div class="d-flex align-items-center mb-3">
        <input type="checkbox" id="selectAll" class="cart-check me-2" style="transform: scale(1.3);">
        <label for="selectAll" class="fw-bold">Select All</label>
    </div>

    <form id="checkoutForm" method="POST">

        <div class="cart-list">

            <?php foreach ($_SESSION['cart'] as $index => $item): ?>

                <div class="cart-row">

                    <!-- Checkbox -->
                    <input type="checkbox"
                           name="selected[]"
                           value="<?= $index ?>"
                           class="cart-check item-checkbox">

                    <!-- Product Image -->
                    <img src="<?= $item['image'] ?>" class="cart-img-small" alt="">

                    <!-- Product Info -->
                    <div class="cart-info">
                        <h5 class="cart-name"><?= $item['name'] ?></h5>
                        <p class="cart-price">$<?= $item['price'] ?></p>
                    </div>

                    <!-- Quantity -->
                    <div class="qty-box">
                        <a href="update_qty.php?i=<?= $index ?>&action=minus" class="qty-btn">−</a>
                        <span class="qty-display"><?= $item['qty'] ?></span>
                        <a href="update_qty.php?i=<?= $index ?>&action=plus" class="qty-btn">+</a>
                    </div>

                    <!-- Remove -->
                    <a href="remove_item.php?i=<?= $index ?>" class="remove-btn">
                        Remove
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- BUY BUTTON (NO bootstrap modal trigger attributes anymore) -->
        <div class="text-center mt-4">
            <button type="button" class="btn buy-btn" id="openCheckout">
                Buy Selected Items
            </button>
        </div>

    </form>

    <?php endif; ?>
</section>

<!-- ============================== -->
<!-- CHECKOUT MODAL -->
<!-- ============================== -->
<div class="modal fade" id="checkoutModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">

      <h4 class="mb-3">Checkout Information</h4>

      <form action="place_order.php" method="POST" id="finalCheckoutForm">

        <!-- Hidden field: selected indexes -->
        <input type="hidden" name="selectedItems" id="selectedItemsInput">

        <label class="fw-bold">Full Name:</label>
        <input type="text" name="customer_name" class="form-control mb-3" required>

        <label class="fw-bold">Phone Number:</label>
        <input type="text" name="phone" class="form-control mb-3" required>

        <label class="fw-bold">Order Type:</label>
        <select name="order_type" id="orderType" class="form-select mb-3" required>
            <option value="pickup">Pickup</option>
            <option value="delivery">Delivery</option>
        </select>

        <!-- Delivery Fields -->
        <div id="deliveryFields" style="display:none;">
            <label class="fw-bold">Delivery Address:</label>
            <input type="text" name="address" class="form-control mb-3">

            <label class="fw-bold">Landmark:</label>
            <input type="text" name="landmark" class="form-control mb-3">
        </div>

        <button class="btn buy-btn w-100 mt-2" type="submit">Confirm Order</button>

      </form>

    </div>
  </div>
</div>

<!-- ============================== -->
<!-- JAVASCRIPT -->
<!-- ============================== -->
<script>
/* SELECT ALL CHECKBOX */
document.getElementById('selectAll').addEventListener('change', function() {
    document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = this.checked);
});

/* Update Select All if individual checkboxes change */
document.querySelectorAll('.item-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        let all = document.querySelectorAll('.item-checkbox').length;
        let checked = document.querySelectorAll('.item-checkbox:checked').length;
        document.getElementById('selectAll').checked = (all === checked);
    });
});

/* NEW LOGIC — Manual modal trigger ONLY if items are selected */
document.getElementById("openCheckout").addEventListener("click", function () {

    let selected = [...document.querySelectorAll(".item-checkbox:checked")].map(cb => cb.value);

    if (selected.length === 0) {
        alert("Please select at least one item before checking out.");
        return;
    }

    // Put selected indexes in hidden input
    document.getElementById("selectedItemsInput").value = selected.join(",");

    // MANUALLY open bootstrap modal
    let modal = new bootstrap.Modal(document.getElementById('checkoutModal'));
    modal.show();
});

/* Delivery field toggle */
document.getElementById("orderType").addEventListener("change", function() {
    document.getElementById("deliveryFields").style.display =
        this.value === "delivery" ? "block" : "none";
});
</script>
