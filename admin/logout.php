<?php
// admin/logout.php
require_once __DIR__ . '/../includes/functions.php';

// Unset admin session variables
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_email']);

// Optional: Destroy whole session if cart isn't needed
// session_destroy();

$_SESSION['success_msg'] = "You have been logged out successfully.";
header('Location: index.php');
exit;
