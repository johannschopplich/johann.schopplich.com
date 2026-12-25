<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */
?>

<?php snippet('layouts/default', slots: true) ?>
<div class="pt-5xl md:pt-8xl">
  <div class="flex flex-col gap-5xl md:flex-row md:items-stretch md:px-gutter">
    <?php if ($image = $page->thumbnail()->toFile()): ?>
      <div class="md:shrink-0 md:w-[min(22rem,35%)]">
        <figure class="dot-edge select-none">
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
          class="drauu-controls hidden items-center gap-1 mt-xs md:flex">
          <button
            @click="setMode('stylus')"
            :aria-pressed="mode === 'stylus'"
            aria-label="<?= t('drauu.stylus') ?>"
            title="<?= t('drauu.stylus') ?>"><?= icon('fountain-pen.svg') ?></button>
          <button
            @click="setMode('draw')"
            :aria-pressed="mode === 'draw'"
            aria-label="<?= t('drauu.draw') ?>"
            title="<?= t('drauu.draw') ?>"><?= icon('pencil.svg') ?></button>
          <button
            @click="setMode('line')"
            :aria-pressed="mode === 'line'"
            aria-label="<?= t('drauu.line') ?>"
            title="<?= t('drauu.line') ?>"><?= icon('line.svg') ?></button>
          <select
            x-model.number="brushSize"
            @change="updateBrushSize()"
            title="<?= t('drauu.size') ?>">
            <?php foreach (range(1, 9) as $number): ?>
              <option value="<?= $number ?>" <?php e($number === 3, ' selected') ?>><?= $number ?></option>
            <?php endforeach ?>
          </select>
          <button @click="clear()" class="ml-auto" aria-label="<?= t('drauu.clear') ?>" title="<?= t('drauu.clear') ?>"><?= icon('trash.svg') ?></button>
          <button @click="download()" aria-label="<?= t('drauu.download') ?>" title="<?= t('drauu.download') ?>"><?= icon('download.svg') ?></button>
        </div>
      </div>
    <?php endif ?>

    <div class="prose px-lg max-w-prose md:px-0 xl:flex xl:flex-col xl:pb-[2.25rem]">
      <?php foreach ($page->bio()->toBlocks() as $block): ?>
        <?php /** @var \Kirby\Cms\Block $block */ ?>
        <?php if ($block->type() === 'heading'): ?>
          <h1 class="headline xl:pb-xl xl:mb-auto"><?= $block->text()->permalinksToUrls() ?></h1>
        <?php else: ?>
          <?= $block ?>
        <?php endif ?>
      <?php endforeach ?>
    </div>
  </div>
</div>

<div class="section-divider"></div>

<div class="pb-8xl">
  <?php if (($entries = $page->career()->toStructure())->isNotEmpty()): ?>
    <section>
      <?php snippet('components/section-head', [
        'title' => t('cv.career'),
        'url' => page('chronicle')?->url(),
        'label' => page('chronicle')?->title()->escape(),
        'class' => 'mb-3xl'
      ]) ?>

      <div class="px-gutter">
        <?php snippet('components/career-timeline', ['entries' => $entries]) ?>
      </div>
    </section>
  <?php endif ?>
</div>
<?php endsnippet() ?>
