<?php

use JohannSchopplich\Website\GalleryImageBlock;
use JohannSchopplich\Website\HomePackagesBlock;
use JohannSchopplich\Website\ImageBlock;
use Kirby\Cms\App;
use Kirby\Cms\Html;
use Kirby\Cms\Page;
use Kirby\Http\Remote;
use Kirby\Toolkit\Str;

load([
    'JohannSchopplich\\Website\\GalleryImageBlock' => 'classes/GalleryImageBlock.php',
    'JohannSchopplich\\Website\\HomePackagesBlock' => 'classes/HomePackagesBlock.php',
    'JohannSchopplich\\Website\\ImageBlock' => 'classes/ImageBlock.php',
    'JohannSchopplich\\Website\\RemoteImage' => 'classes/RemoteImage.php'
], __DIR__);

App::plugin('johannschopplich/website', [
    'options' => [
        'cache.npm' => true,
        'cache.remote-images' => true
    ],
    'blockModels' => [
        'gallery-image' => GalleryImageBlock::class,
        'home-packages' => HomePackagesBlock::class,
        'image' => ImageBlock::class
    ],
    'siteMethods' => [
        'npmDownloadStats' => function (array $packageNames): array {
            $cache = $this->kirby()->cache('johannschopplich.website.npm');

            // Sorted so the key ignores listing order and all languages share one entry.
            sort($packageNames);
            $cacheKey = 'stats-' . sha1(implode(',', $packageNames));

            $fetch = function () use ($packageNames): array {
                $stats = [];

                foreach ($packageNames as $packageName) {
                    try {
                        $response = Remote::get(
                            'https://api.npmjs.org/downloads/range/last-year/' . $packageName,
                            ['timeout' => 5]
                        );
                        $dailyDownloads = $response->code() === 200
                            ? array_column($response->json()['downloads'] ?? [], 'downloads')
                            : [];
                    } catch (Throwable) {
                        $dailyDownloads = [];
                    }

                    if ($dailyDownloads === []) {
                        continue;
                    }

                    // The API range ends mid-week, so a trailing partial chunk
                    // would fake a download cliff at the end of the sparkline.
                    $weeklyDownloads = array_map('array_sum', array_chunk($dailyDownloads, 7));
                    if (count($dailyDownloads) % 7 !== 0) {
                        array_pop($weeklyDownloads);
                    }

                    $stats[$packageName] = [
                        'monthlyDownloads' => array_sum(array_slice($dailyDownloads, -30)),
                        'weeklyDownloads' => $weeklyDownloads
                    ];
                }

                return $stats;
            };

            $store = function (array $stats) use ($cache, $cacheKey, $packageNames): void {
                if (count($stats) === count($packageNames)) {
                    $cache->set($cacheKey, [
                        'fetchedAt' => time(),
                        'stats' => $stats
                    ]);
                }
            };

            $cachedEntry = $cache->get($cacheKey);

            if (is_array($cachedEntry) && isset($cachedEntry['fetchedAt'], $cachedEntry['stats'])) {
                // Stale-while-revalidate: refresh week-old stats once the response is flushed.
                if ($cachedEntry['fetchedAt'] < time() - 60 * 60 * 24 * 7) {
                    afterResponse(fn () => $store($fetch()));
                }

                return $cachedEntry['stats'];
            }

            $stats = $fetch();
            $store($stats);

            return $stats;
        },
        // Google doesn't resolve a bare `@id` to a node on another page, so every
        // page emits the full Person and references it by this language-stable `@id`.
        'personId' => function (): string {
            return rtrim($this->kirby()->url('index'), '/') . '/#person';
        },
        'personReference' => function (): array {
            return ['@id' => $this->personId()];
        },
        'person' => function (): array {
            $person = [
                '@type' => 'Person',
                '@id' => $this->personId(),
                'name' => 'Johann Schopplich',
                'url' => rtrim($this->kirby()->url('index'), '/') . '/',
                'jobTitle' => 'Lead Software Engineer',
                'worksFor' => [
                    '@type' => 'Organization',
                    'name' => 'Finanzfluss',
                    'url' => 'https://www.finanzfluss.de/'
                ],
                'alumniOf' => [
                    '@type' => 'CollegeOrUniversity',
                    'name' => 'University of Greifswald',
                    'url' => 'https://www.uni-greifswald.de/'
                ],
                'sameAs' => [
                    'https://github.com/johannschopplich',
                    'https://www.linkedin.com/in/johann-schopplich/',
                    'https://www.instagram.com/johannschopplich/',
                    'https://x.com/jschopplich'
                ],
                'knowsAbout' => [
                    'Web Development',
                    'Frontend Architecture',
                    'TypeScript',
                    'Vue.js',
                    'Nuxt',
                    'React',
                    'Design Systems',
                    'Open Source Software',
                    'Laravel',
                    'Flutter',
                    'Cloudflare Workers',
                    'Kirby CMS'
                ]
            ];

            if ($this->description()->isNotEmpty()) {
                $person['description'] = $this->description()->value();
            }

            $aboutPage = $this->find('about');
            $portrait = ($aboutPage?->thumbnail()->toFile() ?? $aboutPage?->image())?->thumb('thumbnail');
            if ($portrait) {
                $person['image'] = [
                    '@type' => 'ImageObject',
                    'url' => $portrait->url(),
                    'width' => $portrait->width(),
                    'height' => $portrait->height()
                ];
            }

            return $person;
        },
        'webSiteId' => function (): string {
            return rtrim($this->kirby()->url('index'), '/') . '/#website';
        },
        'webSiteReference' => function (): array {
            return ['@id' => $this->webSiteId()];
        }
    ],
    'pageMethods' => [
        // Each translation is its own WebPage, so these `@id`s use the language URL.
        'webPageId' => function (): string {
            return $this->url() . '#webpage';
        },
        'breadcrumbId' => function (): string {
            return $this->url() . '#breadcrumb';
        },
        'breadcrumbList' => function (): array {
            $home = $this->site()->homePage();

            $crumbs = $this->is($home) ? [] : [$home];
            foreach ($this->parents()->flip() as $ancestor) {
                if (!$ancestor->is($home)) {
                    $crumbs[] = $ancestor;
                }
            }
            $crumbs[] = $this;

            $items = [];
            $position = 1;
            foreach ($crumbs as $crumb) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $position++,
                    'name' => $crumb->title()->value(),
                    'item' => $crumb->url()
                ];
            }

            return [
                '@id' => $this->breadcrumbId(),
                'itemListElement' => $items
            ];
        },
        'hasMarkdownRepresentation' => function (): bool {
            return $this->kirby()->template($this->template()->name(), 'md')->exists();
        },
        'markdownUrl' => function (): string {
            if (!$this->hasMarkdownRepresentation()) {
                return $this->url();
            }

            // Kirby resolves `/en/home.md` for the home page, but not `/en.md`.
            return $this->url() . ($this->isHomePage() ? '/' . $this->slug() : '') . '.md';
        }
    ],
    'fieldMethods' => [
        // `toPages()` resolves drafts too.
        'toListedPages' => function (\Kirby\Content\Field $field): \Kirby\Cms\Pages {
            return $field->toPages()->listed();
        },
        'toListedPage' => function (\Kirby\Content\Field $field): \Kirby\Cms\Page|null {
            return $field->toListedPages()->first();
        },
        'toLocalizedDate' => function (
            \Kirby\Content\Field $field,
            int $dateType = IntlDateFormatter::LONG,
            int $timeType = IntlDateFormatter::NONE,
            string|null $pattern = null
        ): string|null {
            static $formatters = [];
            $locale = App::instance()->languageCode() ?? 'en';
            $key = "{$locale}:{$dateType}:{$timeType}:{$pattern}";
            $formatters[$key] ??= new IntlDateFormatter($locale, $dateType, $timeType, pattern: $pattern);

            return $field->toDate($formatters[$key]);
        },
        // Puts the brand icon in front of the text of each link that has one.
        'withBrandIcons' => function (\Kirby\Content\Field $field): \Kirby\Content\Field {
            return $field->value(fn ($html) => preg_replace_callback(
                '~<a href="([^"]+)"[^>]*>~',
                fn ($match) => $match[0] . brandIcon($match[1], 'brand-icon'),
                $html ?? ''
            ));
        }
    ],
    'hooks' => [
        // Kirby sets `Vary: Accept` only on negotiated Markdown. The HTML needs it too, and so
        // does a `.md` URL, whose cached response Kirby reuses when it negotiates.
        'page.render:after' => function (Page $page): void {
            if (!$page->hasMarkdownRepresentation()) {
                return;
            }

            $response = $page->kirby()->response();
            $vary = Str::split($response->header('Vary'));
            $response->header('Vary', implode(', ', array_unique([...$vary, 'Accept'])));
        }
    ]
]);

if (!function_exists('icon')) {
    /**
     * Returns the inline SVG of an icon in `assets/icons`, hidden from assistive technology.
     */
    function icon(string $symbol, string|null $class = null): string|null
    {
        static $iconDir;
        static $svgCache = [];

        $iconDir ??= App::instance()->root('index') . '/assets/icons/';
        $path = $iconDir . basename($symbol);

        $svg = $svgCache[$path] ??= trim(Html::svg($path) ?: '');

        if (!$svg) {
            return null;
        }

        $attributes = Html::attr(array_filter([
            'class' => $class,
            'aria-hidden' => 'true',
            'focusable' => 'false'
        ], fn ($v) => $v !== null));

        return preg_replace(
            '!^<svg([^>]*)>!i',
            '<svg$1 ' . $attributes . '>',
            $svg
        );
    }
}

if (!function_exists('linkHost')) {
    function linkHost(string $url): string
    {
        return preg_replace('/^www\./', '', parse_url($url, PHP_URL_HOST) ?: '');
    }
}

if (!function_exists('brandIcon')) {
    function brandIcon(string $url, string|null $class = null): string|null
    {
        $symbol = match (linkHost($url)) {
            'finanzfluss.de' => 'finanzfluss.svg',
            'github.com' => 'github.svg',
            'inter-medien.com' => 'inter-medien.svg',
            'katapult-magazin.de' => 'katapult.svg',
            'kirby.tools' => 'kirby-tools.svg',
            'leanera.net' => 'leanera.svg',
            'uni-greifswald.de' => 'uni-greifswald.svg',
            default => null
        };

        return $symbol ? icon($symbol, $class) : null;
    }
}

if (!function_exists('formatCount')) {
    /**
     * Compacts a count for display in the current language,
     * e.g. `10.5M` in English and `10,5 Mio.` in German.
     */
    function formatCount(int $count): string
    {
        return MessageFormatter::formatMessage(
            App::instance()->languageCode() ?? 'en',
            '{0, number, :: compact-short .#}',
            [$count]
        ) ?: (string)$count;
    }
}

if (!function_exists('isPlainOutput')) {
    function isPlainOutput(): bool
    {
        $kirby = App::instance();

        return in_array($kirby->path(), ['feeds/rss', 'feeds/json'], true)
            || $kirby->response()->type() === 'text/markdown';
    }
}

if (!function_exists('afterResponse')) {
    /**
     * Without PHP-FPM, the visitor waits for the task: PHP runs shutdown
     * functions before it flushes the response.
     */
    function afterResponse(callable $task): void
    {
        register_shutdown_function(function () use ($task): void {
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }
            $task();
        });
    }
}

if (!function_exists('renderMarkdown')) {
    /**
     * Joins the non-empty parts with blank lines, so skipped sections leave no gaps.
     */
    function renderMarkdown(string|null ...$parts): string
    {
        return implode("\n\n", array_filter($parts, fn ($p) => $p !== null && $p !== ''));
    }
}
