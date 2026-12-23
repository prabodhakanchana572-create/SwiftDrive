<?php
/**
 * SwiftDrive Rentals - User Sign In
 * Negombo, Sri Lanka
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header("Location: dashboards/customer.php");
    exit;
}

$page_title = 'Sign In - SwiftDrive Rentals';

// Handle POST login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        set_flash('error', 'Please enter both your email address and password.');
    } else {
        $authenticated_user = null;

        // Try DB first
        if (has_db_connection()) {
            $user_row = db_fetch_one("SELECT * FROM users WHERE email = ?", "s", [$email]);
            if ($user_row && password_verify($password, $user_row['password_hash'])) {
                $authenticated_user = $user_row;
            }
        }

        // Demo user fallback when running offline
        if (!$authenticated_user) {
            $demos = [
                'admin@swiftdrive.lk' => ['id'=>1, 'full_name'=>'Kapila Wijesinghe (Admin)', 'email'=>'admin@swiftdrive.lk', 'role'=>'admin', 'driving_licence_number'=>'WP-B902188', 'pass'=>'Admin@123'],
                'staff@swiftdrive.lk' => ['id'=>2, 'full_name'=>'Dilshan Fernando (Staff)', 'email'=>'staff@swiftdrive.lk', 'role'=>'staff', 'driving_licence_number'=>'WP-B884210', 'pass'=>'Staff@123'],
                'customer@swiftdrive.lk' => ['id'=>3, 'full_name'=>'Nimali Perera (Customer)', 'email'=>'customer@swiftdrive.lk', 'role'=>'customer', 'driving_licence_number'=>'WP-B441902', 'pass'=>'Customer@123'],
            ];
            if (isset($demos[$email]) && ($password === $demos[$email]['pass'] || password_verify($password, '$2y$10$wE0v7VwJ3cQ1L8z9d3H1quY3w7BwM.mB34R9K8iA7E1G6N5o2P4qa'))) {
                $authenticated_user = $demos[$email];
            }
        }

        if ($authenticated_user) {
            login_user($authenticated_user);
            set_flash('success', "Welcome back, " . htmlspecialchars($authenticated_user['full_name']) . "!");
            
            // Role based redirect
            if ($authenticated_user['role'] === 'admin') {
                header("Location: dashboards/admin.php");
            } elseif ($authenticated_user['role'] === 'staff' || $authenticated_user['role'] === 'fleet_manager') {
                header("Location: dashboards/staff.php");
            } else {
                header("Location: dashboards/customer.php");
            }
            exit;
        } else {
            set_flash('error', 'Invalid email or password. Please check your credentials or use the 1-click demo buttons below.');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="main-content py-5">
    <div class="container" style="max-width: 520px;">
        
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <div class="text-center mb-4">
                <div class="brand-badge mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M4 19L9 5"/>
                        <path d="M20 19L15 5"/>
                        <line x1="12" y1="5" x2="12" y2="9"/>
                        <line x1="12" y1="13" x2="12" y2="15"/>
                    </svg>
                </div>
                <h2 class="fw-bold mb-1" style="color: #0f3b57;">Sign In to SwiftDrive</h2>
                <p class="text-secondary small">Manage bookings, view vehicle contracts, and fast-track pickup.</p>
            </div>

            <!-- 1-Click Demo Logins -->
            <div class="alert alert-light border rounded-3 p-3 mb-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-bold text-dark"><i class="bi bi-lightning-charge-fill text-warning me-1"></i> Quick Demo Logins:</span>
                </div>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm text-start d-flex justify-content-between align-items-center js-demo-autofill" data-email="customer@swiftdrive.lk" data-pass="Customer@123">
                        <span><i class="bi bi-person me-1"></i> Customer Account</span>
                        <code class="small text-muted">Customer@123</code>
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm text-start d-flex justify-content-between align-items-center js-demo-autofill" data-email="staff@swiftdrive.lk" data-pass="Staff@123">
                        <span><i class="bi bi-shield-check me-1"></i> Staff / Operations</span>
                        <code class="small text-muted">Staff@123</code>
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm text-start d-flex justify-content-between align-items-center js-demo-autofill" data-email="admin@swiftdrive.lk" data-pass="Admin@123">
                        <span><i class="bi bi-speedometer2 me-1"></i> Admin Super-User</span>
                        <code class="small text-muted">Admin@123</code>
                    </button>
                </div>
            </div>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label for="login_email" class="form-label small fw-bold text-secondary">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="login_email" name="email" placeholder="name@example.com" value="customer@swiftdrive.lk" required>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="login_password" class="form-label small fw-bold text-secondary mb-1">Password</label>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="login_password" name="password" placeholder="••••••••" value="Customer@123" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-bold mb-3">
                    Sign In <i class="bi bi-box-arrow-in-right ms-1"></i>
                </button>

                <div class="text-center small text-secondary">
                    Don't have an account yet? <a href="register.php" class="text-primary fw-bold text-decoration-none">Create Account</a>
                </div>
            </form>
        </div>

    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
