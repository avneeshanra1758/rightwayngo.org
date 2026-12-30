<?php
$pageTitle = 'NGO Programs in India | Education, Health, Women & Gau Raksha';
$pageDesc = 'Right Way NGO programmes — cow protection, gaushala, education, healthcare, women empowerment, environment, children, disaster relief and rural development.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>volunteers.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Programs</p>
            <h1>The full map of seva</h1>
            <p>गौ रक्षा is at the centre. Around it is every field in which an NGO stands for society.</p>
        </div>
    </section>
    <section class="section">
        <div class="container grid-3">
            <?php foreach (programs() as $program): ?>
                <article class="card program-card">
                    <div class="thumb"><img src="<?= IMG . e($program['img']) ?>" alt="<?= e($program['title']) ?>"></div>
                    <div class="card-body">
                        <p class="eyebrow"><?= e($program['en']) ?></p>
                        <h3><?= e($program['title']) ?></h3>
                        <p><?= e($program['desc']) ?></p>
                        <a class="btn btn-ghost" href="<?= BASE_URL . e($program['file']) ?>" style="margin-top:14px">Open page</a>
                        </div>
                    </article>
                <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
