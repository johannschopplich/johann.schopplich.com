<?php

/** @var \Kirby\Cms\Block $block */

$voice = $block->voice()->toListedPage();

if (!$voice) {
  return;
}

?>
<figure class="dot-field px-gutter py-5xl border-y border-solid border-theme-border md:py-[5rem]">
  <blockquote class="headline text-balance [&_strong]:text-primary-accent [&_strong]:[font-weight:inherit]"><?= $voice->quote() ?></blockquote>
  <figcaption class="subtext mt-1 text-contrast-medium"><?= $voice->citation() ?></figcaption>
</figure>
