<?php

return [
    'name' => 'RoadRunner 3.0',
    'sentence' => 'A new major version of RoadRunner, the PHP application server and process manager written in Go.',
    'details' => 'RoadRunner 3.0 has a new Go module path, and the plugin API now lives in separate repositories. You can set the mode, owner and group of Unix sockets. Worker scaling changes, and the RPC codecs no longer include MessagePack.',
    'makers' => [
        ['name' => 'Spiral Scout'],
    ],
    'shipped' => '2026-10-09',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/roadrunner-server/roadrunner/releases/tag/v3.0.0',
    ],
    'source' => 'https://github.com/roadrunner-server/roadrunner',
    'docs' => 'https://docs.roadrunner.dev',
    'licence' => 'MIT',
    'language' => 'go',
    'devnull' => 'Built for PHP: RoadRunner 3.0. A new major version of RoadRunner, the PHP application server and process manager written in Go. https://github.com/roadrunner-server/roadrunner'
        ."\n\n".'See more at https://phplives.dev/built-for-php/',
    'checked' => '2026-11-30',
    'added' => '2026-11-30',
];
