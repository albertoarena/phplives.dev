<?php

return [
    'name' => 'StaticSiteBundle',
    'sentence' => 'A Symfony bundle that prerenders your routes into a static site of plain HTML and other files, ready for any static host or CDN.',
    'details' => 'Mark a controller with the #[Prerender] attribute, then run bin/console static-site:generate. A route with parameters gets its values from a provider class. A route that returns a redirect is written as a meta-refresh page, so redirects work on any host.',
    'makers' => [
        ['name' => 'Mathias Arlaud', 'github' => 'mtarld'],
    ],
    'shipped' => '2026-10-16',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/bakslashHQ/static-site-bundle/releases/tag/v0.1.0',
    ],
    'source' => 'https://github.com/bakslashHQ/static-site-bundle',
    'package' => 'bakslash/static-site-bundle',
    'licence' => 'MIT',
    'stack' => 'symfony',
    'devnull' => 'Shipped with PHP: StaticSiteBundle. A Symfony bundle that prerenders your routes into a static site of plain HTML and other files, ready for any static host or CDN. https://github.com/bakslashHQ/static-site-bundle'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-11',
    'added' => '2026-12-11',
];
