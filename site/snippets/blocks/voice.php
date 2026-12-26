<?php

/** @var \Kirby\Cms\Block $block */

$voice = $block->voice()->toListedPage();

if (!$voice) {
  return;
}

?>
<?php // The halo keeps the dots off the letters. ?>
<figure class="
  [--halo:var(--un-color-background)] relative isolate px-gutter py-5xl border-y border-solid border-theme-border
  [text-shadow:0_0_3px_var(--halo),0_0_3px_var(--halo),0_0_5px_var(--halo),0_0_5px_var(--halo),0_0_8px_var(--halo),0_0_8px_var(--halo)]
  before:content-empty before:absolute before:inset-0 before:-z-1 before:bg-contrast-soft before:[mask:var(--un-dots)_0_0/7px_7px] before:opacity-60
  md:py-[5rem]
">
  <blockquote class="headline text-balance [&_strong]:text-primary-accent [&_strong]:[font-weight:inherit]"><?= $voice->quote() ?></blockquote>
  <figcaption class="subtext mt-1 text-contrast-medium"><?= $voice->citation() ?></figcaption>
</figure>
