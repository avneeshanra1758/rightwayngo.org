<?php
require_once __DIR__ . '/header.php';
$image = $image ?? 'hero-cows.png';
$eyebrow = $eyebrow ?? 'Program';
$points = $points ?? [];
$extraImg = $extraImg ?? $image;
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG . e($image) ?>')">
        <div class="container page-hero-inner">
            <p class="eyebrow"><?= e($eyebrow) ?></p>
            <h1><?= e($heading) ?></h1>
            <p><?= e($intro) ?></p>
        </div>
    </section>
    <section class="section">
        <div class="container split">
            <div>
                <p class="lead"><?= e($lead) ?></p>
                <ul class="list-check">
                    <?php foreach ($points as $point): ?>
                        <li><?= e($point) ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="hero-actions">
                    <a class="btn btn-saffron" href="<?= BASE_URL ?>donate.php">Donate for this work</a>
                    <a class="btn btn-ghost" href="<?= BASE_URL ?>volunteer.php">Volunteer</a>
                </div>
            </div>
            <div class="media-card"><img src="<?= IMG . e($extraImg) ?>" alt="<?= e($heading) ?>"></div>
        </div>
    </section>
    <section class="section band">
        <div class="container grid-3">
            <article class="value"><h3>Local reach</h3><p class="muted">Teams and partners at both village and city level.</p></article>
            <article class="value"><h3>Linked to गौ सेवा</h3><p class="muted">Wherever possible, programs stay connected to the गौशाला and rural livelihood.</p></article>
            <article class="value"><h3>Your role</h3><p class="muted">Donate, give time, train others or contribute material — every kind of help counts.</p></article>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Keep going</p>
                <h2>Donation, Gau Rakshak and your city</h2>
            </div>
            <div class="grid-3">
                <article class="value"><h3>Donate for this programme</h3><p>Fodder, medical kits and monthly care sit on the same donate page as gaushala packs.</p><a href="<?= BASE_URL ?>donate.php">Donate →</a></article>
                <article class="value"><h3>Become a Gau Rakshak</h3><p>City-wise registration so cow protection and community seva have a neighbour on call.</p><a href="<?= BASE_URL ?>gau-rakshak.php">Register →</a></article>
                <article class="value"><h3>Find your location</h3><p>Cow protection, donation and Gau Rakshak registration in your state or city.</p><a href="<?= BASE_URL ?>locations.php">Locations →</a></article>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/footer.php'; ?>
