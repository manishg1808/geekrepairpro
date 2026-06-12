<?php
// product-details.php
require_once __DIR__ . '/includes/functions.php';

// Fetch slug
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if (empty($slug)) {
    header('Location: products.php');
    exit;
}

// Fetch single product details
try {
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug, COALESCE(NULLIF(p.brand, ''), b.name, '') as brand_name
                           FROM products p 
                           LEFT JOIN categories c ON p.category_id = c.id
                           LEFT JOIN brands b ON p.brand_id = b.id
                           WHERE p.slug = ? AND (p.status = 'active' OR p.status IS NULL)");
    $stmt->execute([$slug]);
    $product = $stmt->fetch();
} catch (PDOException $e) {
    $product = null;
}

if (!$product) {
    header('Location: products.php');
    exit;
}

// Parse specifications JSON
$specs = parse_product_specifications($product['specifications'] ?? '');

// Fetch Related Products (same category, excluding current product)
try {
    $related_stmt = $pdo->prepare("SELECT p.*, COALESCE(NULLIF(p.brand, ''), b.name, '') as brand_name FROM products p LEFT JOIN brands b ON p.brand_id = b.id WHERE p.category_id = ? AND p.id != ? AND (p.status = 'active' OR p.status IS NULL) LIMIT 4");
    $related_stmt->execute([$product['category_id'], $product['id']]);
    $related_products = $related_stmt->fetchAll();
} catch (PDOException $e) {
    $related_products = [];
}

// SEO Details
$meta_title = !empty($product['meta_title']) ? $product['meta_title'] : $product['name'] . " - GeekRepairPro";
$meta_desc = !empty($product['meta_description']) ? $product['meta_description'] : mb_strimwidth($product['short_description'], 0, 160, '...');

require_once __DIR__ . '/includes/header.php';
?>

<!-- Breadcrumbs -->
<nav class="py-3 bg-light border-bottom" aria-label="breadcrumb">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="products.php" class="text-decoration-none">Printers</a></li>
            <li class="breadcrumb-item"><a href="products.php?category=<?php echo e($product['category_slug']); ?>" class="text-decoration-none"><?php echo e($product['category_name'] ?? 'Products'); ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo e($product['name']); ?></li>
        </ol>
    </div>
</nav>

<!-- Main Details Layout -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- 1. Left Product Images Column -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm p-4 rounded-3 text-center mb-4">
                    <div class="product-detail-img-wrap py-4 d-flex align-items-center justify-content-center" style="background-color: #F8FAFC; border-radius: 0.5rem; height: 350px;">
                        <img src="<?php echo get_product_image($product['image_url'], $product['name']); ?>" alt="<?php echo e($product['name']); ?>" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                    </div>
                </div>
                <!-- Support Badges preview -->
                <div class="card border border-info bg-light p-3 rounded-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-info fs-2"><i class="fas fa-headset"></i></div>
                        <div>
                            <h4 class="h6 fw-bold mb-1">Includes Remote Setup Support</h4>
                            <p class="text-muted small mb-0">Our technicians will assist with wireless network configuration and print driver installation.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Right Description & Order Columns -->
            <div class="col-lg-6">
                <div class="product-info-wrap">
                    <span class="badge bg-primary text-white py-1 px-3 text-uppercase fw-bold rounded-pill mb-2"><?php echo e(product_brand($product)); ?></span>
                    <?php if (!empty($product['model'])): ?>
                        <span class="badge bg-light text-dark border py-1 px-3 rounded-pill mb-2 ms-2">Model: <?php echo e($product['model']); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($product['badge'])): ?>
                        <span class="badge bg-info text-dark py-1 px-3 rounded-pill mb-2 ms-2"><?php echo e($product['badge']); ?></span>
                    <?php endif; ?>
                    <h1 class="display-6 fw-bold mb-2"><?php echo e($product['name']); ?></h1>
                    
                    <div class="product-rating mb-3">
                        <?php 
                        $rating = (float)$product['rating'];
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= $rating) {
                                echo '<i class="fas fa-star text-warning"></i>';
                            } elseif ($i - 0.5 <= $rating) {
                                echo '<i class="fas fa-star-half-alt text-warning"></i>';
                            } else {
                                echo '<i class="far fa-star text-warning"></i>';
                            }
                        }
                        ?>
                        <span class="text-muted ms-1">(<?php echo number_format($rating, 1); ?> Rating)</span>
                    </div>

                    <div class="price-box mb-4 d-flex align-items-center gap-3">
                        <span class="current-price fs-2"><?php echo format_price($product['price']); ?></span>
                        <?php if ($product['old_price']): ?>
                            <span class="old-price fs-5"><?php echo format_price($product['old_price']); ?></span>
                            <span class="badge bg-danger text-white py-1 px-2 rounded-pill small">Save <?php echo format_price($product['old_price'] - $product['price']); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <h4 class="h5 fw-bold mb-2">Availability</h4>
                        <?php if ($product['is_out_of_stock']): ?>
                            <span class="badge bg-danger text-white py-2 px-3 fw-bold rounded-pill"><i class="fas fa-times-circle me-1"></i>Out of Stock</span>
                        <?php else: ?>
                            <span class="badge bg-success text-white py-2 px-3 fw-bold rounded-pill"><i class="fas fa-check-circle me-1"></i>In Stock - Ready to Ship</span>
                            <?php if (isset($product['stock'])): ?>
                                <span class="text-muted small ms-2"><?php echo (int)$product['stock']; ?> available</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <p class="text-muted mb-4"><?php echo e($product['short_description']); ?></p>

                    <!-- Quantity & Add Form -->
                    <form action="cart.php" method="POST" class="mb-4">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        
                        <div class="row g-3 align-items-center mb-4">
                            <div class="col-auto">
                                <label for="qtyInput" class="form-label mb-0 fw-bold">Quantity:</label>
                            </div>
                            <div class="col-auto" style="width: 100px;">
                                <input type="number" name="qty" id="qtyInput" class="form-control" value="1" min="1" max="10">
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row gap-3">
                            <button type="submit" class="btn btn-primary btn-lg px-4 flex-grow-1 <?php echo $product['is_out_of_stock'] ? 'disabled' : ''; ?>">
                                <i class="fas fa-cart-plus me-2"></i>Add to Cart
                            </button>
                            <!-- Buy Now Form that redirects directly -->
                            <button type="submit" name="buy_now" value="true" class="btn btn-cyan text-dark btn-lg px-4 flex-grow-1 <?php echo $product['is_out_of_stock'] ? 'disabled' : ''; ?>">
                                <i class="fas fa-bolt me-2"></i>Buy Now
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Specifications & Full Description -->
        <div class="row g-4 mt-5">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4 rounded-3">
                    <h3 class="h4 fw-bold mb-4 border-bottom pb-2">Technical Specifications</h3>
                    <?php if (is_array($specs) && !empty($specs)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <tbody>
                                    <?php foreach ($specs as $key => $val): ?>
                                        <tr>
                                            <th class="w-30 text-muted" scope="row"><?php echo e($key); ?></th>
                                            <td><?php echo e($val); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted mb-0">Product specifications are unavailable for this model.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4 rounded-3 h-100">
                    <h3 class="h4 fw-bold mb-4 border-bottom pb-2">Product Overview</h3>
                    <?php if (!empty($product['description'])): ?>
                        <p class="text-muted mb-0" style="white-space: pre-line;"><?php echo e($product['description']); ?></p>
                    <?php elseif (!empty($product['short_description'])): ?>
                        <p class="text-muted mb-0"><?php echo e($product['short_description']); ?></p>
                    <?php else: ?>
                        <p class="text-muted mb-0">Detailed product information will be updated shortly.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        <div class="mt-5 pt-4">
            <h3 class="fw-bold mb-4">Related Printers</h3>
            <div class="row g-4">
                <?php if (empty($related_products)): ?>
                    <p class="text-muted">No related printers found.</p>
                <?php else: ?>
                    <?php foreach ($related_products as $rp): ?>
                    <div class="col-md-3 col-sm-6">
                        <div class="product-card">
                            <div class="product-image-wrap">
                                <img src="<?php echo get_product_image($rp['image_url'], $rp['name']); ?>" alt="<?php echo e($rp['name']); ?>">
                            </div>
                            <div class="product-details">
                                <span class="product-brand"><?php echo e(product_brand($rp)); ?></span>
                                <h4 class="product-title h6"><a href="product-details.php?slug=<?php echo e($rp['slug']); ?>"><?php echo e($rp['name']); ?></a></h4>
                                <div class="price-box">
                                    <span class="current-price"><?php echo format_price($rp['price']); ?></span>
                                </div>
                                <a href="product-details.php?slug=<?php echo e($rp['slug']); ?>" class="btn btn-outline-primary btn-sm mt-auto w-100">View details</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
