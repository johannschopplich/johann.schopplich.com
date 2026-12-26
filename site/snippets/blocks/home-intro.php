<?php

/** @var \Kirby\Cms\Block $block */

$text = preg_replace_callback(
  '~<a href="([^"]+)"[^>]*>~',
  fn ($match) => $match[0] . brandIcon($match[1], 'brand-icon'),
  $block->text()->permalinksToUrls()->value() ?? ''
);

?>
<div class="relative px-gutter pt-5xl md:pt-8xl">
  <div class="prose" style="--un-decoration-color: transparent; --un-prose-links: var(--un-color-link);">
    <h1 class="headline">
      <?= $block->heading() ?>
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

  <?php /* The figure stands on the line of the section head that follows: the type of a section title makes `0.5lh` half the height of that head. Its right margin clears the link in the head, which shows its long label from `sm`. */ ?>
  <a
    href="<?= page('about')->url() ?>"
    class="icon-inline section-title [--figure-h:round(down,min(var(--un-section-gap),117px),9px)] absolute right-$un-content-gutter -bottom-$un-section-gap mr-[5rem] -mb-[0.5lh] h-$figure-h sm:mr-[11rem]"
    data-wave
  >
    <?= icon('johann.svg') ?>
    <span class="sr-only"><?= page('about')->title()->escape() ?></span>
  </a>
</div>
