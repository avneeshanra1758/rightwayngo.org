<?php
require_once __DIR__ . '/includes/config.php';

$formError = '';
if (form_posted()) {
    [$member, $formError] = rakshak_register([
        'name' => post_field('name'),
        'age' => post_field('age'),
        'phone' => post_field('phone'),
        'email' => post_field('email'),
        'city' => post_field('city'),
        'state' => post_field('state'),
        'address' => post_field('address'),
        'work' => post_field('work'),
        'vehicle' => post_field('vehicle'),
        'why' => post_field('why'),
    ], $_FILES['photo'] ?? []);

    if ($member && !$formError) {
        header('Location: ' . BASE_URL . 'gau-rakshak-card.php?token=' . urlencode($member['token']));
        exit;
    }
}

$pageTitle = 'Become a Gau Rakshak in Your City | Free Registration';
$pageDesc = 'Gau Rakshak registration with Right Way NGO — upload your photo, get a colourful ID card, and join the city volunteer directory.';
$prefillCity = trim((string) ($_GET['city'] ?? ''));
$prefillState = trim((string) ($_GET['state'] ?? ''));
require_once __DIR__ . '/includes/header.php';
$count = count(rakshak_public_list());
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>gau-rakshak.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Gau Rakshak registration</p>
            <h1>Protect the गौमाता of your city</h1>
            <p>Upload your photo, submit the form, and download your ID card. <?= $count ?> Gau Rakshak<?= $count === 1 ? '' : 's' ?> already listed in the <a href="<?= BASE_URL ?>gau-rakshaks.php" style="color:#fff;text-decoration:underline">public directory</a>.</p>
        </div>
    </section>

    <section class="section">
        <div class="container grid-3">
            <article class="value"><h3>Why it matters</h3><p class="muted">A crisis is solved by an aware neighbour, not a distant office.</p></article>
            <article class="value"><h3>What you get</h3><p class="muted">A colourful ID card with our logo, your photo, city and ID number — ready to download.</p></article>
            <article class="value"><h3>Who can join</h3><p class="muted">Any Indian citizen 18+ — student, farmer, trader, homemaker, retired.</p></article>
        </div>
    </section>

    <section class="section band">
        <div class="container split">
            <div class="form-card">
                <h2>Registration form</h2>
                <p class="muted">After submit, your ID card opens for download. Your name and city also appear in the public Gau Rakshak directory — without a public download button.</p>
                <?php if ($formError): ?>
                    <div class="alert" style="background:#fde8e8;border-color:#f5b5b5;color:#8a1f1f"><?= e($formError) ?></div>
                <?php endif; ?>
                <form class="form" method="post" enctype="multipart/form-data" action="">
                    <div class="form-row">
                        <label>Full name<input name="name" required value="<?= e(post_field('name')) ?>"></label>
                        <label>Age<input name="age" type="number" min="18" required value="<?= e(post_field('age')) ?>"></label>
                    </div>
                    <div class="form-row">
                        <label>Mobile<input name="phone" required value="<?= e(post_field('phone')) ?>"></label>
                        <label>Email<input type="email" name="email" value="<?= e(post_field('email')) ?>"></label>
                    </div>
                    <div class="form-row">
                        <label>City / District<input name="city" required placeholder="e.g. Jaipur, Varanasi, Patna" value="<?= e(post_field('city') ?: $prefillCity) ?>"></label>
                        <label>State
                            <select name="state" required>
                                <option value="">Select state</option>
                                <?php
                                $selectedState = post_field('state') ?: $prefillState;
                                foreach (indian_states() as $state):
                                ?>
                                    <option<?= $selectedState === $state ? ' selected' : '' ?>><?= e($state) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                    <label>Address<textarea name="address" required placeholder="Locality, ward, PIN code"><?= e(post_field('address')) ?></textarea></label>
                    <label>Occupation / background<input name="work" placeholder="Student, farmer, job, business..." value="<?= e(post_field('work')) ?>"></label>
                    <label>Do you have a two-wheeler / vehicle?
                        <select name="vehicle">
                            <?php $vehicle = post_field('vehicle') ?: 'Yes'; ?>
                            <option<?= $vehicle === 'Yes' ? ' selected' : '' ?>>Yes</option>
                            <option<?= $vehicle === 'No' ? ' selected' : '' ?>>No</option>
                        </select>
                    </label>
                    <label>Why do you want to become a Gau Rakshak?<textarea name="why" required><?= e(post_field('why')) ?></textarea></label>
                    <label>Your photo for the ID card
                        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required>
                    </label>
                    <p class="muted" style="font-size:0.88rem;margin-top:-8px">Clear face photo, JPG/PNG/WEBP, max 3 MB. This photo appears on your ID card and in the public directory.</p>
                    <label><input type="checkbox" required> I confirm this information is true and I allow my name, city and photo to appear in the Gau Rakshak directory.</label>
                    <button class="btn btn-saffron" type="submit">Register &amp; get ID card</button>
                </form>
            </div>
            <div>
                <div class="media-card"><img src="<?= IMG ?>roadside-seva.png" alt="Gau seva"></div>
                <article class="value" style="margin-top:18px">
                    <h3>How it works</h3>
                    <ul class="list-check">
                        <li>Fill the form and upload your photo</li>
                        <li>ID card is generated with our logo</li>
                        <li>You download it from your private link</li>
                        <li>Your profile joins the public directory (no public download)</li>
                    </ul>
                    <p style="margin-top:14px"><a class="btn btn-ghost" href="<?= BASE_URL ?>gau-rakshaks.php">View directory (<?= (int) $count ?>)</a></p>
                </article>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">City-wise appointment</p>
                <h2>Register for the city you can actually cover</h2>
                <p class="muted">Open your city, then return with the form already filled. Read <a href="<?= BASE_URL ?>how-to-become-gau-rakshak.php">how to become a Gau Rakshak</a> if you want the full steps first.</p>
            </div>
            <div class="pill-grid">
                <?php foreach (array_slice(featured_cities(), 0, 16, true) as $slug => $city): ?>
                    <a class="pill-link" href="<?= e(location_city_url($slug)) ?>"><?= e($city['name']) ?><span>Gau Rakshak page</span></a>
                <?php endforeach; ?>
            </div>
            <p style="margin-top:18px"><a class="btn btn-forest" href="<?= BASE_URL ?>locations.php">All locations</a></p>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
