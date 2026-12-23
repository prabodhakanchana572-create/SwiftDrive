<?php
/**
 * SwiftDrive Rentals - Global Site Footer
 * Negombo, Sri Lanka
 */

$is_checkout = !empty($is_checkout_page);
?>

<?php if ($is_checkout): ?>
    <!-- Minimal Checkout Footer (Matches Figma Checkout_footer_dd427fad.png) -->
    <footer class="checkout-footer py-3 border-top mt-auto bg-light">
        <div class="container d-flex justify-content-between align-items-center small text-secondary">
            <div>
                <strong>SwiftDrive Rentals</strong> &bull; Self-drive vehicle hire in Negombo, Sri Lanka
            </div>
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-geo-alt me-1"></i> Negombo, Sri Lanka</span>
                <span class="d-none d-md-inline"><i class="bi bi-shield-lock me-1"></i> SSL 256-Bit Encrypted</span>
            </div>
        </div>
    </footer>
<?php else: ?>
    <!-- Full Site Footer (Matches Figma Footer_5cf7feaf.png) -->
    <footer class="site-footer text-white pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand d-flex align-items-center mb-3">
                        <div class="brand-badge brand-badge-light me-2 d-flex align-items-center justify-content-center">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19L9 5"/>
                                <path d="M20 19L15 5"/>
                                <line x1="12" y1="5" x2="12" y2="9"/>
                                <line x1="12" y1="13" x2="12" y2="15"/>
                                <line x1="12" y1="19" x2="12" y2="21"/>
                            </svg>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold text-white">SwiftDrive Rentals</h5>
                            <small class="text-white-50">Self-drive car rentals in Negombo, Sri Lanka.</small>
                        </div>
                    </div>
                    <p class="text-white-50 small mb-3">
                        Your trusted island-wide car rental partner headquartered in Negombo, just 12 minutes from Bandaranaike International Airport (BIA). Fully insured, modern hybrid, SUV, EV, and passenger van fleet.
                    </p>
                    <div class="d-flex align-items-center gap-2 text-white-50 small">
                        <i class="bi bi-geo-alt-fill text-warning"></i>
                        <span>No. 48 Porutota Road, Negombo 11500, Sri Lanka</span>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="text-uppercase fw-bold text-warning mb-3 small tracking-wider">Quick Links</h6>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                        <li><a href="index.php" class="text-white-50 text-decoration-none hover-white">Home</a></li>
                        <li><a href="fleet.php" class="text-white-50 text-decoration-none hover-white">All Vehicles</a></li>
                        <li><a href="guides.php" class="text-white-50 text-decoration-none hover-white">Road Trip Guides</a></li>
                        <li><a href="terms.php" class="text-white-50 text-decoration-none hover-white">Terms & Insurance</a></li>
                        <li><a href="contact.php" class="text-white-50 text-decoration-none hover-white">Contact & Support</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-uppercase fw-bold text-warning mb-3 small tracking-wider">Fleet Categories</h6>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                        <li><a href="fleet.php?category=economy" class="text-white-50 text-decoration-none hover-white">Economy Hybrids (Axio, WagonR)</a></li>
                        <li><a href="fleet.php?category=suv" class="text-white-50 text-decoration-none hover-white">SUVs & Crossovers (CR-V, Rush, Prado)</a></li>
                        <li><a href="fleet.php?category=van" class="text-white-50 text-decoration-none hover-white">10–12 Seater Passenger Vans (KDH, NV350)</a></li>
                        <li><a href="fleet.php?category=luxury" class="text-white-50 text-decoration-none hover-white">Executive Luxury (Mercedes-Benz C200, BMW)</a></li>
                        <li><a href="fleet.php?category=ev" class="text-white-50 text-decoration-none hover-white">100% Electric Vehicles (Ioniq 5, MG ZS)</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-uppercase fw-bold text-warning mb-3 small tracking-wider">Airport Pickup & Help</h6>
                    <p class="text-white-50 small mb-2">
                        <strong>24/7 BIA Airport Desk:</strong> We provide flight-tracked arrivals collection directly outside Bandaranaike International Airport.
                    </p>
                    <div class="small text-white-50 mb-1">
                        <i class="bi bi-telephone-fill me-2 text-warning"></i> +94 77 123 4567
                    </div>
                    <div class="small text-white-50 mb-1">
                        <i class="bi bi-whatsapp me-2 text-success"></i> +94 71 987 6543 (24/7 WhatsApp)
                    </div>
                    <div class="small text-white-50">
                        <i class="bi bi-envelope-fill me-2 text-warning"></i> reservations@swiftdrive.lk
                    </div>
                </div>
            </div>

            <hr class="border-secondary my-4">

            <!-- Deep Navy Bottom Footer Bar (Figma Footer_5cf7feaf.png) -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-white-50">
                <div class="mb-2 mb-md-0">
                    &copy; <?= date('Y') ?> <strong>SwiftDrive Rentals</strong>. All rights reserved. Registered under Sri Lanka Tourism Development Authority (SLTDA).
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-white"><i class="bi bi-geo-alt me-1"></i> Negombo, Sri Lanka</span>
                    <a href="terms.php" class="text-white-50 text-decoration-none hover-white">Privacy & Terms</a>
                </div>
            </div>
        </div>
    </footer>
<?php endif; ?>

<!-- Bootstrap 5.3 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Vanilla JS Application Script -->
<script src="assets/js/app.js"></script>

</body>
</html>
