<?php

/** @var array<int, array<array<string, mixed>>> $rowsByYear */

?>
<div class="px-gutter">
  <?php // A flex gap skips a year that the kind filter hides. ?>
  <div class="max-lg:flex max-lg:flex-col max-lg:gap-5xl lg:border-b lg:border-solid lg:border-theme-border">
    <?php foreach ($rowsByYear as $year => $rows): ?>
      <section
        id="<?= $year ?>"
        class="relative max-lg:scroll-mt-xl lg:grid lg:grid-cols-[12rem_minmax(0,1fr)] lg:border-t lg:border-solid lg:border-theme-border"
      >
        <?php // Below `lg`, the year covers the line of the row that follows it. ?>
        <div class="max-lg:relative max-lg:z-1 max-lg:bg-theme-background lg:pt-xl">
          <h2 class="title text-2xl/none tabular-nums max-lg:leader md:text-3xl/none lg:sticky lg:top-[calc(var(--un-header-height,3.2rem)_+_var(--spacing-xl))] lg:pb-lg">
            <?= $year ?>
          </h2>
        </div>

        <div class="relative lg:border-l lg:border-solid lg:border-theme-border">
          <span class="cross absolute top-0 left-0 z-1 max-lg:hidden" aria-hidden="true"></span>

          <?php foreach ($rows as $row): ?>
            <?php snippet('components/year-row', $row) ?>
          <?php endforeach ?>
        </div>
      </section>
    <?php endforeach ?>
  </div>
</div>
