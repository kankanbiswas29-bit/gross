<aside class="sidebar">
    <ul style="padding: 0;">
        <a href="<?= base_url('Admin/dashboard') ?>" style="text-decoration: none;">
            <li class="active"><i class="fa fa-home"></i> Dashboard</li>
        </a>
        <a href="<?= base_url('view-banner-update-list') ?>" style="text-decoration: none;">
            <li>Banner Update</li>
        </a>
        <a href="<?= base_url('view-offer-banner-update-list') ?>" style="text-decoration: none;">
            <li>Offer Banner Update</li>
        </a>
        <a href="<?= base_url('view-product-page') ?>" style="text-decoration: none;">
            <li>📦 Product Table</li>
        </a>
        <a href="<?= base_url('view-order-list'); ?>" style="text-decoration: none;">
            <li><i class="fa fa-shopping-cart"></i> Orders</li>
        </a>
        <a href="<?= base_url('view-user-list') ?>" style="text-decoration: none;">
            <li> <i class="fa fa-user-circle"></i>User List</li>
        </a>
        <div class="logout">
            <a href="<?= base_url('Admin/logout'); ?>" rel="noopener noreferrer">Log out</a>
        </div>
    </ul>
</aside>