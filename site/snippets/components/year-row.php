<?php

/** @var string|\Kirby\Content\Field $title */
/** @var string $url */
/** @var string|\Kirby\Content\Field|null $text */
/** @var \Kirby\Cms\File|null $image */
/** @var \Kirby\Cms\Files|null $photos */
/** @var string|\Kirby\Content\Field|null $caption */
/** @var string|null $kind What the filter of the chronicle shows or hides */

$caption ??= null;
$photos ??= null;
$image = ($image ?? null)?->resize(480, 480);

if ($photos) {
  $ratioSum = 0;
  $photos = $photos->filter(function ($photo) use (&$ratioSum) {
    // At this sum, the photos fill the column on a large screen.
    $hasRoom = $ratioSum < 7.5;
    $ratioSum += $photo->ratio();
    return $hasRoom;
  });
}

?>
<article
  <?= attr(['data-kind' => $kind ?? null]) ?>
  class="
    relative -mx-gutter px-gutter py-xl
    before:content-empty before:absolute before:-top-px before:inset-x-$un-content-gutter before:border-t before:border-solid before:border-contrast-low dark:before:border-contrast-lower
    hover:bg-contrast-lowest
    <?php e($image, 'md:grid md:grid-cols-[minmax(0,1fr)_auto] md:gap-x-2xl md:items-center') ?>
    lg:ml-0 lg:-mr-$un-tile-gutter lg:pl-3xl lg:pr-$un-tile-gutter lg:before:left-$spacing-3xl lg:before:right-$un-tile-gutter
  "
>
  <div>
    <?php if ($caption): ?>
      <p class="caption mb-1 text-contrast-medium"><?= $caption ?></p>
    <?php endif ?>

    <?php if ($photos): ?>
      <a href="<?= $url ?>" class="flex gap-1.5 mt-xs" aria-label="<?= $title ?>">
        <?php foreach ($photos as $photo): ?>
          <img
            src="<?= $photo->resize(null, 480)->url() ?>"
            width="<?= $photo->width() ?>"
            height="<?= $photo->height() ?>"
            alt=""
            loading="lazy"
            class="flex-[var(--ratio)_1_0] min-w-0 max-w-[calc(9rem*var(--ratio))] h-auto max-md:nth-[n+5]:hidden"
            style="--ratio: <?= round($photo->ratio(), 3) ?>; aspect-ratio: <?= $photo->width() ?>/<?= $photo->height() ?>;"
          >
        <?php endforeach ?>
        <span class="absolute inset-0" aria-hidden="true"></span>
      </a>
    <?php else: ?>
      <h3 class="title mb-1 text-size-lg md:text-size-xl">
        <a href="<?= $url ?>" class="link-default hyphenate">
          <span class="absolute inset-0" aria-hidden="true"></span>
          <?= $title ?>
        </a>
      </h3>

      <div class="prose max-w-2xl text-sm text-contrast-medium">
        <p><?= $text ?></p>
      </div>
    <?php endif ?>
  </div>

  <?php if ($image): ?>
    <img
      src="<?= $image->url() ?>"
      width="<?= $image->width() ?>"
      height="<?= $image->height() ?>"
      alt=""
      loading="lazy"
      class="w-36 h-24 object-cover object-[50%_12%] max-md:hidden"
    >
  <?php endif ?>
</article>
