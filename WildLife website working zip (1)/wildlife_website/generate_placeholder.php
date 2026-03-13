<?php
// generate_placeholder.php — Creates a placeholder.jpg in /images folder
// Run this once via browser: http://localhost/wildlife_website/generate_placeholder.php

header('Content-Type: text/plain');

$dir = __DIR__ . '/images/';
if (!is_dir($dir)) mkdir($dir, 0755, true);

// Create placeholder image using GD
if (extension_loaded('gd')) {
    $animals = [
        'placeholder'  => ['🦁', 0x1a6b44, 'Wildlife'],
        'tiger'        => ['🐯', 0xc0392b, 'Bengal Tiger'],
        'elephant'     => ['🐘', 0x8e44ad, 'Asian Elephant'],
        'leopard'      => ['🐆', 0xd35400, 'Indian Leopard'],
        'peacock'      => ['🦚', 0x16a085, 'Peacock'],
        'blackbuck'    => ['🦌', 0x2c3e50, 'Blackbuck'],
        'rhino'        => ['🦏', 0x7f8c8d, 'Indian Rhino'],
        'hornbill'     => ['🦜', 0x27ae60, 'Great Hornbill'],
        'gharial'      => ['🐊', 0x1abc9c, 'Gharial'],
        'hero_bg'      => ['🌿', 0x0d1f14, 'Wildlife Portal'],
    ];

    foreach ($animals as $name => [$emoji, $bg, $label]) {
        $path = $dir . $name . '.jpg';
        if (file_exists($path)) { echo "EXISTS: $name.jpg\n"; continue; }

        $w = 800; $h = 600;
        $img = imagecreatetruecolor($w, $h);

        // Background gradient (approximate)
        $r  = ($bg >> 16) & 0xFF;
        $g  = ($bg >> 8)  & 0xFF;
        $b  = $bg & 0xFF;
        for ($y = 0; $y < $h; $y++) {
            $dr = (int)($r * (1 - $y / $h * 0.6));
            $dg = (int)($g * (1 - $y / $h * 0.4));
            $db = (int)($b * (1 - $y / $h * 0.3));
            $c  = imagecolorallocate($img, $dr, $dg, $db);
            imageline($img, 0, $y, $w, $y, $c);
        }

        // Overlay text
        $white  = imagecolorallocate($img, 230, 245, 232);
        $gold   = imagecolorallocate($img, 240, 165, 0);
        $muted  = imagecolorallocate($img, 120, 170, 130);

        // Attempt to write text (may depend on fonts)
        $font = 5; // built-in GD font
        $textX = (int)(($w - strlen($label) * imagefontwidth($font)) / 2);
        imagestring($img, $font, $textX, $h/2 - 10, $label, $white);
        imagestring($img, 3, (int)(($w - strlen('WildGuard') * imagefontwidth(3)) / 2), $h/2 + 20, 'WildGuard', $muted);

        imagejpeg($img, $path, 92);
        imagedestroy($img);
        echo "CREATED: $name.jpg\n";
    }
    echo "\nAll placeholder images generated! You can delete this file after setup.";
} else {
    // Fallback: create a small 1×1 pixel placeholder
    $px = base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0aHBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/2wBDAQkJCQwLDBgNDRgyIRwhMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjL/wAARCAABAAEDASIAAhEBAxEB/8QAFAABAAAAAAAAAAAAAAAAAAAACf/EABQQAQAAAAAAAAAAAAAAAAAAAAD/xAAUAQEAAAAAAAAAAAAAAAAAAAAA/8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAwDAQACEQMRAD8AJQAB/9k=');
    file_put_contents($dir . 'placeholder.jpg', $px);
    echo "GD extension not available. Created minimal placeholder.\n";
    echo "Please manually add wildlife images to: " . $dir . "\n";
}
