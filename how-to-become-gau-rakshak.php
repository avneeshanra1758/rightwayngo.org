<?php
$pageTitle = 'How to Become a Gau Rakshak in Your City';
$pageDesc = 'Register as a Gau Rakshak with Right Way NGO — city-wise appointment, training, helpline connect and what you actually do when an injured cow is reported.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>gau-rakshak.png')">
        <div class="container page-hero-inner">
            <nav class="crumbs crumbs-light" aria-label="Breadcrumb">
                <a href="<?= BASE_URL ?>index.php">Home</a>
                <a href="<?= BASE_URL ?>guides.php">Guides</a>
                <span>Become a Gau Rakshak</span>
            </nav>
            <p class="eyebrow">Appointment guide</p>
            <h1>How to become a Gau Rakshak — city first, badge later</h1>
            <p>Gau Rakshak registration is not a social-media title. It is a promise that when a गौमाता is down in your town, a reachable human exists.</p>
        </div>
    </section>
    <article class="section">
        <div class="container prose-wide">
            <p class="lead">India does not have a shortage of opinions about cow protection. It has a shortage of people who will leave a house at 11 p.m. with water, a rope and the vet’s number. That person is a Gau Rakshak.</p>
            <h2>Who should register</h2>
            <p>Any Indian resident 18 or older — student, farmer, shopkeeper, driver, homemaker, retired officer — who can be contacted and can reach a nearby landmark. You do not need to own a gaushala. A two-wheeler helps; it is not a religious test. If you only want a photo in an orange scarf, this is the wrong form.</p>
            <h2>What happens after you submit</h2>
            <ol class="guide-steps">
                <li><strong>Form + photo.</strong> Fill <a href="<?= BASE_URL ?>gau-rakshak.php">Gau Rakshak registration</a> with your real city, state, locality, why you want the role, and a clear face photo. City pages such as <a href="<?= e(location_city_url('delhi')) ?>">Delhi</a>, <a href="<?= e(location_city_url('jaipur')) ?>">Jaipur</a> or <a href="<?= e(location_city_url('varanasi')) ?>">Varanasi</a> pre-fill the city.</li>
                <li><strong>ID card.</strong> Your colourful ID card (logo, photo, name, city, ID number) is generated at once. Download it from your private link — the <a href="<?= BASE_URL ?>gau-rakshaks.php">public directory</a> shows your name and photo but cannot download anyone’s card.</li>
                <li><strong>Verification.</strong> The team may call, ask for ID, and check that you live where you claim. Fake addresses waste rescue minutes.</li>
                <li><strong>Orientation &amp; linking.</strong> Short training on approach, traffic safety, first aid limits, and when to wait for a veterinarian. You are joined to a city coordinator and the helpline protocol.</li>
            </ol>
            <h2>What you actually do</h2>
            <p>You take alerts in your patch. You reach if you can do so safely. You keep water in the vehicle in summer. You do not start a crowd fight. You do not film for ten minutes before calling. You update the coordinator so the same animal is not “rescued” on three WhatsApp groups and helped in none.</p>
            <p>Cow protection NGO work in India fails when everyone is a commentator. Gau Rakshak work succeeds when the map has names. If your district has no team yet, register anyway — new cities are appointed from the queue, not from empty webpages. We refuse to publish 400 thin district clones; we would rather have 80 honest city pages and a form that works for the rest.</p>
            <h2>How this ties to donation and programmes</h2>
            <p>A Gau Rakshak without fodder money still has to leave the animal on the road. Point donors to <a href="<?= BASE_URL ?>how-to-donate-gaushala.php">gaushala donation</a> and the <a href="<?= BASE_URL ?>donate.php">packs</a>. Point neighbours to <a href="<?= BASE_URL ?>gauraksha.php">cow protection</a>, <a href="<?= BASE_URL ?>volunteer.php">volunteering</a> and <a href="<?= BASE_URL ?>programs.php">education, health and disaster programmes</a> so the organisation is not a single-issue poster.</p>
            <div class="hero-actions" style="margin-top:28px">
                <a class="btn btn-saffron" href="<?= BASE_URL ?>gau-rakshak.php">Open the registration form</a>
                <a class="btn btn-ghost" href="<?= BASE_URL ?>locations.php">Pick your city first</a>
            </div>
        </div>
    </article>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
