<?php

return [
    'name' => 'auditor-bundle 8.0',
    'sentence' => 'A new major version of auditor-bundle, the Symfony bundle that keeps audit logs of Doctrine ORM entities and now shows them as histories people can read.',
    'details' => 'The viewer is rewritten around actions, and tells each one as a phrase. The history of a business object can include the entities attached to it, and a Twig component shows that history in your own pages. Audit entries can be exported as NDJSON, JSON or CSV. A new audit table format comes with it, and existing tables must be migrated.',
    'makers' => [
        ['name' => 'Damien Harper', 'github' => 'DamienHarper'],
    ],
    'shipped' => '2026-11-27',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/DamienHarper/auditor-bundle/releases/tag/8.0.0',
    ],
    'source' => 'https://github.com/DamienHarper/auditor-bundle',
    'package' => 'damienharper/auditor-bundle',
    'licence' => 'MIT',
    'docs' => 'https://damienharper.github.io/auditor-docs/auditor-bundle',
    'stack' => 'symfony',
    'topics' => ['database'],
    'devnull' => 'Shipped with PHP: auditor-bundle 8.0. A new major version of auditor-bundle, the Symfony bundle that keeps audit logs of Doctrine ORM entities and now shows them as histories people can read. https://github.com/DamienHarper/auditor-bundle'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-11-30',
    'added' => '2026-11-30',
];
