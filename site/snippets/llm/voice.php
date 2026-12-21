<?php

/** @var \VoicePage $voice */

$toQuote = fn (string $html) => str_replace("\n", "\n> ", snippet('llm/html', ['html' => $html], true));

?>
> <?= $toQuote($voice->quote()) . "\n" ?>
>
> – <?= $toQuote($voice->citation()) ?>
