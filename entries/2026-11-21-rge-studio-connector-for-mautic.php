<?php

return [
    'name' => 'RGE Studio Connector for Mautic',
    'sentence' => 'A Mautic plugin that turns each export from RGE Studio (formerly Beefree) into an unpublished Mautic email, so nothing is sent by the import alone.',
    'details' => 'RGE Studio sends each export to a webhook in Mautic. The plugin copies every image into the Mautic media folder, and it checks every link, including the unsubscribe link. A new export updates the same email only while that email is unpublished, never sent and not open in the editor. It works with Mautic 5.2 and 7.2.',
    'makers' => [
        ['name' => 'Metricool', 'github' => 'metricool'],
        ['name' => 'Manuel Camargo', 'github' => 'SirLouen'],
    ],
    'shipped' => '2026-11-21',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/metricool/mautic-rge-studio-connector/releases/tag/v1.0.0',
    ],
    'source' => 'https://github.com/metricool/mautic-rge-studio-connector',
    'package' => 'metricool/mautic-rge-studio-connector',
    'licence' => 'GPL-3.0-or-later',
    'stack' => 'symfony',
    'devnull' => 'Shipped with PHP: RGE Studio Connector for Mautic. A Mautic plugin that turns each export from RGE Studio (formerly Beefree) into an unpublished Mautic email, so nothing is sent by the import alone. https://github.com/metricool/mautic-rge-studio-connector'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-28',
    'added' => '2026-12-28',
];
