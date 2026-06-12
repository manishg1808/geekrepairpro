<?php
// admin/orders.php
require_once __DIR__ . '/includes/admin-header.php';

$filter_status = isset($_GET['status']) ? trim($_GET['status']) : '';

// Build Order Query
$sql = "SELECT * FROM orders WHERE 1=1";
$params = [];

if (!empty($filter_status)) {
    $sql .= " AND order_status = ?";
    $params[] = $filter_status;
}

$sql .= " ORDER BY id DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $orders = [];
    $error_msg = "Database error: Could not fetch orders listing.";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-dark fw-bold">Manage Orders</h1>
        <p class="text-muted small mb-0">Track and dispatch customer printer purchases.</p>
    </div>
    
    <!-- Filter status dropdown -->
    <div class="d-flex align-items-center gap-2">
        <span class="text-muted small text-nowrap">Filter Status:</span>
        <form action="orders.php" method="GET" class="mb-0">
            <select name="status" class="form-select w-auto" onchange="this.form.submit()">
                <option value="">All Orders</option>
                <option value="Pending" <?php echo $filter_status == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="Confirmed" <?php echo $filter_status == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                <option value="Processing" <?php echo $filter_status == 'Processing' ? 'selected' : ''; ?>>Processing</option>
                <option value="Completed" <?php echo $filter_status == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                <option value="Cancelled" <?php echo $filter_status == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            </select>
        </form>
    </div>
</div>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_msg; ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="dashboard-card-header bg-white border-bottom py-3">
        <h2 class="h5 fw-bold mb-0">Orders Logs</h2>
        <span class="badge bg-secondary text-white"><?php echo count($orders); ?> Orders</span>
    </div>
    
    <div class="dashboard-card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer Details</th>
                        <th>Phone</th>
                        <th>Date Place</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-4">No orders matching the criteria.</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td class="fw-bold text-dark"><?php echo e($order['order_number']); ?></td>
                            <td>
                                <div class="fw-semibold"><?php echo e($order['customer_name']); ?></div>
                                <small class="text-muted text-xs"><?php echo e($order['customer_email']); ?></small>
                            </td>
                            <td><?php echo e($order['customer_phone']); ?></td>
                            <td class="small text-muted"><?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></td>
                            <td class="fw-bold text-primary"><?php echo format_price($order['total_amount']); ?></td>
                            <td>
                                <span class="badge-status <?php echo strtolower($order['order_status']); ?>">
                                    <?php echo e($order['order_status']); ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary px-3"><i class="fas fa-eye me-1"></i>View Details</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
