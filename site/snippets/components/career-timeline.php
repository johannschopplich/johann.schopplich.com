<?php

/** @var \ProfilePage $page */
/** @var \Kirby\Cms\Structure $entries */

// Positions on the axis are fractional years: a bar starts with the first
// day of its first month and ends with the last day of its last one.
$stages = [];

foreach ($entries as $entry) {
  $from = $entry->from()->toDate();
  $to = $entry->to()->isNotEmpty() ? $entry->to()->toDate() : time();

  $stages[] = [
    'entry' => $entry,
    'start' => (int) date('Y', $from) + ((int) date('n', $from) - 1) / 12,
    'end' => (int) date('Y', $to) + (int) date('n', $to) / 12,
    'isCurrent' => $entry->to()->isEmpty()
  ];
}

$axisStart = (int) floor(min(array_column($stages, 'start')));
$axisEnd = max((int) date('Y') + 1, (int) ceil(max(array_column($stages, 'end'))));
$span = $axisEnd - $axisStart;
$percent = fn (float $year) => sprintf('%.2F%%', ($year - $axisStart) / $span * 100);
$yearLines = 'background-image: repeating-linear-gradient(to right, var(--un-color-contrast-lower) 0 1px, transparent 1px calc(100% / ' . $span . '));';

$barClass = fn (array $stage) => match (true) {
  $stage['isCurrent'] => 'bg-primary-accent',
  // The last entry is the degree.
  $stage['entry']->isLast() => 'bg-theme-background bg-[image:repeating-linear-gradient(-45deg,var(--un-color-contrast-soft)_0_1px,transparent_1px_6px)] border-1 border-solid border-contrast-medium',
  default => 'bg-contrast-lower border-1 border-solid border-current'
};

?>
<div class="[--label-w:0px] lg:[--label-w:17rem]">
  <div
    class="sticky top-[calc(var(--un-header-height,3.2rem)_-_1px)] z-10 flex py-xs pl-$label-w bg-theme-background border-b border-solid border-theme-border"
    aria-hidden="true"
  >
    <?php foreach (range($axisStart, $axisEnd - 1) as $year): ?>
      <span class="caption flex-1 text-contrast-medium tabular-nums">
        <span class="max-md:hidden"><?= $year ?></span>
        <span class="md:hidden"><?= $year % 2 === 0 ? '’' . substr((string) $year, 2) : '' ?></span>
      </span>
    <?php endforeach ?>
  </div>

  <?php /* Keeps focused links clear of the sticky years. */ ?>
  <ol class="space-y-8xl [&_a]:scroll-mt-12">
    <?php foreach ($stages as $stage): ?>
      <?php
      $entry = $stage['entry'];
      // A bar in the right half of the axis has no room for its period to the right of its start.
      $isPeriodFlipped = $stage['start'] > $axisStart + $span / 2;
      ?>
      <li class="pt-xl not-first:border-t not-first:border-solid not-first:border-theme-border">
        <div class="lg:grid lg:grid-cols-[var(--label-w)_1fr] lg:items-start">
          <div class="relative pr-lg max-lg:mb-xs">
            <h3 class="title text-lg">
              <?php if ($entry->url()->isNotEmpty()): ?>
                <a href="<?= $entry->url() ?>" class="link-default" target="_blank">
                  <span class="absolute inset-0" aria-hidden="true"></span>
                  <?= brandIcon($entry->url()->value(), 'brand-icon') . $entry->company()->escape() ?>
                </a>
              <?php else: ?>
                <?= $entry->company()->escape() ?>
              <?php endif ?>
            </h3>
            <p class="subtext mt-1 text-contrast-medium">
              <?= $entry->role()->escape() ?>
            </p>
          </div>

          <div class="lg:mt-1.5">
            <div class="relative h-[0.875rem]" aria-hidden="true">
              <?php // On `lg`, the year lines reach up to the line that opens the entry: the axis for the first one. ?>
              <div class="absolute inset-x-0 -top-1.5 -bottom-1.5 lg:top-[calc(-1_*_var(--spacing-xl)_-_0.375rem)]" style="<?= $yearLines ?>"></div>
              <div
                class="absolute inset-y-0 <?= $barClass($stage) ?>"
                style="left: <?= $percent($stage['start']) ?>; width: calc(<?= $percent($stage['end']) ?> - <?= $percent($stage['start']) ?>);"
              ></div>
            </div>

            <?php // On `lg`, the period shares a line with the role. ?>
            <div class="relative mt-1 h-[1.125rem] lg:mt-2">
              <p
                class="caption absolute text-contrast-medium whitespace-nowrap <?php e($isPeriodFlipped, '-translate-x-full') ?>"
                style="left: <?= $percent($isPeriodFlipped ? $stage['end'] : $stage['start']) ?>;"
              >
                <?= $page->careerPeriod($entry) ?>
              </p>
            </div>
          </div>
        </div>

        <div class="mt-lg pl-$label-w">
          <?php if ($entry->summary()->isNotEmpty()): ?>
            <div class="prose max-w-prose text-sm">
              <p><?= $entry->summary()->permalinksToUrls() ?></p>
            </div>
          <?php endif ?>

          <?php if (($facts = $entry->facts()->toStructure())->isNotEmpty()): ?>
            <div class="overflow-hidden mt-lg border-y border-solid border-theme-border">
              <div class="tile-grid grid-cols-2 xl:grid-cols-4">
                <?php foreach ($facts as $fact): ?>
                  <div class="tile">
                    <p class="caption mb-[1px] text-contrast-medium"><?= $fact->label()->escape() ?></p>
                    <p class="title mb-xs text-2xl tabular-nums"><?= $fact->value()->escape() ?></p>
                    <?php if ($fact->description()->isNotEmpty()): ?>
                      <div class="prose text-sm text-contrast-medium">
                        <p><?= $fact->description() ?></p>
                      </div>
                    <?php endif ?>
                  </div>
                <?php endforeach ?>
              </div>
            </div>
          <?php endif ?>

          <?php if ($entry->description()->isNotEmpty()): ?>
            <div class="prose mt-lg max-w-prose text-sm">
              <?= $entry->description()->permalinksToUrls() ?>
            </div>
          <?php endif ?>

          <?php if ($voice = $entry->voice()->toListedPage()): ?>
            <div class="mt-lg">
              <?php snippet('components/voice', ['voice' => $voice]) ?>
            </div>
          <?php endif ?>
        </div>
      </li>
    <?php endforeach ?>
  </ol>
</div>
