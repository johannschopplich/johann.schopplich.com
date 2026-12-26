<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \ChroniclePage $page */

$kinds = [
  'all' => t('chronicle.all'),
  'work' => t('chronicle.work'),
  'articles' => page('blog')->title()->escape(),
  'projects' => page('projects')->title()->escape(),
  'photos' => page('photography')->title()->escape()
];

?>

<?php snippet('layouts/default', slots: true) ?>
<div class="pt-5xl pb-8xl md:pt-8xl">
  <div class="flex flex-wrap gap-x-5xl gap-y-lg justify-between items-baseline px-gutter pb-5xl">
    <h1 class="headline">
      <?= $page->title()->escape() ?>
    </h1>

    <fieldset class="flex flex-wrap gap-x-lg gap-y-1">
      <legend class="sr-only"><?= t('chronicle.show') ?></legend>
      <?php foreach ($kinds as $kind => $label): ?>
        <label class="
          caption [--un-decoration-thickness:2px] [--un-decoration-offset:0.3em] relative text-contrast-medium cursor-pointer
          hover:text-contrast-higher hover:text-underline hover:decoration-primary-accent
          has-[:checked]:text-contrast-higher has-[:checked]:text-underline has-[:checked]:decoration-primary-accent
          has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2
        ">
          <input type="radio" name="kind" value="<?= $kind ?>" class="sr-only" autocomplete="off" <?php e($kind === 'all', 'checked') ?>>
          <?= $label ?>
        </label>
      <?php endforeach ?>
    </fieldset>
  </div>

  <?php snippet('components/year-list', ['rowsByYear' => $page->rowsByYear()]) ?>
</div>
<?php endsnippet() ?>
