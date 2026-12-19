<?php

return [
    'name' => 'Nativella',
    'sentence' => 'Runs a Symfony, Laravel or plain PHP project in a native desktop window, with PHP running inside the app and no web server.',
    'details' => 'The window uses the system webview, through Tauri, so the app ships neither Electron nor Node. PHP gets native APIs for menus, the tray icon, dialogs and notifications. The nativella build command writes one executable that carries the project and PHP. Builds for Android and iOS are experimental.',
    'makers' => [
        ['name' => 'Grégoire Pineau', 'github' => 'lyrixx'],
    ],
    'shipped' => '2026-10-12',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/lyrixx/nativella/releases/tag/v0.1.0',
    ],
    'source' => 'https://github.com/lyrixx/nativella',
    'docs' => 'https://nativella.dev/docs/',
    'licence' => 'MIT',
    'language' => 'rust',
    'topics' => ['devtools'],
    'devnull' => 'Built for PHP: Nativella. Runs a Symfony, Laravel or plain PHP project in a native desktop window, with PHP running inside the app and no web server. https://github.com/lyrixx/nativella'
        ."\n\n".'See more at https://phplives.dev/built-for-php/',
    'checked' => '2026-12-19',
    'added' => '2026-12-19',
];
