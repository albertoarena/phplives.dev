<?php

return [
    'name' => 'Phactorial',
    'sentence' => 'Math typesetting in plain PHP: it reads TeX and MathML, and writes SVG, PNG, MathML, TeX and Word equations.',
    'details' => 'It needs PHP 8.4 or later, and no Node, browser or fonts on the server. PNG output also needs ext-imagick. A second package, phactorial/commonmark, is a CommonMark extension that reads math in Markdown.',
    'makers' => [
        ['name' => 'One Learning Community', 'github' => 'One-Learning-Community'],
    ],
    'shipped' => '2026-12-15',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/One-Learning-Community/phactorial/releases/tag/v1.0.0',
    ],
    'source' => 'https://github.com/One-Learning-Community/phactorial',
    'package' => 'phactorial/phactorial',
    'licence' => 'MIT',
    'docs' => 'https://one-learning-community.github.io/phactorial/',
    'stack' => 'php',
    'devnull' => 'Shipped with PHP: Phactorial. Math typesetting in plain PHP: it reads TeX and MathML, and writes SVG, PNG, MathML, TeX and Word equations. https://github.com/One-Learning-Community/phactorial'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-21',
    'added' => '2026-12-21',
];
