<?php
// includes/functions.php

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include DB if not already included
require_once __DIR__ . '/db.php';

/**
 * Sanitize inputs for database inserts/updates
 */
function sanitize_input($data) {
    if (is_array($data)) {
        return array_map('sanitize_input', $data);
    }
    return trim(strip_tags($data));
}

/**
 * Escape output for HTML output safety (prevent XSS)
 */
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF Token
 */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Guard page from non-logged in admin users
 */
function check_admin_auth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: index.php');
        exit;
    }
}

/**
 * Get Site Settings dynamically from database
 */
function get_site_setting($key, $default = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        return $row ? $row['setting_value'] : $default;
    } catch (PDOException $e) {
        return $default;
    }
}

/**
 * Set Site Setting dynamically
 */
function set_site_setting($key, $value) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->execute([$key, $value, $value]);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Get all categories
 */
function get_all_categories($active_only = false) {
    global $pdo;
    try {
        $sql = "SELECT * FROM categories";
        if ($active_only) {
            $sql .= " WHERE active = 1";
        }
        $sql .= " ORDER BY name ASC";

        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get all active/inactive brands from the imported backend schema.
 */
function get_all_brands($active_only = false) {
    global $pdo;
    try {
        $sql = "SELECT * FROM brands";
        if ($active_only) {
            $sql .= " WHERE active = 1";
        }
        $sql .= " ORDER BY name ASC";

        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Create a brand if it does not exist and return its row.
 */
function ensure_brand($brand_name) {
    global $pdo;

    $brand_name = sanitize_input($brand_name);
    if ($brand_name === '') {
        return null;
    }

    $slug = generate_slug($brand_name);

    try {
        $stmt = $pdo->prepare("SELECT * FROM brands WHERE slug = ? OR name = ? LIMIT 1");
        $stmt->execute([$slug, $brand_name]);
        $brand = $stmt->fetch();
        if ($brand) {
            return $brand;
        }

        $stmt = $pdo->prepare("INSERT INTO brands (name, slug, active) VALUES (?, ?, 1)");
        $stmt->execute([$brand_name, $slug]);

        return [
            'id' => $pdo->lastInsertId(),
            'name' => $brand_name,
            'slug' => $slug,
            'active' => 1,
        ];
    } catch (PDOException $e) {
        return null;
    }
}

/**
 * Create a category if it does not exist and return its row.
 */
function ensure_category($category_name) {
    global $pdo;

    $category_name = sanitize_input($category_name);
    if ($category_name === '') {
        return null;
    }

    $slug = generate_slug($category_name);

    try {
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ? OR name = ? LIMIT 1");
        $stmt->execute([$slug, $category_name]);
        $category = $stmt->fetch();
        if ($category) {
            return $category;
        }

        $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description, active) VALUES (?, ?, ?, 1)");
        $stmt->execute([$category_name, $slug, $category_name . ' products with expert setup support.']);

        return [
            'id' => $pdo->lastInsertId(),
            'name' => $category_name,
            'slug' => $slug,
            'active' => 1,
        ];
    } catch (PDOException $e) {
        return null;
    }
}

/**
 * Resolve the display brand from joined brand data or compatibility column.
 */
function product_brand($product) {
    return $product['brand_name'] ?? $product['brand'] ?? '';
}

/**
 * Format currency
 */
function format_price($price) {
    return '$' . number_format((float)$price, 2);
}

/**
 * Generate a friendly URL slug
 */
function generate_slug($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    if (empty($text)) {
        return 'n-a';
    }
    return $text;
}

/**
 * Parse product specifications saved as JSON or plain key/value lines.
 */
function parse_product_specifications($specifications) {
    $specifications = trim((string)$specifications);
    if ($specifications === '') {
        return [];
    }

    $decoded = json_decode($specifications, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        return $decoded;
    }

    $specs = [];
    $lines = preg_split('/\r\n|\r|\n/', $specifications);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }

        if (preg_match('/^([^:\t]+)\s*[:\t]\s*(.+)$/', $line, $matches)) {
            $key = trim($matches[1]);
            $value = trim($matches[2]);
            if ($key !== '' && $value !== '') {
                $specs[$key] = $value;
            }
            continue;
        }

        $specs['Detail ' . (count($specs) + 1)] = $line;
    }

    return $specs;
}

/* ----------------------------------------------------
   Cart Helper Functions
---------------------------------------------------- */

/**
 * Add product to cart session
 */
function add_to_cart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $product_id = (int)$product_id;
    $quantity = (int)$quantity;
    if ($quantity <= 0) return;

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

/**
 * Update product quantity in cart
 */
function update_cart_quantity($product_id, $quantity) {
    if (!isset($_SESSION['cart'])) {
        return;
    }
    
    $product_id = (int)$product_id;
    $quantity = (int)$quantity;
    
    if ($quantity <= 0) {
        remove_from_cart($product_id);
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

/**
 * Remove product from cart
 */
function remove_from_cart($product_id) {
    $product_id = (int)$product_id;
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

/**
 * Get total number of unique items or sum of quantities
 */
function get_cart_count() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }
    return array_sum($_SESSION['cart']);
}

/**
 * Clear the cart
 */
function clear_cart() {
    $_SESSION['cart'] = [];
}

/**
 * Fetch detailed cart items with database prices and attributes
 */
function get_cart_details() {
    global $pdo;
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return [];
    }

    $product_ids = array_keys($_SESSION['cart']);
    if (empty($product_ids)) return [];

    // Create placeholder for prepared statement
    $in = str_repeat('?,', count($product_ids) - 1) . '?';
    
    try {
        $stmt = $pdo->prepare("SELECT p.*, COALESCE(NULLIF(p.brand, ''), b.name, '') as brand_name FROM products p LEFT JOIN brands b ON p.brand_id = b.id WHERE p.id IN ($in)");
        $stmt->execute($product_ids);
        $products = $stmt->fetchAll();

        $cart_items = [];
        foreach ($products as $product) {
            $qty = $_SESSION['cart'][$product['id']];
            $subtotal = $product['price'] * $qty;
            
            $cart_items[] = array_merge($product, [
                'quantity' => $qty,
                'subtotal' => $subtotal
            ]);
        }
        return $cart_items;
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Calculate total cart amount
 */
function get_cart_total() {
    $items = get_cart_details();
    $total = 0.00;
    foreach ($items as $item) {
        $total += $item['subtotal'];
    }
    return $total;
}

/**
 * Get product image URL with dynamic SVG fallback if file is missing
 */
function get_product_image($image_name, $product_name = 'Printer') {
    // Check uploads directory first
    if (!empty($image_name)) {
        if (preg_match('/^(https?:)?\/\//i', $image_name) || strpos($image_name, 'data:') === 0) {
            return $image_name;
        }

        $normalized_name = str_replace('\\', '/', ltrim($image_name, '/'));
        if (strpos($normalized_name, '/') !== false) {
            $relative_path = $normalized_name;
            if (file_exists(__DIR__ . '/../' . $relative_path)) {
                return $relative_path;
            }
        }

        $upload_path = 'uploads/products/' . $image_name;
        if (file_exists(__DIR__ . '/../' . $upload_path)) {
            return $upload_path;
        }
        $assets_path = 'assets/images/products/' . $image_name;
        if (file_exists(__DIR__ . '/../' . $assets_path)) {
            return $assets_path;
        }
    }
    
    // Generate inline SVG placeholder representing a modern printer
    $bg_color = '#F8FAFC';
    $primary_color = '#2563EB';
    $body_color = '#0F172A';
    $paper_color = '#FFFFFF';
    
    // Clean name for display inside the placeholder
    $display_name = htmlspecialchars(mb_strimwidth($product_name, 0, 28, '...'));
    
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 200" width="100%" height="100%">
        <rect width="100%" height="100%" fill="' . $bg_color . '" rx="10"/>
        <!-- Paper feed -->
        <rect x="100" y="30" width="100" height="40" rx="3" fill="#E2E8F0"/>
        <line x1="110" y1="45" x2="190" y2="45" stroke="#CBD5E1" stroke-width="2"/>
        <line x1="110" y1="55" x2="170" y2="55" stroke="#CBD5E1" stroke-width="2"/>
        <!-- Printer Body -->
        <rect x="50" y="70" width="200" height="80" rx="8" fill="' . $body_color . '"/>
        <!-- Control Panel -->
        <rect x="70" y="90" width="40" height="15" rx="2" fill="' . $primary_color . '"/>
        <circle cx="125" cy="97" r="4" fill="#EF4444"/>
        <circle cx="140" cy="97" r="4" fill="#10B981"/>
        <circle cx="155" cy="97" r="4" fill="#F59E0B"/>
        <!-- Paper tray exit -->
        <path d="M 80,120 H 220 V 150 H 80 Z" fill="#1E293B"/>
        <rect x="90" y="125" width="120" height="30" rx="3" fill="' . $paper_color . '"/>
        <!-- Paper print lines -->
        <line x1="105" y1="135" x2="195" y2="135" stroke="#94A3B8" stroke-width="1.5"/>
        <line x1="105" y1="145" x2="175" y2="145" stroke="#94A3B8" stroke-width="1.5"/>
        <!-- Text details -->
        <text x="150" y="180" font-family="System-UI, -apple-system, sans-serif" font-size="11" font-weight="600" fill="#64748B" text-anchor="middle">' . $display_name . '</text>
    </svg>';
    
    return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
}

/**
 * Prefix a relative image URL for admin pages without corrupting data/remote URLs.
 */
function admin_asset_url($url) {
    if (preg_match('/^(data:|https?:\/\/|\/\/)/i', $url)) {
        return $url;
    }

    return '../' . ltrim($url, '/');
}

/**
 * Resolve product upload image path for safe unlink operations.
 */
function get_product_upload_file_path($image_name) {
    if (empty($image_name) || preg_match('/^(data:|https?:\/\/|\/\/)/i', $image_name)) {
        return null;
    }

    $normalized_name = str_replace('\\', '/', ltrim($image_name, '/'));
    if (strpos($normalized_name, 'uploads/products/') === 0) {
        return __DIR__ . '/../' . $normalized_name;
    }

    if (strpos($normalized_name, '/') === false) {
        return __DIR__ . '/../uploads/products/' . $normalized_name;
    }

    return null;
}

/**
 * Get all mock products statically for database bypass rendering
 */
function get_static_products() {
    return [
        [
            'id' => 1,
            'name' => 'EcoTank Pro ET-5850 Supertank Printer',
            'slug' => 'ecotank-pro-et-5850-supertank-printer',
            'brand' => 'Epson',
            'category_id' => 2,
            'category_name' => 'Office Printers',
            'category_slug' => 'office-printers',
            'price' => 849.99,
            'old_price' => 899.99,
            'rating' => 4.8,
            'image_url' => 'epson-et5850.png',
            'short_description' => 'Heavy-duty cartridge-free printing for business offices. Includes dynamic duplex printing, scanning, and high capacity paper trays.',
            'description' => 'The EcoTank Pro ET-5850 wireless all-in-one offers fast Cartridge-Free Printing with easy-to-fill supersized ink tanks. You can save up to 80 percent on ink with low-cost replacement bottles. Featuring high-speed print rates and auto two-sided scanning, it is perfect for demanding office environments.',
            'specifications' => '{"Print Speed":"25 ppm (Black/Color)","Functions":"Print, Copy, Scan, Fax","Connectivity":"USB, Ethernet, Wi-Fi","Paper Capacity":"500 sheets","Resolution":"4800 x 1200 dpi"}',
            'is_featured' => 1,
            'is_sale' => 1,
            'is_out_of_stock' => 0
        ],
        [
            'id' => 2,
            'name' => 'LaserJet Pro MFP M428fdw Wireless Mono',
            'slug' => 'laserjet-pro-mfp-m428fdw-wireless-mono',
            'brand' => 'HP',
            'category_id' => 4,
            'category_name' => 'Laser Printers',
            'category_slug' => 'laser-printers',
            'price' => 429.00,
            'old_price' => 479.99,
            'rating' => 4.7,
            'image_url' => 'hp-m428fdw.png',
            'short_description' => 'Reliable monochrome laser printer with robust scanning and advanced security features built for business efficiency.',
            'description' => 'The HP LaserJet Pro MFP M428fdw is designed to let you focus your time where it is most effective-growing your business and staying ahead of the competition. It features exceptional print speed, wireless capabilities, and dual-band Wi-Fi connection, along with HP Wolf Pro Security.',
            'specifications' => '{"Print Speed":"40 ppm (Black)","Functions":"Print, Copy, Scan, Fax","Connectivity":"USB, Ethernet, Wi-Fi","Paper Capacity":"350 sheets","Resolution":"1200 x 1200 dpi"}',
            'is_featured' => 1,
            'is_sale' => 0,
            'is_out_of_stock' => 0
        ],
        [
            'id' => 3,
            'name' => 'PIXMA TR8620a All-in-One Inkjet Printer',
            'slug' => 'pixma-tr8620a-all-in-one-inkjet-printer',
            'brand' => 'Canon',
            'category_id' => 1,
            'category_name' => 'Home Printers',
            'category_slug' => 'home-printers',
            'price' => 179.99,
            'old_price' => 199.99,
            'rating' => 4.5,
            'image_url' => 'canon-tr8620a.png',
            'short_description' => 'Perfect home office printer featuring a 4.3" LCD touchscreen, auto document feeder, and photo printing.',
            'description' => 'When you need a home office printer that can handle all your work needs from photos, reports, and contracts to tickets and family files, the PIXMA TR8620a has you covered. It includes 5 individual inks, duplex printing, and mobile support.',
            'specifications' => '{"Print Speed":"15 ipm (Black), 10 ipm (Color)","Functions":"Print, Copy, Scan, Fax","Connectivity":"USB, Wi-Fi, Bluetooth","Paper Capacity":"100 sheets","Resolution":"4800 x 1200 dpi"}',
            'is_featured' => 0,
            'is_sale' => 1,
            'is_out_of_stock' => 0
        ],
        [
            'id' => 4,
            'name' => 'MFC-L2750DW Compact Monochrome Laser All-in-One',
            'slug' => 'mfc-l2750dw-compact-monochrome-laser-all-in-one',
            'brand' => 'Brother',
            'category_id' => 4,
            'category_name' => 'Laser Printers',
            'category_slug' => 'laser-printers',
            'price' => 249.99,
            'old_price' => null,
            'rating' => 4.6,
            'image_url' => 'brother-l2750dw.png',
            'short_description' => 'Compact monochrome laser all-in-one with print, copy, scan, and fax capabilities, featuring NFC and wireless connectivity.',
            'description' => 'The Brother MFC-L2750DW is a reliable choice for the busy home or small office. It features print speeds of up to 36 pages per minute, single-pass duplex copying and scanning, and cloud connectivity through a 2.7-inch color touchscreen.',
            'specifications' => '{"Print Speed":"36 ppm (Black)","Functions":"Print, Copy, Scan, Fax","Connectivity":"USB, Ethernet, Wi-Fi, NFC","Paper Capacity":"250 sheets","Resolution":"2400 x 600 dpi"}',
            'is_featured' => 1,
            'is_sale' => 0,
            'is_out_of_stock' => 0
        ],
        [
            'id' => 5,
            'name' => 'ImageFORMULA DR-C225 II Document Scanner',
            'slug' => 'imageformula-dr-c225-ii-document-scanner',
            'brand' => 'Canon',
            'category_id' => 5,
            'category_name' => 'Scanners',
            'category_slug' => 'scanners',
            'price' => 299.00,
            'old_price' => 329.00,
            'rating' => 4.4,
            'image_url' => 'canon-c225.png',
            'short_description' => 'Sleek, space-saving desktop scanner designed for high-resolution, quick duplex document capture.',
            'description' => 'The Canon imageFORMULA DR-C225 II document scanner features a unique vertical layout that saves workspace. Perfect for general office scanning, small business registers, and digital archiving.',
            'specifications' => '{"Scan Speed":"25 ppm / 50 ipm","Functions":"Color/Grayscale Duplex Scan","Connectivity":"USB 2.0","Paper Capacity":"30 sheets ADF","Resolution":"600 dpi"}',
            'is_featured' => 0,
            'is_sale' => 0,
            'is_out_of_stock' => 0
        ],
        [
            'id' => 6,
            'name' => 'Genuine High Capacity Black Ink Bottle',
            'slug' => 'genuine-high-capacity-black-ink-bottle',
            'brand' => 'Epson',
            'category_id' => 6,
            'category_name' => 'Accessories',
            'category_slug' => 'accessories',
            'price' => 24.99,
            'old_price' => 29.99,
            'rating' => 4.9,
            'image_url' => 'epson-black-ink.png',
            'short_description' => 'Genuine replacement black ink bottle designed to deliver long-lasting, smudge-resistant printing output.',
            'description' => 'High capacity black ink bottle compatible with EcoTank series. Yields up to 6,000 pages of sharp, clean prints with high efficiency.',
            'specifications' => '{"Yield":"6,000 pages","Ink Type":"Pigment Black","Volume":"127 ml","Compatibility":"EcoTank ET-5800/ET-5850"}',
            'is_featured' => 0,
            'is_sale' => 1,
            'is_out_of_stock' => 0
        ]
    ];
}

/**
 * Get category image URL with dynamic SVG fallback if file is missing
 */
function get_category_image($image_name, $category_name = 'Category') {
    if (!empty($image_name)) {
        if (preg_match('/^(https?:)?\/\//i', $image_name) || strpos($image_name, 'data:') === 0) {
            return $image_name;
        }

        $normalized_name = str_replace('\\', '/', ltrim($image_name, '/'));
        if (strpos($normalized_name, '/') !== false) {
            if (file_exists(__DIR__ . '/../' . $normalized_name)) {
                return $normalized_name;
            }
        }

        $upload_path = 'uploads/categories/' . $image_name;
        if (file_exists(__DIR__ . '/../' . $upload_path)) {
            return $upload_path;
        }
        $assets_path = 'assets/images/categories/' . $image_name;
        if (file_exists(__DIR__ . '/../' . $assets_path)) {
            return $assets_path;
        }
    }

    // SVG Fallback Graphic based on category name
    $first_letter = strtoupper(mb_substr($category_name, 0, 1));
    $bg_color = '#2563EB'; // Royal Blue
    $text_color = '#ffffff';

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="100" height="100">';
    $svg .= '<rect width="100" height="100" rx="15" fill="' . $bg_color . '"/>';
    $svg .= '<text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" font-family="system-ui, sans-serif" font-weight="700" font-size="44" fill="' . $text_color . '">' . $first_letter . '</text>';
    $svg .= '</svg>';

    return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
}

