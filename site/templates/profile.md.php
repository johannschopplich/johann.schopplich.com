<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \ProfilePage $page */

$kirby->response()->type('text/markdown');

$toMarkdown = fn (\Kirby\Content\Field $html) => snippet('llm/html', ['html' => $html->value()], true);

$parts = [
  snippet('llm/frontmatter', [], true),
  '# ' . $page->title()->value(),
  snippet('llm/blocks', ['blocks' => $page->bio()->toBlocks()], true),
  '## Career',
];

foreach ($page->career()->toStructure() as $entry) {
  $parts[] = '### ' . $entry->company()->value() . ' – ' . $entry->role()->value();
  $parts[] = '**Period:** ' . $page->careerPeriod($entry);
  if ($entry->url()->isNotEmpty()) {
    $parts[] = '**Website:** ' . $entry->url()->value();
  }
  if ($entry->summary()->isNotEmpty()) {
    $parts[] = $toMarkdown($entry->summary());
  }
  if (($facts = $entry->facts()->toStructure())->isNotEmpty()) {
    $parts[] = implode("\n", $facts->values(
      fn ($fact) => rtrim('- **' . $fact->value()->value() . ' ' . $fact->label()->value() . ':** ' . $toMarkdown($fact->description()))
    ));
  }
  if ($entry->description()->toBlocks()->isNotEmpty()) {
    $parts[] = snippet('llm/blocks', ['blocks' => $entry->description()->toBlocks()], true);
  }
  if ($voice = $entry->voice()->toListedPage()) {
    $parts[] = snippet('llm/voice', ['voice' => $voice], true);
  }
}

echo renderMarkdown(...$parts);
