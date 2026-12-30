<?php
$pageTitle = 'Cow Protection NGO India | Donate, Gaushala & Gau Rakshak';
require_once __DIR__ . '/includes/config.php';
$pageDesc = 'Right Way NGO is a cow protection NGO in India. Donate to a gaushala, become a Gau Rakshak in your city, report an injured cow on ' . SITE_PHONE . ', and join education and health seva.';
require_once __DIR__ . '/includes/header.php';
$homeFaqs = [
    [
        'q' => 'How do I donate to a gaushala online?',
        'a' => 'Open the Donate page, pick a pack such as one-day fodder, a medical kit or monthly care, and submit the form. WhatsApp opens with your details. Our team shares UPI or bank steps on that chat. Mention your city if you want the gift noted for that place.',
    ],
    [
        'q' => 'How do I become a Gau Rakshak in my city?',
        'a' => 'Fill the Gau Rakshak form with your real city, state and locality. After a call and a short orientation, you can be linked to that city’s rescue list. City pages fill the city field for you.',
    ],
    [
        'q' => 'How do I report an injured cow?',
        'a' => 'Call or WhatsApp ' . SITE_PHONE . ' with the landmark, road name and whether the animal can stand. Do not wait to finish filming. A nearby Gau Rakshak is the intended first responder.',
    ],
    [
        'q' => 'Can I donate from another city?',
        'a' => 'Yes. Online packs fund fodder, medicine, rescue and shelter across the network. Add your preferred city in the message if you wish. Restricted grants need a written agreement.',
    ],
    [
        'q' => 'Are donations eligible under 80G?',
        'a' => 'Yes. Contributions to Right Way NGO are eligible for tax benefits under Section 80G. Ask for a receipt on the same WhatsApp chat after you complete the gift. Call ' . SITE_PHONE . ' if you need certificate details.',
    ],
    [
        'q' => 'Is Right Way NGO only about cow protection?',
        'a' => 'Cow protection is the centre — rescue, treatment and gaushala care. The same organisation also runs education, healthcare, women empowerment, environment, child welfare, disaster relief, rural development, elderly care and skill programmes.',
    ],
];
?>
<main id="main">
    <section class="hero">
        <div class="hero-media">
            <video autoplay muted loop playsinline poster="<?= IMG ?>hero-cows.png" id="hero-video">
                <source src="<?= ASSETS ?>videos/hero.mp4" type="video/mp4">
            </video>
        </div>
        <div class="container hero-inner">
            <div class="hero-copy">
                <p class="hero-badge">Registered NGO · India</p>
                <p class="eyebrow">गौ रक्षा से राष्ट्र रक्षा</p>
                <h1>Where गौमाता is safe, the nation is safe</h1>
                <p class="hero-lead">Right Way NGO rescues गौमाता, runs गौशालाs, and appoints city-level Gau Rakshak — along with education, healthcare and community seva.</p>
                <div class="hero-actions">
                    <a class="btn btn-saffron" href="<?= BASE_URL ?>donate.php">Donate for गौ सेवा</a>
                    <a class="btn btn-outline" href="<?= BASE_URL ?>gau-rakshak.php">Become a Gau Rakshak</a>
                    <?php tax_badge('sm'); ?>
                </div>
            </div>
        </div>
    </section>
    <div class="container hero-stats-wrap">
        <div class="hero-stats">
            <div><strong class="js-count" data-count="12000" data-suffix="+">0</strong><span>गौमाता protected</span></div>
            <div><strong class="js-count" data-count="86" data-suffix="+">0</strong><span>City seva centres</span></div>
            <div><strong class="js-count" data-count="4500" data-suffix="+">0</strong><span>Gau Rakshak & volunteers</span></div>
            <div><strong class="js-count" data-count="18" data-suffix="+">0</strong><span>Seva areas</span></div>
        </div>
    </div>

    <section class="section">
        <div class="container split">
            <div class="media-card">
                <img src="<?= IMG ?>about-care.png" alt="Volunteers serving at a gaushala">
            </div>
            <div>
                <p class="eyebrow">Who we are</p>
                <h2>गौ रक्षा is our core, community seva is our reach</h2>
                <p class="lead">In Indian culture, गौमाता is not only an animal — she is food, medicine, farming and compassion. Right Way NGO rescues abandoned and injured गौमाता, and carries that same care into education, healthcare, women empowerment and disaster relief.</p>
                <ul class="list-check">
                    <li>Immediate rescue from accidents, hunger and neglect</li>
                    <li>Lifelong shelter, fodder and medical care at the गौशाला</li>
                    <li>Gau Rakshak in every city — so help is nearby</li>
                    <li>Programs that reach every vulnerable community</li>
                </ul>
                <div class="hero-actions">
                    <a class="btn btn-forest" href="<?= BASE_URL ?>about.php">Read our story</a>
                    <a class="btn btn-ghost" href="<?= BASE_URL ?>mission.php">Our mission</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head wide">
                <p class="eyebrow">Cow rescue</p>
                <h2>How cow protection works on the ground</h2>
                <p class="muted">A cow protection NGO is useful only if someone reaches the animal. Right Way NGO works in four steps: report, respond, treat, and shelter.</p>
            </div>
            <div class="home-steps">
                <article class="home-step">
                    <div class="n">01</div>
                    <h3>You report the animal</h3>
                    <p>Call or WhatsApp <?= SITE_PHONE ?> with the landmark. A fallen गौमाता on a highway or a hungry animal on a sector road is a rescue file, not a photo opportunity.</p>
                </article>
                <article class="home-step">
                    <div class="n">02</div>
                    <h3>A Gau Rakshak moves</h3>
                    <p>The nearest registered volunteer is asked to reach with water, a rope and traffic sense. City-wise appointment exists so help is in the same town, not a distant office.</p>
                </article>
                <article class="home-step">
                    <div class="n">03</div>
                    <h3>Treatment on the spot</h3>
                    <p>First aid, a veterinarian when needed, and a decision: can the animal stand, or does it need a stretcher and a gaushala stall.</p>
                </article>
                <article class="home-step">
                    <div class="n">04</div>
                    <h3>Shelter and fodder</h3>
                    <p>Injured, old or abandoned गौमाता get shade, green and dry fodder, water and follow-up care. That is gaushala work — kitchen, clinic and night watch, not a festival stall.</p>
                </article>
            </div>
            <p style="margin-top:28px">
                <a class="btn btn-forest" href="<?= BASE_URL ?>gauraksha.php">Cow protection</a>
                <a class="btn btn-ghost" href="<?= BASE_URL ?>gaushala.php">Gaushala care</a>
            </p>
        </div>
    </section>

    <section class="section band">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Our work</p>
                <h2>One organisation, many seva streams</h2>
                <p class="muted">गौ रक्षा is the centre. Around it are all the fields a dedicated NGO serves.</p>
            </div>
            <div class="grid-3">
                <?php foreach (programs() as $program): ?>
                    <article class="card program-card">
                        <div class="thumb"><img src="<?= IMG . e($program['img']) ?>" alt="<?= e($program['title']) ?>"></div>
                        <div class="card-body">
                            <p class="eyebrow"><?= e($program['en']) ?></p>
                            <h3><?= e($program['title']) ?></h3>
                            <p><?= e($program['desc']) ?></p>
                            <a class="btn btn-ghost" href="<?= BASE_URL . e($program['file']) ?>" style="margin-top:14px">Learn more</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container split reverse">
            <div>
                <p class="eyebrow">Gau Rakshak movement</p>
                <h2>Become a Gau Rakshak in your city</h2>
                <p class="lead">Register on this website if you want to protect गौमाता. Your city/district team can appoint you as a local Gau Rakshak — so in a crisis, help is standing nearby, not far away.</p>
                <ul class="list-check">
                    <li>City-wise registration and verification</li>
                    <li>Training in rescue, first aid and गौशाला transfer</li>
                    <li>Local volunteer network</li>
                    <li>ID card, helpline and quick alert system</li>
                </ul>
                <a class="btn btn-saffron" href="<?= BASE_URL ?>gau-rakshak.php">Register now</a>
            </div>
            <div class="media-card">
                <img src="<?= IMG ?>gau-rakshak.png" alt="Gau Rakshak volunteer">
            </div>
        </div>
    </section>

    <section class="section band">
        <div class="container">
            <div class="home-callout">
                <div>
                    <p class="eyebrow">Injured cow helpline</p>
                    <h2>How to report an injured cow</h2>
                    <p class="lead">If a गौमाता is down on the road, lying in a drain, or circling traffic, call before you gather a crowd. Tell us the landmark, the side of the road, and whether she can stand.</p>
                    <p class="muted">Keep water if it is safe to offer. Do not pull an animal by the tail. Do not wait to finish a video. WhatsApp the same number with a pin location if you cannot stay on the call.</p>
                    <div class="hero-actions">
                        <a class="btn btn-forest" href="tel:<?= SITE_PHONE_TEL ?>">Call <?= SITE_PHONE ?></a>
                        <a class="btn btn-saffron" href="https://wa.me/<?= SITE_WHATSAPP ?>?text=<?= rawurlencode('Injured cow report — landmark: ') ?>" target="_blank" rel="noopener">WhatsApp report</a>
                    </div>
                </div>
                <div class="media-card short">
                    <img src="<?= IMG ?>rescue-cow.png" alt="Injured cow being helped">
                </div>
            </div>
        </div>
    </section>

    <section class="section band-forest donate-band">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Donate</p>
                <h2>Small support, big protection</h2>
                <p>Every rupee goes to fodder, medicine, rescue vehicles and गौशाला operations.</p>
                <p class="tax-chip" style="margin-top:14px"><?php tax_badge('sm'); ?> 80G tax benefit</p>
            </div>
            <div class="grid-3 donate-grid">
                <?php foreach (donation_plans() as $i => $plan): ?>
                    <article class="plan<?= $i === 2 ? ' featured' : '' ?>">
                        <div class="plan-top">
                            <p class="eyebrow"><?= $i === 2 ? 'Most chosen' : 'Donation pack' ?></p>
                            <div class="amount">₹<?= number_format($plan['amount']) ?></div>
                        </div>
                        <h3><?= e($plan['label']) ?></h3>
                        <p><?= e($plan['desc']) ?></p>
                        <a class="btn <?= $i === 2 ? 'btn-cream' : 'btn-saffron' ?>" href="<?= BASE_URL ?>donate.php?amount=<?= $plan['amount'] ?>">Donate this</a>
                        <?php tax_badge('xs'); ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head wide">
                <p class="eyebrow">Gaushala donation</p>
                <h2>Where a gaushala donation actually goes</h2>
                <p class="muted">Online donation is useful when the purpose is a sentence. These are the lines a shelter must pay every week — not a vague “gau seva” bucket.</p>
            </div>
            <div class="home-spend">
                <article>
                    <h3>Fodder and water</h3>
                    <p>Green fodder, dry fodder, salt and drinking water change with season. ₹501 is framed as one day’s feed for one गौमाता. Monthly care is how a kitchen stays open after the festival bag of grass is finished.</p>
                </article>
                <article>
                    <h3>Medicine and a veterinarian</h3>
                    <p>Wounds, fever, calving and road injuries need kits and a visiting vet. A medical pack is for treatment, not for a poster. If the animal cannot walk, rescue fuel and a stretcher matter as much as ointment.</p>
                </article>
                <article>
                    <h3>Shelter, shade and night watch</h3>
                    <p>A gaushala is a stall, a drain, shade in May and a person who stays after dark. Gaushala-support packs go to repair, store and volunteer help — the unglamorous work that keeps an old or unproductive animal alive.</p>
                </article>
                <article>
                    <h3>City Gau Rakshak teams</h3>
                    <p>A larger gift can fund kits and coordination in one city so the next highway call has a named responder. Read the <a href="<?= BASE_URL ?>how-to-donate-gaushala.php">gaushala donation guide</a> before you give, then open the <a href="<?= BASE_URL ?>donate.php">donate form</a>.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Stories</p>
                <h2>Lives we helped stand again</h2>
            </div>
            <div class="grid-3">
                <article class="story-card">
                    <img src="<?= IMG ?>rescue-cow.png" alt="Rescued गौमाता">
                    <div class="card-body">
                        <h3>From highway to गौशाला</h3>
                        <p class="muted">Our Gau Rakshak lifted an injured गौमाता at night, arranged treatment, and she now grazes in safety.</p>
                    </div>
                </article>
                <article class="story-card">
                    <img src="<?= IMG ?>calves.png" alt="Calves">
                    <div class="card-body">
                        <h3>Orphan calves given a home</h3>
                        <p class="muted">Calves separated from their mothers received milk, warmth and care — so childhood is not lost to hunger.</p>
                    </div>
                </article>
                <article class="story-card">
                    <img src="<?= IMG ?>women.png" alt="Women's group">
                    <div class="card-body">
                        <h3>Village sisters' livelihood</h3>
                        <p class="muted">With cow-based products and crafts, women formed a group and raised their income.</p>
                    </div>
                </article>
            </div>
            <p style="margin-top:22px"><a class="btn btn-ghost" href="<?= BASE_URL ?>stories.php">Read more stories</a></p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Seva near you</p>
                <h2>Gaushala donation and Gau Rakshak in your city</h2>
                <p class="muted">Pick your city for cow rescue, fodder packs and Gau Rakshak registration.</p>
            </div>
            <div class="pill-grid">
                <?php foreach (array_slice(featured_cities(), 0, 16, true) as $slug => $city): ?>
                    <a class="pill-link" href="<?= e(location_city_url($slug)) ?>"><?= e($city['name']) ?><span><?= e($city['hi']) ?></span></a>
                <?php endforeach; ?>
            </div>
            <p style="margin-top:22px">
                <a class="btn btn-forest" href="<?= BASE_URL ?>locations.php">All states &amp; cities</a>
                <a class="btn btn-ghost" href="<?= BASE_URL ?>guides.php">Donation &amp; verification guides</a>
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head wide">
                <p class="eyebrow">Community seva</p>
                <h2>Education, healthcare and relief around the same villages</h2>
                <p class="muted">A gaushala that ignores the people who keep cattle is only a shed. Right Way NGO carries the same duty into schools, health camps, women’s groups and disaster weeks.</p>
            </div>
            <div class="grid-2">
                <article class="value">
                    <h3>Education</h3>
                    <p>Rural schooling, girl-child support and value-based learning sit next to cow protection. Children who grow up around rescue work should also get notebooks, a classroom and a reason to stay in school.</p>
                    <a href="<?= BASE_URL ?>education.php">Education programmes →</a>
                </article>
                <article class="value">
                    <h3>Healthcare</h3>
                    <p>Mobile camps, medicines and maternal-care support for families in the same belts where we run fodder and rescue. Human and animal suffering often share a road and a season.</p>
                    <a href="<?= BASE_URL ?>healthcare.php">Health camps →</a>
                </article>
                <article class="value">
                    <h3>Women empowerment</h3>
                    <p>Self-help groups, cow-based products and livelihood training so women near a gaushala are not only asked to cook langar. Economic independence is part of the same ethics.</p>
                    <a href="<?= BASE_URL ?>women-empowerment.php">Women’s programmes →</a>
                </article>
                <article class="value">
                    <h3>Disaster relief</h3>
                    <p>Floods, drought and accidents move cattle and families together. Fodder, dry ration and first aid are issued in the same week — not as two separate NGOs on two pamphlets.</p>
                    <a href="<?= BASE_URL ?>disaster-relief.php">Disaster relief →</a>
                </article>
            </div>
            <p style="margin-top:22px"><a class="btn btn-ghost" href="<?= BASE_URL ?>programs.php">All programmes</a></p>
        </div>
    </section>

    <section class="section band">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Gallery</p>
                <h2>Pictures of seva</h2>
            </div>
            <div class="gallery-grid">
                <figure><img src="<?= IMG ?>gaushala.png" alt="Gaushala"><figcaption>Clean गौशाला shelter</figcaption></figure>
                <figure><img src="<?= IMG ?>fodder.png" alt="Fodder"><figcaption>Daily fodder</figcaption></figure>
                <figure><img src="<?= IMG ?>aarti.png" alt="Aarti"><figcaption>Community गौ पूजा</figcaption></figure>
                <figure><img src="<?= IMG ?>roadside-seva.png" alt="Roadside seva"><figcaption>Roadside water seva</figcaption></figure>
                <figure><img src="<?= IMG ?>volunteers.png" alt="Volunteers"><figcaption>Volunteers across India</figcaption></figure>
                <figure><img src="<?= IMG ?>annadaan.png" alt="Annadaan"><figcaption>Milk, food and prosperity</figcaption></figure>
            </div>
            <p style="margin-top:22px"><a class="btn btn-forest" href="<?= BASE_URL ?>gallery.php">View full gallery</a></p>
        </div>
    </section>

    <section class="section">
        <div class="container grid-2">
            <div>
                <p class="eyebrow">How to join</p>
                <h2>Four paths, one purpose</h2>
                <div class="chips">
                    <span class="chip">Donate</span>
                    <span class="chip">Gau Rakshak</span>
                    <span class="chip">Volunteer</span>
                    <span class="chip">Membership</span>
                </div>
                <p class="muted">Give money, give time, stand in your city, or become a member. Every role strengthens गौमाता and society.</p>
            </div>
            <div class="grid-2">
                <article class="value"><h3>Donate</h3><p>Monthly or one-time support for fodder, medicine and rescue.</p><a href="<?= BASE_URL ?>donate.php">Continue →</a></article>
                <article class="value"><h3>Gau Rakshak</h3><p>Get appointed in your city and reach crisis calls.</p><a href="<?= BASE_URL ?>gau-rakshak.php">Register →</a></article>
                <article class="value"><h3>Volunteer</h3><p>Help at the गौशाला, camps, education and relief work.</p><a href="<?= BASE_URL ?>volunteer.php">Apply →</a></article>
                <article class="value"><h3>Become a member</h3><p>Join regular support and stay close to the mission.</p><a href="<?= BASE_URL ?>join.php">Membership →</a></article>
            </div>
        </div>
    </section>

    <section class="section band">
        <div class="container home-guides">
            <div class="section-head wide">
                <p class="eyebrow">Guides</p>
                <h2>Read before you donate or register</h2>
                <p class="muted">Three short pages: how to give to a gaushala, how Gau Rakshak appointment works, and how to check an NGO on the phone and on paper.</p>
            </div>
            <div class="grid-3">
                <article class="card">
                    <div class="card-body">
                        <h3>How to donate to a gaushala</h3>
                        <p>Choose a purpose — fodder, medicine, monthly care — then send the form and complete the gift on WhatsApp. Ask for a receipt on the same chat.</p>
                        <a class="btn btn-ghost" href="<?= BASE_URL ?>how-to-donate-gaushala.php" style="margin-top:14px">Read guide</a>
                    </div>
                </article>
                <article class="card">
                    <div class="card-body">
                        <h3>How to become a Gau Rakshak</h3>
                        <p>Who should register, what happens after the form, and what you actually do when an injured cow is reported in your city.</p>
                        <a class="btn btn-ghost" href="<?= BASE_URL ?>how-to-become-gau-rakshak.php" style="margin-top:14px">Read guide</a>
                    </div>
                </article>
                <article class="card">
                    <div class="card-body">
                        <h3>Verify an NGO before donating</h3>
                        <p>Match name, phone and purpose. We do not invent 80G or Darpan numbers. Call <?= SITE_PHONE ?> if a stranger sends a QR with another legal name.</p>
                        <a class="btn btn-ghost" href="<?= BASE_URL ?>verify-ngo-before-donating.php" style="margin-top:14px">Read guide</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container" style="max-width:860px">
            <div class="section-head">
                <p class="eyebrow">FAQs</p>
                <h2>Questions people ask before they donate</h2>
            </div>
            <?php foreach ($homeFaqs as $faq): ?>
                <details class="faq">
                    <summary><?= e($faq['q']) ?></summary>
                    <p class="muted" style="margin-top:10px"><?= e($faq['a']) ?></p>
                </details>
            <?php endforeach; ?>
            <p style="margin-top:22px"><a class="btn btn-ghost" href="<?= BASE_URL ?>faq.php">More FAQs</a></p>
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
            'name' => $faq['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
        ];
    }, $homeFaqs),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
