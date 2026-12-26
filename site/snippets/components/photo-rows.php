<?php

/** @var array<int, \Kirby\Cms\Files> $photosByYear */

// Target width-to-height ratios of a row, for the breakpoints in `$photoClass`.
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

// The photos of a row share its width by their aspect ratio, so all get the same height.
// The `0.1px` keeps rounding from pushing the last photo into the next row.
$photoClass = 'w-full md:[--share:var(--share-md)] md:[--gap-count:var(--gap-count-md)] md:w-[calc((100%-var(--gap-count)*var(--spacing-lg))*var(--share)-0.1px)] lg:[--share:var(--share-lg)] lg:[--gap-count:var(--gap-count-lg)] 2xl:[--share:var(--share-2xl)] 2xl:[--gap-count:var(--gap-count-2xl)]';

?>
<div class="flex flex-wrap gap-x-lg gap-y-5xl items-start md:gap-y-lg" data-label-zoom="<?= t('zoom.open') ?>" data-label-close="<?= t('zoom.close') ?>">
  <?php foreach ($photos as $index => $photo): ?>
    <figure <?= attr([
      'id' => $anchors[$index] ?? null,
      // A jump to the first year shows the chapter's heading, too.
      'class' => ($index === 0 ? 'scroll-mt-16 ' : '') . $photoClass,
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
        class="w-full"
        style="aspect-ratio: <?= $photo->width() ?>/<?= $photo->height() ?>"
        alt="<?= $photo->alt()->or('')->escape() ?>"
      >

      <?php if ($photo->caption()->isNotEmpty()): ?>
        <figcaption class="prose px-2 py-2 text-xs/dense font-500 text-center">
          <?= $photo->caption()->permalinksToUrls() ?>
        </figcaption>
      <?php endif ?>
    </figure>
  <?php endforeach ?>
</div>
