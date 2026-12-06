<?php

return [
    'name' => 'Matomo 6.0',
    'sentence' => 'A new major version of Matomo, the open-source web analytics platform, where spam and bot filtering is built in and enabled by default.',
    'details' => 'API tokens now support individual access levels, so you can create read-only tokens. Scheduled reports now include percentage-of-total columns, such as Visits (%) and Actions (%). The visitor and real-time maps use current geographic data. It is the first major release since December 2023.',
    'makers' => [
        ['name' => 'Matomo', 'github' => 'matomo-org'],
    ],
    'shipped' => '2026-11-23',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/matomo-org/matomo/releases/tag/6.0.0',
    ],
    'source' => 'https://github.com/matomo-org/matomo',
    'licence' => 'GPL-3.0-or-later',
    'docs' => 'https://matomo.org/docs/',
    'stack' => 'php',
    'topics' => ['self-hosted'],
    'devnull' => 'Shipped with PHP: Matomo 6.0. A new major version of Matomo, the open-source web analytics platform, where spam and bot filtering is built in and enabled by default. https://github.com/matomo-org/matomo'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-06',
    'added' => '2026-12-06',
];
