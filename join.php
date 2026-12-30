<?php
require_once __DIR__ . '/includes/config.php';
if (form_posted()) {
    redirect_form_to_whatsapp('Membership request', [
        'Name' => post_field('name'),
        'Mobile' => post_field('phone'),
        'Email' => post_field('email'),
        'Membership level' => post_field('level'),
    ]);
}
$pageTitle = 'NGO Membership | Join Right Way NGO';
$pageDesc = 'Become a member of Right Way NGO — regular support for cow protection, gaushala care and community seva across India.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>aarti.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Membership</p>
            <h1>Become part of the family</h1>
        </div>
    </section>
    <section class="section">
        <div class="container grid-3">
            <article class="plan"><div class="amount">₹1,100</div><h3>Supporting member</h3><p>Annual membership, news and event invitations.</p></article>
            <article class="plan featured"><div class="amount">₹5,100</div><h3>Seva member</h3><p>Gaushala visits, special reports and priority volunteer opportunities.</p></article>
            <article class="plan"><div class="amount">₹21,000</div><h3>Patron member</h3><p>Name mention in major campaigns and the annual impact meeting.</p></article>
        </div>
    </section>
    <section class="section band">
        <div class="container" style="max-width:720px">
            <div class="form-card">
                <h2>Membership form</h2>
                <p class="muted">Submit to send your request on WhatsApp. We will confirm the next step on the same chat.</p>
                <form class="form" method="post">
                    <div class="form-row">
                        <label>Name<input name="name" required></label>
                        <label>Mobile<input name="phone" required></label>
                    </div>
                    <label>Email<input type="email" name="email"></label>
                    <label>Membership level
                        <select name="level">
                            <option>Supporting member — ₹1,100</option>
                            <option>Seva member — ₹5,100</option>
                            <option>Patron member — ₹21,000</option>
                        </select>
                    </label>
                    <button class="btn btn-saffron" type="submit">Send membership request on WhatsApp</button>
                </form>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
