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

<div class="border-y border-solid border-contrast-low dark:border-contrast-lower">
  <div class="max-sm:pl-lg sm:px-lg md:px-gutter">
    <div class="overflow-hidden max-w-screen-lg">
      <?php snippet('components/package-stats', ['packages' => $packages]) ?>
    </div>
  </div>
</div>
