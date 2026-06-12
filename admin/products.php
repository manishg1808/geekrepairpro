<?php
// admin/products.php
require_once __DIR__ . '/includes/admin-header.php';

// Handle Product Deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    
    try {
        // 1. Fetch current product details to obtain file name
        $stmt = $pdo->prepare("SELECT image_url FROM products WHERE id = ?");
        $stmt->execute([$del_id]);
        $image_name = $stmt->fetchColumn();
        
        // 2. Perform database deletion
        $del_stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $del_stmt->execute([$del_id]);
        
        // 3. Unlink image file if it exists in uploads folder
        if (!empty($image_name)) {
            $file_path = get_product_upload_file_path($image_name);
            if ($file_path && file_exists($file_path)) {
                @unlink($file_path);
            }
        }
        
        $_SESSION['success_msg'] = "Product deleted successfully.";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Database error: Could not delete product. It may be linked to existing order records.";
    }
    
    header('Location: products.php');
    exit;
}

// Fetch all products
try {
    $products_stmt = $pdo->query("SELECT p.*, c.name as category_name, COALESCE(NULLIF(p.brand, ''), b.name, '') as brand_name
                                  FROM products p 
                                  LEFT JOIN categories c ON p.category_id = c.id 
                                  LEFT JOIN brands b ON p.brand_id = b.id
                                  ORDER BY p.id DESC");
    $products = $products_stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
    $error_msg = "Database query failure: Could not load products list.";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-dark fw-bold">Manage Products</h1>
        <p class="text-muted small mb-0">Add, edit, or remove products from the catalog inventory.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="product-import-export.php" class="btn btn-outline-primary"><i class="fas fa-file-import me-2"></i>Import / Export</a>
        <a href="add-product.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add New Product</a>
    </div>
</div>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_msg; ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="dashboard-card-header bg-white border-bottom py-3">
        <h2 class="h5 fw-bold mb-0">Product Inventory</h2>
        <span class="badge bg-secondary text-white"><?php echo count($products); ?> Total Items</span>
    </div>
    
    <div class="dashboard-card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th style="width: 80px;">Thumbnail</th>
                        <th>Product Name</th>
                        <th>Brand / Model</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Badges</th>
                        <th class="text-end" style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr><td colspan="9" class="text-center text-muted py-4">No products found in the catalog.</td></tr>
                    <?php else: ?>
                        <?php foreach ($products as $p): ?>
                        <tr>
                            <!-- Thumbnail -->
                            <td>
                                <div class="rounded border p-1 bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 50px; height: 50px;">
                                    <img src="<?php echo admin_asset_url(get_product_image($p['image_url'], $p['name'])); ?>" alt="product thumbnail" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                                </div>
                            </td>
                            <!-- Title -->
                            <td>
                                <h3 class="h6 fw-bold mb-0 text-dark"><?php echo e($p['name']); ?></h3>
                                <small class="text-muted text-xs"><?php echo e($p['slug']); ?></small>
                            </td>
                            <!-- Brand -->
                            <td>
                                <div class="fw-semibold"><?php echo e(product_brand($p)); ?></div>
                                <small class="text-muted"><?php echo e($p['model'] ?? ''); ?></small>
                            </td>
                            <!-- Category -->
                            <td><?php echo e($p['category_name'] ?? 'Unassigned'); ?></td>
                            <!-- Price -->
                            <td class="fw-bold text-primary"><?php echo format_price($p['price']); ?></td>
                            <td><?php echo (int)($p['stock'] ?? 0); ?></td>
                            <!-- Status -->
                            <td>
                                <?php if (($p['status'] ?? 'active') !== 'active'): ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php elseif ($p['is_out_of_stock']): ?>
                                    <span class="badge bg-danger">Out of Stock</span>
                                <?php else: ?>
                                    <span class="badge bg-success">In Stock</span>
                                <?php endif; ?>
                            </td>
                            <!-- Badges -->
                            <td>
                                <?php if ($p['is_featured']): ?>
                                    <span class="badge bg-info text-dark">Featured</span>
                                <?php endif; ?>
                                <?php if (!empty($p['top_pick'])): ?>
                                    <span class="badge bg-warning text-dark">Top Pick</span>
                                <?php endif; ?>
                                <?php if ($p['is_sale']): ?>
                                    <span class="badge bg-danger">Sale</span>
                                <?php endif; ?>
                                <?php if (!empty($p['badge'])): ?>
                                    <span class="badge bg-secondary"><?php echo e($p['badge']); ?></span>
                                <?php endif; ?>
                            </td>
                            <!-- Action buttons -->
                            <td class="text-end">
                                <a href="edit-product.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary me-2" aria-label="Edit"><i class="fas fa-edit"></i></a>
                                <a href="products.php?action=delete&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger confirm-delete" data-message="Are you sure you want to delete this product? All image files will be unlinked." aria-label="Delete"><i class="fas fa-trash-alt"></i></a>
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
