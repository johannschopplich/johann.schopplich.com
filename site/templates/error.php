<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */
/** @var string|null $lang */
/** @var \Kirby\Cms\Blocks $blocks */

?>
<?php snippet('layouts/default', slots: true) ?>

<div class="pt-5xl pb-8xl md:pt-8xl">

  <div class="overflow-x-clip px-gutter border-b border-theme-border">
    <?= icon('page-on-legs.svg', 'runaway [--page-h:round(down,var(--spacing-6xl),11px)] block -ml-[calc(var(--page-h)_*_3_/_11)] w-auto h-$page-h md:[--page-h:round(down,var(--spacing-8xl),11px)]') ?>
  </div>

  <div class="px-gutter pt-5xl">
    <h1 class="headline">
      <?= $page->customTitle()->or($page->title())->escape() ?>
    </h1>
  </div>

  <div class="pt-5xl">
    <?php snippet('components/prose-blocks', compact('blocks', 'lang')) ?>
  </div>

</div>

<?php endsnippet() ?>
