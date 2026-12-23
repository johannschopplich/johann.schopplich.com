<?php

/** @var \Kirby\Cms\Pages $query */
/** @var int|null $level */

$level ??= 2;

?>
<div class="tile-grid sm:grid-cols-2">
  <?php foreach ($query as $article): ?>
    <div class="tile">
      <p class="caption mb-[1px] text-contrast-medium">
        <time datetime="<?= $article->published()->toDate('Y-m-d') ?>">
          <?= $article->published()->toDate(dateFormatter()) ?>
        </time>
      </p>

      <h<?= $level ?> class="title mb-xs text-size-xl">
        <a
          href="<?= $article->url() ?>"
          class="link-default hyphenate">
          <span class="absolute inset-0" aria-hidden="true"></span>
          <?= $article->title() ?>
        </a>
      </h<?= $level ?>>

      <div class="prose text-sm text-contrast-medium">
        <p><?= $article->description() ?></p>
      </div>
    </div>
  <?php endforeach ?>
</div>
