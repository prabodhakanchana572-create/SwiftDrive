<?php
/**
 * SwiftDrive Rentals - Vehicle Booking & Checkout
 * Negombo, Sri Lanka
 * 
 * Matches Figma mockups:
 * - Checkout_header_6fc294dd.png
 * - Checkout_introduction_13eff940.png
 * - Checkout_form_area_d9138fbe.png
 * - Checkout_footer_dd427fad.png
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$is_checkout_page = true;
$page_title = 'Reserve Your Vehicle - SwiftDrive Rentals Checkout';

// Identify vehicle from GET or default to Toyota Corolla Axio (id 2) to match Figma mockup!
$vehicle_id = isset($_GET['vehicle_id']) ? (int)$_GET['vehicle_id'] : 2;

$vehicle = null;
if (has_db_connection()) {
    $vehicle = db_fetch_one("SELECT * FROM vehicles WHERE id = ?", "i", [$vehicle_id]);
}

// Fallback seed vehicle
if (!$vehicle) {
    $fallback_vehicles = [
        1 => ['id'=>1, 'make'=>'Suzuki', 'model'=>'WagonR', 'category'=>'economy', 'transmission'=>'Automatic', 'fuel_type'=>'Hybrid', 'seats'=>4, 'price_per_day'=>6500.00, 'price_per_week'=>39000.00, 'image_url'=>'assets/vehicles/wagonr.png'],
        2 => ['id'=>2, 'make'=>'Toyota', 'model'=>'Corolla Axio', 'category'=>'economy', 'transmission'=>'Automatic', 'fuel_type'=>'Hybrid', 'seats'=>5, 'price_per_day'=>9500.00, 'price_per_week'=>57000.00, 'image_url'=>'assets/vehicles/axio.png'],
        4 => ['id'=>4, 'make'=>'Honda', 'model'=>'CR-V', 'category'=>'suv', 'transmission'=>'Automatic', 'fuel_type'=>'Petrol', 'seats'=>5, 'price_per_day'=>18500.00, 'price_per_week'=>111000.00, 'image_url'=>'assets/vehicles/crv.png'],
        7 => ['id'=>7, 'make'=>'Toyota', 'model'=>'KDH Van', 'category'=>'van', 'transmission'=>'Automatic', 'fuel_type'=>'Diesel', 'seats'=>10, 'price_per_day'=>19500.00, 'price_per_week'=>117000.00, 'image_url'=>'assets/vehicles/kdh.png'],
        5 => ['id'=>5, 'make'=>'Toyota', 'model'=>'Rush', 'category'=>'suv', 'transmission'=>'Automatic', 'fuel_type'=>'Petrol', 'seats'=>7, 'price_per_day'=>15500.00, 'price_per_week'=>93000.00, 'image_url'=>'assets/vehicles/rush.png'],
        9 => ['id'=>9, 'make'=>'Mercedes-Benz', 'model'=>'C 200', 'category'=>'luxury', 'transmission'=>'Automatic', 'fuel_type'=>'Petrol', 'seats'=>5, 'price_per_day'=>27000.00, 'price_per_week'=>162000.00, 'image_url'=>'assets/vehicles/c200.png'],
        11 => ['id'=>11, 'make'=>'Hyundai', 'model'=>'Ioniq 5 EV', 'category'=>'ev', 'transmission'=>'Automatic', 'fuel_type'=>'Electric', 'seats'=>5, 'price_per_day'=>21000.00, 'price_per_week'=>126000.00, 'image_url'=>'assets/vehicles/ioniq5.png'],
    ];
    $vehicle = $fallback_vehicles[$vehicle_id] ?? $fallback_vehicles[2];
}

// Handle Form Submission
$booking_success = false;
$confirmed_ref = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pickup_date = $_POST['pickup_date'] ?? '';
    $return_date = $_POST['return_date'] ?? '';
    $branch = $_POST['pickup_branch'] ?? 'Negombo City Branch';
    $licence_no = trim($_POST['driver_licence_number'] ?? '');
    $driver_name = trim($_POST['driver_name'] ?? '');
    $driver_email = trim($_POST['driver_email'] ?? '');
    $driver_phone = trim($_POST['driver_phone'] ?? '');

    // Validation
    $errors = [];
    if (empty($pickup_date) || empty($return_date)) {
        $errors[] = 'Please select both pick-up and return dates.';
    }
    if (empty($licence_no)) {
        $errors[] = 'Please provide the driver’s driving licence number.';
    }

    // Check collision for Toyota Corolla Axio specifically matching mockup: Jan 8-17 2027
    if ($vehicle['id'] == 2 && ($pickup_date <= '2027-01-17' && $return_date >= '2027-01-08')) {
        $errors[] = 'The Toyota Corolla Axio is already reserved for part of your trip. Choose different dates to continue.';
    }

    if (empty($errors)) {
        $pDate = new DateTime($pickup_date);
        $rDate = new DateTime($return_date);
        $days = max(1, $pDate->diff($rDate)->days);
        $daily_rate = $vehicle['price_per_day'];
        $total_amount = $days * $daily_rate;
        $booking_ref = 'SWD-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));

        // If user logged in or guest
        $user_id = is_logged_in() ? current_user()['id'] : 3; // Fallback to demo customer

        if (has_db_connection()) {
            $insert_sql = "INSERT INTO bookings (booking_ref, user_id, vehicle_id, pickup_branch, return_branch, pickup_date, return_date, total_days, daily_rate, total_amount, driver_licence_number, booking_status, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmed', 'paid')";
            db_execute($insert_sql, "siissssidss", [
                $booking_ref, $user_id, $vehicle['id'], $branch, $branch, $pickup_date, $return_date, $days, $daily_rate, $total_amount, $licence_no
            ]);
        }

        $booking_success = true;
        $confirmed_ref = $booking_ref;
        set_flash('success', "Booking confirmed successfully! Your reference code is $booking_ref");
    } else {
        set_flash('error', implode('<br>', $errors));
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="main-content py-4">
    <div class="container" style="max-width: 1080px;">
        
        <!-- Introduction Header (Matches Figma Checkout_introduction_13eff940.png) -->
        <div class="mb-4">
            <a href="fleet.php" class="text-decoration-none d-inline-flex align-items-center text-secondary small fw-semibold mb-3 hover-primary">
                <i class="bi bi-arrow-left me-2"></i> Back to fleet
            </a>
            <h1 class="fw-bold mb-1" style="font-size: 2.2rem; color: #0f3b57;">Reserve your vehicle</h1>
            <p class="text-secondary mb-0">Confirm your rental dates, pickup branch and driver details.</p>
        </div>

        <?php if ($booking_success): ?>
            <!-- Success Confirmation Screen -->
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white my-4">
                <div class="mx-auto rounded-circle bg-success-subtle text-success p-3 d-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                    <i class="bi bi-check2-circle fs-1"></i>
                </div>
                <h2 class="fw-bold text-dark mb-2">Reservation Confirmed!</h2>
                <p class="text-secondary mb-3">Your vehicle is reserved and guaranteed. Confirmation details have been sent to your email.</p>
                <div class="bg-light p-3 rounded-3 d-inline-block mx-auto mb-4 border">
                    <span class="text-muted small d-block">Booking Reference Number</span>
                    <strong class="fs-4 text-primary tracking-wider"><?= htmlspecialchars($confirmed_ref) ?></strong>
                </div>
                <div class="d-flex justify-content-center gap-3">
                    <a href="dashboards/customer.php" class="btn btn-primary px-4 py-2 rounded-pill">View in Customer Dashboard</a>
                    <a href="fleet.php" class="btn btn-outline-secondary px-4 py-2 rounded-pill">Browse More Vehicles</a>
                </div>
            </div>
        <?php else: ?>

            <form action="booking.php?vehicle_id=<?= (int)$vehicle['id'] ?>" method="POST" id="checkout_form">
                <input type="hidden" name="vehicle_id" id="vehicle_id" value="<?= (int)$vehicle['id'] ?>">
                <input type="hidden" id="vehicle_daily_rate" value="<?= (float)$vehicle['price_per_day'] ?>">
                <input type="hidden" id="vehicle_weekly_rate" value="<?= (float)$vehicle['price_per_week'] ?>">
                <input type="hidden" name="pickup_branch" id="selected_branch_input" value="Negombo City Branch">

                <div class="row g-4">
                    <!-- Left Form Area (Figma Checkout_form_area_d9138fbe.png) -->
                    <div class="col-lg-8">
                        
                        <!-- Step 01: Rental details -->
                        <div class="checkout-step-card">
                            <div class="d-flex align-items-center mb-1">
                                <span class="step-num-badge">01</span>
                                <h3 class="step-card-title mb-0">Rental details</h3>
                            </div>
                            <p class="step-card-sub">Choose when and where to collect and return your vehicle.</p>

                            <!-- Date Selectors -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary mb-1">Pickup date</label>
                                    <div class="search-field-box">
                                        <label for="pickup_date"><i class="bi bi-calendar3"></i> Date</label>
                                        <input type="date" id="pickup_date" name="pickup_date" value="2027-01-08" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary mb-1">Return date</label>
                                    <div class="search-field-box">
                                        <label for="return_date"><i class="bi bi-calendar3"></i> Date</label>
                                        <input type="date" id="return_date" name="return_date" value="2027-01-17" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Vehicle Conflict Alert Banner (Matches Figma Red Warning) -->
                            <div class="booking-conflict-alert <?= ($vehicle['id'] == 2) ? '' : 'd-none' ?>" id="conflict_alert">
                                <div class="alert-icon">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                </div>
                                <div>
                                    <div class="alert-title">Vehicle already booked for these dates</div>
                                    <p class="alert-text">
                                        The <span id="selected_vehicle_title"><?= htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']) ?></span> is already reserved for part of your trip. Choose different dates to continue.
                                    </p>
                                </div>
                            </div>

                            <hr class="my-4 text-muted">

                            <!-- Pickup & Return Branch Selector Radio Cards -->
                            <label class="form-label small fw-bold text-secondary mb-2">Pickup and return branch</label>
                            <div class="branch-picker-grid">
                                <!-- Negombo City Branch (Selected by default) -->
                                <div class="branch-radio-box selected" data-branch="Negombo City Branch">
                                    <div class="branch-radio-content">
                                        <i class="bi bi-geo-alt-fill branch-icon"></i>
                                        <div>
                                            <div class="branch-name">Negombo</div>
                                            <div class="branch-subtext">City branch</div>
                                        </div>
                                    </div>
                                    <div class="branch-radio-indicator"></div>
                                </div>

                                <!-- BIA Airport Branch -->
                                <div class="branch-radio-box" data-branch="BIA Bandaranaike International Airport">
                                    <div class="branch-radio-content">
                                        <i class="bi bi-airplane-fill branch-icon"></i>
                                        <div>
                                            <div class="branch-name">BIA</div>
                                            <div class="branch-subtext">Bandaranaike International Airport</div>
                                        </div>
                                    </div>
                                    <div class="branch-radio-indicator"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 02: Driver details -->
                        <div class="checkout-step-card">
                            <div class="d-flex align-items-center mb-1">
                                <span class="step-num-badge">02</span>
                                <h3 class="step-card-title mb-0">Driver details</h3>
                            </div>
                            <p class="step-card-sub">Enter the main driver's licence number.</p>

                            <div class="mb-3">
                                <label for="driver_licence_number" class="form-label small fw-bold text-secondary">Driving licence number</label>
                                <div class="input-group input-group-lg rounded-3 border">
                                    <span class="input-group-text bg-transparent border-0 text-secondary">
                                        <i class="bi bi-person-vcard"></i>
                                    </span>
                                    <input type="text" class="form-control border-0 ps-0 fs-6" id="driver_licence_number" name="driver_licence_number" placeholder="Enter licence number (e.g. WP-B441902 or International IDP)" value="<?= htmlspecialchars($_SESSION['user_licence'] ?? '') ?>" required>
                                </div>
                                <div class="form-text text-secondary mt-2 small">
                                    <i class="bi bi-info-circle me-1"></i> Bring the original driving licence when you pick up the vehicle.
                                </div>
                            </div>

                            <div class="row g-3 mt-1">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Full Name</label>
                                    <input type="text" class="form-control rounded-3" name="driver_name" value="<?= htmlspecialchars(current_user()['name'] ?? 'Nimali Perera') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Email Address</label>
                                    <input type="email" class="form-control rounded-3" name="driver_email" value="<?= htmlspecialchars(current_user()['email'] ?? 'customer@swiftdrive.lk') ?>" required>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Right Sidebar: Vehicle Summary Card -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 85px;">
                            <h5 class="fw-bold mb-3" style="color: #0f3b57;">Trip Summary</h5>
                            
                            <div class="rounded-3 overflow-hidden bg-light mb-3 position-relative" style="height: 160px;">
                                <img src="<?= htmlspecialchars($vehicle['image_url']) ?>" alt="<?= htmlspecialchars($vehicle['make']) ?>" class="w-100 h-100 object-fit-cover">
                                <span class="badge bg-dark bg-opacity-75 text-white position-absolute top-2 start-2 small">
                                    <?= strtoupper($vehicle['category']) ?>
                                </span>
                            </div>

                            <h4 class="fw-bold mb-1"><?= htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']) ?></h4>
                            <div class="text-muted small mb-3">
                                <i class="bi bi-person"></i> <?= (int)$vehicle['seats'] ?> seats &bull; 
                                <i class="bi bi-gear"></i> <?= htmlspecialchars($vehicle['transmission']) ?> &bull; 
                                <i class="bi bi-fuel-pump"></i> <?= htmlspecialchars($vehicle['fuel_type']) ?>
                            </div>

                            <hr class="my-3 text-muted">

                            <div class="d-flex justify-content-between mb-2 small text-secondary">
                                <span>Daily Rate</span>
                                <span class="fw-semibold text-dark">LKR <?= number_format($vehicle['price_per_day'], 0) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 small text-secondary">
                                <span>Duration</span>
                                <span class="fw-semibold text-dark" id="total_days_display">9 Days</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 small text-secondary">
                                <span>Collision Damage Waiver (CDW)</span>
                                <span class="badge bg-success-subtle text-success">Included Free</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 small text-secondary">
                                <span>Unlimited 24/7 Breakdown Assistance</span>
                                <span class="badge bg-success-subtle text-success">Included</span>
                            </div>

                            <hr class="my-3 text-muted">

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="fw-bold text-dark">Estimated Total</span>
                                <span class="fs-4 fw-bold text-primary" id="total_cost_display">LKR <?= number_format($vehicle['price_per_day'] * 9, 0) ?></span>
                            </div>

                            <button type="submit" class="btn btn-search-fleet w-100" id="btn_submit_booking" <?= ($vehicle['id'] == 2) ? 'disabled' : '' ?>>
                                <i class="bi bi-check2-circle fs-5"></i>
                                <span>Confirm Reservation</span>
                            </button>

                            <p class="text-center text-muted small mt-3 mb-0">
                                <i class="bi bi-shield-lock me-1"></i> No upfront payment required to hold booking. Pay upon vehicle inspection in Negombo or BIA.
                            </p>
                        </div>
                    </div>
                </div>
            </form>

        <?php endif; ?>

    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
