<?php
// admin/categories.php
require_once __DIR__ . '/includes/admin-header.php';

$error_flag = false;
$edit_category = null;

// 1. Process Category Deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    
    try {
        // Check if there are any products attached to this category first
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
        $check_stmt->execute([$del_id]);
        $prod_count = $check_stmt->fetchColumn();
        
        if ($prod_count > 0) {
            $_SESSION['error_msg'] = "Cannot delete category: There are $prod_count products attached to it. Please reassign or delete the products first.";
        } else {
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$del_id]);
            $_SESSION['success_msg'] = "Category deleted successfully.";
        }
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Database error: Could not complete category deletion.";
    }
    
    header('Location: categories.php');
    exit;
}

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_category = $stmt->fetch();
}

// 2. Process Add/Update Category Submission
if (isset($_POST['save_category'])) {
    $category_id = (int)($_POST['category_id'] ?? 0);
    $name = sanitize_input($_POST['name'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $icon = sanitize_input($_POST['icon'] ?? 'ri-printer-line');
    $image_url = sanitize_input($_POST['image_url'] ?? '');
    $color = sanitize_input($_POST['color'] ?? 'navy');
    $active = isset($_POST['active']) ? 1 : 0;
    $slug = generate_slug($name);
    
    if (empty($name)) {
        $error_flag = "Category name is required.";
    } else {
        // Process File Upload if a file was selected
        if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['category_image']['tmp_name'];
            $orig_name = basename($_FILES['category_image']['name']);
            $file_ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));

            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
            if (in_array($file_ext, $allowed_exts, true)) {
                $image_name = time() . '_' . generate_slug(pathinfo($orig_name, PATHINFO_FILENAME)) . '.' . $file_ext;
                $upload_dir = __DIR__ . '/../uploads/categories/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0775, true);
                }
                $upload_dest = $upload_dir . $image_name;

                if (move_uploaded_file($file_tmp, $upload_dest)) {
                    $image_url = 'uploads/categories/' . $image_name;
                } else {
                    $error_flag = "Failed to save uploaded category image.";
                }
            } else {
                $error_flag = "Invalid image file type. Allowed extensions: " . implode(', ', $allowed_exts);
            }
        }

        if (!$error_flag) {
            try {
                // Check for unique slug
                $check_sql = "SELECT COUNT(*) FROM categories WHERE slug = ?";
                $check_params = [$slug];
                if ($category_id > 0) {
                    $check_sql .= " AND id != ?";
                    $check_params[] = $category_id;
                }
                $check_stmt = $pdo->prepare($check_sql);
                $check_stmt->execute($check_params);
                if ($check_stmt->fetchColumn() > 0) {
                    $slug .= '-' . mt_rand(10, 99);
                }

                if ($category_id > 0) {
                    $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, description = ?, icon = ?, image_url = ?, color = ?, active = ? WHERE id = ?");
                    $stmt->execute([$name, $slug, $description, $icon, $image_url, $color, $active, $category_id]);
                    $_SESSION['success_msg'] = "Category '$name' updated successfully.";
                } else {
                    $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description, icon, image_url, color, active) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $slug, $description, $icon, $image_url, $color, $active]);
                    $_SESSION['success_msg'] = "Category '$name' created successfully.";
                }

                header('Location: categories.php');
                exit;
            } catch (PDOException $e) {
                $error_flag = "Database error: Failed to save category record. Info: " . $e->getMessage();
            }
        }
    }
}

// Fetch all categories
$categories = get_all_categories();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-dark fw-bold">Manage Categories</h1>
        <p class="text-muted small mb-0">Organize your printer models by classifying them into custom categories.</p>
    </div>
</div>

<?php if ($error_flag): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo e($error_flag); ?></div>
<?php endif; ?>

<div class="row g-4">
    <!-- A. Left Column: Category List Table -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="dashboard-card-header bg-white border-bottom py-3">
                <h2 class="h5 fw-bold mb-0">Categories List</h2>
            </div>
            
            <div class="dashboard-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th style="width: 60px;">ID</th>
                                <th>Category Name</th>
                                <th>Url Slug</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th class="text-end" style="width: 130px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categories)): ?>
                                <tr><td colspan="6" class="text-center text-muted py-4">No categories added yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td><?php echo $cat['id']; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="category-img-preview" style="width: 40px; height: 40px; flex-shrink: 0; overflow: hidden; border-radius: 6px; border: 1px solid #dee2e6;">
                                                <img src="<?php echo admin_asset_url(get_category_image($cat['image_url'], $cat['name'])); ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="">
                                            </div>
                                            <div>
                                                <strong><?php echo e($cat['name']); ?></strong>
                                                <div class="text-muted small"><?php echo e($cat['color'] ?? ''); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code class="small text-dark"><?php echo e($cat['slug']); ?></code></td>
                                    <td class="text-muted small"><?php echo e(mb_strimwidth($cat['description'], 0, 80, '...')); ?></td>
                                    <td>
                                        <span class="badge <?php echo !isset($cat['active']) || $cat['active'] ? 'bg-success' : 'bg-secondary'; ?>">
                                            <?php echo !isset($cat['active']) || $cat['active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="categories.php?edit=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-primary me-2" aria-label="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="categories.php?action=delete&id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-danger confirm-delete" data-message="Are you sure you want to delete this category? Make sure no products are attached to it." aria-label="Delete"><i class="fas fa-trash-alt"></i></a>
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

    <!-- B. Right Column: Add/Edit Category Form -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 rounded-3">
            <h3 class="h5 fw-bold mb-3 border-bottom pb-2"><?php echo $edit_category ? 'Edit Category' : 'Create New Category'; ?></h3>
            
            <form action="categories.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <input type="hidden" name="category_id" value="<?php echo e($edit_category['id'] ?? 0); ?>">
                <div class="mb-3">
                    <label for="catName" class="form-label">Category Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="catName" class="form-control" placeholder="e.g. Inkjet Printers" value="<?php echo e($edit_category['name'] ?? ''); ?>" required>
                    <div class="invalid-feedback">Category name is required.</div>
                </div>
                
                <div class="mb-3">
                    <label for="catDesc" class="form-label">Description (Optional)</label>
                    <textarea name="description" id="catDesc" rows="4" class="form-control" placeholder="Brief explanation of items in this category..."><?php echo e($edit_category['description'] ?? ''); ?></textarea>
                </div>

                <input type="hidden" name="icon" value="<?php echo e($edit_category['icon'] ?? 'ri-printer-line'); ?>">
                <input type="hidden" name="image_url" value="<?php echo e($edit_category['image_url'] ?? ''); ?>">

                <div class="mb-3">
                    <label for="catImageFile" class="form-label">Upload Category Image</label>
                    <?php if (!empty($edit_category['image_url'])): ?>
                        <div class="mb-2">
                            <img src="<?php echo admin_asset_url($edit_category['image_url']); ?>" alt="Current Image" class="img-thumbnail" style="max-height: 80px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="category_image" id="catImageFile" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label for="catColor" class="form-label">Color Token</label>
                    <input type="text" name="color" id="catColor" class="form-control" value="<?php echo e($edit_category['color'] ?? 'navy'); ?>">
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="active" id="catActive" <?php echo !isset($edit_category['active']) || $edit_category['active'] ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="catActive">Active Category</label>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" name="save_category" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Category</button>
                    <?php if ($edit_category): ?>
                        <a href="categories.php" class="btn btn-outline-secondary">Cancel Edit</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
