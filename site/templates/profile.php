<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */

$toolClass = 'grid place-items-center size-8 hover:bg-contrast-lowest focus:bg-contrast-lowest aria-[pressed=true]:border aria-[pressed=true]:border-theme-border';

$modes = [
  'stylus' => ['icon' => 'fountain-pen.svg', 'key' => 'S'],
  'draw' => ['icon' => 'pencil.svg', 'key' => 'D'],
  'line' => ['icon' => 'line.svg', 'key' => 'L'],
  'rectangle' => ['icon' => 'rectangle.svg', 'key' => 'R'],
  'ellipse' => ['icon' => 'ellipse.svg', 'key' => 'E']
];

?>

<?php snippet('layouts/default', slots: true) ?>
<div class="pt-5xl md:pt-8xl">
  <div class="flex flex-col gap-5xl md:flex-row md:items-stretch md:px-gutter">
    <?php if ($image = $page->thumbnail()->toFile()): ?>
      <div class="md:shrink-0 md:w-[min(22rem,35%)]">
        <figure class="dot-edge select-none max-md:before:end-0 max-md:before:[clip-path:inset(calc(100%-var(--edge))_0_0)]">
          <svg id="drauu-canvas" class="absolute top-0 left-0 z-10 hidden h-full w-full cursor-crosshair touch-pinch-zoom md:block"></svg>
          <img
            srcset="<?= $image->srcset() ?>"
            sizes="(min-width: 768px) 22rem, 100vw"
            width="<?= $image->width() ?>"
            height="<?= $image->height() ?>"
            fetchpriority="high"
            alt="<?= $image->alt()->escape() ?>"
          >
        </figure>

        <div
          x-data="drauuControls"
          class="hidden flex-wrap items-center gap-1 mt-xs md:flex">
          <?php foreach ($modes as $mode => ['icon' => $icon, 'key' => $key]): ?>
            <button
              class="<?= $toolClass ?>"
              @click="setMode('<?= $mode ?>')"
              :aria-pressed="mode === '<?= $mode ?>'"
              aria-label="<?= t('drauu.' . $mode) ?>"
              aria-keyshortcuts="<?= $key ?>"
              title="<?= t('drauu.' . $mode) ?> (<?= $key ?>)"><?= icon($icon) ?></button>
          <?php endforeach ?>
          <span class="relative">
            <select
              class="appearance-none pl-1 pr-[1em] h-8 font-heading hover:bg-contrast-lowest focus:bg-contrast-lowest"
              x-model.number="brushSize"
              @change="updateBrushSize()"
              aria-label="<?= t('drauu.size') ?>"
              aria-keyshortcuts="Plus -"
              title="<?= t('drauu.size') ?> (+/−)">
              <?php foreach (range(1, 9) as $number): ?>
                <option value="<?= $number ?>" <?php e($number === 3, ' selected') ?>><?= $number ?></option>
              <?php endforeach ?>
            </select>
            <svg class="absolute top-1/2 right-0 w-[1em] -translate-y-1/2 pointer-events-none" viewBox="0 0 16 4" aria-hidden="true"><path d="M4 0h6L7 4" /></svg>
          </span>
          <button @click="clear()" class="<?= $toolClass ?> ml-auto" aria-label="<?= t('drauu.clear') ?>" aria-keyshortcuts="C" title="<?= t('drauu.clear') ?> (C)"><?= icon('trash.svg') ?></button>
          <button @click="download()" class="<?= $toolClass ?>" aria-label="<?= t('drauu.download') ?>" title="<?= t('drauu.download') ?>"><?= icon('download.svg') ?></button>
        </div>
      </div>
    <?php endif ?>

    <div class="prose brand-links px-lg max-w-prose md:px-0 xl:flex xl:flex-col xl:pb-[2.25rem]">
      <?php foreach ($page->bio()->toBlocks() as $block): ?>
        <?php /** @var \Kirby\Cms\Block $block */ ?>
        <?php if ($block->type() === 'heading'): ?>
          <h1 class="headline xl:pb-xl xl:mb-auto"><?= $block->text()->permalinksToUrls() ?></h1>
        <?php elseif ($block->type() === 'text'): ?>
          <?= $block->text()->permalinksToUrls()->withBrandIcons() ?>
        <?php else: ?>
          <?= $block ?>
        <?php endif ?>
      <?php endforeach ?>
    </div>
  </div>
</div>

<div class="h-section"></div>

<div class="pb-8xl">
  <?php if (($entries = $page->career()->toStructure())->isNotEmpty()): ?>
    <section>
      <h2 class="sr-only"><?= t('cv.career') ?></h2>

      <div class="px-gutter">
        <?php snippet('components/career-timeline', ['entries' => $entries]) ?>
      </div>
    </section>
  <?php endif ?>
</div>
<?php endsnippet() ?>
