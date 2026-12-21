<?php

/** @var \Kirby\Cms\Block $block */

$projects = $block->projects()->toListedPages();

if ($projects->isEmpty()) {
  return;
}

?>
<?php snippet('components/section-head', [
  'title' => t('projects.selected'),
  'url' => page('projects')->url(),
  'label' => t('project.allWorks')
]) ?>

<div class="border-y border-solid border-contrast-low dark:border-contrast-lower">
  <div class="px-lg md:px-gutter">
    <div class="overflow-hidden max-w-screen-lg">
      <?php snippet('components/project-grid', ['query' => $projects, 'level' => 3]) ?>
    </div>
  </div>
</div>
