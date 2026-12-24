<?php

/** @var \Kirby\Cms\Block $block */

snippet('components/masonry', [
  'query' => $block->images()->toFiles()
]);
