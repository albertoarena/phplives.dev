<?php

return [
    'name' => 'Solo Image',
    'sentence' => 'A PHP library that resizes still images with GD and encodes them as JPEG, PNG or WebP.',
    'details' => 'Each image is immutable, so you decode it once and make several variants. EXIF orientation is applied automatically. Resizing keeps the aspect ratio and never enlarges the image. An optional optimizer returns a result only when it is smaller than the input.',
    'makers' => [
        ['name' => 'Vitaliy Olos', 'github' => 'SoloPHP'],
    ],
    'shipped' => '2026-12-18',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/SoloPHP/Image/releases/tag/v1.0.0',
    ],
    'source' => 'https://github.com/SoloPHP/Image',
    'package' => 'solophp/image',
    'licence' => 'MIT',
    'docs' => 'https://solophp.github.io/Image/',
    'topics' => ['documents'],
    'stack' => 'php',
    'devnull' => 'Shipped with PHP: Solo Image. A PHP library that resizes still images with GD and encodes them as JPEG, PNG or WebP. https://github.com/SoloPHP/Image'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-18',
    'added' => '2026-12-18',
];
