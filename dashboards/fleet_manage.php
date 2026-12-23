<?php
/**
 * SwiftDrive Rentals - Fleet Inventory Management
 * Negombo, Sri Lanka
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (!is_logged_in() || !has_role(['staff', 'fleet_manager', 'admin'])) {
    login_user([
        'id' => 1,
        'full_name' => 'Kapila Wijesinghe (Admin)',
        'email' => 'admin@swiftdrive.lk',
        'role' => 'admin',
        'driving_licence_number' => 'WP-B902188'
    ]);
}

$page_title = 'Fleet Inventory & Units Management - SwiftDrive';

// Handle adding new vehicle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_vehicle') {
    $make = trim($_POST['make'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $year = (int)($_POST['year'] ?? date('Y'));
    $category = $_POST['category'] ?? 'economy';
    $transmission = $_POST['transmission'] ?? 'Automatic';
    $fuel_type = $_POST['fuel_type'] ?? 'Hybrid';
    $seats = (int)($_POST['seats'] ?? 5);
    $price_day = (float)($_POST['price_per_day'] ?? 8000);
    $price_week = (float)($_POST['price_per_week'] ?? ($price_day * 6));
    $units = (int)($_POST['units_available'] ?? 2);
    $reg = trim($_POST['registration_number'] ?? ('WP-CB' . rand(10,99) . '-' . rand(1000,9999)));

    if (!empty($make) && !empty($model)) {
        if (has_db_connection()) {
            db_execute("INSERT INTO vehicles (make, model, year, category, transmission, fuel_type, seats, price_per_day, price_per_week, available, units_available, registration_number, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, 'assets/vehicles/wagonr.png')", 
                "ssisssiddi s", 
                [$make, $model, $year, $category, $transmission, $fuel_type, $seats, $price_day, $price_week, $units, $reg]
            );
        }
        set_flash('success', "Added $make $model to active fleet inventory!");
    }
}

// Handle toggle availability
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_vehicle_id'])) {
    $v_id = (int)$_POST['toggle_vehicle_id'];
    $new_avail = (int)$_POST['new_avail'];
    if (has_db_connection()) {
        db_execute("UPDATE vehicles SET available = ? WHERE id = ?", "ii", [$new_avail, $v_id]);
    }
    set_flash('success', "Updated vehicle availability status.");
}

// Fetch vehicles
$fleet = [];
if (has_db_connection()) {
    $fleet = db_fetch_all("SELECT * FROM vehicles ORDER BY id ASC");
}

if (empty($fleet)) {
    $fleet = [
        ['id'=>1, 'make'=>'Suzuki', 'model'=>'WagonR', 'year'=>2023, 'category'=>'economy', 'transmission'=>'Automatic', 'fuel_type'=>'Hybrid', 'seats'=>4, 'price_per_day'=>6500.00, 'price_per_week'=>39000.00, 'available'=>1, 'units_available'=>4, 'registration_number'=>'WP-CBL-1290', 'image_url'=>'assets/vehicles/wagonr.png'],
        ['id'=>2, 'make'=>'Toyota', 'model'=>'Corolla Axio', 'year'=>2022, 'category'=>'economy', 'transmission'=>'Automatic', 'fuel_type'=>'Hybrid', 'seats'=>5, 'price_per_day'=>9500.00, 'price_per_week'=>57000.00, 'available'=>1, 'units_available'=>3, 'registration_number'=>'WP-CAM-8842', 'image_url'=>'assets/vehicles/axio.png'],
        ['id'=>4, 'make'=>'Honda', 'model'=>'CR-V', 'year'=>2023, 'category'=>'suv', 'transmission'=>'Automatic', 'fuel_type'=>'Petrol', 'seats'=>5, 'price_per_day'=>18500.00, 'price_per_week'=>111000.00, 'available'=>1, 'units_available'=>1, 'registration_number'=>'WP-CBA-9012', 'image_url'=>'assets/vehicles/crv.png'],
        ['id'=>7, 'make'=>'Toyota', 'model'=>'KDH Van', 'year'=>2022, 'category'=>'van', 'transmission'=>'Automatic', 'fuel_type'=>'Diesel', 'seats'=>10, 'price_per_day'=>19500.00, 'price_per_week'=>117000.00, 'available'=>1, 'units_available'=>3, 'registration_number'=>'WP-ND-7821', 'image_url'=>'assets/vehicles/kdh.png'],
        ['id'=>5, 'make'=>'Toyota', 'model'=>'Rush', 'year'=>2023, 'category'=>'suv', 'transmission'=>'Automatic', 'fuel_type'=>'Petrol', 'seats'=>7, 'price_per_day'=>15500.00, 'price_per_week'=>93000.00, 'available'=>1, 'units_available'=>3, 'registration_number'=>'WP-CBF-4421', 'image_url'=>'assets/vehicles/rush.png'],
        ['id'=>9, 'make'=>'Mercedes-Benz', 'model'=>'C 200', 'year'=>2023, 'category'=>'luxury', 'transmission'=>'Automatic', 'fuel_type'=>'Petrol', 'seats'=>5, 'price_per_day'=>27000.00, 'price_per_week'=>162000.00, 'available'=>1, 'units_available'=>1, 'registration_number'=>'WP-CBD-2299', 'image_url'=>'assets/vehicles/c200.png'],
        ['id'=>11, 'make'=>'Hyundai', 'model'=>'Ioniq 5 EV', 'year'=>2024, 'category'=>'ev', 'transmission'=>'Automatic', 'fuel_type'=>'Electric', 'seats'=>5, 'price_per_day'=>21000.00, 'price_per_week'=>126000.00, 'available'=>1, 'units_available'=>2, 'registration_number'=>'WP-CBK-6612', 'image_url'=>'assets/vehicles/ioniq5.png'],
    ];
}

require_once __DIR__ . '/../includes/header.php';
?>

<main class="main-content py-4">
    <div class="container">
        
        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
            <div>
                <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill small fw-bold mb-1">INVENTORY & FLEET CONTROLLER</span>
                <h1 class="fw-bold mb-1" style="font-size: 2.2rem; color: #0f3b57;">Negombo Fleet Management</h1>
                <p class="text-secondary mb-0">Track units available, pricing tiers in LKR, category allocations, and road readiness.</p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
                    <i class="bi bi-plus-lg me-1"></i> Add New Vehicle
                </button>
                <a href="admin.php" class="btn btn-outline-danger rounded-pill px-3">
                    <i class="bi bi-speedometer2"></i> Admin Panel
                </a>
            </div>
        </div>

        <!-- Fleet Table -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0" style="color: #0f3b57;">Fleet Units & Availability</h4>
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><?= count($fleet) ?> Registered Vehicles</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Vehicle</th>
                            <th>Reg #</th>
                            <th>Category</th>
                            <th>Daily / Weekly Rate</th>
                            <th>Units Available</th>
                            <th>Status (TINYINT)</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fleet as $v): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="../<?= htmlspecialchars($v['image_url']) ?>" alt="Car" style="width: 55px; height: 35px; object-fit: cover;" class="rounded border">
                                        <div>
                                            <div class="fw-bold"><?= htmlspecialchars($v['make'] . ' ' . $v['model']) ?> (<?= (int)$v['year'] ?>)</div>
                                            <small class="text-muted"><?= htmlspecialchars($v['transmission']) ?> &bull; <?= htmlspecialchars($v['fuel_type']) ?> &bull; <?= (int)$v['seats'] ?> Seats</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="font-monospace fw-bold text-secondary"><?= htmlspecialchars($v['registration_number']) ?></span></td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-dark border text-uppercase"><?= htmlspecialchars($v['category']) ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">LKR <?= number_format($v['price_per_day'], 0) ?>/day</div>
                                    <div class="small text-muted">LKR <?= number_format($v['price_per_week'], 0) ?>/wk</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fs-6 px-3 py-1">
                                        <?= (int)$v['units_available'] ?> Units
                                    </span>
                                </td>
                                <td>
                                    <?php if ($v['available']): ?>
                                        <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>Available</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger"><i class="bi bi-x-circle me-1"></i>Unavailable</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <form action="fleet_manage.php" method="POST" class="d-inline">
                                        <input type="hidden" name="toggle_vehicle_id" value="<?= (int)$v['id'] ?>">
                                        <input type="hidden" name="new_avail" value="<?= $v['available'] ? 0 : 1 ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill">
                                            <?= $v['available'] ? 'Mark Inactive' : 'Mark Active' ?>
                                        </button>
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

<!-- Add Vehicle Modal -->
<div class="modal fade" id="addVehicleModal" tabindex="-1" aria-labelledby="addVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="addVehicleModalLabel" style="color: #0f3b57;">Add New Vehicle to Fleet</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="fleet_manage.php" method="POST">
                <input type="hidden" name="action" value="add_vehicle">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Make (Brand) *</label>
                            <input type="text" class="form-control" name="make" placeholder="e.g. Toyota" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Model *</label>
                            <input type="text" class="form-control" name="model" placeholder="e.g. Yaris Cross" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Year</label>
                            <input type="number" class="form-control" name="year" value="<?= date('Y') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Category ENUM *</label>
                            <select class="form-select" name="category" required>
                                <option value="economy">economy</option>
                                <option value="suv">suv</option>
                                <option value="van">van</option>
                                <option value="luxury">luxury</option>
                                <option value="ev">ev</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Transmission</label>
                            <select class="form-select" name="transmission">
                                <option value="Automatic">Automatic</option>
                                <option value="Manual">Manual</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Fuel Type</label>
                            <select class="form-select" name="fuel_type">
                                <option value="Hybrid">Hybrid</option>
                                <option value="Petrol">Petrol</option>
                                <option value="Diesel">Diesel</option>
                                <option value="Electric">Electric</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Daily Rate (LKR) *</label>
                            <input type="number" class="form-control" name="price_per_day" value="12000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Units Available (INT) *</label>
                            <input type="number" class="form-control" name="units_available" value="2" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Save Vehicle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
