<?php
/**
 * SwiftDrive Rentals - Global Site Header
 * Negombo, Sri Lanka
 * 
 * Sticky top header:
 * - Left: SwiftDrive Rentals mark
 * - Center: Home / Fleet / Pickup & returns links
 * - Right: "Negombo, Sri Lanka" (plus role/auth links when signed in)
 */

if (!isset($page_title)) {
    $page_title = 'SwiftDrive Rentals - Car Rentals in Negombo, Sri Lanka';
}

$is_checkout = !empty($is_checkout_page);
$current_page = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="description" content="Premium self-drive car rentals in Negombo and BIA Airport, Sri Lanka. Compact hybrids, SUVs, 10-seater passenger vans, luxury saloons and EVs.">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="<?= $is_checkout ? 'checkout-layout' : '' ?>">

<?php if ($is_checkout): ?>
    <!-- Checkout Header (Matches Figma Checkout_header_6fc294dd.png) -->
    <header class="checkout-navbar sticky-top border-bottom py-3 bg-white shadow-sm">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="fleet.php" class="navbar-brand d-flex align-items-center text-decoration-none">
                <div class="brand-badge me-2 d-flex align-items-center justify-content-center">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19L9 5"/>
                        <path d="M20 19L15 5"/>
                        <line x1="12" y1="5" x2="12" y2="9"/>
                        <line x1="12" y1="13" x2="12" y2="15"/>
                        <line x1="12" y1="19" x2="12" y2="21"/>
                    </svg>
                </div>
                <div class="brand-text-block">
                    <span class="brand-title">SwiftDrive</span>
                    <span class="brand-sub">RENTALS</span>
                </div>
            </a>
            <div class="secure-checkout-badge d-flex align-items-center text-muted">
                <i class="bi bi-shield-check text-primary fs-5 me-2"></i>
                <span class="fw-semibold text-dark">Secure checkout</span>
            </div>
        </div>
    </header>
<?php else: ?>
    <!-- Sticky Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top shadow-sm py-2">
        <div class="container d-flex flex-wrap align-items-center justify-content-between">
            
            <!-- Left: SwiftDrive Rentals Mark -->
            <a href="index.php" class="navbar-brand d-flex align-items-center text-decoration-none m-0">
                <div class="brand-badge me-2 d-flex align-items-center justify-content-center">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19L9 5"/>
                        <path d="M20 19L15 5"/>
                        <line x1="12" y1="5" x2="12" y2="9"/>
                        <line x1="12" y1="13" x2="12" y2="15"/>
                        <line x1="12" y1="19" x2="12" y2="21"/>
                    </svg>
                </div>
                <div class="brand-text-block text-start">
                    <span class="brand-title">SwiftDrive Rentals</span>
                    <span class="brand-sub">NEGOMBO &bull; SRI LANKA</span>
                </div>
            </a>

            <!-- Center: Home / Fleet / Pickup & returns Links -->
            <div class="d-flex align-items-center gap-1 mx-auto my-2 my-lg-0 header-center-nav">
                <a href="index.php" class="nav-link-custom px-3 py-1 text-decoration-none <?= ($current_page === 'index.php') ? 'active' : '' ?>">Home</a>
                <a href="fleet.php" class="nav-link-custom px-3 py-1 text-decoration-none <?= ($current_page === 'fleet.php') ? 'active' : '' ?>">Fleet</a>
                <a href="terms.php#pickup-and-returns" class="nav-link-custom px-3 py-1 text-decoration-none <?= ($current_page === 'terms.php') ? 'active' : '' ?>">Pickup & returns</a>
                <a href="guides.php" class="nav-link-custom px-3 py-1 text-decoration-none d-none d-xl-inline <?= ($current_page === 'guides.php') ? 'active' : '' ?>">Travel Guides</a>
                <a href="contact.php" class="nav-link-custom px-3 py-1 text-decoration-none d-none d-xl-inline <?= ($current_page === 'contact.php') ? 'active' : '' ?>">Contact</a>
            </div>

            <!-- Right: Negombo, Sri Lanka (plus role/auth links when signed in) -->
            <div class="d-flex align-items-center gap-3">
                <div class="header-location-badge d-flex align-items-center text-secondary small fw-semibold">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                    <span>Negombo, Sri Lanka</span>
                </div>

                <?php if (is_logged_in()): ?>
                    <?php $u = current_user(); ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1 d-flex align-items-center gap-1.5 small fw-semibold dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            <span><?= htmlspecialchars($u['name']) ?></span>
                            <span class="badge bg-secondary-subtle text-dark text-capitalize ms-1"><?= htmlspecialchars($u['role']) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 small">
                            <li><h6 class="dropdown-header">Signed in as <strong><?= htmlspecialchars($u['email']) ?></strong></h6></li>
                            <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i>My Profile</a></li>
                            <li><a class="dropdown-item" href="dashboards/customer.php"><i class="bi bi-calendar-check me-2"></i>Customer Portal</a></li>
                            <?php if (has_role(['staff', 'fleet_manager', 'admin'])): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="dashboards/staff.php"><i class="bi bi-clipboard2-check me-2"></i>Staff Operations Desk</a></li>
                                <li><a class="dropdown-item" href="dashboards/fleet_manage.php"><i class="bi bi-car-front me-2"></i>Fleet Inventory</a></li>
                            <?php endif; ?>
                            <?php if (has_role('admin')): ?>
                                <li><a class="dropdown-item text-danger" href="dashboards/admin.php"><i class="bi bi-speedometer2 me-2"></i>Super Admin</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="d-flex align-items-center gap-2">
                        <a href="login.php" class="btn btn-outline-secondary btn-sm px-3 rounded-pill text-xs fw-semibold">Sign In</a>
                        <a href="register.php" class="btn btn-primary btn-sm px-3 rounded-pill text-xs fw-semibold">Register</a>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </nav>
<?php endif; ?>

<!-- Flash Message Notices -->
<div class="container mt-3">
    <?php if ($success_msg = get_flash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <div><?= htmlspecialchars($success_msg) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($error_msg = get_flash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <div><?= htmlspecialchars($error_msg) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
</div>
