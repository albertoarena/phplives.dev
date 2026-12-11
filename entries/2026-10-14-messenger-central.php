<?php

return [
    'name' => 'Messenger Central',
    'sentence' => 'A terminal UI for Symfony Messenger during development: start and scale workers, watch messages live, and send failed messages back.',
    'details' => 'Transports sit in a sidebar with their running workers and waiting messages. The live view shows incoming messages per second as a sparkline, and the last handled, retried and failed messages. It is a development tool built on the experimental Symfony TUI component, and its README says not to enable it in production.',
    'makers' => [
        ['name' => 'Mathieu Santostefano', 'github' => 'welcoMattic'],
    ],
    'shipped' => '2026-10-14',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/welcoMattic/messenger-central/releases/tag/v0.1.0',
    ],
    'source' => 'https://github.com/welcoMattic/messenger-central',
    'package' => 'welcomattic/messenger-central',
    'licence' => 'MIT',
    'stack' => 'symfony',
    'topics' => ['devtools'],
    'devnull' => 'Shipped with PHP: Messenger Central. A terminal UI for Symfony Messenger during development: start and scale workers, watch messages live, and send failed messages back. https://github.com/welcoMattic/messenger-central'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-11',
    'added' => '2026-12-11',
];
