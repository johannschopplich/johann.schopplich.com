<?php

/** @var \Kirby\Cms\App $kirby */

snippet('components/article-tiles', [
  'title' => page('blog')->title()->escape(),
  'query' => $kirby->collection('articles')->limit(4)
]);
