<?php

require __DIR__ . '/vendor/autoload.php';

use Jcupitt\Vips\Image;

if ($argc < 3) {
    fwrite(STDERR, "Usage: php watermark.php <input> <output.png>\n");
    exit(1);
}

[, $input, $output] = $argv;
$background = Image::newFromFile($input);
$text = Image::text('Sample watermark', [
    'font' => 'Sans Bold 28',
    'rgba' => true,
]);

$margin = 24;
$x = $background->width - $text->width - $margin;
$y = $background->height - $text->height - $margin;

if ($x < $margin || $y < $margin) {
    fwrite(STDERR, "The watermark does not fit on this image.\n");
    exit(1);
}

$background->composite($text, 'over', ['x' => $x, 'y' => $y])->writeToFile($output);
