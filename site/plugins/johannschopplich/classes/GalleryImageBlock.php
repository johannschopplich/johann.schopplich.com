<?php

namespace JohannSchopplich\Website;

use Kirby\Cms\Block;
use Kirby\Cms\File;

class GalleryImageBlock extends Block
{
    public function source(): File|null
    {
        return $this->image()->toFile();
    }
}
