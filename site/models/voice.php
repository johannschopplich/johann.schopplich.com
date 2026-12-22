<?php

class VoicePage extends \Kirby\Cms\Page
{
    public function quote(): string
    {
        $text = $this->text()->value();

        return $this->kirby()->languageCode() === 'de' ? '„' . $text . '“' : '“' . $text . '”';
    }

    public function citation(): string
    {
        $person = implode(', ', array_filter([$this->title()->escape()->value(), $this->role()->permalinksToUrls()->value()]));

        return implode(' · ', array_filter([$person, $this->source()->permalinksToUrls()->value()]));
    }
}
