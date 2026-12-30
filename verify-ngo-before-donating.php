<?php
$pageTitle = 'How to Verify an NGO Before Donating in India';
$pageDesc = 'Check an NGO before you donate — identity, purpose, phone, documents and registries. Right Way NGO will not invent 80G, CIN or Darpan numbers.';
require_once __DIR__ . '/includes/header.php';
$checks = [
    ['Name and phone match', 'The website, the UPI name and the person on the call should agree. Right Way NGO’s public helpline is ' . SITE_PHONE . ' and email is ' . SITE_EMAIL . '. If a stranger sends a QR with a different legal name, stop.'],
    ['Purpose is a sentence', '“Gau seva” is not a budget line. Fodder, medicine, rescue, education camp or flood ration is. Ask what this month’s money buys. We publish packs on the donate page for that reason.'],
    ['Documents you can actually see', '80G, 12A, CSR-1, Darpan, CIN — these are real categories in Indian nonprofit life. They are also the favourite things for fake sites to invent. If a page types a certificate number it cannot show, treat it as marketing, not compliance.'],
    ['Registries, not screenshots', 'When you have a number, look it up on the official portal that issued it. Do not trust a JPEG with a seal. We will add certificate files here when they are in hand.'],
    ['Local existence', 'A Gau Rakshak in your city, a visiting hour, a coordinator who answers: these are weaker than a CIDR entry but stronger than a copied “best NGO in India” paragraph. Use our location pages, then call.'],
    ['Receipt path', 'Ask how receipts will be issued. After you donate via the details we share on WhatsApp, request a receipt on the same chat. Silence about money is a warning sign on any site.'],
];
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>donate-hands.png')">
        <div class="container page-hero-inner">
            <nav class="crumbs crumbs-light" aria-label="Breadcrumb">
                <a href="<?= BASE_URL ?>index.php">Home</a>
                <a href="<?= BASE_URL ?>guides.php">Guides</a>
                <span>Verify an NGO</span>
            </nav>
            <p class="eyebrow">Donor protection</p>
            <h1>How to verify an NGO before you donate</h1>
            <p>Match the name, phone and purpose before you pay. This checklist works for Right Way NGO and for any other organisation asking for money.</p>
        </div>
    </section>
    <article class="section">
        <div class="container prose-wide">
            <p class="lead">You should verify Right Way NGO with the same coldness you use on a stranger’s fundraiser. We prefer that. A cow protection NGO that asks for money while hiding its paperwork is not “humble”; it is unfinished — or worse.</p>
            <h2>A practical checklist</h2>
            <ol class="guide-steps">
                <?php foreach ($checks as $check): ?>
                    <li><strong><?= e($check[0]) ?>.</strong> <?= e($check[1]) ?></li>
                <?php endforeach; ?>
            </ol>
            <h2>Tax benefits and paperwork</h2>
            <p>Donations to Right Way NGO are eligible for tax benefits under Section 80G. Ask for a receipt after you give. Call <?= SITE_PHONE ?> or email <?= SITE_EMAIL ?> if you need certificate details. Still match the UPI name to Right Way NGO, and do not pay a forwarded QR with a different legal name.</p>
            <h2>What else to look for</h2>
            <p>A working helpline, a named purpose for the money, and a coordinator who answers are more useful than a long list of slogans. Use our <a href="<?= BASE_URL ?>locations.php">state and city pages</a>, the <a href="<?= BASE_URL ?>how-to-donate-gaushala.php">donation guide</a> and <a href="<?= BASE_URL ?>faq.php">FAQs</a> if you want the practical next step.</p>
            <div class="hero-actions" style="margin-top:28px">
                <a class="btn btn-forest" href="tel:<?= SITE_PHONE_TEL ?>">Call <?= SITE_PHONE ?></a>
                <a class="btn btn-saffron" href="<?= BASE_URL ?>donate.php">Donate after you are satisfied</a>
                <a class="btn btn-ghost" href="<?= BASE_URL ?>contact.php">Ask a due-diligence question</a>
            </div>
        </div>
    </article>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
