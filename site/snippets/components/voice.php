<?php

/** @var \VoicePage $voice */
/** @var string|null $class */
/** @var string|null $quoteClass */

?>
<figure class="<?= $class ?? 'max-w-prose' ?>">
  <blockquote class="<?= $quoteClass ?? 'title text-lg' ?> text-balance [&_strong]:text-primary-accent [&_strong]:[font-weight:inherit]"><?= $voice->quote() ?></blockquote>
  <figcaption class="subtext mt-1 text-contrast-medium"><?= $voice->citation() ?></figcaption>
</figure>
