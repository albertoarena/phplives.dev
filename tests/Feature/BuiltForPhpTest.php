<?php

declare(strict_types=1);

use Dom\HTMLDocument;
use PhpLives\Entries;
use PhpLives\Site;

beforeEach(function () {
    $this->dir = sys_get_temp_dir().'/phplives-bfp-'.bin2hex(random_bytes(4));
    $this->tools = $this->dir.'-for';
    mkdir($this->dir);
    mkdir($this->tools);
    $this->today = new DateTimeImmutable('2026-10-20');
    writeEntry($this->dir, '2026-09-01-pest-5.php');
});

afterEach(function () {
    foreach ([$this->dir, $this->tools] as $dir) {
        array_map(unlink(...), glob($dir.'/*'));
        rmdir($dir);
    }
});

/** Writes $n tools, one a week from 01/09/2026, in the languages given in turn. */
function writeTools(object $test, int $n, array $languages = ['go']): void
{
    for ($i = 0; $i < $n; $i++) {
        $day = (new DateTimeImmutable('2026-09-01'))->modify('+'.($i * 7).' days')->format('Y-m-d');
        writeTool($test->tools, "{$day}-tool-{$i}.php", [
            'name' => "Tool {$i}",
            'language' => $languages[$i % count($languages)],
            'added' => '2026-10-'.str_pad((string) (10 + $i), 2, '0', STR_PAD_LEFT),
        ]);
    }
}

function bfpSite(object $test, bool $withTools = true): Site
{
    return new Site(
        Entries::load($test->dir, $test->today),
        $test->today,
        shareCards: false,
        qrPng: false,
        tools: $withTools ? Entries::load($test->tools, $test->today, tools: true) : null,
    );
}

function bfpDoc(string $html): HTMLDocument
{
    return HTMLDocument::createFromString($html, LIBXML_NOERROR);
}

function bfpTexts(HTMLDocument $doc, string $selector): array
{
    return array_map(
        fn ($node) => trim(preg_replace('/\s+/', ' ', $node->textContent)),
        iterator_to_array($doc->querySelectorAll($selector)),
    );
}

function bfpHrefs(HTMLDocument $doc, string $selector): array
{
    return array_map(fn ($node) => $node->getAttribute('href'), iterator_to_array($doc->querySelectorAll($selector)));
}

it('leaves the site exactly as it is with fewer than 5 tools', function (int $n) {
    writeTools($this, $n);

    expect(bfpSite($this)->files())->toBe(bfpSite($this, withTools: false)->files())
        ->and(bfpSite($this)->hasToolsPage())->toBeFalse();
})->with([0, 1, 4]);

it('builds the page, the tool pages, the copies and the feed with 5 tools', function () {
    writeTools($this, 5);
    $files = bfpSite($this)->files();

    expect(bfpSite($this)->hasToolsPage())->toBeTrue()
        ->and($files)->toHaveKeys([
            'built-for-php/index.html',
            'built-for-php/tool-0/index.html',
            'built-for-php/tool-4/index.html',
            'built-for-php/tool-0.md',
            'built-for-php/tool-0/qr.svg',
            'built-for-php/feed.xml',
        ])
        ->and(array_keys($files))->not->toContain('entries/tool-0/index.html');
});

it('opens the page with the sticker on "for", the lede and the send row', function () {
    writeTools($this, 5);
    $doc = bfpDoc(bfpSite($this)->pages()['built-for-php/index.html']);

    expect(bfpTexts($doc, 'h1'))->toBe(['Built for PHP.'])
        ->and(bfpTexts($doc, 'h1 .stuck'))->toBe(['for'])
        ->and($doc->querySelector('title')->textContent)->toBe('Built for PHP | phplives.dev')
        ->and(bfpTexts($doc, '.hero .lede'))->toBe(['Tools written in other languages that run, build or check PHP code. Each one shipped in the last 6 months and links to its own source.'])
        ->and(bfpTexts($doc, '.hero .send a'))->toBe(['Suggest a tool', 'or read the rules'])
        ->and(bfpHrefs($doc, '.hero .send a'))->toBe([
            'https://github.com/albertoarena/phplives.dev/issues/new?template=suggest-a-project.yml',
            'https://github.com/albertoarena/phplives.dev/blob/main/CONTRIBUTING.md#built-for-php',
        ])
        ->and(bfpTexts($doc, '.hero .send-note'))->toBe(['Built with PHP? It goes on the manifest.'])
        ->and(bfpHrefs($doc, '.hero .send-note a'))->toBe(['/']);
});

it('sums up the tools on the slip', function () {
    writeTools($this, 5, ['rust', 'go', 'typescript', 'go', 'javascript']);
    $doc = bfpDoc(bfpSite($this)->pages()['built-for-php/index.html']);

    expect(bfpTexts($doc, '.slip-head'))->toBe(['Built for PHP 20/10/2026'])
        ->and(bfpTexts($doc, '.slip dt'))->toBe(['Parcels', 'Shipped since', 'Last shipped', 'Written in', 'Built with PHP'])
        ->and(bfpTexts($doc, '.slip dd'))->toBe(['5', '20/04/2026', '29/09/2026', '2 Go, 1 JavaScript, 1 Rust, 1 TypeScript', 'Back to the manifest'])
        ->and(bfpHrefs($doc, '.slip .slip-archive a'))->toBe(['/'])
        ->and(bfpTexts($doc, '.slip-foot'))->toBe(["Each date comes from the project's own source."]);
});

it('lists the tools as labels and stubs, with their language and no orange', function () {
    writeTools($this, 5, ['rust']);
    $doc = bfpDoc(bfpSite($this)->pages()['built-for-php/index.html']);

    expect(bfpTexts($doc, '#manifest-title'))->toBe(['Shipped since 20/04/2026'])
        ->and(bfpTexts($doc, '.sec-head p'))->toBe(['Newest first. The code on each label is the language the tool is written in.'])
        ->and(bfpTexts($doc, '.bundle-new .lab h4'))->toBe(['Tool 4', 'Tool 3', 'Tool 2'])
        ->and(bfpTexts($doc, '.stub h4'))->toBe(['Tool 1', 'Tool 0'])
        ->and($doc->querySelector('.lab .route')->getAttribute('aria-label'))->toBe('Written in: Rust')
        ->and(bfpTexts($doc, '.lab .route b'))->toContain('RS')
        ->and($doc->querySelectorAll('.newest, .new-tag, .lab-new')->length)->toBe(0)
        ->and(bfpHrefs($doc, '.stub-more'))->toBe(['/built-for-php/tool-1/', '/built-for-php/tool-0/'])
        ->and($doc->querySelector('[data-tools], .search, [data-view="list"], [data-view="map"], #devnull'))->toBeNull();
});

it('leaves tools older than 6 months off the page, and keeps their own pages', function () {
    writeTools($this, 5);
    writeTool($this->tools, '2026-03-02-old-tool.php', ['name' => 'Old tool', 'added' => '2026-03-03']);
    $pages = bfpSite($this)->pages();
    $doc = bfpDoc($pages['built-for-php/index.html']);

    expect(bfpTexts($doc, '.lab h4, .stub h4'))->not->toContain('Old tool')
        ->and(bfpTexts($doc, '.slip dd')[0])->toBe('5')
        ->and($pages)->toHaveKey('built-for-php/old-tool/index.html');
});

it('gives each tool its own page, among the tools only', function () {
    writeTools($this, 5, ['go', 'rust']);
    $doc = bfpDoc(bfpSite($this)->pages()['built-for-php/tool-2/index.html']);
    $meta = fn (string $selector) => $doc->querySelector($selector)->getAttribute('content');

    expect($doc->querySelector('title')->textContent)->toBe('Tool 2: built for PHP | phplives.dev')
        ->and($meta('meta[property="og:title"]'))->toBe('Tool 2: built for PHP')
        ->and($doc->querySelector('link[rel="canonical"]')->getAttribute('href'))->toBe('https://phplives.dev/built-for-php/tool-2/')
        ->and(bfpTexts($doc, '.back'))->toBe(['Back to Built for PHP'])
        ->and(bfpHrefs($doc, '.back a'))->toBe(['/built-for-php/'])
        ->and(bfpHrefs($doc, '.nav a[aria-current]'))->toBe(['/built-for-php/'])
        ->and(bfpHrefs($doc, '.nbr a'))->toBe(['/built-for-php/tool-1/', '/built-for-php/tool-3/'])
        ->and($doc->querySelector('.nstub-code')->getAttribute('aria-label'))->toBe('Written in: Rust')
        ->and(bfpTexts($doc, '.dk-facts div:has(dt) dt'))->toContain('Written in')
        ->and($doc->querySelector('[data-share]')->getAttribute('data-share-title'))->toBe('Tool 2: built for PHP')
        ->and($doc->querySelectorAll('.newest, .lab-new')->length)->toBe(0)
        ->and(bfpHrefs($doc, 'link[rel="alternate"][type="text/markdown"]'))->toBe(['/built-for-php/tool-2.md']);
});

it('numbers each tool among the tools', function () {
    writeTools($this, 5);
    $site = bfpSite($this);
    $doc = bfpDoc($site->pages()['built-for-php/tool-0/index.html']);

    expect(bfpTexts($doc, '.docket .sheet-head .mono'))->toBe(['2026090101']);
});

it('links to the page from the nav and from the main slip', function () {
    writeTools($this, 5);
    $pages = bfpSite($this)->pages();
    $main = bfpDoc($pages['index.html']);
    $page = bfpDoc($pages['built-for-php/index.html']);

    expect(bfpTexts($main, '.nav a'))->toBe(['Manifest', 'Archive', 'Built for PHP', 'Commit it on /dev/null'])
        ->and(bfpHrefs($page, '.nav a[aria-current]'))->toBe(['/built-for-php/'])
        ->and(bfpTexts($main, '.slip dt'))->toContain('Built for PHP')
        ->and(bfpTexts($main, '.slip-tools dd'))->toBe(['5 tools in other languages'])
        ->and(bfpHrefs($main, '.slip-tools a'))->toBe(['/built-for-php/']);
});

it('says "1 tool in another language" for one current tool', function () {
    writeTools($this, 1);
    writeTool($this->tools, '2026-03-02-old-a.php', ['added' => '2026-03-03']);
    writeTool($this->tools, '2026-03-03-old-b.php', ['added' => '2026-03-03']);
    writeTool($this->tools, '2026-03-04-old-c.php', ['added' => '2026-03-04']);
    writeTool($this->tools, '2026-03-05-old-d.php', ['added' => '2026-03-05']);

    expect(bfpTexts(bfpDoc(bfpSite($this)->pages()['index.html']), '.slip-tools dd'))->toBe(['1 tool in another language']);
});

it('adds the page to the sitemap, llms.txt, the feeds page and the headers', function () {
    writeTools($this, 5);
    $files = bfpSite($this)->files();
    $feeds = bfpDoc($files['feeds/index.html']);

    expect($files['sitemap.xml'])->toContain('<loc>https://phplives.dev/built-for-php/</loc>')
        ->toContain('<loc>https://phplives.dev/built-for-php/tool-0/</loc>')
        ->and($files['llms.txt'])->toContain("## Built for PHP\n")
        ->toContain('[Tool 0](https://phplives.dev/built-for-php/tool-0.md)')
        ->and(bfpHrefs($feeds, '.fd-name a'))->toContain('https://phplives.dev/built-for-php/feed.xml')
        ->and($files['_headers'])->toContain("/built-for-php/feed.xml\n  Content-Type: application/atom+xml; charset=utf-8\n");
});

it('gives the page its own feed, and keeps the tools out of the other feeds', function () {
    writeTools($this, 5);
    $files = bfpSite($this)->files();
    $page = bfpDoc($files['built-for-php/index.html']);
    $feed = simplexml_load_string($files['built-for-php/feed.xml']);

    expect((string) $feed->title)->toBe('phplives.dev: Built for PHP')
        ->and((string) $feed->id)->toBe('tag:phplives.dev,2026:feed/built-for-php')
        ->and((string) $feed->entry[0]->title)->toBe('Tool 4')
        ->and((string) $feed->entry[0]->id)->toBe('tag:phplives.dev,2026:built-for-php/tool-4')
        ->and((string) $feed->entry[0]->summary)->toContain('Written in: Go.')
        ->and(count($feed->entry))->toBe(5)
        ->and($files['feed.xml'])->not->toContain('Tool 0')
        ->and($files['feed/php.xml'])->not->toContain('Tool 0')
        ->and(bfpHrefs($page, 'link[rel="alternate"][type="application/atom+xml"]'))->toContain('/built-for-php/feed.xml');
});

it('writes the language in the Markdown copy of a tool', function () {
    writeTools($this, 5, ['rust']);

    expect(bfpSite($this)->files()['built-for-php/tool-0.md'])->toContain("- Written in: Rust\n")
        ->not->toContain('- Stack:');
});

it('shares a tool page with its own card, or with the site card when cards are off', function () {
    writeTools($this, 5);
    $tools = Entries::load($this->tools, $this->today, tools: true);
    $entries = Entries::load($this->dir, $this->today);
    $image = fn (bool $cards) => bfpDoc((new Site($entries, $this->today, shareCards: $cards, qrPng: false, tools: $tools))->pages()['built-for-php/tool-0/index.html'])
        ->querySelector('meta[property="og:image"]')->getAttribute('content');

    expect($image(true))->toStartWith('https://phplives.dev/built-for-php/tool-0/card.png?v=')
        ->and($image(false))->toBe('https://phplives.dev/share.png?v=3');
});

it('puts the 3 tools that shipped last on full labels, under "Newest", with no note', function () {
    // Tool 0 shipped first but was added last: it stays a stub.
    writeTools($this, 5);
    writeTool($this->tools, '2026-09-01-tool-0.php', ['name' => 'Tool 0', 'added' => '2026-10-19']);
    $doc = bfpDoc(bfpSite($this)->pages()['built-for-php/index.html']);

    expect(bfpTexts($doc, '.bundle-new .lab h4'))->toBe(['Tool 4', 'Tool 3', 'Tool 2'])
        ->and(bfpTexts($doc, '#this-week-title'))->toBe(['Newest'])
        ->and($doc->querySelector('.bundle-new .bundle-note'))->toBeNull()
        ->and(bfpTexts($doc, '.stub h4'))->toBe(['Tool 1', 'Tool 0']);
});

it('gives the page its own link card, from the languages of its tools', function () {
    writeTools($this, 5, ['rust', 'go', 'typescript', 'go', 'javascript']);
    $tools = Entries::load($this->tools, $this->today, tools: true);
    $entries = Entries::load($this->dir, $this->today);
    $doc = fn (bool $cards) => bfpDoc((new Site($entries, $this->today, shareCards: $cards, qrPng: false, tools: $tools))->pages()['built-for-php/index.html']);
    $meta = fn (HTMLDocument $d, string $selector) => $d->querySelector($selector)->getAttribute('content');
    $on = $doc(true);

    expect($meta($on, 'meta[property="og:title"]'))->toBe('Built for PHP | phplives.dev')
        ->and($meta($on, 'meta[property="og:description"]'))->toBe('Tools written in Go, JavaScript, Rust and TypeScript that run, build or check PHP code.')
        ->and($meta($on, 'meta[property="og:image"]'))->toStartWith('https://phplives.dev/built-for-php/card.png?v=')
        ->and($meta($on, 'meta[property="og:image:alt"]'))->toBe('Label for Built for PHP: tools written in Go, JavaScript, Rust and TypeScript. phplives.dev')
        ->and($meta($doc(false), 'meta[property="og:image"]'))->toBe('https://phplives.dev/share.png?v=3');
});
