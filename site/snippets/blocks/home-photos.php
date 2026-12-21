<?php

$photography = page('photography');

if (!$photography) {
  return;
}

$query = $photography
  ->files()
  ->shuffle()
  ->filterBy('ratio', '<', '1')
  ->limit(5);

?>
<?php snippet('components/section-head', [
  'title' => t('photography'),
  'url' => $photography->url(),
  'label' => t('photography.more'),
  'marginClass' => 'mb-3xl'
]) ?>

<?php snippet('components/carousel', ['query' => $query], slots: true) ?>
<div class="shrink-0 min-w-0">
  <div class="relative flex items-center justify-center h-$cell-h aspect-[4/5] bg-contrast-lowest outline outline-1 -outline-offset-2 outline-transparent hover:outline-current">
    <a href="<?= $photography->url() ?>" class="action-link link-default">
      <span class="absolute inset-0" aria-hidden="true"></span>
      <?= t('photography.more') ?><span class="i-tabler-arrow-right ml-1" aria-hidden="true"></span>
    </a>
  </div>
</div>
<?php endsnippet() ?>
