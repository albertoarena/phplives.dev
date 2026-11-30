<?php

declare(strict_types=1);

use PhpLives\QrCode;
use PhpLives\ShareCard;
use Tests\FakeDevNull;

beforeEach(function () {
    $this->tmp = sys_get_temp_dir().'/phplives-build-'.bin2hex(random_bytes(4));
    mkdir($this->tmp.'/entries', 0777, true);
});

afterEach(function () {
    exec('rm -rf '.escapeshellarg($this->tmp));
});

function build(string $tmp, ?string $devnull = null, array $options = []): array
{
    $command = implode(' ', array_map(escapeshellarg(...), [
        PHP_BINARY, dirname(__DIR__, 2).'/bin/build',
        "--entries={$tmp}/entries", "--out={$tmp}/dist", '--today=2026-10-16',
        '--devnull='.($devnull ?? FakeDevNull::deadUrl()),
        ...$options,
    ]));
    exec($command.' 2>&1', $output, $status);

    return [$status, implode("\n", $output)];
}

it('takes the icon, the share card and the badge from the art folder', function () {
    $art = dirname(__DIR__, 2).'/art';
    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php');

    build($this->tmp);

    expect(file_get_contents($this->tmp.'/dist/favicon.svg'))->toBe(file_get_contents($art.'/favicon.svg'))
        ->and(file_get_contents($this->tmp.'/dist/share.png'))->toBe(file_get_contents($art.'/share-card.png'))
        ->and($this->tmp.'/dist/badge.svg')->toBeFile()
        ->and(file_get_contents($this->tmp.'/dist/badge.svg'))->toBe(file_get_contents($art.'/badge.svg'))
        ->and($art.'/share-card.html')->toBeFile()
        ->and(dirname(__DIR__, 2).'/assets/favicon.svg')->not->toBeFile()
        ->and(dirname(__DIR__, 2).'/assets/share')->not->toBeDirectory();
});

it('writes the site into the output folder', function () {
    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php');

    [$status, $output] = build($this->tmp);

    expect($status)->toBe(0)
        ->and($output)->toContain('Built 7 pages from 1 entry')
        ->and($this->tmp.'/dist/index.html')->toBeFile()
        ->and($this->tmp.'/dist/entries/pest-5/index.html')->toBeFile()
        ->and($this->tmp.'/dist/archive/index.html')->toBeFile()
        ->and($this->tmp.'/dist/privacy/index.html')->toBeFile()
        ->and($this->tmp.'/dist/credits/index.html')->toBeFile()
        ->and($this->tmp.'/dist/feeds/index.html')->toBeFile()
        ->and($this->tmp.'/dist/site.css')->toBeFile()
        ->and($this->tmp.'/dist/favicon.svg')->toBeFile()
        ->and($this->tmp.'/dist/404.html')->toBeFile()
        ->and($this->tmp.'/dist/share.png')->toBeFile()
        ->and(getimagesize($this->tmp.'/dist/share.png'))->toMatchArray([0 => 1200, 1 => 630])
        ->and($this->tmp.'/dist/img/devnull-wallpaper-log-1280.webp')->toBeFile()
        ->and(getimagesize($this->tmp.'/dist/img/devnull-wallpaper-log-1920.webp'))->toMatchArray([0 => 1920, 1 => 1080])
        ->and($this->tmp.'/dist/fonts/archivo-latin.woff2')->toBeFile()
        ->and($this->tmp.'/dist/fonts/jetbrains-mono-latin.woff2')->toBeFile()
        ->and($this->tmp.'/dist/fonts/OFL-Archivo.txt')->toBeFile()
        ->and($this->tmp.'/dist/fonts/OFL-JetBrainsMono.txt')->toBeFile()
        ->and(file_get_contents($this->tmp.'/dist/index.html'))->toContain('Pest 5');
});

it('writes the files that help people and tools find the site', function () {
    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php');

    [$status] = build($this->tmp);

    foreach (['robots.txt', 'sitemap.xml', 'llms.txt', 'feed.xml', 'feed/php.xml', 'entries/pest-5.md', '_headers'] as $file) {
        expect($this->tmp."/dist/{$file}")->toBeFile();
    }

    expect($status)->toBe(0)
        ->and(file_get_contents($this->tmp.'/dist/entries/pest-5.md'))->toStartWith('# Pest 5');
});

it('fails and lists the problems when an entry is not valid', function () {
    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php', ['stack' => 'drupal']);

    [$status, $output] = build($this->tmp);

    expect($status)->toBe(1)
        ->and($output)->toContain('2026-09-01-pest-5.php: Unknown stack: drupal.')
        ->and($this->tmp.'/dist')->not->toBeDirectory();
});

it('builds the real entries', function () {
    exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg(dirname(__DIR__, 2).'/bin/build')
        .' --out='.escapeshellarg($this->tmp.'/dist')
        .' --devnull='.escapeshellarg(FakeDevNull::deadUrl()).' 2>&1', $output, $status);

    expect($status)->toBe(0)->and($this->tmp.'/dist/index.html')->toBeFile();
});

it('links makers and shows posts from /dev/null', function () {
    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php', ['makers' => [
        ['name' => 'Nuno Maduro', 'github' => 'nunomaduro'],
        ['name' => 'Brent Roose', 'github' => 'brendt'],
    ]]);

    [$status, $output] = build($this->tmp, FakeDevNull::url());
    $html = file_get_contents($this->tmp.'/dist/index.html');

    expect($status)->toBe(0)
        ->and($output)->toContain('/dev/null: 1 of 2 makers have a profile. 1 post links to phplives.dev.')
        ->and($html)->toContain('href="https://dev-null.sh/@nunomaduro"')
        ->and($html)->not->toContain('href="https://dev-null.sh/@brendt"')
        ->and($html)->toContain('https://dev-null.sh/@albertoarena/commits/c2');
});

it('still builds when /dev/null is down', function () {
    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php');

    [$status, $output] = build($this->tmp);
    $html = file_get_contents($this->tmp.'/dist/index.html');

    expect($status)->toBe(0)
        ->and($output)->toContain('/dev/null did not answer. The site was built without /dev/null links and posts.')
        ->and($html)->toContain('Pest 5')
        ->and($html)->not->toContain('class="strip"');
});

it('draws a share card for each entry, current and archived', function () {
    if (! ShareCard::available()) {
        $this->markTestSkipped('GD with FreeType is not installed.');
    }

    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php');
    writeEntry($this->tmp.'/entries', '2026-03-01-old.php', ['name' => 'Old']);

    [$status, $output] = build($this->tmp);

    expect($status)->toBe(0)
        ->and($output)->toContain('Drew 2 share cards.')
        ->and(getimagesize($this->tmp.'/dist/entries/pest-5/card.png'))->toMatchArray([0 => 1200, 1 => 630, 'mime' => 'image/png'])
        ->and(getimagesize($this->tmp.'/dist/entries/old/card.png'))->toMatchArray([0 => 1200, 1 => 630])
        ->and(file_get_contents($this->tmp.'/dist/entries/pest-5/index.html'))->toContain('https://phplives.dev/entries/pest-5/card.png?v=');
});

it('writes the PNG file of the QR code for each entry, current and archived', function () {
    if (! QrCode::pngAvailable()) {
        $this->markTestSkipped('GD with PNG support is not installed.');
    }

    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php');
    writeEntry($this->tmp.'/entries', '2026-03-01-old.php', ['name' => 'Old']);

    [$status] = build($this->tmp, options: ['--no-cards']);

    expect($status)->toBe(0)
        ->and(getimagesize($this->tmp.'/dist/entries/pest-5/qr.png'))->toMatchArray(['mime' => 'image/png'])
        ->and($this->tmp.'/dist/entries/old/qr.png')->toBeFile()
        ->and($this->tmp.'/dist/entries/pest-5/qr.svg')->toBeFile();
});

it('falls back to the site card when the cards are not drawn', function () {
    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php');

    [$status, $output] = build($this->tmp, options: ['--no-cards']);

    expect($status)->toBe(0)
        ->and($output)->toContain('No share cards: --no-cards was set. Entry pages use the site card.')
        ->and($this->tmp.'/dist/entries/pest-5/card.png')->not->toBeFile()
        ->and(file_get_contents($this->tmp.'/dist/entries/pest-5/index.html'))->toContain('content="https://phplives.dev/share.png?v=3"');
});

it('keeps the card fonts out of the site', function () {
    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php');

    [$status, $output] = build($this->tmp, options: ['--no-cards']);

    expect($status)->toBe(0)
        ->and($output)->not->toContain('Warning')
        ->and($this->tmp.'/dist/fonts/card')->not->toBeDirectory()
        ->and(glob($this->tmp.'/dist/fonts/*.ttf'))->toBe([]);
});

it('builds the Built for PHP page from the entries-for folder next to the entries', function () {
    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php', ['makers' => [['name' => 'Brent Roose', 'github' => 'brendt']]]);
    mkdir($this->tmp.'/entries-for');

    foreach (['01', '02', '03', '04', '05'] as $day) {
        writeTool($this->tmp.'/entries-for', "2026-09-{$day}-tool-{$day}.php", ['makers' => [['name' => 'Nuno Maduro', 'github' => 'nunomaduro']]]);
    }

    [$status, $output] = build($this->tmp, FakeDevNull::url());

    expect($status)->toBe(0)
        ->and($output)->toContain('Built for PHP: 5 tools. The page is on.')
        ->and($output)->toContain('/dev/null: 1 of 2 makers have a profile.')
        ->and($this->tmp.'/dist/built-for-php/index.html')->toBeFile()
        ->and($this->tmp.'/dist/built-for-php/tool-01/index.html')->toBeFile()
        ->and(! ShareCard::available() || is_file($this->tmp.'/dist/built-for-php/card.png'))->toBeTrue()
        ->and(file_get_contents($this->tmp.'/dist/built-for-php/tool-01/index.html'))->toContain('href="https://dev-null.sh/@nunomaduro"');
});

it('takes the tools from --entries-for, and keeps the page off below 5', function () {
    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php');
    mkdir($this->tmp.'/tools');
    writeTool($this->tmp.'/tools', '2026-09-01-tool.php');

    [$status, $output] = build($this->tmp, options: ["--entries-for={$this->tmp}/tools"]);

    expect($status)->toBe(0)
        ->and($output)->toContain('Built for PHP: 1 tool. The page needs 5, so it is off.')
        ->and($this->tmp.'/dist/built-for-php')->not->toBeDirectory();
});

it('fails and lists the problems when a tool is not valid', function () {
    writeEntry($this->tmp.'/entries', '2026-09-01-pest-5.php');
    mkdir($this->tmp.'/entries-for');
    writeTool($this->tmp.'/entries-for', '2026-09-01-tool.php', ['stack' => 'php']);

    [$status, $output] = build($this->tmp);

    expect($status)->toBe(1)->and($output)->toContain('Unknown field: stack.');
});
