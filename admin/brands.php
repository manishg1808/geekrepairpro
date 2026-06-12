<?php
// admin/brands.php
require_once __DIR__ . '/includes/admin-header.php';

$error_flag = false;
$edit_brand = null;

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];

    try {
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE brand_id = ?");
        $check_stmt->execute([$del_id]);
        $prod_count = (int)$check_stmt->fetchColumn();

        if ($prod_count > 0) {
            $_SESSION['error_msg'] = "Cannot delete brand: $prod_count products are attached to it.";
        } else {
            $stmt = $pdo->prepare("DELETE FROM brands WHERE id = ?");
            $stmt->execute([$del_id]);
            $_SESSION['success_msg'] = "Brand deleted successfully.";
        }
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Database error: Could not delete brand.";
    }

    header('Location: brands.php');
    exit;
}

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM brands WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_brand = $stmt->fetch();
}

if (isset($_POST['save_brand'])) {
    $brand_id = (int)($_POST['brand_id'] ?? 0);
    $name = sanitize_input($_POST['name'] ?? '');
    $origin = sanitize_input($_POST['origin'] ?? '');
    $website = sanitize_input($_POST['website'] ?? '');
    $color = sanitize_input($_POST['color'] ?? 'navy');
    $active = isset($_POST['active']) ? 1 : 0;
    $slug = generate_slug($name);

    if ($name === '') {
        $error_flag = "Brand name is required.";
    } else {
        try {
            $check_sql = "SELECT COUNT(*) FROM brands WHERE slug = ?";
            $params = [$slug];
            if ($brand_id > 0) {
                $check_sql .= " AND id != ?";
                $params[] = $brand_id;
            }
            $check_stmt = $pdo->prepare($check_sql);
            $check_stmt->execute($params);
            if ($check_stmt->fetchColumn() > 0) {
                $slug .= '-' . mt_rand(10, 99);
            }

            if ($brand_id > 0) {
                $stmt = $pdo->prepare("UPDATE brands SET name = ?, slug = ?, origin = ?, website = ?, color = ?, active = ? WHERE id = ?");
                $stmt->execute([$name, $slug, $origin, $website, $color, $active, $brand_id]);

                $sync_stmt = $pdo->prepare("UPDATE products SET brand = ? WHERE brand_id = ?");
                $sync_stmt->execute([$name, $brand_id]);
                $_SESSION['success_msg'] = "Brand updated successfully.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO brands (name, slug, origin, website, color, active) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $slug, $origin, $website, $color, $active]);
                $_SESSION['success_msg'] = "Brand created successfully.";
            }

            header('Location: brands.php');
            exit;
        } catch (PDOException $e) {
            $error_flag = "Database error: " . $e->getMessage();
        }
    }
}

$brands = get_all_brands();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-dark fw-bold">Manage Brands</h1>
        <p class="text-muted small mb-0">Create and update printer brands used by products and filters.</p>
    </div>
</div>

<?php if ($error_flag): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo e($error_flag); ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="dashboard-card-header bg-white border-bottom py-3">
                <h2 class="h5 fw-bold mb-0">Brand List</h2>
                <span class="badge bg-secondary text-white"><?php echo count($brands); ?> Brands</span>
            </div>
            <div class="dashboard-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Origin</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($brands)): ?>
                                <tr><td colspan="6" class="text-center text-muted py-4">No brands created yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($brands as $brand): ?>
                                    <tr>
                                        <td><?php echo (int)$brand['id']; ?></td>
                                        <td class="fw-bold text-dark"><?php echo e($brand['name']); ?></td>
                                        <td><code><?php echo e($brand['slug']); ?></code></td>
                                        <td><?php echo e($brand['origin']); ?></td>
                                        <td>
                                            <span class="badge <?php echo !empty($brand['active']) ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo !empty($brand['active']) ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="brands.php?edit=<?php echo (int)$brand['id']; ?>" class="btn btn-sm btn-outline-primary me-2"><i class="fas fa-edit"></i></a>
                                            <a href="brands.php?action=delete&id=<?php echo (int)$brand['id']; ?>" class="btn btn-sm btn-outline-danger confirm-delete" data-message="Delete this brand?"><i class="fas fa-trash-alt"></i></a>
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

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="dashboard-card-header bg-white border-bottom py-3">
                <h2 class="h5 fw-bold mb-0"><?php echo $edit_brand ? 'Edit Brand' : 'Add Brand'; ?></h2>
            </div>
            <form action="brands.php" method="POST" class="needs-validation" novalidate>
                <input type="hidden" name="brand_id" value="<?php echo e($edit_brand['id'] ?? 0); ?>">
                <div class="dashboard-card-body">
                    <div class="mb-3">
                        <label for="brandName" class="form-label">Brand Name</label>
                        <input type="text" name="name" id="brandName" class="form-control" value="<?php echo e($edit_brand['name'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="brandOrigin" class="form-label">Origin</label>
                        <input type="text" name="origin" id="brandOrigin" class="form-control" value="<?php echo e($edit_brand['origin'] ?? ''); ?>" placeholder="USA">
                    </div>
                    <div class="mb-3">
                        <label for="brandWebsite" class="form-label">Website</label>
                        <input type="url" name="website" id="brandWebsite" class="form-control" value="<?php echo e($edit_brand['website'] ?? ''); ?>" placeholder="https://example.com">
                    </div>
                    <div class="mb-3">
                        <label for="brandColor" class="form-label">Color Token</label>
                        <input type="text" name="color" id="brandColor" class="form-control" value="<?php echo e($edit_brand['color'] ?? 'navy'); ?>">
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="active" id="brandActive" <?php echo !isset($edit_brand['active']) || $edit_brand['active'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="brandActive">Active Brand</label>
                    </div>
                </div>
                <div class="card-footer bg-white border-top p-3 text-end">
                    <?php if ($edit_brand): ?>
                        <a href="brands.php" class="btn btn-outline-secondary me-2">Cancel</a>
                    <?php endif; ?>
                    <button type="submit" name="save_brand" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save Brand</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
