<?php
// index.php
require_once __DIR__ . '/includes/functions.php';

// SEO details
$meta_title = "Smart Printer Solutions & Expert Support | GeekRepairPro";
$meta_desc = "Get genuine printers, secure checkout, expert wireless printer setup support, offline printer repair, and driver configuration guidance from certified technicians.";

require_once __DIR__ . '/includes/header.php';

// Fetch Hero settings
$hero_title = get_site_setting('hero_title', 'Smart Printer Solutions for Home, Office & Business');
$hero_subtitle = get_site_setting('hero_subtitle', 'Get genuine printers, professional wireless setup support, instant driver downloads, and premium printer repair guidance.');
?>

<!-- 1. Hero Section -->
<section class="hero-section d-flex align-items-center position-relative overflow-hidden" style="min-height: 600px; padding: 0;">
    <!-- Background Carousel Slider -->
    <div id="heroBgCarousel" class="carousel slide carousel-fade position-absolute top-0 start-0 w-100 h-100" data-bs-ride="carousel" style="z-index: 1;">
        <div class="carousel-inner h-100">
            <!-- Slide 1: With Text Overlay & Dark Overlay -->
            <div class="carousel-item active h-100" data-bs-interval="4000">
                <div class="w-100 h-100 overflow-hidden position-relative d-flex align-items-center justify-content-center">
                    <!-- Background Image -->
                    <img src="assets/images/b1.png" class="position-absolute top-0 start-0 w-100 h-100 img-left" alt="Premium Printer Solutions" style="object-fit: cover; z-index: 1;">
                    
                    <!-- Dark Overlay for Readability -->
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(rgba(15, 23, 42, 0.75), rgba(15, 23, 42, 0.75)); z-index: 2;"></div>
                    
                    <!-- Hero Content Overlay -->
                    <div class="container position-relative text-center" style="z-index: 3;">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <span class="badge bg-primary text-white py-2 px-3 mb-3 text-uppercase fw-bold rounded-pill" style="letter-spacing: 1px;">Expert Printer Support & Sales</span>
                                <h1 class="display-4 fw-bold text-white mb-3"><?php echo e($hero_title); ?></h1>
                                <p class="lead text-white-50 mb-4"><?php echo e($hero_subtitle); ?></p>
                                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                                    <a href="products.php" class="btn btn-cyan text-dark btn-lg"><i class="fas fa-shopping-cart me-2"></i>Shop Printers</a>
                                    <a href="support.php" class="btn btn-outline-light btn-lg"><i class="fas fa-tools me-2"></i>Get Setup Support</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 2: No Text, No Dark Overlay -->
            <div class="carousel-item h-100" data-bs-interval="4000">
                <div class="w-100 h-100 overflow-hidden position-relative">
                    <img src="assets/images/b2.png" class="position-absolute top-0 start-0 w-100 h-100 img-bottom" alt="Wireless Setup Support" style="object-fit: cover;">
                </div>
            </div>
            
            <!-- Slide 3: No Text, No Dark Overlay -->
            <div class="carousel-item h-100" data-bs-interval="4000">
                <div class="w-100 h-100 overflow-hidden position-relative">
                    <img src="assets/images/b7.jpg" class="position-absolute top-0 start-0 w-100 h-100 img-right" alt="Professional Printer Setup" style="object-fit: cover;">
                </div>
            </div>
            
            <!-- Slide 4: No Text, No Dark Overlay -->
            <div class="carousel-item h-100" data-bs-interval="4000">
                <div class="w-100 h-100 overflow-hidden position-relative">
                    <img src="assets/images/b12.jpg" class="position-absolute top-0 start-0 w-100 h-100 img-top" alt="Certified Printer Support" style="object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Trust Badges Section -->
<div class="trust-badges-wrapper">
    <div class="container">
        <div class="row g-4">
            <!-- Badge 1 -->
            <div class="col-md-3 col-sm-6">
                <div class="trust-card text-center">
                    <div class="trust-icon mx-auto"><i class="fas fa-shield-alt"></i></div>
                    <h5 class="mb-1">Genuine Products</h5>
                    <p class="text-muted small mb-0">100% authentic printers & accessories with full warranty.</p>
                </div>
            </div>
            <!-- Badge 2 -->
            <div class="col-md-3 col-sm-6">
                <div class="trust-card text-center">
                    <div class="trust-icon mx-auto" style="background-color: rgba(16, 185, 129, 0.1); color: #10B981;"><i class="fas fa-lock"></i></div>
                    <h5 class="mb-1">Secure Checkout</h5>
                    <p class="text-muted small mb-0">Industry standard SSL encrypted transaction protocol.</p>
                </div>
            </div>
            <!-- Badge 3 -->
            <div class="col-md-3 col-sm-6">
                <div class="trust-card text-center">
                    <div class="trust-icon mx-auto" style="background-color: rgba(56, 189, 248, 0.1); color: #0284C7;"><i class="fas fa-headset"></i></div>
                    <h5 class="mb-1">Expert Setup Support</h5>
                    <p class="text-muted small mb-0">Step-by-step wireless, network & driver configuration help.</p>
                </div>
            </div>
            <!-- Badge 4 -->
            <div class="col-md-3 col-sm-6">
                <div class="trust-card text-center">
                    <div class="trust-icon mx-auto" style="background-color: rgba(245, 158, 11, 0.1); color: #D97706;"><i class="fas fa-bolt"></i></div>
                    <h5 class="mb-1">Fast Assistance</h5>
                    <p class="text-muted small mb-0">Get diagnostic repair fixes for offline state or paper jam issues.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. Featured Printer Categories -->
<section class="py-5 mt-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold">Explore Our Printer Categories</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Find the perfect device matching your workflow requirements, from home study desks to heavy-duty corporate networks.</p>
        </div>
        <div class="row g-4">
            <?php
            $categories = get_all_categories(true);
            foreach ($categories as $cat):
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="premium-card p-4 d-flex align-items-center gap-3">
                    <div class="category-image-box">
                        <img src="<?php echo get_category_image($cat['image_url'], $cat['name']); ?>" alt="<?php echo e($cat['name']); ?>">
                    </div>
                    <div>
                        <h4 class="h5 mb-0"><a href="products.php?category=<?php echo e($cat['slug']); ?>" class="text-dark text-decoration-none"><?php echo e($cat['name']); ?></a></h4>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. Best Selling Products -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
            <div>
                <h2 class="fw-bold mb-2">Our Best-Selling Printers</h2>
                <p class="text-muted mb-md-0">Check out our most popular models highly rated by office managers and remote workers.</p>
            </div>
            <div>
                <a href="products.php" class="btn btn-outline-primary">View All Products<i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
        
        <div class="row g-4">
            <?php
            try {
                $stmt = $pdo->query("SELECT p.*, c.name as category_name, COALESCE(NULLIF(p.brand, ''), b.name, '') as brand_name FROM products p LEFT JOIN categories c ON p.category_id = c.id LEFT JOIN brands b ON p.brand_id = b.id WHERE p.is_featured = 1 AND (p.status = 'active' OR p.status IS NULL) LIMIT 4");
                $featured_products = $stmt->fetchAll();
                
                if (empty($featured_products)) {
                    echo '<div class="col-12 text-center py-5"><p class="text-muted">No products available at the moment.</p></div>';
                }
                
                foreach ($featured_products as $product):
            ?>
            <div class="col-lg-3 col-md-6">
                <div class="product-card">
                    <!-- Badges -->
                    <?php if (!empty($product['badge'])): ?>
                        <span class="custom-badge"><?php echo e($product['badge']); ?></span>
                    <?php endif; ?>
                    <?php if ($product['is_sale']): ?>
                        <span class="sale-badge">Sale</span>
                    <?php endif; ?>
                    <?php if ($product['is_featured']): ?>
                        <span class="featured-badge">Hot</span>
                    <?php endif; ?>
                    
                    <div class="product-image-wrap">
                        <img src="<?php echo get_product_image($product['image_url'], $product['name']); ?>" alt="<?php echo e($product['name']); ?>">
                    </div>
                    
                    <div class="product-details">
                        <span class="product-brand"><?php echo e(product_brand($product)); ?><?php echo !empty($product['model']) ? ' / ' . e($product['model']) : ''; ?></span>
                        <h3 class="product-title"><a href="product-details.php?slug=<?php echo e($product['slug']); ?>"><?php echo e($product['name']); ?></a></h3>
                        
                        <div class="product-rating">
                            <?php 
                            $rating = (float)$product['rating'];
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $rating) {
                                    echo '<i class="fas fa-star"></i>';
                                } elseif ($i - 0.5 <= $rating) {
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>
                            <span class="text-muted ms-1">(<?php echo number_format($rating, 1); ?>)</span>
                        </div>
                        
                        <div class="price-box">
                            <span class="current-price"><?php echo format_price($product['price']); ?></span>
                            <?php if ($product['old_price']): ?>
                                <span class="old-price"><?php echo format_price($product['old_price']); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="row g-2 mt-auto">
                            <div class="col-6">
                                <a href="product-details.php?slug=<?php echo e($product['slug']); ?>" class="btn btn-outline-secondary w-100 py-2 btn-sm">Details</a>
                            </div>
                            <div class="col-6">
                                <form action="cart.php" method="POST">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="btn btn-primary w-100 py-2 btn-sm <?php echo $product['is_out_of_stock'] ? 'disabled' : ''; ?>">
                                        <i class="fas fa-cart-plus me-1"></i><?php echo $product['is_out_of_stock'] ? 'Out' : 'Add'; ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                endforeach;
            } catch (PDOException $e) {
                echo '<div class="col-12 text-center py-5"><p class="text-danger">Failed to load products. please check DB connection.</p></div>';
            }
            ?>
        </div>
    </div>
</section>

<!-- 4.5 Brand Partners Section -->
<section class="py-5 bg-light border-top border-bottom">
    <div class="container py-2">
        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1.5px;">Supported Brand Ecosystem</span>
            <h3 class="fw-bold h4 mt-2 text-dark">We Configure & Setup All Major Brands</h3>
        </div>
        <div class="row align-items-center justify-content-center g-4 text-center">
            <!-- HP Brand Card -->
            <div class="col-6 col-md-3">
                <div class="brand-logo-card p-4 bg-white rounded-3 shadow-sm d-flex align-items-center justify-content-center" style="height: 100px; border: 1px solid var(--border-color);">
                    <img src="assets/images/brands/hp.svg" alt="HP Logo" class="img-fluid" style="max-height: 55px; width: auto; filter: grayscale(100%); opacity: 0.7; transition: var(--transition-smooth);">
                </div>
            </div>
            <!-- Canon Brand Card -->
            <div class="col-6 col-md-3">
                <div class="brand-logo-card p-4 bg-white rounded-3 shadow-sm d-flex align-items-center justify-content-center" style="height: 100px; border: 1px solid var(--border-color);">
                    <img src="assets/images/brands/canon.svg" alt="Canon Logo" class="img-fluid" style="max-height: 38px; width: auto; filter: grayscale(100%); opacity: 0.7; transition: var(--transition-smooth);">
                </div>
            </div>
            <!-- Epson Brand Card -->
            <div class="col-6 col-md-3">
                <div class="brand-logo-card p-4 bg-white rounded-3 shadow-sm d-flex align-items-center justify-content-center" style="height: 100px; border: 1px solid var(--border-color);">
                    <img src="assets/images/brands/epson.svg" alt="Epson Logo" class="img-fluid" style="max-height: 38px; width: auto; filter: grayscale(100%); opacity: 0.7; transition: var(--transition-smooth);">
                </div>
            </div>
            <!-- Brother Brand Card -->
            <div class="col-6 col-md-3">
                <div class="brand-logo-card p-4 bg-white rounded-3 shadow-sm d-flex align-items-center justify-content-center" style="height: 100px; border: 1px solid var(--border-color);">
                    <img src="assets/images/brands/brother.svg" alt="Brother Logo" class="img-fluid" style="max-height: 38px; width: auto; filter: grayscale(100%); opacity: 0.7; transition: var(--transition-smooth);">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Printer Setup & Support Services Slider -->
<section id="printer-setup-slider" class="py-5">
    <div class="container-fluid p-0">
        <div id="printerSetupCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="2500">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="assets/images/b4.jpg" class="d-block w-100" alt="Printer setup slide 1" style="height:400px; object-fit:cover;">
                </div>
                <div class="carousel-item">
                    <img src="assets/images/b9.jpg" class="d-block w-100" alt="Printer setup slide 2" style="height:400px; object-fit:cover;">
                </div>
                <div class="carousel-item">
                    <img src="assets/images/b11.png" class="d-block w-100" alt="Printer setup slide 3" style="height:400px; object-fit:cover;">
                </div>
                <div class="carousel-item">
                    <img src="assets/images/b5.jpg" class="d-block w-100" alt="Printer setup slide 4" style="height:400px; object-fit:cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. Setup & Support services -->
<section class="py-5" id="services">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold">Printer Setup & Support Services</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Get fast troubleshooting support and hardware configuration assistance from certified tech specialists.</p>
        </div>
        <div class="row g-4">
            <!-- Service 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-download"></i></div>
                    <h5>Driver Installation</h5>
                    <p class="text-muted small">Locating, downloading, and configuring driver firmware for full multi-function operations.</p>
                    <a href="support.php" class="text-primary text-decoration-none fw-semibold">Learn More <i class="fas fa-chevron-right small"></i></a>
                </div>
            </div>
            <!-- Service 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon" style="background-color: rgba(16, 185, 129, 0.1); color: #10B981;"><i class="fas fa-wifi"></i></div>
                    <h5>Wireless Setup</h5>
                    <p class="text-muted small">Configuring wireless printers to secure local Wi-Fi networks and routers.</p>
                    <a href="support.php" class="text-primary text-decoration-none fw-semibold">Learn More <i class="fas fa-chevron-right small"></i></a>
                </div>
            </div>
            <!-- Service 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon" style="background-color: rgba(239, 68, 68, 0.1); color: #EF4444;"><i class="fas fa-unlink"></i></div>
                    <h5>Offline Printer Fix</h5>
                    <p class="text-muted small">Fixing printer offline errors, driver spooler crashes, and connection issues.</p>
                    <a href="support.php" class="text-primary text-decoration-none fw-semibold">Learn More <i class="fas fa-chevron-right small"></i></a>
                </div>
            </div>
            <!-- Service 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon" style="background-color: rgba(245, 158, 11, 0.1); color: #D97706;"><i class="fas fa-tools"></i></div>
                    <h5>Hardware Setup</h5>
                    <p class="text-muted small">Unboxing, assembly, cartridge insertion, and test printing guides.</p>
                    <a href="support.php" class="text-primary text-decoration-none fw-semibold">Learn More <i class="fas fa-chevron-right small"></i></a>
                </div>
            </div>
            <!-- Service 5 -->
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <h5>Paper Jam Support</h5>
                    <p class="text-muted small">Safe extraction guides for stuck paper and mechanical feed sensor resets.</p>
                    <a href="support.php" class="text-primary text-decoration-none fw-semibold">Learn More <i class="fas fa-chevron-right small"></i></a>
                </div>
            </div>
            <!-- Service 6 -->
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon" style="background-color: rgba(16, 185, 129, 0.1); color: #10B981;"><i class="fas fa-laptop-house"></i></div>
                    <h5>Network Setup</h5>
                    <p class="text-muted small">Integrating office printer sharing across complex multiple desktop systems.</p>
                    <a href="support.php" class="text-primary text-decoration-none fw-semibold">Learn More <i class="fas fa-chevron-right small"></i></a>
                </div>
            </div>
            <!-- Service 7 -->
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon" style="background-color: rgba(239, 68, 68, 0.1); color: #EF4444;"><i class="fas fa-palette"></i></div>
                    <h5>Print Quality Fix</h5>
                    <p class="text-muted small">Resolving streaked prints, blurry text, color misalignment, and clogged printheads.</p>
                    <a href="support.php" class="text-primary text-decoration-none fw-semibold">Learn More <i class="fas fa-chevron-right small"></i></a>
                </div>
            </div>
            <!-- Service 8 -->
            <div class="col-lg-3 col-md-6">
                <div class="service-card">
                    <div class="service-icon" style="background-color: rgba(245, 158, 11, 0.1); color: #D97706;"><i class="fas fa-copy"></i></div>
                    <h5>Scanner & Copy Setup</h5>
                    <p class="text-muted small">Configuring scan-to-email, scan-to-folder, and duplex copying functions.</p>
                    <a href="support.php" class="text-primary text-decoration-none fw-semibold">Learn More <i class="fas fa-chevron-right small"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Why Choose GeekRepairPro -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="text-primary fw-bold text-uppercase d-block mb-2">Our Key Advantages</span>
                <h2 class="fw-bold mb-4">Why Customers Trust GeekRepairPro</h2>
                <div class="d-flex gap-3 mb-4">
                    <div class="text-primary fs-3 mt-1"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <h4 class="h5">Genuine Printer Models Only</h4>
                        <p class="text-muted small">We only sell factory-sealed, brand-new printers from top brands (HP, Canon, Epson, Brother) with full manufacturer warranty coverage.</p>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-4">
                    <div class="text-primary fs-3 mt-1"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <h4 class="h5">Clear Product Comparisons</h4>
                        <p class="text-muted small">Our product listings come with granular specifications to help you pick the exact device required for your operational loads.</p>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-4">
                    <div class="text-primary fs-3 mt-1"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <h4 class="h5">Professional Setup Support Included</h4>
                        <p class="text-muted small">Every printer purchase comes with optional remote setup support to guide you through unboxing, Wi-Fi linkage, and software driver installation.</p>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="text-primary fs-3 mt-1"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <h4 class="h5">Business & Bulk Order Guidance</h4>
                        <p class="text-muted small">Specialized procurement options are available for corporate customers requiring managed network configurations across multiple stations.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="p-4 rounded-4 bg-light shadow-sm border">
                    <h3 class="h4 fw-bold mb-3"><i class="fas fa-calculator me-2 text-primary"></i>Free Setup Estimate Calculator</h3>
                    <p class="text-muted small">Need an estimation on a network setup? Submit a support inquiry and get customized corporate pricing quotes within 2 hours.</p>
                    <hr>
                    <!-- How It Works Timeline -->
                    <h4 class="h5 fw-bold mb-3">How It Works:</h4>
                    <div class="how-it-works-step d-flex gap-3 mb-3">
                        <div class="step-number">1</div>
                        <div>
                            <h5 class="h6 mb-1">Choose Printer or Service</h5>
                            <p class="text-muted small mb-0">Select your model or specify your troubleshooting problem.</p>
                        </div>
                    </div>
                    <div class="how-it-works-step d-flex gap-3 mb-3">
                        <div class="step-number">2</div>
                        <div>
                            <h5 class="h6 mb-1">Place Order / Query</h5>
                            <p class="text-muted small mb-0">Secure checkout or quick query submission via form.</p>
                        </div>
                    </div>
                    <div class="how-it-works-step d-flex gap-3 mb-3">
                        <div class="step-number">3</div>
                        <div>
                            <h5 class="h6 mb-1">Get Confirmation</h5>
                            <p class="text-muted small mb-0">Receive confirmation containing details of ticket/order.</p>
                        </div>
                    </div>
                    <div class="how-it-works-step d-flex gap-3">
                        <div class="step-number">4</div>
                        <div>
                            <h5 class="h6 mb-1">Receive Setup Support</h5>
                            <p class="text-muted small mb-0">A certified representative contacts you to configure hardware.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. CTA Banner -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="cta-banner text-center">
            <h2 class="display-5 fw-bold mb-3">Need Help Choosing the Right Printer?</h2>
            <p class="lead mb-4 mx-auto" style="max-width: 700px;">Our independent printer technicians are standing by. Get customized recommendations tailored to your monthly printing volume and budget.</p>
            <a href="support.php#support-form" class="btn btn-cyan text-dark btn-lg px-5 fw-bold"><i class="fas fa-user-tie me-2"></i>Talk to an Expert</a>
        </div>
    </div>
</section>

<!-- 9. FAQ Section -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="display-6 fw-bold">Frequently Asked Questions</h2>
            <p class="text-muted">Find quick answers to common issues regarding setup configuration and product delivery.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-flush" id="faqAccordion">
                    <!-- FAQ 1 -->
                    <div class="accordion-item border-bottom">
                        <h3 class="accordion-header" id="faq-headingOne">
                            <button class="accordion-button collapsed fw-semibold text-dark fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapseOne" aria-expanded="false" aria-controls="faq-collapseOne">
                                How do I connect my new printer to a Wi-Fi network?
                            </button>
                        </h3>
                        <div id="faq-collapseOne" class="accordion-collapse collapse" aria-labelledby="faq-headingOne" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Most wireless printers can be connected through the built-in control panel menu (Network/Wi-Fi Setup wizard) or by using the manufacturer's mobile application. If your printer does not have a screen, you can use the WPS button on your router or request help from our technical support team through our <a href="support.php">Support Page</a>.
                            </div>
                        </div>
                    </div>
                    <!-- FAQ 2 -->
                    <div class="accordion-item border-bottom">
                        <h3 class="accordion-header" id="faq-headingTwo">
                            <button class="accordion-button collapsed fw-semibold text-dark fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapseTwo" aria-expanded="false" aria-controls="faq-collapseTwo">
                                Why is my printer showing an "Offline" status?
                            </button>
                        </h3>
                        <div id="faq-collapseTwo" class="accordion-collapse collapse" aria-labelledby="faq-headingTwo" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                An offline status usually indicates that the computer is unable to communicate with the printer. This can be caused by physical connectivity issues, Wi-Fi router timeouts, incorrect printer drivers, or printer spooler crashes. Restarting both devices often clears the spool queue and restores communication.
                            </div>
                        </div>
                    </div>
                    <!-- FAQ 3 -->
                    <div class="accordion-item border-bottom">
                        <h3 class="accordion-header" id="faq-headingThree">
                            <button class="accordion-button collapsed fw-semibold text-dark fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapseThree" aria-expanded="false" aria-controls="faq-collapseThree">
                                Do you sell genuine original brand ink/toner cartridges?
                            </button>
                        </h3>
                        <div id="faq-collapseThree" class="accordion-collapse collapse" aria-labelledby="faq-headingThree" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Yes, GeekRepairPro only distributes 100% genuine original equipment manufacturer (OEM) consumables for HP, Canon, Epson, and Brother printers. Using original cartridges ensures peak quality prints and preserves your hardware warranty.
                            </div>
                        </div>
                    </div>
                    <!-- FAQ 4 -->
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faq-headingFour">
                            <button class="accordion-button collapsed fw-semibold text-dark fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapseFour" aria-expanded="false" aria-controls="faq-collapseFour">
                                What is your warranty policy on printer purchases?
                            </button>
                        </h3>
                        <div id="faq-collapseFour" class="accordion-collapse collapse" aria-labelledby="faq-headingFour" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Every printer purchased on GeekRepairPro comes with a standard manufacturer's warranty (typically 1 to 2 years depending on the brand and model). We also offer additional post-purchase setup and remote troubleshooting coverage.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 10. Quick Contact Form Preview -->
<section class="py-5 bg-light border-top">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center mb-4">
                <span class="text-primary fw-bold text-uppercase small">Get in Touch</span>
                <h2 class="fw-bold">Have Questions? Write Us a Message</h2>
                <p class="text-muted">Fill out the quick form below, and our team will get back to you within 24 business hours.</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4 rounded-3">
                    <form action="contact.php" method="POST" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="indexName" class="form-label">Full Name</label>
                                <input type="text" name="name" id="indexName" class="form-control" placeholder="Enter name" required>
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="indexEmail" class="form-label">Email Address</label>
                                <input type="email" name="email" id="indexEmail" class="form-control" placeholder="name@example.com" required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                            <div class="col-12">
                                <label for="indexPhone" class="form-label">Phone Number (Optional)</label>
                                <input type="tel" name="phone" id="indexPhone" class="form-control" placeholder="+1 (555) 000-0000">
                            </div>
                            <div class="col-12">
                                <label for="indexMessage" class="form-label">Message Details</label>
                                <textarea name="message" id="indexMessage" rows="4" class="form-control" placeholder="How can we assist you today?" required></textarea>
                                <div class="invalid-feedback">Please write details of your message.</div>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" name="submit_contact" class="btn btn-primary px-4"><i class="fas fa-paper-plane me-2"></i>Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
