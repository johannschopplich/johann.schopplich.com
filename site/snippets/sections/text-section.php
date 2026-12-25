<?php

/** @var \Kirby\Cms\Page $page */
/** @var string|null $lang */
/** @var \Kirby\Cms\Blocks $blocks */

if ($page->parent()?->intendedTemplate()?->name() === 'articles') {
    $blocks = $blocks->add($page->parent()->articleFooter()->toBlocks());
}
?>

<section class="pt-5xl md:pt-8xl">
  <div class="px-gutter pb-5xl">
    <div class="max-w-prose">
      <h1 class="headline max-md:hyphenate">
        <?= $page->title()->escape() ?>
      </h1>
    </div>

    <?php if ($page->published()->isNotEmpty()): ?>
      <p class="subtext leader mt-1 text-contrast-medium">
        <span>
          <?= t('article.publishedAt') ?>
          <time datetime="<?= $page->published()->toDate('Y-m-d') ?>">
            <?= $page->published()->toDate(dateFormatter()) ?>
          </time>
        </span>
      </p>
    <?php endif ?>
  </div>

  <?php snippet('components/prose-blocks', compact('blocks', 'lang')) ?>
</section>
