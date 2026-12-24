<?php

/** @var string $title */
/** @var string|null $url */
/** @var string|\Kirby\Content\Field|null $label */
/** @var bool|null $isFramed Sets the head into the top border of a `frame-box` */
/** @var bool|null $isExternal */

$isFramed ??= false;

?>
<div class="<?= $isFramed ? 'frame-box-title' : 'flex gap-xl justify-between items-baseline px-gutter mb-3xl' ?>">
  <h2 class="section-title">
    <?= $title ?>
  </h2>

  <?php if ($url): ?>
    <a <?= attr([
      'href' => $url,
      'target' => ($isExternal ?? false) ? '_blank' : null,
      'class' => 'action-link link-default' . ($isFramed ? ' m-0 px-2 py-1' : '')
    ]) ?>>
      <span class="sm:hidden"><?= t('generic.more') ?><span class="sr-only">: <?= $label ?></span></span>
      <span class="hidden sm:inline"><?= $label ?></span>
      <span class="i-tabler-arrow-right ml-1" aria-hidden="true"></span>
    </a>
  <?php endif ?>
</div>
