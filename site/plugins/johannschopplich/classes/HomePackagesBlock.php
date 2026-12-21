<?php

namespace JohannSchopplich\Website;

use Kirby\Cms\Block;

class HomePackagesBlock extends Block
{
    public function packageStats(): array
    {
        $items = $this->packages()->toStructure();
        $names = $items->values(fn ($item) => $item->name()->value());
        $stats = $names === [] ? [] : $this->kirby()->site()->npmDownloadStats($names);

        $packages = [];
        foreach ($items as $item) {
            $name = $item->name()->value();
            if (!isset($stats[$name])) continue;

            $packages[] = [
                'name' => $name,
                'url' => $item->url()->value(),
                'description' => $item->description()->value(),
                'monthlyDownloads' => $stats[$name]['monthlyDownloads'],
                'weeklyDownloads' => $stats[$name]['weeklyDownloads']
            ];
        }

        return $packages;
    }
}
