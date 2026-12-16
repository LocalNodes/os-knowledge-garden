---
slug: event-date-tile
branch: 22.1-event-date-tile (from hub main e861307b)
status: in-progress
---

# Event date tile

A dark date tile (`SAT / 14 / MAR`) on event cards (the event teaser), as in the app-look mock.

## Decisions

1. **Where:** in the text column, left of the tag, title and date line (CSS grid on `.teaser__content` only when the tile is there). Not in the image column: socialbase hides `.teaser__image` below its media query, so a tile there vanishes on phones.
2. **Template:** `templates/node/node--event--teaser--localnodes--sky.html.twig` = socialblue's `node--event--teaser--sky.html.twig` plus one line (`{{ content.ln_event_date }}`) at the top of `card_body`. Suggestion `node__event__teaser__localnodes` appended for event teasers only; only the `__sky` variant is registered, so other styles keep the stock teaser. Kernel drift test: stock file plus one line.
3. **Date parts:** built in `localnodes_platform_node_view()` from `field_event_date` with the date formatter (`D`, `j`, `M`, translated), the same timezone rule as `_social_event_format_date()`: viewer timezone, or UTC for an all-day event. No tile when the date is empty. Cache contexts `timezone`, `languages:language_interface`.
4. **Accessibility:** the stock date line stays (time, year, sr-only label). The tile is `aria-hidden="true"`, plain spans, nothing focusable. Its contrast is measured in the spec.
5. **Colour:** no band token exists; the tile fill is `text-strong`, the day `surface`, weekday and month `tint-line`. No new token. Pairs in `stylesheet_pairs.mjs`. Labels 12px, not the mock's 10px.
6. **View modes:** teaser only. Activity (home feed), small teaser, featured and hero keep the stock date; listed in READY.
7. **Fixtures:** `seed.php` seeds two events in A11y Garden, far-future at 12:00 UTC (same day in any timezone): one with a picture, one without and with a long title. Printed as `LN_EVENT` and `LN_EVENT_LONG`; the spec reads `/group/<LN_GROUP>/events`.

## Tests (red first)

- Kernel `EventDateTileTest`: parts for a timed event, previous day in America/Denver for 02:00 UTC, all-day event in UTC, empty date gives no tile, cache contexts.
- Kernel `EventTeaserTemplateTest`: drift guard, suggestion only for event teasers, sky hook registered.
- Browser `event-date-tile.spec.ts`: tile shows the right parts, aria-hidden, text contrast >= 4.5 on its fill, sits left of the title at 1280 and 320, no sideways scroll at 320 with the long title, axe clean on the cards.

## Not done

- No new design token. Activity and other view modes untouched.
