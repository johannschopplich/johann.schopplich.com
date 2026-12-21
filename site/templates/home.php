<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */
/** @var array $packages */
?>

<?php snippet('layouts/default', slots: true) ?>
<div class="relative px-lg pt-5xl max-w-screen-lg md:px-gutter md:pt-8xl">
  <div class="prose" style="--un-decoration-color: transparent; --un-prose-links: var(--un-color-link);">
    <?php foreach ($page->text()->toBlocks() as $block): ?>
      <?php /** @var \Kirby\Cms\Block $block */ ?>
      <?php if ($block->type() === 'heading' && $block->content()->level()->value() === 'h1'): ?>
        <h1 class="headline" style="--un-decoration-offset: max(2px, 0.1em);">
          <?php
          $words = explode(' ', $block->text());
          $lastWord = array_pop($words);
          $rest = implode(' ', $words);
          $leadLines = $rest === '' ? [] : explode('<br>', $rest);
          foreach ($leadLines as $i => $line) {
            if ($i > 0) echo '<br>';
            if ($line !== '') echo '<scramble-text from="left">' . $line . '</scramble-text>';
          }
          ?>
          <span class="whitespace-nowrap">
            <scramble-text from="random"><?= $lastWord ?></scramble-text>
            <a
              href="<?= page('about')->url() ?>"
              class="icon-inline h-[0.825em]"
              data-sticker="svg"
            >
              <?= icon('johann.svg') ?>
              <span class="sr-only"><?= page('about')->title()->escape() ?></span>
            </a>
          </span>
        </h1>
      <?php else: ?>
        <div class="max-w-prose text-contrast-medium">
          <?= $block ?>
        </div>
      <?php endif ?>
    <?php endforeach ?>

    <?php if ($page->socialLinks()->toStructure()->isNotEmpty()): ?>
      <div class="flex items-center gap-sm">
        <?php foreach ($page->socialLinks()->toStructure() as $social): ?>
          <span class="inline-flex not-last:after:content-['/'] not-last:after:pl-sm not-last:after:text-contrast-low">
            <a href="<?= $social->url() ?>" target="_blank"><?= $social->platform()->escape() ?></a>
          </span>
        <?php endforeach ?>
      </div>
    <?php endif ?>

  </div>
</div>

<?php foreach ($page->sections()->toBlocks() as $block): ?>
  <?php $section = snippet('blocks/' . $block->type(), ['block' => $block, 'packages' => $packages], true) ?>
  <?php if (trim($section) !== ''): ?>
    <div class="section-divider"></div>

    <?= $section ?>
  <?php endif ?>
<?php endforeach ?>

<div class="pb-8xl"></div>
<?php endsnippet() ?>
