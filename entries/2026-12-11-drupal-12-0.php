<?php

return [
    'name' => 'Drupal 12.0',
    'sentence' => 'A new major version of Drupal, which removes the backwards compatibility layers of Drupal 11 and requires PHP 8.5 or higher.',
    'details' => 'Drupal 12.0 has the same public APIs and features as Drupal 11.5, apart from a few edge cases. It removes modules that Drupal 11 deprecated, such as Search, Contact and Toolbar. The default password hashing is now argon2id, and existing passwords are rehashed at the next login. Drupal now runs on Symfony 8.2.',
    'makers' => [
        ['name' => 'Drupal', 'github' => 'drupal'],
    ],
    'shipped' => '2026-12-11',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://www.drupal.org/project/drupal/releases/12.0.0',
    ],
    'source' => 'https://www.drupal.org/project/drupal',
    'licence' => 'GPL-2.0-or-later',
    'docs' => 'https://www.drupal.org/docs',
    'stack' => 'php',
    'topics' => ['cms'],
    'devnull' => 'Shipped with PHP: Drupal 12.0. A new major version of Drupal, which removes the backwards compatibility layers of Drupal 11 and requires PHP 8.5 or higher. https://www.drupal.org/project/drupal'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-15',
    'added' => '2026-12-15',
];
