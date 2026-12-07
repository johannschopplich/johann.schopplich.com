<?php

return function (ArticlesPage $page) {
    return [
        'query' => $page->paginated()
    ];
};
