---
created: 2026-11-11
title: Sign-up site header reaches past the viewport at 320 CSS px
area: onboarding
source: Phase 23 lane, found while adding the landing-page a11y scan for the homepage copy update (23-ORCH-OUTBOX.md, 2026-11-11)
---

## Problem

On the sign-up site (localnodes-onboarding at c93ff02), with a 320 CSS px wide viewport, the header's "Get early access" button ends at 330 px and the menu button at 368 px. The page scrolls sideways by 48 px. That fails WCAG 2.2 SC 1.4.10 (Reflow) for the header on every page that uses the default layout. It was there before the homepage copy change; the copy sections themselves fit.

`tests/a11y/onboarding.spec.ts`, "landing page, narrow", checks only `main` for this reason and names this todo.

## Steps

1. At widths under about 380 px, shorten or hide the header button's label, or move it into the menu, so the logo, the button and the menu button fit in 320 px.
2. Widen the "narrow" test from `main` to the whole document.
3. Re-run the onboarding a11y project. This is a visible change to the header, so it follows the visual-preview rule if the layout changes.
