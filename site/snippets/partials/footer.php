<?php

use Kirby\Toolkit\I18n;

$complementaryLanguage = $kirby
  ->languages()
  ->filter(fn ($language) => $language->code() !== $kirby->languageCode())
  ->first();

$iconClass = 'size-[1.25em] [&>svg]:size-full';

?>
<footer class="sticky top-100vh">
  <?php // The text inside keeps the left edge of the page. ?>
  <div class="cross dot-edge [--inset:0.5rem] mx-$inset px-[calc(var(--un-content-gutter)_-_var(--inset)_-_1px)] pt-5xl pb-3xl bg-contrast-lowest border border-solid border-theme-border md:[--inset:max(0.75rem,calc(var(--un-content-gutter)_-_var(--spacing-3xl)))] md:pt-8xl">
    <div class="mb-5xl md:mb-8xl">
      <h2 class="title mb-3xl text-xl md:text-2xl">
        <?= t('generic.contact') ?>
      </h2>

      <ul>
        <?php foreach ($site->footerLinks()->toStructure() as $item): ?>
          <?php
          $url = $item->url()->value() ?? '';
          $icon = match (true) {
            str_starts_with($url, 'mailto:') => 'airmail.svg',
            str_contains($url, 'linkedin.com') => 'linkedin.svg',
            default => 'signpost.svg'
          };
          ?>
          <li class="group border-b border-solid border-theme-border hover:border-current">
            <a href="<?= $url ?>" class="grid grid-cols-[1fr_auto] gap-x-lg items-center py-sm sm:grid-cols-[11rem_1fr_auto]">
              <span class="overline flex gap-sm items-center text-contrast-medium max-sm:mb-1">
                <span class="grid place-items-center w-[26px] h-6"><?= icon($icon) ?></span>
                <?= $item->category()->escape() ?>
              </span>
              <span class="col-start-1 sm:col-start-2"><?= $item->title()->escape() ?></span>
              <span class="transition -rotate-45 group-hover:rotate-0">
                <span class="i-tabler-arrow-right" aria-hidden="true"></span>
              </span>
            </a>
          </li>
        <?php endforeach ?>
      </ul>
    </div>

    <div class="flex gap-lg justify-between">
      <a
        href="<?= $page->url($complementaryLanguage->code()) ?>"
        hreflang="<?= $complementaryLanguage->code() ?>"
        class="subtext link-default inline-flex items-center gap-2">
        <span class="<?= $iconClass ?>" aria-hidden="true">
          <?= icon('earth.svg') ?>
        </span>
        <span>
          <?= I18n::template('languages.switch', null, ['language' => t('languages.' . $complementaryLanguage->code())]) ?>
        </span>
      </a>
      <button
        class="link-default inline-flex items-center gap-2 text-sm"
        data-theme-switcher>
        <span class="<?= $iconClass ?> dark:hidden" aria-hidden="true"><?= icon('sun.svg') ?></span>
        <span class="font-500 dark:hidden"><?= t('theme.switch.off') ?></span>

        <span class="<?= $iconClass ?> light:hidden" aria-hidden="true"><?= icon('moon-stars.svg') ?></span>
        <span class="font-500 light:hidden"><?= t('theme.switch.on') ?></span>
      </button>
    </div>
  </div>

  <div class="px-gutter py-3xl">
    <div class="subtext flex flex-col gap-2 md:flex-row md:gap-lg md:justify-between">
      <p class="md:mr-auto">
        &copy; <?= date('Y') ?> <?= $site->title() ?>
      </p>

      <?php foreach ($site->footerPages()->toPages() as $p): ?>
        <a href="<?= $p->url() ?>" class="link-default [--un-decoration-color:var(--un-color-primary-accent)]">
          <?= $p->title() ?>
        </a>
      <?php endforeach ?>
    </div>
  </div>
</footer>
