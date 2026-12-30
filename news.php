<?php
$pageTitle = 'News & Campaign Updates | Right Way NGO';
$pageDesc = 'Latest news, cow protection campaign updates and press notes from Right Way NGO.';
require_once __DIR__ . '/includes/header.php';
$news = [
    ['gaushala.png', 'New गौशाला unit expanding', 'Shed work is on for more shelter and a medical room.'],
    ['gau-rakshak.png', 'Gau Rakshak registration drive', 'A special call to appoint volunteers in more cities.'],
    ['education.png', 'Value-education week', 'Dialogues on compassion and environment held in schools.'],
    ['disaster.png', 'Monsoon relief review', 'Fodder and ration reached flood-affected areas.'],
    ['donate-hands.png', 'Donor appreciation', 'Regular donors will receive receipts and an impact summary.'],
    ['volunteers.png', 'Volunteer orientation', 'A monthly intro session for new companions.'],
];
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>roadside-seva.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">News</p>
            <h1>Latest from the organisation</h1>
        </div>
    </section>
    <section class="section">
        <div class="container grid-3">
            <?php foreach ($news as $item): ?>
                <article class="news-card">
                    <img src="<?= IMG . e($item[0]) ?>" alt="">
                    <div class="card-body">
                        <h3><?= e($item[1]) ?></h3>
                        <p class="muted"><?= e($item[2]) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
