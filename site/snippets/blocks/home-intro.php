<?php

/** @var \Kirby\Cms\Block $block */

$text = preg_replace_callback(
  '~<a href="https://(?:www\.)?(finanzfluss\.de|kirby\.tools)(?=[/"?#])[^>]*>~',
  fn ($match) => $match[0] . trim(icon(
    $match[1] === 'kirby.tools' ? 'kirby-tools.svg' : 'finanzfluss.svg',
    'inline-block mr-[0.4em] align-[-0.25em]'
  )),
  $block->text()->permalinksToUrls()->value() ?? ''
);

?>
<div class="relative px-gutter pt-5xl md:pt-8xl">
  <div class="prose" style="--un-decoration-color: transparent; --un-prose-links: var(--un-color-link);">
    <h1 class="headline" style="--un-decoration-offset: max(2px, 0.1em);">
      <?php
      $words = explode(' ', $block->heading());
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

    <?php if ($block->text()->isNotEmpty()): ?>
      <div class="max-w-prose text-pretty text-contrast-medium [&_a:has(svg)]:whitespace-nowrap">
        <?= $text ?>
      </div>
    <?php endif ?>

    <?php if (($links = $block->links()->toStructure())->isNotEmpty()): ?>
      <div class="flex items-center gap-sm">
        <?php foreach ($links as $link): ?>
          <span class="inline-flex not-last:after:content-['/'] not-last:after:pl-sm not-last:after:text-contrast-low">
            <a href="<?= $link->url() ?>" target="_blank"><?= $link->platform()->escape() ?></a>
          </span>
        <?php endforeach ?>
      </div>
    <?php endif ?>
  </div>
</div>
