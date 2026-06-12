<?php
// checkout.php
require_once __DIR__ . '/includes/functions.php';

$cart_items = get_cart_details();
$cart_total = get_cart_total();

// Protect page: redirect if cart is empty
if (empty($cart_items)) {
    header('Location: products.php');
    exit;
}

$error_flag = false;

// Process Order Placement
if (isset($_POST['place_order'])) {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $address = sanitize_input($_POST['address'] ?? '');
    $city = sanitize_input($_POST['city'] ?? '');
    $state = sanitize_input($_POST['state'] ?? '');
    $zip = sanitize_input($_POST['zip_code'] ?? '');
    $payment = sanitize_input($_POST['payment_method'] ?? 'COD');

    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($city) || empty($state) || empty($zip)) {
        $error_flag = "Please fill in all shipping details.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_flag = "Please enter a valid email address.";
    } else {
        // Generate a clean transaction receipt number
        $order_number = 'ORD-' . date('Ymd') . '-' . mt_rand(1000, 9999);
        
        try {
            // Start PDO Transaction to guarantee data integrity across orders & order_items
            $pdo->beginTransaction();
            
            // 1. Insert into orders table
            $stmt = $pdo->prepare("INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, address, city, state, zip_code, total_amount, payment_status, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
            
            $pay_status = 'Pending';
            $stmt->execute([
                $order_number, $name, $email, $phone, $address, $city, $state, $zip, $cart_total, $pay_status
            ]);
            
            $order_id = $pdo->lastInsertId();
            
            // 2. Insert order items
            $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
            foreach ($cart_items as $item) {
                $item_stmt->execute([
                    $order_id, $item['id'], $item['name'], $item['price'], $item['quantity']
                ]);
            }
            
            // Commit transaction
            $pdo->commit();
            
            // Store details in session for confirmation receipt
            $_SESSION['last_order'] = [
                'order_number' => $order_number,
                'customer_name' => $name,
                'customer_email' => $email,
                'customer_phone' => $phone,
                'address' => "$address, $city, $state - $zip",
                'total_amount' => $cart_total,
                'items' => $cart_items
            ];
            
            // Clear cart
            clear_cart();
            
            header("Location: thank-you.php");
            exit;
            
        } catch (PDOException $e) {
            // Rollback on any failure
            $pdo->rollBack();
            $error_flag = "Database error: Failed to process your order. Please try again. Info: " . $e->getMessage();
        }
    }
}

// SEO Details
$meta_title = "Billing & Checkout Details - GeekRepairPro Store";
$meta_desc = "Provide your shipping address and billing details to execute your order. All transactions are secure and encrypted.";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Banner -->
<section class="py-4 bg-light border-bottom mb-5">
    <div class="container">
        <h1 class="h3 fw-bold mb-1"><i class="fas fa-credit-card text-primary me-2"></i>Checkout Order</h1>
        <p class="text-muted mb-0 small">Enter shipping details and select payment method to finalize order.</p>
    </div>
</section>

<!-- Checkout Area -->
<section class="pb-5">
    <div class="container">
        <?php if ($error_flag): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo e($error_flag); ?></div>
        <?php endif; ?>
        
        <div class="row g-4">
            <!-- 1. Left Form Details -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4 rounded-3">
                    <h3 class="h5 fw-bold mb-4 border-bottom pb-2">Shipping & Billing Information</h3>
                    
                    <form action="checkout.php" method="POST" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="custName" class="form-label">Customer Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="custName" class="form-control" placeholder="John Doe" required>
                                <div class="invalid-feedback">Please enter customer name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="custEmail" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="custEmail" class="form-control" placeholder="john@example.com" required>
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="custPhone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" id="custPhone" class="form-control" placeholder="+1 (555) 000-0000" required>
                                <div class="invalid-feedback">Please enter phone number.</div>
                            </div>
                            <div class="col-12">
                                <label for="custAddr" class="form-label">Street Address <span class="text-danger">*</span></label>
                                <input type="text" name="address" id="custAddr" class="form-control" placeholder="123 Tech Lane, Suite 100" required>
                                <div class="invalid-feedback">Please enter street address.</div>
                            </div>
                            <div class="col-md-5">
                                <label for="custCity" class="form-label">City <span class="text-danger">*</span></label>
                                <input type="text" name="city" id="custCity" class="form-control" placeholder="San Francisco" required>
                                <div class="invalid-feedback">Please enter city name.</div>
                            </div>
                            <div class="col-md-4">
                                <label for="custState" class="form-label">State/Region <span class="text-danger">*</span></label>
                                <input type="text" name="state" id="custState" class="form-control" placeholder="CA" required>
                                <div class="invalid-feedback">Please enter state.</div>
                            </div>
                            <div class="col-md-3">
                                <label for="custZip" class="form-label">Zip Code <span class="text-danger">*</span></label>
                                <input type="text" name="zip_code" id="custZip" class="form-control" placeholder="94105" required>
                                <div class="invalid-feedback">Please enter zip.</div>
                            </div>
                        </div>

                        <h3 class="h5 fw-bold mt-5 mb-4 border-bottom pb-2">Payment Method</h3>
                        <div class="p-3 bg-light rounded-3 mb-4 border border-secondary border-opacity-10">
                            <!-- Card Simulation Checkbox -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="payCOD" value="COD" checked>
                                <label class="form-check-label fw-bold" for="payCOD">
                                    Cash on Delivery (COD) / Pay on Delivery
                                </label>
                                <p class="text-muted small mb-0 ms-4">Pay in cash or credit card when our delivery associate drops off your device.</p>
                            </div>
                            <hr>
                            <div class="form-check opacity-75">
                                <input class="form-check-input" type="radio" name="payment_method" id="payCard" value="CARD" disabled>
                                <label class="form-check-label fw-bold" for="payCard">
                                    Credit/Debit Card (Online Payment) <span class="badge bg-secondary text-white font-normal ms-2">Disabled</span>
                                </label>
                                <p class="text-muted small mb-0 ms-4">Secure credit card gateway integration is currently undergoing maintenance. Please use Pay on Delivery.</p>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" name="place_order" class="btn btn-primary btn-lg py-3"><i class="fas fa-check-circle me-2"></i>Confirm and Place Order</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- 2. Right Cart recap column -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4 rounded-3 sticky-lg-top" style="top: 90px;">
                    <h3 class="h5 fw-bold mb-4 border-bottom pb-2">Order Summary</h3>
                    
                    <div class="mb-4">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div style="max-width: 70%;">
                                <h4 class="h6 fw-bold mb-0 text-truncate"><?php echo e($item['name']); ?></h4>
                                <small class="text-muted">Quantity: <?php echo $item['quantity']; ?> x <?php echo format_price($item['price']); ?></small>
                            </div>
                            <span class="fw-bold text-dark"><?php echo format_price($item['subtotal']); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold"><?php echo format_price($cart_total); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success fw-bold">FREE</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-0">
                        <span class="fw-bold fs-5">Grand Total</span>
                        <span class="fw-bold fs-5 text-primary"><?php echo format_price($cart_total); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
