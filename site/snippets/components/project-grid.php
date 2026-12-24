<?php

/** @var \Kirby\Cms\Pages $query */
/** @var int|null $level */

$level ??= 2;

?>
<div class="grid gap-3xl sm:grid-cols-3">
  <?php foreach ($query as $project): ?>
    <div class="relative">
      <?php if ($image = $project->thumbnail()->toFile()): ?>
        <img
          src="<?= $image->thumb('tile')->url() ?>"
          srcset="<?= $image->srcset('tile') ?>"
          sizes="(min-width: 640px) 20rem, 100vw"
          width="640"
          height="400"
          alt=""
          loading="lazy"
          class="mb-lg w-full bg-contrast-lowest"
        >
      <?php endif ?>

      <h<?= $level ?> class="title text-size-lg md:text-size-xl">
        <a
          href="<?= $project->url() ?>"
          class="link-default hyphenate">
          <span class="absolute inset-0" aria-hidden="true"></span>
          <?= $project->title()->escape() ?>
        </a>
      </h<?= $level ?>>

      <p class="subtext text-contrast-medium">
        <?= $project->discipline()->escape() ?>
      </p>
    </div>
  <?php endforeach ?>
</div>
