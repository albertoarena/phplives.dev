<?php

return [
    'name' => 'Pico',
    'sentence' => 'A package manager for PHP applications, compatible with Composer 2.11.4 and shipped as a single Go binary.',
    'details' => 'Pico reads and writes composer.json, composer.lock and vendor/ as Composer does. It runs your scripts and plugins, and you can switch back to Composer at any time. The release notes say it covers 696 of 702 Composer 2.11.4 features. It adds a shared package store, monorepo workspaces and built-in patching. It runs on Linux and macOS. Version 0.2.0, on 21/12/2026, added a PHP version manager.',
    'makers' => [
        ['name' => 'Wendell Adriel', 'github' => 'WendellAdriel'],
    ],
    'shipped' => '2026-12-16',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/WendellAdriel/pico/releases/tag/v0.1.0',
    ],
    'source' => 'https://github.com/WendellAdriel/pico',
    'docs' => 'https://picophp.dev',
    'licence' => 'MIT',
    'language' => 'go',
    'topics' => ['devtools'],
    'devnull' => 'Built for PHP: Pico. A package manager for PHP applications, compatible with Composer 2.11.4 and shipped as a single Go binary. https://github.com/WendellAdriel/pico'
        ."\n\n".'See more at https://phplives.dev/built-for-php/',
    'checked' => '2026-12-26',
    'added' => '2026-12-26',
];
