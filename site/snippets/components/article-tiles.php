<?php

/** @var string|\Kirby\Content\Field $title */
/** @var \Kirby\Cms\Pages $query */

if ($query->isEmpty()) {
  return;
}

?>
<?php snippet('components/section-head', [
  'title' => $title,
  'url' => page('blog')->url(),
  'label' => t('articles.all')
]) ?>

<div class="px-gutter">
  <div class="tile-grid sm:grid-cols-2 <?php e($query->count() === 3, 'lg:grid-cols-3') ?>">
    <?php foreach ($query as $article): ?>
      <div class="group tile">
        <p class="caption mb-1 text-contrast-medium">
          <time datetime="<?= $article->published()->toDate('Y-m-d') ?>">
            <?= $article->published()->toDate(dateFormatter()) ?>
          </time>
        </p>

        <h3 class="card-title mb-1">
          <a
            href="<?= $article->url() ?>"
            class="link-default">
            <span class="absolute inset-0" aria-hidden="true"></span>
            <?= $article->title()->escape() ?>
          </a>
        </h3>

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
            class="reveal-on-hover absolute right-5 bottom-[calc(100%-2rem)] w-auto max-w-60 max-h-60"
          >
        <?php endif ?>
      </div>
    <?php endforeach ?>
  </div>
</div>
