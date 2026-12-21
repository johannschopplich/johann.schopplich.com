<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */
/** @var array $packages */
?>

<?php snippet('layouts/default', slots: true) ?>
<?php
$sections = $page->sections()->toBlocks()->values(
  fn ($block) => trim(snippet('blocks/' . $block->type(), ['block' => $block, 'packages' => $packages], true))
);
?>
<?= implode('<div class="section-divider"></div>', array_filter($sections)) ?>

<div class="pb-8xl"></div>
<?php endsnippet() ?>
