<?php
// admin/includes/admin-header.php
require_once __DIR__ . '/../../includes/functions.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php'); // Redirect to login
    exit;
}

// Fetch site configuration name
$site_name = e(get_site_setting('site_name', 'GeekRepairPro'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo $site_name; ?> Admin</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Admin Specific CSS -->
    <link href="assets/css/admin-style.css" rel="stylesheet">
</head>
<body>

<div id="admin-wrapper">
    <!-- Include Sidebar -->
    <?php require_once __DIR__ . '/admin-sidebar.php'; ?>

    <div id="admin-content">
        <!-- Top Bar -->
        <header class="admin-topbar">
            <button id="sidebar-toggle" class="btn btn-outline-secondary d-lg-none" aria-label="Toggle Sidebar">
                <i class="fas fa-bars"></i>
            </button>
            <div class="admin-topbar-title d-none d-md-block">
                <span class="text-muted fw-semibold">Administration Portal</span>
            </div>
            <div class="admin-topbar-user d-flex align-items-center gap-3">
                <span class="fw-semibold text-dark"><i class="fas fa-user-shield me-2 text-primary"></i><?php echo e($_SESSION['admin_name'] ?? 'System Admin'); ?></span>
                <a href="logout.php" class="btn btn-sm btn-outline-danger px-3"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
            </div>
        </header>

        <!-- Main container opens here -->
        <main class="admin-main-container">
            
            <!-- Session Messages (Success/Error Notifications) -->
            <?php if (isset($_SESSION['success_msg'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo e($_SESSION['success_msg']); unset($_SESSION['success_msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error_msg'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo e($_SESSION['error_msg']); unset($_SESSION['error_msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
