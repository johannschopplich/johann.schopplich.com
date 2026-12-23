<?php

/** @var string $title */
/** @var string $url */
/** @var string $label */
/** @var bool|null $isExternal */

?>
<div class="px-lg mb-3xl md:px-gutter">
  <div class="flex gap-xl justify-between items-center md:items-baseline">
    <h2 class="section-title">
      <?= $title ?>
    </h2>

    <a href="<?= $url ?>" <?php e($isExternal ?? false, 'target="_blank"') ?> class="action-link link-default">
      <span class="sm:hidden"><?= t('generic.more') ?></span>
      <span class="hidden sm:inline"><?= $label ?></span>
      <span class="i-tabler-arrow-right ml-1" aria-hidden="true"></span>
    </a>
  </div>
</div>
