<?php
$pageTitle = 'Gaushala Donation & Cow Shelter Care | Right Way NGO';
$pageDesc = 'Support a gaushala — clean shelter, daily fodder, medical rooms and dignity for गौमाता. Donate, volunteer or adopt a week of care with Right Way NGO.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>gaushala.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Gaushala</p>
            <h1>A home's shade, a family's care</h1>
        </div>
    </section>
    <section class="section">
        <div class="container split">
            <div class="media-card"><img src="<?= IMG ?>hero-cows.png" alt="Gaushala courtyard"></div>
            <div>
                <h2>What a good गौशाला looks like</h2>
                <p class="muted">A fence is not enough. Open air, dry flooring, shade, drinking water, a separate treatment room, a calf house and a corner for elderly गौमाता — this is our standard.</p>
                <ul class="list-check">
                    <li>Daily cleaning and gobar management</li>
                    <li>Gobar compost and panchgavya-based work</li>
                    <li>Visiting hours for darshan and seva</li>
                    <li>Fodder bought from local farmers — double income</li>
                </ul>
                <a class="btn btn-forest" href="<?= BASE_URL ?>volunteer.php">Serve at a गौशाला</a>
            </div>
        </div>
    </section>
    <section class="section band">
        <div class="container">
            <div class="section-head"><h2>How you can adopt a गौशाला</h2></div>
            <div class="grid-3">
                <article class="plan"><div class="amount">₹2,100</div><h3>One week of fodder</h3><p>A week's food for one गौमाता.</p></article>
                <article class="plan featured"><div class="amount">₹11,000</div><h3>Shed repair</h3><p>Roof and flooring that keep out rain and sun.</p></article>
                <article class="plan"><div class="amount">₹51,000</div><h3>Medical room</h3><p>Equipment, medicine and veterinary support.</p></article>
            </div>
            <p style="margin-top:22px;display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                <?php tax_badge('sm'); ?>
                <a class="btn btn-saffron" href="<?= BASE_URL ?>donate.php">Donate to a gaushala</a>
                <a class="btn btn-ghost" href="<?= BASE_URL ?>how-to-donate-gaushala.php">How gaushala donation works</a>
                <a class="btn btn-forest" href="<?= BASE_URL ?>locations.php">Find your city</a>
            </p>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
