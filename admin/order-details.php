<?php
// admin/order-details.php
require_once __DIR__ . '/includes/admin-header.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    header('Location: orders.php');
    exit;
}

// Handle Order Status Update
if (isset($_POST['update_status'])) {
    $new_status = sanitize_input($_POST['order_status'] ?? 'Pending');
    $new_payment = sanitize_input($_POST['payment_status'] ?? 'Pending');
    
    try {
        $up_stmt = $pdo->prepare("UPDATE orders SET order_status = ?, payment_status = ? WHERE id = ?");
        $up_stmt->execute([$new_status, $new_payment, $order_id]);
        $_SESSION['success_msg'] = "Order status updated successfully.";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Database error: Failed to update order status.";
    }
    
    header("Location: order-details.php?id=$order_id");
    exit;
}

// Fetch Order Details
try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();
} catch (PDOException $e) {
    $order = null;
}

if (!$order) {
    header('Location: orders.php');
    exit;
}

// Fetch Order Items
try {
    $items_stmt = $pdo->prepare("SELECT oi.*, COALESCE(p.name, oi.product_name) as item_name, p.brand, p.slug 
                                 FROM order_items oi 
                                 LEFT JOIN products p ON oi.product_id = p.id 
                                 WHERE oi.order_id = ?");
    $items_stmt->execute([$order_id]);
    $items = $items_stmt->fetchAll();
} catch (PDOException $e) {
    $items = [];
}
?>

<div class="mb-4">
    <a href="orders.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-chevron-left me-2"></i>Back to Orders</a>
    <h1 class="h3 mt-2 text-dark fw-bold">Order Details: <?php echo e($order['order_number']); ?></h1>
</div>

<div class="row g-4">
    <!-- 1. Left Invoice Columns -->
    <div class="col-lg-8">
        <!-- Billing Details Card -->
        <div class="card border-0 shadow-sm p-4 rounded-3 mb-4">
            <h3 class="h5 fw-bold mb-3 border-bottom pb-2">Customer & Shipping Information</h3>
            <div class="row g-3 small text-muted">
                <div class="col-md-6">
                    <span class="d-block text-dark fw-bold mb-1">Customer Details:</span>
                    <span class="d-block text-dark"><?php echo e($order['customer_name']); ?></span>
                    <span class="d-block">Email: <?php echo e($order['customer_email']); ?></span>
                    <span class="d-block">Phone: <?php echo e($order['customer_phone']); ?></span>
                </div>
                <div class="col-md-6">
                    <span class="d-block text-dark fw-bold mb-1">Shipping Address:</span>
                    <span class="d-block text-dark"><?php echo e($order['address']); ?></span>
                    <span class="d-block"><?php echo e($order['city']); ?>, <?php echo e($order['state']); ?> - <?php echo e($order['zip_code']); ?></span>
                </div>
            </div>
        </div>

        <!-- Ordered Items Table Card -->
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="dashboard-card-header bg-white border-bottom py-3">
                <h3 class="h5 fw-bold mb-0">Ordered Items Breakdown</h3>
            </div>
            <div class="dashboard-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th>Product Details</th>
                                <th class="text-center" style="width: 100px;">Price</th>
                                <th class="text-center" style="width: 80px;">Qty</th>
                                <th class="text-end" style="width: 120px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <?php if ($item['item_name']): ?>
                                        <h4 class="h6 fw-bold mb-0 text-dark"><?php echo !empty($item['brand']) ? e($item['brand']) . ' - ' : ''; ?><?php echo e($item['item_name']); ?></h4>
                                    <?php else: ?>
                                        <span class="text-muted">Product Removed from Catalog</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center"><?php echo format_price($item['price']); ?></td>
                                <td class="text-center fw-bold"><?php echo $item['quantity']; ?></td>
                                <td class="text-end fw-bold text-primary"><?php echo format_price($item['price'] * $item['quantity']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <!-- Grand Total line -->
                            <tr class="table-light">
                                <td colspan="3" class="text-end fw-bold">Grand Total Amount:</td>
                                <td class="text-end fw-bold text-primary fs-5"><?php echo format_price($order['total_amount']); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Right Status Actions Form -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 rounded-3 sticky-lg-top" style="top: 90px;">
            <h3 class="h5 fw-bold mb-4 border-bottom pb-2">Modify Order Status</h3>
            
            <form action="order-details.php?id=<?php echo $order_id; ?>" method="POST">
                <!-- Order status selection -->
                <div class="mb-3">
                    <label for="orderStatus" class="form-label">Order Status</label>
                    <select name="order_status" id="orderStatus" class="form-select mb-2">
                        <option value="Pending" <?php echo $order['order_status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Confirmed" <?php echo $order['order_status'] === 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="Processing" <?php echo $order['order_status'] === 'Processing' ? 'selected' : ''; ?>>Processing</option>
                        <option value="Completed" <?php echo $order['order_status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="Cancelled" <?php echo $order['order_status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                
                <!-- Payment status selection -->
                <div class="mb-4">
                    <label for="payStatus" class="form-label">Payment Status</label>
                    <select name="payment_status" id="payStatus" class="form-select">
                        <option value="Pending" <?php echo $order['payment_status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Paid" <?php echo $order['payment_status'] === 'Paid' ? 'selected' : ''; ?>>Paid</option>
                    </select>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" name="update_status" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
