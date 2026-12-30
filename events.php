<?php
$pageTitle = 'NGO Events | Gau Puja, Health Camps & Awareness Yatras';
$pageDesc = 'Upcoming Right Way NGO events — गौ पूजा, health camps, plantation drives and Gau Rakshak awareness yatras.';
require_once __DIR__ . '/includes/header.php';
$events = [
    ['img' => 'aarti.png', 'date' => '20 September', 'title' => 'गौ पूजा & Annadaan', 'place' => 'Main गौशाला courtyard'],
    ['img' => 'healthcare.png', 'date' => '2 October', 'title' => 'Village health camp', 'place' => 'Rural seva area'],
    ['img' => 'environment.png', 'date' => '15 October', 'title' => 'Plantation week', 'place' => 'District level'],
    ['img' => 'gau-rakshak.png', 'date' => '5 November', 'title' => 'Gau Rakshak training camp', 'place' => 'City coordination centre'],
    ['img' => 'women.png', 'date' => '19 November', 'title' => 'Women livelihood mela', 'place' => 'Haat & exhibition'],
    ['img' => 'volunteers.png', 'date' => '12 December', 'title' => 'Youth seva conclave', 'place' => 'Open auditorium'],
];
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>aarti.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Events</p>
            <h1>Moments to come together</h1>
        </div>
    </section>
    <section class="section">
        <div class="container grid-3">
            <?php foreach ($events as $event): ?>
                <article class="event-card">
                    <img src="<?= IMG . e($event['img']) ?>" alt="<?= e($event['title']) ?>">
                    <div class="card-body">
                        <p class="eyebrow"><?= e($event['date']) ?></p>
                        <h3><?= e($event['title']) ?></h3>
                        <p class="muted"><?= e($event['place']) ?></p>
                        <a class="btn btn-ghost" href="<?= BASE_URL ?>contact.php" style="margin-top:12px">Write to join</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
