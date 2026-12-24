<?php

/** @var array<int, \Kirby\Cms\Files> $photosByYear */

// Target width-to-height ratios of a row, for the breakpoints in `photo-rows.css`.
$rowRatios = ['md' => 2, 'lg' => 3.2, '2xl' => 4];

$photos = [];
$anchors = [];

foreach ($photosByYear as $year => $yearPhotos) {
  $anchors[count($photos)] = $year;
  array_push($photos, ...$yearPhotos->values());
}

// An unreadable image has a ratio of 0.
$ratios = array_map(fn ($photo) => $photo->ratio() ?: 1, $photos);
$styles = array_fill(0, count($photos), '');

foreach ($rowRatios as $breakpoint => $rowRatio) {
  // The cheapest way to break the first `$end` photos into rows, for each `$end`.
  $breaks = [['cost' => 0, 'start' => 0]];

  for ($end = 1; $end <= count($photos); $end++) {
    $ratioSum = 0;

    for ($start = $end - 1; $start >= 0; $start--) {
      $ratioSum += $ratios[$start];
      $cost = $breaks[$start]['cost'] + log($ratioSum / $rowRatio) ** 2;

      if ($cost < ($breaks[$end]['cost'] ?? INF)) {
        $breaks[$end] = compact('cost', 'start');
      }
    }
  }

  for ($end = count($photos); $end > 0; $end = $start) {
    $start = $breaks[$end]['start'];
    $ratioSum = array_sum(array_slice($ratios, $start, $end - $start));

    for ($index = $start; $index < $end; $index++) {
      $share = round($ratios[$index] / $ratioSum, 5);
      $gapCount = $end - $start - 1;
      $styles[$index] .= "--share-{$breakpoint}:{$share};--gap-count-{$breakpoint}:{$gapCount};";
    }
  }
}

?>
<div class="photo-rows" data-label-zoom="<?= t('zoom.open') ?>" data-label-close="<?= t('zoom.close') ?>">
  <?php foreach ($photos as $index => $photo): ?>
    <figure <?= attr([
      'id' => $anchors[$index] ?? null,
      'class' => match (true) {
        // A jump to the first year shows the chapter's heading, too.
        $index === 0 => 'scroll-mt-[calc(var(--un-header-height,3.2rem)_+_4rem)]',
        isset($anchors[$index]) => 'scroll-mt-[var(--un-header-height,3.2rem)]',
        default => null
      },
      'style' => $styles[$index]
    ]) ?>>
      <img
        data-thumbhash="<?= $photo->thumbhash() ?>"
        loading="lazy"
        data-srcset="<?= $photo->srcset() ?>"
        data-sizes="auto"
        data-zoomable
        width="<?= $photo->width() ?>"
        height="<?= $photo->height() ?>"
        class="w-full h-auto"
        style="aspect-ratio: <?= $photo->width() ?>/<?= $photo->height() ?>"
        alt="<?= $photo->alt()->or('')->escape() ?>"
      >

      <?php if ($photo->caption()->isNotEmpty()): ?>
        <figcaption class="content prose px-2 py-2 text-xs/dense font-500 text-center">
          <?= $photo->caption() ?>
        </figcaption>
      <?php endif ?>
    </figure>
  <?php endforeach ?>
</div>
