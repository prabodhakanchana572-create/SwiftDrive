<?php
/**
 * SwiftDrive Rentals - User Registration
 * Negombo, Sri Lanka
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header("Location: dashboards/customer.php");
    exit;
}

$page_title = 'Create an Account - SwiftDrive Rentals';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $licence = trim($_POST['driving_licence_number'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errors = [];
    if (empty($full_name) || empty($email) || empty($password)) {
        $errors[] = 'Please fill in all required fields.';
    }
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if (empty($errors)) {
        if (has_db_connection()) {
            $existing = db_fetch_one("SELECT id FROM users WHERE email = ?", "s", [$email]);
            if ($existing) {
                $errors[] = 'An account with this email address already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $new_id = db_execute("INSERT INTO users (full_name, email, password_hash, phone, role, driving_licence_number) VALUES (?, ?, ?, ?, 'customer', ?)", "sssss", [
                    $full_name, $email, $hash, $phone, $licence
                ]);
                
                login_user([
                    'id' => $new_id,
                    'full_name' => $full_name,
                    'email' => $email,
                    'role' => 'customer',
                    'driving_licence_number' => $licence
                ]);

                set_flash('success', 'Account created successfully! Welcome to SwiftDrive Rentals.');
                header("Location: dashboards/customer.php");
                exit;
            }
        } else {
            // Local fallback
            login_user([
                'id' => 99,
                'full_name' => $full_name,
                'email' => $email,
                'role' => 'customer',
                'driving_licence_number' => $licence
            ]);
            set_flash('success', 'Account created! Welcome to SwiftDrive Rentals.');
            header("Location: dashboards/customer.php");
            exit;
        }
    }

    if (!empty($errors)) {
        set_flash('error', implode('<br>', $errors));
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="main-content py-5">
    <div class="container" style="max-width: 560px;">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-1" style="color: #0f3b57;">Register with SwiftDrive</h2>
                <p class="text-secondary small">Rent your car faster, earn loyalty discounts, and track reservations.</p>
            </div>

            <form action="register.php" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Full Name *</label>
                    <input type="text" class="form-control" name="full_name" placeholder="e.g. Ruwan Wickramasinghe" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Email Address *</label>
                        <input type="email" class="form-control" name="email" placeholder="name@example.com" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Phone / WhatsApp</label>
                        <input type="text" class="form-control" name="phone" placeholder="+94 77 000 0000">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Driving Licence Number (Sri Lankan or IDP)</label>
                    <input type="text" class="form-control" name="driving_licence_number" placeholder="e.g. WP-B1234567 or International Permit ID">
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Password *</label>
                        <input type="password" class="form-control" name="password" placeholder="At least 6 characters" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary">Confirm Password *</label>
                        <input type="password" class="form-control" name="confirm_password" placeholder="Re-enter password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-bold mb-3">
                    Create Account <i class="bi bi-arrow-right ms-1"></i>
                </button>

                <div class="text-center small text-secondary">
                    Already registered? <a href="login.php" class="text-primary fw-bold text-decoration-none">Sign In</a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
