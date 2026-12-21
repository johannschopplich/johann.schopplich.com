<?php

class ProfilePage extends \Kirby\Cms\Page
{
    public function careerPeriod(\Kirby\Cms\StructureObject $entry): string
    {
        // ICU abbreviates some months with a period.
        $formatMonth = fn (\Kirby\Content\Field $date) => str_replace('.', '', $date->toDate(dateFormatter(pattern: 'MMM y')));

        return $formatMonth($entry->from()) . ' – ' . ($entry->to()->isNotEmpty() ? $formatMonth($entry->to()) : t('cv.present'));
    }

    public function metadata(): array
    {
        return [
            'jsonld' => [
                'WebPage' => [
                    '@type' => 'ProfilePage',
                    'mainEntity' => $this->site()->personReference(),
                    'dateModified' => $this->modified('Y-m-d')
                ]
            ]
        ];
    }
}
