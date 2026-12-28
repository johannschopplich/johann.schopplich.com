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
      <div class="relative px-gutter pb-lg">
        <div class="lg:flex lg:gap-3 lg:items-baseline">
          <h2 class="title text-2xl lg:leader lg:flex-1">
            <a
              href="<?= $project->url() ?>"
              class="link-default">
              <span class="absolute inset-0" aria-hidden="true"></span>
              <?= $project->title()->escape() ?>
            </a>
          </h2>

          <p class="subtext max-lg:leader lg:whitespace-nowrap">
            <?= $project->subtitle()->escape() ?><span class="max-lg:hidden">,</span>
            <span class="leader-end"><?= $project->years() ?></span>
          </p>
        </div>

        <?php if ($project->description()->isNotEmpty()): ?>
          <div class="prose mt-3 max-w-prose text-sm text-pretty text-contrast-medium lg:mt-2">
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
