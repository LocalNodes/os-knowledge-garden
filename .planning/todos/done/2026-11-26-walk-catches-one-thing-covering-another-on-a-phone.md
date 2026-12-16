---
created: 2026-11-26
title: The walk catches one thing covering another on a phone
area: tests/walk (the look check)
source: the screen review of the first-decision pages, 11-26 (the walk passed; the review found the assistant button over a heading on a phone)
severity: unrated (a gap in a check; the look itself is with the laptop lead as a finding)
gate: before the next cut that changes a page seen on a phone
---

The walk's look check tests that listed words are present and that the frame exists. It does not see one fixed thing sitting over the page's content. Add, at phone width, a check that no fixed or floating control overlaps a heading, a tab or a button on the walked pages, and fail the walk with a "BROKEN LOOK" line when one does. Prove it bites on a page where the overlap is known.

## Done (2026-11-26)

The existing-site leg checks this at 390 px on every page each cut's pages file lists. It runs at the first screen and at the end of the page. An overlap is a BROKEN LOOK ... OVERLAP line and fails the leg (tests/walk/existing.spec.ts, `overlaps()`; README). Proof: branch walk-phone-overlap-check.
