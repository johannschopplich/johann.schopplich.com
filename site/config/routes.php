<?php

use Kirby\Http\Response;

return [
    // Voices show only where a page picks them.
    [
        'pattern'  => ['voices', 'voices\.(:any)', 'voices/(:any)'],
        'language' => '*',
        'action'   => fn () => false
    ],
    [
        'pattern' => 'feeds/(:alpha)',
        'method'  => 'GET',
        'action'  => function ($type) {
            if (!in_array($type, ['rss', 'json'], true)) {
                return false;
            }

            $content = kirby()->cache('pages')->getOrSet(
                'feed-' . $type,
                function () use ($type) {
                    $items = collection('articles')->limit(10);

                    $data = [
                        'url' => site()->url(),
                        'feedurl' => url("feeds/{$type}"),
                        'title' => t('feed.title'),
                        'description' => t('feed.description'),
                        'titlefield' => 'title',
                        'datefield' => 'published',
                        'textfield' => 'text',
                        'modified' => $items->count()
                            ? $items->first()->modified('r', 'date')
                            : site()->homePage()->modified('r', 'date'),
                        'items' => $items
                    ];

                    return trim(snippet("feed/{$type}", $data, true));
                }
            );

            $contentType = match ($type) {
                'rss' => 'application/xml',
                'json' => 'application/json',
            };

            return new Response(
                $content,
                $contentType
            );
        }
    ]
];
