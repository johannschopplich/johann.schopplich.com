<?php

use Kirby\Exception\ErrorPageException;
use Kirby\Exception\Exception;

class ArticlesPage extends \Kirby\Cms\Page
{
    private \Kirby\Cms\Pages|null $paginated = null;

    public function paginated(): \Kirby\Cms\Pages
    {
        $articles = $this->kirby()->collection('articles');

        try {
            return $this->paginated ??= $articles->paginate(6);
        } catch (Exception) {
            // Kirby rejects a non-numeric page param with a generic exception, which renders as a 500.
            throw new ErrorPageException();
        }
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
