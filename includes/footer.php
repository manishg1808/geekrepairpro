<?php
// includes/footer.php
require_once __DIR__ . '/functions.php';

// Fetch settings
$site_name = e(get_site_setting('site_name', 'GeekRepairPro'));
$phone_num = e(get_site_setting('phone', '407-246-9887'));
$site_email = e(get_site_setting('email', 'support@geekrepairpro.com'));
$site_addr = e(get_site_setting('address', '4307 Vineland Road, Suite H-12, Orlando, FL 32811'));
$work_hours = e(get_site_setting('working_hours', 'Mon - Sat: 8:00 AM - 8:00 PM'));

$fb_link = e(get_site_setting('social_facebook', 'https://facebook.com'));
$tw_link = e(get_site_setting('social_twitter', 'https://twitter.com'));
$li_link = e(get_site_setting('social_linkedin', 'https://linkedin.com'));
?>
    <!-- Footer Section -->
    <footer class="footer-section">
        <div class="container">
            <div class="row g-4 mb-5">
                <!-- Col 1: About & Socials -->
                <div class="col-lg-4 col-md-6">
                    <a href="index.php" class="navbar-brand text-white fs-3 mb-3 d-flex align-items-center">
                        <img src="assets/images/logo.png" alt="GeekRepairPro Logo" class="me-2" style="height: 50px; width: auto; object-fit: contain; border-radius: 4px;"><span class="text-white">Geek</span><span class="text-primary">Repair</span>Pro
                    </a>
                    <p class="mb-4">GeekRepairPro is your trusted independent destination for certified printer purchase, hardware configuration, local network integration, driver configuration, and technical troubleshooting support.</p>
                    <div class="footer-socials">
                        <a href="<?php echo $fb_link; ?>" target="_blank" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?php echo $tw_link; ?>" target="_blank" class="social-icon" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="<?php echo $li_link; ?>" target="_blank" class="social-icon" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="products.php">Shop Printers</a></li>
                        <li><a href="support.php">Printer Support</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Col 3: Printer Support Services -->
                <div class="col-lg-3 col-md-6">
                    <h4>Our Services</h4>
                    <ul class="footer-links">
                        <li><a href="support.php">Printer Installation</a></li>
                        <li><a href="support.php">Wireless Setup Support</a></li>
                        <li><a href="support.php">Driver Configuration</a></li>
                        <li><a href="support.php">Offline Printer Repair</a></li>
                        <li><a href="support.php">Paper Jam Assistance</a></li>
                    </ul>
                </div>

                <!-- Col 4: Contact details -->
                <div class="col-lg-3 col-md-6">
                    <h4>Get In Touch</h4>
                    <ul class="footer-links text-white-50">
                        <li class="d-flex align-items-start gap-2 mb-2">
                            <i class="fas fa-map-marker-alt text-cyan mt-1"></i>
                            <span><?php echo $site_addr; ?></span>
                        </li>
                        <li class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-phone-alt text-cyan"></i>
                            <span><?php echo $phone_num; ?></span>
                        </li>
                        <li class="d-flex align-items-center gap-2 mb-2">
                            <i class="fas fa-envelope text-cyan"></i>
                            <span><?php echo $site_email; ?></span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="fas fa-clock text-cyan"></i>
                            <span><?php echo $work_hours; ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="border-secondary opacity-25">

            <!-- Policies and Copyright -->
            <div class="row align-items-center pt-3 g-3">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-white-50">&copy; <?php echo date('Y'); ?> <?php echo e(get_site_setting('site_name', 'GeekRepairPro')); ?>. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <ul class="list-inline mb-0 text-white-50">
                        <li class="list-inline-item"><a href="privacy-policy.php" class="text-white-50 text-decoration-none hover-cyan text-sm">Privacy Policy</a></li>
                        <li class="list-inline-item">|</li>
                        <li class="list-inline-item"><a href="terms-conditions.php" class="text-white-50 text-decoration-none hover-cyan text-sm">Terms & Conditions</a></li>
                        <li class="list-inline-item">|</li>
                        <li class="list-inline-item"><a href="refund-policy.php" class="text-white-50 text-decoration-none hover-cyan text-sm">Refund Policy</a></li>
                        <li class="list-inline-item">|</li>
                        <li class="list-inline-item"><a href="shipping-policy.php" class="text-white-50 text-decoration-none hover-cyan text-sm">Shipping Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom Main JS -->
    <script src="assets/js/main.js"></script>
</body>
</html>
