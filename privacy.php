<?php
$pageTitle = 'Privacy Policy | Right Way NGO';
$pageDesc = 'Privacy policy of Right Way NGO — how donation, Gau Rakshak and contact form data is used.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>rural.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Policy</p>
            <h1>Privacy Policy</h1>
        </div>
    </section>
    <section class="section">
        <div class="container" style="max-width:800px">
            <p class="lead">We use information shared on registration, donation and contact forms only for seva, communication and legal needs of the organisation.</p>
            <ul class="list-check">
                <li>Name, phone, email and address are kept for seva coordination</li>
                <li>Information is not sold to third parties without consent</li>
                <li>Donation and form details are shared with our team on WhatsApp so we can respond quickly</li>
                <li>You may request correction or deletion at <?= SITE_EMAIL ?></li>
            </ul>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
