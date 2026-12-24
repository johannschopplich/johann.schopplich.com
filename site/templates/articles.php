<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */

$articlesByYear = [];

foreach ($kirby->collection('articles') as $article) {
  $articlesByYear[$article->published()->toDate('Y')][] = $article;
}

?>

<?php snippet('layouts/default', slots: true) ?>
<div class="pt-5xl pb-8xl md:pt-8xl">
  <div class="px-gutter pb-8xl">
    <h1 class="headline" aria-label="<?= t('articles.allBy') ?> Johann">
      <?= t('articles.allBy') ?>
      <?php snippet('components/year-jump', ['years' => array_keys($articlesByYear)]) ?>
    </h1>
  </div>

  <div class="px-gutter">
    <?php foreach ($articlesByYear as $year => $articles): ?>
      <section
        id="<?= $year ?>"
        class="scroll-mt-[var(--un-header-height,3.2rem)] border-t border-solid border-contrast-low dark:border-contrast-lower last:border-b lg:grid lg:grid-cols-[12rem_minmax(0,1fr)]"
      >
        <div class="pt-lg">
          <h2 class="title pb-lg text-3xl/none tabular-nums lg:sticky lg:top-[calc(var(--un-header-height,3.2rem)_+_var(--spacing-lg))]">
            <?= $year ?>
          </h2>
        </div>

        <div class="lg:border-l lg:border-solid lg:border-contrast-low lg:dark:border-contrast-lower">
          <?php foreach ($articles as $article): ?>
            <?php snippet('components/article-row', ['article' => $article]) ?>
          <?php endforeach ?>
        </div>
      </section>
    <?php endforeach ?>
  </div>
</div>
<?php endsnippet() ?>
