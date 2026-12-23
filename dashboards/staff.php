<?php
/**
 * SwiftDrive Rentals - Staff Operations Dashboard
 * Negombo & BIA Airport Handover Operations
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Auto-switch to staff if demoing
if (!is_logged_in() || !has_role(['staff', 'fleet_manager', 'admin'])) {
    login_user([
        'id' => 2,
        'full_name' => 'Dilshan Fernando (Staff)',
        'email' => 'staff@swiftdrive.lk',
        'role' => 'staff',
        'driving_licence_number' => 'WP-B884210'
    ]);
}

$page_title = 'Staff Operations Dashboard - SwiftDrive Negombo';

// Handle booking status updates from staff buttons
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_booking_id'])) {
    $b_id = (int)$_POST['action_booking_id'];
    $new_status = $_POST['new_status'] ?? 'active';

    if (has_db_connection()) {
        db_execute("UPDATE bookings SET booking_status = ? WHERE id = ?", "si", [$new_status, $b_id]);
    }
    set_flash('success', "Booking #$b_id status changed to " . strtoupper($new_status));
}

// Fetch all bookings for operations
$all_bookings = [];
if (has_db_connection()) {
    $all_bookings = db_fetch_all("
        SELECT b.*, u.full_name as customer_name, u.phone as customer_phone, u.email as customer_email,
               v.make, v.model, v.registration_number, v.category, v.image_url
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN vehicles v ON b.vehicle_id = v.id
        ORDER BY b.pickup_date ASC
    ");
}

if (empty($all_bookings)) {
    $all_bookings = [
        [
            'id' => 1,
            'booking_ref' => 'SWD-2027-0841',
            'customer_name' => 'Nimali Perera',
            'customer_phone' => '+94 76 555 1234',
            'customer_email' => 'customer@swiftdrive.lk',
            'driver_licence_number' => 'WP-B441902',
            'make' => 'Toyota',
            'model' => 'Corolla Axio',
            'registration_number' => 'WP-CAM-8842',
            'pickup_branch' => 'Negombo City Branch',
            'pickup_date' => '2027-01-08',
            'return_date' => '2027-01-17',
            'booking_status' => 'confirmed',
            'payment_status' => 'paid',
            'total_amount' => 85500.00
        ],
        [
            'id' => 2,
            'booking_ref' => 'SWD-2026-1120',
            'customer_name' => 'Marcus Vance',
            'customer_phone' => '+44 7911 123456',
            'customer_email' => 'marcus.vance@gmail.com',
            'driver_licence_number' => 'UK-VANCE-901',
            'make' => 'Honda',
            'model' => 'CR-V',
            'registration_number' => 'WP-CBA-9012',
            'pickup_branch' => 'BIA Bandaranaike International Airport',
            'pickup_date' => '2026-12-24',
            'return_date' => '2026-12-30',
            'booking_status' => 'active',
            'payment_status' => 'paid',
            'total_amount' => 111000.00
        ],
        [
            'id' => 3,
            'booking_ref' => 'SWD-2027-0105',
            'customer_name' => 'Sarah Jenkins',
            'customer_phone' => '+61 400 987654',
            'customer_email' => 'sarah.j@outlook.com.au',
            'driver_licence_number' => 'AUS-88129-NSW',
            'make' => 'Hyundai',
            'model' => 'Ioniq 5 EV',
            'registration_number' => 'WP-CBK-6612',
            'pickup_branch' => 'Negombo City Branch',
            'pickup_date' => '2027-02-01',
            'return_date' => '2027-02-05',
            'booking_status' => 'confirmed',
            'payment_status' => 'unpaid',
            'total_amount' => 84000.00
        ]
    ];
}

require_once __DIR__ . '/../includes/header.php';
?>

<main class="main-content py-4">
    <div class="container">
        
        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
            <div>
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill small fw-bold mb-1">STAFF OPERATIONS</span>
                <h1 class="fw-bold mb-1" style="font-size: 2.2rem; color: #0f3b57;">Negombo & BIA Dispatch Desk</h1>
                <p class="text-secondary mb-0">Vehicle handovers, key management, licence verification, and return inspections.</p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="fleet_manage.php" class="btn btn-outline-primary rounded-pill px-3">
                    <i class="bi bi-car-front"></i> Fleet Manager
                </a>
                <a href="admin.php" class="btn btn-outline-danger rounded-pill px-3">
                    <i class="bi bi-speedometer2"></i> Super Admin
                </a>
            </div>
        </div>

        <!-- Operations Queue Table -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0" style="color: #0f3b57;">Current Dispatch Queue</h4>
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">Total: <?= count($all_bookings) ?> Assignments</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Ref Code</th>
                            <th>Customer & Licence</th>
                            <th>Vehicle & Reg No</th>
                            <th>Branch & Trip Dates</th>
                            <th>Status</th>
                            <th class="text-end">Staff Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_bookings as $b): ?>
                            <tr>
                                <td>
                                    <strong class="text-primary font-monospace"><?= htmlspecialchars($b['booking_ref']) ?></strong>
                                    <div class="small text-muted">LKR <?= number_format($b['total_amount'], 0) ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($b['customer_name']) ?></div>
                                    <div class="small text-secondary"><i class="bi bi-telephone"></i> <?= htmlspecialchars($b['customer_phone']) ?></div>
                                    <span class="badge bg-info-subtle text-info border">
                                        <i class="bi bi-card-heading"></i> <?= htmlspecialchars($b['driver_licence_number']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($b['make'] . ' ' . $b['model']) ?></div>
                                    <span class="badge bg-secondary-subtle text-dark border font-monospace">
                                        <?= htmlspecialchars($b['registration_number']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-dark"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= htmlspecialchars($b['pickup_branch']) ?></div>
                                    <div class="small text-muted"><?= htmlspecialchars($b['pickup_date']) ?> &rarr; <?= htmlspecialchars($b['return_date']) ?></div>
                                </td>
                                <td>
                                    <?php if ($b['booking_status'] === 'active'): ?>
                                        <span class="badge bg-primary text-white px-2 py-1"><i class="bi bi-broadcast me-1"></i>On Road (Active)</span>
                                    <?php elseif ($b['booking_status'] === 'confirmed'): ?>
                                        <span class="badge bg-warning text-dark px-2 py-1"><i class="bi bi-clock-history me-1"></i>Confirmed / Ready</span>
                                    <?php else: ?>
                                        <span class="badge bg-success text-white px-2 py-1"><i class="bi bi-check2 me-1"></i>Completed</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <form action="staff.php" method="POST" class="d-inline-flex gap-1 justify-content-end">
                                        <input type="hidden" name="action_booking_id" value="<?= (int)$b['id'] ?>">
                                        <?php if ($b['booking_status'] === 'confirmed'): ?>
                                            <input type="hidden" name="new_status" value="active">
                                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">
                                                <i class="bi bi-key-fill me-1"></i> Handover Key
                                            </button>
                                        <?php elseif ($b['booking_status'] === 'active'): ?>
                                            <input type="hidden" name="new_status" value="completed">
                                            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">
                                                <i class="bi bi-check2-all me-1"></i> Mark Returned
                                            </button>
                                        <?php else: ?>
                                            <span class="text-muted small">Checked In</span>
                                        <?php endif; ?>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
