<?php

declare(strict_types=1);

use Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature');

/**
 * A valid entry, as an entry file returns it. Pass changes to break one field.
 */
function validEntry(array $changes = []): array
{
    return array_replace([
        'name' => 'Pest 5',
        'sentence' => 'A testing framework for PHP, focused on simplicity.',
        'makers' => [
            ['name' => 'Nuno Maduro', 'github' => 'nunomaduro'],
        ],
        'shipped' => '2026-09-01',
        'proof' => [
            'kind' => 'release',
            'url' => 'https://github.com/pestphp/pest/releases/tag/v5.0.0',
        ],
        'source' => 'https://github.com/pestphp/pest',
        'stack' => 'php',
        'devnull' => 'Pest 5 shipped. https://phplives.dev',
        'checked' => '2026-10-16',
        'added' => '2026-10-16',
    ], $changes);
}

/**
 * Writes an entry file to a folder. The shipped date comes from the file name.
 */
function writeEntry(string $dir, string $file, array $changes = []): void
{
    preg_match('/^(\d{4}-\d{2}-\d{2})/', $file, $match);
    $entry = validEntry(['shipped' => $match[1] ?? '2026-09-01'] + $changes);

    file_put_contents("{$dir}/{$file}", '<?php return '.var_export($entry, true).';');
}

/**
 * A valid entry for the Built for PHP list, as an entry file in entries-for/ returns it.
 * It has a language in place of a stack.
 */
function validTool(array $changes = []): array
{
    $tool = validEntry([
        'name' => 'RoadRunner 3.0',
        'sentence' => 'A PHP application server and process manager, written in Go.',
        'makers' => [['name' => 'Spiral Scout']],
        'proof' => ['kind' => 'release', 'url' => 'https://github.com/roadrunner-server/roadrunner/releases/tag/v3.0.0'],
        'source' => 'https://github.com/roadrunner-server/roadrunner',
        'devnull' => 'Built for PHP: RoadRunner 3.0. https://phplives.dev/built-for-php/',
        'language' => 'go',
    ]);
    unset($tool['stack']);

    return array_replace($tool, $changes);
}

/**
 * Writes a Built for PHP entry file to a folder. The shipped date comes from the file name.
 */
function writeTool(string $dir, string $file, array $changes = []): void
{
    preg_match('/^(\d{4}-\d{2}-\d{2})/', $file, $match);
    $tool = validTool(['shipped' => $match[1] ?? '2026-09-01'] + $changes);

    file_put_contents("{$dir}/{$file}", '<?php return '.var_export($tool, true).';');
}
