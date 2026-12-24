<?php

use Kirby\Cms\File;
use Kirby\Cms\Files;

class PhotographyPage extends \Kirby\Cms\Page
{
    private const int MIN_CHAPTER_PHOTOS = 6;

    /**
     * @return array<int, Files>
     */
    public function photosByYear(): array
    {
        return $this
            ->images()
            ->sortBy(fn (File $photo) => $photo->exif()->timestamp(), 'desc')
            ->groupBy(fn (File $photo) => date('Y', $photo->exif()->timestamp()))
            ->data();
    }

    /**
     * @return array<int|string, array<int, Files>>
     */
    public function chapters(): array
    {
        $chapters = [];
        $chapter = [];
        $photoCount = 0;

        foreach ($this->photosByYear() as $year => $photos) {
            $chapter[$year] = $photos;
            $photoCount += $photos->count();

            if ($photoCount >= self::MIN_CHAPTER_PHOTOS) {
                $chapters[] = $chapter;
                $chapter = [];
                $photoCount = 0;
            }
        }

        if ($chapter) {
            $chapters[] = (array_pop($chapters) ?? []) + $chapter;
        }

        $titles = array_map(
            fn (array $chapter) => implode('–', array_unique([array_key_last($chapter), array_key_first($chapter)])),
            $chapters
        );

        return array_combine($titles, $chapters);
    }
}
