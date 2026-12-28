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

    public function years(): string|null
    {
        if ($this->from()->isEmpty()) {
            return null;
        }

        $from = $this->from()->toInt();

        if ($this->to()->isEmpty()) {
            return tt('project.since', replace: ['year' => $from], locale: $this->kirby()->languageCode());
        }

        $to = $this->to()->toInt();

        return $from === $to ? (string) $from : $from . '–' . $to;
    }

    public function descriptionWithoutEmoji(): string
    {
        $description = $this->description()->value();

        return preg_replace('/^[\p{Extended_Pictographic}\x{FE0F}\x{200D}]+\s*/u', '', $description) ?? $description;
    }

    public function subtitleWithYears(): string
    {
        return implode(', ', array_filter([$this->subtitle()->value(), $this->years()]));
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
