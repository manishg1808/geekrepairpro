<?php
// support.php
require_once __DIR__ . '/includes/functions.php';

$success_flag = false;
$error_flag = false;
$support_brands = get_all_brands(true);

// Handle Support request submission
if (isset($_POST['submit_support'])) {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $brand = sanitize_input($_POST['printer_brand'] ?? '');
    $model = sanitize_input($_POST['printer_model'] ?? '');
    $issue = sanitize_input($_POST['issue_type'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($phone) || empty($brand) || empty($model) || empty($issue)) {
        $error_flag = "Please fill in all required fields (*).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_flag = "Please enter a valid email address.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO support_requests (name, email, phone, printer_brand, printer_model, issue_type, message, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'New')");
            $stmt->execute([$name, $email, $phone, $brand, $model, $issue, $message]);
            $_SESSION['support_success'] = "Your support request has been registered successfully. A certified printer expert will call you shortly.";
            header('Location: support.php?success=1');
            exit;
        } catch (PDOException $e) {
            $error_flag = "Database error: Failed to register support ticket. Please try again later.";
        }
    }
}

if (isset($_GET['success']) && $_GET['success'] == 1) {
    $success_flag = $_SESSION['support_success'] ?? "Support request submitted successfully!";
    unset($_SESSION['support_success']);
}

// SEO Details
$meta_title = "Expert Printer Setup & Troubleshooting Support | GeekRepairPro";
$meta_desc = "Get support for HP, Canon, Epson, and Brother printers. Solve wireless setup problems, install drivers, clear paper jams, or resolve printer offline issues.";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner Image -->
<section class="support-hero-banner">
    <img src="assets/images/s1.jpg" alt="Support Banner" class="img-fluid w-100">
</section>




<!-- Support Cards Grid -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">How We Assist You</h2>
            <p class="text-muted">Select an issue below or submit the ticket form for instant troubleshooting assistance.</p>
        </div>
        
        <div class="row g-4">
            <!-- Card 1: Wireless Setup -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 rounded-3 text-center">
                    <div class="trust-icon mx-auto"><i class="fas fa-wifi"></i></div>
                    <h3 class="h5 fw-bold mb-2">Wireless & Wi-Fi Setup</h3>
                    <p class="text-muted small mb-0">Troubleshoot router linkages, IP configuration conflicts, and connect mobile devices to wireless printers.</p>
                </div>
            </div>
            <!-- Card 2: Driver Download -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 rounded-3 text-center">
                    <div class="trust-icon mx-auto" style="background-color: rgba(16, 185, 129, 0.1); color: #10B981;"><i class="fas fa-download"></i></div>
                    <h3 class="h5 fw-bold mb-2">Driver Installation</h3>
                    <p class="text-muted small mb-0">Help finding exact compatible driver spoolers, firmware installation, and desktop client setup.</p>
                </div>
            </div>
            <!-- Card 3: Offline Printer -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 rounded-3 text-center">
                    <div class="trust-icon mx-auto" style="background-color: rgba(239, 68, 68, 0.1); color: #EF4444;"><i class="fas fa-exclamation-triangle"></i></div>
                    <h3 class="h5 fw-bold mb-2">Printer Offline Fix</h3>
                    <p class="text-muted small mb-0">Clear stuck print queues, fix driver settings conflicts, and restore offline printers to online status.</p>
                </div>
            </div>
            <!-- Card 4: Brand support -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 rounded-3 text-center">
                    <div class="trust-icon mx-auto" style="background-color: rgba(245, 158, 11, 0.1); color: #D97706;"><i class="fas fa-print"></i></div>
                    <h3 class="h5 fw-bold mb-2">Multi-Brand Assistance</h3>
                    <p class="text-muted small mb-0">Expert configuration support for all major printer brands including HP, Canon, Epson, and Brother.</p>
                </div>
            </div>
            <!-- Card 5: Paper Jam Help -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 rounded-3 text-center">
                    <div class="trust-icon mx-auto" style="background-color: rgba(107, 114, 128, 0.1); color: #4B5563;"><i class="fas fa-scroll"></i></div>
                    <h3 class="h5 fw-bold mb-2">Paper Jam Support</h3>
                    <p class="text-muted small mb-0">Guided instructions to clear stuck papers safely without damaging internal printer rollers or gears.</p>
                </div>
            </div>
            <!-- Card 6: Scanner Setup -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4 rounded-3 text-center">
                    <div class="trust-icon mx-auto" style="background-color: rgba(6, 182, 212, 0.1); color: #06B6D4;"><i class="fas fa-copy"></i></div>
                    <h3 class="h5 fw-bold mb-2">Scanner & Copy Setup</h3>
                    <p class="text-muted small mb-0">Configure document scanners, high-resolution digitization paths, and OCR scan-to-folder destinations.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Brand Grid -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <h4 class="text-center fw-bold mb-4">Supported Brands</h4>
        <div class="row g-3">
            <?php foreach ($support_brands as $brand): ?>
                <div class="col-6 col-md-3"><div class="brand-badge"><?php echo e($brand['name']); ?> Printer</div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Support Form Section -->
<section class="py-5" id="support-form">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4 rounded-3">
                    <h2 class="fw-bold mb-3 text-center">Submit a Setup/Support Inquiry</h2>
                    <p class="text-muted text-center mb-4">Please fill in your printer specifications and issue details. A support engineer will contact you shortly.</p>
                    
                    <?php if ($success_flag): ?>
                        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo e($success_flag); ?></div>
                    <?php endif; ?>
                    <?php if ($error_flag): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo e($error_flag); ?></div>
                    <?php endif; ?>
                    
                    <form action="support.php#support-form" method="POST" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="supportName" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="supportName" class="form-control" placeholder="John Doe" required>
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="supportEmail" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="supportEmail" class="form-control" placeholder="john@example.com" required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="supportPhone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" id="supportPhone" class="form-control" placeholder="+1 (555) 000-0000" required>
                                <div class="invalid-feedback">Please enter your phone number.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="printerBrand" class="form-label">Printer Brand <span class="text-danger">*</span></label>
                                <select name="printer_brand" id="printerBrand" class="form-select" required>
                                    <option value="">Choose Brand</option>
                                    <?php foreach ($support_brands as $brand): ?>
                                        <option value="<?php echo e($brand['name']); ?>"><?php echo e($brand['name']); ?></option>
                                    <?php endforeach; ?>
                                    <option value="Other">Other</option>
                                </select>
                                <div class="invalid-feedback">Please choose your printer brand.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="printerModel" class="form-label">Printer Model Name/Number <span class="text-danger">*</span></label>
                                <input type="text" name="printer_model" id="printerModel" class="form-control" placeholder="e.g. LaserJet M428fdw" required>
                                <div class="invalid-feedback">Please enter your printer model.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="issueType" class="form-label">Issue Type <span class="text-danger">*</span></label>
                                <select name="issue_type" id="issueType" class="form-select" required>
                                    <option value="">Select Issue</option>
                                    <option value="Printer Installation">Hardware Installation</option>
                                    <option value="Wireless Setup">Wi-Fi & Wireless Setup</option>
                                    <option value="Driver Download & Installation">Driver / Software Setup</option>
                                    <option value="Printer Offline Fix">Printer Offline Status</option>
                                    <option value="Paper Jam Help">Paper Jam Assistance</option>
                                    <option value="Scanner & Copy Setup">Scanner Setup</option>
                                    <option value="Network Printer Configuration">Network / Multi-user Sharing</option>
                                    <option value="Print Quality Issues">Print Quality Resolution</option>
                                    <option value="Other">Other Issues</option>
                                </select>
                                <div class="invalid-feedback">Please choose your issue type.</div>
                            </div>
                            <div class="col-12">
                                <label for="supportMsg" class="form-label">Describe Your Problem</label>
                                <textarea name="message" id="supportMsg" rows="5" class="form-control" placeholder="Provide extra details such as error codes or computer OS (Windows/Mac) to help us troubleshoot..."></textarea>
                            </div>
                            <div class="col-12 text-center mt-4">
                                <button type="submit" name="submit_support" class="btn btn-primary btn-lg px-5">Submit Ticket Request</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
