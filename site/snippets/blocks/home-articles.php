<?php

/** @var \Kirby\Cms\App $kirby */

?>
<?php snippet('components/section-head', [
  'title' => t('articles.latest'),
  'url' => page('blog')->url(),
  'label' => t('articles.more')
]) ?>

<div class="border-y border-solid border-contrast-low dark:border-contrast-lower">
  <div class="px-lg md:px-gutter">
    <div class="overflow-hidden max-w-screen-lg">
      <?php snippet('components/article-grid', [
        'query' => $kirby->collection('articles')->paginate(4),
        'level' => 3
      ]) ?>
    </div>
  </div>
</div>
