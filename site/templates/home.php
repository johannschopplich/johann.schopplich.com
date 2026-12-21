<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */
?>

<?php snippet('layouts/default', slots: true) ?>
<?php $sections = $page->sections()->toBlocks()->values(fn ($block) => trim($block->toHtml())) ?>
<?= implode('<div class="section-divider"></div>', array_filter($sections)) ?>

<div class="pb-8xl"></div>
<?php endsnippet() ?>
