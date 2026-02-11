<!-- MENU HEADER -->
<section id="menu" class="menu-header text-center py-5">
    <h2 class="menu-title">Our Menu</h2>
    <p class="menu-subtitle">Handcrafted beverages to fuel your day</p>
</section>

<!-- MENU ITEMS -->
<section class="menu-items container pb-5">
    <div class="row g-4 align-items-stretch">

        <!-- Item 1 -->
        <div class="col-md-3">
            <div class="menu-card h-100 d-flex flex-column">
                <img src="assets/img/classic-brew.jpg.png" class="menu-img" alt="Classic Brew">

                <!-- PRODUCT INFO BOX -->
                <div class="menu-info flex-grow-1">
                    <h5 class="menu-item-title">Classic Brew</h5>
                    <p class="menu-item-text">Smooth, rich flavor for everyday energy.</p>
                </div>

                <!-- PRICE ABOVE BUTTON -->
                <p class="menu-price text-center">$3.50</p>

                <!-- ADD TO CART -->
                <form method="POST" action="add_to_cart.php">
                    <input type="hidden" name="name" value="Classic Brew">
                    <input type="hidden" name="price" value="3.50">
                    <input type="hidden" name="image" value="assets/img/classic-brew.jpg.png">
                    <button type="submit" class="btn menu-btn w-100">
                        <i class="bi bi-cart"></i> Add to Cart
                    </button>
                </form>
            </div>
        </div>

        <!-- Item 2 -->
        <div class="col-md-3">
            <div class="menu-card h-100 d-flex flex-column">
                <img src="assets/img/mocha-boost.jpg.png" class="menu-img" alt="Mocha Boost">

                <div class="menu-info flex-grow-1">
                    <h5 class="menu-item-title">Mocha Boost</h5>
                    <p class="menu-item-text">Chocolate-infused coffee with bold espresso.</p>
                </div>

                <p class="menu-price text-center">$4.50</p>

                <form method="POST" action="add_to_cart.php">
                    <input type="hidden" name="name" value="Mocha Boost">
                    <input type="hidden" name="price" value="4.50">
                    <input type="hidden" name="image" value="assets/img/mocha-boost.jpg.png">
                    <button type="submit" class="btn menu-btn w-100">
                        <i class="bi bi-cart"></i> Add to Cart
                    </button>
                </form>
            </div>
        </div>

        <!-- Item 3 -->
        <div class="col-md-3">
            <div class="menu-card h-100 d-flex flex-column">
                <img src="assets/img/cappuccino-dream.jpg.png" class="menu-img" alt="Cappuccino Dream">

                <div class="menu-info flex-grow-1">
                    <h5 class="menu-item-title">Cappuccino Dream</h5>
                    <p class="menu-item-text">Creamy foam paired with balanced espresso.</p>
                </div>

                <p class="menu-price text-center">$4.00</p>

                <form method="POST" action="add_to_cart.php">
                    <input type="hidden" name="name" value="Cappuccino Dream">
                    <input type="hidden" name="price" value="4.00">
                    <input type="hidden" name="image" value="assets/img/cappuccino-dream.jpg.png">
                    <button type="submit" class="btn menu-btn w-100">
                        <i class="bi bi-cart"></i> Add to Cart
                    </button>
                </form>
            </div>
        </div>

        <!-- Item 4 -->
        <div class="col-md-3">
            <div class="menu-card h-100 d-flex flex-column">
                <img src="assets/img/latte-supreme.jpg.png" class="menu-img" alt="Latte Supreme">

                <div class="menu-info flex-grow-1">
                    <h5 class="menu-item-title">Latte Supreme</h5>
                    <p class="menu-item-text">Velvety milk with rich espresso blend.</p>
                </div>

                <p class="menu-price text-center">$4.25</p>

                <form method="POST" action="add_to_cart.php">
                    <input type="hidden" name="name" value="Latte Supreme">
                    <input type="hidden" name="price" value="4.25">
                    <input type="hidden" name="image" value="assets/img/latte-supreme.jpg.png">
                    <button type="submit" class="btn menu-btn w-100">
                        <i class="bi bi-cart"></i> Add to Cart
                    </button>
                </form>
            </div>
        </div>

    </div>
</section>
