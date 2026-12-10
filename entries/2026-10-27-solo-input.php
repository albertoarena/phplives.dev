<?php

return [
    'name' => 'Solo Input',
    'sentence' => 'A PHP library that turns HTTP input into typed, immutable objects, with validation set by attributes and casting from the field types.',
    'details' => 'Mark a class with #[Input] and declare its fields in the constructor. The factory reads the fields from the request, validates and casts the whole input, then calls the constructor. One ValidationException holds every error, keyed by the field the client sent.',
    'makers' => [
        ['name' => 'Vitaliy Olos', 'github' => 'SoloPHP'],
    ],
    'shipped' => '2026-10-27',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/SoloPHP/Input/releases/tag/v1.0.0',
    ],
    'source' => 'https://github.com/SoloPHP/Input',
    'package' => 'solophp/input',
    'licence' => 'MIT',
    'docs' => 'https://solophp.github.io/Input/',
    'stack' => 'php',
    'devnull' => 'Shipped with PHP: Solo Input. A PHP library that turns HTTP input into typed, immutable objects, with validation set by attributes and casting from the field types. https://github.com/SoloPHP/Input'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-09',
    'added' => '2026-12-09',
];
