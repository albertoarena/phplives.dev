<?php

return [
    'name' => 'queue-prefork',
    'sentence' => 'A drop-in Laravel package that starts queue and Horizon workers as forks of one template, so they share compiled code and use less memory.',
    'details' => 'Each worker still boots your app itself, and only the compiled code is shared, through opcache. In the project\'s own benchmark, 8 queue:work workers with typical jobs went from 645 MB to 192 MB. It needs Linux in production, PHP 8.2 or later with pcntl, posix and opcache (PHP 8.3 or later for Laravel 13), and Laravel 11, 12 or 13.',
    'makers' => [
        ['name' => 'Ando Hakobyan', 'github' => 'tevkert'],
    ],
    'shipped' => '2026-10-28',
    'proof' => [
        'kind' => 'tag',
        'url' => 'https://github.com/tevkert/queue-prefork/tree/v1.0.0',
    ],
    'source' => 'https://github.com/tevkert/queue-prefork',
    'package' => 'tevkert/queue-prefork',
    'licence' => 'MIT',
    'stack' => 'laravel',
    'devnull' => 'Shipped with PHP: queue-prefork. A drop-in Laravel package that starts queue and Horizon workers as forks of one template, so they share compiled code and use less memory. https://github.com/tevkert/queue-prefork'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-11',
    'added' => '2026-12-11',
];
