<?php

/** @var \ArticlePage $article */

?>
<article class="
  relative -mx-gutter px-gutter py-lg hover:bg-contrast-lowest
  not-first:before:content-empty not-first:before:absolute not-first:before:top-0 not-first:before:inset-x-$un-content-gutter not-first:before:border-t not-first:before:border-solid not-first:before:border-contrast-low not-first:dark:before:border-contrast-lower
  md:grid md:grid-cols-[minmax(0,1fr)_auto] md:gap-x-2xl md:items-center
  lg:ml-0 lg:-mr-$un-tile-gutter lg:pl-3xl lg:pr-$un-tile-gutter lg:not-first:before:left-$spacing-3xl lg:not-first:before:right-$un-tile-gutter
">
  <div>
    <h3 class="title mb-1 text-size-xl">
      <a href="<?= $article->url() ?>" class="link-default hyphenate">
        <span class="absolute inset-0" aria-hidden="true"></span>
        <?= $article->title()->escape() ?>
      </a>
    </h3>

    <div class="prose max-w-2xl text-sm text-contrast-medium">
      <p><?= $article->description() ?></p>
    </div>
  </div>

  <?php if ($image = $article->thumbnail()->toFile()?->resize(480, 480)): ?>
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
