<?php

declare(strict_types=1);

use PhpLives\Entries;
use PhpLives\Entry;
use PhpLives\EntryValidator;
use PhpLives\Format;
use PhpLives\InvalidEntries;
use PhpLives\Markdown;
use PhpLives\Site;

function toolErrors(array $tool, string $file = '2026-09-01-roadrunner-3-0.php'): array
{
    return (new EntryValidator(new DateTimeImmutable('2026-10-16'), tools: true))->errors($tool, $file);
}

it('accepts a valid tool', function () {
    expect(toolErrors(validTool()))->toBe([]);
});

it('requires a language on a tool', function () {
    $tool = validTool();
    unset($tool['language']);

    expect(toolErrors($tool))->toContain('Missing field: language.');
});

it('rejects a stack on a tool', function () {
    expect(toolErrors(validTool(['stack' => 'php'])))->toContain('Unknown field: stack.');
});

it('rejects a language on a main entry', function () {
    expect((new EntryValidator(new DateTimeImmutable('2026-10-16')))->errors(validEntry(['language' => 'go']), '2026-09-01-pest-5.php'))->toContain('Unknown field: language.');
});

it('accepts every language code', function (string $language) {
    expect(toolErrors(validTool(['language' => $language])))->toBe([]);
})->with(['go', 'rust', 'javascript', 'typescript', 'c', 'cpp', 'zig']);

it('reports an unknown language', function () {
    expect(toolErrors(validTool(['language' => 'python'])))
        ->toContain('Unknown language: python. Use one of: go, rust, javascript, typescript, c, cpp, zig.');
});

it('keeps every other rule for a tool', function () {
    $errors = toolErrors(validTool([
        'name' => 'bun-php 1.0',
        'sentence' => "A tool \u{2014} for PHP.",
        'source' => 'http://example.com',
    ]));

    expect($errors)->toContain('Field sentence has an em dash.')
        ->toContain('Field source is not an HTTPS link.')
        ->and(implode("\n", $errors))->toContain('Field name reads as a version of a language or framework.');

    $tool = validTool();
    unset($tool['devnull']);
    expect(toolErrors($tool))->toContain('Missing field: devnull.');
});

it('loads tools with their language and no stack', function () {
    $dir = sys_get_temp_dir().'/phplives-tools-'.bin2hex(random_bytes(4));
    mkdir($dir);
    writeTool($dir, '2026-09-01-roadrunner-3-0.php');

    try {
        $tool = Entries::load($dir, new DateTimeImmutable('2026-10-16'), tools: true)->all()[0];
        expect($tool->language)->toBe('go')
            ->and($tool->stack)->toBeNull()
            ->and($tool->isTool())->toBeTrue();

        expect(fn () => Entries::load($dir, new DateTimeImmutable('2026-10-16')))->toThrow(InvalidEntries::class);
    } finally {
        array_map(unlink(...), glob("{$dir}/*"));
        rmdir($dir);
    }
});

it('gives a main entry a stack and no language', function () {
    $entry = Entry::fromArray('pest-5', validEntry());

    expect($entry->stack)->toBe('php')
        ->and($entry->language)->toBeNull()
        ->and($entry->isTool())->toBeFalse();
});

it('labels each language with its code, as a file extension', function (string $language, string $code, string $label) {
    expect(Format::languageCode($language))->toBe($code)
        ->and(Format::languageLabel($language))->toBe($label);
})->with([
    ['go', 'GO', 'Go'],
    ['rust', 'RS', 'Rust'],
    ['javascript', 'JS', 'JavaScript'],
    ['typescript', 'TS', 'TypeScript'],
    ['c', 'C', 'C'],
    ['cpp', 'CPP', 'C++'],
    ['zig', 'ZIG', 'Zig'],
]);

it('gives the route block of a tool its language, and of an entry its stack', function () {
    $tool = Entry::fromArray('roadrunner-3-0', validTool(['language' => 'rust']));
    $entry = Entry::fromArray('pest-5', validEntry(['stack' => 'laravel']));

    expect([Format::routeCode($tool), Format::routeLabel($tool), Format::routeCaption($tool)])->toBe(['RS', 'Rust', 'Written in'])
        ->and([Format::routeCode($entry), Format::routeLabel($entry), Format::routeCaption($entry)])->toBe(['LRV', 'Laravel', 'Stack']);
});

it('puts a tool page and its Markdown copy under /built-for-php/', function () {
    $tool = Entry::fromArray('roadrunner-3-0', validTool());
    $entry = Entry::fromArray('pest-5', validEntry());

    expect(Site::entryPath($tool))->toBe('/built-for-php/roadrunner-3-0/')
        ->and(Markdown::entryPath($tool))->toBe('/built-for-php/roadrunner-3-0.md')
        ->and(Site::entryPath($entry))->toBe('/entries/pest-5/')
        ->and(Markdown::entryPath($entry))->toBe('/entries/pest-5.md');
});
