<?php

return [
    'name' => 'turbocov',
    'sentence' => 'A code coverage engine for PHP, installed with PIE, that adds zero overhead for code you do not measure, such as vendor.',
    'details' => 'It plugs into PHPUnit 13.3 or later through a small Composer package and one line in phpunit.xml. It collects line coverage only, with no branch or path coverage. The README says it is more precise than PCOV and Xdebug for multi-line expressions, and it comes with a benchmark you can run yourself.',
    'makers' => [
        ['name' => 'ShipMonk', 'github' => 'shipmonk-rnd'],
    ],
    'shipped' => '2026-11-20',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/shipmonk-rnd/turbocov/releases/tag/0.1.0',
    ],
    'source' => 'https://github.com/shipmonk-rnd/turbocov',
    'licence' => 'MIT',
    'language' => 'c',
    'topics' => ['testing'],
    'devnull' => 'Built for PHP: turbocov. A code coverage engine for PHP, installed with PIE, that adds zero overhead for code you do not measure, such as vendor. https://github.com/shipmonk-rnd/turbocov'
        ."\n\n".'See more at https://phplives.dev/built-for-php/',
    'checked' => '2026-12-06',
    'added' => '2026-12-06',
];
