<?php
/**
 * SwiftDrive Rentals - Sri Lanka Road Trip & Travel Guides
 * Negombo, Sri Lanka
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

$slug = $_GET['slug'] ?? '';
$single_post = null;
$posts = [];

if (has_db_connection()) {
    if (!empty($slug)) {
        $single_post = db_fetch_one("SELECT * FROM blog_posts WHERE slug = ? AND is_published = 1", "s", [$slug]);
    } else {
        $posts = db_fetch_all("SELECT * FROM blog_posts WHERE is_published = 1 ORDER BY id ASC");
    }
}

// Fallback seed guides
if (empty($posts) && !$single_post) {
    $fallback_posts = [
        [
            'id' => 1,
            'title' => 'Essential Guide to Driving in Sri Lanka: Rules, Permits & Negombo Routes',
            'slug' => 'driving-in-sri-lanka-rules-permits-negombo',
            'excerpt' => 'Everything international visitors need to know about Sri Lankan driving licences, driving on the left, and navigating expressways from Negombo.',
            'content' => "Driving in Sri Lanka offers extraordinary freedom to explore hidden lagoons, misty tea plantations, and secluded coastal villages.\n\n1. Driving Licences & Recognition:\nForeign national licences are not directly recognized for road driving unless endorsed. You require either an International Driving Permit (IDP) endorsed by the Automobile Association of Ceylon (AAC), or a temporary Sri Lankan driving permit issued by the Department of Motor Traffic (DMT) in Werahera. SwiftDrive Rentals provides advance assistance to have your permit ready upon your arrival at Bandaranaike International Airport (BIA).\n\n2. Driving on the Left:\nLike the UK, Australia, and Japan, Sri Lanka drives on the left side of the road. Most rental vehicles in our fleet (such as the Suzuki WagonR, Toyota Axio, and Honda CR-V) feature right-hand drive configurations.\n\n3. Expressways & Tolls:\nThe Katunayake Expressway (E03) connects Negombo and BIA directly to Colombo in under 25 minutes. Tolls are payable in cash (LKR) or electronic ETC cards. Speed limits are strictly monitored at 100 km/h on expressways and 50–70 km/h on provincial routes.",
            'author' => 'Kapila Wijesinghe',
            'cover_image' => 'assets/aistudio/Hero_38211381.png',
            'category' => 'Travel Tips',
            'reading_time_mins' => 6
        ],
        [
            'id' => 2,
            'title' => 'Exploring Sri Lanka in an Electric Vehicle: Charging Map & High-Altitude Range',
            'slug' => 'exploring-sri-lanka-electric-vehicle-ev-charging-guide',
            'excerpt' => 'Can you drive an EV from Negombo up into the Central Highlands? Here is our comprehensive field test with the Hyundai Ioniq 5 and MG ZS EV.',
            'content' => "Electric mobility is growing rapidly across the island. With Sri Lanka’s compact geographical footprint (432 km north-to-south), modern EVs with 400km+ WLTP range can cross entire provinces on a single charge.\n\nKey Highlights of Renting an EV with SwiftDrive:\n- Dedicated DC Fast Chargers: Fast charging hubs are strategically located along the Colombo-Katunayake expressway, Southern expressway service centres, Kandy, and Galle.\n- Regenerative Braking in Hill Country: When descending from Nuwara Eliya or Ella towards the southern coast, regenerative braking recovers up to 22% of total battery capacity!\n- Zero Fuel Surcharges: Enjoy exceptionally low running costs compared to petrol or diesel.\n- Free Depot Charging: All SwiftDrive EV rentals can top up for free at our 60kW DC charger located at our Negombo headquarters.",
            'author' => 'Dilshan Fernando',
            'cover_image' => 'assets/vehicles/ioniq5.png',
            'category' => 'Green Travel',
            'reading_time_mins' => 5
        ],
        [
            'id' => 3,
            'title' => 'BIA Airport Pickup vs Negombo City Depot: How Collection Works',
            'slug' => 'bia-airport-pickup-vs-negombo-depot-collection',
            'excerpt' => 'Arriving at Bandaranaike International Airport? Discover how our 24/7 airport meet-and-greet service saves you hours of transfer stress.',
            'content' => "Bandaranaike International Airport (CMB / BIA) is situated just 12 minutes south of our Negombo central depot. SwiftDrive offers two convenient pickup options tailored to your itinerary:\n\nOption A: BIA Airport Terminal Meet & Greet (Recommended for late flight arrivals)\nOur representative meets you at the BIA Arrivals Hall exit with a personalized name-board. After a quick inspection and license verification (taking under 8 minutes), you are handed the keys to your air-conditioned vehicle parked right in the airport VIP car park.\n\nOption B: Negombo City Branch\nIf you are already staying in a beach hotel along Porutota Road or Lewis Place in Negombo, our city branch is within walking distance or a complimentary 5-minute tuk-tuk ride away.",
            'author' => 'SwiftDrive Concierge',
            'cover_image' => 'assets/aistudio/Fleet_catalogue_fc688cfb.png',
            'category' => 'Guides',
            'reading_time_mins' => 4
        ]
    ];

    if (!empty($slug)) {
        foreach ($fallback_posts as $fp) {
            if ($fp['slug'] === $slug) {
                $single_post = $fp;
                break;
            }
        }
    } else {
        $posts = $fallback_posts;
    }
}

$page_title = $single_post ? ($single_post['title'] . ' - SwiftDrive Guides') : 'Sri Lanka Road Trip & Driving Guides - SwiftDrive';
require_once __DIR__ . '/includes/header.php';
?>

<main class="main-content py-4">
    <div class="container">
        
        <?php if ($single_post): ?>
            <!-- Single Post View -->
            <div class="mb-4">
                <a href="guides.php" class="text-decoration-none text-secondary small fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> Back to all guides
                </a>
            </div>

            <article class="bg-white rounded-4 border shadow-sm p-4 p-md-5 mb-5 mx-auto" style="max-width: 860px;">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-warning text-dark fw-bold"><?= htmlspecialchars($single_post['category']) ?></span>
                    <span class="text-muted small">&bull; <?= (int)$single_post['reading_time_mins'] ?> min read</span>
                    <span class="text-muted small">&bull; By <?= htmlspecialchars($single_post['author']) ?></span>
                </div>
                <h1 class="fw-bold mb-3" style="color: #0f3b57; font-size: 2.3rem;"><?= htmlspecialchars($single_post['title']) ?></h1>
                <p class="lead text-secondary mb-4"><?= htmlspecialchars($single_post['excerpt']) ?></p>

                <div class="rounded-3 overflow-hidden mb-4 bg-light" style="max-height: 380px;">
                    <img src="<?= htmlspecialchars($single_post['cover_image']) ?>" alt="<?= htmlspecialchars($single_post['title']) ?>" class="w-100 h-100 object-fit-cover">
                </div>

                <div class="article-body text-dark" style="font-size: 1.05rem; line-height: 1.8; white-space: pre-line;">
                    <?= htmlspecialchars($single_post['content']) ?>
                </div>

                <hr class="my-4 text-muted">
                <div class="p-3 bg-light rounded-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <strong class="d-block">Ready to explore Sri Lanka?</strong>
                        <span class="text-secondary small">Reserve a vehicle in Negombo today with zero hidden booking charges.</span>
                    </div>
                    <a href="fleet.php" class="btn btn-primary rounded-pill px-4">Browse Fleet</a>
                </div>
            </article>

        <?php else: ?>
            <!-- Blog Index View -->
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span style="width: 8px; height: 8px; background-color: #e5933a; border-radius: 50%; display: inline-block;"></span>
                        <span class="text-uppercase fw-bold text-muted small" style="letter-spacing: 0.1em;">TRAVEL & ROUTE KNOWLEDGE</span>
                    </div>
                    <h1 class="fw-bold mb-1" style="font-size: 2.2rem; color: #0f3b57;">Sri Lanka Road Trip Guides</h1>
                    <p class="text-secondary mb-0">Local driving insights, EV charging stations, and airport pickup tips curated by our Negombo fleet team.</p>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <?php foreach ($posts as $post): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white d-flex flex-column">
                            <div style="height: 200px; overflow: hidden;" class="position-relative bg-light">
                                <img src="<?= htmlspecialchars($post['cover_image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" class="w-100 h-100 object-fit-cover">
                                <span class="badge bg-dark bg-opacity-75 text-white position-absolute top-3 start-3 small">
                                    <?= htmlspecialchars($post['category']) ?>
                                </span>
                            </div>
                            <div class="card-body p-4 d-flex flex-column flex-grow-1">
                                <div class="text-muted small mb-2">
                                    <i class="bi bi-clock me-1"></i> <?= (int)$post['reading_time_mins'] ?> mins read &bull; <?= htmlspecialchars($post['author']) ?>
                                </div>
                                <h4 class="fw-bold mb-2 fs-5" style="color: #0f3b57; line-height: 1.35;">
                                    <a href="guides.php?slug=<?= urlencode($post['slug']) ?>" class="text-decoration-none text-dark hover-primary">
                                        <?= htmlspecialchars($post['title']) ?>
                                    </a>
                                </h4>
                                <p class="text-secondary small flex-grow-1">
                                    <?= htmlspecialchars($post['excerpt']) ?>
                                </p>
                                <a href="guides.php?slug=<?= urlencode($post['slug']) ?>" class="btn btn-outline-primary btn-sm rounded-pill fw-semibold mt-auto align-self-start">
                                    Read Guide <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
