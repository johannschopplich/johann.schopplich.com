<?php

/** @var string $title */
/** @var string $url */
/** @var string $label */
/** @var bool|null $isExternal */
/** @var string|null $marginClass */

?>
<div class="px-lg <?= $marginClass ?? 'mb-lg' ?> md:px-gutter">
  <div class="flex gap-xl justify-between items-center max-w-screen-lg md:items-baseline">
    <h2 class="title text-xl text-primary-accent md:text-2xl">
      <?= $title ?>
    </h2>

    <a href="<?= $url ?>" <?php e($isExternal ?? false, 'target="_blank"') ?> class="action-link link-default">
      <span class="sm:hidden"><?= t('generic.more') ?></span>
      <span class="hidden sm:inline"><?= $label ?></span>
      <span class="i-tabler-arrow-right ml-1" aria-hidden="true"></span>
    </a>
  </div>
</div>
