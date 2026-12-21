<?php

/** @var \Kirby\Cms\App $kirby */
/** @var \VoicePage $voice */
/** @var bool|null $isHeadline */

$text = $voice->text()->value();
$highlight = $voice->highlight()->value();

// The text is split at the highlight before escaping, so the highlight can never match inside an entity.
$parts = array_map('esc', $highlight !== '' ? explode($highlight, $text) : [$text]);
$text = implode('<span class="text-primary-accent">' . esc($highlight) . '</span>', $parts);

$text = $voice->quoted($text);
$langAttribute = $voice->quoteLanguage() !== $kirby->languageCode() ? ' lang="' . $voice->quoteLanguage() . '"' : '';
$source = $voice->source()->escape()->value();

if ($source !== '' && $voice->link()->isNotEmpty()) {
  $source = '<a href="' . $voice->link() . '" target="_blank" class="link-default">' . $source . '</a>';
}

$citation = implode(' · ', array_filter([esc($voice->byline()), $source]));

?>
<?php if ($isHeadline ?? false): ?>
  <figure>
    <div class="px-lg md:px-gutter">
      <blockquote class="headline hyphenate max-w-screen-lg"<?= $langAttribute ?>><?= $text ?></blockquote>
    </div>

    <figcaption class="leader pl-lg mt-1 md:pl-gutter">
      <p class="subtext text-contrast-medium"><?= $citation ?></p>
    </figcaption>
  </figure>
<?php else: ?>
  <figure class="max-w-prose">
    <blockquote class="title hyphenate text-xl"<?= $langAttribute ?>><?= $text ?></blockquote>
    <figcaption class="subtext mt-1 text-contrast-medium"><?= $citation ?></figcaption>
  </figure>
<?php endif ?>
