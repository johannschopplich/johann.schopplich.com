<?php

/** @var string|\Kirby\Content\Field $title */
/** @var string|null $url */
/** @var string|\Kirby\Content\Field|null $label */
/** @var bool|null $isExternal */
/** @var string|null $class */

?>
<div class="flex gap-3 items-center px-gutter <?= $class ?? '' ?>">
  <h2 class="section-title leader flex-1">
    <?= $title ?>
  </h2>

  <?php if ($url): ?>
    <a <?= attr([
      'href' => $url,
      'target' => ($isExternal ?? false) ? '_blank' : null,
      'class' => 'action-link link-default'
    ]) ?>>
      <span class="sm:hidden"><?= t('generic.more') ?><span class="sr-only">: <?= $label ?></span></span>
      <span class="hidden sm:inline"><?= $label ?></span>
      <span class="i-tabler-arrow-right ml-1" aria-hidden="true"></span>
    </a>
  <?php endif ?>
</div>
