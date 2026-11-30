<?php

return [
    'name' => 'Hyvä Admin 2.0',
    'sentence' => 'A new major version of Hyvä Admin, a Magento 2 module for admin grids and forms, whose grids now run on the Alpine.js 3 CSP build.',
    'details' => 'The Magento admin no longer needs \'unsafe-eval\' in its Content Security Policy for Hyvä Admin grids. The grid templates no longer render inline scripts. Row actions and buttons with a URL use Alpine.js event listeners instead of inline onclick attributes.',
    'makers' => [
        ['name' => 'Hyvä', 'github' => 'hyva-themes'],
    ],
    'shipped' => '2026-11-27',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/hyva-themes/magento2-hyva-admin/releases/tag/2.0.0',
    ],
    'source' => 'https://github.com/hyva-themes/magento2-hyva-admin',
    'package' => 'hyva-themes/module-magento2-admin',
    'licence' => 'OSL-3.0',
    'stack' => 'php',
    'devnull' => 'Shipped with PHP: Hyvä Admin 2.0. A new major version of Hyvä Admin, a Magento 2 module for admin grids and forms, whose grids now run on the Alpine.js 3 CSP build. https://github.com/hyva-themes/magento2-hyva-admin'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-11-30',
    'added' => '2026-11-30',
];
