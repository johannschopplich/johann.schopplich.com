<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \ProjectPage $page */

$details = $page->details()->toStructure();

?>

<?php snippet('layouts/default', slots: true) ?>
<div class="pt-5xl pb-5xl md:pt-8xl">
  <div class="px-gutter pb-5xl">
    <h1 class="headline max-w-prose">
      <?= $page->title()->escape() ?>
    </h1>

    <p class="subtext leader mt-1 text-contrast-medium">
      <?= $page->subtitle()->escape() ?>
    </p>
  </div>

  <?php snippet('components/carousel', [
    'query' => $page->galleryImages(),
    'height' => $page->galleryHeight()->value()
  ]) ?>
</div>

<div class="px-gutter pb-8xl">
  <?php if ($details->isNotEmpty()): ?>
    <div class="border-t border-solid border-contrast-low dark:border-contrast-lower lg:grid lg:grid-cols-[minmax(0,calc(var(--container-prose)_+_var(--spacing-3xl)))_minmax(15rem,1fr)]">
      <aside class="py-xl max-lg:border-b max-lg:border-solid max-lg:border-contrast-low max-lg:dark:border-contrast-lower lg:sticky lg:top-[var(--un-header-height,3.2rem)] lg:self-start lg:order-2 lg:pl-3xl">
        <dl class="flex flex-col gap-3 m-0">
          <?php foreach ($details as $detail): ?>
            <div>
              <dt class="caption text-contrast-medium"><?= $detail->label()->escape() ?></dt>
              <dd class="prose text-sm">
                <?php if ($detail->text()->isNotEmpty()): ?>
                  <?= $detail->text() ?>
                <?php endif ?>
                <?php if ($file = $detail->file()->toFile()): ?>
                  <a href="<?= $file->url() ?>" target="_blank" rel="noopener"><?= $file->filename() ?></a>
                <?php endif ?>
              </dd>
            </div>
          <?php endforeach ?>
        </dl>
      </aside>

      <div class="relative pt-xl pb-5xl lg:pr-3xl lg:border-r lg:border-solid lg:border-contrast-low lg:dark:border-contrast-lower">
        <span class="cross absolute top-0 -right-px max-lg:hidden" aria-hidden="true"></span>

        <div class="prose is-contained max-lg:max-w-prose">
          <?= $page->text()->toBlocks() ?>
        </div>
      </div>
    </div>
  <?php elseif ($page->text()->isNotEmpty()): ?>
    <div class="prose max-w-prose pb-5xl">
      <?= $page->text()->toBlocks() ?>
    </div>
  <?php endif ?>

  <div class="pt-lg border-t border-solid border-contrast-low dark:border-contrast-lower">
    <a href="<?= $page->parent()->url() ?>" class="action-link link-default">
      <span class="i-tabler-arrow-left mr-1" aria-hidden="true"></span>
      <span><?= t('project.allWorks') ?></span>
    </a>
  </div>
</div>
<?php endsnippet() ?>
