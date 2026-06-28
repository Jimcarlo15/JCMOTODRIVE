<?php
// Dynamic placeholder image generator
// Usage: /JCMOTODrive/assets/images/placeholder.php?type=car&w=400&h=300&label=Honda+Civic
$type  = strtolower($_GET['type']  ?? 'car');
$w     = max(100, min(800, (int)($_GET['w'] ?? 400)));
$h     = max(80,  min(600, (int)($_GET['h'] ?? 300)));
$label = substr(strip_tags($_GET['label'] ?? ''), 0, 40);

$img = imagecreatetruecolor($w, $h);

// Background gradient (dark)
$bg1 = imagecolorallocate($img, 22, 22, 22);
$bg2 = imagecolorallocate($img, 35, 12, 12);
for ($i = 0; $i < $h; $i++) {
    $ratio = $i / $h;
    $r = (int)(22 + (35 - 22) * $ratio);
    $g = (int)(22 + (12 - 22) * $ratio);
    $b = (int)(22 + (12 - 22) * $ratio);
    $c = imagecolorallocate($img, $r, $g, $b);
    imageline($img, 0, $i, $w, $i, $c);
}

// Border
$red    = imagecolorallocate($img, 192, 57, 43);
$gold   = imagecolorallocate($img, 226, 185, 106);
$white  = imagecolorallocate($img, 220, 220, 220);
$gray   = imagecolorallocate($img, 80, 80, 80);

imagerectangle($img, 0, 0, $w-1, $h-1, $red);
imagerectangle($img, 2, 2, $w-3, $h-3, $gray);

// Icon area
$cx = (int)($w / 2);
$cy = (int)($h / 2) - 15;
$icon_r = (int)(min($w, $h) * 0.18);

imagefilledellipse($img, $cx, $cy, $icon_r * 2 + 10, $icon_r * 2 + 10, imagecolorallocate($img, 40, 10, 10));
imageellipse($img, $cx, $cy, $icon_r * 2 + 10, $icon_r * 2 + 10, $red);

// Draw icon based on type
if ($type === 'motorcycle') {
    // Simple moto icon
    imagefilledellipse($img, $cx - $icon_r/2, $cy + 4, 18, 18, $gray);
    imagefilledellipse($img, $cx + $icon_r/2, $cy + 4, 18, 18, $gray);
    imageellipse($img, $cx - $icon_r/2, $cy + 4, 22, 22, $white);
    imageellipse($img, $cx + $icon_r/2, $cy + 4, 22, 22, $white);
    imagefilledrectangle($img, $cx - 4, $cy - 8, $cx + 4, $cy + 2, $red);
    imageline($img, $cx - $icon_r/2, $cy + 4, $cx, $cy - 6, $white);
    imageline($img, $cx + $icon_r/2, $cy + 4, $cx, $cy - 6, $white);
} elseif ($type === 'suv' || $type === 'truck') {
    // Box truck/SUV shape
    $bw = $icon_r + 10; $bh = (int)($icon_r * 0.55);
    $bx = $cx - $bw/2;  $by = $cy - $bh/2;
    imagefilledrectangle($img, (int)$bx, (int)$by, (int)($bx+$bw), (int)($by+$bh), $gray);
    imagerectangle($img, (int)$bx, (int)$by, (int)($bx+$bw), (int)($by+$bh), $red);
    imagefilledellipse($img, (int)($bx+14), (int)($by+$bh), 12, 12, $gray);
    imageellipse($img, (int)($bx+14), (int)($by+$bh), 14, 14, $white);
    imagefilledellipse($img, (int)($bx+$bw-14), (int)($by+$bh), 12, 12, $gray);
    imageellipse($img, (int)($bx+$bw-14), (int)($by+$bh), 14, 14, $white);
} else {
    // Car shape
    $bw = $icon_r + 14; $bh = (int)($icon_r * 0.4);
    $bx = $cx - $bw/2;  $by = $cy;
    imagefilledrectangle($img, (int)$bx, (int)$by, (int)($bx+$bw), (int)($by+$bh), $gray);
    imagerectangle($img, (int)$bx, (int)$by, (int)($bx+$bw), (int)($by+$bh), $red);
    // Roof
    $roofPoints = [(int)($bx+10),(int)$by,(int)($bx+$bw-10),(int)$by,(int)($bx+$bw-20),(int)($by-$bh),(int)($bx+20),(int)($by-$bh)];
    imagefilledpolygon($img, $roofPoints, 4, imagecolorallocate($img,55,55,55));
    imagepolygon($img, $roofPoints, 4, $red);
    // Wheels
    imagefilledellipse($img, (int)($bx+18), (int)($by+$bh), 14, 14, imagecolorallocate($img,30,30,30));
    imageellipse($img, (int)($bx+18), (int)($by+$bh), 16, 16, $white);
    imagefilledellipse($img, (int)($bx+$bw-18), (int)($by+$bh), 14, 14, imagecolorallocate($img,30,30,30));
    imageellipse($img, (int)($bx+$bw-18), (int)($by+$bh), 16, 16, $white);
}

// Label
if ($label) {
    $font_size = ($w > 300) ? 4 : 3;
    $tw = imagefontwidth($font_size) * strlen($label);
    $tx = (int)(($w - $tw) / 2);
    imagestring($img, $font_size, $tx, $h - 28, $label, $gold);
}

// Bottom tagline
$tag = 'JC MOTODRIVE';
$tw2 = imagefontwidth(2) * strlen($tag);
imagestring($img, 2, (int)(($w - $tw2)/2), $h - 14, $tag, $red);

header('Content-Type: image/png');
header('Cache-Control: public, max-age=3600');
imagepng($img);
imagedestroy($img);
