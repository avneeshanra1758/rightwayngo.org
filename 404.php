<?php
http_response_code(404);
$pageRobots = 'noindex, follow';
$pageTitle = 'Page not found';
$pageDesc = 'This address is not on the Right Way NGO website. Use Home, Locations, Donate or Contact to continue.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>rural.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Wrong turn</p>
            <h1>This page is not on our site</h1>
            <p>The link may be old or typed incorrectly. These pages are live — none of them are broken.</p>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="grid-3">
                <article class="value">
                    <h2>Start here</h2>
                    <ul class="list-check">
                        <li><a href="<?= BASE_URL ?>index.php">Home</a></li>
                        <li><a href="<?= BASE_URL ?>locations.php">States &amp; cities</a></li>
                        <li><a href="<?= BASE_URL ?>donate.php">Donate</a></li>
                        <li><a href="<?= BASE_URL ?>gau-rakshak.php">Become a Gau Rakshak</a></li>
                        <li><a href="<?= BASE_URL ?>contact.php">Contact helpline</a></li>
                    </ul>
                </article>
                <article class="value">
                    <h2>Cow protection</h2>
                    <ul class="list-check">
                        <li><a href="<?= BASE_URL ?>gauraksha.php">Cow protection</a></li>
                        <li><a href="<?= BASE_URL ?>gaushala.php">Gaushala care</a></li>
                        <li><a href="<?= BASE_URL ?>programs.php">All programs</a></li>
                        <li><a href="<?= BASE_URL ?>guides.php">Guides</a></li>
                        <li><a href="<?= BASE_URL ?>faq.php">FAQs</a></li>
                    </ul>
                </article>
                <article class="value">
                    <h2>Talk to us</h2>
                    <p class="muted">Call or WhatsApp <?= SITE_PHONE ?> if you need a rescue, donation or registration.</p>
                    <p><a class="btn btn-forest" href="tel:<?= SITE_PHONE_TEL ?>">Call <?= SITE_PHONE ?></a></p>
                    <p style="margin-top:10px"><a class="btn btn-saffron" href="https://wa.me/<?= SITE_WHATSAPP ?>" target="_blank" rel="noopener">WhatsApp</a></p>
                </article>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
