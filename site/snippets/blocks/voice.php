<?php

/** @var \Kirby\Cms\Block $block */

$voice = $block->voice()->toListedPage();

if (!$voice) {
  return;
}

snippet('components/voice', [
  'voice' => $voice,
  'class' => 'dot-field px-gutter py-5xl border-y border-theme-border md:py-[5rem]',
  'quoteClass' => 'headline'
]);
