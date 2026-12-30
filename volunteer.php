<?php
require_once __DIR__ . '/includes/config.php';
if (form_posted()) {
    redirect_form_to_whatsapp('Volunteer application', [
        'Name' => post_field('name'),
        'Mobile' => post_field('phone'),
        'City' => post_field('city'),
        'Available days' => post_field('days'),
        'Interest' => post_field('interest'),
        'About' => post_field('about'),
    ]);
}
$pageTitle = 'Volunteer with an NGO in India | Gaushala & Community Seva';
$pageDesc = 'Volunteer with Right Way NGO — gaushala shifts, cow rescue support, education camps, health camps and disaster relief. Apply with your city.';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>volunteers.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Volunteer</p>
            <h1>Time is the greatest donation</h1>
        </div>
    </section>
    <section class="section">
        <div class="container split">
            <div class="form-card">
                <h2>Volunteer form</h2>
                <p class="muted">Submit to send your application on WhatsApp. The team will reply from <?= SITE_PHONE ?>.</p>
                <form class="form" method="post">
                    <div class="form-row">
                        <label>Name<input name="name" required></label>
                        <label>Mobile<input name="phone" required></label>
                    </div>
                    <div class="form-row">
                        <label>City<input name="city" required></label>
                        <label>Available days
                            <select name="days">
                                <option>Weekends</option>
                                <option>1–2 days a week</option>
                                <option>Always in an emergency</option>
                                <option>Full-time seva spirit</option>
                            </select>
                        </label>
                    </div>
                    <label>Area of interest
                        <select name="interest">
                            <option>Gaushala seva</option>
                            <option>Gau Rakshak / rescue</option>
                            <option>Education</option>
                            <option>Health camps</option>
                            <option>Disaster relief</option>
                            <option>Social media / documentation</option>
                        </select>
                    </label>
                    <label>About you<textarea name="about" required></textarea></label>
                    <button class="btn btn-forest" type="submit">Send application on WhatsApp</button>
                </form>
            </div>
            <div class="media-card"><img src="<?= IMG ?>fodder.png" alt="Seva"></div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
