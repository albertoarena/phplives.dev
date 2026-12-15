<?php

return [
    'name' => 'Laravel Kafka 3.0',
    'sentence' => 'A new major version of Laravel Kafka, the package to use Kafka producers and consumers in Laravel apps, with named connections and consumer classes.',
    'details' => 'Publishing is now async by default, a change from 2.x. An exception is thrown when Kafka rejects synchronous or dead letter queue messages. Dead letter queue headers now carry the original message and the failure context. Consumers can be identified, and their lifecycle is exposed through events.',
    'makers' => [
        ['name' => 'Mateus Junges', 'github' => 'mateusjunges'],
    ],
    'shipped' => '2026-12-11',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/laravel-kafka/php/releases/tag/v3.0.0',
    ],
    'source' => 'https://github.com/laravel-kafka/php',
    'package' => 'mateusjunges/laravel-kafka',
    'licence' => 'MIT',
    'docs' => 'https://laravelkafka.com',
    'stack' => 'laravel',
    'devnull' => 'Shipped with PHP: Laravel Kafka 3.0. A new major version of Laravel Kafka, the package to use Kafka producers and consumers in Laravel apps, with named connections and consumer classes. https://github.com/laravel-kafka/php'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-15',
    'added' => '2026-12-15',
];
