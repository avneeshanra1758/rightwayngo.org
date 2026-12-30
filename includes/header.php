<?php
require_once __DIR__ . '/config.php';
$pageTitle = $pageTitle ?? 'गौ रक्षा & Community Seva';
$pageDesc = $pageDesc ?? 'Right Way NGO — Indian cow protection NGO. Rescue गौमाता, appoint Gau Rakshak, donate, and join social seva.';
$bodyClass = $bodyClass ?? '';
$pageImage = $pageImage ?? SITE_LOGO;
$canonical = page_canonical();
$ogImage = public_url('assets/images/' . ltrim($pageImage, '/'));
$ticker = ticker_items();
$orgSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'NGO',
    'name' => SITE_NAME,
    'alternateName' => SITE_NAME_HI,
    'url' => public_url(''),
    'logo' => public_url('assets/images/' . SITE_LOGO),
    'email' => SITE_EMAIL,
    'telephone' => SITE_PHONE_TEL,
    'areaServed' => ['@type' => 'Country', 'name' => 'India'],
    'slogan' => SITE_TAGLINE_EN,
    'description' => 'Indian cow protection NGO working on gaushala care, Gau Rakshak appointment, education, healthcare and community seva.',
    'foundingLocation' => ['@type' => 'Country', 'name' => 'India'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= SITE_NAME ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta name="robots" content="<?= e($pageRobots ?? 'index, follow') ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="<?= BASE_URL ?>sitemap.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDesc) ?>">
    <meta name="theme-color" content="#14532D">
    <link rel="icon" type="image/png" href="<?= IMG ?>favicon-32.png">
    <link rel="apple-touch-icon" href="<?= IMG ?>apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Manrope:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Noto+Serif+Devanagari:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= ASSETS ?>css/style.css?v=16">
    <script type="application/ld+json"><?= json_encode($orgSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body class="<?= e($bodyClass) ?>">
<div class="page-wrap">
    <a class="skip-link" href="#main">Skip to main content</a>

    <div class="masthead" id="masthead">
        <div class="topbar">
            <div class="container topbar-inner">
                <a class="topbar-phone" href="tel:<?= SITE_PHONE_TEL ?>">
                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.5.6 3.6.1.4 0 .7-.3 1L6.6 10.8z"/></svg>
                    <span class="topbar-phone-label">Helpline</span>
                    <strong><?= SITE_PHONE ?></strong>
                </a>

                <div class="ticker" aria-label="Latest updates">
                    <div class="ticker-track">
                        <?php for ($loop = 0; $loop < 2; $loop++): ?>
                            <?php foreach ($ticker as $item): ?>
                                <a class="ticker-item" href="<?= str_starts_with($item['href'], 'http') || str_starts_with($item['href'], 'tel:') ? e($item['href']) : BASE_URL . e($item['href']) ?>">
                                    <span class="ticker-dot"></span>
                                    <?= e($item['text']) ?>
                                </a>
                            <?php endforeach; ?>
                        <?php endfor; ?>
                    </div>
                </div>

                <a class="topbar-wa" href="https://wa.me/<?= SITE_WHATSAPP ?>" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.48-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.14-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.06 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.69.62.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zm-5.42 7.4h-.004a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37A9.86 9.86 0 012.16 11.9C2.16 6.44 6.6 2 12.05 2a9.82 9.82 0 016.99 2.9 9.83 9.83 0 012.89 6.99c0 5.45-4.44 9.89-9.88 9.89zm8.41-18.3A11.82 11.82 0 0012.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L0 24l6.3-1.65a11.88 11.88 0 005.69 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.48-8.41z"/></svg>
                    WhatsApp
                </a>
            </div>
        </div>

        <header class="site-header" id="site-header">
            <div class="container header-inner">
                <a class="brand" href="<?= BASE_URL ?>index.php" aria-label="Right Way NGO">
                    <img src="<?= IMG . SITE_LOGO ?>" alt="Right Way NGO — For a Kinder, Greener Tomorrow" width="280" height="92">
                </a>

                <div class="header-tools">
                    <?php tax_badge('xs'); ?>
                    <a class="btn btn-saffron header-donate" href="<?= BASE_URL ?>donate.php">Donate</a>

                    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Open menu">
                        <span></span><span></span><span></span>
                    </button>
                </div>

                <div class="nav-overlay" id="nav-overlay" hidden></div>

                <nav class="site-nav" id="site-nav">
                    <div class="nav-drawer-head">
                        <p>Menu</p>
                        <button type="button" class="nav-close" aria-label="Close menu">✕</button>
                    </div>

                    <a class="nav-link<?= nav_class('index.php') ?>" href="<?= BASE_URL ?>index.php">Home</a>

                    <div class="nav-item<?= nav_class(['about.php', 'mission.php', 'team.php', 'partners.php', 'impact.php']) ?>">
                        <button type="button" class="nav-link">About <i></i></button>
                        <div class="dropdown">
                            <a href="<?= BASE_URL ?>about.php">About Us</a>
                            <a href="<?= BASE_URL ?>mission.php">Mission & Values</a>
                            <a href="<?= BASE_URL ?>team.php">Our Team</a>
                            <a href="<?= BASE_URL ?>impact.php">Impact</a>
                            <a href="<?= BASE_URL ?>partners.php">Partners</a>
                        </div>
                    </div>

                    <div class="nav-item<?= nav_class(['gauraksha.php', 'gaushala.php', 'gau-rakshak.php', 'gau-rakshaks.php', 'gau-rakshak-card.php', 'how-to-become-gau-rakshak.php']) ?>">
                        <button type="button" class="nav-link">गौ रक्षा <i></i></button>
                        <div class="dropdown">
                            <a href="<?= BASE_URL ?>gauraksha.php">Cow Protection</a>
                            <a href="<?= BASE_URL ?>gaushala.php">Our Gaushalas</a>
                            <a href="<?= BASE_URL ?>gau-rakshak.php">Become a Gau Rakshak</a>
                            <a href="<?= BASE_URL ?>gau-rakshaks.php">Gau Rakshak directory</a>
                            <a href="<?= BASE_URL ?>how-to-become-gau-rakshak.php">How appointment works</a>
                        </div>
                    </div>

                    <div class="nav-item<?= nav_class(['locations.php', 'location.php']) ?>">
                        <button type="button" class="nav-link">Locations <i></i></button>
                        <div class="dropdown">
                            <a href="<?= BASE_URL ?>locations.php"><strong>All India map</strong></a>
                            <a href="<?= e(location_state_url('delhi')) ?>">Delhi</a>
                            <a href="<?= e(location_state_url('uttar-pradesh')) ?>">Uttar Pradesh</a>
                            <a href="<?= e(location_state_url('rajasthan')) ?>">Rajasthan</a>
                            <a href="<?= e(location_state_url('maharashtra')) ?>">Maharashtra</a>
                            <a href="<?= e(location_state_url('gujarat')) ?>">Gujarat</a>
                            <a href="<?= e(location_state_url('karnataka')) ?>">Karnataka</a>
                            <a href="<?= e(location_state_url('tamil-nadu')) ?>">Tamil Nadu</a>
                            <a href="<?= BASE_URL ?>locations.php">All states &amp; cities</a>
                        </div>
                    </div>

                    <div class="nav-item has-mega<?= nav_class(['programs.php', 'education.php', 'healthcare.php', 'women-empowerment.php', 'environment.php', 'child-welfare.php', 'disaster-relief.php', 'rural-development.php', 'elderly-care.php', 'skill-development.php']) ?>">
                        <button type="button" class="nav-link">Programs <i></i></button>
                        <div class="dropdown mega">
                            <a href="<?= BASE_URL ?>programs.php"><strong>All Programs</strong></a>
                            <?php foreach (programs() as $program): ?>
                                <a href="<?= BASE_URL . $program['file'] ?>"><?= e($program['title']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="nav-item<?= nav_class(['volunteer.php', 'join.php', 'events.php', 'stories.php']) ?>">
                        <button type="button" class="nav-link">Join <i></i></button>
                        <div class="dropdown">
                            <a href="<?= BASE_URL ?>volunteer.php">Volunteer</a>
                            <a href="<?= BASE_URL ?>join.php">Membership</a>
                            <a href="<?= BASE_URL ?>gau-rakshak.php">Gau Rakshak Register</a>
                            <a href="<?= BASE_URL ?>gau-rakshaks.php">Gau Rakshak directory</a>
                            <a href="<?= BASE_URL ?>events.php">Events</a>
                            <a href="<?= BASE_URL ?>stories.php">Success Stories</a>
                        </div>
                    </div>

                    <div class="nav-item<?= nav_class(['guides.php', 'how-to-donate-gaushala.php', 'how-to-become-gau-rakshak.php', 'verify-ngo-before-donating.php', 'faq.php']) ?>">
                        <button type="button" class="nav-link">Guides <i></i></button>
                        <div class="dropdown">
                            <a href="<?= BASE_URL ?>guides.php"><strong>All guides</strong></a>
                            <a href="<?= BASE_URL ?>how-to-donate-gaushala.php">Donate to a gaushala</a>
                            <a href="<?= BASE_URL ?>how-to-become-gau-rakshak.php">Become a Gau Rakshak</a>
                            <a href="<?= BASE_URL ?>verify-ngo-before-donating.php">Verify an NGO</a>
                            <a href="<?= BASE_URL ?>faq.php">FAQs</a>
                        </div>
                    </div>

                    <a class="nav-link<?= nav_class(['gallery.php', 'news.php']) ?>" href="<?= BASE_URL ?>gallery.php">Gallery</a>
                    <a class="nav-link<?= nav_class('contact.php') ?>" href="<?= BASE_URL ?>contact.php">Contact</a>
                    <?php tax_badge('xs'); ?>
                    <a class="btn btn-saffron nav-cta" href="<?= BASE_URL ?>donate.php">Donate</a>
                    <a class="btn btn-ghost nav-cta-alt" href="<?= BASE_URL ?>gau-rakshak.php">Become a Gau Rakshak</a>

                    <div class="nav-drawer-foot">
                        <a href="tel:<?= SITE_PHONE_TEL ?>">☎ <?= SITE_PHONE ?></a>
                        <a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a>
                    </div>
                </nav>
            </div>
            <p class="header-trust">
                <span class="header-trust-badge"><?php tax_badge('xs'); ?></span>
                Registered social organisation · 80G eligible · गौ रक्षा &amp; community seva
            </p>
        </header>
    </div>
