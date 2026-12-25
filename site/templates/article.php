<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */

snippet('layouts/default', slots: true);

snippet('sections/text-section');
echo '<div class="section-divider"></div>';
snippet('components/article-tiles', [
  'title' => t('articles.popular'),
  'query' => $kirby->collection('popularArticles')->not($page)
]);
echo '<div class="pb-8xl"></div>';

endsnippet();
