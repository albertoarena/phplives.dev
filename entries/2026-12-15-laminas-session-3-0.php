<?php

return [
    'name' => 'laminas-session 3.0',
    'sentence' => 'A new major version of laminas-session, the Laminas library for PHP sessions, where validators now run automatically after a session starts.',
    'details' => 'Validators are set up directly, in place of the old event-based ValidatorChain. Apps can bring their own environment objects through the new EnvironmentInterface. The release adds PHP 8.6 support, needs PHP 8.3, and removes the MongoDB and laminas-db save handlers.',
    'makers' => [
        ['name' => 'Laminas Project', 'github' => 'laminas'],
    ],
    'shipped' => '2026-12-15',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/laminas/laminas-session/releases/tag/3.0.0',
    ],
    'source' => 'https://github.com/laminas/laminas-session',
    'package' => 'laminas/laminas-session',
    'licence' => 'BSD-3-Clause',
    'docs' => 'https://docs.laminas.dev/laminas-session/',
    'stack' => 'php',
    'devnull' => 'Shipped with PHP: laminas-session 3.0. A new major version of laminas-session, the Laminas library for PHP sessions, where validators now run automatically after a session starts. https://github.com/laminas/laminas-session'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-21',
    'added' => '2026-12-21',
];
