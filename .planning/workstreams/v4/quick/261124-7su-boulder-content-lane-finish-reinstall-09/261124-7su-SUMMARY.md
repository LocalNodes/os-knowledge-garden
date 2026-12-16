---
quick_id: 261124-7su
status: complete
workstream: v4
---

# Summary 261124-7su: boulder-content lane finished

One commit on branch `boulder-content` (on hub main `87e4581a`): the Boulder demo rewritten for a neighbour, demo event times in the site's local time, and the fix round. Not pushed, merged or deployed. The `html/` tree is `0267c3c0`; the tests and the site check below ran on that tree.

## Fresh install (ln-boulder-content, as the entrypoint does it)
`site:install social --site-name=LocalNodes`, `en localnodes_platform`, `DEMO_MODULE=boulder_demo drush en boulder_demo`, `localnodes-demo:install boulder_demo`:
- timezone America/Denver, name "Boulder Creek Neighbors", slogan "Events, notes and a shared fund for our neighborhood";
- "Creek path litter pick" (`+14 day|09:30`) stored `2026-12-08T16:30:00` (UTC); shown "8 December 2026 09:30 - 11:30 (MST)" signed out and to mira_solano (profile America/Denver);
- signed out `/`, `/community-events`, `/all-groups`, `/all-topics`, `/explore`: zero hits for the old insider words, "Evening Hosts" and "Solstice";
- Evening Hosts (members-only): member mira_solano 200, non-member lucia_trujillo 403, signed out 307 to sign-in.

## Cross-model read (H26 as amended), ref `a6fc7d56`
- Codex: 1 HIGH, 1 MEDIUM, 0 LOW. Gemini (agy, run by the chief): 0 HIGH, 1 MEDIUM, 3 LOW.
- HIGH (Codex), fixed: the install hook replaced UTC and the name "LocalNodes" even when an operator chose them. Boulder's name and timezone now apply only when the entrypoint asks for a fresh Boulder demo (`DEMO_MODULE=boulder_demo`, enabled right after `site:install`), and a name passed in `DRUPAL_SITE_NAME` is always kept. Tests `testNoDemoRequestKeepsUtcAndName` and `testNamePassedByOperatorIsKept` failed on the old hook (2 failures) and pass now.
- MEDIUM (Gemini), fixed in the same round: `DemoDate::day()` counted days in PHP's timezone, not the site's, so pack tokens and pack events could land a day apart. `day()` now counts on the site's calendar. `testDayCountsOnTheSiteCalendar` failed on the old code ('2026-12-01' for '2026-11-01') and passes now.
- MEDIUM (Codex, the wallet event title) and the LOWs: todos `2026-11-24-boulder-demo-wallet-event-title.md`, `2026-11-24-boulder-demo-read-lows.md`. The LOW about the test leaving PHP's timezone changed was fixed in passing.

## Tests on the final tree (scripts/run-phpunit.sh, one at a time)
- boulder_demo/tests: OK (10 tests, 11 assertions)
- localnodes_events_calendar/tests: OK (23 tests, 333 assertions)
- localnodes_demo_packs/tests/src/Unit: OK (342 tests, 11959 assertions)
- DemoPluginsTest: OK (11 tests, 170 assertions), exit 1 from deprecation notices only
- VisitorHomePageTest: OK (8 tests, 51 assertions)
- DemoFeaturesTest: OK (2 tests, 170 assertions), exit 1 from deprecation notices only
- PackWalkTest: OK (2 tests, 24 assertions), exit 1 from deprecation notices only
- localnodes_messages Functional: Tests: 9, Assertions: 351, Errors: 2, both "Site export is not available while direct messages are switched on." in MessagePrivacyTest. They come from main's `8cb50f0b` (11-12) and are the known todo `2026-11-14-message-privacy-test-expects-export-refusal.md`; this commit touches no export or messages file.

## Decisions
- Run inline by the lane worker, with no planner or executor subagents: the dispatch allows no helpers.
- The "fresh demo" signal is `DEMO_MODULE=boulder_demo`. A developer who enables the module by hand gets no name or timezone change and has to set them, or pass that variable.

## For the redeploy (reported, not done)
The live Boulder app's `DRUPAL_SITE_NAME` should become "Boulder Creek Neighbors". With a name passed there, the hook keeps it as given.
