<?php
if (defined('RW_LOADED')) {
    return;
}
define('RW_LOADED', true);

define('SITE_NAME', 'Right Way NGO');
define('SITE_NAME_HI', 'राइट वे एनजीओ');
define('SITE_TAGLINE', 'गौ रक्षा से राष्ट्र रक्षा');
define('SITE_TAGLINE_EN', 'For a Kinder, Greener Tomorrow');
define('SITE_LOGO', 'logo-transparent.png');
define('SITE_FAVICON', 'favicon.png');
define('SITE_PHONE', '99999 99999');
define('SITE_PHONE_TEL', '+919999999999');
define('SITE_WHATSAPP', '919999999999');
define('SITE_EMAIL', 'info@rightwayngo.org');
define('SITE_DOMAIN', 'www.rightwayngo.org');
define('SITE_ADDRESS', 'India — gaushalas and seva centres across states and cities');

$rootDir = dirname(__DIR__);
$docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$basePath = '';
if ($docRoot) {
    $rootReal = realpath($rootDir);
    if ($rootReal && strpos($rootReal, $docRoot) === 0) {
        $basePath = str_replace('\\', '/', substr($rootReal, strlen($docRoot)));
    }
}
define('BASE_PATH', rtrim($basePath, '/'));
define('BASE_URL', (BASE_PATH === '' ? '' : BASE_PATH) . '/');
define('IMG', BASE_URL . 'assets/images/');
define('ASSETS', BASE_URL . 'assets/');

function current_page()
{
    return basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
}

function is_page($files)
{
    $current = current_page();
    foreach ((array) $files as $file) {
        if ($current === $file) {
            return true;
        }
    }
    return false;
}

function nav_class($files)
{
    return is_page($files) ? ' is-active' : '';
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function programs()
{
    return [
        [
            'file' => 'gauraksha.php',
            'title' => 'गौ रक्षा',
            'en' => 'Cow Protection',
            'img' => 'rescue-cow.png',
            'desc' => 'Rescue, treatment and lifelong care for injured, abandoned and distressed गौमाता.',
        ],
        [
            'file' => 'gaushala.php',
            'title' => 'Gaushala Care',
            'en' => 'गौशाला',
            'img' => 'gaushala.png',
            'desc' => 'Clean shelter, fodder, water, medical care and a life of dignity.',
        ],
        [
            'file' => 'education.php',
            'title' => 'Education',
            'en' => 'शिक्षा',
            'img' => 'education.png',
            'desc' => 'Rural schooling, girl-child education and value-based learning centres.',
        ],
        [
            'file' => 'healthcare.php',
            'title' => 'Healthcare',
            'en' => 'स्वास्थ्य',
            'img' => 'healthcare.png',
            'desc' => 'Mobile health camps, medicines and maternal-care support.',
        ],
        [
            'file' => 'women-empowerment.php',
            'title' => 'Women Empowerment',
            'en' => 'महिला सशक्तिकरण',
            'img' => 'women.png',
            'desc' => 'Livelihood, self-help groups and economic independence programmes.',
        ],
        [
            'file' => 'environment.php',
            'title' => 'Environment',
            'en' => 'पर्यावरण',
            'img' => 'environment.png',
            'desc' => 'Tree plantation, water conservation and gobar-based natural farming.',
        ],
        [
            'file' => 'child-welfare.php',
            'title' => 'Child Welfare',
            'en' => 'बाल कल्याण',
            'img' => 'child-welfare.png',
            'desc' => 'Nutrition, school kits and a safer childhood for village children.',
        ],
        [
            'file' => 'disaster-relief.php',
            'title' => 'Disaster Relief',
            'en' => 'आपदा राहत',
            'img' => 'disaster.png',
            'desc' => 'Food, medicine and shelter during floods, drought and accidents.',
        ],
        [
            'file' => 'rural-development.php',
            'title' => 'Rural Development',
            'en' => 'ग्रामीण विकास',
            'img' => 'rural.png',
            'desc' => 'Livelihood, sanitation, water and community development in villages.',
        ],
        [
            'file' => 'elderly-care.php',
            'title' => 'Elderly Care',
            'en' => 'वरिष्ठजन',
            'img' => 'elderly.png',
            'desc' => 'Meals, care and dignity for elderly people living alone.',
        ],
        [
            'file' => 'skill-development.php',
            'title' => 'Skill Development',
            'en' => 'कौशल विकास',
            'img' => 'skill.png',
            'desc' => 'Sewing, farming, animal care and youth employment training.',
        ],
    ];
}

function donation_plans()
{
    return [
        ['amount' => 501, 'label' => 'One-day fodder', 'desc' => 'Green fodder and water for one गौमाता for a day.'],
        ['amount' => 2100, 'label' => 'Medical kit', 'desc' => 'First-aid and treatment support for an injured गौमाता.'],
        ['amount' => 5100, 'label' => 'One-month care', 'desc' => 'A full month of fodder, medicine and shelter.'],
        ['amount' => 11000, 'label' => 'Gaushala support', 'desc' => 'Shelter repair, fodder store and volunteer help.'],
        ['amount' => 21000, 'label' => 'City Gau Rakshak', 'desc' => 'Appoint a rescue team and गौ रक्षक in one city.'],
        ['amount' => 51000, 'label' => 'Lifetime seva', 'desc' => 'Gaushala expansion and multi-programme support.'],
    ];
}

function tax_badge($size = 'sm', $label = true)
{
    $pixels = ['xs' => 28, 'sm' => 36, 'md' => 44];
    $px = $pixels[$size] ?? 36;
    $class = 'tax-icon tax-icon-' . $size . ($label ? ' has-label' : '');
    ?>
    <a class="<?= e($class) ?>" href="<?= BASE_URL ?>donate.php" title="Eligible for tax benefits under Section 80G">
        <img src="<?= IMG ?>80g-icon.png" alt="80G tax benefits" width="<?= $px ?>" height="<?= $px ?>">
        <?php if ($label): ?>
            <span>80G</span>
        <?php endif; ?>
    </a>
    <?php
}

function public_origin()
{
    return 'https://' . SITE_DOMAIN;
}

function public_url($path = '', $query = [])
{
    $path = ltrim((string) $path, '/');
    $url = rtrim(public_origin(), '/') . '/' . $path;
    if ($query) {
        $url .= '?' . http_build_query($query);
    }
    return $url;
}

function page_canonical()
{
    if (!empty($GLOBALS['pageCanonical'])) {
        return $GLOBALS['pageCanonical'];
    }
    $file = current_page();
    $query = [];
    if ($file === 'location.php') {
        if (!empty($_GET['city'])) {
            $query['city'] = preg_replace('/[^a-z0-9\-]/', '', strtolower((string) $_GET['city']));
        } elseif (!empty($_GET['state'])) {
            $query['state'] = preg_replace('/[^a-z0-9\-]/', '', strtolower((string) $_GET['state']));
        }
    }
    if ($file === 'donate.php' && !empty($_GET['amount'])) {
        $query['amount'] = preg_replace('/\D/', '', (string) $_GET['amount']);
    }
    return public_url($file === 'index.php' ? '' : $file, $query);
}

function indian_states()
{
    $names = [];
    foreach (location_states() as $state) {
        $names[] = $state['name'];
    }
    sort($names, SORT_NATURAL);
    $names[] = 'Other';
    return $names;
}

function form_posted()
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

function post_field($key)
{
    return trim((string) ($_POST[$key] ?? ''));
}

function whatsapp_form_url($title, $fields)
{
    $lines = ['Namaste Right Way NGO,', '', '*' . $title . '*', ''];
    foreach ($fields as $label => $value) {
        $value = trim((string) $value);
        if ($value === '') {
            continue;
        }
        $lines[] = $label . ': ' . $value;
    }
    $lines[] = '';
    $lines[] = 'From: ' . SITE_DOMAIN;
    return 'https://wa.me/' . SITE_WHATSAPP . '?text=' . rawurlencode(implode("\n", $lines));
}

function redirect_form_to_whatsapp($title, $fields)
{
    header('Location: ' . whatsapp_form_url($title, $fields));
    exit;
}

function ticker_items()
{
    return [
        ['text' => '80G tax benefits — donations eligible under Section 80G', 'href' => 'donate.php'],
        ['text' => 'Helpline: ' . SITE_PHONE . ' — call now for गौमाता rescue', 'href' => 'tel:' . SITE_PHONE_TEL],
        ['text' => 'Become a Gau Rakshak in your city — free registration', 'href' => 'gau-rakshak.php'],
        ['text' => '₹501 feeds one गौमाता for a day', 'href' => 'donate.php'],
        ['text' => 'Education, healthcare, women empowerment and disaster relief — all active', 'href' => 'programs.php'],
        ['text' => 'Shelter, medical care and lifelong protection at our गौशाला', 'href' => 'gaushala.php'],
        ['text' => 'Volunteer with your city team', 'href' => 'volunteer.php'],
        ['text' => 'For a Kinder, Greener Tomorrow — seva runs on your donation', 'href' => 'donate.php'],
        ['text' => 'WhatsApp us: ' . SITE_PHONE, 'href' => 'https://wa.me/' . SITE_WHATSAPP],
        ['text' => 'Seva across Indian states and cities — find your location', 'href' => 'locations.php'],
        ['text' => 'How to donate to a gaushala — clear packs, honest purpose', 'href' => 'how-to-donate-gaushala.php'],
    ];
}

require_once __DIR__ . '/locations-data.php';
require_once __DIR__ . '/gau-rakshak-store.php';
