---
type: quick
slug: palette-proof
---

# Palette proof

Run the swap proof for palettes A, B, C and teal and fix what fails. Causes found: the gate measured the take-over search ring as if ln-overrides.css won (the module rule is !important and more specific, so the browser paints focus-on-dark); the import source link used the brand link colour, under 4.5 on paper for palette A; palette C's navbar-bg equals its text colour, which drupal/color cannot take; the mail gap in the sign-up repo has closed, so its known-gap entry is stale; teal's one token edit is a description, not a value. Do not change the sign-up repo. Checks: token unit tests, contrast gate, raw-colour check, the four proofs on the committed branch.
