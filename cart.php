<?php
// cart.php
require_once __DIR__ . '/includes/functions.php';

// Handle cart actions
$action = isset($_POST['action']) ? trim($_POST['action']) : '';
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($action) && $product_id > 0) {
    if ($action === 'add') {
        add_to_cart($product_id, $qty);
        
        // Buy Now redirects straight to checkout
        if (isset($_POST['buy_now']) && $_POST['buy_now'] === 'true') {
            header('Location: checkout.php');
            exit;
        }
        
        $_SESSION['success_msg'] = "Product added to cart successfully.";
    } elseif ($action === 'update') {
        update_cart_quantity($product_id, $qty);
        $_SESSION['success_msg'] = "Cart updated.";
    } elseif ($action === 'remove') {
        remove_from_cart($product_id);
        $_SESSION['success_msg'] = "Product removed from cart.";
    }
    
    header('Location: cart.php');
    exit;
}

// Clear cart parameter
if (isset($_GET['clear']) && $_GET['clear'] == 1) {
    clear_cart();
    $_SESSION['success_msg'] = "Shopping cart cleared.";
    header('Location: cart.php');
    exit;
}

// Fetch detailed cart items
$cart_items = get_cart_details();
$cart_total = get_cart_total();

// SEO Details
$meta_title = "Your Shopping Cart - Checkout Printers | GeekRepairPro";
$meta_desc = "Review items in your GeekRepairPro shopping cart, adjust quantities, or remove products before progressing to checkout.";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Banner -->
<section class="py-4 bg-light border-bottom mb-5">
    <div class="container">
        <h1 class="h3 fw-bold mb-1"><i class="fas fa-shopping-cart text-primary me-2"></i>Shopping Cart</h1>
        <p class="text-muted mb-0 small">Review the printers and accessories selected for purchase.</p>
    </div>
</section>

<!-- Cart Operations -->
<section class="pb-5">
    <div class="container">
        <!-- Action Notification -->
        <?php if (isset($_SESSION['success_msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo e($_SESSION['success_msg']); unset($_SESSION['success_msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <!-- Empty state -->
            <div class="card border-0 shadow-sm py-5 text-center rounded-3">
                <div class="py-5">
                    <i class="fas fa-shopping-basket text-muted fs-1 mb-3"></i>
                    <h2 class="h4 fw-bold">Your Cart is Empty</h2>
                    <p class="text-muted">You have no print hardware or accessories in your shopping cart.</p>
                    <a href="products.php" class="btn btn-primary px-4 mt-3"><i class="fas fa-store me-2"></i>Shop Printers Now</a>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <!-- 1. Left Items Column -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-custom align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col" class="border-0">Product</th>
                                        <th scope="col" class="border-0 text-center" style="width: 120px;">Quantity</th>
                                        <th scope="col" class="border-0 text-end" style="width: 120px;">Subtotal</th>
                                        <th scope="col" class="border-0 text-end" style="width: 80px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item): ?>
                                    <tr>
                                        <!-- Product Detail column -->
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded bg-light p-1 border d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                                    <img src="<?php echo get_product_image($item['image_url'], $item['name']); ?>" alt="<?php echo e($item['name']); ?>" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                                                </div>
                                                <div>
                                                    <span class="text-xs text-uppercase font-semibold text-muted tracking-wider" style="font-size: 0.75rem;"><?php echo e($item['brand']); ?></span>
                                                    <h4 class="h6 fw-bold mb-0"><a href="product-details.php?slug=<?php echo e($item['slug']); ?>" class="text-dark text-decoration-none"><?php echo e($item['name']); ?></a></h4>
                                                    <span class="text-primary fw-semibold" style="font-size: 0.9rem;"><?php echo format_price($item['price']); ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <!-- Quantity Input Column -->
                                        <td class="text-center">
                                            <form action="cart.php" method="POST" class="qty-form">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                                <input type="number" name="qty" class="form-control text-center py-1 px-2 cart-qty-input mx-auto" value="<?php echo $item['quantity']; ?>" min="1" max="10" style="max-width: 80px;" aria-label="Quantity">
                                            </form>
                                        </td>
                                        
                                        <!-- Subtotal Column -->
                                        <td class="text-end fw-bold text-dark">
                                            <?php echo format_price($item['subtotal']); ?>
                                        </td>
                                        
                                        <!-- Delete Action Column -->
                                        <td class="text-end">
                                            <form action="cart.php" method="POST">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" aria-label="Remove item">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="card-footer bg-white border-top p-3 d-flex justify-content-between">
                            <a href="products.php" class="btn btn-outline-secondary"><i class="fas fa-chevron-left me-2"></i>Continue Shopping</a>
                            <a href="cart.php?clear=1" class="btn btn-outline-danger confirm-delete" data-message="Are you sure you want to clear your shopping cart?"><i class="fas fa-trash me-2"></i>Clear Cart</a>
                        </div>
                    </div>
                </div>

                <!-- 2. Right Invoice Column -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4 rounded-3">
                        <h3 class="h5 fw-bold mb-4 border-bottom pb-2">Order Summary</h3>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold text-dark"><?php echo format_price($cart_total); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Shipping</span>
                            <span class="text-success fw-bold">FREE Delivery</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold fs-5">Total Est.</span>
                            <span class="fw-bold fs-5 text-primary"><?php echo format_price($cart_total); ?></span>
                        </div>
                        
                        <div class="d-grid">
                            <a href="checkout.php" class="btn btn-primary btn-lg"><i class="fas fa-credit-card me-2"></i>Proceed to Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
