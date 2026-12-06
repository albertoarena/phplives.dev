<?php

return [
    'name' => 'Nutgram 5.0',
    'sentence' => 'A new major version of Nutgram, the Telegram bot framework for PHP, where every command needs a description and commands support scopes.',
    'details' => 'Pattern parameters now support backed enums. Server-side conversations can infer the chat_id with $this->chatId(). Nutgram adds ClockInterface support, and a Trigger interface that controls when a withProgress callback runs. The code now declares strict types and passes Psalm at level 4.',
    'makers' => [
        ['name' => 'Luca Patera', 'github' => 'Lukasss93'],
    ],
    'shipped' => '2026-12-01',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/nutgram/nutgram/releases/tag/5.0.0',
    ],
    'source' => 'https://github.com/nutgram/nutgram',
    'package' => 'nutgram/nutgram',
    'licence' => 'MIT',
    'docs' => 'https://nutgram.dev',
    'stack' => 'php',
    'devnull' => 'Shipped with PHP: Nutgram 5.0. A new major version of Nutgram, the Telegram bot framework for PHP, where every command needs a description and commands support scopes. https://github.com/nutgram/nutgram'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-06',
    'added' => '2026-12-06',
];
