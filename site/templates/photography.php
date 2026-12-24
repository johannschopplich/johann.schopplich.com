<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \PhotographyPage $page */

$anchors = [];

foreach ($page->photosByYear() as $year => $photos) {
  $anchors[$photos->first()->id()] = $year;
}

?>

<?php snippet('layouts/default', slots: true) ?>
<div class="pb-8xl">
  <div class="px-gutter pt-5xl pb-5xl md:pt-8xl">
    <h1 class="headline">
      <?= t('photography') ?>
    </h1>
  </div>

  <nav
    class="sticky top-[calc(var(--un-header-height,3.2rem)_-_1px)] z-10 flex justify-between px-gutter bg-theme-background border-y border-solid border-contrast-low dark:border-contrast-lower"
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
