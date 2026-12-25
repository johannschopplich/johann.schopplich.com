<?php

/** @var \JohannSchopplich\Website\HomePackagesBlock $block */

$packages = $block->packageStats();

if ($packages === []) {
  return;
}

?>
<?php snippet('components/section-head', [
  'title' => t('packages'),
  'url' => 'https://github.com/johannschopplich',
  'label' => t('packages.more'),
  'isExternal' => true
]) ?>

<div class="px-gutter">
  <?php snippet('components/package-stats', ['packages' => $packages]) ?>
</div>
