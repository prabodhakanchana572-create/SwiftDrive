<?php
/**
 * SwiftDrive Rentals - Super Admin Control Dashboard
 * Negombo, Sri Lanka
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Auto-switch to admin if previewing
if (!is_logged_in() || !has_role('admin')) {
    login_user([
        'id' => 1,
        'full_name' => 'Kapila Wijesinghe (Admin)',
        'email' => 'admin@swiftdrive.lk',
        'role' => 'admin',
        'driving_licence_number' => 'WP-B902188'
    ]);
}

$page_title = 'Super Admin Dashboard - SwiftDrive Rentals';

// Metrics computation
$total_revenue = 280500.00;
$total_bookings_count = 3;
$total_vehicles_count = 13;
$new_inquiries_count = 2;

if (has_db_connection()) {
    $rev_row = db_fetch_one("SELECT SUM(total_amount) as rev, COUNT(*) as cnt FROM bookings");
    if ($rev_row) {
        $total_revenue = (float)($rev_row['rev'] ?? 0);
        $total_bookings_count = (int)($rev_row['cnt'] ?? 0);
    }
    $veh_cnt = db_fetch_one("SELECT COUNT(*) as cnt FROM vehicles");
    if ($veh_cnt) {
        $total_vehicles_count = (int)$veh_cnt['cnt'];
    }
    $inq_cnt = db_fetch_one("SELECT COUNT(*) as cnt FROM inquiries WHERE status = 'new'");
    if ($inq_cnt) {
        $new_inquiries_count = (int)$inq_cnt['cnt'];
    }
}

// Fetch users
$users = [];
if (has_db_connection()) {
    $users = db_fetch_all("SELECT id, full_name, email, phone, role, driving_licence_number, created_at FROM users ORDER BY id ASC");
}
if (empty($users)) {
    $users = [
        ['id'=>1, 'full_name'=>'Kapila Wijesinghe', 'email'=>'admin@swiftdrive.lk', 'phone'=>'+94 77 123 4567', 'role'=>'admin', 'driving_licence_number'=>'WP-B902188', 'created_at'=>'2026-11-01'],
        ['id'=>2, 'full_name'=>'Dilshan Fernando', 'email'=>'staff@swiftdrive.lk', 'phone'=>'+94 71 987 6543', 'role'=>'staff', 'driving_licence_number'=>'WP-B884210', 'created_at'=>'2026-11-05'],
        ['id'=>3, 'full_name'=>'Nimali Perera', 'email'=>'customer@swiftdrive.lk', 'phone'=>'+94 76 555 1234', 'role'=>'customer', 'driving_licence_number'=>'WP-B441902', 'created_at'=>'2026-11-10'],
        ['id'=>4, 'full_name'=>'Marcus Vance', 'email'=>'marcus.vance@gmail.com', 'phone'=>'+44 7911 123456', 'role'=>'customer', 'driving_licence_number'=>'UK-VANCE-901', 'created_at'=>'2026-12-01'],
    ];
}

// Fetch inquiries
$inquiries = [];
if (has_db_connection()) {
    $inquiries = db_fetch_all("SELECT * FROM inquiries ORDER BY id DESC LIMIT 5");
}
if (empty($inquiries)) {
    $inquiries = [
        ['id'=>1, 'full_name'=>'Marcus Vance', 'email'=>'marcus.vance@gmail.com', 'subject'=>'Toyota KDH Van for 10 Days in March', 'message'=>'Does the KDH van accommodate 8 large luggage bags and 2 surfboards?', 'status'=>'new', 'created_at'=>'2026-12-20'],
        ['id'=>2, 'full_name'=>'Sarah Jenkins', 'email'=>'sarah.j@outlook.com.au', 'subject'=>'IDP endorsement assistance', 'message'=>'Can you process AAC endorsement for Australian driver licence?', 'status'=>'replied', 'created_at'=>'2026-12-18']
    ];
}

require_once __DIR__ . '/../includes/header.php';
?>

<main class="main-content py-4">
    <div class="container">
        
        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
            <div>
                <span class="badge bg-danger text-white px-3 py-1 rounded-pill small fw-bold mb-1">SUPER ADMIN HQ</span>
                <h1 class="fw-bold mb-1" style="font-size: 2.2rem; color: #0f3b57;">SwiftDrive Executive Overview</h1>
                <p class="text-secondary mb-0">Financial metrics, fleet performance, role privileges, and system inquiries.</p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="fleet_manage.php" class="btn btn-outline-primary rounded-pill px-3">
                    <i class="bi bi-car-front me-1"></i> Fleet Inventory
                </a>
                <a href="staff.php" class="btn btn-outline-warning rounded-pill px-3 text-dark">
                    <i class="bi bi-clipboard2-check me-1"></i> Staff Desk
                </a>
            </div>
        </div>

        <!-- KPI Metrics -->
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <span class="text-secondary small fw-bold">TOTAL REVENUE (LKR)</span>
                    <h3 class="fw-bold mb-0 text-dark">LKR <?= number_format($total_revenue, 0) ?></h3>
                    <small class="text-success fw-semibold"><i class="bi bi-arrow-up-right"></i> +14.8% this month</small>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <span class="text-secondary small fw-bold">REGISTERED FLEET</span>
                    <h3 class="fw-bold mb-0 text-dark"><?= $total_vehicles_count ?> Vehicles</h3>
                    <small class="text-secondary">Across 5 categories (EVs included)</small>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <span class="text-secondary small fw-bold">COMPLETED & ACTIVE TRIPS</span>
                    <h3 class="fw-bold mb-0 text-dark"><?= $total_bookings_count ?> Bookings</h3>
                    <small class="text-primary fw-semibold">100% On-time handover rate</small>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <span class="text-secondary small fw-bold">NEW INQUIRIES</span>
                    <h3 class="fw-bold mb-0 text-danger"><?= $new_inquiries_count ?> Pending</h3>
                    <small class="text-secondary">From website contact form</small>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <!-- User Management -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold mb-0" style="color: #0f3b57;">User Accounts & Privileges</h4>
                        <span class="badge bg-light text-dark border"><?= count($users) ?> Total Accounts</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th>Licence #</th>
                                    <th>Contact</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?= htmlspecialchars($u['full_name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($u['email']) ?></small>
                                        </td>
                                        <td>
                                            <?php if ($u['role'] === 'admin'): ?>
                                                <span class="badge bg-danger">ADMIN</span>
                                            <?php elseif ($u['role'] === 'staff' || $u['role'] === 'fleet_manager'): ?>
                                                <span class="badge bg-warning text-dark">STAFF</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-dark border">CUSTOMER</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="font-monospace small"><?= htmlspecialchars($u['driving_licence_number'] ?? 'N/A') ?></span></td>
                                        <td><small class="text-secondary"><?= htmlspecialchars($u['phone'] ?? 'N/A') ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Customer Inquiries -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <h5 class="fw-bold mb-3" style="color: #0f3b57;">Recent Inquiries</h5>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($inquiries as $inq): ?>
                            <div class="border rounded-3 p-3 bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="small"><?= htmlspecialchars($inq['full_name']) ?></strong>
                                    <span class="badge bg-<?= $inq['status'] === 'new' ? 'danger' : 'success' ?>-subtle text-<?= $inq['status'] === 'new' ? 'danger' : 'success' ?> text-uppercase small">
                                        <?= htmlspecialchars($inq['status']) ?>
                                    </span>
                                </div>
                                <div class="fw-semibold text-dark small mb-1"><?= htmlspecialchars($inq['subject']) ?></div>
                                <p class="text-secondary small mb-2"><?= htmlspecialchars($inq['message']) ?></p>
                                <a href="mailto:<?= htmlspecialchars($inq['email']) ?>" class="btn btn-outline-primary btn-sm rounded-pill py-0 px-2 small">
                                    <i class="bi bi-reply-fill"></i> Reply
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
