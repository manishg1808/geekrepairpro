<?php
// admin/product-import-export.php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../backend/product-csv.php';

check_admin_auth();

if (isset($_GET['action']) && $_GET['action'] === 'export') {
    $rows = product_csv_export();
    $filename = 'products_export_' . date('Ymd_His') . '.csv';

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'w');
    fputcsv($output, [
        'ID',
        'Name',
        'Brand',
        'Category',
        'Price',
        'Old Price',
        'Stock',
        'Status',
        'Badge',
        'Description',
        'Model',
        'Short Description',
        'Rating',
        'Image URL',
        'Featured',
        'Top Pick',
        'Is Featured',
        'Is Sale',
        'Is Out Of Stock',
        'Is Related',
        'Meta Title',
        'Meta Description',
        'Meta Keywords',
    ]);

    foreach ($rows as $row) {
        fputcsv($output, [
            $row['id'],
            $row['name'],
            $row['brand'],
            $row['category'],
            $row['price'],
            $row['old_price'],
            $row['stock'],
            $row['status'],
            $row['badge'],
            $row['description'],
            $row['model'],
            $row['short_description'],
            $row['rating'],
            $row['image_url'],
            $row['featured'],
            $row['top_pick'],
            $row['is_featured'],
            $row['is_sale'],
            $row['is_out_of_stock'],
            $row['is_related'],
            $row['meta_title'],
            $row['meta_description'],
            $row['meta_keywords'],
        ]);
    }

    fclose($output);
    exit;
}

$import_summary = null;
$error_flag = false;

if (isset($_POST['import_products'])) {
    if (!isset($_FILES['product_csv']) || $_FILES['product_csv']['error'] !== UPLOAD_ERR_OK) {
        $error_flag = "Please choose a valid CSV file to import.";
    } else {
        $file_name = $_FILES['product_csv']['name'];
        $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if ($extension !== 'csv') {
            $error_flag = "Only CSV files are supported. Please export Excel as CSV first.";
        } else {
            $import_summary = product_csv_import($_FILES['product_csv']['tmp_name'], $file_name);
            if (($import_summary['added'] + $import_summary['updated']) > 0) {
                $_SESSION['success_msg'] = "Product import completed: {$import_summary['added']} added, {$import_summary['updated']} updated.";
            }
        }
    }
}

try {
    $history_stmt = $pdo->query("SELECT * FROM product_import_history ORDER BY id DESC LIMIT 10");
    $import_history = $history_stmt->fetchAll();
} catch (PDOException $e) {
    $import_history = [];
}

require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-dark fw-bold">Product Import / Export</h1>
        <p class="text-muted small mb-0">Upload product CSV files or download the current product catalog for Excel editing.</p>
    </div>
    <a href="products.php" class="btn btn-outline-secondary"><i class="fas fa-chevron-left me-2"></i>Products</a>
</div>

<?php if ($error_flag): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo e($error_flag); ?></div>
<?php endif; ?>

<?php if ($import_summary): ?>
    <div class="alert <?php echo $import_summary['errors'] > 0 ? 'alert-warning' : 'alert-success'; ?>">
        <div class="fw-bold mb-1">Import Summary</div>
        <div>
            Added: <?php echo (int)$import_summary['added']; ?>,
            Updated: <?php echo (int)$import_summary['updated']; ?>,
            Skipped: <?php echo (int)$import_summary['skipped']; ?>,
            Errors: <?php echo (int)$import_summary['errors']; ?>
        </div>
        <?php if (!empty($import_summary['messages'])): ?>
            <ul class="mb-0 mt-2 small">
                <?php foreach (array_slice($import_summary['messages'], 0, 8) as $message): ?>
                    <li><?php echo e($message); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="dashboard-card-header bg-white border-bottom py-3">
                <h2 class="h5 fw-bold mb-0">Import Products</h2>
            </div>
            <form action="product-import-export.php" method="POST" enctype="multipart/form-data">
                <div class="dashboard-card-body">
                    <div class="mb-3">
                        <label for="productCsv" class="form-label">CSV File</label>
                        <input type="file" name="product_csv" id="productCsv" class="form-control" accept=".csv,text/csv" required>
                    </div>
                    <div class="bg-light rounded-3 p-3 small text-muted">
                        Required columns: <code>Name</code>, <code>Brand</code>, <code>Category</code>, <code>Price</code>.
                        Supported columns include <code>ID</code>, <code>Old Price</code>, <code>Stock</code>, <code>Status</code>, <code>Badge</code>, <code>Description</code>, <code>Model</code>, SEO fields, and featured flags.
                    </div>
                </div>
                <div class="card-footer bg-white border-top p-3 text-end">
                    <button type="submit" name="import_products" class="btn btn-primary"><i class="fas fa-upload me-2"></i>Import CSV</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="dashboard-card-header bg-white border-bottom py-3">
                <h2 class="h5 fw-bold mb-0">Export Products</h2>
            </div>
            <div class="dashboard-card-body">
                <p class="text-muted small mb-4">Download all current products as a CSV file, edit it in Excel, then import it back here.</p>
                <a href="product-import-export.php?action=export" class="btn btn-success w-100"><i class="fas fa-download me-2"></i>Export Product CSV</a>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="dashboard-card-header bg-white border-bottom py-3">
                <h2 class="h5 fw-bold mb-0">Recent Imports</h2>
            </div>
            <div class="dashboard-card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th>File</th>
                                <th>Added</th>
                                <th>Updated</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($import_history)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-3">No import history yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($import_history as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold small"><?php echo e($item['filename']); ?></div>
                                            <div class="text-muted text-xs"><?php echo e($item['created_at']); ?></div>
                                        </td>
                                        <td><?php echo (int)$item['added_count']; ?></td>
                                        <td><?php echo (int)$item['updated_count']; ?></td>
                                        <td><span class="badge bg-secondary"><?php echo e($item['status']); ?></span></td>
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
