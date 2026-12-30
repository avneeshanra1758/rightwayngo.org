<?php
$pageTitle = 'Guides: Donate, Gau Rakshak & Verify an NGO';
$pageDesc = 'How to donate to a gaushala, become a Gau Rakshak, and check an NGO before you give — from Right Way NGO.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>donate-hands.png')">
        <div class="container page-hero-inner">
            <nav class="crumbs crumbs-light" aria-label="Breadcrumb">
                <a href="<?= BASE_URL ?>index.php">Home</a>
                <span>Guides</span>
            </nav>
            <p class="eyebrow">Learn before you give</p>
            <h1>Three guides for donors and Gau Rakshak</h1>
            <p>Read these before you donate or register. They cover purpose-wise giving, city appointment, and how to check an organisation on the phone and on paper.</p>
        </div>
    </section>
    <section class="section">
        <div class="container grid-3">
            <?php foreach (guides() as $guide): ?>
                <article class="card">
                    <div class="card-body">
                        <p class="eyebrow">Guide</p>
                        <h2><?= e($guide['title']) ?></h2>
                        <p><?= e($guide['desc']) ?></p>
                        <a class="btn btn-ghost" href="<?= BASE_URL . e($guide['file']) ?>" style="margin-top:14px">Read guide</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="section band">
        <div class="container split">
            <div>
                <h2>Then pick a place and a role</h2>
                <p>After you read, <a href="<?= BASE_URL ?>locations.php">open your state or city</a>, <a href="<?= BASE_URL ?>donate.php">donate</a>, or <a href="<?= BASE_URL ?>gau-rakshak.php">register as a Gau Rakshak</a>. Interlinking only helps if the next click is a real action.</p>
            </div>
            <div class="hero-actions">
                <a class="btn btn-saffron" href="<?= BASE_URL ?>donate.php">Donate</a>
                <a class="btn btn-forest" href="<?= BASE_URL ?>locations.php">Find your city</a>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
