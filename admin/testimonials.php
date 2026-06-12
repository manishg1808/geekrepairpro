<?php
// admin/testimonials.php
require_once __DIR__ . '/includes/admin-header.php';

$error_flag = false;

// 1. Process Testimonial Deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->execute([$del_id]);
        $_SESSION['success_msg'] = "Testimonial feedback deleted successfully.";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Database error: Could not delete testimonial.";
    }
    header('Location: testimonials.php');
    exit;
}

// 2. Process Add Testimonial Submission
if (isset($_POST['add_testimonial'])) {
    $name = sanitize_input($_POST['name'] ?? '');
    $role = sanitize_input($_POST['role'] ?? 'Customer');
    $rating = (int)($_POST['rating'] ?? 5);
    $feedback = sanitize_input($_POST['feedback'] ?? '');
    
    if (empty($name) || empty($feedback)) {
        $error_flag = "Both Name and Feedback are required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO testimonials (name, role, rating, feedback) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $role, $rating, $feedback]);
            
            $_SESSION['success_msg'] = "Feedback for '$name' added successfully.";
            header('Location: testimonials.php');
            exit;
        } catch (PDOException $e) {
            $error_flag = "Database error: Failed to log testimonial.";
        }
    }
}

// Fetch all testimonials
try {
    $test_stmt = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC");
    $testimonials = $test_stmt->fetchAll();
} catch (PDOException $e) {
    $testimonials = [];
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-dark fw-bold">Manage Testimonials</h1>
        <p class="text-muted small mb-0">Control the customer feedback quotes displayed on the public home page.</p>
    </div>
</div>

<?php if ($error_flag): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo e($error_flag); ?></div>
<?php endif; ?>

<div class="row g-4">
    <!-- A. Left Column: Testimonial List Table -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="dashboard-card-header bg-white border-bottom py-3">
                <h2 class="h5 fw-bold mb-0">Customer Feedback Quotes</h2>
            </div>
            
            <div class="dashboard-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th>Name & Role</th>
                                <th style="width: 100px;">Rating</th>
                                <th>Feedback Quote</th>
                                <th class="text-end" style="width: 100px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($testimonials)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-4">No reviews logged.</td></tr>
                            <?php else: ?>
                                <?php foreach ($testimonials as $t): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark"><?php echo e($t['name']); ?></div>
                                        <small class="text-muted"><?php echo e($t['role']); ?></small>
                                    </td>
                                    <td class="text-warning">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <i class="<?php echo $i <= $t['rating'] ? 'fas' : 'far'; ?> fa-star small"></i>
                                        <?php endfor; ?>
                                    </td>
                                    <td class="small text-muted" style="max-width: 300px; white-space: pre-line;">"<?php echo e($t['feedback']); ?>"</td>
                                    <td class="text-end">
                                        <a href="testimonials.php?action=delete&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-danger confirm-delete" data-message="Are you sure you want to delete this review quote?"><i class="fas fa-trash-alt"></i></a>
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

    <!-- B. Right Column: Add Testimonial Form -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 rounded-3">
            <h3 class="h5 fw-bold mb-3 border-bottom pb-2">Add New Quote</h3>
            
            <form action="testimonials.php" method="POST" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="revName" class="form-label">Reviewer Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="revName" class="form-control" placeholder="Sarah Jenkins" required>
                    <div class="invalid-feedback">Reviewer name is required.</div>
                </div>
                
                <div class="mb-3">
                    <label for="revRole" class="form-label">Role/Company (Optional)</label>
                    <input type="text" name="role" id="revRole" class="form-control" placeholder="Small Business Owner" value="Customer">
                </div>
                
                <div class="mb-3">
                    <label for="revRating" class="form-label">Rating Stars</label>
                    <select name="rating" id="revRating" class="form-select">
                        <option value="5">5 Stars</option>
                        <option value="4">4 Stars</option>
                        <option value="3">3 Stars</option>
                        <option value="2">2 Stars</option>
                        <option value="1">1 Star</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label for="revFeedback" class="form-label">Feedback Quote <span class="text-danger">*</span></label>
                    <textarea name="feedback" id="revFeedback" rows="4" class="form-control" placeholder="What did they write about your support or delivery?" required></textarea>
                    <div class="invalid-feedback">Quote description is required.</div>
                </div>
                
                <div class="d-grid">
                    <button type="submit" name="add_testimonial" class="btn btn-primary"><i class="fas fa-save me-2"></i>Add Testimonial</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
