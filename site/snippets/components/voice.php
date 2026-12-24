<?php

/** @var \VoicePage $voice */

?>
<figure class="max-w-prose">
  <blockquote class="title hyphenate text-xl [&_strong]:text-primary-accent [&_strong]:[font-weight:inherit]"><?= $voice->quote() ?></blockquote>
  <figcaption class="subtext mt-1 text-contrast-medium"><?= $voice->citation() ?></figcaption>
</figure>
