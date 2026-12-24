<?php

/** @var array<int, array<array<string, mixed>>> $rowsByYear `year-row` data keyed by year */

?>
<div class="px-gutter">
  <div class="border-b border-solid border-contrast-low dark:border-contrast-lower">
    <?php foreach ($rowsByYear as $year => $rows): ?>
      <section
        id="<?= $year ?>"
        class="relative scroll-mt-[var(--un-header-height,3.2rem)] border-t border-solid border-contrast-low dark:border-contrast-lower lg:grid lg:grid-cols-[12rem_minmax(0,1fr)]"
      >
        <span class="cross absolute top-0 left-[12rem] z-1 max-lg:hidden" aria-hidden="true"></span>

        <?php // Below `lg`, the year covers the line of the row that follows it. ?>
        <div class="pt-lg max-lg:relative max-lg:z-1 max-lg:bg-theme-background">
          <h2 class="title pb-lg text-2xl/none tabular-nums md:text-3xl/none lg:sticky lg:top-[calc(var(--un-header-height,3.2rem)_+_var(--spacing-lg))]">
            <?= $year ?>
          </h2>
        </div>

        <div class="lg:border-l lg:border-solid lg:border-contrast-low lg:dark:border-contrast-lower">
          <?php foreach ($rows as $row): ?>
            <?php snippet('components/year-row', $row) ?>
          <?php endforeach ?>
        </div>
      </section>
    <?php endforeach ?>
  </div>
</div>
