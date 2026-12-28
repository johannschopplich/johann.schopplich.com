# johann.schopplich.com

Personal website of Johann Schopplich.

## Commands

```bash
pnpm dev                           # frontend only; PHP on Herd or `composer start`
pnpm build
pnpm lint
pnpm format:check
pnpm test:types
scripts/sync-content.sh --upload   # dry run; --apply rsyncs storage/content (not in git), --download pulls
scripts/sync-slides.sh             # dry run; --apply copies slide files from sibling repos into storage/content
```

## Conventions

- An image added outside the Panel gets its content files by hand: `<name>.<ext>.en.txt` with `Template: image`, a `Uuid`, and its `Alt`, and `<name>.<ext>.de.txt` with the German `Alt`.
- A slide file is either a raw subject, such as a photo or a capture, or a graphic that a sibling repo composed. The file of a raw subject holds only the subject: its mockup, bleed, background, and border color are set on its `gallery-image` block. A graphic can get them there too.
- Code that renders a slide lives in a sibling repo, never here. A slide file from a sibling repo gets an entry in `SLIDES` in `scripts/sync-slides.sh`; a block with `location: web` loads its image by URL and needs none.
- `uno.config.ts` is the design system in code: parts that several files share or that come in variants, such as buttons, cards, and chips, are shortcuts there. Textures, effects, and animations live there too. A shortcut name that starts with a variant, such as `hover-` or `link-`, generates nothing.
- Every other style goes into the markup as classes. A long chain repeated in one file becomes a PHP variable, markup repeated across files a snippet.
- `src/styles/components/*.css` holds what the config expresses poorly, such as nested selectors, `@supports`, `@starting-style`, and markup UnoCSS doesn't scan.
- `style` attributes hold only values PHP computes.
- Class order, loosely: shortcuts, rules, and icons → `[--var:…]` → position → display → spacing → sizing → typography → colors → border → effects → `before:`/`after:` → states → breakpoints, `max-*` first, then ascending. `dark:` stays next to its base class.
- UnoCSS scans only `cli.entry.patterns` and misses a class glued to `<?php` or built from parts: write the class out or add it to the `safelist`. A running `unocss --watch` sees a new file only after a restart.
