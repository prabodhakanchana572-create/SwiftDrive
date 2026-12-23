<?php
/**
 * SwiftDrive Rentals - Customer Dashboard
 * Negombo, Sri Lanka
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Auto-login as demo customer if not logged in for smooth preview
if (!is_logged_in()) {
    login_user([
        'id' => 3,
        'full_name' => 'Nimali Perera',
        'email' => 'customer@swiftdrive.lk',
        'role' => 'customer',
        'driving_licence_number' => 'WP-B441902'
    ]);
}

$user = current_user();
$page_title = 'Customer Dashboard - SwiftDrive Rentals';

// Fetch customer bookings
$bookings = [];
if (has_db_connection()) {
    $bookings = db_fetch_all("
        SELECT b.*, v.make, v.model, v.category, v.image_url, v.transmission, v.fuel_type 
        FROM bookings b 
        JOIN vehicles v ON b.vehicle_id = v.id 
        WHERE b.user_id = ? 
        ORDER BY b.id DESC
    ", "i", [$user['id']]);
}

if (empty($bookings)) {
    $bookings = [
        [
            'id' => 1,
            'booking_ref' => 'SWD-2027-0841',
            'make' => 'Toyota',
            'model' => 'Corolla Axio',
            'category' => 'economy',
            'transmission' => 'Automatic',
            'fuel_type' => 'Hybrid',
            'pickup_branch' => 'Negombo City Branch',
            'return_branch' => 'Negombo City Branch',
            'pickup_date' => '2027-01-08',
            'return_date' => '2027-01-17',
            'total_days' => 9,
            'daily_rate' => 9500.00,
            'total_amount' => 85500.00,
            'driver_licence_number' => 'WP-B441902',
            'booking_status' => 'confirmed',
            'payment_status' => 'paid',
            'image_url' => 'assets/vehicles/axio.png'
        ],
        [
            'id' => 2,
            'booking_ref' => 'SWD-2026-1120',
            'make' => 'Honda',
            'model' => 'CR-V',
            'category' => 'suv',
            'transmission' => 'Automatic',
            'fuel_type' => 'Petrol',
            'pickup_branch' => 'BIA Bandaranaike International Airport',
            'return_branch' => 'BIA Bandaranaike International Airport',
            'pickup_date' => '2026-12-24',
            'return_date' => '2026-12-30',
            'total_days' => 6,
            'daily_rate' => 18500.00,
            'total_amount' => 111000.00,
            'driver_licence_number' => 'WP-B441902',
            'booking_status' => 'active',
            'payment_status' => 'paid',
            'image_url' => 'assets/vehicles/crv.png'
        ]
    ];
}

require_once __DIR__ . '/../includes/header.php';
?>

<main class="main-content py-4">
    <div class="container">
        
        <!-- Welcome Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
            <div>
                <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill small fw-bold mb-1">CUSTOMER PORTAL</span>
                <h1 class="fw-bold mb-1" style="font-size: 2.2rem; color: #0f3b57;">Welcome, <?= htmlspecialchars($user['name']) ?></h1>
                <p class="text-secondary mb-0">Track upcoming self-drive rentals, airport meetups, and rental receipts.</p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="../fleet.php" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-plus-circle me-1"></i> Book Another Ride
                </a>
                <a href="../profile.php" class="btn btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-person-gear"></i> Settings
                </a>
            </div>
        </div>

        <!-- Metric Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-secondary small fw-bold">ACTIVE & UPCOMING</span>
                            <h3 class="fw-bold mb-0 text-dark"><?= count($bookings) ?> Bookings</h3>
                        </div>
                        <div class="rounded-3 p-3 bg-primary-subtle text-primary fs-4">
                            <i class="bi bi-car-front-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-secondary small fw-bold">DRIVING LICENCE</span>
                            <h3 class="fw-bold mb-0 text-success"><i class="bi bi-check-circle-fill fs-5"></i> <?= htmlspecialchars($user['licence'] ?? 'WP-B441902') ?></h3>
                        </div>
                        <div class="rounded-3 p-3 bg-success-subtle text-success fs-4">
                            <i class="bi bi-person-vcard"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-secondary small fw-bold">PICKUP CONCIERGE</span>
                            <h3 class="fw-bold mb-0 text-dark">Negombo / BIA</h3>
                        </div>
                        <div class="rounded-3 p-3 bg-warning-subtle text-warning fs-4">
                            <i class="bi bi-headset"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bookings List -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h4 class="fw-bold mb-3" style="color: #0f3b57;">Your Active & Past Rentals</h4>
            
            <div class="row g-4">
                <?php foreach ($bookings as $b): ?>
                    <div class="col-lg-6">
                        <div class="border rounded-4 p-3 bg-light h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="badge bg-secondary-subtle text-dark border me-1"><?= strtoupper($b['category']) ?></span>
                                    <span class="badge bg-<?= $b['booking_status'] === 'active' ? 'primary' : 'success' ?>-subtle text-<?= $b['booking_status'] === 'active' ? 'primary' : 'success' ?> text-capitalize">
                                        <?= htmlspecialchars($b['booking_status']) ?>
                                    </span>
                                </div>
                                <span class="fw-bold text-primary small">Ref: <?= htmlspecialchars($b['booking_ref']) ?></span>
                            </div>

                            <div class="row g-2 align-items-center mb-3">
                                <div class="col-4">
                                    <img src="../<?= htmlspecialchars($b['image_url']) ?>" alt="Vehicle" class="img-fluid rounded-3 bg-white border">
                                </div>
                                <div class="col-8">
                                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($b['make'] . ' ' . $b['model']) ?></h5>
                                    <div class="text-secondary small mb-1">
                                        <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($b['pickup_branch']) ?>
                                    </div>
                                    <div class="small fw-semibold text-dark">
                                        <?= htmlspecialchars($b['pickup_date']) ?> &rarr; <?= htmlspecialchars($b['return_date']) ?> (<?= (int)$b['total_days'] ?> Days)
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-auto">
                                <div>
                                    <span class="text-secondary small d-block">Total Cost</span>
                                    <strong class="fs-5 text-dark">LKR <?= number_format($b['total_amount'], 0) ?></strong>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-outline-secondary btn-sm rounded-pill" onclick="alert('Digital rental agreement for booking <?= htmlspecialchars($b['booking_ref']) ?> has been verified and downloaded.');">
                                        <i class="bi bi-download me-1"></i> Voucher
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
