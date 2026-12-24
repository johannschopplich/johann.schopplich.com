<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \PhotographyPage $page */
?>

<?php snippet('layouts/default', slots: true) ?>
<div class="px-gutter pt-5xl md:pt-8xl">
  <h1 class="headline">
    <?= t('photography') ?>
  </h1>

  <?php if ($page->text()->isNotEmpty()): ?>
    <div class="prose mt-$un-prose-space-y max-w-prose">
      <?= $page->text()->toBlocks() ?>
    </div>
  <?php endif ?>
</div>

<div class="section-divider"></div>

<div class="pb-8xl space-y-section">
  <?php foreach ($page->chapters() as $title => $photosByYear): ?>
    <section>
      <div class="dot-field px-gutter">
        <h2 class="title -ml-gutter pl-gutter pr-xl pt-sm pb-lg w-fit text-2xl tabular-nums bg-theme-background md:-ml-sm md:pl-sm">
          <?= $title ?>
        </h2>
      </div>

      <?php snippet('components/photo-rows', ['photosByYear' => $photosByYear]) ?>
    </section>
  <?php endforeach ?>
</div>
<?php endsnippet() ?>
