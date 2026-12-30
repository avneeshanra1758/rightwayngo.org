<?php
$pageTitle = 'Gallery | Gaushala, Rescue & Volunteer Photos';
$pageDesc = 'Photo gallery of Right Way NGO — gaushala care, cow rescue, volunteers and community programmes across India.';
require_once __DIR__ . '/includes/header.php';
$photos = [
    ['hero-cows.png', 'गौमाता in golden light'],
    ['gaushala.png', 'Shelter and peace'],
    ['about-care.png', 'Hands in seva'],
    ['rescue-cow.png', 'Treatment and compassion'],
    ['calves.png', 'Raising calves'],
    ['fodder.png', 'Daily fodder'],
    ['roadside-seva.png', 'Roadside seva'],
    ['aarti.png', 'Community aarti'],
    ['volunteers.png', 'Volunteer family'],
    ['education.png', 'Education session'],
    ['healthcare.png', 'Health camp'],
    ['women.png', 'Women’s group'],
    ['environment.png', 'Tree plantation'],
    ['disaster.png', 'Relief work'],
    ['rural.png', 'Village life'],
    ['elderly.png', 'Elderly care'],
    ['skill.png', 'Skill training'],
    ['annadaan.png', 'Symbol of prosperity'],
    ['child-welfare.png', 'Learning courtyard'],
    ['donate-hands.png', 'Light of daan'],
    ['gau-rakshak.png', 'Gau Rakshak'],
];
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>hero-cows.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Gallery</p>
            <h1>Memories of seva</h1>
        </div>
    </section>
    <section class="section">
        <div class="container gallery-grid">
            <?php foreach ($photos as $photo): ?>
                <figure>
                    <img src="<?= IMG . e($photo[0]) ?>" alt="<?= e($photo[1]) ?>">
                    <figcaption><?= e($photo[1]) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
