<?php

return [
    'name' => 'Sylius PayPal Plugin 3.0',
    'sentence' => 'A new major version of the official PayPal plugin for Sylius, now built on Sylius Payment Requests instead of Payum.',
    'details' => 'A merchant connects a PayPal account from the admin in one click, in sandbox or production. Each connected account is its own payment method, so one store can use several PayPal accounts. A new capture strategy only authorizes the payment at checkout, and the merchant captures it later from the admin.',
    'makers' => [
        ['name' => 'Sylius', 'github' => 'Sylius'],
    ],
    'shipped' => '2026-12-15',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/Sylius/PayPalPlugin/releases/tag/v3.0.0',
    ],
    'source' => 'https://github.com/Sylius/PayPalPlugin',
    'package' => 'sylius/paypal-plugin',
    'licence' => 'MIT',
    'stack' => 'symfony',
    'topics' => ['e-commerce'],
    'devnull' => 'Shipped with PHP: Sylius PayPal Plugin 3.0. A new major version of the official PayPal plugin for Sylius, now built on Sylius Payment Requests instead of Payum. https://github.com/Sylius/PayPalPlugin'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-28',
    'added' => '2026-12-28',
];
