<?php

/** @var string $title */
/** @var \Kirby\Cms\Pages $query */

if ($query->isEmpty()) {
  return;
}

?>
<?php snippet('components/section-head', [
  'title' => $title,
  'url' => page('blog')->url(),
  'label' => t('articles.more')
]) ?>

<div class="border-y border-solid border-contrast-low dark:border-contrast-lower">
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
              class="link-default hyphenate">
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
              class="absolute right-5 bottom-[calc(100%-2rem)] z-2 hidden w-auto max-w-60 max-h-60 opacity-0 transition translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-has-[a:focus-visible]:opacity-100 group-has-[a:focus-visible]:translate-y-0 motion-reduce:transition-none lg:[@media(hover:hover)]:block"
            >
          <?php endif ?>
        </div>
      <?php endforeach ?>
    </div>
  </div>
</div>
