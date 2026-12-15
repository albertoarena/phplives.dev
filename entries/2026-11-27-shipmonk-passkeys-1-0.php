<?php

return [
    'name' => 'ShipMonk Passkeys 1.0',
    'sentence' => 'The first stable version of a passkey library for PHP that follows the WebAuthn Level 3 spec and needs only PHP, ext-openssl and ext-sodium.',
    'details' => 'Version 1.0 runs on 64-bit PHP 8.1 and later. COSE keys are now validated when they are imported. Registration rejects off-curve EC keys and small-order Ed25519 keys. The supported signature algorithms are ES256, ES384, ES512, RS256 and EdDSA (Ed25519).',
    'makers' => [
        ['name' => 'ShipMonk', 'github' => 'shipmonk-rnd'],
    ],
    'shipped' => '2026-11-27',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/shipmonk-rnd/passkeys/releases/tag/1.0.0',
    ],
    'source' => 'https://github.com/shipmonk-rnd/passkeys',
    'package' => 'shipmonk/passkeys',
    'licence' => 'MIT',
    'stack' => 'php',
    'topics' => ['security'],
    'devnull' => 'Shipped with PHP: ShipMonk Passkeys 1.0. The first stable version of a passkey library for PHP that follows the WebAuthn Level 3 spec and needs only PHP, ext-openssl and ext-sodium. https://github.com/shipmonk-rnd/passkeys'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-15',
    'added' => '2026-12-15',
];
