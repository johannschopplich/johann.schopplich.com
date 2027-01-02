<?php

use Kirby\Cms\App;
use Kirby\Cms\File;
use Kirby\Cms\Page;
use Kirby\Cms\User;
use Kirby\Cms\Users;
use Kirby\Content\Field;

return [

    'debug' => env('KIRBY_DEBUG', false),

    'content' => [
        'fileRedirects' => fn (File $file) =>
            in_array($file->extension(), ['pdf', 'zip'], true)
    ],

    'routes' => require __DIR__ . '/routes.php',

    'languages' => [
        'detect' => true
    ],

    'panel' => [
        'install' => env('KIRBY_PANEL_INSTALL', false),
        'slug' => env('KIRBY_PANEL_SLUG', 'panel')
    ],

    'cache' => [
        'pages' => [
            'active' => env('KIRBY_CACHE', false),
            'ignore' => fn (Page $page) => $page->kirby()->user() !== null
        ]
    ],

    'thumbs' => [
        'format' => 'webp',
        'quality' => 85,
        'presets' => [
            'default' => ['format' => 'webp', 'quality' => 85],
            'thumbnail' => ['width' => 1200],
            'tile' => ['width' => 640, 'height' => 400, 'crop' => true]
        ],
        'srcsets' => [
            'default' => [
                390, // iPhone 12/13/14
                430, // iPhone 15 Pro Max
                780, // iPhone 12/13/14 @2x
                860, // iPhone 15 Pro Max @2x
                1170, // iPhone 12/13/14 @3x
                1366, // Common laptop resolution
                1440, // MacBook, many modern laptops
                1920, // Full HD
                2580, // iPhone 15 Pro Max @3x
                2880, // MacBook @2x
            ],
            'tile' => [
                '640w' => ['width' => 640, 'height' => 400, 'crop' => true],
                '1280w' => ['width' => 1280, 'height' => 800, 'crop' => true]
            ]
        ]
    ],

    'kql' => [
        'auth' => 'bearer',
        'classes' => [
            'blocked' => [
                User::class,
                Users::class
            ]
        ],
        'methods' => [
            'blocked' => [
                App::class . '::user',
                App::class . '::users',
                Field::class . '::toUser',
                Field::class . '::toUsers'
            ]
        ]
    ],

    'headless' => [
        'token' => env('KIRBY_HEADLESS_API_TOKEN')
    ],

    'johannschopplich.helpers' => [
        'redirects' => require __DIR__ . '/redirects.php',
        'meta' => [
            'defaults' => require __DIR__ . '/meta.php'
        ],
        'robots' => [
            'enabled' => true
        ],
        'sitemap' => [
            'enabled' => true,
            'exclude' => [
                'templates' => [
                    'error',
                    'linktree',
                    'voices',
                    'voice'
                ]
            ]
        ]
    ],

    'johannschopplich.copilot' => [
        'provider' => 'google',
        'providers' => [
            'google' => [
                'model' => 'gemini-3-flash-preview',
                'apiKey' => env('GOOGLE_API_KEY', 'YOUR_API_KEY')
            ]
        ],
        'completion' => false,
        'agents' => true
    ]

];
