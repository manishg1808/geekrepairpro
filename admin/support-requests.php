<?php
// admin/support-requests.php
require_once __DIR__ . '/includes/admin-header.php';

// 1. Handle Ticket Status Update
if (isset($_POST['change_status'])) {
    $ticket_id = (int)$_POST['ticket_id'];
    $new_status = sanitize_input($_POST['status'] ?? 'New');
    
    try {
        $stmt = $pdo->prepare("UPDATE support_requests SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $ticket_id]);
        $_SESSION['success_msg'] = "Ticket status updated.";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Database error: Could not update ticket status.";
    }
    header('Location: support-requests.php');
    exit;
}

// 2. Handle Ticket Deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM support_requests WHERE id = ?");
        $stmt->execute([$del_id]);
        $_SESSION['success_msg'] = "Support ticket deleted.";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Database error: Could not delete support request.";
    }
    header('Location: support-requests.php');
    exit;
}

// Fetch all tickets
try {
    $tickets_stmt = $pdo->query("SELECT * FROM support_requests ORDER BY id DESC");
    $tickets = $tickets_stmt->fetchAll();
} catch (PDOException $e) {
    $tickets = [];
    $error_msg = "Database query failure: Could not load support tickets.";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-dark fw-bold">Printer Support Tickets</h1>
        <p class="text-muted small mb-0">Review wireless setup configurations and offline troubleshooting requests.</p>
    </div>
</div>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_msg; ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="dashboard-card-header bg-white border-bottom py-3">
        <h2 class="h5 fw-bold mb-0">Troubleshooting Logs</h2>
        <span class="badge bg-secondary text-white"><?php echo count($tickets); ?> Tickets</span>
    </div>
    
    <div class="dashboard-card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th style="width: 150px;">Customer</th>
                        <th style="width: 150px;">Device Details</th>
                        <th style="width: 150px;">Issue Type</th>
                        <th>Problem Details</th>
                        <th style="width: 150px;">Ticket Status</th>
                        <th class="text-end" style="width: 100px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tickets)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No support requests logged yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($tickets as $t): ?>
                        <tr>
                            <!-- Customer Contact info -->
                            <td>
                                <div class="fw-semibold text-dark"><?php echo e($t['name']); ?></div>
                                <div class="text-muted small" style="font-size: 0.8rem;"><?php echo e($t['email']); ?></div>
                                <div class="text-muted small" style="font-size: 0.8rem;"><?php echo e($t['phone']); ?></div>
                            </td>
                            <!-- Printer details -->
                            <td>
                                <span class="badge bg-secondary text-white py-1 px-2 mb-1 small"><?php echo e($t['printer_brand']); ?></span>
                                <div class="small text-dark fw-semibold"><?php echo e($t['printer_model']); ?></div>
                            </td>
                            <!-- Issue Type -->
                            <td>
                                <div class="small fw-semibold text-primary"><?php echo e($t['issue_type']); ?></div>
                                <small class="text-muted text-xs"><?php echo date('M d, Y h:i A', strtotime($t['created_at'])); ?></small>
                            </td>
                            <!-- Message details -->
                            <td class="small text-muted" style="max-width: 250px; white-space: pre-line;"><?php echo e($t['message']); ?></td>
                            <!-- Ticket status selector -->
                            <td>
                                <form action="support-requests.php" method="POST" class="d-flex align-items-center gap-1">
                                    <input type="hidden" name="ticket_id" value="<?php echo $t['id']; ?>">
                                    <select name="status" class="form-select form-select-sm py-1 px-2 w-auto" onchange="this.form.submit()" style="font-size: 0.8rem;">
                                        <option value="New" <?php echo $t['status'] === 'New' ? 'selected' : ''; ?>>New</option>
                                        <option value="In Progress" <?php echo $t['status'] === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="Resolved" <?php echo $t['status'] === 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                                    </select>
                                    <input type="hidden" name="change_status" value="true">
                                </form>
                            </td>
                            <!-- Actions -->
                            <td class="text-end">
                                <a href="support-requests.php?action=delete&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-danger confirm-delete" data-message="Are you sure you want to delete this ticket request?"><i class="fas fa-trash-alt"></i></a>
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
