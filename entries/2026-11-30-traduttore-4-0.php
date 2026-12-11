<?php

return [
    'name' => 'Traduttore 4.0',
    'sentence' => 'A new major version of Traduttore, the WordPress plugin that hosts your own WordPress.org-style translation API, now with PHP translation files.',
    'details' => 'Traduttore takes the strings of your plugins and themes on GitHub, GitLab or Bitbucket into GlotPress, and builds ZIP files of the translations for WordPress. Version 4.0 adds filters to set the status of exported translations and to clone a branch other than the default one. Bitbucket webhooks now need a secret, like GitHub and GitLab webhooks.',
    'makers' => [
        ['name' => 'required', 'github' => 'wearerequired'],
    ],
    'shipped' => '2026-11-30',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/wearerequired/traduttore/releases/tag/4.0.0',
    ],
    'source' => 'https://github.com/wearerequired/traduttore',
    'package' => 'wearerequired/traduttore',
    'licence' => 'GPL-2.0-or-later',
    'docs' => 'https://wearerequired.github.io/traduttore/',
    'stack' => 'wordpress',
    'devnull' => 'Shipped with PHP: Traduttore 4.0. A new major version of Traduttore, the WordPress plugin that hosts your own WordPress.org-style translation API, now with PHP translation files. https://github.com/wearerequired/traduttore'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-11',
    'added' => '2026-12-11',
];
