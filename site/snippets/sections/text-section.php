<?php

/** @var \Kirby\Cms\Page $page */
/** @var string|null $lang */
/** @var \Kirby\Cms\Blocks $blocks */

if ($page->parent()?->intendedTemplate()?->name() === 'articles') {
    $blocks = $blocks->add($page->parent()->articleFooter()->toBlocks());
}
?>

<section class="pt-5xl pb-8xl md:pt-8xl">
  <div class="px-gutter">
    <div class="max-w-prose">
      <h1 class="headline max-md:hyphenate">
        <?= $page->title()->escape() ?>
      </h1>
    </div>
  </div>

  <div class="pl-gutter pb-5xl">
    <?php if ($page->published()->isNotEmpty()): ?>
      <div class="leader mt-1 after:mr-gutter">
        <p class="subtext shrink-0 text-contrast-medium max-md:text-sm">
          <?= t('article.publishedAt') ?>
          <time datetime="<?= $page->published()->toDate('Y-m-d') ?>">
            <?= $page->published()->toDate(dateFormatter()) ?>
          </time>
        </p>
      </div>
    <?php endif ?>
  </div>

  <?php snippet('components/prose-blocks', compact('blocks', 'lang')) ?>
</section>
