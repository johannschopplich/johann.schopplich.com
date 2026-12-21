<?php

/** @var \VoicePage $voice */
/** @var bool|null $isHeadline */

$highlightClass = '[&_strong]:text-primary-accent [&_strong]:[font-weight:inherit]';

?>
<?php if ($isHeadline ?? false): ?>
  <figure>
    <div class="px-lg md:px-gutter">
      <blockquote class="headline hyphenate max-w-screen-lg <?= $highlightClass ?>"><?= $voice->quote() ?></blockquote>
    </div>

    <figcaption class="leader pl-lg mt-1 md:pl-gutter">
      <p class="subtext text-contrast-medium"><?= $voice->citation() ?></p>
    </figcaption>
  </figure>
<?php else: ?>
  <figure class="max-w-prose">
    <blockquote class="title hyphenate text-xl <?= $highlightClass ?>"><?= $voice->quote() ?></blockquote>
    <figcaption class="subtext mt-1 text-contrast-medium"><?= $voice->citation() ?></figcaption>
  </figure>
<?php endif ?>
