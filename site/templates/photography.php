<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \PhotographyPage $page */
?>

<?php snippet('layouts/default', slots: true) ?>
<div class="px-gutter pt-5xl md:pt-8xl">
  <h1 class="headline">
    <?= $page->title()->escape() ?>
  </h1>

  <?php if ($page->text()->isNotEmpty()): ?>
    <div class="prose mt-$un-prose-space-y max-w-prose">
      <?= $page->text()->toBlocks() ?>
    </div>
  <?php endif ?>
</div>

<div class="h-section"></div>

<div class="pb-8xl space-y-section">
  <?php foreach ($page->chapters() as $title => $photosByYear): ?>
    <section>
      <h2 class="title leader-digits px-gutter pb-lg text-2xl tabular-nums">
        <?= $title ?>
      </h2>

      <?php snippet('components/photo-rows', ['photosByYear' => $photosByYear]) ?>
    </section>
  <?php endforeach ?>
</div>
<?php endsnippet() ?>
