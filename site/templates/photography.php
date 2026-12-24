<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \PhotographyPage $page */

$anchors = [];

foreach ($page->photosByYear() as $year => $photos) {
  $anchors[$photos->first()->id()] = $year;
}

// A heading starts the next column.
$columns = [];

foreach ($page->text()->toBlocks() as $block) {
  if (!$columns || $block->type() === 'heading') {
    $columns[] = [];
  }

  $columns[array_key_last($columns)][] = $block;
}

?>

<?php snippet('layouts/default', slots: true) ?>
<div class="pb-8xl">
  <div class="px-gutter pt-5xl pb-5xl md:pt-8xl">
    <h1 class="headline">
      <?= t('photography') ?>
    </h1>

    <?php if ($columns): ?>
      <div class="grid gap-xl mt-3xl md:grid-cols-2 md:gap-3xl lg:grid-cols-3">
        <?php foreach ($columns as $blocks): ?>
          <div class="prose text-sm md:max-lg:first:col-span-2">
            <?php foreach ($blocks as $block): ?>
              <?php /** @var \Kirby\Cms\Block $block */ ?>
              <?php if ($block->type() === 'heading'): ?>
                <h2 class="title not-prose mb-2 text-size-lg"><?= $block->text() ?></h2>
              <?php else: ?>
                <?= $block ?>
              <?php endif ?>
            <?php endforeach ?>
          </div>
        <?php endforeach ?>
      </div>
    <?php endif ?>
  </div>

  <nav
    class="sticky top-[calc(var(--un-header-height,3.2rem)_-_2px)] z-10 flex justify-between px-gutter bg-theme-background border-y border-solid border-contrast-low dark:border-contrast-lower"
    aria-label="<?= t('photography.years') ?>"
    data-year-bar
  >
    <?php foreach ($anchors as $year): ?>
      <a
        href="#<?= $year ?>"
        class="bar-link py-xs tabular-nums tracking-normal aria-[current]:bar-link-current"
        aria-label="<?= $year ?>"
      ><span class="max-md:hidden"><?= substr((string) $year, 0, 2) ?></span><span class="md:hidden">’</span><?= substr((string) $year, 2) ?></a>
    <?php endforeach ?>
  </nav>

  <?php snippet('components/masonry', [
    'query' => $page->photos(),
    'width' => 'clamp(25rem, 25vw, 30rem)',
    'anchors' => $anchors
  ]) ?>
</div>
<?php endsnippet() ?>
