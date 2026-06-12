<?php
// about.php
require_once __DIR__ . '/includes/functions.php';

// SEO Details
$meta_title = "About Us - Printer Sales & Setup Experts | GeekRepairPro";
$meta_desc = "Learn about GeekRepairPro. Discover our mission to provide genuine high-quality printers, expert remote technical setup assistance, and small business support.";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Banner -->
<section class="about-hero-banner">
    <img src="assets/images/a2.png" alt="About GeekRepairPro Banner" class="img-fluid w-100">
</section>



<!-- Story Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="text-primary fw-bold text-uppercase d-block mb-2">Who We Are</span>
                <h2 class="fw-bold mb-3">Your Trusted Tech Team for Printer Solutions</h2>
                <p class="text-muted mb-4">GeekRepairPro was established with a singular objective: to simplify printer purchase and hardware setups for home offices, remote professionals, and small businesses. We recognized that buying a printer is only half the battle—the actual hurdles begin during Wi-Fi configurations, spooler driver installation, and troubleshooting unexpected offline issues.</p>
                <p class="text-muted mb-4">We act as an independent tech consultant, providing genuine printer hardware, authentic consumables, and top-tier setup support. Our certified team of support specialists is trained across all major manufacturer portfolios.</p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle text-primary fs-5"></i>
                            <span class="fw-semibold">100% Original Brand Warranty</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle text-primary fs-5"></i>
                            <span class="fw-semibold">Remote & Voice Setup Call</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="assets/images/a1.png" alt="About GeekRepairPro Team" class="img-fluid rounded-4 shadow-sm mb-4" style="width: 100%; object-fit: cover;">
                <div class="bg-light p-4 rounded-4 border shadow-sm">
                    <h3 class="h4 fw-bold mb-3 text-primary"><i class="fas fa-bullseye me-2"></i>Our Purpose</h3>
                    <div class="mb-4">
                        <h4 class="h6 fw-bold mb-1 text-dark">Our Mission</h4>
                        <p class="text-muted small mb-0">To deliver authentic printing products backed by certified technical assistance, eliminating the frustration of hardware installation and network sharing.</p>
                    </div>
                    <div>
                        <h4 class="h6 fw-bold mb-1 text-dark">Our Vision</h4>
                        <p class="text-muted small mb-0">To become the leading independent e-commerce platform where customers buy print equipment with the absolute confidence of guaranteed technical support.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Brands & Trust Stats -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold">Brands We Specialize In</h3>
            <p class="text-muted">Certified independent support and genuine sales for leading manufacturers.</p>
        </div>
        <div class="row g-3 text-center">
            <div class="col-6 col-md-2"><div class="p-3 border rounded shadow-sm fw-bold">HP</div></div>
            <div class="col-6 col-md-2"><div class="p-3 border rounded shadow-sm fw-bold">Canon</div></div>
            <div class="col-6 col-md-2"><div class="p-3 border rounded shadow-sm fw-bold">Epson</div></div>
            <div class="col-6 col-md-2"><div class="p-3 border rounded shadow-sm fw-bold">Brother</div></div>
            <div class="col-6 col-md-2"><div class="p-3 border rounded shadow-sm fw-bold">Xerox</div></div>
            <div class="col-6 col-md-2"><div class="p-3 border rounded shadow-sm fw-bold">Samsung</div></div>
        </div>
    </div>
</section>

<!-- Bulk Order / Corporate Support -->
<section class="py-5">
    <div class="container">
        <div class="card border-0 shadow-sm p-5 bg-light rounded-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-primary text-white py-1 px-3 mb-2 rounded-pill">Business Portal</span>
                    <h3 class="fw-bold">Corporate & Bulk Printer Procurement</h3>
                    <p class="text-muted mb-0">Setting up a new office? GeekRepairPro provides specialized bulk discounts on laser networks, scanner setups, and recurring ink/toner subscription programs. Get customized invoicing, commercial credit configurations, and onsite deployment scheduling.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="contact.php" class="btn btn-primary btn-lg"><i class="fas fa-envelope-open-text me-2"></i>Inquire for Bulk Orders</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-center text-white">
    <div class="container">
        <h2 class="display-5 fw-bold mb-3">Ready to Upgrade Your Printing Setup?</h2>
        <p class="lead mb-4">Get a personalized quote, free consultation, or schedule an on‑site installation today.</p>
        <a href="contact.php" class="btn btn-light btn-lg px-5 fw-bold">Contact Us Now</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
