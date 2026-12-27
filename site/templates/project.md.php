<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \ProjectPage $page */

$kirby->response()->type('text/markdown');

$details = implode(
  "\n",
  $page->details()->toStructure()->map(
    function ($detail) {
      $parts = [];
      if ($detail->text()->isNotEmpty()) {
        $parts[] = snippet('llm/html', ['html' => $detail->text()->permalinksToUrls()->value()], true);
      }
      if ($file = $detail->file()->toFile()) {
        $parts[] = '[' . $file->filename() . '](' . $file->url() . ')';
      }
      return '- **' . $detail->label()->value() . ':** ' . implode(' ', $parts);
    }
  )->values()
);

echo renderMarkdown(
  snippet('llm/frontmatter', ['fields' => [
    ...($page->subtitle()->isNotEmpty() ? ['subtitle' => $page->subtitle()->value()] : []),
    ...($page->years() ? ['years' => $page->years()] : [])
  ]], true),
  '# ' . $page->title()->value(),
  $page->subtitle()->isNotEmpty() ? '*' . $page->subtitleWithYears() . '*' : null,
  $details,
  snippet('llm/blocks', ['blocks' => $page->text()->toBlocks()], true)
);
