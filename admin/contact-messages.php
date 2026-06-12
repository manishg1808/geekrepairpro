<?php
// admin/contact-messages.php
require_once __DIR__ . '/includes/admin-header.php';

// Handle Message Deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$del_id]);
        $_SESSION['success_msg'] = "Contact message deleted successfully.";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Database error: Could not delete contact message.";
    }
    header('Location: contact-messages.php');
    exit;
}

// Fetch all messages
try {
    $msg_stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY id DESC");
    $messages = $msg_stmt->fetchAll();
} catch (PDOException $e) {
    $messages = [];
    $error_msg = "Database query failure: Could not load contact messages.";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-dark fw-bold">Contact Messages Inbox</h1>
        <p class="text-muted small mb-0">Review public messages and bulk procurement inquiries.</p>
    </div>
</div>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_msg; ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="dashboard-card-header bg-white border-bottom py-3">
        <h2 class="h5 fw-bold mb-0">Message Logs</h2>
        <span class="badge bg-secondary text-white"><?php echo count($messages); ?> Messages</span>
    </div>
    
    <div class="dashboard-card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th style="width: 180px;">Sender</th>
                        <th style="width: 150px;">Contact Number</th>
                        <th>Message</th>
                        <th style="width: 150px;">Date Submitted</th>
                        <th class="text-end" style="width: 100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($messages)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Your message inbox is currently empty.</td></tr>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                        <tr>
                            <!-- Sender -->
                            <td>
                                <div class="fw-bold text-dark"><?php echo e($msg['name']); ?></div>
                                <div class="text-muted small"><?php echo e($msg['email']); ?></div>
                            </td>
                            <!-- Phone -->
                            <td><?php echo !empty($msg['phone']) ? e($msg['phone']) : '<span class="text-muted italic">None</span>'; ?></td>
                            <!-- Message details -->
                            <td class="small text-muted" style="max-width: 350px; white-space: pre-line;"><?php echo e($msg['message']); ?></td>
                            <!-- Submitted date -->
                            <td class="small text-muted"><?php echo date('M d, Y h:i A', strtotime($msg['created_at'])); ?></td>
                            <!-- Action -->
                            <td class="text-end">
                                <a href="contact-messages.php?action=delete&id=<?php echo $msg['id']; ?>" class="btn btn-sm btn-outline-danger confirm-delete" data-message="Are you sure you want to delete this message?"><i class="fas fa-trash-alt"></i></a>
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
