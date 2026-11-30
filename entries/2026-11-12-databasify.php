<?php

return [
    'name' => 'Databasify',
    'sentence' => 'A self-hostable app that runs managed PostgreSQL, MySQL, MariaDB, MongoDB, Valkey and Redis databases on servers you own.',
    'details' => 'It is an open-source alternative to DigitalOcean Managed Databases, Amazon RDS and Aiven. A database can be a single primary, or a cluster with standbys and automatic failover. It makes point-in-time backups to S3-compatible storage, and restores them.',
    'makers' => [
        ['name' => 'Databasify Labs', 'github' => 'databasifylabs'],
    ],
    'shipped' => '2026-11-12',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/databasifylabs/databasify/releases/tag/0.1.0',
    ],
    'source' => 'https://github.com/databasifylabs/databasify',
    'licence' => 'Apache-2.0',
    'docs' => 'https://docs.databasify.io',
    'stack' => 'laravel',
    'topics' => ['self-hosted', 'database'],
    'devnull' => 'Shipped with PHP: Databasify. A self-hostable app that runs managed PostgreSQL, MySQL, MariaDB, MongoDB, Valkey and Redis databases on servers you own. https://github.com/databasifylabs/databasify'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-11-30',
    'added' => '2026-11-30',
];
