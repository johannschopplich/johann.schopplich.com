<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */

$rowsByYear = [];

foreach ($kirby->collection('articles') as $article) {
  $rowsByYear[$article->published()->toDate('Y')][] = [
    'title' => $article->title()->escape(),
    'url' => $article->url(),
    'text' => $article->description(),
    'image' => $article->thumbnail()->toFile()
  ];
}

?>

<?php snippet('layouts/default', slots: true) ?>
<div class="pt-5xl pb-8xl md:pt-8xl">
  <div class="px-gutter pb-6xl">
    <h1 class="headline" aria-label="<?= t('articles.allBy') ?> Johann">
      <?= t('articles.allBy') ?>
      <?php snippet('components/year-jump', ['years' => array_keys($rowsByYear)]) ?>
    </h1>
  </div>

  <?php snippet('components/year-list', ['rowsByYear' => $rowsByYear]) ?>
</div>
<?php endsnippet() ?>
