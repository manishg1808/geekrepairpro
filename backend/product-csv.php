<?php
// backend/product-csv.php

function product_csv_header_key($header) {
    return preg_replace('/[^a-z0-9]+/', '_', strtolower(trim((string)$header)));
}

function product_csv_value($row, $keys, $default = '') {
    foreach ((array)$keys as $key) {
        if (array_key_exists($key, $row) && trim((string)$row[$key]) !== '') {
            return trim((string)$row[$key]);
        }
    }

    return $default;
}

function product_csv_bool($value) {
    $value = strtolower(trim((string)$value));
    return in_array($value, ['1', 'yes', 'true', 'active', 'featured', 'on'], true) ? 1 : 0;
}

function product_csv_import($file_path, $original_name = 'products.csv') {
    global $pdo;

    $summary = [
        'added' => 0,
        'updated' => 0,
        'skipped' => 0,
        'errors' => 0,
        'messages' => [],
    ];

    if (!is_readable($file_path)) {
        $summary['errors']++;
        $summary['messages'][] = 'CSV file could not be read.';
        return $summary;
    }

    $handle = fopen($file_path, 'r');
    if (!$handle) {
        $summary['errors']++;
        $summary['messages'][] = 'CSV file could not be opened.';
        return $summary;
    }

    $headers = fgetcsv($handle);
    if (!$headers) {
        fclose($handle);
        $summary['errors']++;
        $summary['messages'][] = 'CSV file has no header row.';
        return $summary;
    }

    $headers = array_map('product_csv_header_key', $headers);
    $row_number = 1;

    try {
        $pdo->beginTransaction();

        while (($values = fgetcsv($handle)) !== false) {
            $row_number++;
            if (count(array_filter($values, static fn($value) => trim((string)$value) !== '')) === 0) {
                continue;
            }

            $row = [];
            foreach ($headers as $index => $header) {
                $row[$header] = $values[$index] ?? '';
            }

            $name = product_csv_value($row, ['name', 'product_name', 'title']);
            if ($name === '') {
                $summary['skipped']++;
                $summary['messages'][] = "Row $row_number skipped: product name is missing.";
                continue;
            }

            $brand_name = product_csv_value($row, ['brand', 'brand_name'], 'Generic');
            $category_name = product_csv_value($row, ['category', 'category_name'], 'Uncategorized');
            $brand = ensure_brand($brand_name);
            $category = ensure_category($category_name);

            if (!$brand || !$category) {
                $summary['errors']++;
                $summary['messages'][] = "Row $row_number failed: brand/category could not be created.";
                continue;
            }

            $csv_id = (int)product_csv_value($row, ['id', 'product_id'], 0);
            $slug = product_csv_value($row, ['slug'], generate_slug($name));
            $model = product_csv_value($row, ['model', 'sku']);
            $price = (float)product_csv_value($row, ['price', 'selling_price'], 0);
            $old_price_raw = product_csv_value($row, ['old_price', 'regular_price', 'mrp']);
            $old_price = $old_price_raw !== '' ? (float)$old_price_raw : null;
            $stock = max(0, (int)product_csv_value($row, ['stock', 'quantity', 'qty'], 0));
            $status = strtolower(product_csv_value($row, ['status'], 'active')) === 'inactive' ? 'inactive' : 'active';
            $badge = product_csv_value($row, ['badge', 'label']);
            $description = product_csv_value($row, ['description', 'full_description']);
            $short_description = product_csv_value($row, ['short_description', 'short_desc'], mb_strimwidth($description ?: $name, 0, 220, '...'));
            $rating = (float)product_csv_value($row, ['rating'], 5.0);
            $rating = min(5.0, max(1.0, $rating));
            $image_url = product_csv_value($row, ['image_url', 'image', 'product_image']);
            $meta_title = product_csv_value($row, ['meta_title']);
            $meta_description = product_csv_value($row, ['meta_description']);
            $meta_keywords = product_csv_value($row, ['meta_keywords', 'keywords']);
            $featured = product_csv_bool(product_csv_value($row, ['featured']));
            $top_pick = product_csv_bool(product_csv_value($row, ['top_pick', 'top_pick']));
            $is_featured = product_csv_bool(product_csv_value($row, ['is_featured'])) || $featured || $top_pick ? 1 : 0;
            $is_sale = product_csv_bool(product_csv_value($row, ['is_sale'])) || ($old_price !== null && $old_price > $price) ? 1 : 0;
            $is_out_of_stock = product_csv_bool(product_csv_value($row, ['is_out_of_stock'])) || $stock <= 0 || $status !== 'active' ? 1 : 0;
            $is_related = product_csv_bool(product_csv_value($row, ['is_related']));

            if ($price <= 0) {
                $summary['skipped']++;
                $summary['messages'][] = "Row $row_number skipped: price is missing or invalid.";
                continue;
            }

            $existing = null;
            if ($csv_id > 0) {
                $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
                $stmt->execute([$csv_id]);
                $existing = $stmt->fetch();
            }

            if (!$existing) {
                $stmt = $pdo->prepare("SELECT id FROM products WHERE slug = ?");
                $stmt->execute([$slug]);
                $existing = $stmt->fetch();
            }

            if ($existing) {
                $stmt = $pdo->prepare("UPDATE products
                    SET name = ?, slug = ?, model = ?, brand_id = ?, brand = ?, category_id = ?, price = ?, old_price = ?, stock = ?, badge = ?, rating = ?, description = IF(? = '', description, ?), short_description = ?, image_url = IF(? = '', image_url, ?), meta_title = ?, meta_description = ?, meta_keywords = ?, status = ?, top_pick = ?, featured = ?, is_featured = ?, is_sale = ?, is_out_of_stock = ?, is_related = ?
                    WHERE id = ?");
                $stmt->execute([
                    $name, $slug, $model, $brand['id'], $brand['name'], $category['id'], $price, $old_price, $stock, $badge, $rating,
                    $description, $description, $short_description, $image_url, $image_url, $meta_title, $meta_description, $meta_keywords, $status,
                    $top_pick, $featured, $is_featured, $is_sale, $is_out_of_stock, $is_related, $existing['id'],
                ]);
                $summary['updated']++;
            } else {
                $columns = "name, slug, model, brand_id, brand, category_id, price, old_price, stock, badge, rating, description, short_description, image_url, meta_title, meta_description, meta_keywords, status, image_icon, top_pick, featured, is_featured, is_sale, is_out_of_stock, is_related";
                $placeholders = "?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'ri-printer-fill', ?, ?, ?, ?, ?, ?";
                $params = [
                    $name, $slug, $model, $brand['id'], $brand['name'], $category['id'], $price, $old_price, $stock, $badge, $rating,
                    $description, $short_description, $image_url, $meta_title, $meta_description, $meta_keywords, $status,
                    $top_pick, $featured, $is_featured, $is_sale, $is_out_of_stock, $is_related,
                ];

                if ($csv_id > 0) {
                    $columns = 'id, ' . $columns;
                    $placeholders = '?, ' . $placeholders;
                    array_unshift($params, $csv_id);
                }

                $stmt = $pdo->prepare("INSERT INTO products ($columns) VALUES ($placeholders)");
                $stmt->execute($params);
                $summary['added']++;
            }
        }

        fclose($handle);

        if ($summary['added'] === 0 && $summary['updated'] === 0 && $summary['errors'] > 0) {
            $pdo->rollBack();
        } else {
            $history_stmt = $pdo->prepare("INSERT INTO product_import_history (filename, import_mode, added_count, updated_count, skipped_count, error_count, status, message) VALUES (?, 'upsert', ?, ?, ?, ?, ?, ?)");
            $history_stmt->execute([
                basename($original_name),
                $summary['added'],
                $summary['updated'],
                $summary['skipped'],
                $summary['errors'],
                $summary['errors'] > 0 ? 'partial' : 'success',
                implode("\n", array_slice($summary['messages'], 0, 20)),
            ]);

            $pdo->commit();
        }
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if (is_resource($handle)) {
            fclose($handle);
        }
        $summary['errors']++;
        $summary['messages'][] = 'Import failed: ' . $e->getMessage();
    }

    return $summary;
}

function product_csv_export() {
    global $pdo;

    $stmt = $pdo->query("SELECT p.id, p.name, COALESCE(NULLIF(p.brand, ''), b.name, '') as brand, c.name as category, p.price, p.old_price, p.stock, p.status, p.badge, p.description, p.model, p.short_description, p.rating, p.image_url, p.featured, p.top_pick, p.is_featured, p.is_sale, p.is_out_of_stock, p.is_related, p.meta_title, p.meta_description, p.meta_keywords
                          FROM products p
                          LEFT JOIN brands b ON p.brand_id = b.id
                          LEFT JOIN categories c ON p.category_id = c.id
                          ORDER BY p.id DESC");

    return $stmt->fetchAll();
}
