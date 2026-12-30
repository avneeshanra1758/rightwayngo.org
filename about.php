<?php
$pageTitle = 'About Right Way NGO | Cow Protection & Community Seva';
$pageDesc = 'About Right Way NGO — Indian cow protection organisation working on gaushala care, Gau Rakshak networks, education, healthcare and rural seva.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>about-care.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">About Us</p>
            <h1>Turning compassion into an organisation</h1>
            <p>Right Way NGO is a family of people who treat गौमाता रक्षा as dharma and community seva as karma.</p>
        </div>
    </section>

    <section class="section">
        <div class="container split">
            <div>
                <img class="about-logo" src="<?= IMG . SITE_LOGO ?>" alt="Right Way NGO" width="320" height="106">
                <p class="eyebrow">Our story</p>
                <h2>A journey that began with one resolve</h2>
                <p class="lead">Injured गौमाता on the roads, hunger in dry villages, and families who never found an NGO's door — these scenes gave birth to Right Way NGO.</p>
                <p class="muted">We believe गौ रक्षा is not only animal welfare. It is the protection of farming, rural economy, environment and Indian culture. So we do not stop at running a गौशाला. We work in every field a responsible NGO serves.</p>
            </div>
            <div class="media-card"><img src="<?= IMG ?>gaushala.png" alt="Gaushala"></div>
        </div>
    </section>

    <section class="section band">
        <div class="container">
            <div class="section-head">
                <h2>How we work</h2>
            </div>
            <div class="grid-3">
                <article class="value"><h3>1. Listen</h3><p class="muted">The first alert comes from the helpline, Gau Rakshak network and village meetings.</p></article>
                <article class="value"><h3>2. Reach</h3><p class="muted">The local team rescues, gives first aid and takes the animal to the nearest गौशाला.</p></article>
                <article class="value"><h3>3. Care</h3><p class="muted">Fodder, medical care, shelter — and social support for families when needed.</p></article>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container split reverse">
            <div class="media-card"><img src="<?= IMG ?>volunteers.png" alt="Volunteer group"></div>
            <div>
                <p class="eyebrow">What we stand for</p>
                <h2>Transparency, seva and local strength</h2>
                <ul class="list-check">
                    <li>No campaign is complete without local Gau Rakshak</li>
                    <li>Donations stay tied to fodder, medicine and programs</li>
                    <li>80G tax benefits on eligible contributions</li>
                    <li>Women, youth and elders — everyone has a role</li>
                    <li>Seva above religion, caste or language</li>
                    <li>Respect for both law and compassion</li>
                </ul>
                <div class="hero-actions">
                    <?php tax_badge('sm'); ?>
                    <a class="btn btn-saffron" href="<?= BASE_URL ?>donate.php">Support us</a>
                    <a class="btn btn-ghost" href="<?= BASE_URL ?>team.php">Meet the team</a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
