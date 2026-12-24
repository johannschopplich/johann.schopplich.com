<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */

snippet('layouts/default', slots: true);

echo '<div class="pb-8xl">';
snippet('sections/text-section');
echo '</div>';

endsnippet();
