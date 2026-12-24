<?php

/** @var \Kirby\Cms\Block $block */

$projects = $block->projects()->toListedPages();

if ($projects->isEmpty()) {
  return;
}

?>
<div class="frame-box cross dot-edge pt-3xl pb-xl">
  <?php snippet('components/section-head', [
    'title' => t('projects.selected'),
    'url' => page('projects')->url(),
    'label' => t('project.allWorks'),
    'isFramed' => true
  ]) ?>

  <?php snippet('components/project-grid', ['query' => $projects, 'level' => 3]) ?>
</div>
