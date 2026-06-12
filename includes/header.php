<?php
// includes/header.php
require_once __DIR__ . '/functions.php';

// Fetch settings
$site_name = e(get_site_setting('site_name', 'GeekRepairPro'));
$phone_num = e(get_site_setting('phone', '407-246-9887'));
$site_email = e(get_site_setting('email', 'support@geekrepairpro.com'));
$work_hours = e(get_site_setting('working_hours', 'Mon - Sat: 8:00 AM - 8:00 PM'));

// Active nav link helper
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($meta_title) ? e($meta_title) : "Expert Printer Setup & Troubleshooting | GeekRepairPro"; ?></title>
    <meta name="description" content="<?php echo isset($meta_desc) ? e($meta_desc) : "GeekRepairPro provides professional printer support, setup assistance, driver installations, and genuine brand printers."; ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css?v=1.1.2" rel="stylesheet">
</head>
<body>

    <!-- 1. Top Bar -->
    <div class="topbar py-2 d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="me-3"><i class="fas fa-phone-alt text-info me-1"></i> Phone: <?php echo $phone_num; ?></span>
                    <span class="me-3"><i class="fas fa-envelope text-info me-1"></i> Email: <?php echo $site_email; ?></span>
                    <span><i class="fas fa-clock text-info me-1"></i> Hours: <?php echo $work_hours; ?></span>
                </div>
                <div class="col-md-4 text-end">
                    <span class="badge bg-primary text-white py-1 px-3 fw-bold rounded-pill">Free Printer Consultation</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Main Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light main-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/images/logo 2.png" alt="GeekRepairPro Logo" class="me-2" style="height: 60px; width: auto; object-fit: contain;"><span>Geek</span>RepairPro
            </a>
            
            <!-- Mobile Menu Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'products.php' || $current_page == 'product-details.php' ? 'active' : ''; ?>" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'support.php' ? 'active' : ''; ?>" href="support.php">Support</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>" href="contact.php">Contact</a>
                    </li>
                    
                    <!-- Cart Icon with Badge -->
                    <li class="nav-item px-lg-3 my-2 my-lg-0">
                        <a href="cart.php" class="nav-link position-relative py-1 px-2 d-inline-block" aria-label="Shopping Cart">
                            <i class="fas fa-shopping-cart fs-5 text-dark"></i>
                            <?php 
                            $cart_cnt = get_cart_count(); 
                            if ($cart_cnt > 0): 
                            ?>
                                <span class="cart-counter"><?php echo $cart_cnt; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    
                    <!-- Get Appointment CTA Button -->
                    <li class="nav-item ms-lg-2">
                        <a href="support.php#support-form" class="btn btn-primary text-white w-100">Get Appointment</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
