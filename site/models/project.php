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
     * The subtitle without its years: “Mobile App (since 2022)” → “Mobile App”.
     */
    public function discipline(): \Kirby\Content\Field
    {
        return $this->subtitle()->value(
            fn (string|null $subtitle) => preg_replace('/\s*\([^()]*\d{4}[^()]*\)$/u', '', $subtitle ?? '')
        );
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
