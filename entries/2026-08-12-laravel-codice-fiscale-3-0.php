<?php

return [
    'name' => 'Laravel Codice Fiscale 3.0',
    'sentence' => 'A new major version of Laravel Codice Fiscale, a package that parses, generates and validates the Italian tax ID (codice fiscale). It is a full rewrite.',
    'details' => 'The core has no Laravel dependency. A separate layer adds a validation rule, an Eloquent cast and a Faker provider. An artisan command downloads Italian government data on birthplaces into its own SQLite database, so it finds the right town for the birth date, even when the town was later renamed or merged. It needs PHP 8.2 and Laravel 12 or 13.',
    'makers' => [
        ['name' => 'Roberto Gallea', 'github' => 'robertogallea'],
    ],
    'shipped' => '2026-08-12',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/robertogallea/laravel-codicefiscale/releases/tag/3.0.0',
    ],
    'source' => 'https://github.com/robertogallea/laravel-codicefiscale',
    'package' => 'robertogallea/laravel-codicefiscale',
    'licence' => 'MIT',
    'stack' => 'laravel',
    'devnull' => 'Shipped with PHP: Laravel Codice Fiscale 3.0. A new major version of Laravel Codice Fiscale, a package that parses, generates and validates the Italian tax ID (codice fiscale). It is a full rewrite. https://github.com/robertogallea/laravel-codicefiscale'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-08',
    'added' => '2026-12-08',
];
