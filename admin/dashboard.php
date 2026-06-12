<?php
// admin/dashboard.php
require_once __DIR__ . '/includes/admin-header.php';

// Gather Dashboard Stats
try {
    // 1. Total Products
    $prod_cnt = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

    // 2. Total Orders
    $order_cnt = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

    // 3. Pending Orders
    $pending_cnt = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Pending'")->fetchColumn();

    // 4. Support Requests (New/In Progress)
    $support_cnt = $pdo->query("SELECT COUNT(*) FROM support_requests WHERE status != 'Resolved'")->fetchColumn();

    // 5. Contact Messages
    $msg_cnt = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();

    // 6. Total Revenue (Completed orders)
    $revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE order_status = 'Completed'")->fetchColumn() ?? 0.00;

    // Fetch 5 Recent Orders
    $recent_orders_stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 5");
    $recent_orders = $recent_orders_stmt->fetchAll();

    // Fetch 5 Recent Support Requests
    $recent_support_stmt = $pdo->query("SELECT * FROM support_requests ORDER BY id DESC LIMIT 5");
    $recent_support = $recent_support_stmt->fetchAll();

} catch (PDOException $e) {
    $prod_cnt = $order_cnt = $pending_cnt = $support_cnt = $msg_cnt = $revenue = 0;
    $recent_orders = $recent_support = [];
    $error_msg = "Database metrics loading failure: " . $e->getMessage();
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-dark fw-bold">Dashboard Overview</h1>
    <span class="text-muted small"><?php echo date('l, d F Y'); ?></span>
</div>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_msg; ?></div>
<?php endif; ?>

<!-- 1. Stats Counter Cards -->
<div class="row g-4 mb-5">
    <!-- Revenue Card -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div>
                <span class="text-muted small d-block mb-1">Total Revenue</span>
                <h3 class="fw-bold mb-0 text-primary"><?php echo format_price($revenue); ?></h3>
            </div>
            <div class="stat-icon icon-primary"><i class="fas fa-dollar-sign"></i></div>
        </div>
    </div>
    <!-- Total Orders -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div>
                <span class="text-muted small d-block mb-1">Total Orders</span>
                <h3 class="fw-bold mb-0"><?php echo $order_cnt; ?></h3>
            </div>
            <div class="stat-icon icon-success"><i class="fas fa-shopping-bag"></i></div>
        </div>
    </div>
    <!-- Pending Orders -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div>
                <span class="text-muted small d-block mb-1">Pending Orders</span>
                <h3 class="fw-bold mb-0 text-warning"><?php echo $pending_cnt; ?></h3>
            </div>
            <div class="stat-icon icon-warning"><i class="fas fa-clock"></i></div>
        </div>
    </div>
    <!-- Open Support Requests -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card">
            <div>
                <span class="text-muted small d-block mb-1">Open Support Tickets</span>
                <h3 class="fw-bold mb-0 text-danger"><?php echo $support_cnt; ?></h3>
            </div>
            <div class="stat-icon icon-danger"><i class="fas fa-tools"></i></div>
        </div>
    </div>
</div>

<!-- 2. Dual Tables Row -->
<div class="row g-4">
    <!-- A. Recent Orders Table -->
    <div class="col-xl-7">
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <h2 class="h5 fw-bold mb-0 text-dark">Recent Order Logs</h2>
                <a href="orders.php" class="btn btn-xs btn-outline-primary py-1 px-2 small">View All</a>
            </div>
            <div class="dashboard-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_orders)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-3">No orders placed yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($recent_orders as $order): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo e($order['order_number']); ?></td>
                                    <td><?php echo e($order['customer_name']); ?></td>
                                    <td class="fw-semibold text-primary"><?php echo format_price($order['total_amount']); ?></td>
                                    <td>
                                        <span class="badge-status <?php echo strtolower($order['order_status']); ?>">
                                            <?php echo e($order['order_status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-xs btn-primary py-1 px-2 small" aria-label="View Order"><i class="fas fa-eye"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- B. Recent Support Tickets Table -->
    <div class="col-xl-5">
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <h2 class="h5 fw-bold mb-0 text-dark">Recent Tickets</h2>
                <a href="support-requests.php" class="btn btn-xs btn-outline-primary py-1 px-2 small">View All</a>
            </div>
            <div class="dashboard-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Issue</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_support)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-3">No tickets submitted.</td></tr>
                            <?php else: ?>
                                <?php foreach ($recent_support as $ticket): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo e($ticket['name']); ?></td>
                                    <td class="small"><?php echo e($ticket['issue_type']); ?></td>
                                    <td>
                                        <span class="badge-support <?php echo strtolower(str_replace(' ', '-', $ticket['status'])); ?>">
                                            <?php echo e($ticket['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="support-requests.php" class="btn btn-xs btn-primary py-1 px-2 small" aria-label="Manage Support"><i class="fas fa-cog"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
