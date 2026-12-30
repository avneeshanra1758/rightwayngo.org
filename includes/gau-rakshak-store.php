<?php

define('RW_RAKSHAK_DATA', dirname(__DIR__) . '/data/gau-rakshaks.json');
define('RW_RAKSHAK_PHOTO_DIR', dirname(__DIR__) . '/uploads/gau-rakshak/photos');
define('RW_RAKSHAK_CARD_DIR', dirname(__DIR__) . '/uploads/gau-rakshak/cards');

function rakshak_all()
{
    if (!is_file(RW_RAKSHAK_DATA)) {
        return [];
    }
    $raw = file_get_contents(RW_RAKSHAK_DATA);
    $data = json_decode($raw ?: '[]', true);
    return is_array($data) ? $data : [];
}

function rakshak_save_all(array $items)
{
    $dir = dirname(RW_RAKSHAK_DATA);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents(
        RW_RAKSHAK_DATA,
        json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );
}

function rakshak_find($id)
{
    foreach (rakshak_all() as $item) {
        if (($item['id'] ?? '') === $id) {
            return $item;
        }
    }
    return null;
}

function rakshak_find_by_token($token)
{
    $token = preg_replace('/[^a-f0-9]/', '', strtolower((string) $token));
    if (strlen($token) < 32) {
        return null;
    }
    foreach (rakshak_all() as $item) {
        if (($item['token'] ?? '') === $token) {
            return $item;
        }
    }
    return null;
}

function rakshak_public_list()
{
    $list = [];
    foreach (rakshak_all() as $item) {
        $list[] = [
            'id' => $item['id'],
            'code' => $item['code'],
            'name' => $item['name'],
            'city' => $item['city'],
            'state' => $item['state'],
            'created' => $item['created'] ?? '',
            'photo' => $item['photo'] ?? '',
        ];
    }
    usort($list, static function ($a, $b) {
        return strcmp($b['created'], $a['created']);
    });
    return $list;
}

function rakshak_next_code()
{
    $n = count(rakshak_all()) + 1;
    return 'RW-GR-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
}

function rakshak_upload_photo(array $file)
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return [null, 'Please upload a clear passport-style photo.'];
    }
    if (($file['size'] ?? 0) > 3 * 1024 * 1024) {
        return [null, 'Photo must be under 3 MB.'];
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $map = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($map[$mime])) {
        return [null, 'Only JPG, PNG or WEBP photos are allowed.'];
    }
    if (!is_dir(RW_RAKSHAK_PHOTO_DIR)) {
        mkdir(RW_RAKSHAK_PHOTO_DIR, 0755, true);
    }
    $name = bin2hex(random_bytes(12)) . '.' . $map[$mime];
    $dest = RW_RAKSHAK_PHOTO_DIR . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return [null, 'Could not save the photo. Please try again.'];
    }
    return [$name, null];
}

function rakshak_photo_path($filename)
{
    $filename = basename((string) $filename);
    $path = RW_RAKSHAK_PHOTO_DIR . '/' . $filename;
    return is_file($path) ? $path : null;
}

function rakshak_card_path($filename)
{
    $filename = basename((string) $filename);
    $path = RW_RAKSHAK_CARD_DIR . '/' . $filename;
    return is_file($path) ? $path : null;
}

function rakshak_load_image($path)
{
    if (!is_file($path)) {
        return null;
    }
    $info = @getimagesize($path);
    if (!$info) {
        return null;
    }
    return match ($info[2]) {
        IMAGETYPE_JPEG => imagecreatefromjpeg($path),
        IMAGETYPE_PNG => imagecreatefrompng($path),
        IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($path) : null,
        default => null,
    };
}

function rakshak_fit_image($src, $w, $h)
{
    $sw = imagesx($src);
    $sh = imagesy($src);
    $dst = imagecreatetruecolor($w, $h);
    imagealphablending($dst, true);
    imagesavealpha($dst, true);
    $scale = max($w / $sw, $h / $sh);
    $nw = (int) round($sw * $scale);
    $nh = (int) round($sh * $scale);
    $x = (int) round(($w - $nw) / 2);
    $y = (int) round(($h - $nh) / 2);
    imagecopyresampled($dst, $src, $x, $y, 0, 0, $nw, $nh, $sw, $sh);
    return $dst;
}

function rakshak_round_rect($img, $x1, $y1, $x2, $y2, $r, $color)
{
    imagefilledrectangle($img, $x1 + $r, $y1, $x2 - $r, $y2, $color);
    imagefilledrectangle($img, $x1, $y1 + $r, $x2, $y2 - $r, $color);
    imagefilledellipse($img, $x1 + $r, $y1 + $r, $r * 2, $r * 2, $color);
    imagefilledellipse($img, $x2 - $r, $y1 + $r, $r * 2, $r * 2, $color);
    imagefilledellipse($img, $x1 + $r, $y2 - $r, $r * 2, $r * 2, $color);
    imagefilledellipse($img, $x2 - $r, $y2 - $r, $r * 2, $r * 2, $color);
}

function rakshak_generate_id_card(array $member)
{
    $w = 1012;
    $h = 638;
    $img = imagecreatetruecolor($w, $h);
    imagealphablending($img, true);
    imagesavealpha($img, true);

    $forest = imagecolorallocate($img, 20, 83, 45);
    $forestDeep = imagecolorallocate($img, 12, 47, 28);
    $saffron = imagecolorallocate($img, 232, 106, 23);
    $cream = imagecolorallocate($img, 243, 248, 244);
    $white = imagecolorallocate($img, 255, 255, 255);
    $ink = imagecolorallocate($img, 18, 48, 38);
    $muted = imagecolorallocate($img, 74, 103, 88);
    $gold = imagecolorallocate($img, 212, 160, 70);
    $band = imagecolorallocate($img, 232, 106, 23);

    // Background gradient-ish blocks
    imagefilledrectangle($img, 0, 0, $w, $h, $cream);
    imagefilledrectangle($img, 0, 0, $w, 118, $forest);
    imagefilledrectangle($img, 0, 118, $w, 128, $saffron);
    imagefilledrectangle($img, 0, $h - 72, $w, $h, $forestDeep);
    imagefilledellipse($img, $w - 40, 40, 220, 220, imagecolorallocatealpha($img, 255, 255, 255, 110));
    imagefilledellipse($img, 60, $h - 40, 180, 180, imagecolorallocatealpha($img, 232, 106, 23, 118));

    $font = dirname(__DIR__) . '/assets/fonts/Arial.ttf';
    $fontBold = dirname(__DIR__) . '/assets/fonts/Arial-Bold.ttf';
    if (!is_file($fontBold)) {
        $fontBold = $font;
    }

    // Logo (fit inside green header band)
    $logoPath = dirname(__DIR__) . '/assets/images/logo-transparent.png';
    if (!is_file($logoPath)) {
        $logoPath = dirname(__DIR__) . '/assets/images/logo.png';
    }
    $logo = rakshak_load_image($logoPath);
    if ($logo) {
        $maxW = 260;
        $maxH = 86;
        $scale = min($maxW / imagesx($logo), $maxH / imagesy($logo));
        $lw = (int) round(imagesx($logo) * $scale);
        $lh = (int) round(imagesy($logo) * $scale);
        $lx = 28;
        $ly = (int) round((118 - $lh) / 2);
        imagecopyresampled($img, $logo, $lx, $ly, 0, 0, $lw, $lh, imagesx($logo), imagesy($logo));
        imagedestroy($logo);
    }

    imagettftext($img, 22, 0, 310, 52, $white, $fontBold, 'GAU RAKSHAK ID CARD');
    imagettftext($img, 13, 0, 310, 82, $cream, $font, 'Right Way NGO  ·  Cow protection seva');
    imagettftext($img, 11, 0, 310, 106, $gold, $font, 'Official volunteer identity');

    // Photo frame
    $photoX = 56;
    $photoY = 168;
    $photoW = 220;
    $photoH = 260;
    rakshak_round_rect($img, $photoX - 8, $photoY - 8, $photoX + $photoW + 8, $photoY + $photoH + 8, 18, $forest);
    rakshak_round_rect($img, $photoX - 2, $photoY - 2, $photoX + $photoW + 2, $photoY + $photoH + 2, 14, $white);

    $photoFile = rakshak_photo_path($member['photo'] ?? '');
    $photo = $photoFile ? rakshak_load_image($photoFile) : null;
    if ($photo) {
        $fitted = rakshak_fit_image($photo, $photoW, $photoH);
        imagecopy($img, $fitted, $photoX, $photoY, 0, 0, $photoW, $photoH);
        imagedestroy($fitted);
        imagedestroy($photo);
    } else {
        imagefilledrectangle($img, $photoX, $photoY, $photoX + $photoW, $photoY + $photoH, $cream);
        imagettftext($img, 14, 0, $photoX + 55, $photoY + 130, $muted, $font, 'No photo');
    }

    // Details panel
    $dx = 320;
    $dy = 170;
    imagettftext($img, 11, 0, $dx, $dy, $saffron, $fontBold, 'FULL NAME');
    imagettftext($img, 24, 0, $dx, $dy + 36, $ink, $fontBold, strtoupper($member['name'] ?? ''));

    imagettftext($img, 11, 0, $dx, $dy + 78, $saffron, $fontBold, 'ID NUMBER');
    imagettftext($img, 20, 0, $dx, $dy + 110, $forest, $fontBold, $member['code'] ?? '');

    imagettftext($img, 11, 0, $dx, $dy + 152, $saffron, $fontBold, 'CITY / DISTRICT');
    imagettftext($img, 18, 0, $dx, $dy + 184, $ink, $fontBold, $member['city'] ?? '');

    imagettftext($img, 11, 0, $dx + 320, $dy + 152, $saffron, $fontBold, 'STATE');
    imagettftext($img, 18, 0, $dx + 320, $dy + 184, $ink, $fontBold, $member['state'] ?? '');

    imagettftext($img, 11, 0, $dx, $dy + 226, $saffron, $fontBold, 'ISSUED');
    imagettftext($img, 15, 0, $dx, $dy + 254, $ink, $font, date('d M Y', strtotime($member['created'] ?? 'now')));

    imagettftext($img, 11, 0, $dx + 220, $dy + 226, $saffron, $fontBold, 'HELPLINE');
    imagettftext($img, 15, 0, $dx + 220, $dy + 254, $ink, $fontBold, SITE_PHONE);

    // Role ribbon
    rakshak_round_rect($img, $dx, $dy + 280, $dx + 280, $dy + 322, 14, $band);
    imagettftext($img, 13, 0, $dx + 28, $dy + 308, $white, $fontBold, 'CITY GAU RAKSHAK');

    imagettftext($img, 12, 0, 40, $h - 30, $cream, $font, SITE_DOMAIN . '  ·  ' . SITE_EMAIL);
    imagettftext($img, 12, 0, 620, $h - 30, $gold, $fontBold, 'For a Kinder, Greener Tomorrow');

    if (!is_dir(RW_RAKSHAK_CARD_DIR)) {
        mkdir(RW_RAKSHAK_CARD_DIR, 0755, true);
    }
    $cardFile = ($member['id'] ?? 'card') . '.png';
    $path = RW_RAKSHAK_CARD_DIR . '/' . $cardFile;
    imagepng($img, $path, 6);
    imagedestroy($img);
    return $cardFile;
}

function rakshak_register(array $input, array $photoFile)
{
    [$photo, $error] = rakshak_upload_photo($photoFile);
    if ($error) {
        return [null, $error];
    }

    $id = bin2hex(random_bytes(8));
    $token = bin2hex(random_bytes(24));
    $member = [
        'id' => $id,
        'token' => $token,
        'code' => rakshak_next_code(),
        'name' => $input['name'],
        'age' => $input['age'],
        'phone' => $input['phone'],
        'email' => $input['email'],
        'city' => $input['city'],
        'state' => $input['state'],
        'address' => $input['address'],
        'work' => $input['work'],
        'vehicle' => $input['vehicle'],
        'why' => $input['why'],
        'photo' => $photo,
        'card' => '',
        'created' => date('c'),
    ];

    $card = rakshak_generate_id_card($member);
    $member['card'] = $card;

    $all = rakshak_all();
    $all[] = $member;
    rakshak_save_all($all);

    return [$member, null];
}
