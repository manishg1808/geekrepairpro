<?php
// contact.php
require_once __DIR__ . '/includes/functions.php';

$success_flag = false;
$error_flag = false;

// Handle Contact form submission
if (isset($_POST['submit_contact'])) {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error_flag = "Please fill in all required fields (*).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_flag = "Please enter a valid email address.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $message]);
            $_SESSION['contact_success'] = "Thank you! Your message has been sent successfully. A customer representative will contact you shortly.";
            header('Location: contact.php?success=1');
            exit;
        } catch (PDOException $e) {
            $error_flag = "Database error: Failed to log your message. Please try again later.";
        }
    }
}

if (isset($_GET['success']) && $_GET['success'] == 1) {
    $success_flag = $_SESSION['contact_success'] ?? "Message sent successfully!";
    unset($_SESSION['contact_success']);
}

// Fetch site configuration contact details
$phone_num = e(get_site_setting('phone', '407-246-9887'));
$site_email = e(get_site_setting('email', 'support@geekrepairpro.com'));
$site_addr = e(get_site_setting('address', '4307 Vineland Road, Suite H-12, Orlando, FL 32811'));
$work_hours = e(get_site_setting('working_hours', 'Mon - Sat: 8:00 AM - 8:00 PM'));

// SEO Details
$meta_title = "Contact Us - Customer Support Hotline | GeekRepairPro";
$meta_desc = "Have questions about ordering a printer or need setup help? Contact the GeekRepairPro helpline via email, phone, or submit our quick message form.";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Banner -->
<section class="contact-hero-banner">
    <img src="assets/images/c1.png" alt="Contact Us Banner" class="img-fluid w-100">
</section>



<!-- Contact Info Grid & Form -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- 1. Left Contact Information Column -->
            <div class="col-lg-5">
                <h3 class="fw-bold mb-4">How to Reach Us</h3>
                
                <div class="row g-4 mb-4">
                    <!-- Phone Card -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm p-3 rounded-3 d-flex flex-row align-items-center gap-3">
                            <div class="trust-icon bg-light text-primary"><i class="fas fa-phone-alt"></i></div>
                            <div>
                                <h4 class="h6 fw-bold mb-1">Customer Helpline</h4>
                                <p class="text-muted small mb-0"><?php echo $phone_num; ?></p>
                            </div>
                        </div>
                    </div>
                    <!-- Email Card -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm p-3 rounded-3 d-flex flex-row align-items-center gap-3">
                            <div class="trust-icon bg-light text-primary"><i class="fas fa-envelope"></i></div>
                            <div>
                                <h4 class="h6 fw-bold mb-1">Email Inquiry</h4>
                                <p class="text-muted small mb-0"><?php echo $site_email; ?></p>
                            </div>
                        </div>
                    </div>
                    <!-- Address Card -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm p-3 rounded-3 d-flex flex-row align-items-center gap-3">
                            <div class="trust-icon bg-light text-primary"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <h4 class="h6 fw-bold mb-1">Headquarters Office</h4>
                                <p class="text-muted small mb-0"><?php echo $site_addr; ?></p>
                            </div>
                        </div>
                    </div>
                    <!-- Hours Card -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm p-3 rounded-3 d-flex flex-row align-items-center gap-3">
                            <div class="trust-icon bg-light text-primary"><i class="fas fa-clock"></i></div>
                            <div>
                                <h4 class="h6 fw-bold mb-1">Business Hours</h4>
                                <p class="text-muted small mb-0"><?php echo $work_hours; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Google Map Iframe -->
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden" style="height: 250px;">
                    <iframe src="https://maps.google.com/maps?q=4307%20Vineland%20Road,%20Suite%20H-12,%20Orlando,%20FL%2032811&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="250" style="border:0; display: block;" allowfullscreen="" loading="lazy" title="GeekRepairPro Office Location"></iframe>
                </div>
            </div>

            <!-- 2. Right Message Form Column -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4 rounded-3 h-100">
                    <h3 class="fw-bold mb-3">Send a Message</h3>
                    <p class="text-muted mb-4">Have questions about order tracking, refunds, or replacement warranty? Drop us a line below.</p>
                    
                    <?php if ($success_flag): ?>
                        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo e($success_flag); ?></div>
                    <?php endif; ?>
                    <?php if ($error_flag): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo e($error_flag); ?></div>
                    <?php endif; ?>

                    <form action="contact.php" method="POST" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contactName" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="contactName" class="form-control" placeholder="John Doe" required>
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="contactEmail" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="contactEmail" class="form-control" placeholder="john@example.com" required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                            <div class="col-12">
                                <label for="contactPhone" class="form-label">Phone Number (Optional)</label>
                                <input type="tel" name="phone" id="contactPhone" class="form-control" placeholder="+1 (555) 000-0000">
                            </div>
                            <div class="col-12">
                                <label for="contactMsg" class="form-label">Message Details <span class="text-danger">*</span></label>
                                <textarea name="message" id="contactMsg" rows="6" class="form-control" placeholder="Write message details..." required></textarea>
                                <div class="invalid-feedback">Please write details of your message.</div>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="submit_contact" class="btn btn-primary btn-lg w-100">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
