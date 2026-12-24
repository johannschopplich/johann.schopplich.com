<?php

/** @var \Kirby\Cms\Pages $query */
/** @var int|null $level */

$level ??= 2;

?>
<div class="tile-grid sm:grid-cols-2">
  <?php foreach ($query as $article): ?>
    <div class="group tile">
      <p class="caption mb-1 text-contrast-medium">
        <time datetime="<?= $article->published()->toDate('Y-m-d') ?>">
          <?= $article->published()->toDate(dateFormatter()) ?>
        </time>
      </p>

      <h<?= $level ?> class="title mb-1 text-size-lg md:text-size-xl">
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

      <?php if ($image = $article->thumbnail()->toFile()?->resize(480, 480)): ?>
        <img
          src="<?= $image->url() ?>"
          width="<?= $image->width() ?>"
          height="<?= $image->height() ?>"
          alt=""
          loading="lazy"
          class="absolute right-5 bottom-[calc(100%-2rem)] z-2 hidden w-auto max-w-60 max-h-60 opacity-0 transition translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-has-[a:focus-visible]:opacity-100 group-has-[a:focus-visible]:translate-y-0 motion-reduce:transition-none lg:[@media(hover:hover)]:block"
        >
      <?php endif ?>
    </div>
  <?php endforeach ?>
</div>
