<?php

/** @var Kirby\Cms\Blocks|null $blocks */

if (!$blocks || $blocks->isEmpty()) {
  return;
}

snippet('llm/html', ['html' => $blocks->toHtml()]);
