<?php
$pageTitle = 'Our Team | Coordinators, Animal Care & Gau Rakshak';
$pageDesc = 'Meet the seva team of Right Way NGO — coordinators, animal care, volunteers and city Gau Rakshak across India.';
require_once __DIR__ . '/includes/header.php';
$roles = [
    ['gau-rakshak.png', 'City Gau Rakshak', 'The first point for rescue and alerts at city level.'],
    ['healthcare.png', 'Veterinary support', 'Treatment, vaccination and health protocols.'],
    ['women.png', 'Women cell', 'Livelihood and community organising.'],
    ['volunteers.png', 'Youth volunteer wing', 'Camps, documentation and digital outreach.'],
    ['elderly.png', 'Senior advisory board', 'Experience and guidance.'],
    ['education.png', 'Education & awareness', 'School and village dialogues.'],
];
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>volunteers.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Team</p>
            <h1>Sevak first, title later</h1>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <p class="lead" style="max-width:70ch;margin-bottom:28px">The organisation works through roles — city Gau Rakshak, veterinary support, volunteers — because the system matters more than portraits.</p>
            <div class="grid-3">
                <?php foreach ($roles as $role): ?>
                    <article class="team-card">
                        <img src="<?= IMG . e($role[0]) ?>" alt="">
                        <div class="card-body">
                            <h3><?= e($role[1]) ?></h3>
                            <p class="muted"><?= e($role[2]) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
