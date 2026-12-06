<?php

return [
    'name' => 'Laravel FFmpeg 9.0',
    'sentence' => 'A new major version of Laravel FFmpeg, a complete rewrite with a reimagined API for video encoding, HLS and DASH streaming.',
    'details' => 'It no longer builds on PHP-FFMpeg. There are no more format objects: you name the encoder, and that is it. HLS gets its own builder, and DASH is new in this release. An ffmpeg:doctor command and an inspect() method come with it, and an export now lists every file it generated.',
    'makers' => [
        ['name' => 'Pascal Baljet', 'github' => 'pascalbaljet'],
    ],
    'shipped' => '2026-11-25',
    'proof' => [
        'kind' => 'release',
        'url' => 'https://github.com/protonemedia/laravel-ffmpeg/releases/tag/9.0.0',
    ],
    'source' => 'https://github.com/protonemedia/laravel-ffmpeg',
    'package' => 'pbmedia/laravel-ffmpeg',
    'licence' => 'MIT',
    'stack' => 'laravel',
    'devnull' => 'Shipped with PHP: Laravel FFmpeg 9.0. A new major version of Laravel FFmpeg, a complete rewrite with a reimagined API for video encoding, HLS and DASH streaming. https://github.com/protonemedia/laravel-ffmpeg'
        ."\n\n".'See more at https://phplives.dev',
    'checked' => '2026-12-06',
    'added' => '2026-12-06',
];
