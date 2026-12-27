<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \Kirby\Cms\Site $site */
/** @var \Kirby\Cms\Page $page */

$kirby->response()->type('text/markdown');

$parts = [snippet('llm/frontmatter', [], true)];

foreach ($page->sections()->toBlocks() as $block) {
  if ($block->type() === 'home-intro') {
    $parts[] = snippet('llm/html', ['html' => '<h1>' . $block->heading() . '</h1>' . $block->text()->permalinksToUrls()], true);
    $parts[] = implode("\n", $block->links()->toStructure()->values(
      fn ($link) => '- [' . $link->platform()->value() . '](' . $link->url()->value() . ')'
    ));
  }

  if ($block->type() === 'home-packages' && ($packages = $block->packageStats()) !== []) {
    $parts[] = '## ' . t('packages');

    foreach ($packages as $package) {
      $parts[] = implode("\n", [
        '### ' . $package['name'],
        '- **URL:** ' . $package['url'],
        '- **Monthly downloads:** ' . $package['monthlyDownloads'],
        '',
        snippet('llm/html', ['html' => $package['description']], true)
      ]);
    }
  }

  if ($block->type() === 'home-projects' && ($projects = $block->projects()->toListedPages())->isNotEmpty()) {
    $parts[] = '## ' . page('projects')->title()->value();
    $parts[] = implode("\n", $projects->values(
      fn (ProjectPage $project) => '- [' . $project->title()->value() . '](' . $project->markdownUrl() . ') – ' . $project->subtitleWithYears()
    ));
  }

  if ($block->type() === 'voice' && ($voice = $block->voice()->toListedPage())) {
    $parts[] = snippet('llm/voice', ['voice' => $voice], true);
  }
}

$parts[] = '## Sections';
$parts[] = implode("\n", $site->children()->listed()->values(
  fn ($child) => '- [' . $child->title()->value() . '](' . $child->markdownUrl() . ')'
));

echo renderMarkdown(...$parts);
