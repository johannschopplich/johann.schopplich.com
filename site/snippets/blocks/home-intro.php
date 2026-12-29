<?php

/** @var \Kirby\Cms\Block $block */

$text = preg_replace_callback(
  '~<a href="([^"]+)"[^>]*>~',
  fn ($match) => str_replace('<a ', '<a class="link-default group relative" ', $match[0])
    . trim(snippet('components/link-preview', ['url' => $match[1]], true)),
  $block->text()->permalinksToUrls()->withBrandIcons()->value()
);

$figureClass = 'select-none touch-manipulation [&>svg]:w-auto';

// The figure follows the comma that ends the greeting. The clamp subtracts the width of the German first line. The left margin is optical kerning: the comma sits too low to meet the hand. The right margin lets the two empty columns, the room for the waving hand, overlap the space that follows, and adds a little air.
$figure = '<span class="whitespace-nowrap sm:hidden" aria-hidden="true">&nbsp;<span class="[--figure-h:round(down,clamp(36px,100cqi_-_17rem,54px),9px)] inline-block -ml-[0.15em] mr-[calc(var(--figure-h)_*_-2_/_9_+_0.1em)] h-$figure-h ' . $figureClass . ' [&>svg]:h-full" data-wave>' . icon('johann.svg') . '</span></span>';
$heading = preg_replace('/^([^,<]+,)\s+/', '$1' . $figure . ' ', $block->heading());

?>
<div class="relative px-gutter pt-5xl md:pt-8xl">
  <div class="prose [--un-decoration-color:transparent] [--un-prose-links:var(--un-color-link)]">
    <h1 class="headline @container">
      <?= $heading ?>
    </h1>

    <?php if ($block->text()->isNotEmpty()): ?>
      <div class="brand-links max-w-prose text-pretty text-contrast-medium">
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

  <?php /* The link is a line of its own over the heading of the section head that follows, with the same type. The figure stands on that line as high as the rule of the head sits, so its feet meet the rule in every browser, and its negative top margin keeps the line from growing. The right margin of the link clears the link in the head. */ ?>
  <a
    href="<?= page('about')->url() ?>"
    class="section-title [--figure-h:round(down,min(var(--un-section-gap),117px),9px)] absolute top-[calc(100%_+_var(--un-section-gap))] right-$un-content-gutter block mr-[11rem] <?= $figureClass ?> [&>svg]:inline [&>svg]:mt-[calc(var(--figure-h)_*_-1)] [&>svg]:h-$figure-h [&>svg]:align-$un-leader-rise max-sm:hidden"
    data-wave
  >
    <?= icon('johann.svg') ?>
    <span class="sr-only"><?= page('about')->title()->escape() ?></span>
  </a>
</div>
