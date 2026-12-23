<?php

/** @var \JohannSchopplich\Website\HomePackagesBlock $block */

$packages = $block->packageStats();

if ($packages === []) {
  return;
}

?>
<div class="frame-box dot-edge pt-lg">
  <div class="frame-box-title">
    <h2 class="section-title">
      <?= t('packages') ?>
    </h2>

    <a href="https://github.com/johannschopplich" target="_blank" class="action-link link-default m-0 px-2 py-1">
      <span class="sm:hidden"><?= t('generic.more') ?></span>
      <span class="hidden sm:inline"><?= t('packages.more') ?></span>
      <span class="i-tabler-arrow-right ml-1" aria-hidden="true"></span>
    </a>
  </div>

  <div class="max-md:overflow-hidden">
    <?php snippet('components/package-stats', ['packages' => $packages]) ?>
  </div>
</div>
