<?php

/** @var \Kirby\Cms\Block $block */

if ($voice = $block->voice()->toListedPage()) {
  snippet('components/voice', ['voice' => $voice, 'isHeadline' => true]);
}
