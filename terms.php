<?php
$pageTitle = 'Terms of Use | Right Way NGO Website';
$pageDesc = 'Terms of use for www.rightwayngo.org — donations, Gau Rakshak registration and website content.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>gaushala.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Policy</p>
            <h1>Terms of Use</h1>
        </div>
    </section>
    <section class="section">
        <div class="container" style="max-width:800px">
            <p class="muted">This website is run by <?= SITE_NAME ?>. Content is for seva and awareness. Donations and registration are voluntary. Gau Rakshak appointment is subject to verification, and the organisation reserves the right to decide. Website images illustrate the spirit of seva. Donations are eligible for tax benefits under Section 80G.</p>
            <p class="muted" style="margin-top:16px">Contact: <?= SITE_PHONE ?> · <?= SITE_EMAIL ?></p>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
