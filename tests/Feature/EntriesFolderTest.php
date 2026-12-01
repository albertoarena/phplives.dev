<?php

declare(strict_types=1);

use PhpLives\Entries;

it('has only valid entry files', function () {
    $entries = Entries::load(dirname(__DIR__, 2).'/entries', new DateTimeImmutable('today'));

    expect($entries->all())->not->toBeEmpty();
});

it('has only valid tool files, and enough of them for the Built for PHP page', function () {
    $tools = Entries::load(dirname(__DIR__, 2).'/entries-for', new DateTimeImmutable('today'), tools: true);

    expect(count($tools->all()))->toBeGreaterThanOrEqual(PhpLives\Site::MIN_TOOLS);
});
