<?php

return [
    'name' => 'Disable REST API 2.0',
    'sentence' => 'A complete rewrite of Disable REST API, the WordPress plugin that controls who can use the REST API on your site.',
    'details' => 'New endpoints now stay blocked for the roles you manage until you allow them. Embedded, batch and nested REST requests are checked too. Rules can target a namespace, a family of endpoints or a single endpoint. A new settings page adds a Denied log, settings history, export and import, and full multisite support.',
    'makers' => [
        ['name' => 'Dave McHale', 'github' => 'dmchale'],
    ],
    'shipped' => '2026-12-08',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/dmchale/disable-json-api/releases/tag/2.0.0',
    ],
    'source' => 'https://github.com/dmchale/disable-json-api',
    'licence' => 'GPL-2.0-or-later',
    'stack' => 'wordpress',
    'topics' => ['security', 'api'],
    'devnull' => 'Shipped with PHP: Disable REST API 2.0. A complete rewrite of Disable REST API, the WordPress plugin that controls who can use the REST API on your site. https://github.com/dmchale/disable-json-api'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-15',
    'added' => '2026-12-15',
];
