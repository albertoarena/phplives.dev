<?php

return [
    'name' => 'Mautic Housekeeping',
    'sentence' => 'A Mautic plugin that deletes old rows from the largest Mautic tables, so the database stays small.',
    'details' => 'It started from the Housekeeping bundle 7.0.4 by Leuchtfeuer. Metricool added batches that commit on their own, a limit on the number of rows, and an archive that copies each deleted or changed row first. It can also delete contacts that were never identified and never active, and IP addresses that no other table uses.',
    'makers' => [
        ['name' => 'Metricool', 'github' => 'metricool'],
    ],
    'shipped' => '2026-11-29',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/metricool/mautic-housekeeping-bundle/releases/tag/v1.0.0',
    ],
    'source' => 'https://github.com/metricool/mautic-housekeeping-bundle',
    'package' => 'metricool/mautic-housekeeping-bundle',
    'licence' => 'GPL-3.0-or-later',
    'stack' => 'symfony',
    'topics' => ['database'],
    'devnull' => 'Shipped with PHP: Mautic Housekeeping. A Mautic plugin that deletes old rows from the largest Mautic tables, so the database stays small. https://github.com/metricool/mautic-housekeeping-bundle'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-15',
    'added' => '2026-12-15',
];
