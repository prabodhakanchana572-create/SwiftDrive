<?php
/**
 * SwiftDrive Rentals - Contact & Inquiries
 * Negombo, Sri Lanka
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Contact SwiftDrive Rentals - Negombo & BIA Airport';

$inquiry_sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!empty($full_name) && !empty($email) && !empty($message)) {
        if (has_db_connection()) {
            db_execute("INSERT INTO inquiries (full_name, email, phone, subject, message, status) VALUES (?, ?, ?, ?, ?, 'new')", "sssss", [
                $full_name, $email, $phone, $subject, $message
            ]);
        }
        $inquiry_sent = true;
        set_flash('success', 'Thank you! Your inquiry has been sent to our Negombo reservations desk. We will contact you within 2 hours.');
    } else {
        set_flash('error', 'Please fill in your name, email, and message.');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="main-content py-4">
    <div class="container">
        
        <div class="mb-4">
            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold mb-2">24/7 NEGOMBO DESK</span>
            <h1 class="fw-bold mb-1" style="font-size: 2.2rem; color: #0f3b57;">Contact SwiftDrive Rentals</h1>
            <p class="text-secondary mb-0">Reach our reservations, breakdown support, and airport meet-and-greet team.</p>
        </div>

        <div class="row g-4">
            <!-- Contact Info -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white h-100">
                    <h4 class="fw-bold mb-4" style="color: #0f3b57;">Branch Locations & Contacts</h4>

                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="rounded-circle p-2 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                            <i class="bi bi-geo-alt-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Negombo City Depot (Main)</h6>
                            <p class="text-secondary small mb-1">No. 48 Porutota Road, Negombo 11500, Sri Lanka</p>
                            <span class="badge bg-light text-dark border">Open 7:00 AM – 9:00 PM Daily</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="rounded-circle p-2 bg-info-subtle text-info d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                            <i class="bi bi-airplane-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Bandaranaike Int'l Airport (BIA)</h6>
                            <p class="text-secondary small mb-1">Arrivals Terminal Meet-and-Greet & VIP Parking</p>
                            <span class="badge bg-success-subtle text-success">24/7 Flight Tracked Service</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="rounded-circle p-2 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                            <i class="bi bi-whatsapp fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Instant WhatsApp Support</h6>
                            <p class="text-secondary small mb-1">+94 71 987 6543 (Direct reservations & vehicle handover photos)</p>
                            <a href="https://wa.me/94719876543" target="_blank" class="text-decoration-none small text-success fw-bold">Chat on WhatsApp &rarr;</a>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle p-2 bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                            <i class="bi bi-telephone-inbound-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Direct Phone Lines</h6>
                            <p class="text-secondary small mb-0">+94 77 123 4567 (Hotline)<br>+94 31 223 9988 (Landline Office)</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inquiry Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white h-100">
                    <h4 class="fw-bold mb-3" style="color: #0f3b57;">Send Us an Inquiry</h4>
                    <p class="text-secondary small mb-4">Have special itinerary requests, multi-week quotes, or AAC driving permit questions? Let us know below.</p>

                    <?php if ($inquiry_sent): ?>
                        <div class="alert alert-success d-flex align-items-center mb-4">
                            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                            <div>Message sent successfully! Our Negombo team will respond shortly.</div>
                        </div>
                    <?php endif; ?>

                    <form action="contact.php" method="POST">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Your Name *</label>
                                <input type="text" class="form-control rounded-3" name="full_name" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Email Address *</label>
                                <input type="email" class="form-control rounded-3" name="email" placeholder="john@example.com" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Phone / WhatsApp</label>
                                <input type="text" class="form-control rounded-3" name="phone" placeholder="+44 7000 000000">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Subject</label>
                                <input type="text" class="form-control rounded-3" name="subject" placeholder="e.g. Booking KDH Van for 10 days">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Message / Questions *</label>
                            <textarea class="form-control rounded-3" name="message" rows="5" placeholder="Tell us your travel dates, vehicle preference, or airport flight details..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill fw-bold">
                            <i class="bi bi-send-fill me-2"></i> Submit Inquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
