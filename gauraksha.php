<?php
$pageTitle = 'Cow Protection NGO India | Rescue Injured Cow & Gau Raksha';
require_once __DIR__ . '/includes/config.php';
$pageDesc = 'Right Way NGO cow protection — 24x7 helpline ' . SITE_PHONE . ', local Gau Rakshak, veterinary care and gaushala transfer for injured and abandoned गौमाता.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>rescue-cow.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Core mission</p>
            <h1>Saving गौमाता is our first dharma</h1>
        </div>
    </section>
    <section class="section">
        <div class="container split">
            <div>
                <p class="lead">Accidents, hunger, drought, neglect after festivals — गौमाता faces many crises. Our campaign covers the full path from first alert to lifelong shelter.</p>
                <ul class="list-check">
                    <li>24x7 alert: <?= SITE_PHONE ?></li>
                    <li>Local Gau Rakshak reaching the spot</li>
                    <li>Veterinary doctor and first aid</li>
                    <li>Safe transfer to the nearest गौशाला</li>
                    <li>Special care for calves and elderly गौमाता</li>
                </ul>
                <a class="btn btn-saffron" href="<?= BASE_URL ?>donate.php">Donate for rescue</a>
            </div>
            <div class="media-card"><img src="<?= IMG ?>calves.png" alt="Protected calves"></div>
        </div>
    </section>
    <section class="section band">
        <div class="container grid-3">
            <article class="card program-card"><div class="thumb"><img src="<?= IMG ?>fodder.png" alt="Fodder"></div><div class="card-body"><h3>Food security</h3><p>Green fodder, dry fodder, jaggery-atta and clean water — every day, without a gap.</p></div></article>
            <article class="card program-card"><div class="thumb"><img src="<?= IMG ?>rescue-cow.png" alt="Medical care"></div><div class="card-body"><h3>Medical unit</h3><p>Treatment for wounds, lameness, calving and infectious disease.</p></div></article>
            <article class="card program-card"><div class="thumb"><img src="<?= IMG ?>gaushala.png" alt="Shelter"></div><div class="card-body"><h3>Lifelong shelter</h3><p>For those with no one to adopt them, we become home.</p></div></article>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <p>Report a rescue from your city page, then <a href="<?= BASE_URL ?>gau-rakshak.php">register as a Gau Rakshak</a> or <a href="<?= BASE_URL ?>donate.php">donate a medical kit</a>. Start with <a href="<?= BASE_URL ?>locations.php">locations across India</a> and the guide on <a href="<?= BASE_URL ?>how-to-become-gau-rakshak.php">how appointment works</a>.</p>
            <div class="pill-grid" style="margin-top:16px">
                <a class="pill-link" href="<?= e(location_city_url('delhi')) ?>">Delhi<span>Cow rescue</span></a>
                <a class="pill-link" href="<?= e(location_city_url('jaipur')) ?>">Jaipur<span>Gaushala donation</span></a>
                <a class="pill-link" href="<?= e(location_city_url('varanasi')) ?>">Varanasi<span>Gau Rakshak</span></a>
                <a class="pill-link" href="<?= e(location_city_url('mumbai')) ?>">Mumbai<span>Highway rescue</span></a>
                <a class="pill-link" href="<?= BASE_URL ?>locations.php">All cities<span>India map</span></a>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
