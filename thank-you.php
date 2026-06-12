<?php
// thank-you.php
require_once __DIR__ . '/includes/functions.php';

// Protect: Redirect to index if order session is missing
if (!isset($_SESSION['last_order'])) {
    header('Location: index.php');
    exit;
}

$order = $_SESSION['last_order'];

// Clear session variables to avoid viewing page on reload, but keep variables local
unset($_SESSION['last_order']);

// SEO Details
$meta_title = "Thank You for Your Order - GeekRepairPro";
$meta_desc = "Your printer order has been successfully placed. Check your purchase receipt and setup assistance guidelines.";

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center mb-5">
                <div class="text-success fs-1 mb-3"><i class="fas fa-check-circle"></i></div>
                <h1 class="display-6 fw-bold text-dark">Order Confirmed!</h1>
                <p class="lead text-muted">Thank you, <?php echo e($order['customer_name']); ?>! We have received your order and are processing it.</p>
                <p class="text-muted small">A purchase confirmation receipt has been sent to <strong><?php echo e($order['customer_email']); ?></strong>.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Receipt Details Card -->
                <div class="card border-0 shadow-sm p-4 rounded-3 mb-4">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                        <h3 class="h5 fw-bold mb-0">Receipt Details</h3>
                        <span class="badge bg-primary text-white py-1 px-3 rounded-pill fw-bold"><?php echo e($order['order_number']); ?></span>
                    </div>

                    <div class="row g-3 text-muted small mb-4">
                        <div class="col-md-6">
                            <span class="d-block fw-bold text-dark mb-1">Shipping Address:</span>
                            <?php echo e($order['address']); ?>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <span class="d-block fw-bold text-dark mb-1">Customer Phone:</span>
                            <?php echo e($order['customer_phone']); ?>
                        </div>
                    </div>

                    <h4 class="h6 fw-bold text-dark mb-3">Ordered Items:</h4>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="small py-2">Product Name</th>
                                    <th class="small py-2 text-center" style="width: 100px;">Qty</th>
                                    <th class="small py-2 text-end" style="width: 120px;">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td class="small">
                                        <strong><?php echo e($item['brand']); ?></strong> - <?php echo e($item['name']); ?>
                                    </td>
                                    <td class="small text-center"><?php echo $item['quantity']; ?></td>
                                    <td class="small text-end fw-semibold text-dark"><?php echo format_price($item['price'] * $item['quantity']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr class="table-light">
                                    <td colspan="2" class="text-end fw-bold py-2">Grand Total:</td>
                                    <td class="text-end fw-bold text-primary py-2"><?php echo format_price($order['total_amount']); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-info border-info mb-0 small">
                        <h5 class="h6 fw-bold mb-1"><i class="fas fa-tools me-2"></i>What's Next?</h5>
                        <p class="mb-0">Our deployment coordinators will contact you shortly to schedule shipping. If you requested optional remote wireless setup support, our certified printer technician will schedule a setup session once the package arrives.</p>
                    </div>
                </div>

                <div class="text-center">
                    <a href="products.php" class="btn btn-outline-primary px-4 me-3"><i class="fas fa-store me-2"></i>Continue Shopping</a>
                    <a href="support.php" class="btn btn-primary px-4"><i class="fas fa-headset me-2"></i>Get Setup Help</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
