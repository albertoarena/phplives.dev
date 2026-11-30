<?php
/**
 * The Built for PHP page: tools that run, build or check PHP code, written in another
 * language. The same parts as the main page, with no search, filters or views, and
 * no Signal Orange: no tool is the newest parcel.
 *
 * @var callable $e
 * @var \PhpLives\Site $site
 * @var list<\PhpLives\Entry> $entries The tools that shipped in the last 6 months, newest first.
 * @var list<\PhpLives\Entry> $featured The tools on full labels, the one added last first.
 * @var string $latestTitle
 * @var string $latestNote
 * @var list<\PhpLives\Bundle> $bundles Every other tool, by week and by month.
 * @var string $cutoff
 * @var string $languages The languages on the slip, such as "2 Go, 1 Rust".
 * @var string $weekScript The marker under This week, for phones.
 * @var string $today
 */
use PhpLives\Format;

$marksNewest = false;
$arrow = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>';
?>
  <div class="wrap">
    <section class="hero">
      <div>
        <h1>Built <span class="stuck stuck-word">for</span> PHP.</h1>
        <p class="lede">Tools that run, build or check PHP code, written in another language. Each one shipped in the last 6 months and links to its own source.</p>
        <div class="send">
          <a class="tag" href="https://github.com/albertoarena/phplives.dev/issues/new?template=suggest-a-project.yml"><svg class="gh" width="20" height="20" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M6.766 11.328c-2.063-.25-3.516-1.734-3.516-3.656 0-.781.281-1.625.75-2.188-.203-.515-.172-1.609.063-2.062.625-.078 1.468.25 1.968.703.594-.187 1.219-.281 1.985-.281.765 0 1.39.094 1.953.265.484-.437 1.344-.765 1.969-.687.218.422.25 1.515.046 2.047.5.593.766 1.39.766 2.203 0 1.922-1.453 3.375-3.547 3.64.531.344.89 1.094.89 1.954v1.625c0 .468.391.734.86.547C13.781 14.359 16 11.53 16 8.03 16 3.61 12.406 0 7.984 0 3.563 0 0 3.61 0 8.031a7.88 7.88 0 0 0 5.172 7.422c.422.156.828-.125.828-.547v-1.25c-.219.094-.5.156-.75.156-1.031 0-1.64-.562-2.078-1.609-.172-.422-.36-.672-.719-.719-.187-.015-.25-.093-.25-.187 0-.188.313-.328.625-.328.453 0 .844.281 1.25.86.313.452.64.655 1.031.655s.641-.14 1-.5c.266-.265.47-.5.657-.656"/></svg>Suggest a tool</a>
          <a class="alt" href="https://github.com/albertoarena/phplives.dev/blob/main/CONTRIBUTING.md#built-for-php">or read the rules</a>
        </div>
        <p class="send-note">Built with PHP? It goes on <a href="/">the manifest</a>.</p>
      </div>
      <aside class="slip" aria-label="Built for PHP summary">
        <div class="slip-head">
          <h2>Built for PHP</h2>
          <span class="mono"><?= $e($today) ?></span>
        </div>
        <dl>
          <div><dt>Parcels</dt><dd class="mono"><?= count($entries) ?></dd></div>
          <div><dt>Shipped since</dt><dd class="mono"><?= $e($cutoff) ?></dd></div>
<?php if ($entries): ?>
          <div><dt>Last shipped</dt><dd class="mono"><time datetime="<?= $entries[0]->shipped->format('Y-m-d') ?>"><?= $e(Format::date($entries[0]->shipped)) ?></time></dd></div>
          <div class="slip-stacks"><dt>Written in</dt><dd><?= $e($languages) ?></dd></div>
<?php endif ?>
          <div class="slip-archive"><dt>Built with PHP</dt><dd><a href="/">Back to the manifest<?= $arrow ?></a></dd></div>
        </dl>
        <p class="slip-foot">Each date comes from the project's own source.</p>
      </aside>
    </section>

    <section id="manifest" aria-labelledby="manifest-title">
      <div class="sec-head">
        <div>
          <h2 id="manifest-title">Shipped since <?= $e($cutoff) ?></h2>
          <p>Newest first. The code on each label is the language the tool is written in.</p>
        </div>
      </div>
<?php if ($entries): ?>
      <div class="bundles">
        <section class="bundle-new" id="this-week" aria-labelledby="this-week-title">
          <div class="bundle-head">
            <h3 id="this-week-title"><?= $e($latestTitle) ?></h3>
            <p class="bundle-note"><?= $e($latestNote) ?></p>
          </div>
          <div class="grid" data-week-row>
<?php $heading = 'h4'; foreach ($featured as $i => $entry) {
    require __DIR__.'/entry.php';
} ?>
          </div>
          <p class="week-pos mono" data-week-pos aria-hidden="true" hidden><span data-week-n></span><span class="dots" data-week-dots></span><span data-week-hint>Swipe for more</span></p>
        </section>
<?php foreach ($bundles as $b => $bundle): $n = count($bundle->entries); ?>
<?php if ($bundle->kind === 'week' && ($bundles[$b - 1] ?? null)?->kind !== 'week'): ?>
        <div class="weeks">
<?php endif ?>
        <section class="bundle bundle-<?= $e($bundle->kind) ?><?= $bundle->kind === 'week' ? ' span-'.min($n, 4) : '' ?>" id="<?= $e($bundle->id) ?>" aria-labelledby="<?= $e($bundle->id) ?>-title">
          <div class="bundle-head">
            <h3 id="<?= $e($bundle->id) ?>-title"><?= $e($bundle->title) ?></h3>
            <span class="bundle-count mono"><?= $n ?> <?= $n === 1 ? 'parcel' : 'parcels' ?></span>
          </div>
          <div class="stubs">
<?php foreach ($bundle->entries as $j => $entry) {
    require __DIR__.'/stub.php';
} ?>
          </div>
        </section>
<?php if ($bundle->kind === 'week' && ($bundles[$b + 1] ?? null)?->kind !== 'week'): ?>
        </div>
<?php endif ?>
<?php endforeach ?>
      </div>
<?php else: ?>
      <p class="empty">No tool has shipped in the last 6 months yet.</p>
<?php endif ?>
    </section>
  </div>
  <script><?= $weekScript ?></script>
