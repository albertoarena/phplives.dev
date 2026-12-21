<?php

return [
    'name' => 'Portable UTF-8 7.0',
    'sentence' => 'A new major version of Portable UTF-8, the PHP library of Unicode string functions, which now handles invalid UTF-8 correctly.',
    'details' => 'A new method, UTF8::replace_invalid_utf8(), replaces malformed UTF-8 in the same way on every PHP version. For valid UTF-8, string search and character offsets no longer depend on which PHP extensions are installed. The release needs portable-ascii 3.0.',
    'makers' => [
        ['name' => 'Lars Moelleken', 'github' => 'voku'],
    ],
    'shipped' => '2026-12-17',
    'proof' => [
        'kind' => 'tag',
        'url' => 'https://github.com/voku/portable-utf8/tree/7.0.0',
    ],
    'source' => 'https://github.com/voku/portable-utf8',
    'package' => 'voku/portable-utf8',
    'stack' => 'php',
    'devnull' => 'Shipped with PHP: Portable UTF-8 7.0. A new major version of Portable UTF-8, the PHP library of Unicode string functions, which now handles invalid UTF-8 correctly. https://github.com/voku/portable-utf8'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-21',
    'added' => '2026-12-21',
];
