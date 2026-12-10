<?php

return [
    'name' => 'Solo Vite',
    'sentence' => 'A PHP library for using Vite without a framework, which prints the tags that load each entry from the dev server or from the build.',
    'details' => 'While Vite runs, a few lines in its config keep its address in a hot file, and the entries load from the dev server. From the build, an entry comes with its CSS and a modulepreload link for each chunk it imports. One call prints the tags, in PHP or through a Twig function, and version() gives the asset version for Inertia.',
    'makers' => [
        ['name' => 'Vitaliy Olos', 'github' => 'SoloPHP'],
    ],
    'shipped' => '2026-11-09',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/SoloPHP/Vite/releases/tag/v1.0.0',
    ],
    'source' => 'https://github.com/SoloPHP/Vite',
    'package' => 'solophp/vite',
    'licence' => 'MIT',
    'stack' => 'php',
    'devnull' => 'Shipped with PHP: Solo Vite. A PHP library for using Vite without a framework, which prints the tags that load each entry from the dev server or from the build. https://github.com/SoloPHP/Vite'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-09',
    'added' => '2026-12-09',
];
