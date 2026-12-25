<?php

/** @var array $packages */

// Maps a weekly download series onto a 0–100 viewBox, normalized to the
// series' own peak so every curve fills its tile regardless of scale. The
// factor 90 leaves headroom above the peak.
$sparklinePoints = function (array $weeklyDownloads): string {
  $peak = max($weeklyDownloads) ?: 1;
  $lastIndex = max(count($weeklyDownloads) - 1, 1);
  $points = [];

  foreach ($weeklyDownloads as $index => $downloads) {
    $points[] = round($index / $lastIndex * 100, 2) . ',' . round(100 - $downloads / $peak * 90, 2);
  }

  return implode(' ', $points);
};

?>
<div class="tile-grid sm:grid-cols-3">
  <?php foreach ($packages as $package): ?>
    <?php $sparkline = $sparklinePoints($package['weeklyDownloads']) ?>
    <div class="group tile">
      <p class="caption mb-[1px] text-contrast-medium">
        <?= t('packages.downloads') ?>
      </p>

      <div class="relative mb-lg">
        <svg class="absolute inset-0 w-full h-full text-primary-accent" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
          <polygon points="0,100 <?= $sparkline ?> 100,100" class="opacity-20 transition-opacity group-hover:opacity-35" fill="currentColor" />
          <polyline points="<?= $sparkline ?>" class="opacity-40 transition-opacity group-hover:opacity-100" fill="none" stroke="currentColor" stroke-width="1.5" vector-effect="non-scaling-stroke" />
        </svg>
        <p class="title relative text-4xl tabular-nums"><?= formatCount($package['monthlyDownloads']) ?></p>
      </div>

      <h3 class="subtext">
        <a
          href="<?= esc($package['url']) ?>"
          target="_blank"
          class="link-default">
          <span class="absolute inset-0" aria-hidden="true"></span>
          <?= esc($package['name']) ?>
        </a>
      </h3>

      <div class="prose text-sm text-contrast-medium">
        <p><?= $package['description'] ?></p>
      </div>
    </div>
  <?php endforeach ?>
</div>
