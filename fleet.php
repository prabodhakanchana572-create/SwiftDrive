<?php
/**
 * SwiftDrive Rentals - Full Fleet Catalogue
 * Negombo, Sri Lanka
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Our Fleet - Self-Drive Car Rentals in Negombo, Sri Lanka';

// Filter parameters
$cat_filter = $_GET['category'] ?? '';
$trans_filter = $_GET['transmission'] ?? '';
$sort = $_GET['sort'] ?? 'price_asc';

// Build query with prepared statements if DB is connected
$vehicles = [];
if (has_db_connection()) {
    $sql = "SELECT * FROM vehicles WHERE 1=1";
    $types = "";
    $params = [];

    if (!empty($cat_filter) && $cat_filter !== 'all') {
        $sql .= " AND category = ?";
        $types .= "s";
        $params[] = $cat_filter;
    }
    if (!empty($trans_filter)) {
        $sql .= " AND transmission = ?";
        $types .= "s";
        $params[] = $trans_filter;
    }

    if ($sort === 'price_desc') {
        $sql .= " ORDER BY price_per_day DESC";
    } else {
        $sql .= " ORDER BY price_per_day ASC";
    }

    $vehicles = db_fetch_all($sql, $types, $params);
}

// Fallback all 13 vehicles across all 5 categories
if (empty($vehicles)) {
    $all_seed = [
        ['id'=>1, 'make'=>'Suzuki', 'model'=>'WagonR', 'category'=>'economy', 'transmission'=>'Automatic', 'fuel_type'=>'Hybrid', 'seats'=>4, 'price_per_day'=>6500.00, 'price_per_week'=>39000.00, 'image_url'=>'assets/vehicles/wagonr.png', 'available'=>1, 'units_available'=>4],
        ['id'=>2, 'make'=>'Toyota', 'model'=>'Corolla Axio', 'category'=>'economy', 'transmission'=>'Automatic', 'fuel_type'=>'Hybrid', 'seats'=>5, 'price_per_day'=>9500.00, 'price_per_week'=>57000.00, 'image_url'=>'assets/vehicles/axio.png', 'available'=>1, 'units_available'=>3],
        ['id'=>3, 'make'=>'Toyota', 'model'=>'Prius Alpha', 'category'=>'economy', 'transmission'=>'Automatic', 'fuel_type'=>'Hybrid', 'seats'=>5, 'price_per_day'=>11000.00, 'price_per_week'=>66000.00, 'image_url'=>'assets/vehicles/prius.png', 'available'=>1, 'units_available'=>2],
        ['id'=>4, 'make'=>'Honda', 'model'=>'CR-V', 'category'=>'suv', 'transmission'=>'Automatic', 'fuel_type'=>'Petrol', 'seats'=>5, 'price_per_day'=>18500.00, 'price_per_week'=>111000.00, 'image_url'=>'assets/vehicles/crv.png', 'available'=>1, 'units_available'=>1],
        ['id'=>5, 'make'=>'Toyota', 'model'=>'Rush', 'category'=>'suv', 'transmission'=>'Automatic', 'fuel_type'=>'Petrol', 'seats'=>7, 'price_per_day'=>15500.00, 'price_per_week'=>93000.00, 'image_url'=>'assets/vehicles/rush.png', 'available'=>1, 'units_available'=>3],
        ['id'=>6, 'make'=>'Toyota', 'model'=>'Land Cruiser Prado', 'category'=>'suv', 'transmission'=>'Automatic', 'fuel_type'=>'Diesel', 'seats'=>7, 'price_per_day'=>36000.00, 'price_per_week'=>216000.00, 'image_url'=>'assets/vehicles/prado.png', 'available'=>1, 'units_available'=>1],
        ['id'=>7, 'make'=>'Toyota', 'model'=>'KDH Van', 'category'=>'van', 'transmission'=>'Automatic', 'fuel_type'=>'Diesel', 'seats'=>10, 'price_per_day'=>19500.00, 'price_per_week'=>117000.00, 'image_url'=>'assets/vehicles/kdh.png', 'available'=>1, 'units_available'=>3],
        ['id'=>8, 'make'=>'Nissan', 'model'=>'Caravan NV350', 'category'=>'van', 'transmission'=>'Automatic', 'fuel_type'=>'Diesel', 'seats'=>12, 'price_per_day'=>22000.00, 'price_per_week'=>132000.00, 'image_url'=>'assets/vehicles/caravan.png', 'available'=>1, 'units_available'=>2],
        ['id'=>9, 'make'=>'Mercedes-Benz', 'model'=>'C 200', 'category'=>'luxury', 'transmission'=>'Automatic', 'fuel_type'=>'Petrol', 'seats'=>5, 'price_per_day'=>27000.00, 'price_per_week'=>162000.00, 'image_url'=>'assets/vehicles/c200.png', 'available'=>1, 'units_available'=>1],
        ['id'=>10, 'make'=>'BMW', 'model'=>'520d M Sport', 'category'=>'luxury', 'transmission'=>'Automatic', 'fuel_type'=>'Diesel', 'seats'=>5, 'price_per_day'=>32000.00, 'price_per_week'=>192000.00, 'image_url'=>'assets/vehicles/bmw5.png', 'available'=>1, 'units_available'=>1],
        ['id'=>11, 'make'=>'Hyundai', 'model'=>'Ioniq 5 EV', 'category'=>'ev', 'transmission'=>'Automatic', 'fuel_type'=>'Electric', 'seats'=>5, 'price_per_day'=>21000.00, 'price_per_week'=>126000.00, 'image_url'=>'assets/vehicles/ioniq5.png', 'available'=>1, 'units_available'=>2],
        ['id'=>12, 'make'=>'MG', 'model'=>'ZS EV', 'category'=>'ev', 'transmission'=>'Automatic', 'fuel_type'=>'Electric', 'seats'=>5, 'price_per_day'=>16000.00, 'price_per_week'=>96000.00, 'image_url'=>'assets/vehicles/mgzsev.png', 'available'=>1, 'units_available'=>3],
        ['id'=>13, 'make'=>'Nissan', 'model'=>'Leaf e+', 'category'=>'ev', 'transmission'=>'Automatic', 'fuel_type'=>'Electric', 'seats'=>5, 'price_per_day'=>13500.00, 'price_per_week'=>81000.00, 'image_url'=>'assets/vehicles/leaf.png', 'available'=>1, 'units_available'=>2],
    ];

    $vehicles = array_filter($all_seed, function($item) use ($cat_filter, $trans_filter) {
        if (!empty($cat_filter) && $cat_filter !== 'all' && $item['category'] !== $cat_filter) {
            return false;
        }
        if (!empty($trans_filter) && $item['transmission'] !== $trans_filter) {
            return false;
        }
        return true;
    });

    usort($vehicles, function($a, $b) use ($sort) {
        return ($sort === 'price_desc') 
            ? ($b['price_per_day'] <=> $a['price_per_day'])
            : ($a['price_per_day'] <=> $b['price_per_day']);
    });
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="main-content py-4">
    <div class="container">
        
        <!-- Fleet Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span style="width: 8px; height: 8px; background-color: #e5933a; border-radius: 50%; display: inline-block;"></span>
                    <span class="text-uppercase fw-bold text-muted small" style="letter-spacing: 0.1em;">THE FLEET</span>
                </div>
                <h1 class="fw-bold mb-1" style="font-size: 2.2rem; color: #0f3b57;">Find the right ride</h1>
                <p class="text-secondary mb-0">From city runabouts to vans with room for the whole group.</p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fs-6 fw-semibold">
                    <i class="bi bi-geo-alt me-1 text-primary"></i> Pickup in Negombo
                </span>
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fs-6 fw-semibold">
                    <i class="bi bi-airplane me-1 text-primary"></i> 24/7 BIA Airport
                </span>
            </div>
        </div>

        <!-- Filter & Control Bar -->
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
            <div class="row g-3 align-items-center">
                <div class="col-lg-8">
                    <div class="filter-pills-container">
                        <a href="fleet.php?category=all" class="filter-pill <?= (empty($cat_filter) || $cat_filter === 'all') ? 'active' : '' ?>">All vehicles</a>
                        <a href="fleet.php?category=economy" class="filter-pill <?= $cat_filter === 'economy' ? 'active' : '' ?>">Economy</a>
                        <a href="fleet.php?category=suv" class="filter-pill <?= $cat_filter === 'suv' ? 'active' : '' ?>">SUVs</a>
                        <a href="fleet.php?category=van" class="filter-pill <?= $cat_filter === 'van' ? 'active' : '' ?>">Vans</a>
                        <a href="fleet.php?category=luxury" class="filter-pill <?= $cat_filter === 'luxury' ? 'active' : '' ?>">Luxury</a>
                        <a href="fleet.php?category=ev" class="filter-pill <?= $cat_filter === 'ev' ? 'active' : '' ?>">EVs (Electric)</a>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end d-flex justify-content-lg-end align-items-center gap-2">
                    <label class="small text-secondary fw-semibold">Sort by:</label>
                    <select class="form-select form-select-sm w-auto rounded-3" onchange="location = this.value;">
                        <option value="fleet.php?category=<?= urlencode($cat_filter) ?>&sort=price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="fleet.php?category=<?= urlencode($cat_filter) ?>&sort=price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-muted small fw-medium" id="fleet_count_display">
                Showing <?= count($vehicles) ?> vehicles
            </span>
            <span class="text-muted small">
                All rentals include 100 km/day free mileage, 24/7 breakdown recovery & standard CDW.
            </span>
        </div>

        <!-- Vehicle Grid -->
        <div class="row g-4" id="fleet_grid">
            <?php foreach ($vehicles as $v): ?>
                <?php 
                $is_limited = ($v['units_available'] <= 1);
                $full_title = htmlspecialchars($v['make'] . ' ' . $v['model']);
                $cat_label = strtoupper($v['category']);
                $day_rate = number_format($v['price_per_day'], 0);
                $week_rate = number_format($v['price_per_week'], 0);
                ?>
                <div class="col-lg-4 col-md-6 js-vehicle-item" data-category="<?= htmlspecialchars($v['category']) ?>">
                    <div class="vehicle-card">
                        <div class="vehicle-card-img-wrap">
                            <?php if ($is_limited): ?>
                                <div class="status-pill status-limited">
                                    <span class="status-dot"></span>
                                    <span>Limited availability</span>
                                </div>
                            <?php else: ?>
                                <div class="status-pill status-available">
                                    <span class="status-dot"></span>
                                    <span>Available (<?= (int)$v['units_available'] ?> left)</span>
                                </div>
                            <?php endif; ?>

                            <img src="<?= htmlspecialchars($v['image_url']) ?>" alt="<?= $full_title ?>" class="vehicle-card-img">
                        </div>

                        <div class="vehicle-card-body">
                            <span class="vehicle-category-sub"><?= $cat_label ?></span>
                            <h3 class="vehicle-name-title"><?= $full_title ?></h3>

                            <div class="vehicle-specs-row">
                                <span class="spec-item"><i class="bi bi-person"></i> <?= (int)$v['seats'] ?> seats</span>
                                <span class="spec-item"><i class="bi bi-gear"></i> <?= htmlspecialchars($v['transmission']) ?></span>
                                <span class="spec-item"><i class="bi bi-fuel-pump"></i> <?= htmlspecialchars($v['fuel_type']) ?></span>
                            </div>

                            <div class="vehicle-pricing-row">
                                <div>
                                    <span class="price-label">PER DAY</span>
                                    <span class="price-val-day">LKR <?= $day_rate ?></span>
                                </div>
                                <div class="text-end">
                                    <span class="price-label">PER WEEK</span>
                                    <span class="price-val-week">LKR <?= $week_rate ?></span>
                                </div>
                            </div>

                            <a href="booking.php?vehicle_id=<?= (int)$v['id'] ?>" class="btn-reserve-vehicle">
                                <span>Reserve Vehicle</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
