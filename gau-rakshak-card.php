<?php
/**
 * Private ID-card page. Download only with the secret token from registration.
 */
require_once __DIR__ . '/includes/config.php';

$token = preg_replace('/[^a-f0-9]/', '', strtolower((string) ($_GET['token'] ?? '')));
$member = $token ? rakshak_find_by_token($token) : null;

if (!$member) {
    http_response_code(404);
    $pageTitle = 'ID card not found';
    $pageDesc = 'This Gau Rakshak ID link is invalid or expired.';
    $pageRobots = 'noindex, follow';
    require_once __DIR__ . '/includes/header.php';
    echo '<main id="main"><section class="section"><div class="container" style="max-width:640px"><h1>ID card link not found</h1><p class="muted">Save your download link when you register. Public visitors cannot download ID cards from the members directory.</p><p><a class="btn btn-forest" href="' . BASE_URL . 'gau-rakshak.php">Register again</a> <a class="btn btn-ghost" href="' . BASE_URL . 'gau-rakshaks.php">View Gau Rakshak directory</a></p></div></section></main>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$download = isset($_GET['download']);
$view = isset($_GET['view']);
$cardPath = rakshak_card_path($member['card'] ?? '');
if (!$cardPath || !is_file($cardPath)) {
    $member['card'] = rakshak_generate_id_card($member);
    $all = rakshak_all();
    foreach ($all as &$row) {
        if ($row['id'] === $member['id']) {
            $row['card'] = $member['card'];
        }
    }
    unset($row);
    rakshak_save_all($all);
    $cardPath = rakshak_card_path($member['card']);
}

if (($download || $view) && $cardPath) {
    $filename = 'Gau-Rakshak-ID-' . preg_replace('/[^A-Za-z0-9\-]/', '', $member['code']) . '.png';
    header('Content-Type: image/png');
    if ($download) {
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: private, no-store');
    } else {
        header('Content-Disposition: inline; filename="' . $filename . '"');
        header('Cache-Control: private, max-age=3600');
    }
    header('Content-Length: ' . filesize($cardPath));
    header('X-Content-Type-Options: nosniff');
    readfile($cardPath);
    exit;
}

$pageTitle = 'Your Gau Rakshak ID Card';
$pageDesc = 'Download your Right Way NGO Gau Rakshak identity card.';
$pageRobots = 'noindex, nofollow';
require_once __DIR__ . '/includes/header.php';
$cardUrl = BASE_URL . 'gau-rakshak-card.php?token=' . urlencode($member['token']);
$viewUrl = $cardUrl . '&view=1';
$dlUrl = $cardUrl . '&download=1';
$waText = "Namaste, I registered as Gau Rakshak.\nName: {$member['name']}\nID: {$member['code']}\nCity: {$member['city']}, {$member['state']}";
?>
<main id="main">
    <section class="page-hero" style="background-image:url('<?= IMG ?>gau-rakshak.png')">
        <div class="container page-hero-inner">
            <p class="eyebrow">Registration complete</p>
            <h1>Your Gau Rakshak ID is ready</h1>
            <p>Download and keep this card. Only this private link can download it — the public directory cannot.</p>
        </div>
    </section>
    <section class="section">
        <div class="container id-card-wrap">
            <div class="id-card-preview">
                <img src="<?= e($viewUrl) ?>" alt="Gau Rakshak ID card for <?= e($member['name']) ?>">
            </div>
            <div class="id-card-actions">
                <p class="eyebrow">ID <?= e($member['code']) ?></p>
                <h2><?= e($member['name']) ?></h2>
                <p class="muted"><?= e($member['city']) ?>, <?= e($member['state']) ?></p>
                <div class="hero-actions">
                    <a class="btn btn-saffron" href="<?= e($dlUrl) ?>">Download ID card</a>
                    <a class="btn btn-forest" href="https://wa.me/<?= SITE_WHATSAPP ?>?text=<?= rawurlencode($waText) ?>" target="_blank" rel="noopener">Notify on WhatsApp</a>
                    <a class="btn btn-ghost" href="<?= BASE_URL ?>gau-rakshaks.php">See all Gau Rakshak</a>
                </div>
                <p class="muted" style="margin-top:18px">Bookmark this page or save the PNG. Do not share the download link publicly.</p>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
