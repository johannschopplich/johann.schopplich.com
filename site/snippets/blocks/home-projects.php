<?php

/** @var \Kirby\Cms\Block $block */

$projects = $block->projects()->toListedPages();

if ($projects->isEmpty()) {
  return;
}

?>
<?php snippet('components/section-head', [
  'title' => page('projects')->title()->escape(),
  'url' => page('projects')->url(),
  'label' => t('projects.all'),
  'class' => 'mb-lg'
]) ?>

<div class="px-gutter">
  <?php snippet('components/project-grid', ['query' => $projects]) ?>
</div>
