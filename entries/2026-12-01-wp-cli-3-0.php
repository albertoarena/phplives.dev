<?php

return [
    'name' => 'WP-CLI 3.0',
    'sentence' => 'A new major version of WP-CLI, the command line tool for WordPress, with first-class SQLite support and streaming output for large sites.',
    'details' => 'Four new command packages come bundled: wp ability, wp ai, wp block and wp site-health. The wp db commands, wp search-replace and wp config create work with SQLite databases. The wp package command now runs Composer as a child process. The release post counts 99 contributors and 1,444 merged pull requests.',
    'makers' => [
        ['name' => 'WP-CLI', 'github' => 'wp-cli'],
    ],
    'shipped' => '2026-12-01',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/wp-cli/wp-cli/releases/tag/v3.0.0',
    ],
    'source' => 'https://github.com/wp-cli/wp-cli',
    'package' => 'wp-cli/wp-cli',
    'licence' => 'MIT',
    'docs' => 'https://make.wordpress.org/cli/handbook/',
    'stack' => 'wordpress',
    'topics' => ['devtools'],
    'devnull' => 'Shipped with PHP: WP-CLI 3.0. A new major version of WP-CLI, the command line tool for WordPress, with first-class SQLite support and streaming output for large sites. https://github.com/wp-cli/wp-cli'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-06',
    'added' => '2026-12-06',
];
