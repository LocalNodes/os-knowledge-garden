---
type: quick
slug: event-date-tile
status: complete
completed: 2026-11-13
commit: b0d59f5e
---

# Summary

Event cards (teaser view mode, so a group's Events tab and the site-wide All events list) on the app look show a dark date tile (weekday, day, month: `SAT 16 MAR`) left of the tag, title and date line. Red first (`91632ffc`), code `b0d59f5e`, browser checks and fixtures `bc15ab29`, hub main with the group header merged in at `e9bc905f`.

- `EventDateTile` service builds the tile from `field_event_date`; all-day events read the date in UTC, the rest in the viewer's time zone. Cache: the node, `timezone`, `languages:language_interface`.
- `localnodes_platform_node_view()` adds it to event teasers only; `localnodes_platform_theme_suggestions_node_alter()` adds `node__event__teaser__localnodes`, and the `__sky` template is socialblue's stock file plus `{{ content.ln_event_date }}`. Activity, small teaser, full, featured and hero are untouched.
- The tile is `aria-hidden`; the stock "Event date" line stays as the spoken date.
- Labels are white on ink (`surface` on `text-strong`, 17.72). The mock's tinted weekday/month has no text token on a dark fill, so all three lines are white.
- Seed: two fictional events in A11y Garden (picture, and long title with none), reusing the seed's generated cover picture.
- Axe: socialbase's stock picture-corner link trips `aria-hidden-focus`; the spec lets only that through, noted on the open-social axe todo.

Tests: EventDateTileTest OK (6, 63), EventTeaserTemplateTest OK (3, 9); after the merge also GroupHeaderTest (22, 681), GroupHeroTemplateTest (4), GroupTourTest (15), FirstLandingTest (38), ProfileTeaserAriaHiddenTest (9) OK. event-date-tile.spec 5 passed, AI calls []; with group-header and app-look 26 passed, 2 skipped. Contrast PASS (420 OK, 3 EXCLUDED), raw colours PASS (690 files). phpcs: no new findings. Palette-swap proof: fails on content already on main (palette A: import.css's link on paper, 4.43; A, B, teal: a Nuxt mail-colour test; C stops at the generator, so the tile is unmeasured there). For A, B and teal no failure names the tile. The all-day rule matches `social_event`'s stock date line.

Shots: `.planning/workstreams/v4/phases/22.1-localnodes-brand-design-system/event-date-tile-shots/`.
