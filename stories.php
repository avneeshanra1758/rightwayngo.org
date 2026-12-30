<?php
$pageTitle = 'Success Stories | Rescued Cows & Village Seva';
$pageDesc = 'Success stories from Right Way NGO — rescued गौमाता, Gau Rakshak action and village programmes.';
require_once __DIR__ . '/includes/header.php';
$stories = [
    ['rescue-cow.png', 'A night on the highway', 'After a truck collision, Gau Rakshak called a vet within hours. Today that गौमाता walks again.'],
    ['calves.png', 'Three orphan calves', 'After the flood, the mother was lost. Milk and warmth at the गौशाला saved them.'],
    ['women.png', 'A group of twelve sisters', 'With gobar diyas and stitching, village women saw their first shared income.'],
    ['healthcare.png', 'Time found at a camp', 'A check-up in a far village put an elder on regular medicine.'],
    ['environment.png', 'A dry bund turned green', 'In one season, 800 plants and gobar compost softened the soil.'],
    ['gau-rakshak.png', 'A new protector in the city', 'A shopkeeper registered, and now crisis calls on his street are answered by him.'],
];
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>rescue-cow.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Stories</p>
            <h1>Not numbers — faces and lives</h1>
        </div>
    </section>
    <section class="section">
        <div class="container grid-3">
            <?php foreach ($stories as $story): ?>
                <article class="story-card">
                    <img src="<?= IMG . e($story[0]) ?>" alt="<?= e($story[1]) ?>">
                    <div class="card-body">
                        <h3><?= e($story[1]) ?></h3>
                        <p class="muted"><?= e($story[2]) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
