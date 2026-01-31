<?php
// Generate a placeholder image as PNG
header('Content-Type: image/png');

$width = 400;
$height = 300;

$image = imagecreatetruecolor($width, $height);
$bgColor = imagecolorallocate($image, 230, 230, 230);
$textColor = imagecolorallocate($image, 128, 128, 128);

imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

$text = "No Image";
$fontPath = __DIR__ . '/../../windows/fonts/arial.ttf';

if (!file_exists($fontPath)) {
    // Fallback: use built-in fonts
    $textX = ($width - strlen($text) * 8) / 2;
    $textY = ($height - 10) / 2;
    imagestring($image, 3, $textX, $textY, $text, $textColor);
} else {
    imagettftext($image, 20, 0, 80, 160, $textColor, $fontPath, $text);
}

imagepng($image);
imagedestroy($image);
?>
