<?php
require_once __DIR__ . '/includes/config.php';
header('Content-Type: application/xml; charset=UTF-8');
$today = date('Y-m-d');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach (sitemap_static_pages() as $page): ?>
    <url>
        <loc><?= e(public_url($page['file'] === 'index.php' ? '' : $page['file'])) ?></loc>
        <lastmod><?= $today ?></lastmod>
        <changefreq><?= e($page['freq']) ?></changefreq>
        <priority><?= e($page['pri']) ?></priority>
    </url>
<?php endforeach; ?>
<?php foreach (location_states() as $slug => $state): ?>
    <url>
        <loc><?= e(public_url('location.php', ['state' => $slug])) ?></loc>
        <lastmod><?= $today ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
<?php endforeach; ?>
<?php foreach (location_cities() as $slug => $city): ?>
    <url>
        <loc><?= e(public_url('location.php', ['city' => $slug])) ?></loc>
        <lastmod><?= $today ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
<?php endforeach; ?>
</urlset>
