<?php

return [
    'name' => 'ShipMonk Passkeys 1.0',
    'sentence' => 'The first stable version of ShipMonk Passkeys, a passkey library for PHP that follows the WebAuthn Level 3 spec and has no Composer dependencies.',
    'details' => 'Version 1.0.0 is a backport for PHP 8.1 to 8.3 and for OpenSSL 1.1.1. It validates COSE keys when they are imported. The main line came back on the same day in version 1.2.0. It needs 64-bit PHP 8.4 and OpenSSL 3.0, and it is now at version 1.4.0.',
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
    'devnull' => 'Shipped with PHP: ShipMonk Passkeys 1.0. The first stable version of ShipMonk Passkeys, a passkey library for PHP that follows the WebAuthn Level 3 spec and has no Composer dependencies. https://github.com/shipmonk-rnd/passkeys'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-15',
    'added' => '2026-12-15',
];
