<?php

class VoicePage extends \Kirby\Cms\Page
{
    public function quoted(string $text): string
    {
        return $this->quoteLanguage() === 'de' ? '„' . $text . '“' : '“' . $text . '”';
    }

    public function quoteLanguage(): string
    {
        return $this->language()->or($this->kirby()->languageCode())->value();
    }

    public function byline(): string
    {
        return implode(', ', array_filter([$this->title()->value(), $this->role()->value()]));
    }
}
