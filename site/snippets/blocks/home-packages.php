<?php

/** @var \JohannSchopplich\Website\HomePackagesBlock $block */

$packages = $block->packageStats();

if ($packages === []) {
  return;
}

?>
<div class="frame-box cross dot-edge pt-lg max-md:after:hidden">
  <?php snippet('components/section-head', [
    'title' => t('packages'),
    'url' => 'https://github.com/johannschopplich',
    'label' => t('packages.more'),
    'isFramed' => true,
    'isExternal' => true
  ]) ?>

  <?php snippet('components/package-stats', ['packages' => $packages]) ?>
</div>
