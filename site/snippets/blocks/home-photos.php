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
  'title' => $photography->title()->escape(),
  'url' => $photography->url(),
  'label' => t('photography.all'),
  'class' => 'mb-lg'
]) ?>

<?php snippet('components/carousel', ['query' => $query], slots: true) ?>
<div class="shrink-0 min-w-0">
  <div class="relative flex items-center justify-center h-$cell-h aspect-[4/5] bg-contrast-lowest">
    <a href="<?= $photography->url() ?>" class="action-link link-default">
      <span class="absolute inset-0" aria-hidden="true"></span>
      <?= t('photography.all') ?><span class="i-tabler-arrow-right ml-1" aria-hidden="true"></span>
    </a>
  </div>
</div>
<?php endsnippet() ?>
