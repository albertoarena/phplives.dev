<?php

return [
    'name' => 'bun-php plugin 1.0',
    'sentence' => 'The first stable version of bun-php, a Bun plugin that imports .php files and turns their functions into async, typed JavaScript functions.',
    'details' => 'PHP 8.5 runs inside WebAssembly, so no PHP binary is needed. Version 1.0 renames php.call() to php.$call() on imported modules. Inline snippets that mix HTML and PHP no longer work.',
    'makers' => [
        ['name' => 'Stanislav Khromov', 'github' => 'khromov'],
    ],
    'shipped' => '2026-08-30',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/khromov/bun-php/releases/tag/bun-php-v1.0.0',
    ],
    'source' => 'https://github.com/khromov/bun-php',
    'language' => 'typescript',
    'devnull' => 'Built for PHP: bun-php plugin 1.0. The first stable version of bun-php, a Bun plugin that imports .php files and turns their functions into async, typed JavaScript functions. https://github.com/khromov/bun-php'
        ."\n\n".'See more at https://phplives.dev/built-for-php/',
    'checked' => '2026-11-30',
    'added' => '2026-11-30',
];
