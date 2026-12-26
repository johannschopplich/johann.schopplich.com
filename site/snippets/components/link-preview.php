<?php

/** @var string $url */

$host = linkHost($url);

if (!asset("assets/previews/{$host}-light.webp")->exists()) {
  return;
}

?>
<?php /* The tip stands above the middle of the link's icon. */ ?>
<span class="reveal-on-hover absolute bottom-[calc(100%+11px)] left-0 w-80 border border-solid border-contrast-low after:content-empty after:absolute after:top-full after:left-[4px] after:w-[11px] after:h-[6px] after:bg-contrast-low after:[clip-path:polygon(0_0,100%_0,50%_100%)]">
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
