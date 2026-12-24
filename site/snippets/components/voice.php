<?php

/** @var \VoicePage $voice */

?>
<figure class="max-w-prose">
  <blockquote class="title text-xl text-balance [&_strong]:text-primary-accent [&_strong]:[font-weight:inherit]"><?= $voice->quote() ?></blockquote>
  <figcaption class="subtext mt-1 text-contrast-medium"><?= $voice->citation() ?></figcaption>
</figure>
