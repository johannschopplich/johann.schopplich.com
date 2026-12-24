<?php

/** @var int[] $years */

?>
<span class="whitespace-nowrap">
  J<?php foreach ($years as $year): ?><a
    href="#<?= $year ?>"
    class="group relative inline-block mx-[0.13em] hover:text-primary-accent md:mx-[0.08em]"
    aria-label="<?= $year ?>"
  >o<span
    class="absolute top-full left-1/2 mt-1 -translate-x-1/2 text-xs/none font-normal font-500 tabular-nums text-contrast-medium group-hover:text-contrast-higher group-hover:text-underline group-hover:decoration-primary-accent"
    style="--un-decoration-thickness: 2px;"
    aria-hidden="true"
  ><span class="max-md:hidden"><?= substr((string) $year, 0, 2) ?></span><span class="md:hidden">’</span><?= substr((string) $year, 2) ?></span></a><?php endforeach ?>hann
</span>
