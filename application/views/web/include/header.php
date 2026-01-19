<header>
    <div class="header-container">
        <div class="logo">🛒 Grocery Mart</div>
        <div class="header-text">
            <a href="<?= base_url(); ?>">Home</a>
            <a href="<?= base_url('products'); ?>">Products</a>
            <a href="#">About</a>
            <a href="#">Contact</a>
        </div>
        <div class="action">
            <!-- Profile Icon -->
            <div class="profile">
                <a href="<?= base_url('view_your_profile'); ?>" title="My Profile">
                    <i class="fa fa-user-circle"></i>
                </a>
            </div>

            <div class="cart">
                <a href="<?= base_url('go_your_cart') ?>" title="Add To Cart">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="cart-count">0</span>
                </a>
            </div>
            
            <div class="logout">
                <a href="<?= base_url(''); ?>" target="_blank" rel="noopener noreferrer">Log out</a>
            </div>

            <div class="logout">
                <a href="<?= base_url('signup') ?>">Sign up</a>
            </div>
        </div>
    </div>
</header>