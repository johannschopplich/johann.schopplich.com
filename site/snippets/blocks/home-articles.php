<?php

/** @var \Kirby\Cms\App $kirby */

snippet('components/article-tiles', [
  'title' => t('articles.latest'),
  'query' => $kirby->collection('articles')->paginate(4)
]);
