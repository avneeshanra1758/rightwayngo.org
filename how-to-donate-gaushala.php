<?php
$pageTitle = 'How to Donate to a Gaushala in India';
$pageDesc = 'Practical guide to gaushala donation in India — fodder, medical kits, monthly cow care, UPI, online donation and what to ask before you give. Right Way NGO.';
require_once __DIR__ . '/includes/header.php';
$steps = [
    ['Choose a purpose', 'Fodder, medical care, rescue fuel, shed repair or “greatest need” are clearer than a vague “for cows”. A purpose lets the team buy the right thing this week.'],
    ['Pick an amount you can repeat', '₹501 can be a day’s fodder for one गौमाता. Monthly care beats a once-in-a-lifetime splash that leaves the shelter hungry in month two.'],
    ['Use a real contact path', 'Fill the donate form so WhatsApp opens with your details, or call / WhatsApp ' . SITE_PHONE . ' directly. Confirm the name Right Way NGO before you pay. Keep the screenshot and ask for a receipt.'],
    ['Mention your city if you wish', 'A note such as “for Jaipur rescue” or “Noida Gau Rakshak kit” helps routing. Money still enters a national pool unless a restricted grant is agreed in writing.'],
    ['Stay for the unglamorous animals', 'Festival feeding is easy. Lifelong shelter for an unproductive, injured or old गौमाता is the actual gaushala job. Donate for that.'],
];
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>annadaan.png')">
        <div class="container page-hero-inner">
            <nav class="crumbs crumbs-light" aria-label="Breadcrumb">
                <a href="<?= BASE_URL ?>index.php">Home</a>
                <a href="<?= BASE_URL ?>guides.php">Guides</a>
                <span>Donate to a gaushala</span>
            </nav>
            <p class="eyebrow">Donation guide</p>
            <h1>How to donate to a gaushala without wasting the gift</h1>
            <p>Online packs for fodder, medical kits and monthly gaushala support. Choose a purpose, send the form, and complete the gift on the WhatsApp chat our team opens with you.</p>
        </div>
    </section>

    <article class="section">
        <div class="container prose-wide">
            <p class="lead">A gaushala is not a photo location. It is a kitchen, a clinic, a drain, a night watch and a promise that an animal nobody wants will still eat tomorrow. Donating well means funding those unsexy lines.</p>
            <h2>What your rupee should actually buy</h2>
            <p>Green fodder and dry fodder change with season. Water, salt and shade matter as much as grain. Medicine and a visiting veterinarian decide whether a wound becomes a death. Rescue fuel and a stretcher decide whether the animal reaches the stall at all. Right Way NGO lists <a href="<?= BASE_URL ?>donate.php">donation packs</a> so you can choose fodder, a medical kit, one-month care, gaushala support or a city Gau Rakshak team — instead of a mystery “seva fund” with no sentence attached.</p>
            <p>If you want the emotional version of cow adoption, use monthly care: you are not buying a pet, you are underwriting feed and treatment for a sheltered animal. That is more honest than a certificate that implies ownership.</p>
            <h2>Five steps we recommend</h2>
            <ol class="guide-steps">
                <?php foreach ($steps as $i => $step): ?>
                    <li><strong><?= e($step[0]) ?>.</strong> <?= e($step[1]) ?></li>
                <?php endforeach; ?>
            </ol>
            <h2>Online donation, UPI and CSR</h2>
            <p>People type “UPI donate NGO” because they want speed. Speed is fine if the number belongs to the organisation you intend. Use the donate form or call <?= SITE_PHONE ?>, confirm the name Right Way NGO, then send. Do not trust a random QR forwarded on a forwarded message.</p>
            <p>CSR teams looking for an animal-welfare NGO in India should ask for a programme note and a purpose. Donations to Right Way NGO are eligible for tax benefits under Section 80G — ask for a receipt after you give. Read <a href="<?= BASE_URL ?>verify-ngo-before-donating.php">how to verify an NGO before donating</a>. Call <?= SITE_PHONE ?> if you need certificate details.</p>
            <p class="tax-chip" style="margin:16px 0"><?php tax_badge('sm'); ?> 80G eligible</p>
            <h2>Give where the road is, not only where the temple is</h2>
            <p>Pilgrim cities see bags of grass at the gate. Highway cities see injuries at midnight. Open <a href="<?= BASE_URL ?>locations.php">your state or city page</a> so the next Gau Rakshak is local. Jaipur’s drought fodder is not Kochi’s monsoon first-aid — give for the place you care about, not a slogan.</p>
            <div class="hero-actions" style="margin-top:28px">
                <a class="btn btn-saffron" href="<?= BASE_URL ?>donate.php">Open donation packs</a>
                <a class="btn btn-ghost" href="<?= BASE_URL ?>gaushala.php">See what a gaushala needs</a>
                <a class="btn btn-forest" href="<?= BASE_URL ?>locations.php">Donate with a city in mind</a>
            </div>
        </div>
    </article>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
