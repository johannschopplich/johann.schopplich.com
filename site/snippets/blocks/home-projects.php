<?php

/** @var \Kirby\Cms\Block $block */

$projects = $block->projects()->toListedPages();

if ($projects->isEmpty()) {
  return;
}

?>
<div class="frame-box cross dot-edge pt-3xl pb-xl max-md:after:hidden">
  <?php snippet('components/section-head', [
    'title' => page('projects')->title()->escape(),
    'url' => page('projects')->url(),
    'label' => t('projects.all'),
    'isFramed' => true
  ]) ?>

  <?php snippet('components/project-grid', ['query' => $projects]) ?>
</div>
