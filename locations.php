<?php
$pageTitle = 'Gaushala & Gau Rakshak Across India | States and Cities';
$pageDesc = 'Find Right Way NGO cow protection, gaushala donation and Gau Rakshak registration in your Indian state or city.';
require_once __DIR__ . '/includes/header.php';
$states = location_states();
$featured = featured_cities();
$regionOrder = ['North India', 'North-West India', 'West India', 'Central India', 'East India', 'South India', 'North-East India', 'Islands'];
$byRegion = [];
foreach ($states as $slug => $state) {
    $region = $state['region'] ?? 'India';
    $state['slug'] = $slug;
    $byRegion[$region][] = $state;
}
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>hero-cows.png')">
        <div class="container page-hero-inner">
            <nav class="crumbs crumbs-light" aria-label="Breadcrumb">
                <a href="<?= BASE_URL ?>index.php">Home</a>
                <span>Locations</span>
            </nav>
            <p class="eyebrow">India-wide seva</p>
            <h1>Cow protection, gaushala care and Gau Rakshak in your state</h1>
            <p>Open your state, then your city. Donate, register as a Gau Rakshak, or call the helpline if a गौमाता is in distress now.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Popular cities</p>
                <h2>Cities with active seva</h2>
                <p class="muted">Each city has a helpline path, donation packs and a Gau Rakshak form for that place.</p>
            </div>
            <div class="pill-grid">
                <?php foreach ($featured as $slug => $city): ?>
                    <a class="pill-link" href="<?= e(location_city_url($slug)) ?>"><?= e($city['name']) ?><span><?= e($city['hi']) ?></span></a>
                <?php endforeach; ?>
            </div>
            <p class="muted" style="margin-top:18px">Your town is not listed? Register anyway on the <a href="<?= BASE_URL ?>gau-rakshak.php">Gau Rakshak form</a> with your real city and state.</p>
        </div>
    </section>

    <section class="section band">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">All states &amp; UTs</p>
                <h2>28 states and 8 Union Territories</h2>
                <p class="muted">Every hub page explains why cow protection, fodder or disaster-time cattle care looks different in that geography.</p>
            </div>
            <?php foreach ($regionOrder as $region): ?>
                <?php if (empty($byRegion[$region])) continue; ?>
                <h3 class="region-label"><?= e($region) ?></h3>
                <div class="loc-grid">
                    <?php foreach ($byRegion[$region] as $state): ?>
                        <a class="loc-card" href="<?= e(location_state_url($state['slug'])) ?>">
                            <strong><?= e($state['name']) ?></strong>
                            <span><?= e($state['hi']) ?> · <?= $state['type'] === 'ut' ? 'Union Territory' : 'State' ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section">
        <div class="container split">
            <div>
                <p class="eyebrow">How to use this map</p>
                <h2>Three doors, one helpline</h2>
                <ul class="list-check">
                    <li>Report an injured cow: call <?= SITE_PHONE ?> or WhatsApp</li>
                    <li>Become a Gau Rakshak in your city — free registration</li>
                    <li>Donate fodder, a medical kit, or monthly gaushala care</li>
                    <li>Read <a href="<?= BASE_URL ?>how-to-donate-gaushala.php">how to donate to a gaushala</a> and <a href="<?= BASE_URL ?>verify-ngo-before-donating.php">how to verify an NGO</a> before you give</li>
                </ul>
                <div class="hero-actions">
                    <a class="btn btn-saffron" href="<?= BASE_URL ?>donate.php">Donate now</a>
                    <a class="btn btn-ghost" href="<?= BASE_URL ?>gau-rakshak.php">Gau Rakshak register</a>
                </div>
            </div>
            <div class="grid-2">
                <article class="value"><h3>गौ रक्षा</h3><p>Rescue, treatment and shelter pathways for distressed गौमाता.</p><a href="<?= BASE_URL ?>gauraksha.php">Cow protection →</a></article>
                <article class="value"><h3>Gaushala</h3><p>Fodder, water, medical rooms and dignity — not a fence alone.</p><a href="<?= BASE_URL ?>gaushala.php">Our gaushalas →</a></article>
                <article class="value"><h3>Programs</h3><p>Education, health, women, children, disaster and rural seva.</p><a href="<?= BASE_URL ?>programs.php">All programs →</a></article>
                <article class="value"><h3>Guides</h3><p>Unique explainers on donation, appointment and NGO verification.</p><a href="<?= BASE_URL ?>guides.php">Read guides →</a></article>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
