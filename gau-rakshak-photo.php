<?php
/**
 * Serve Gau Rakshak photos. Public listing may show faces; ID cards stay private.
 */
require_once __DIR__ . '/includes/config.php';

$id = preg_replace('/[^a-f0-9]/', '', strtolower((string) ($_GET['id'] ?? '')));
$member = $id ? rakshak_find($id) : null;
$path = $member ? rakshak_photo_path($member['photo'] ?? '') : null;

if (!$path) {
    http_response_code(404);
    exit('Not found');
}

$info = getimagesize($path);
$mime = $info['mime'] ?? 'image/jpeg';
header('Content-Type: ' . $mime);
header('Cache-Control: public, max-age=86400');
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
