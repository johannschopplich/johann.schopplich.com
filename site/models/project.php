<?php

use JohannSchopplich\Website\GalleryImageBlock;

class ProjectPage extends \Kirby\Cms\Page
{
    public function galleryImages(): \Kirby\Cms\Blocks
    {
        return $this->gallery()->toBlocks()->filter(
            fn (\Kirby\Cms\Block $block) => $block instanceof GalleryImageBlock
                && $block->source() !== null
        );
    }

    /**
     * Strips the years: “Mobile App (since 2022)” → “Mobile App”.
     */
    public function discipline(): \Kirby\Content\Field
    {
        return $this->subtitle()->value(
            fn (string|null $subtitle) => preg_replace('/\s*\([^()]*\d{4}[^()]*\)$/u', '', $subtitle ?? '')
        );
    }

    /**
     * Extracts the years: “Mobile App (since 2022)” → “since 2022”.
     */
    public function years(): string|null
    {
        return preg_match('/\(([^()]*\d{4}[^()]*)\)$/u', $this->subtitle()->value() ?? '', $matches) ? $matches[1] : null;
    }

    public function startYear(): int|null
    {
        return preg_match('/\d{4}/', $this->years() ?? '', $matches) ? (int) $matches[0] : null;
    }

    public function metadata(): array
    {
        $description = $this->description()->or($this->text()->toExcerpt(140))->value();
        $thumbnail = $this->thumbnail()->toFile()?->thumb('thumbnail');

        $creativeWork = [
            'name' => $this->title()->value(),
            'description' => $description,
            'url' => $this->url(),
            'isPartOf' => ['@id' => $this->webPageId()],
            'mainEntityOfPage' => ['@id' => $this->webPageId()],
            'inLanguage' => $this->kirby()->languageCode(),
            'author' => $this->site()->personReference()
        ];

        if ($thumbnail) {
            $creativeWork['image'] = [
                '@type' => 'ImageObject',
                'url' => $thumbnail->url(),
                'width' => $thumbnail->width(),
                'height' => $thumbnail->height()
            ];
        }

        return [
            'description' => $description,
            'jsonld' => [
                'WebPage' => ['breadcrumb' => ['@id' => $this->breadcrumbId()]],
                'CreativeWork' => $creativeWork,
                'BreadcrumbList' => $this->breadcrumbList()
            ]
        ];
    }
}
