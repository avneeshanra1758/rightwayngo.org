<?php
require_once __DIR__ . '/includes/config.php';

$citySlug = preg_replace('/[^a-z0-9\-]/', '', strtolower((string) ($_GET['city'] ?? '')));
$stateSlug = preg_replace('/[^a-z0-9\-]/', '', strtolower((string) ($_GET['state'] ?? '')));

$type = null;
$place = null;
$slug = '';
$parent = null;

if ($citySlug) {
    $place = location_city($citySlug);
    if (!$place) {
        header('Location: ' . BASE_URL . 'locations.php', true, 302);
        exit;
    }
    $type = 'city';
    $slug = $citySlug;
    $parent = location_state($place['state'] ?? '');
} elseif ($stateSlug) {
    $place = location_state($stateSlug);
    if (!$place) {
        header('Location: ' . BASE_URL . 'locations.php', true, 302);
        exit;
    }
    $type = 'state';
    $slug = $stateSlug;
} else {
    header('Location: ' . BASE_URL . 'locations.php', true, 302);
    exit;
}

$name = $place['name'];
$pageTitle = $place['title'];
$pageDesc = $place['desc'];
$pageImage = $place['image'] ?? 'hero-cows.png';
$siblingCities = $type === 'state' ? cities_in_state($slug) : cities_in_state($place['state'] ?? '');
$rakshakUrl = BASE_URL . 'gau-rakshak.php?' . http_build_query([
    'city' => $name,
    'state' => $type === 'state' ? $name : ($parent['name'] ?? ''),
]);

$faqs = [
    [
        'q' => 'How do I report an injured cow in ' . $name . '?',
        'a' => 'Call or WhatsApp ' . SITE_PHONE . ' with the landmark, road name and whether the animal can stand. A nearby Gau Rakshak is more useful than a distant office — register if you can be that person in ' . $name . '.',
    ],
    [
        'q' => 'How do I become a Gau Rakshak in ' . $name . '?',
        'a' => 'Open the Gau Rakshak form with ' . $name . ' already filled, complete verification details, and wait for orientation. Appointment is city or district wise so you cover the patch you actually live in.',
    ],
    [
        'q' => 'Can I donate to gaushala work for ' . $name . ' from another city?',
        'a' => 'Yes. Online donation packs for fodder, medical kits and monthly care fund the same national pool that supports rescue and shelter pathways. Choose a purpose on the donate page and mention ' . $name . ' in your message if you wish.',
    ],
    [
        'q' => 'Are donations for ' . $name . ' eligible under 80G?',
        'a' => 'Yes. Contributions to Right Way NGO are eligible for tax benefits under Section 80G. Ask for a receipt after you donate. Call ' . SITE_PHONE . ' if you need certificate details.',
    ],
];

require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="hero location-hero">
        <div class="hero-media">
            <video autoplay muted loop playsinline poster="<?= IMG ?>hero-cows.png" id="hero-video">
                <source src="<?= ASSETS ?>videos/hero.mp4" type="video/mp4">
            </video>
        </div>
        <div class="container hero-inner">
            <div class="hero-copy">
                <nav class="crumbs crumbs-light" aria-label="Breadcrumb">
                    <a href="<?= BASE_URL ?>index.php">Home</a>
                    <a href="<?= BASE_URL ?>locations.php">Locations</a>
                    <?php if ($type === 'city' && $parent): ?>
                        <a href="<?= e(location_state_url($place['state'])) ?>"><?= e($parent['name']) ?></a>
                    <?php endif; ?>
                    <span><?= e($name) ?></span>
                </nav>
                <p class="hero-badge"><?= $type === 'city' ? 'City seva' : (($place['type'] ?? '') === 'ut' ? 'Union Territory' : 'State seva') ?> · <?= e($place['hi']) ?></p>
                <p class="eyebrow">गौ रक्षा से राष्ट्र रक्षा</p>
                <h1><?= e($place['h1']) ?></h1>
                <p class="hero-lead"><?= e($place['lead']) ?></p>
                <div class="hero-actions">
                    <a class="btn btn-saffron" href="<?= BASE_URL ?>donate.php">Donate for गौ सेवा</a>
                    <a class="btn btn-outline" href="<?= e($rakshakUrl) ?>">Become a Gau Rakshak</a>
                    <?php tax_badge('sm'); ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container split">
            <div class="prose">
                <?php foreach ($place['body'] as $para): ?>
                    <p><?= e($para) ?></p>
                <?php endforeach; ?>
                <?php if ($type === 'state' && !empty($place['bullets'])): ?>
                    <ul class="list-check">
                        <?php foreach ($place['bullets'] as $bullet): ?>
                            <li><?= e($bullet) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <p>Related reading: <a href="<?= BASE_URL ?>gauraksha.php">cow protection</a>, <a href="<?= BASE_URL ?>gaushala.php">gaushala care</a>, <a href="<?= BASE_URL ?>how-to-become-gau-rakshak.php">how to become a Gau Rakshak</a>, and <a href="<?= BASE_URL ?>how-to-donate-gaushala.php">how to donate to a gaushala</a>.</p>
            </div>
            <aside class="side-panel">
                <article class="value">
                    <p class="eyebrow">Helpline</p>
                    <h2>Injured गौमाता in <?= e($name) ?>?</h2>
                    <p>Call now. Share the landmark. Do not wait for a perfect shelter photo.</p>
                    <p><a class="btn btn-forest" href="tel:<?= SITE_PHONE_TEL ?>">Call <?= SITE_PHONE ?></a></p>
                    <p style="margin-top:10px"><a class="btn btn-ghost" href="https://wa.me/<?= SITE_WHATSAPP ?>?text=<?= rawurlencode('Namaste, cow rescue needed in ' . $name . '.') ?>" target="_blank" rel="noopener">WhatsApp</a></p>
                </article>
                <article class="value">
                    <h3>Become a Gau Rakshak in <?= e($name) ?></h3>
                    <p>The form opens with this city already filled. After verification you can be linked to the same city or district.</p>
                    <a class="btn btn-saffron" href="<?= e($rakshakUrl) ?>">Register for <?= e($name) ?></a>
                </article>
            </aside>
        </div>
    </section>

    <section class="section band-forest donate-band">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Donate</p>
                <h2>Gaushala donation packs that fund <?= e($name) ?>’s next rescue</h2>
                <p>Online donation, monthly care, feed-a-cow and medical kits — pick a purpose, then send details on WhatsApp.</p>
            </div>
            <div class="grid-3 donate-grid">
                <?php foreach (array_slice(donation_plans(), 0, 3) as $i => $plan): ?>
                    <article class="plan<?= $i === 1 ? ' featured' : '' ?>">
                        <div class="amount">₹<?= number_format($plan['amount']) ?></div>
                        <h3><?= e($plan['label']) ?></h3>
                        <p><?= e($plan['desc']) ?></p>
                        <a class="btn <?= $i === 1 ? 'btn-cream' : 'btn-saffron' ?>" href="<?= BASE_URL ?>donate.php?amount=<?= $plan['amount'] ?>">Donate this</a>
                    </article>
                <?php endforeach; ?>
            </div>
            <p style="margin-top:22px"><a class="btn btn-outline-light" href="<?= BASE_URL ?>donate.php">All donation packs</a></p>
        </div>
    </section>

    <?php if ($siblingCities): ?>
    <section class="section">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow"><?= $type === 'city' ? 'More cities in ' . ($parent['name'] ?? 'this state') : 'Cities in ' . $name ?></p>
                <h2><?= $type === 'city' ? 'Other cities nearby' : 'Cities in ' . e($name) ?></h2>
            </div>
            <div class="pill-grid">
                <?php foreach ($siblingCities as $cSlug => $city): ?>
                    <?php if ($type === 'city' && $cSlug === $slug) continue; ?>
                    <a class="pill-link" href="<?= e(location_city_url($cSlug)) ?>"><?= e($city['name']) ?><span><?= e($city['hi']) ?></span></a>
                <?php endforeach; ?>
            </div>
            <?php if ($type === 'city' && $parent): ?>
                <p style="margin-top:18px"><a class="btn btn-ghost" href="<?= e(location_state_url($place['state'])) ?>">All of <?= e($parent['name']) ?></a></p>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="section band">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Also in this organisation</p>
                <h2>Cow protection sits beside full community seva</h2>
            </div>
            <div class="grid-3">
                <?php foreach (array_slice(programs(), 0, 6) as $program): ?>
                    <article class="value">
                        <h3><?= e($program['title']) ?></h3>
                        <p><?= e($program['desc']) ?></p>
                        <a href="<?= BASE_URL . e($program['file']) ?>">Learn more →</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container" style="max-width:860px">
            <div class="section-head">
                <p class="eyebrow">FAQs for <?= e($name) ?></p>
                <h2>Questions people ask about <?= e($name) ?></h2>
            </div>
            <?php foreach ($faqs as $faq): ?>
                <details class="faq">
                    <summary><?= e($faq['q']) ?></summary>
                    <p class="muted" style="margin-top:10px"><?= e($faq['a']) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static function ($faq) {
        return [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
        ];
    }, $faqs),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => array_values(array_filter([
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => public_url('')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => public_url('locations.php')],
        $type === 'city' && $parent ? ['@type' => 'ListItem', 'position' => 3, 'name' => $parent['name'], 'item' => public_url('location.php', ['state' => $place['state']])] : null,
        ['@type' => 'ListItem', 'position' => $type === 'city' && $parent ? 4 : 3, 'name' => $name, 'item' => page_canonical()],
    ])),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
