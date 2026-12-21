<?php

return [
    'name' => 'Laravel Suspicious Login',
    'sentence' => 'A Laravel package that gives each login a risk score from its device, IP address, location and failed attempts, and can then notify the user or block it.',
    'details' => 'Presets decide which checks run, how much each one weighs, and which actions run at each risk level. The package ships with Lenient, Balanced, Strict and MonitorOnly presets, and you can write your own.',
    'makers' => [
        ['name' => 'Spatie', 'github' => 'spatie'],
    ],
    'shipped' => '2026-11-18',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/spatie/laravel-suspicious-login/releases/tag/0.0.1',
    ],
    'source' => 'https://github.com/spatie/laravel-suspicious-login',
    'package' => 'spatie/laravel-suspicious-login',
    'licence' => 'MIT',
    'stack' => 'laravel',
    'topics' => ['security'],
    'devnull' => 'Shipped with PHP: Laravel Suspicious Login. A Laravel package that gives each login a risk score from its device, IP address, location and failed attempts, and can then notify the user or block it. https://github.com/spatie/laravel-suspicious-login'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-21',
    'added' => '2026-12-21',
];
