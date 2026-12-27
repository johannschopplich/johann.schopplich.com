<?php

use Kirby\Cms\Page;
use Kirby\Cms\StructureObject;

class ChroniclePage extends Page
{
    /**
     * Collects `components/year-row` data.
     *
     * @return array<int, array<array<string, mixed>>>
     */
    public function rowsByYear(): array
    {
        $rows = [
            ...$this->careerRows(),
            ...$this->articleRows(),
            ...$this->projectRows(),
            ...$this->photoRows()
        ];
        usort($rows, fn (array $a, array $b) => $b['time'] <=> $a['time']);

        $rowsByYear = [];

        foreach ($rows as $row) {
            $rowsByYear[(int) date('Y', $row['time'])][] = $row;
        }

        return $rowsByYear;
    }

    private function careerRows(): array
    {
        $profile = $this->kirby()->page('about');

        return $profile->career()->toStructure()->values(function (StructureObject $entry) use ($profile) {
            $from = $entry->from()->toDate('Y');
            $to = $entry->to()->isNotEmpty() ? $entry->to()->toDate('Y') : t('cv.present');
            $label = $entry->isLast() ? t('chronicle.study') : t('chronicle.work');

            return [
                'kind' => 'work',
                'time' => $entry->from()->toDate(),
                'caption' => $label . ' / ' . ($from === $to ? $from : $from . '–' . $to),
                'title' => $entry->company()->escape() . ' – ' . $entry->role()->escape(),
                'url' => $profile->url(),
                'text' => strip_tags($entry->summary()->value() ?? '', '<em>')
            ];
        });
    }

    private function articleRows(): array
    {
        return $this->kirby()->collection('articles')->values(fn (Page $article) => [
            'kind' => 'articles',
            'time' => $article->published()->toDate(),
            'caption' => t('chronicle.article'),
            'title' => $article->title()->escape(),
            'url' => $article->url(),
            'text' => $article->description(),
            'image' => $article->thumbnail()->toFile()
        ]);
    }

    private function projectRows(): array
    {
        $projects = $this->kirby()->page('projects')->children()->listed()->filter(
            fn (ProjectPage $project) => $project->from()->isNotEmpty()
        );

        return $projects->values(fn (ProjectPage $project) => [
            'kind' => 'projects',
            // Projects only name years, so they sit in the middle of theirs.
            'time' => mktime(0, 0, 0, 7, 1, $project->from()->toInt()),
            'caption' => t('chronicle.project') . ' / ' . $project->years(),
            'title' => $project->title()->escape(),
            'url' => $project->url(),
            'text' => $project->description(),
            'image' => $project->thumbnail()->toFile()
        ]);
    }

    private function photoRows(): array
    {
        $photography = $this->kirby()->page('photography');
        $rows = [];

        foreach ($photography->photosByYear() as $year => $photos) {
            $rows[] = [
                'kind' => 'photos',
                'time' => $photos->first()->exif()->timestamp(),
                'caption' => $photography->title()->escape(),
                'title' => $photography->title()->escape() . ' ' . $year,
                'url' => $photography->url() . '#' . $year,
                'photos' => $photos
            ];
        }

        return $rows;
    }
}
