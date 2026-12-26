<?php

/** @var \Kirby\Cms\Block $block */

$text = preg_replace_callback(
  '~<a href="([^"]+)"[^>]*>~',
  fn ($match) => str_replace('<a ', '<a class="link-default group relative" ', $match[0])
    . trim(snippet('components/link-preview', ['url' => $match[1]], true))
    . brandIcon($match[1], 'brand-icon'),
  $block->text()->permalinksToUrls()->value() ?? ''
);

$figureClass = 'inline-block select-none touch-manipulation [&>svg]:h-full [&>svg]:w-auto';

// The figure follows the comma that ends the greeting. The clamp subtracts the width of the German first line. The left margin is optical kerning: the comma sits too low to meet the hand. The right margin lets the two empty columns, the room for the waving hand, overlap the space that follows, and adds a little air.
$figure = '<span class="whitespace-nowrap sm:hidden" aria-hidden="true">&nbsp;<span class="[--figure-h:round(down,clamp(36px,100cqi_-_17rem,63px),9px)] ' . $figureClass . ' -ml-[0.15em] mr-[calc(var(--figure-h)_*_-2_/_9_+_0.1em)] h-$figure-h" data-wave>' . icon('johann.svg') . '</span></span>';
$heading = preg_replace('/^([^,<]+,)\s+/', '$1' . $figure . ' ', $block->heading());

?>
<div class="relative px-gutter pt-5xl md:pt-8xl">
  <div class="prose" style="--un-decoration-color: transparent; --un-prose-links: var(--un-color-link);">
    <h1 class="headline @container">
      <?= $heading ?>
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

  <?php /* The figure stands on the line of the section head that follows: the type of a section title makes `0.5lh` half the height of that head. Its right margin clears the link in the head. */ ?>
  <a
    href="<?= page('about')->url() ?>"
    class="section-title [--figure-h:round(down,min(var(--un-section-gap),117px),9px)] absolute right-$un-content-gutter -bottom-$un-section-gap <?= $figureClass ?> mr-[11rem] -mb-[0.5lh] h-$figure-h max-sm:hidden"
    data-wave
  >
    <?= icon('johann.svg') ?>
    <span class="sr-only"><?= page('about')->title()->escape() ?></span>
  </a>
</div>
