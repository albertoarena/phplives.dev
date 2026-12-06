<?php

return [
    'name' => 'Yii2 Queue 3.0',
    'sentence' => 'A new major version of Yii2 Queue, the Yii extension for running tasks asynchronously via queues, now with strict typing.',
    'details' => 'It supports queues on DB, Redis, RabbitMQ, Beanstalk and Gearman. Version 3.0 adds static analysis with PHPStan at level 8. It removes deprecated interfaces and classes, and the deprecated amqp driver. The Beanstalk driver now retries a failed job after the rest of its TTR, instead of at once.',
    'makers' => [
        ['name' => 'Yii Software', 'github' => 'yiisoft'],
    ],
    'shipped' => '2026-11-24',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/yiisoft/yii2-queue/releases/tag/3.0.0',
    ],
    'source' => 'https://github.com/yiisoft/yii2-queue',
    'package' => 'yiisoft/yii2-queue',
    'licence' => 'BSD-3-Clause',
    'docs' => 'https://github.com/yiisoft/yii2-queue/tree/master/docs/guide',
    'stack' => 'php',
    'devnull' => 'Shipped with PHP: Yii2 Queue 3.0. A new major version of Yii2 Queue, the Yii extension for running tasks asynchronously via queues, now with strict typing. https://github.com/yiisoft/yii2-queue'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-06',
    'added' => '2026-12-06',
];
