<?php
// admin/includes/admin-sidebar.php
$admin_current_page = basename($_SERVER['PHP_SELF']);
?>
<aside id="admin-sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-print me-2 text-cyan"></i><span>Geek</span>Admin
    </div>
    <ul class="nav-list">
        <li class="nav-item <?php echo $admin_current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt fa-fw"></i>Dashboard</a>
        </li>
        <li class="nav-item <?php echo $admin_current_page == 'products.php' || $admin_current_page == 'add-product.php' || $admin_current_page == 'edit-product.php' || $admin_current_page == 'product-import-export.php' ? 'active' : ''; ?>">
            <a href="products.php"><i class="fas fa-box fa-fw"></i>Products</a>
        </li>
        <li class="nav-item <?php echo $admin_current_page == 'product-import-export.php' ? 'active' : ''; ?>">
            <a href="product-import-export.php"><i class="fas fa-file-import fa-fw"></i>Import / Export</a>
        </li>
        <li class="nav-item <?php echo $admin_current_page == 'categories.php' ? 'active' : ''; ?>">
            <a href="categories.php"><i class="fas fa-tags fa-fw"></i>Categories</a>
        </li>
        <li class="nav-item <?php echo $admin_current_page == 'brands.php' ? 'active' : ''; ?>">
            <a href="brands.php"><i class="fas fa-copyright fa-fw"></i>Brands</a>
        </li>
        <li class="nav-item <?php echo $admin_current_page == 'orders.php' || $admin_current_page == 'order-details.php' ? 'active' : ''; ?>">
            <a href="orders.php"><i class="fas fa-shopping-bag fa-fw"></i>Orders</a>
        </li>
        <li class="nav-item <?php echo $admin_current_page == 'support-requests.php' ? 'active' : ''; ?>">
            <a href="support-requests.php"><i class="fas fa-tools fa-fw"></i>Support Requests</a>
        </li>
        <li class="nav-item <?php echo $admin_current_page == 'contact-messages.php' ? 'active' : ''; ?>">
            <a href="contact-messages.php"><i class="fas fa-envelope fa-fw"></i>Messages</a>
        </li>
        <li class="nav-item <?php echo $admin_current_page == 'testimonials.php' ? 'active' : ''; ?>">
            <a href="testimonials.php"><i class="fas fa-comment-alt fa-fw"></i>Testimonials</a>
        </li>
        <li class="nav-item <?php echo $admin_current_page == 'settings.php' ? 'active' : ''; ?>">
            <a href="settings.php"><i class="fas fa-cog fa-fw"></i>Settings</a>
        </li>
        <li class="nav-item">
            <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt fa-fw"></i>View Site</a>
        </li>
        <li class="nav-item mt-4">
            <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt fa-fw"></i>Logout</a>
        </li>
    </ul>
</aside>
