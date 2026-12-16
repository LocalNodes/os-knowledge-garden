---
type: quick
slug: palette-proof
status: complete
---

# Palette proof: summary

Four fixes, on branch `22.1-palette-proof`:
- The contrast gate now measures an `!important` module ring that is more specific than the `ln-overrides.css` ring as its own colour (`stylesheet_pairs.mjs`, plus a test). The take-over search ring was measured as `--ln-color-focus` on `#333`, but the browser paints focus-on-dark (search-pill.spec asserts it). A specificity tie stays with the override, because the gate does not model load order.
- New semantic role `paper-link` (brand 800) for the import source link on the paper slip: teal 6.55, A 6.27, B 6.07.
- Palette C's `navbar-bg` is `#2b2b30`, so the 15 socialblue values are distinct.
- The swap proof's mail gap entry is removed, because the sign-up repo now imports the generated mail colours (WINDOWS 44 marked fixed). The Nuxt stale check counts Nuxt files changed, the token-edit count ignores `$description`, and a failed step prints its FAIL lines first.

Proofs on the committed branch: B, C and teal PASS. A fails only on the sign-up repo's `mail-copy.test.ts` link pin. All 239 token unit tests pass except the A proof test, for the same reason.
