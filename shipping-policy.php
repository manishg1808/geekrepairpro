<?php
// shipping-policy.php
require_once __DIR__ . '/includes/functions.php';

$meta_title = "Shipping & Delivery Policy - GeekRepairPro";
$meta_desc = "Learn about our free ground shipping, delivery timeframes, and printer packaging verification.";

require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm p-5 rounded-3">
                    <h1 class="display-6 fw-bold mb-4">Shipping & Delivery Policy</h1>
                    <p class="text-muted small">Last Updated: June 11, 2026</p>
                    <hr class="mb-4">
                    
                    <h3 class="h5 fw-bold mt-4 mb-3 text-primary">1. Order Processing Times</h3>
                    <p>All orders for stocked printer hardware are processed and scheduled for dispatch within <strong>1 to 2 business days</strong>. Orders are not processed or shipped on Sundays or national holidays.</p>
                    
                    <h3 class="h5 fw-bold mt-4 mb-3 text-primary">2. Delivery Timeframes</h3>
                    <p>We provide standard ground delivery across all states. Average transit times range from <strong>3 to 7 business days</strong>. Express delivery options (next-day/two-day) are available upon request for office emergency replacements.</p>

                    <h3 class="h5 fw-bold mt-4 mb-3 text-primary">3. Shipping Rates</h3>
                    <p>We offer <strong>Free Standard Shipping</strong> for all printer and scanner orders exceeding $100. Accessories and individual cartridge shipments are subject to a nominal flat fee calculated during checkout.</p>

                    <h3 class="h5 fw-bold mt-4 mb-3 text-primary">4. Package Verification</h3>
                    <p>Due to the heavy weight and delicate nature of laser printers and scanners, we recommend inspecting the outer cardboard packaging for physical damage before signing for the delivery. If the package has suffered visible impacts, reject the delivery and inform our support team immediately.</p>

                    <p class="mt-5 text-muted small">For tracking help or courier questions, email support@geekrepairpro.com.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
