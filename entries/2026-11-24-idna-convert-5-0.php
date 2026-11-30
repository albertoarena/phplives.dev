<?php

return [
    'name' => 'IDNA Convert 5.0',
    'sentence' => 'A new major version of IDNA Convert, a PHP library that encodes and decodes internationalized domain names, with stricter validation.',
    'details' => 'Normalization now uses Unicode 18.0 NFC, with non-transitional UTS #46 mapping for IDNA2008. The library adds IDNA2008 contextual and bidirectional validation, and public InputValidator and IdnaValidator APIs. Some inputs that earlier versions accepted are now rejected.',
    'makers' => [
        ['name' => 'Matthias Sommerfeld', 'github' => 'algo26-matthias'],
    ],
    'shipped' => '2026-11-24',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/algo26-matthias/idna-convert/releases/tag/v5.0.0',
    ],
    'source' => 'https://github.com/algo26-matthias/idna-convert',
    'package' => 'algo26-matthias/idna-convert',
    'licence' => 'LGPL-2.1-or-later',
    'stack' => 'php',
    'devnull' => 'Shipped with PHP: IDNA Convert 5.0. A new major version of IDNA Convert, a PHP library that encodes and decodes internationalized domain names, with stricter validation. https://github.com/algo26-matthias/idna-convert'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-11-30',
    'added' => '2026-11-30',
];
