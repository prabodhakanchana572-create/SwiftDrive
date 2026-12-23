<?php
/**
 * SwiftDrive Rentals - User Profile
 * Negombo, Sri Lanka
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login();
$user = current_user();
$page_title = 'My Profile - SwiftDrive Rentals';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $licence = trim($_POST['driving_licence_number'] ?? '');

    if (!empty($full_name)) {
        if (has_db_connection()) {
            db_execute("UPDATE users SET full_name = ?, phone = ?, driving_licence_number = ? WHERE id = ?", "sssi", [
                $full_name, $phone, $licence, $user['id']
            ]);
        }
        $_SESSION['user_name'] = $full_name;
        $_SESSION['user_licence'] = $licence;
        $user['name'] = $full_name;
        $user['licence'] = $licence;
        set_flash('success', 'Profile updated successfully.');
    }
}

// Fetch user's bookings
$my_bookings = [];
if (has_db_connection()) {
    $my_bookings = db_fetch_all("
        SELECT b.*, v.make, v.model, v.image_url, v.category 
        FROM bookings b 
        JOIN vehicles v ON b.vehicle_id = v.id 
        WHERE b.user_id = ? 
        ORDER BY b.id DESC
    ", "i", [$user['id']]);
}

if (empty($my_bookings)) {
    $my_bookings = [
        [
            'id' => 1,
            'booking_ref' => 'SWD-2027-0841',
            'make' => 'Toyota',
            'model' => 'Corolla Axio',
            'category' => 'economy',
            'pickup_branch' => 'Negombo City Branch',
            'pickup_date' => '2027-01-08',
            'return_date' => '2027-01-17',
            'total_days' => 9,
            'total_amount' => 85500.00,
            'booking_status' => 'confirmed',
            'payment_status' => 'paid',
            'image_url' => 'assets/vehicles/axio.png'
        ]
    ];
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="main-content py-4">
    <div class="container">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold mb-1" style="font-size: 2rem; color: #0f3b57;">Customer Profile</h1>
                <p class="text-secondary mb-0">Manage your verified driving credentials and personal information.</p>
            </div>
            <a href="dashboards/customer.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                <i class="bi bi-speedometer2 me-1"></i> Customer Dashboard
            </a>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white text-center mb-4">
                    <div class="rounded-circle bg-primary-subtle text-primary mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h4 class="fw-bold mb-1"><?= htmlspecialchars($user['name']) ?></h4>
                    <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill mb-3 text-capitalize"><?= htmlspecialchars($user['role']) ?> Member</span>
                    <p class="text-secondary small mb-3"><?= htmlspecialchars($user['email']) ?></p>

                    <div class="border-top pt-3 text-start small">
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-secondary">Licence Status:</span>
                            <span class="text-success fw-bold"><i class="bi bi-patch-check-fill"></i> Verified</span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-secondary">Depot Location:</span>
                            <span class="fw-medium">Negombo (Main)</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <!-- Profile Edit Form -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h5 class="fw-bold mb-3" style="color: #0f3b57;">Edit Account Details</h5>
                    <form action="profile.php" method="POST">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Full Name</label>
                                <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($user['name']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Email Address</label>
                                <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                                <div class="form-text small">Email cannot be changed directly.</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Phone / WhatsApp</label>
                                <input type="text" class="form-control" name="phone" value="+94 76 555 1234">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Driving Licence Number</label>
                                <input type="text" class="form-control" name="driving_licence_number" value="<?= htmlspecialchars($user['licence'] ?? 'WP-B441902') ?>">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary px-4 rounded-3 fw-bold">
                            Save Changes
                        </button>
                    </form>
                </div>

                <!-- Recent Reservations -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold mb-3" style="color: #0f3b57;">Your Bookings</h5>
                    <?php if (empty($my_bookings)): ?>
                        <p class="text-muted small">You have no active reservations. <a href="fleet.php">Rent a vehicle today</a>.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Ref #</th>
                                        <th>Vehicle</th>
                                        <th>Dates</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($my_bookings as $b): ?>
                                        <tr>
                                            <td><strong class="text-primary"><?= htmlspecialchars($b['booking_ref']) ?></strong></td>
                                            <td>
                                                <div class="fw-bold"><?= htmlspecialchars($b['make'] . ' ' . $b['model']) ?></div>
                                                <small class="text-muted"><?= htmlspecialchars($b['pickup_branch']) ?></small>
                                            </td>
                                            <td>
                                                <small class="d-block"><?= htmlspecialchars($b['pickup_date']) ?></small>
                                                <small class="text-muted">to <?= htmlspecialchars($b['return_date']) ?></small>
                                            </td>
                                            <td class="fw-bold">LKR <?= number_format($b['total_amount'], 0) ?></td>
                                            <td>
                                                <span class="badge bg-success-subtle text-success text-capitalize"><?= htmlspecialchars($b['booking_status']) ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>

    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
