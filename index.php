<?php
/**
 * SwiftDrive Rentals - Home Page
 * Negombo, Sri Lanka
 * 
 * Requirements:
 * - Sticky top header: SwiftDrive Rentals mark on left, Home / Fleet / Pickup & returns links in center, "Negombo, Sri Lanka" on right.
 * - Dark slate hero card (#0F3D5E) with amber CTA ("Explore the fleet ->"), coastal Sri Lanka road imagery, and rounded corners.
 * - Search bar submitting GET parameters to fleet.php: Pick-up date, Return date, Category (All vehicles + EV), Transmission (Any transmission), and Search fleet button.
 * - JS validation in app.js: block submission if return_date < pickup_date and show a Bootstrap alert.
 * - Homepage Fleet Categories section: ONLY category cards (Economy Cars, SUVs, Vans, Luxury Cars, Electric Vehicles (EV)), arranged 3 on the first row and 2 centered on the second row on desktop.
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'SwiftDrive Rentals - Car Hire in Negombo & BIA Airport, Sri Lanka';

// 5 Core Categories with details & generated images
$fleet_categories = [
    [
        'key' => 'economy',
        'title' => 'Economy Cars',
        'tagline' => 'City Runabouts & Hybrids',
        'desc' => 'Fuel-efficient hybrid hatchbacks and compact sedans perfect for couples, tight Negombo streets, and easy parking.',
        'starting_price' => 'LKR 6,500',
        'fleet_models' => 'Suzuki WagonR, Toyota Axio, Prius Alpha',
        'count' => '3 models',
        'image' => 'assets/categories/economy.jpg',
        'seats' => '4 - 5 seats',
        'icon' => 'bi-car-front'
    ],
    [
        'key' => 'suv',
        'title' => 'SUVs',
        'tagline' => 'Island Touring & Hill Country',
        'desc' => 'High-clearance crossovers and 7-seaters built for scenic Sri Lanka mountain passes, tea plantations, and national parks.',
        'starting_price' => 'LKR 15,500',
        'fleet_models' => 'Toyota Rush 7-Seater, Honda CR-V, Prado',
        'count' => '3 models',
        'image' => 'assets/categories/suv.jpg',
        'seats' => '5 - 7 seats',
        'icon' => 'bi-compass'
    ],
    [
        'key' => 'van',
        'title' => 'Vans',
        'tagline' => 'Family & Group Travel',
        'desc' => 'Spacious 10 and 12-seater passenger vans with dual air conditioning, reclining captain chairs, and heavy luggage space.',
        'starting_price' => 'LKR 19,500',
        'fleet_models' => 'Toyota KDH Super GL, Nissan Caravan NV350',
        'count' => '2 models',
        'image' => 'assets/categories/van.jpg',
        'seats' => '10 - 12 seats',
        'icon' => 'bi-bus-front'
    ],
    [
        'key' => 'luxury',
        'title' => 'Luxury Cars',
        'tagline' => 'Executive & Premium Saloons',
        'desc' => 'Refined German sedans with leather appointments, ambient lighting, and superior highway cruise for discerning travelers.',
        'starting_price' => 'LKR 27,000',
        'fleet_models' => 'Mercedes-Benz C 200, BMW 520d M Sport',
        'count' => '2 models',
        'image' => 'assets/categories/luxury.jpg',
        'seats' => '5 seats',
        'icon' => 'bi-gem'
    ],
    [
        'key' => 'ev',
        'title' => 'Electric Vehicles (EV)',
        'tagline' => 'Zero-Emission Modern Driving',
        'desc' => 'Next-generation electric SUVs with 400km+ single charge range, whisper-quiet ride, and free depot charging.',
        'starting_price' => 'LKR 16,000',
        'fleet_models' => 'Hyundai Ioniq 5, MG ZS EV, Nissan Leaf e+',
        'count' => '3 models',
        'image' => 'assets/categories/ev.jpg',
        'seats' => '5 seats',
        'icon' => 'bi-lightning-charge'
    ]
];

$tomorrow = date('Y-m-d', strtotime('+1 day'));
$default_return = date('Y-m-d', strtotime('+8 days'));

require_once __DIR__ . '/includes/header.php';
?>

<main class="main-content py-4">
    <div class="container">
        
        <!-- Dark Slate Hero Card (#0F3D5E) with Amber CTA and Coastal Sri Lanka Road Imagery -->
        <section class="hero-banner-wrapper mb-4" style="background-color: #0F3D5E;">
            <img src="assets/aistudio/Hero_38211381.png" alt="Sri Lanka Road Trip along the Negombo Coast" class="hero-banner-bg">
            <div class="hero-overlay-gradient"></div>
            <div class="hero-overlay-content">
                <div class="hero-tag">
                    <i class="bi bi-geo-alt-fill text-warning"></i> CAR RENTALS IN NEGOMBO
                </div>
                <h1 class="hero-title">
                    Your Sri Lanka<br>road trip starts here
                </h1>
                <p class="hero-subtitle">
                    Pick up in Negombo and explore at your own pace. Choose from compact hybrids, SUVs, roomy vans, and modern EVs.
                </p>
                <div>
                    <a href="fleet.php" class="btn-hero-explore">
                        <span>Explore the fleet</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Floating Search & Filters Bar with Pick-up date, Return date, Category, Transmission & Validation -->
        <section class="search-bar-card mb-5">
            <form id="fleet_search_form" action="fleet.php" method="GET">
                <div class="row g-3 align-items-center">
                    
                    <!-- Pick-up Date -->
                    <div class="col-lg-3 col-md-6">
                        <div class="search-field-box">
                            <label for="search_pickup_date">
                                <i class="bi bi-calendar3 text-primary"></i> Pick-up date
                            </label>
                            <input type="date" id="search_pickup_date" name="pickup_date" value="<?= $tomorrow ?>" required>
                        </div>
                    </div>

                    <!-- Return Date -->
                    <div class="col-lg-3 col-md-6">
                        <div class="search-field-box">
                            <label for="search_return_date">
                                <i class="bi bi-calendar3 text-primary"></i> Return date
                            </label>
                            <input type="date" id="search_return_date" name="return_date" value="<?= $default_return ?>" required>
                        </div>
                    </div>

                    <!-- Category (All vehicles + EV) -->
                    <div class="col-lg-2 col-md-6">
                        <div class="search-field-box">
                            <label for="search_category">
                                <i class="bi bi-grid-3x3-gap text-primary"></i> Category
                            </label>
                            <select id="search_category" name="category">
                                <option value="">All vehicles</option>
                                <option value="economy">Economy</option>
                                <option value="suv">SUVs</option>
                                <option value="van">Vans</option>
                                <option value="luxury">Luxury</option>
                                <option value="ev">Electric (EV)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Transmission (Any transmission) -->
                    <div class="col-lg-2 col-md-6">
                        <div class="search-field-box">
                            <label for="search_transmission">
                                <i class="bi bi-sliders text-primary"></i> Transmission
                            </label>
                            <select id="search_transmission" name="transmission">
                                <option value="">Any transmission</option>
                                <option value="Automatic">Automatic</option>
                                <option value="Manual">Manual</option>
                            </select>
                        </div>
                    </div>

                    <!-- Search Fleet Button -->
                    <div class="col-lg-2 col-md-12">
                        <button type="submit" class="btn-search-fleet">
                            <span>Search fleet</span>
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                <!-- Dismissible Bootstrap Alert Container for JS validation -->
                <div id="search_alert_container" class="d-none"></div>
            </form>
        </section>

        <!-- Homepage Fleet Categories Section: ONLY category cards arranged 3 on Row 1 and 2 centered on Row 2 on desktop -->
        <section class="fleet-categories-section mb-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span style="width: 8px; height: 8px; background-color: #e5933a; border-radius: 50%; display: inline-block;"></span>
                        <span class="text-uppercase fw-bold text-muted small" style="letter-spacing: 0.1em;">FLEET CATEGORIES</span>
                    </div>
                    <h2 class="fw-bold mb-1" style="font-size: 2.2rem; color: #0f3b57;">Choose your vehicle class</h2>
                    <p class="text-secondary mb-0">Browse our 5 specialized categories designed for Sri Lanka's roads and coastlines.</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fs-6 fw-semibold">
                        <i class="bi bi-geo-alt-fill me-1 text-danger"></i> Negombo Depot & BIA Airport
                    </span>
                </div>
            </div>

            <!-- ROW 1: 3 Category Cards on Desktop (Economy, SUVs, Vans) -->
            <div class="row g-4 mb-4">
                <?php for ($i = 0; $i < 3; $i++): ?>
                    <?php $cat = $fleet_categories[$i]; ?>
                    <div class="col-lg-4 col-md-6">
                        <a href="fleet.php?category=<?= urlencode($cat['key']) ?>" class="category-card">
                            <div class="category-card-img-wrap">
                                <span class="category-card-pill">
                                    <i class="bi <?= $cat['icon'] ?>"></i> <?= htmlspecialchars($cat['seats']) ?>
                                </span>
                                <span class="category-card-rate-pill">
                                    From <?= htmlspecialchars($cat['starting_price']) ?> / day
                                </span>
                                <img src="<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['title']) ?>" class="category-card-img" loading="lazy">
                            </div>
                            <div class="category-card-body">
                                <div class="category-card-title">
                                    <span><?= htmlspecialchars($cat['title']) ?></span>
                                    <i class="bi bi-arrow-up-right-circle text-muted fs-5"></i>
                                </div>
                                <div class="text-primary-emphasis small fw-bold mb-2"><?= htmlspecialchars($cat['tagline']) ?></div>
                                <p class="category-card-desc"><?= htmlspecialchars($cat['desc']) ?></p>
                                
                                <div class="category-card-footer">
                                    <span class="category-fleet-count">
                                        <i class="bi bi-check2-circle text-success me-1"></i><?= htmlspecialchars($cat['count']) ?>
                                    </span>
                                    <span class="category-explore-cta">
                                        <span>View Models</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endfor; ?>
            </div>

            <!-- ROW 2: 2 Category Cards Centered on Desktop (Luxury Cars, Electric Vehicles) -->
            <div class="row g-4 justify-content-center">
                <?php for ($i = 3; $i < 5; $i++): ?>
                    <?php $cat = $fleet_categories[$i]; ?>
                    <div class="col-lg-4 col-md-6">
                        <a href="fleet.php?category=<?= urlencode($cat['key']) ?>" class="category-card">
                            <div class="category-card-img-wrap">
                                <span class="category-card-pill">
                                    <i class="bi <?= $cat['icon'] ?>"></i> <?= htmlspecialchars($cat['seats']) ?>
                                </span>
                                <span class="category-card-rate-pill">
                                    From <?= htmlspecialchars($cat['starting_price']) ?> / day
                                </span>
                                <img src="<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['title']) ?>" class="category-card-img" loading="lazy">
                            </div>
                            <div class="category-card-body">
                                <div class="category-card-title">
                                    <span><?= htmlspecialchars($cat['title']) ?></span>
                                    <i class="bi bi-arrow-up-right-circle text-muted fs-5"></i>
                                </div>
                                <div class="text-primary-emphasis small fw-bold mb-2"><?= htmlspecialchars($cat['tagline']) ?></div>
                                <p class="category-card-desc"><?= htmlspecialchars($cat['desc']) ?></p>
                                
                                <div class="category-card-footer">
                                    <span class="category-fleet-count">
                                        <i class="bi bi-check2-circle text-success me-1"></i><?= htmlspecialchars($cat['count']) ?>
                                    </span>
                                    <span class="category-explore-cta">
                                        <span>View Models</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endfor; ?>
            </div>

            <!-- All Fleet CTA Button -->
            <div class="text-center mt-5">
                <a href="fleet.php" class="btn btn-primary px-4 py-2.5 rounded-pill fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                    <span>Browse All 13 Vehicles in Fleet</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </section>

        <!-- Why Choose SwiftDrive in Negombo -->
        <section class="py-5 border-top">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold mb-2">NEGOMBO ADVANTAGE</span>
                    <h2 class="fw-bold mb-3" style="color: #0f3b57;">Why Rent in Negombo with SwiftDrive?</h2>
                    <p class="text-secondary leading-relaxed">
                        Skip chaotic Colombo traffic. Bandaranaike International Airport (BIA) is located right in Katunayake/Negombo. Start your island road trip directly from the coastal highway with pristine vehicles, English-speaking support, and zero hidden deposit traps.
                    </p>
                    <ul class="list-unstyled d-flex flex-column gap-3 mt-4">
                        <li class="d-flex align-items-start gap-3">
                            <div class="rounded-circle p-2 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width:36px; height:36px;">
                                <i class="bi bi-shield-check fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Full Comprehensive CDW Insurance</h6>
                                <p class="text-secondary small mb-0">Transparent zero-deductible options available for complete peace of mind.</p>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <div class="rounded-circle p-2 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width:36px; height:36px;">
                                <i class="bi bi-airplane fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">24/7 BIA Flight-Tracked Airport Pickup</h6>
                                <p class="text-secondary small mb-0">Our representative welcomes you at the terminal arrivals hall at any hour.</p>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <div class="rounded-circle p-2 bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width:36px; height:36px;">
                                <i class="bi bi-card-checklist fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">AAC Driving Permit Endorsement Service</h6>
                                <p class="text-secondary small mb-0">We assist foreign visitors with Automobile Association of Ceylon (AAC) temporary permits.</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden p-4 bg-white">
                        <h4 class="fw-bold mb-3" style="color: #0f3b57;">Popular Sri Lanka Routes from Negombo</h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold">Negombo &rarr; Sigiriya & Kandy</span>
                                        <span class="badge bg-primary">Cultural Triangle</span>
                                    </div>
                                    <p class="text-muted small mb-1">Distance: 148 km &bull; Approx. 3.5 hrs</p>
                                    <p class="text-secondary small mb-0">Recommended: <strong>Economy</strong> or <strong>SUV</strong>.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold">Negombo &rarr; Galle & Mirissa</span>
                                        <span class="badge bg-success">Southern Coast</span>
                                    </div>
                                    <p class="text-muted small mb-1">Distance: 165 km &bull; Approx. 2.2 hrs via Expressway</p>
                                    <p class="text-secondary small mb-0">Recommended: <strong>Electric (EV)</strong> or <strong>Luxury</strong>.</p>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="p-3 border rounded-3 bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div>
                                        <strong class="d-block">Traveling with family or heavy luggage?</strong>
                                        <span class="text-secondary small">Our 10-seater Toyota KDH Super GL Van includes dual AC and captain chairs.</span>
                                    </div>
                                    <a href="fleet.php?category=van" class="btn btn-sm btn-primary rounded-pill px-3">Rent Vans</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
