# Six accessibility rules fail on Open Social own markup

**Gate:** launch (before sign-ups open to the public). Not a pilot blocker.

The app-look accessibility spec (`tests/a11y/app-look.spec.ts`) lists six axe rules that fire on Open Social markup with or without our stylesheet: aria-allowed-attr, aria-hidden-focus, aria-input-field-name, link-name, listitem, target-size. They are not caused by our CSS and cannot be fixed with CSS alone.

**To close:** for each rule, find the template or render array in Open Social or socialblue, write the smallest patch, carry it as a composer patch, and offer it upstream. Then remove the rule from the spec known list so a regression fails the test.

Source: brand lane, APP LOOK READY entry, 2026-11-12.

**Also on event cards (2026-11-13):** `tests/a11y/event-date-tile.spec.ts` lets `aria-hidden-focus` through on the event card's picture-corner type link (`card_teaser_type` in socialbase `node--event--teaser.html.twig`) and on the no-picture placeholder link, only on those nodes. Remove that exception when this closes.

