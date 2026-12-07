<?php

class ArticlesPage extends \Kirby\Cms\Page
{
    public function paginated(): \Kirby\Cms\Pages
    {
        return $this->kirby()->collection('articles')->paginate(6);
    }

    /** Google wants each page of a listing as its own canonical URL rather than page 1. */
    public function urlParams(): array|null
    {
        // Only the rendered listing has a page number; elsewhere the request's `page` param belongs to another page.
        if (!$this->isActive()) {
            return null;
        }

        $pageNumber = $this->paginated()->pagination()->page();
        return $pageNumber > 1 ? ['page' => $pageNumber] : null;
    }
}
