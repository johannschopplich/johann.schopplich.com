<?php

/** @var string $html */

use League\HTMLToMarkdown\HtmlConverter;

$converter = new HtmlConverter([
  'header_style' => 'atx',
  'strip_tags' => true,
  'strip_placeholder_links' => true,
  'use_autolinks' => false,
  'hard_break' => true,
  'remove_nodes' => 'script style',
]);

// Replace each `<br>` inside a heading with a space, since a line break would end
// the ATX heading and push the rest into a paragraph.
$html = preg_replace_callback(
  '/<h([1-6])\b[^>]*>.*?<\/h\1>/s',
  fn ($match) => preg_replace('/<br\s*\/?>/i', ' ', $match[0]),
  $html
);

// Move the source of a quote into the quote, as its last line.
$html = preg_replace(
  '/<figure>\s*(<blockquote[^>]*>.*?)<\/blockquote>\s*(?:<figcaption>(.*?)<\/figcaption>\s*)?<\/figure>/s',
  '$1<p>$2</p></blockquote>',
  $html
);

// Set images and captions apart as blocks of their own: the converter ends a block after a
// `div`, so the caption moves out of its image's `div`. Drop the indentation around them.
$html = preg_replace(['/<figcaption\b[^>]*>/', '/<\/figcaption>/'], ['</div><div>', ''], $html);
$html = preg_replace('/\s*<(\/?)(?:div|figure)\b[^>]*>\s*/', '<$1div>', $html);

$markdown = $converter->convert($html);

// Clean up excessive newlines.
$markdown = preg_replace('/\n{3,}/', "\n\n", $markdown);

echo trim($markdown);
