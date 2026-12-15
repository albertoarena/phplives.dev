<?php

return [
    'name' => 'Paseto 4.0',
    'sentence' => 'A new major version of the PHP reference implementation of PASETO security tokens, with the post-quantum v5 and v6 protocol versions.',
    'details' => 'The release is titled Post-Quantum PASETO and adds versions v5 and v6 of the PASETO protocol. It also supports opaque tokens, but an app has to opt in to use them. The minimum PHP version is now 8.3.',
    'makers' => [
        ['name' => 'Paragon Initiative Enterprises', 'github' => 'paragonie'],
    ],
    'shipped' => '2026-12-05',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/paragonie/paseto/releases/tag/v4.0.0',
    ],
    'source' => 'https://github.com/paragonie/paseto',
    'package' => 'paragonie/paseto',
    'licence' => 'ISC',
    'docs' => 'https://github.com/paragonie/paseto/tree/master/docs',
    'stack' => 'php',
    'topics' => ['security'],
    'devnull' => 'Shipped with PHP: Paseto 4.0. A new major version of the PHP reference implementation of PASETO security tokens, with the post-quantum v5 and v6 protocol versions. https://github.com/paragonie/paseto'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-15',
    'added' => '2026-12-15',
];
