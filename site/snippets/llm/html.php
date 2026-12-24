<?php

/** @var string $html */

use League\HTMLToMarkdown\HtmlConverter;

$converter = new HtmlConverter([
  'header_style' => 'atx',
  'strip_tags' => true,
  'strip_placeholder_links' => true,
  'use_autolinks' => false,
  'hard_break' => true,
  'remove_nodes' => 'script style figure',
]);

// Replace each `<br>` inside a heading with a space, since a line break would end
// the ATX heading and push the rest into a paragraph.
$html = preg_replace_callback(
  '/<h([1-6])\b[^>]*>.*?<\/h\1>/s',
  fn ($match) => preg_replace('/<br\s*\/?>/i', ' ', $match[0]),
  $html
);

// Move a quote out of its `figure`, with the source as its last line, since
// `remove_nodes` drops every `figure`.
$html = preg_replace(
  '/<figure>\s*(<blockquote>.*?)<\/blockquote>\s*(?:<figcaption>(.*?)<\/figcaption>\s*)?<\/figure>/s',
  '$1<footer>$2</footer></blockquote>',
  $html
);

$markdown = $converter->convert($html);

// Clean up excessive newlines.
$markdown = preg_replace('/\n{3,}/', "\n\n", $markdown);

echo trim($markdown);
