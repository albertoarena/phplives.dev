<?php

return [
    'name' => 'RoadRunner Bridge 5.0',
    'sentence' => 'A new major version of RoadRunner Bridge, the RoadRunner integration package for the Spiral framework, which now requires RoadRunner 3.',
    'details' => 'The bridge stops populating $_SERVER on every request. The grpc:generate command now compiles proto files with buf. RoadRunner 3 has no TCP plugin, so the TCP support is removed. RoadRunner can now render the application logs natively.',
    'makers' => [
        ['name' => 'Spiral', 'github' => 'spiral'],
    ],
    'shipped' => '2026-11-24',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/spiral/roadrunner-bridge/releases/tag/v5.0.0',
    ],
    'source' => 'https://github.com/spiral/roadrunner-bridge',
    'package' => 'spiral/roadrunner-bridge',
    'licence' => 'MIT',
    'stack' => 'php',
    'devnull' => 'Shipped with PHP: RoadRunner Bridge 5.0. A new major version of RoadRunner Bridge, the RoadRunner integration package for the Spiral framework, which now requires RoadRunner 3. https://github.com/spiral/roadrunner-bridge'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-11-30',
    'added' => '2026-11-30',
];
