<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */
/** @var string|null $lang */
/** @var \Kirby\Cms\Blocks $blocks */

?>
<?php snippet('layouts/default', slots: true) ?>

<div class="pt-5xl pb-8xl md:pt-8xl">

  <div class="overflow-x-clip px-gutter border-b border-solid border-theme-border">
    <?= icon('page-on-legs.svg', 'runaway block -ml-[24px] w-auto h-[88px] md:-ml-[30px] md:h-[110px]') ?>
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
