<?php

/** @var string $url */

$host = linkHost($url);

if (!asset("assets/previews/{$host}-light.webp")->exists()) {
  return;
}

?>
<?php /* The tip stands above the middle of the link's icon. */ ?>
<span class="absolute bottom-[calc(100%+11px)] left-0 z-2 hidden w-80 border border-solid border-contrast-low opacity-0 transition translate-y-2 pointer-events-none after:content-empty after:absolute after:top-full after:left-[4px] after:w-[11px] after:h-[6px] after:bg-contrast-low after:[clip-path:polygon(0_0,100%_0,50%_100%)] group-hover:opacity-100 group-hover:translate-y-0 group-focus-visible:opacity-100 group-focus-visible:translate-y-0 motion-reduce:transition-none lg:[@media(hover:hover)]:block">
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
