<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */
?>

<?php snippet('layouts/default', slots: true) ?>
<div class="pt-5xl pb-8xl md:pt-8xl">
  <div class="px-lg pb-5xl md:px-gutter">
    <h1 class="headline">
      <?= t('photography') ?>
    </h1>
  </div>

  <?php snippet('components/prose-blocks', [
      'blocks' => $page->text()->toBlocks(),
      'breakoutClass' => 'mb-8xl last:mb-0'
  ]) ?>
</div>
<?php endsnippet() ?>
