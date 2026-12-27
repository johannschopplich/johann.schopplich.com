<?php

/** @var string $url */

$host = linkHost($url);

if (!asset("assets/previews/{$host}-light.webp")->exists()) {
  return;
}

?>
<?php /* The tip stands below the middle of the link's icon. */ ?>
<span class="reveal-on-hover [--reveal-from:-0.5rem] absolute top-[calc(100%+11px)] left-0 w-80 border border-contrast-low after:content-empty after:absolute after:bottom-full after:left-[4px] after:w-[11px] after:h-[6px] after:bg-contrast-low after:[clip-path:polygon(50%_0,100%_100%,0_100%)]">
  <?php foreach (['light' => 'dark:hidden', 'dark' => 'hidden dark:block'] as $theme => $class): ?>
    <?php $image = asset("assets/previews/{$host}-{$theme}.webp")->resize(720) ?>
    <img
      src="<?= $image->url() ?>"
      width="<?= $image->width() ?>"
      height="<?= $image->height() ?>"
      alt=""
      loading="lazy"
      class="<?= $class ?> w-full"
    >
  <?php endforeach ?>
</span>
