<?php
require_once __DIR__ . '/includes/config.php';
if (form_posted()) {
    redirect_form_to_whatsapp('Website enquiry', [
        'Name' => post_field('name'),
        'Mobile' => post_field('phone'),
        'Email' => post_field('email'),
        'Subject' => post_field('topic'),
        'Message' => post_field('message'),
    ]);
}
$pageTitle = 'Contact Right Way NGO | Helpline ' . SITE_PHONE;
$pageDesc = 'Contact Right Way NGO — phone ' . SITE_PHONE . ', WhatsApp, email info@rightwayngo.org. Cow rescue alerts, donations, Gau Rakshak and partnerships.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>rural.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Contact</p>
            <h1>We would like to hear from you</h1>
        </div>
    </section>
    <section class="section">
        <div class="container grid-2">
            <div class="form-card">
                <h2>Send a message</h2>
                <p class="muted">Submit to open WhatsApp with your message ready for our helpline.</p>
                <form class="form" method="post">
                    <div class="form-row">
                        <label>Name<input name="name" required></label>
                        <label>Mobile<input name="phone" required></label>
                    </div>
                    <label>Email<input type="email" name="email"></label>
                    <label>Subject
                        <select name="topic">
                            <option>General enquiry</option>
                            <option>Donation</option>
                            <option>Gau Rakshak registration</option>
                            <option>गौमाता rescue alert</option>
                            <option>Partnership</option>
                            <option>Media</option>
                        </select>
                    </label>
                    <label>Message<textarea name="message" required></textarea></label>
                    <button class="btn btn-forest" type="submit">Send on WhatsApp</button>
                </form>
            </div>
            <div>
                <article class="value">
                    <h3>Helpline</h3>
                    <p><a href="tel:<?= SITE_PHONE_TEL ?>" style="font-size:1.6rem;font-weight:700"><?= SITE_PHONE ?></a></p>
                    <p class="muted">गौमाता crisis, donation, registration — one number.</p>
                </article>
                <article class="value" style="margin-top:16px">
                    <h3>Email</h3>
                    <p><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>
                    <p class="muted"><?= SITE_DOMAIN ?></p>
                </article>
                <article class="value" style="margin-top:16px">
                    <h3>Address</h3>
                    <p class="muted"><?= SITE_ADDRESS ?></p>
                    <p class="muted">Helpline and WhatsApp are the fastest way to reach us.</p>
                </article>
                <p style="margin-top:16px">
                    <a class="btn btn-saffron" href="https://wa.me/<?= SITE_WHATSAPP ?>" target="_blank" rel="noopener">Write on WhatsApp</a>
                </p>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
