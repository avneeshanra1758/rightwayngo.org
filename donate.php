<?php
require_once __DIR__ . '/includes/config.php';
if (form_posted()) {
    redirect_form_to_whatsapp('Donation request', [
        'Name' => post_field('name'),
        'Mobile' => post_field('phone'),
        'Email' => post_field('email'),
        'Amount (Rs)' => post_field('amount'),
        'Purpose' => post_field('purpose'),
        'Message' => post_field('message'),
    ]);
}
$pageTitle = 'Donate to NGO India | Gaushala Donation, Feed a Cow & UPI';
$pageDesc = 'Donate to Right Way NGO — gaushala fodder, medical kits, monthly cow care. Donations eligible for tax benefits under Section 80G. Helpline ' . SITE_PHONE . '.';
$prefill = isset($_GET['amount']) ? preg_replace('/\D/', '', $_GET['amount']) : '';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>donate-hands.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Donate</p>
            <h1>Your donation is a गौमाता's next meal</h1>
            <p>Fodder, medicine, rescue vehicles and गौशाला — every rupee has a clear use.</p>
            <p class="tax-chip" style="margin-top:16px"><?php tax_badge('sm'); ?> Eligible under Section 80G</p>
        </div>
    </section>

    <section class="section">
        <div class="container split">
            <div class="form-card">
                <h2>Donation form</h2>
                <p class="muted">Choose an amount below or type your own. Submit to send details on WhatsApp — our team will share UPI / bank steps on the same chat.</p>
                <div class="chips" style="margin:18px 0">
                    <?php foreach (donation_plans() as $plan): ?>
                        <button type="button" class="chip btn-ghost" data-amount="<?= $plan['amount'] ?>">₹<?= number_format($plan['amount']) ?> · <?= e($plan['label']) ?></button>
                    <?php endforeach; ?>
                </div>
                <form class="form" method="post" action="">
                    <div class="form-row">
                        <label>Full name<input name="name" required placeholder="Your name"></label>
                        <label>Mobile<input name="phone" required placeholder="10-digit number"></label>
                    </div>
                    <div class="form-row">
                        <label>Email<input type="email" name="email" placeholder="name@email.com"></label>
                        <label>Amount (₹)<input name="amount" type="number" min="1" value="<?= e($prefill) ?>" required></label>
                    </div>
                    <label>Purpose of donation
                        <select name="purpose">
                            <option>Fodder for गौमाता</option>
                            <option>Medical care & rescue</option>
                            <option>Gaushala repair / construction</option>
                            <option>Gau Rakshak network</option>
                            <option>Education & child welfare</option>
                            <option>Health camps</option>
                            <option>Disaster relief</option>
                            <option>Where the need is greatest</option>
                        </select>
                    </label>
                    <label>Message<textarea name="message" placeholder="Anything you would like to share"></textarea></label>
                    <button class="btn btn-saffron" type="submit">Send on WhatsApp</button>
                </form>
            </div>
            <div>
                <div class="media-card short"><img src="<?= IMG ?>annadaan.png" alt="Donation"></div>
                <article class="value" style="margin-top:18px">
                    <h3>Tax &amp; receipt</h3>
                    <p class="muted" style="display:flex;align-items:flex-start;gap:10px;margin-top:8px">
                        <?php tax_badge('sm'); ?>
                        <span>Donations are eligible under Section 80G. Ask for a receipt on the same WhatsApp chat after you give.</span>
                    </p>
                </article>
                <article class="value" style="margin-top:18px">
                    <h3>Call or WhatsApp</h3>
                    <p class="muted">Prefer to talk first? The same helpline shares UPI and bank details.</p>
                    <p><a class="btn btn-forest" href="tel:<?= SITE_PHONE_TEL ?>">Call <?= SITE_PHONE ?></a></p>
                    <p style="margin-top:10px"><a class="btn btn-ghost" href="https://wa.me/<?= SITE_WHATSAPP ?>?text=<?= rawurlencode('Namaste, I would like to donate to Right Way NGO.') ?>" target="_blank" rel="noopener">WhatsApp</a></p>
                </article>
                <article class="value" style="margin-top:18px">
                    <h3>How to donate well</h3>
                    <p class="muted">Purpose first: fodder, medicine, rescue or monthly care. <a href="<?= BASE_URL ?>how-to-donate-gaushala.php">Read the gaushala donation guide</a>.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section band">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Give with a city in mind</p>
                <h2>Gaushala donation that maps to a real place</h2>
                <p class="muted">Mention your city in the form message, or open a unique location page, then return here with a pack.</p>
            </div>
            <div class="pill-grid">
                <?php foreach (array_slice(featured_cities(), 0, 12, true) as $slug => $city): ?>
                    <a class="pill-link" href="<?= e(location_city_url($slug)) ?>"><?= e($city['name']) ?><span>Donate / Gau Rakshak</span></a>
                <?php endforeach; ?>
            </div>
            <p style="margin-top:18px"><a class="btn btn-ghost" href="<?= BASE_URL ?>locations.php">All Indian states &amp; cities</a></p>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
