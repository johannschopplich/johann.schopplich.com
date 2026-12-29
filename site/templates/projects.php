<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */
?>

<?php snippet('layouts/default', slots: true) ?>
<div class="px-gutter pt-5xl md:pt-8xl">
  <div class="prose max-w-screen-md">
    <?php foreach ($page->text()->toBlocks() as $block): ?>
      <?php /** @var \Kirby\Cms\Block $block */ ?>
      <?php if ($block->type() === 'heading' && $block->content()->level()->value() === 'h1'): ?>
        <h1 class="headline [--un-decoration-offset:max(2px,0.1em)]"><?= $block->text()->permalinksToUrls() ?></h1>
      <?php else: ?>
        <div class="brand-links max-w-prose">
          <?= $block->type() === 'text' ? $block->text()->permalinksToUrls()->withBrandIcons() : $block ?>
        </div>
      <?php endif ?>
    <?php endforeach ?>
  </div>
</div>

<div class="h-section"></div>

<div class="pb-8xl space-y-section">
  <?php foreach ($children = $page->children()->listed() as $project): ?>
    <?php /** @var \ProjectPage $project */ ?>
    <div>
      <div class="relative px-gutter pb-lg max-lg:flex max-lg:flex-col">
        <div class="title text-2xl max-lg:contents lg:leader">
          <h2>
            <a
              href="<?= $project->url() ?>"
              class="link-default">
              <span class="absolute inset-0 z-1" aria-hidden="true"></span>
              <?= $project->title()->escape() ?>
            </a>
          </h2>

          <p class="text-theme-base max-lg:order-1 max-lg:mt-3 lg:leader-label">
            <span class="subtext font-normal max-lg:leader lg:relative lg:top-$un-leader-rise">
              <?= $project->subtitle()->escape() ?><span class="max-lg:hidden">,</span>
              <span class="leader-end"><?= $project->years() ?></span>
            </span>
          </p>
        </div>

        <?php if ($project->description()->isNotEmpty()): ?>
          <div class="prose mt-2 max-w-prose text-sm text-pretty text-contrast-medium">
            <p><?= esc($project->descriptionWithoutEmoji()) ?></p>
          </div>
        <?php endif ?>
      </div>

      <?php snippet('components/carousel', [
        'query' => $project->galleryImages(),
        'height' => $project->galleryHeight()->value(),
        'label' => $project->title()->value()
      ], slots: true) ?>
        <?php slot('footer') ?>
          <a href="<?= $project->url() ?>" class="action-link link-default md:my-0 md:w-full">
            <span><?= t('project.more') ?></span>
            <span class="sr-only">: <?= $project->title()->escape() ?></span>
            <span class="i-tabler-arrow-right ml-1" aria-hidden="true"></span>
          </a>
        <?php endslot() ?>
      <?php endsnippet() ?>
    </div>
  <?php endforeach ?>
</div>
<?php endsnippet() ?>
