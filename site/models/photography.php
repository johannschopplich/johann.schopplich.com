<?php

use Kirby\Cms\File;
use Kirby\Cms\Files;

class PhotographyPage extends \Kirby\Cms\Page
{
    public function photos(): Files
    {
        return $this->images()->sortBy(fn (File $photo) => $photo->exif()->timestamp(), 'desc');
    }

    /**
     * @return array<int, Files>
     */
    public function photosByYear(): array
    {
        return $this->photos()->groupBy(fn (File $photo) => date('Y', $photo->exif()->timestamp()))->data();
    }
}
