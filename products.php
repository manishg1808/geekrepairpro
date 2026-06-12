<?php
// products.php
require_once __DIR__ . '/includes/functions.php';

// Fetch GET parameters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_slug = isset($_GET['category']) ? trim($_GET['category']) : '';
$brand_filter = isset($_GET['brand']) ? trim($_GET['brand']) : '';
$min_price = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (float)$_GET['min_price'] : null;
$max_price = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : null;
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : 'latest';

// Fetch SEO Details
$meta_title = "Shop Printers & Accessories | GeekRepairPro Store";
$meta_desc = "Browse HP, Canon, Epson, and Brother printers. Apply price, category, or brand filters to find high-resolution office lasers and photo inkjet printers.";

require_once __DIR__ . '/includes/header.php';

// 1. Fetch categories for filters
$categories = get_all_categories(true);

// 2. Fetch distinct brands from database dynamically
try {
    $brand_stmt = $pdo->query("SELECT DISTINCT COALESCE(NULLIF(p.brand, ''), b.name) as brand FROM products p LEFT JOIN brands b ON p.brand_id = b.id WHERE COALESCE(NULLIF(p.brand, ''), b.name) IS NOT NULL AND COALESCE(NULLIF(p.brand, ''), b.name) != '' AND (p.status = 'active' OR p.status IS NULL) ORDER BY brand ASC");
    $brands = $brand_stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $brands = ['HP', 'Canon', 'Epson', 'Brother'];
}

// 3. Build WHERE clauses based on active filters
$where = " WHERE (p.status = 'active' OR p.status IS NULL)";
$params = [];

if ($search !== '') {
    $where .= " AND (p.name LIKE ? OR p.model LIKE ? OR COALESCE(NULLIF(p.brand, ''), b.name) LIKE ? OR p.short_description LIKE ?)";
    $like_val = "%$search%";
    $params[] = $like_val;
    $params[] = $like_val;
    $params[] = $like_val;
    $params[] = $like_val;
}

if ($category_slug !== '') {
    $where .= " AND c.slug = ?";
    $params[] = $category_slug;
}

if ($brand_filter !== '') {
    $where .= " AND COALESCE(NULLIF(p.brand, ''), b.name) = ?";
    $params[] = $brand_filter;
}

if ($min_price !== null) {
    $where .= " AND p.price >= ?";
    $params[] = $min_price;
}

if ($max_price !== null) {
    $where .= " AND p.price <= ?";
    $params[] = $max_price;
}

// 4. Pagination Setup
$limit = 9;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);

$total_products = 0;
try {
    $count_sql = "SELECT COUNT(*) FROM products p LEFT JOIN categories c ON p.category_id = c.id LEFT JOIN brands b ON p.brand_id = b.id" . $where;
    $count_stmt = $pdo->prepare($count_sql);
    $count_stmt->execute($params);
    $total_products = (int)$count_stmt->fetchColumn();
} catch (PDOException $e) {
    $total_products = 0;
}

$total_pages = ceil($total_products / $limit);
$page = min($total_pages > 0 ? $total_pages : 1, $page);
$offset = ($page - 1) * $limit;

// 5. Build final query
$sql = "SELECT p.*, c.name as category_name, c.slug as category_slug, COALESCE(NULLIF(p.brand, ''), b.name, '') as brand_name
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN brands b ON p.brand_id = b.id" . $where;

// Sorting logic
if ($sort === 'price_low_high') {
    $sql .= " ORDER BY p.price ASC";
} elseif ($sort === 'price_high_low') {
    $sql .= " ORDER BY p.price DESC";
} else {
    $sql .= " ORDER BY p.id DESC"; // Default: latest
}

// Append LIMIT and OFFSET
$sql .= " LIMIT $limit OFFSET $offset";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
    $db_error = true;
}
?>

<!-- Category Sub-Navigation Bar -->
<div class="category-subnav bg-white border-bottom mb-4 py-2">
    <div class="container d-flex align-items-center gap-2 overflow-x-auto scrollbar-hidden">
        <a href="products.php" class="subnav-link <?php echo $category_slug === '' ? 'active' : ''; ?>">All Products</a>
        <?php foreach ($categories as $cat): ?>
            <a href="products.php?category=<?php echo e($cat['slug']); ?>" class="subnav-link <?php echo $category_slug === $cat['slug'] ? 'active' : ''; ?>">
                <?php echo e($cat['name']); ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>


<!-- Main Catalog Container -->
<section class="pb-5">
    <div class="container">
        <div class="row g-4">
            
            <!-- A. Left Filter Sidebar -->
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm p-4 rounded-3 sticky-lg-top" style="top: 90px; z-index: 10;">
                    <h4 class="h5 fw-bold mb-4 border-bottom pb-2"><i class="fas fa-filter text-primary me-2"></i>Filter Options</h4>
                    
                    <form action="products.php" method="GET">
                        <!-- Search term persistence -->
                        <?php if ($search !== ''): ?>
                            <input type="hidden" name="search" value="<?php echo e($search); ?>">
                        <?php endif; ?>
                        
                        <!-- 1. Categories Filter -->
                        <div class="mb-4">
                            <label class="form-label fw-bold mb-2">Category</label>
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo e($cat['slug']); ?>" <?php echo $category_slug === $cat['slug'] ? 'selected' : ''; ?>>
                                        <?php echo e($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- 2. Brand Filter -->
                        <div class="mb-4">
                            <label class="form-label fw-bold mb-2">Brand</label>
                            <select name="brand" class="form-select" onchange="this.form.submit()">
                                <option value="">All Brands</option>
                                <?php foreach ($brands as $b): ?>
                                    <option value="<?php echo e($b); ?>" <?php echo $brand_filter === $b ? 'selected' : ''; ?>>
                                        <?php echo e($b); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- 3. Price Filter -->
                        <div class="mb-4">
                            <label class="form-label fw-bold mb-2">Price Range</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="min_price" class="form-control py-1 px-2" placeholder="Min" value="<?php echo $min_price !== null ? $min_price : ''; ?>" min="0">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="max_price" class="form-control py-1 px-2" placeholder="Max" value="<?php echo $max_price !== null ? $max_price : ''; ?>" min="0">
                                </div>
                            </div>
                        </div>

                        <!-- 4. Sorting persistence in hidden fields -->
                        <input type="hidden" name="sort" value="<?php echo e($sort); ?>">
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i>Apply Filters</button>
                            <a href="products.php" class="btn btn-outline-secondary">Clear All</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- B. Right Products Catalog -->
            <div class="col-lg-9">
                <!-- Topbar Actions -->
                <div class="card border-0 shadow-sm p-3 mb-4 rounded-3">
                    <div class="row align-items-center g-3">
                        <!-- Search Form -->
                        <div class="col-md-6">
                            <form action="products.php" method="GET" class="d-flex gap-2">
                                <!-- Maintain category, brand, and prices while searching -->
                                <?php if ($category_slug !== ''): ?><input type="hidden" name="category" value="<?php echo e($category_slug); ?>"><?php endif; ?>
                                <?php if ($brand_filter !== ''): ?><input type="hidden" name="brand" value="<?php echo e($brand_filter); ?>"><?php endif; ?>
                                <?php if ($min_price !== null): ?><input type="hidden" name="min_price" value="<?php echo $min_price; ?>"><?php endif; ?>
                                <?php if ($max_price !== null): ?><input type="hidden" name="max_price" value="<?php echo $max_price; ?>"><?php endif; ?>
                                <input type="hidden" name="sort" value="<?php echo e($sort); ?>">

                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Search by model or keywords..." value="<?php echo e($search); ?>">
                                    <button class="btn btn-primary" type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Sort Filter & View Toggle -->
                        <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted small text-nowrap">Sort By:</span>
                                <form action="products.php" method="GET" class="mb-0">
                                    <!-- Maintain search/filters while sorting -->
                                    <?php if ($search !== ''): ?><input type="hidden" name="search" value="<?php echo e($search); ?>"><?php endif; ?>
                                    <?php if ($category_slug !== ''): ?><input type="hidden" name="category" value="<?php echo e($category_slug); ?>"><?php endif; ?>
                                    <?php if ($brand_filter !== ''): ?><input type="hidden" name="brand" value="<?php echo e($brand_filter); ?>"><?php endif; ?>
                                    <?php if ($min_price !== null): ?><input type="hidden" name="min_price" value="<?php echo $min_price; ?>"><?php endif; ?>
                                    <?php if ($max_price !== null): ?><input type="hidden" name="max_price" value="<?php echo $max_price; ?>"><?php endif; ?>
                                    
                                    <select name="sort" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                                        <option value="latest" <?php echo $sort === 'latest' ? 'selected' : ''; ?>>Latest Models</option>
                                        <option value="price_low_high" <?php echo $sort === 'price_low_high' ? 'selected' : ''; ?>>Price: Low to High</option>
                                        <option value="price_high_low" <?php echo $sort === 'price_high_low' ? 'selected' : ''; ?>>Price: High to Low</option>
                                    </select>
                                </form>
                            </div>
                            
                            <!-- Grid / List View Toggle -->
                            <div class="btn-group" role="group" aria-label="Product View Toggle">
                                <button type="button" class="btn btn-outline-secondary py-1 px-2.5" id="grid-view-btn" onclick="setViewMode('grid')" title="Grid View" aria-label="Grid View">
                                    <i class="fas fa-th-large"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary py-1 px-2.5" id="list-view-btn" onclick="setViewMode('list')" title="List View" aria-label="List View">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <?php if (isset($db_error)): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i>Database connection issue. Could not load product catalog.</div>
                <?php elseif (empty($products)): ?>
                    <div class="card border-0 shadow-sm py-5 text-center rounded-3">
                        <div class="py-4">
                            <i class="fas fa-box-open text-muted fs-1 mb-3"></i>
                            <h3 class="h4">No Products Found</h3>
                            <p class="text-muted">We couldn't find any items matching your selected filters or keywords.</p>
                            <a href="products.php" class="btn btn-primary px-4 mt-2">Reset Filters</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row g-4" id="products-wrapper">
                        <?php foreach ($products as $product): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="product-card">
                                <!-- Badges -->
                                <?php if (!empty($product['badge'])): ?>
                                    <span class="custom-badge"><?php echo e($product['badge']); ?></span>
                                <?php endif; ?>
                                <?php if ($product['is_sale']): ?>
                                    <span class="sale-badge">Sale</span>
                                <?php endif; ?>
                                <?php if ($product['is_featured']): ?>
                                    <span class="featured-badge">Hot</span>
                                <?php endif; ?>
                                
                                <div class="product-image-wrap">
                                    <img src="<?php echo get_product_image($product['image_url'], $product['name']); ?>" alt="<?php echo e($product['name']); ?>">
                                </div>
                                
                                <div class="product-details">
                                    <span class="product-brand"><?php echo e(product_brand($product)); ?><?php echo !empty($product['model']) ? ' / ' . e($product['model']) : ''; ?></span>
                                    <h3 class="product-title"><a href="product-details.php?slug=<?php echo e($product['slug']); ?>"><?php echo e($product['name']); ?></a></h3>
                                    
                                    <div class="product-rating">
                                        <?php 
                                        $rating = (float)$product['rating'];
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= $rating) {
                                                echo '<i class="fas fa-star"></i>';
                                            } elseif ($i - 0.5 <= $rating) {
                                                echo '<i class="fas fa-star-half-alt"></i>';
                                            } else {
                                                echo '<i class="far fa-star"></i>';
                                            }
                                        }
                                        ?>
                                        <span class="text-muted ms-1">(<?php echo number_format($rating, 1); ?>)</span>
                                    </div>
                                    
                                    <div class="price-box">
                                        <span class="current-price"><?php echo format_price($product['price']); ?></span>
                                        <?php if ($product['old_price']): ?>
                                            <span class="old-price"><?php echo format_price($product['old_price']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="row g-2 mt-auto">
                                        <div class="col-6">
                                            <a href="product-details.php?slug=<?php echo e($product['slug']); ?>" class="btn btn-outline-secondary w-100 py-2 btn-sm">Details</a>
                                        </div>
                                        <div class="col-6">
                                            <form action="cart.php" method="POST">
                                                <input type="hidden" name="action" value="add">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <input type="hidden" name="qty" value="1">
                                                <button type="submit" class="btn btn-primary w-100 py-2 btn-sm <?php echo $product['is_out_of_stock'] ? 'disabled' : ''; ?>">
                                                    <i class="fas fa-cart-plus me-1"></i><?php echo $product['is_out_of_stock'] ? 'Out' : 'Add'; ?>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination Links -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Product Catalog Pagination" class="mt-5">
                            <ul class="pagination justify-content-center">
                                <!-- Prev Link -->
                                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                    <?php 
                                    $prev_params = $_GET;
                                    $prev_params['page'] = $page - 1;
                                    ?>
                                    <a class="page-link" href="products.php?<?php echo http_build_query($prev_params); ?>" aria-label="Previous">
                                        <span aria-hidden="true">&laquo; Prev</span>
                                    </a>
                                </li>
                                
                                <!-- Page Link Numbers -->
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                        <?php 
                                        $page_params = $_GET;
                                        $page_params['page'] = $i;
                                        ?>
                                        <a class="page-link" href="products.php?<?php echo http_build_query($page_params); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                                
                                <!-- Next Link -->
                                <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                    <?php 
                                    $next_params = $_GET;
                                    $next_params['page'] = $page + 1;
                                    ?>
                                    <a class="page-link" href="products.php?<?php echo http_build_query($next_params); ?>" aria-label="Next">
                                        <span aria-hidden="true">Next &raquo;</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</section>

<script>
function setViewMode(mode) {
    var wrapper = document.getElementById('products-wrapper');
    var gridBtn = document.getElementById('grid-view-btn');
    var listBtn = document.getElementById('list-view-btn');
    
    if (!wrapper) return;
    
    if (mode === 'list') {
        wrapper.classList.remove('view-grid');
        wrapper.classList.add('view-list');
        if (gridBtn) gridBtn.classList.remove('active');
        if (listBtn) listBtn.classList.add('active');
        localStorage.setItem('product_view_mode', 'list');
    } else {
        wrapper.classList.remove('view-list');
        wrapper.classList.add('view-grid');
        if (gridBtn) gridBtn.classList.add('active');
        if (listBtn) listBtn.classList.remove('active');
        localStorage.setItem('product_view_mode', 'grid');
    }
}

// Initialise view mode on page load
document.addEventListener('DOMContentLoaded', function() {
    var savedMode = localStorage.getItem('product_view_mode') || 'grid';
    setViewMode(savedMode);
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
