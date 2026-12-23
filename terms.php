<?php
/**
 * SwiftDrive Rentals - Rental Terms, Insurance & Driving Regulations
 * Negombo, Sri Lanka
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Rental Terms & Insurance Policy - SwiftDrive Rentals';
require_once __DIR__ . '/includes/header.php';
?>

<main class="main-content py-4">
    <div class="container" style="max-width: 960px;">
        
        <div class="mb-4">
            <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold mb-2">TRANSPARENT TERMS</span>
            <h1 class="fw-bold mb-1" style="font-size: 2.2rem; color: #0f3b57;">Rental Terms & Insurance Policy</h1>
            <p class="text-secondary mb-0">Everything you need to know before taking the wheel in Negombo and across Sri Lanka.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-4">
            
            <section class="mb-5">
                <h4 class="fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="step-num-badge">01</span>
                    Driver Licences & Legal Road Permits in Sri Lanka
                </h4>
                <p class="text-secondary">
                    Under Sri Lankan Motor Traffic Act regulations, foreign national drivers must possess a legally validated driving authorization to drive a motor car on public roads:
                </p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <h6 class="fw-bold text-dark mb-1"><i class="bi bi-globe me-2 text-primary"></i>International Driving Permit (IDP)</h6>
                            <p class="small text-secondary mb-0">
                                Holders of a 1949 or 1968 Convention IDP must have it endorsed by the Automobile Association of Ceylon (AAC). SwiftDrive provides advance document handling so your verified endorsement is handed to you with your vehicle keys.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <h6 class="fw-bold text-dark mb-1"><i class="bi bi-file-earmark-person me-2 text-primary"></i>Sri Lankan Temporary Driving Permit</h6>
                            <p class="small text-secondary mb-0">
                                If you only possess a national licence without an IDP, a temporary permit must be issued by the Department of Motor Traffic (DMT) in Werahera. Our concierge team can coordinate fast-track DMT appointments.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mb-5">
                <h4 class="fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="step-num-badge">02</span>
                    Collision Damage Waiver (CDW) & Insurance
                </h4>
                <p class="text-secondary">
                    All SwiftDrive rental rates include comprehensive motor insurance covering third-party liability and vehicle collision.
                </p>
                <ul class="text-secondary small d-flex flex-column gap-2 mb-3">
                    <li><strong>Standard CDW:</strong> Capped renter deductible between LKR 50,000 – LKR 90,000 depending on vehicle tier.</li>
                    <li><strong>Super CDW (Zero Excess):</strong> Optional add-on at LKR 2,500/day reducing renter financial liability to zero for minor accidental scratches and panel repairs.</li>
                    <li><strong>24/7 Island-Wide Breakdown Assistance:</strong> Full recovery service provided throughout all 9 provinces in Sri Lanka.</li>
                </ul>
            </section>

            <section class="mb-5">
                <h4 class="fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="step-num-badge">03</span>
                    Mileage Allowance & Fuel Policies
                </h4>
                <div class="table-responsive">
                    <table class="table table-bordered small">
                        <thead class="table-light">
                            <tr>
                                <th>Category</th>
                                <th>Included Daily Mileage</th>
                                <th>Excess Mileage Fee</th>
                                <th>Fuel Delivery Policy</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Economy Hybrids</strong></td>
                                <td>100 km / day</td>
                                <td>LKR 65 per km</td>
                                <td>Same-to-same (Return at matching level)</td>
                            </tr>
                            <tr>
                                <td><strong>SUVs & 7-Seaters</strong></td>
                                <td>100 km / day</td>
                                <td>LKR 85 per km</td>
                                <td>Same-to-same (Return at matching level)</td>
                            </tr>
                            <tr>
                                <td><strong>Passenger Vans (10-12 Seater)</strong></td>
                                <td>100 km / day</td>
                                <td>LKR 95 per km</td>
                                <td>Same-to-same (Return at matching level)</td>
                            </tr>
                            <tr>
                                <td><strong>Electric Vehicles (EVs)</strong></td>
                                <td>150 km / day</td>
                                <td>LKR 55 per km</td>
                                <td>Complimentary full depot charge upon return</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section>
                <h4 class="fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                    <span class="step-num-badge">04</span>
                    Airport Collection & Negombo Depot Returns
                </h4>
                <p class="text-secondary mb-0">
                    Vehicles picked up at Bandaranaike International Airport (BIA) include flight tracking. If your incoming flight is delayed, our representative will hold your vehicle without any cancellation penalty.
                </p>
            </section>

        </div>

    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
