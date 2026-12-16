# Contrast gate follows the cascade for competing focus rings

**Gate:** launch (before sign-ups open to the public). Not a pilot blocker.

## Where the gate stands

The contrast gate (`scripts/tokens/lib/stylesheet_pairs.mjs`) does not rank two competing `!important` focus rings by specificity. For a `:focus-visible` selector it takes the ring from `ln-overrides.css`: the rule with exactly that selector, or else the global rule. Any module ring that outranks the override is reported OVERRIDDEN and measured in a colour it does not paint.

One such ring is known: the open search form's ring on the dark top bar, `.socialblue--sky .search-take-over :focus-visible` in `ln-app-look.css`. The browser paints `focus-on-dark` there. The gate reports it OVERRIDDEN and measures the teal `focus` ring on `navbar-bg`, which is not painted there. That pair passes on today's palette (3.64:1) and fails on palettes A, B and C (2.45, 2.17, 2.57).

It is excluded in `scripts/tokens/pairings.mjs` `EXCLUDED`, flagged `paintedElsewhere`, with the painted ring `P5.focus-on-dark.on.socialblue.navbar-bg` as its focus twin. The flag stops the STALE rule for that one entry. The twin must pass, or the exclusion is void. **The painted ring is covered only by the browser test** `tests/a11y/search-pill.spec.ts`, not by the static gate. This exclusion is what goes away when the gate learns the cascade.

## What the static gate does not see about this ring

The outside reads found repaints of the same selector that a static check missed, each one painting a colour the gate never measured:
- a later literal repaint (`outline-color: #09090b !important`, 1:1 on the navbar);
- a repaint in a media query through a var with a fallback (`var(--ln-color-text-strong, #18181b)`);
- a second rule that names the selector as one member of a list;
- an `outline:` shorthand on the selector;
- a second rule holding a nested `@supports`, `@media`, `@layer` or `&` block, which the parser drops;
- a rule after a standalone `@layer defaults;` statement, which the parser swallows;
- case and escapes: `:FOCUS-VISIBLE`, and `outline-\63 olor`.

## The five reads

1. `PALETTE-CHAT-CODEX-READ.md` (22.1 phase folder): the first specificity ranking counted every argument of `:is()`, `:not()` and `:has()`, a false pass.
2. `PALETTE-FIX-CODEX-READ.md` (22.1 phase folder): the max-over-arguments ranking still ranked some valid selectors too high.
3. `.planning/quick/261113-pp1-palette-proof/PALETTE-FIX3-CODEX-READ.md`: the strict scanner accepted attribute contents and pseudo-class names without checking them, and invalid arguments in a forgiving `:is()` list raised its rank. Ranking removed.
4. `.planning/quick/261113-pp1-palette-proof/PALETTE-EXCEPTION-CODEX-READ.md`: a named exception (`PAINTED_RINGS`) let a later repaint of the same selector pass.
5. `.planning/quick/261113-pp1-palette-proof/PALETTE-EXCEPTION-FIX-CODEX-READ.md`: the tightened exception still missed nested blocks, `@layer` statements, case and escapes. The exception was removed and replaced by the flagged exclusion.

## To close

Rank with a real selector parser (for example `postcss-selector-parser`, pinned, as a dev dependency of the token scripts) that validates each argument the way a browser does, and have anything it cannot rank throw. Or measure the painted ring in a browser for every ring rule. Then remove the `paintedElsewhere` exclusion.

**Design note for whoever picks it up:** if a static check of this one ring is wanted before then, use a raw-text guard rather than more parsing. The selector text should appear exactly once in the file, case-insensitive, and its block should be exactly the one declaration. Five reads show that every parsing step adds a way for the browser and the check to disagree.

Source: brand lane, PALETTE PROOF EXCEPTION READY and PALETTE PROOF TRIMMED READY, 2026-11-14.
