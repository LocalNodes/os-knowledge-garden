---
created: 2026-11-28
title: The sign-in page's wallet link is measured against two backgrounds it no longer sits on
area: scripts/tokens/lib/stylesheet_pairs.mjs
source: Codex, second pass on the sign-in colour pairs (lead-handoff/chief/reviews/signin-pairs-682f171c0-codex-second-pass.md)
severity: LOW (the reviewer's rating; the extra pairs were there before the sign-in look and only make the contrast check stricter than needed)
---

The contrast check still pairs the wallet link with the canvas and the tint backgrounds, where it is no longer shown. Remove the two pairs, or note why they stay, so the list says what the page really shows.
