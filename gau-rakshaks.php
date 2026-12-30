<?php
$pageTitle = 'Our Gau Rakshak Directory | City Volunteers';
$pageDesc = 'Meet Right Way NGO Gau Rakshak volunteers across Indian cities. See how many local responders are registered. ID cards are private — only each volunteer can download their own.';
require_once __DIR__ . '/includes/header.php';
$members = rakshak_public_list();
$count = count($members);
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>volunteers.png')">
        <div class="container page-hero-inner">
            <nav class="crumbs crumbs-light" aria-label="Breadcrumb">
                <a href="<?= BASE_URL ?>index.php">Home</a>
                <a href="<?= BASE_URL ?>gau-rakshak.php">Gau Rakshak</a>
                <span>Directory</span>
            </nav>
            <p class="eyebrow">City volunteers</p>
            <h1>Our Gau Rakshak network</h1>
            <p><?= $count ?> registered responder<?= $count === 1 ? '' : 's' ?> so far. Photos and cities are public. ID card download stays private to each volunteer.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head wide">
                <p class="eyebrow">Directory</p>
                <h2><?= $count ? 'Registered Gau Rakshak' : 'No registrations yet' ?></h2>
                <p class="muted">Want to join? <a href="<?= BASE_URL ?>gau-rakshak.php">Fill the form with your photo</a> and receive your ID card to download.</p>
            </div>

            <?php if (!$members): ?>
                <article class="value" style="max-width:640px">
                    <h3>Be the first in your city</h3>
                    <p class="muted">Register with a clear photo. Your ID card is generated instantly. Others will see your name and city here — not your download link.</p>
                    <a class="btn btn-saffron" href="<?= BASE_URL ?>gau-rakshak.php">Become a Gau Rakshak</a>
                </article>
            <?php else: ?>
                <div class="rakshak-grid">
                    <?php foreach ($members as $m): ?>
                        <article class="rakshak-card">
                            <div class="rakshak-photo">
                                <img src="<?= BASE_URL ?>gau-rakshak-photo.php?id=<?= e($m['id']) ?>" alt="<?= e($m['name']) ?>" width="200" height="240" loading="lazy">
                            </div>
                            <div class="rakshak-meta">
                                <p class="eyebrow"><?= e($m['code']) ?></p>
                                <h3><?= e($m['name']) ?></h3>
                                <p><?= e($m['city']) ?><?= $m['state'] ? ', ' . e($m['state']) : '' ?></p>
                                <?php if (!empty($m['created'])): ?>
                                    <p class="muted" style="font-size:0.85rem">Joined <?= e(date('d M Y', strtotime($m['created']))) ?></p>
                                <?php endif; ?>
                                <p class="rakshak-lock">ID card private · not downloadable here</p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <p style="margin-top:28px">
                <a class="btn btn-saffron" href="<?= BASE_URL ?>gau-rakshak.php">Register &amp; get your ID</a>
                <a class="btn btn-ghost" href="<?= BASE_URL ?>locations.php">Find your city</a>
            </p>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
