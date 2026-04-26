<?php

$svg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" role="img" aria-label="ضيافة الرياض الاحترافية">
  <rect width="32" height="32" rx="8" fill="#3D2B1F"/>
  <path d="M10 20h8.4a3.7 3.7 0 0 1 0 7.4H13a3 3 0 0 1-3-3V20Z" fill="#F7E3B0"/>
  <path d="M18.4 22.2h1.3a1.5 1.5 0 0 1 0 3h-1.3" fill="none" stroke="#F7E3B0" stroke-width="1.8" stroke-linecap="round"/>
  <path d="M10.2 17.4h9.9" stroke="#C8963E" stroke-width="2" stroke-linecap="round"/>
  <path d="M12.6 14.8c-.9-.9-.1-1.7.2-2.3.4-.7.3-1.2-.2-1.8" fill="none" stroke="#C8963E" stroke-width="1.6" stroke-linecap="round"/>
  <path d="M16 14.8c-.9-.9-.1-1.7.2-2.3.4-.7.3-1.2-.2-1.8" fill="none" stroke="#C8963E" stroke-width="1.6" stroke-linecap="round"/>
  <path d="M8 27.5h16" stroke="#C8963E" stroke-width="1.6" stroke-linecap="round"/>
</svg>
SVG;

file_put_contents(__DIR__ . '/public/favicon.svg', $svg);

if (!extension_loaded('gd')) {
    echo "GD not available, SVG favicon updated.\n";
    return;
}

function roundedRect($img, int $x1, int $y1, int $x2, int $y2, int $radius, int $color): void
{
    imagefilledrectangle($img, $x1 + $radius, $y1, $x2 - $radius, $y2, $color);
    imagefilledrectangle($img, $x1, $y1 + $radius, $x2, $y2 - $radius, $color);
    imagefilledellipse($img, $x1 + $radius, $y1 + $radius, $radius * 2, $radius * 2, $color);
    imagefilledellipse($img, $x2 - $radius, $y1 + $radius, $radius * 2, $radius * 2, $color);
    imagefilledellipse($img, $x1 + $radius, $y2 - $radius, $radius * 2, $radius * 2, $color);
    imagefilledellipse($img, $x2 - $radius, $y2 - $radius, $radius * 2, $radius * 2, $color);
}

function drawIcon(string $path, int $size): void
{
    $img = imagecreatetruecolor($size, $size);
    imagesavealpha($img, true);

    $brown = imagecolorallocate($img, 61, 43, 31);
    $cream = imagecolorallocate($img, 247, 227, 176);
    $gold = imagecolorallocate($img, 200, 150, 62);

    imagefill($img, 0, 0, $brown);

    $scale = $size / 32;
    imagesetthickness($img, max(2, (int) round(2 * $scale)));

    imagefilledrectangle($img, (int) (10 * $scale), (int) (20 * $scale), (int) (18 * $scale), (int) (27 * $scale), $cream);
    imagefilledellipse($img, (int) (14 * $scale), (int) (20 * $scale), (int) (8 * $scale), (int) (2.6 * $scale), $cream);
    imagefilledellipse($img, (int) (18.5 * $scale), (int) (23.6 * $scale), (int) (5 * $scale), (int) (5 * $scale), $cream);
    imagefilledellipse($img, (int) (18.5 * $scale), (int) (23.6 * $scale), (int) (2.8 * $scale), (int) (2.8 * $scale), $brown);

    imageline($img, (int) (10 * $scale), (int) (17 * $scale), (int) (21 * $scale), (int) (17 * $scale), $gold);
    imageline($img, (int) (8 * $scale), (int) (28 * $scale), (int) (24 * $scale), (int) (28 * $scale), $gold);

    imagepng($img, $path);
    imagedestroy($img);
}

drawIcon(__DIR__ . '/public/favicon-32x32.png', 32);
drawIcon(__DIR__ . '/public/apple-touch-icon.png', 180);

echo "Favicons generated.\n";
