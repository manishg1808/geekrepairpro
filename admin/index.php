<?php
// admin/index.php
require_once __DIR__ . '/../includes/functions.php';

// Redirect to dashboard if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error_flag = false;
$email_input = '';

if (isset($_POST['login'])) {
    $email_input = trim($_POST['email'] ?? '');
    $password_input = $_POST['password'] ?? '';

    if (empty($email_input) || empty($password_input)) {
        $error_flag = "Please enter both credentials.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
            $stmt->execute([$email_input]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password_input, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_email'] = $admin['email'];
                
                $_SESSION['success_msg'] = "Welcome back, " . $admin['name'] . "!";
                header('Location: dashboard.php');
                exit;
            } else {
                $error_flag = "Invalid email address or password.";
            }
        } catch (PDOException $e) {
            $error_flag = "Database connection error. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - GeekRepairPro</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Admin Specific CSS -->
    <link href="assets/css/admin-style.css" rel="stylesheet">
    
    <style>
        body.admin-auth-body {
            background:
                radial-gradient(circle at top left, rgba(56, 189, 248, 0.22), transparent 34rem),
                linear-gradient(135deg, #07111f 0%, #0f172a 48%, #111827 100%);
            min-height: 100vh;
            color: #0f172a;
        }
        .auth-shell {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 2rem 1rem;
        }
        .auth-panel {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: minmax(0, 0.95fr) minmax(360px, 1fr);
            border: 1px solid rgba(255,255,255,0.16);
            border-radius: 1.25rem;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 24px 70px rgba(2, 8, 23, 0.45);
        }
        .auth-brand {
            background:
                linear-gradient(160deg, rgba(15, 23, 42, 0.96), rgba(30, 41, 59, 0.92)),
                url('../assets/images/hero-printer.png') bottom right / 74% auto no-repeat;
            color: white;
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 560px;
        }
        .auth-logo-mark {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(56, 189, 248, 0.14);
            color: var(--admin-cyan);
            border: 1px solid rgba(56, 189, 248, 0.26);
        }
        .auth-kicker {
            color: #7dd3fc;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .auth-brand h1 {
            max-width: 410px;
            line-height: 1.05;
        }
        .auth-support-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            width: fit-content;
            color: #cbd5e1;
            background: rgba(15, 23, 42, 0.62);
            border: 1px solid rgba(148, 163, 184, 0.22);
            border-radius: 999px;
            padding: 0.55rem 0.85rem;
            font-size: 0.85rem;
        }
        .login-card {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-card .form-control {
            min-height: 48px;
            border-radius: 0.8rem;
            border-color: #cbd5e1;
            color: #0f172a;
            background-color: #f8fafc;
        }
        .login-card .form-control:focus {
            border-color: var(--admin-accent);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.14);
            background-color: #ffffff;
        }
        .input-icon-wrap {
            position: relative;
        }
        .input-icon-wrap i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }
        .input-icon-wrap .form-control {
            padding-left: 2.75rem;
        }
        .auth-submit {
            border-radius: 0.8rem;
            min-height: 48px;
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.28);
        }
        .auth-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            color: #64748b;
        }
        .auth-meta a {
            color: #475569;
        }
        @media (max-width: 860px) {
            .auth-panel {
                grid-template-columns: 1fr;
                max-width: 520px;
            }
            .auth-brand {
                min-height: auto;
                padding: 2rem;
                background: linear-gradient(160deg, rgba(15, 23, 42, 0.98), rgba(30, 41, 59, 0.94));
            }
            .login-card {
                padding: 2rem;
            }
        }
        @media (max-width: 480px) {
            .auth-shell {
                padding: 1rem;
            }
            .auth-brand,
            .login-card {
                padding: 1.4rem;
            }
            .auth-meta {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>
<body class="admin-auth-body">

<main class="auth-shell">
    <div class="auth-panel">
        <section class="auth-brand" aria-label="GeekRepairPro Admin">
            <div>
                <div class="d-flex align-items-center gap-3 mb-5">
                    <span class="auth-logo-mark"><i class="fas fa-shield-halved"></i></span>
                    <div>
                        <div class="fw-bold fs-4">GeekRepairPro</div>
                        <div class="text-white-50 small">Secure Admin Console</div>
                    </div>
                </div>
                <p class="auth-kicker mb-3">Operations Portal</p>
                <h1 class="display-6 fw-bold mb-3">Manage orders, products, and support from one clean workspace.</h1>
                <p class="text-white-50 mb-0">Authorized access only. Use your assigned administrator email to continue.</p>
            </div>
            <div class="auth-support-pill mt-5">
                <i class="fas fa-headset text-info"></i>
                <span>support@geekrepairpro.com</span>
            </div>
        </section>

        <section class="login-card" aria-label="Admin sign in form">
            <div class="mb-4">
                <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle mb-3">Admin authentication</span>
                <h2 class="h2 fw-bold mb-2">Welcome back</h2>
                <p class="text-muted mb-0">Sign in with the GeekRepairPro administrator account.</p>
            </div>

            <?php if ($error_flag): ?>
                <div class="alert alert-danger py-2 small" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo e($error_flag); ?>
                </div>
            <?php endif; ?>

            <form action="index.php" method="POST" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label for="adminEmail" class="form-label small fw-semibold">Email Address</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" id="adminEmail" class="form-control" placeholder="support@geekrepairpro.com" value="<?php echo e($email_input); ?>" autocomplete="username" required>
                    </div>
                    <div class="invalid-feedback">Please enter a valid admin email.</div>
                </div>
                
                <div class="mb-4">
                    <label for="adminPass" class="form-label small fw-semibold">Password</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="adminPass" class="form-control" placeholder="Enter password" autocomplete="current-password" required>
                    </div>
                    <div class="invalid-feedback">Please enter password.</div>
                </div>
                
                <button type="submit" name="login" class="btn btn-primary auth-submit w-100 fw-semibold">
                    <i class="fas fa-arrow-right-to-bracket me-2"></i>Sign In Securely
                </button>
            </form>
            
            <div class="auth-meta mt-4 pt-3 border-top">
                <span class="small"><i class="fas fa-phone-alt me-1 text-primary"></i>407-246-9887</span>
                <a href="../index.php" class="text-decoration-none small fw-semibold"><i class="fas fa-arrow-left me-1"></i>Back to Site</a>
            </div>
        </section>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
