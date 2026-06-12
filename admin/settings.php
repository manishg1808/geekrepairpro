<?php
// admin/settings.php
require_once __DIR__ . '/includes/admin-header.php';

$error_flag = false;

// List of settings keys we allow managing
$settings_keys = [
    'site_name',
    'phone',
    'email',
    'address',
    'working_hours',
    'social_facebook',
    'social_twitter',
    'social_linkedin',
    'hero_title',
    'hero_subtitle'
];

// Handle settings update
if (isset($_POST['save_settings'])) {
    $success_count = 0;
    foreach ($settings_keys as $key) {
        $val = sanitize_input($_POST[$key] ?? '');
        if (set_site_setting($key, $val)) {
            $success_count++;
        }
    }
    
    if ($success_count === count($settings_keys)) {
        $_SESSION['success_msg'] = "Website settings updated successfully.";
        header('Location: settings.php');
        exit;
    } else {
        $error_flag = "Failed to update some settings fields. Check database connections.";
    }
}

// Fetch all settings values
$settings = [];
foreach ($settings_keys as $key) {
    $settings[$key] = get_site_setting($key, '');
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-dark fw-bold">General Settings</h1>
        <p class="text-muted small mb-0">Modify contact lines, address details, social links, and website headings.</p>
    </div>
</div>

<?php if ($error_flag): ?>
    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?php echo $error_flag; ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-3">
    <form action="settings.php" method="POST" class="needs-validation" novalidate>
        <div class="dashboard-card-body">
            <div class="row g-4">
                
                <!-- A. Brand & Contacts -->
                <div class="col-lg-6">
                    <h3 class="h5 fw-bold mb-4 border-bottom pb-2 text-primary"><i class="fas fa-building me-2"></i>Brand & Contacts</h3>
                    
                    <div class="mb-3">
                        <label for="setSiteName" class="form-label">Website Name</label>
                        <input type="text" name="site_name" id="setSiteName" class="form-control" value="<?php echo e($settings['site_name']); ?>" required>
                        <div class="invalid-feedback">Website Name is required.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="setPhone" class="form-label">Helpline Phone Number</label>
                        <input type="text" name="phone" id="setPhone" class="form-control" value="<?php echo e($settings['phone']); ?>" required>
                        <div class="invalid-feedback">Helpline phone is required.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="setEmail" class="form-label">Support Email Address</label>
                        <input type="email" name="email" id="setEmail" class="form-control" value="<?php echo e($settings['email']); ?>" required>
                        <div class="invalid-feedback">Please enter a valid email.</div>
                    </div>

                    <div class="mb-3">
                        <label for="setHours" class="form-label">Working Hours Info</label>
                        <input type="text" name="working_hours" id="setHours" class="form-control" value="<?php echo e($settings['working_hours']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="setAddress" class="form-label">Corporate Street Address</label>
                        <textarea name="address" id="setAddress" rows="3" class="form-control" required><?php echo e($settings['address']); ?></textarea>
                        <div class="invalid-feedback">Corporate address is required.</div>
                    </div>
                </div>

                <!-- B. Social Profiles & Hero Text -->
                <div class="col-lg-6">
                    <h3 class="h5 fw-bold mb-4 border-bottom pb-2 text-primary"><i class="fas fa-globe me-2"></i>Social Profiles & Hero Banner</h3>
                    
                    <!-- Socials -->
                    <div class="mb-3">
                        <label for="setFB" class="form-label"><i class="fab fa-facebook text-primary me-2"></i>Facebook Profile Url</label>
                        <input type="url" name="social_facebook" id="setFB" class="form-control" value="<?php echo e($settings['social_facebook']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="setTW" class="form-label"><i class="fab fa-twitter text-info me-2"></i>Twitter Profile Url</label>
                        <input type="url" name="social_twitter" id="setTW" class="form-control" value="<?php echo e($settings['social_twitter']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="setLI" class="form-label"><i class="fab fa-linkedin text-primary me-2"></i>LinkedIn Profile Url</label>
                        <input type="url" name="social_linkedin" id="setLI" class="form-control" value="<?php echo e($settings['social_linkedin']); ?>">
                    </div>
                    
                    <!-- Hero Content -->
                    <hr>
                    <div class="mb-3">
                        <label for="setHeroTitle" class="form-label">Homepage Hero Heading</label>
                        <input type="text" name="hero_title" id="setHeroTitle" class="form-control" value="<?php echo e($settings['hero_title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="setHeroSub" class="form-label">Homepage Hero Subtitle</label>
                        <textarea name="hero_subtitle" id="setHeroSub" rows="3" class="form-control" required><?php echo e($settings['hero_subtitle']); ?></textarea>
                    </div>
                </div>

            </div>
        </div>
        
        <div class="card-footer bg-white border-top p-3 text-end">
            <button type="submit" name="save_settings" class="btn btn-primary px-5"><i class="fas fa-save me-2"></i>Save Configuration</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
