<?php
$pageTitle = 'NGO FAQs | Donation, Gau Rakshak, Gaushala & 80G';
$pageDesc = 'FAQs on donating to Right Way NGO, becoming a Gau Rakshak, gaushala care, receipts and how we handle 80G — we do not invent certificate numbers.';
require_once __DIR__ . '/includes/header.php';
$faqs = [
    ['What does Right Way NGO do?', 'Our core work is cow protection — rescue, treatment and gaushala care for distressed गौमाता. We also run education, healthcare, women empowerment, environment, child welfare, disaster relief, rural development, elderly care and skill programmes.'],
    ['How do I donate to a gaushala online?', 'Open the Donate page, pick a pack or type an amount, and submit. WhatsApp opens with your details. Our team shares UPI / bank steps on that chat. Read the gaushala donation guide for purpose-wise giving.'],
    ['How do I become a Gau Rakshak in my city?', 'Fill the Gau Rakshak form with your real city and state. After verification and a short orientation you can be linked to that city. City pages fill the city field for you so the form matches where you live.'],
    ['Do you have a gaushala near me?', 'Open Locations and pick your state or city. If your town is not listed, still register as a Gau Rakshak with your real city — we appoint from the form, not from a map pin.'],
    ['Is there 80G tax exemption?', 'Yes. Donations to Right Way NGO are eligible for tax benefits under Section 80G. Ask for a receipt on the WhatsApp chat after you give. Call ' . SITE_PHONE . ' if you need certificate details.'],
    ['Does a small amount help?', 'Yes. ₹501 can become one day of fodder. Recurring small gifts keep a kitchen running longer than a single festival bag of grass.'],
    ['How do I report an injured cow?', 'Call or WhatsApp ' . SITE_PHONE . ' with the landmark. Do not wait to finish filming. A nearby Gau Rakshak is the intended first responder.'],
    ['Is the organisation only about cow protection?', 'Gau raksha is the centre. A full NGO still owes education, health, women, children, disaster and rural work to the same villages that keep cattle.'],
    ['How can companies do CSR with you?', 'Start with a purpose (fodder, medical, city Gau Rakshak, education camp). Donations are eligible under Section 80G — ask for a receipt and certificate details on WhatsApp ' . SITE_PHONE . '.'],
    ['What is the age to volunteer?', 'Usually 18 years or above. School awareness programmes may include children with a parent. Gau Rakshak appointment is 18+.'],
    ['Will I get a receipt?', 'Yes. After you complete the gift on the UPI or bank details we share, ask for a receipt on the same WhatsApp chat.'],
    ['How do I verify this website?', 'Match the phone ' . SITE_PHONE . ', email ' . SITE_EMAIL . ', and domain ' . SITE_DOMAIN . '. Read Privacy and Terms. Use the verification guide. Call before you send money to a forwarded QR.'],
];
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>donate-hands.png')">
        <div class="container page-hero-inner">
            <nav class="crumbs crumbs-light" aria-label="Breadcrumb">
                <a href="<?= BASE_URL ?>index.php">Home</a>
                <a href="<?= BASE_URL ?>guides.php">Guides</a>
                <span>FAQs</span>
            </nav>
            <p class="eyebrow">FAQs</p>
            <h1>Donation, Gau Rakshak and gaushala — answered plainly</h1>
        </div>
    </section>
    <section class="section">
        <div class="container" style="max-width:860px">
            <?php foreach ($faqs as $faq): ?>
                <details class="faq">
                    <summary><?= e($faq[0]) ?></summary>
                    <p class="muted" style="margin-top:10px"><?= e($faq[1]) ?></p>
                </details>
            <?php endforeach; ?>
            <p style="margin-top:28px">Next: <a href="<?= BASE_URL ?>how-to-donate-gaushala.php">how to donate</a> · <a href="<?= BASE_URL ?>how-to-become-gau-rakshak.php">how to become a Gau Rakshak</a> · <a href="<?= BASE_URL ?>verify-ngo-before-donating.php">verify an NGO</a> · <a href="<?= BASE_URL ?>locations.php">find your city</a></p>
        </div>
    </section>
</main>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static function ($faq) {
        return [
            '@type' => 'Question',
            'name' => $faq[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
        ];
    }, $faqs),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
