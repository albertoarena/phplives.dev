<?php

return [
    'name' => 'Halite 6.0',
    'sentence' => 'A new major version of Halite, the high-level cryptography library for PHP, with post-quantum key exchange and signatures.',
    'details' => 'Asymmetric encryption now uses X-Wing, a key exchange that combines ML-KEM-768 with X25519. Signing now uses ML-DSA-44. Halite 6.0 rejects ciphertexts in formats older than 5.2.0, and sealed files and asymmetric messages need version 6. It needs PHP 8.5.',
    'makers' => [
        ['name' => 'Paragon Initiative Enterprises', 'github' => 'paragonie'],
    ],
    'shipped' => '2026-12-17',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/paragonie/halite/releases/tag/v6.0.0',
    ],
    'source' => 'https://github.com/paragonie/halite',
    'package' => 'paragonie/halite',
    'licence' => 'MPL-2.0',
    'docs' => 'https://github.com/paragonie/halite/tree/master/doc',
    'stack' => 'php',
    'topics' => ['security'],
    'devnull' => 'Shipped with PHP: Halite 6.0. A new major version of Halite, the high-level cryptography library for PHP, with post-quantum key exchange and signatures. https://github.com/paragonie/halite'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-21',
    'added' => '2026-12-21',
];
