<?php

/** @var \VoicePage $voice */

$source = $voice->source()->value();

if ($source !== '' && $voice->link()->isNotEmpty()) {
  $source = '[' . $source . '](<' . $voice->link()->value() . '>)';
}

?>
> <?= $voice->quoted($voice->text()->value()) . "\n" ?>
>
> – <?= implode(' · ', array_filter([$voice->byline(), $source])) ?>
