import type { Theme } from '@unocss/preset-wind4'
import { defineConfig, presetIcons, presetWind4 } from 'unocss'
import { breakpoints } from './src/breakpoints.ts'

export default defineConfig<Theme>({
  cli: {
    entry: {
      patterns: ['site/{snippets,templates}/**/*', 'src/modules/**/*'],
      outFile: 'src/styles/uno.css',
    },
  },
  theme: {
    breakpoint: Object.fromEntries(
      Object.entries(breakpoints).map(([name, width]) => [name, `${width}px`]),
    ),
    colors: {
      primary: {
        DEFAULT: 'var(--un-color-primary)',
        50: 'var(--un-color-primary-50)',
        100: 'var(--un-color-primary-100)',
        200: 'var(--un-color-primary-200)',
        300: 'var(--un-color-primary-300)',
        400: 'var(--un-color-primary-400)',
        500: 'var(--un-color-primary-500)',
        600: 'var(--un-color-primary-600)',
        700: 'var(--un-color-primary-700)',
        800: 'var(--un-color-primary-800)',
        900: 'var(--un-color-primary-900)',
        950: 'var(--un-color-primary-950)',
        accent: 'var(--un-color-primary-accent)',
      },
      theme: {
        base: 'var(--un-color-text)',
        background: 'var(--un-color-background)',
        border: 'var(--un-color-border)',
      },
      contrast: {
        lowest: 'var(--un-color-contrast-lowest)',
        lower: 'var(--un-color-contrast-lower)',
        low: 'var(--un-color-contrast-low)',
        soft: 'var(--un-color-contrast-soft)',
        medium: 'var(--un-color-contrast-medium)',
        high: 'var(--un-color-contrast-high)',
        higher: 'var(--un-color-contrast-higher)',
      },
    },
    radius: {
      DEFAULT: '0.125rem',
    },
    text: {
      xs: { fontSize: '0.75rem', lineHeight: 'var(--un-line-height-normal)' },
      sm: { fontSize: '0.875rem', lineHeight: 'var(--un-line-height-normal)' },
      base: { fontSize: '1rem', lineHeight: 'var(--un-line-height-normal)' },
      lg: {
        fontSize: 'var(--un-text-lg)',
        lineHeight: 'var(--un-line-height-heading)',
      },
      xl: {
        fontSize: 'var(--un-text-xl)',
        lineHeight: 'var(--un-line-height-heading)',
      },
      '2xl': {
        fontSize: 'var(--un-text-2xl)',
        lineHeight: 'var(--un-line-height-heading)',
      },
      '3xl': {
        fontSize: 'var(--un-text-3xl)',
        lineHeight: 'var(--un-line-height-heading)',
      },
      '4xl': {
        fontSize: 'var(--un-text-4xl)',
        lineHeight: 'var(--un-line-height-heading)',
      },
    },
    font: {
      normal: 'var(--un-font-family-normal)',
      heading: 'var(--un-font-family-heading)',
    },
    leading: {
      normal: 'var(--un-line-height-normal)',
      heading: 'var(--un-line-height-heading)',
      dense: 'var(--un-line-height-dense)',
    },
    container: {
      prose: '70ch',
    },
    spacing: {
      gutter: 'var(--un-content-gutter)',
      section: 'var(--un-section-gap)',
    },
  },
  rules: [
    [
      'hyphenate',
      {
        'overflow-wrap': 'break-word',

        '-webkit-hyphens': 'auto',
        '-webkit-hyphenate-limit-before': '4',
        '-webkit-hyphenate-limit-after': '4',
        '-webkit-hyphenate-limit-chars': '8 4 4',
        '-webkit-hyphenate-limit-lines': '2',
        '-webkit-hyphenate-limit-last': 'always',
        '-webkit-hyphenate-limit-zone': '10%',

        hyphens: 'auto',
        'hyphenate-limit-chars': '8 4 4',
        'hyphenate-limit-lines': '2',
        'hyphenate-limit-last': 'always',
        'hyphenate-limit-zone': '10%',
      },
    ],
  ],
  shortcuts: [
    {
      headline:
        'text-3xl/[1.15] font-heading font-600 text-contrast-higher md:text-[calc(var(--un-text-4xl)+0.5vw)] md:leading-[1.05]',
      title: 'leading-heading font-heading font-600 text-contrast-higher',
      'section-title':
        'text-xl leading-heading font-heading font-600 text-primary-accent md:text-2xl',
      'card-title': 'title text-size-lg text-balance md:text-size-xl',
      'bar-link':
        'caption [--un-decoration-thickness:2px] [--un-decoration-offset:0.3em] text-contrast-medium hover:bar-link-current',
      'bar-link-current': 'text-contrast-higher text-underline decoration-primary-accent',
      overline: 'text-sm font-500 tracking-[0.125ch] uppercase',
      caption: 'text-xs font-600 tracking-[0.125ch] uppercase',
      subtext: 'text-sm leading-dense font-500',

      'text-underline':
        'underline decoration-size-$un-decoration-thickness underline-offset-$un-decoration-offset decoration-current',

      // As thin as the 1px border it sits on, so it stays centered.
      cross:
        'relative after:content-empty after:absolute after:top-[-6px] after:left-[-6px] after:size-[11px] after:[background:linear-gradient(var(--un-color-primary-accent)_0_0)_center/1px_100%_no-repeat,linear-gradient(var(--un-color-primary-accent)_0_0)_center/100%_1px_no-repeat]',
      // The halo keeps the dots off the letters.
      'dot-field':
        '[--halo:var(--un-color-background)] relative isolate [text-shadow:0_0_3px_var(--halo),0_0_3px_var(--halo),0_0_5px_var(--halo),0_0_5px_var(--halo),0_0_8px_var(--halo),0_0_8px_var(--halo)] before:content-empty before:absolute before:inset-0 before:-z-1 before:bg-contrast-soft before:[mask:var(--un-dots)_0_0/7px_7px] before:opacity-60',
      leader:
        'flex gap-3 items-baseline after:content-empty after:relative after:bottom-[calc(var(--un-leader-rise)_-_0.5px)] after:flex-1 after:border-b after:border-theme-border',
      // Digits are as high as capitals.
      'leader-digits': 'leader [--un-leader-rise:0.5cap]',
      'leader-end': 'order-1 whitespace-nowrap tabular-nums',
      // Keeps the type of the row and lifts a smaller label to the rule. The label
      // drops to the middle of its own letters: `relative top-$un-leader-rise`, or
      // `top-[0.5cap]` when it is set in capitals.
      'leader-label': 'leader-end relative bottom-$un-leader-rise',
      'tile-grid':
        'relative grid -mx-$un-tile-gutter before:content-empty before:absolute before:inset-y-0 before:right-0 before:z-1 before:w-[1px] before:bg-theme-background after:content-empty after:absolute after:inset-x-0 after:bottom-0 after:h-[1px] after:bg-theme-background',
      tile: 'relative px-$un-tile-gutter py-xl before:content-empty before:absolute before:inset-x-$un-tile-gutter before:bottom-0 before:border-b before:border-theme-border after:content-empty after:absolute after:inset-y-5 after:right-0 after:border-r after:border-theme-border',

      // The `group` is the link itself or the box around it. The delay filters out a passing pointer.
      'reveal-on-hover':
        '[--reveal-from:0.5rem] z-2 hidden opacity-0 transition translate-y-$reveal-from pointer-events-none group-hover:delay-150 group-focus-visible:delay-150 group-has-[a:focus-visible]:delay-150 group-hover:opacity-100 group-hover:translate-y-0 group-focus-visible:opacity-100 group-focus-visible:translate-y-0 group-has-[a:focus-visible]:opacity-100 group-has-[a:focus-visible]:translate-y-0 motion-reduce:duration-0 lg:[@media(hover:hover)]:block',

      // Ten pixel rows high: steps of 5px keep each row on whole device pixels at 2x.
      'brand-icon':
        '[--icon-h:round(1.1em,5px)] inline-block mr-[0.4em] h-$icon-h w-auto align-[calc((1cap_-_var(--icon-h))_/_2)]',
      'brand-links':
        '[&_a:has(svg)]:whitespace-nowrap [&_.brand-icon]:ml-[2px] [&_.brand-icon]:mr-[0.25em]',
      'action-link':
        'inline-flex items-center -m-2 p-2 text-xs/[1.05] font-heading font-500 uppercase tracking-[0.125ch]',
    },
  ],
  safelist: ['sr-only', 'invisible', 'brand-icon'],
  outputToCssLayers: true,
  presets: [
    presetWind4({
      dark: {
        dark: '[data-theme="dark"]',
        light: ':root:not([data-theme]), [data-theme="light"]',
      },
      preflights: {
        reset: true,
      },
    }),
    presetIcons({
      extraProperties: {
        display: 'inline-block',
        height: '1.25em',
        width: '1.25em',
        'vertical-align': 'text-bottom',
        // Forced colors would paint the icon's background in the page color.
        'forced-color-adjust': 'preserve-parent-color',
      },
    }),
  ],
})
