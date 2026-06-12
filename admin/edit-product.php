<?php
// admin/edit-product.php
require_once __DIR__ . '/includes/admin-header.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header('Location: products.php');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
} catch (PDOException $e) {
    $product = null;
}

if (!$product) {
    header('Location: products.php');
    exit;
}

$categories = get_all_categories();
$brands = get_all_brands(true);
$specs = parse_product_specifications($product['specifications'] ?? '');
$error_flag = false;

if (isset($_POST['edit_product'])) {
    $name = sanitize_input($_POST['name'] ?? '');
    $model = sanitize_input($_POST['model'] ?? '');
    $brand_id = (int)($_POST['brand_id'] ?? 0);
    $new_brand = sanitize_input($_POST['new_brand'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);
    $old_price = $_POST['old_price'] !== '' ? (float)$_POST['old_price'] : null;
    $stock = max(0, (int)($_POST['stock'] ?? 0));
    $badge = sanitize_input($_POST['badge'] ?? '');
    $rating = $_POST['rating'] !== '' ? (float)$_POST['rating'] : 5.0;
    $status = sanitize_input($_POST['status'] ?? 'active');
    $image_icon = sanitize_input($_POST['image_icon'] ?? 'ri-printer-fill');
    $top_pick = isset($_POST['top_pick']) ? 1 : 0;
    $featured = isset($_POST['featured']) ? 1 : 0;
    $is_featured = isset($_POST['is_featured']) || $featured || $top_pick ? 1 : 0;
    $is_sale = isset($_POST['is_sale']) || ($old_price !== null && $old_price > $price) ? 1 : 0;
    $is_out_of_stock = isset($_POST['is_out_of_stock']) || $stock <= 0 || $status !== 'active' ? 1 : 0;
    $is_related = isset($_POST['is_related']) ? 1 : 0;
    $short_desc = sanitize_input($_POST['short_description'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    
    $meta_title = sanitize_input($_POST['meta_title'] ?? '');
    $meta_description = sanitize_input($_POST['meta_description'] ?? '');
    $meta_keywords = sanitize_input($_POST['meta_keywords'] ?? '');

    $brand = null;
    if ($new_brand !== '') {
        $brand = ensure_brand($new_brand);
    } elseif ($brand_id > 0) {
        $brand_stmt = $pdo->prepare("SELECT * FROM brands WHERE id = ?");
        $brand_stmt->execute([$brand_id]);
        $brand = $brand_stmt->fetch();
    }

    $brand_name = $brand['name'] ?? '';
    $brand_id = (int)($brand['id'] ?? 0);

    $spec_keys = (array)($_POST['spec_key'] ?? []);
    $spec_values = (array)($_POST['spec_value'] ?? []);
    $specs_array = [];

    for ($i = 0; $i < count($spec_keys); $i++) {
        $key = trim(strip_tags($spec_keys[$i]));
        $val = trim(strip_tags($spec_values[$i]));
        if ($key !== '' && $val !== '') {
            $specs_array[$key] = $val;
        }
    }
    $specs_json = json_encode($specs_array);

    $slug = $product['slug'];
    if ($product['name'] !== $name) {
        $slug = generate_slug($name);
    }

    if ($name === '' || $brand_name === '' || $category_id <= 0 || $price <= 0) {
        $error_flag = "Please fill in product name, brand, category, and valid price.";
    } else {
        $image_path = $product['image_url'];

        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['product_image']['tmp_name'];
            $orig_name = basename($_FILES['product_image']['name']);
            $file_ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));

            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($file_ext, $allowed_exts, true)) {
                $image_name = time() . '_' . generate_slug(pathinfo($orig_name, PATHINFO_FILENAME)) . '.' . $file_ext;
                $upload_dir = __DIR__ . '/../uploads/products/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0775, true);
                }
                $upload_dest = $upload_dir . $image_name;

                if (move_uploaded_file($file_tmp, $upload_dest)) {
                    $old_file_path = get_product_upload_file_path($product['image_url']);
                    if ($old_file_path && file_exists($old_file_path)) {
                        @unlink($old_file_path);
                    }
                    $image_path = 'uploads/products/' . $image_name;
                } else {
                    $error_flag = "Failed to save uploaded image.";
                }
            } else {
                $error_flag = "Invalid image file type. Allowed extensions: " . implode(', ', $allowed_exts);
            }
        }

        if (!$error_flag) {
            try {
                if ($slug !== $product['slug']) {
                    $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE slug = ? AND id != ?");
                    $check_stmt->execute([$slug, $product_id]);
                    if ($check_stmt->fetchColumn() > 0) {
                        $slug .= '-' . mt_rand(100, 999);
                    }
                }

                $update_sql = "UPDATE products
                    SET name = ?, slug = ?, model = ?, brand_id = ?, brand = ?, category_id = ?, price = ?, old_price = ?, stock = ?, badge = ?, rating = ?, image_url = ?, short_description = ?, description = ?, specifications = ?, meta_title = ?, meta_description = ?, meta_keywords = ?, status = ?, image_icon = ?, top_pick = ?, featured = ?, is_featured = ?, is_sale = ?, is_out_of_stock = ?, is_related = ?
                    WHERE id = ?";

                $stmt = $pdo->prepare($update_sql);
                $stmt->execute([
                    $name,
                    $slug,
                    $model,
                    $brand_id,
                    $brand_name,
                    $category_id,
                    $price,
                    $old_price,
                    $stock,
                    $badge,
                    $rating,
                    $image_path,
                    $short_desc,
                    $description,
                    $specs_json,
                    $meta_title,
                    $meta_description,
                    $meta_keywords,
                    $status,
                    $image_icon,
                    $top_pick,
                    $featured,
                    $is_featured,
                    $is_sale,
                    $is_out_of_stock,
                    $is_related,
                    $product_id,
                ]);

                $_SESSION['success_msg'] = "Product updated successfully.";
                header('Location: products.php');
                exit;
            } catch (PDOException $e) {
                $error_flag = "Database update error: " . $e->getMessage();
            }
        }
    }
}

$selected_brand_id = (int)($product['brand_id'] ?? 0);
?>

<div class="mb-4">
    <a href="products.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-chevron-left me-2"></i>Back to Products</a>
    <h1 class="h3 mt-2 text-dark fw-bold">Edit Product: <?php echo e($product['name']); ?></h1>
</div>

<?php if ($error_flag): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo e($error_flag); ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-3">
    <form action="edit-product.php?id=<?php echo $product_id; ?>" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="dashboard-card-body">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="prodName" class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="prodName" class="form-control" value="<?php echo e($product['name']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="prodModel" class="form-label">Model</label>
                            <input type="text" name="model" id="prodModel" class="form-control" value="<?php echo e($product['model'] ?? ''); ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="prodBrand" class="form-label">Brand <span class="text-danger">*</span></label>
                            <select name="brand_id" id="prodBrand" class="form-select">
                                <option value="">Choose Brand</option>
                                <?php foreach ($brands as $brand): ?>
                                    <option value="<?php echo (int)$brand['id']; ?>" <?php echo $selected_brand_id === (int)$brand['id'] ? 'selected' : ''; ?>>
                                        <?php echo e($brand['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="newBrand" class="form-label">New Brand</label>
                            <input type="text" name="new_brand" id="newBrand" class="form-control" placeholder="Use only if brand is not listed">
                        </div>

                        <div class="col-md-6">
                            <label for="prodCategory" class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="prodCategory" class="form-select" required>
                                <option value="">Choose Category</option>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?php echo (int)$c['id']; ?>" <?php echo (int)$product['category_id'] === (int)$c['id'] ? 'selected' : ''; ?>>
                                        <?php echo e($c['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="prodStatus" class="form-label">Status</label>
                            <select name="status" id="prodStatus" class="form-select">
                                <option value="active" <?php echo ($product['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo ($product['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="prodStock" class="form-label">Stock</label>
                            <input type="number" name="stock" id="prodStock" class="form-control" min="0" value="<?php echo e($product['stock'] ?? 0); ?>">
                        </div>

                        <div class="col-md-4">
                            <label for="prodPrice" class="form-label">Selling Price ($) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="prodPrice" class="form-control" step="0.01" min="0.01" value="<?php echo e($product['price']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="prodOldPrice" class="form-label">Old Price ($)</label>
                            <input type="number" name="old_price" id="prodOldPrice" class="form-control" step="0.01" min="0.01" value="<?php echo e($product['old_price']); ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="prodRating" class="form-label">Rating</label>
                            <input type="number" name="rating" id="prodRating" class="form-control" step="0.1" min="1.0" max="5.0" value="<?php echo e($product['rating']); ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="prodBadge" class="form-label">Badge Text</label>
                            <input type="text" name="badge" id="prodBadge" class="form-control" value="<?php echo e($product['badge'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="prodIcon" class="form-label">Icon Class</label>
                            <input type="text" name="image_icon" id="prodIcon" class="form-control" value="<?php echo e($product['image_icon'] ?? 'ri-printer-fill'); ?>">
                        </div>

                        <div class="col-12">
                            <label for="prodShortDesc" class="form-label">Short Description <span class="text-danger">*</span></label>
                            <textarea name="short_description" id="prodShortDesc" rows="3" class="form-control" required><?php echo e($product['short_description']); ?></textarea>
                        </div>
                        <div class="col-12">
                            <label for="prodDescription" class="form-label">Full Description</label>
                            <textarea name="description" id="prodDescription" rows="5" class="form-control" placeholder="Detailed product overview, setup details, warranty notes, or bundle information..."><?php echo e($product['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="col-12">
                            <h3 class="h6 fw-bold mt-3 mb-2">SEO Fields</h3>
                        </div>
                        <div class="col-md-6">
                            <label for="metaTitle" class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" id="metaTitle" class="form-control" value="<?php echo e($product['meta_title'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="metaKeywords" class="form-label">Meta Keywords</label>
                            <input type="text" name="meta_keywords" id="metaKeywords" class="form-control" value="<?php echo e($product['meta_keywords'] ?? ''); ?>">
                        </div>
                        <div class="col-12">
                            <label for="metaDesc" class="form-label">Meta Description</label>
                            <textarea name="meta_description" id="metaDesc" rows="2" class="form-control"><?php echo e($product['meta_description'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card p-3 bg-light border-0 mb-4 rounded-3">
                        <h4 class="h6 fw-bold mb-3">Product Visibility</h4>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="featured" id="chkFeaturedRaw" <?php echo !empty($product['featured']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="chkFeaturedRaw">Featured</label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="top_pick" id="chkTopPick" <?php echo !empty($product['top_pick']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="chkTopPick">Top Pick</label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="chkFeatured" <?php echo !empty($product['is_featured']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="chkFeatured">Show on Homepage</label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_sale" id="chkSale" <?php echo !empty($product['is_sale']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="chkSale">Sale Badge</label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_related" id="chkRelated" <?php echo !empty($product['is_related']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="chkRelated">Related Product</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_out_of_stock" id="chkOut" <?php echo !empty($product['is_out_of_stock']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="chkOut">Force Out of Stock</label>
                        </div>
                    </div>

                    <div class="card p-3 bg-light border-0 mb-4 rounded-3">
                        <h4 class="h6 fw-bold mb-3">Product Image</h4>
                        <input type="file" name="product_image" id="product-image-input" class="form-control" accept="image/*">
                        <div id="product-image-preview" class="img-preview mx-auto">
                            <?php if (!empty($product['image_url'])): ?>
                                <img src="<?php echo admin_asset_url(get_product_image($product['image_url'], $product['name'])); ?>" alt="Product Image preview">
                            <?php else: ?>
                                <span class="text-muted small">No Image Chosen</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card p-3 bg-light border-0 rounded-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="h6 fw-bold mb-0">Specifications</h4>
                            <button type="button" id="add-spec-btn" class="btn btn-xs btn-primary py-0 px-2 small"><i class="fas fa-plus me-1"></i>Add Row</button>
                        </div>
                        <div id="specs-container">
                            <?php if (is_array($specs) && !empty($specs)): ?>
                                <?php foreach ($specs as $key => $val): ?>
                                    <div class="row g-2 mb-2 spec-row">
                                        <div class="col-5">
                                            <input type="text" name="spec_key[]" class="form-control py-1 px-2" placeholder="Key" value="<?php echo e($key); ?>">
                                        </div>
                                        <div class="col-6">
                                            <input type="text" name="spec_value[]" class="form-control py-1 px-2" placeholder="Value" value="<?php echo e($val); ?>">
                                        </div>
                                        <div class="col-1 text-end">
                                            <button type="button" class="btn btn-outline-danger remove-spec-row py-1 px-2"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="row g-2 mb-2 spec-row">
                                    <div class="col-5">
                                        <input type="text" name="spec_key[]" class="form-control py-1 px-2" placeholder="Print Speed">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="spec_value[]" class="form-control py-1 px-2" placeholder="25 ppm">
                                    </div>
                                    <div class="col-1 text-end">
                                        <button type="button" class="btn btn-outline-danger remove-spec-row py-1 px-2"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer bg-white border-top p-3 text-end">
            <button type="submit" name="edit_product" class="btn btn-primary px-5"><i class="fas fa-save me-2"></i>Update Product</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
