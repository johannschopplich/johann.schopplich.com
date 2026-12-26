<?php

/** @var \Kirby\Cms\Block $block */

?>
<div class="cross dot-edge px-4 py-5 bg-contrast-lowest border border-solid border-theme-border sm:px-5">
  <?= $block->text()->permalinksToUrls() ?>
</div>
