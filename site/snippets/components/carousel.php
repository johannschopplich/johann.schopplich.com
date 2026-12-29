<?php

use JohannSchopplich\Website\GalleryImageBlock;
use Kirby\Cms\File;
use Kirby\Image\Focus;
use OzdemirBurak\Iris\Color\Hex;

/** @var \Kirby\Template\Slots $slots */
/** @var \Kirby\Template\Slot $slot */
/** @var \Kirby\Cms\Blocks|\Kirby\Cms\Files $query Gallery image blocks, or bare files that take the defaults */
/** @var string|null $height */
/** @var string|null $label What the gallery shows, for pages with several */

// `--cell-h` is a contract: `home-photos.php` sizes its slotted card with
// `h-$cell-h`.
$cellHeight = match ($height ?? null) {
  'tight' => '[--cell-h:25svh] md:[--cell-h:min(50vw,31svh)] 2xl:[--cell-h:25svh]',
  default => '[--cell-h:clamp(50svh,50vw,75svh)] md:[--cell-h:min(50vw,62svh)] 2xl:[--cell-h:min(50vw,50svh)]'
};

$slides = $query->values(function ($item) {
  $block = $item instanceof GalleryImageBlock ? $item : null;

  return [
    'block' => $block,
    'image' => $block?->source() ?? $item,
    'mockup' => $block?->mockup()->value() ?: 'none'
  ];
});

// Without a mockup, the row is as tall as the narrowest image at full width,
// at most `--cell-h`.
$isRowMockupless = array_unique(array_column($slides, 'mockup')) === ['none'];
$narrowestRatio = $isRowMockupless
  ? min(array_map(fn ($slide) => $slide['image']->ratio(), $slides))
  : null;
$rowHeight = $isRowMockupless
  ? '[--row-h:min(calc(100vw/var(--row-ar)),var(--cell-h))]'
  : '[--row-h:var(--cell-h)]';

?>
<div class="<?= $cellHeight ?> <?= $rowHeight ?>"<?php if ($isRowMockupless): ?> style="--row-ar: <?= round($narrowestRatio, 6) ?>"<?php endif ?> data-carousel>
  <div
    class="relative overflow-x-auto overscroll-x-contain flex gap-xs snap-x snap-mandatory [scrollbar-width:none] children:snap-center"
    tabindex="0"
    role="region"
    aria-roledescription="<?= t('carousel.roledescription') ?>"
    aria-label="<?= t('carousel.label') . (isset($label) ? ': ' . esc($label, 'attr') : '') ?>"
    data-carousel-scroller
  >
    <?php foreach ($slides as $index => ['block' => $block, 'image' => $image, 'mockup' => $mockup]): ?>
      <?php
      /** @var \Kirby\Cms\File|\Kirby\Filesystem\Asset $image */
      $alt = $block?->altText() ?? $image->alt()->value() ?? '';
      $isDocument = $mockup === 'document';
      $isBleed = $block?->bleed()->toBool() && in_array($mockup, ['document', 'phone'], true);
      // The frame grows past the cell and slides along the focus point: at the
      // top it runs off the bottom edge, at the bottom off the top edge. It
      // never grows wider than the viewport inside the padding of the cell.
      $bleedFrameClass = 'relative top-[calc(100%*var(--focus-y))] w-fit h-[min(calc(100%*var(--zoom)),calc((100vw-2*var(--cell-px))/var(--ar)))] -translate-y-[calc(100%*var(--focus-y))]';
      [$focusX, $focusY] = $image instanceof File && $image->focus()->isNotEmpty()
        ? Focus::parse(Focus::normalize($image->focus()->value()))
        : [0.5, 0];
      $frameClass = match ($mockup) {
        'document' => $isBleed ? '[--zoom:2] ' . $bleedFrameClass : 'p-2 h-full w-fit border border-dashed border-$cell-border md:p-3',
        // A fixed radius turns the phone into a pill in the tight row.
        'phone' => ($isBleed ? '[--zoom:1.5] ' . $bleedFrameClass : 'relative h-full w-fit') . ' overflow-hidden border border-$cell-border rounded-[calc(var(--cell-h)*0.05*var(--zoom,1))] before:content-empty before:absolute before:top-[1.5%] before:left-1/2 before:z-1 before:h-[2.5%] before:w-[18%] before:bg-$cell-border before:rounded-full before:-translate-x-1/2',
        default => null
      };
      $bgHex = $block?->bgColor()->value() ?: null;
      $borderHex = $block?->borderColor()->value() ?: null;

      $cellBg = $bgHex ?? ($mockup === 'none'
        ? $image->averageColor()
        : 'var(--un-color-contrast-lower)');

      if ($borderHex === null && $isDocument && $bgHex !== null) {
        $bg = new Hex($bgHex);
        $borderHex = (string) ($bg->isDark() ? $bg->lighten(20) : $bg->darken(20));
      }
      $cellBorder = $borderHex ?? ($isDocument ? 'var(--un-color-contrast-low)' : 'var(--tw-color-stone-900)');
      ?>
      <div
        class="shrink-0 max-w-[100vw]"
        role="group"
        aria-roledescription="<?= t('carousel.slide') ?>"
        aria-label="<?= $index + 1 . ' / ' . $query->count() ?>"
      >
        <div
          class="overflow-hidden [background:var(--cell-bg)] <?= match ($mockup) {
            'document' => ($isBleed ? '[--cell-px:var(--un-content-gutter)]' : '[--cell-px:var(--spacing-5xl)]') . ' px-$cell-px py-xl h-$cell-h md:[--cell-px:var(--spacing-8xl)] md:py-5xl xl:[--cell-px:9rem]',
            'desktop' => '[--max-ar:1.6] [--cell-px:var(--spacing-lg)] flex flex-col items-center justify-center px-$cell-px py-lg h-$cell-h md:[--cell-px:var(--spacing-5xl)] md:py-5xl',
            'phone' => '[--cell-px:var(--spacing-5xl)] px-$cell-px py-lg h-$cell-h md:[--cell-px:var(--spacing-8xl)] md:py-5xl',
            default => null
          } ?>"
          style="--cell-bg: <?= $cellBg ?>; --cell-border: <?= $cellBorder ?>; --ar: <?= round($image->ratio(), 6) ?>; --focus-x: <?= $focusX ?>; --focus-y: <?= $focusY ?>"
        >
          <?php if ($mockup === 'desktop'): ?>
            <div class="self-stretch flex items-center gap-1 px-1.5 h-4 border-x border-t border-$cell-border rounded-t-lg">
              <?php foreach (range(1, 3) as $i): ?>
                <div class="h-1.5 w-1.5 border border-$cell-border rounded-full"></div>
              <?php endforeach ?>
            </div>
          <?php endif ?>

          <?php if ($frameClass): ?>
            <div class="<?= $frameClass ?>">
          <?php endif ?>

          <img
            class="pointer-events-none select-none aspect-[var(--ar)] <?= match ($mockup) {
              'document' => 'object-cover w-auto h-full shadow-[0_1px_3px_0_oklch(0_0_0/0.1),_0_4px_12px_-2px_oklch(0_0_0/0.08)]',
              'phone' => 'w-auto h-full',
              // Fills the cell minus the `1rem` chrome bar, under two caps:
              // `--max-ar` is how wide the mockup may grow relative to its own
              // height – uncapped, a flat screenshot turns into a slab – and
              // below `md` the cell runs full width, so its padding counts.
              // With a border, WebKit applies the aspect ratio to the content box and
              // the image ends narrower than the chrome bar.
              'desktop' => 'w-auto h-[min(calc((100%-1rem)*min(1,var(--max-ar)/var(--ar))),calc((100vw-2*var(--cell-px))/var(--ar)))] rounded-b-lg outline -outline-offset-1 outline-$cell-border',
              // Where the image is wider than the screen, it slides along the
              // focus point and its sides are cut off.
              default => 'relative left-[calc(100%*var(--focus-x))] max-w-none w-auto h-$row-h -translate-x-[calc(100%*var(--focus-x))]'
            } ?>"
            data-thumbhash="<?= $image->thumbhash() ?>"
            loading="lazy"
            data-srcset="<?= $image->srcset() ?>"
            data-sizes="auto"
            width="<?= $image->width() ?>"
            height="<?= $image->height() ?>"
            alt="<?= esc($alt, 'attr') ?>"
          >

          <?php if ($frameClass): ?>
            </div>
          <?php endif ?>
        </div>
      </div>
    <?php endforeach ?>

    <?= $slot ?>
  </div>

  <?php if (($footer = $slots->footer()) || $query->count() > 1): ?>
    <div class="flex items-center px-gutter mt-lg <?php e($footer, 'justify-between', 'md:hidden') ?>">
      <?php if ($query->count() > 1): ?>
        <span class="caption tabular-nums text-contrast-medium md:hidden" aria-hidden="true">
          <span data-carousel-current>1</span> / <?= $query->count() ?>
        </span>
      <?php endif ?>
      <?= $footer ?>
    </div>
  <?php endif ?>
</div>
