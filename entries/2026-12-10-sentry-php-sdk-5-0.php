<?php

return [
    'name' => 'Sentry PHP SDK 5.0',
    'sentence' => 'A new major version of the official PHP SDK for Sentry, with a global scope and an isolation scope in place of the Hub API.',
    'details' => 'Data on the global scope goes with every event and survives across requests in long-running workers. The isolation scope holds the data of one runtime context, such as a single request. The data_collection option now replaces send_default_pii, which is removed. The SDK no longer depends on symfony/options-resolver or jean85/pretty-package-versions.',
    'makers' => [
        ['name' => 'Sentry', 'github' => 'getsentry'],
    ],
    'shipped' => '2026-12-10',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/getsentry/sentry-php/releases/tag/5.0.0',
    ],
    'source' => 'https://github.com/getsentry/sentry-php',
    'package' => 'sentry/sentry',
    'licence' => 'MIT',
    'docs' => 'https://docs.sentry.io/platforms/php/',
    'stack' => 'php',
    'devnull' => 'Shipped with PHP: Sentry PHP SDK 5.0. A new major version of the official PHP SDK for Sentry, with a global scope and an isolation scope in place of the Hub API. https://github.com/getsentry/sentry-php'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-11',
    'added' => '2026-12-11',
];
