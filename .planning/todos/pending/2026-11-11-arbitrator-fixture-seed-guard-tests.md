---
created: 2026-11-11
title: Arbitrator fixture seed checks are text matches; test the guards' behaviour
area: fresh3 tests
grade: LAUNCH
---

Codex review of 25-29 item 4 (ac4ff9dd..48c10c15), 2026-11-11: two [LAUNCH] LOW findings, both INTRODUCED, both in `tests/a11y/arbitrator-fixture.test.ts`.
- **:55** The live-seed check proves the guard exists, but not its condition or that it runs before any side effect. An inverted condition, or a write placed before the guard, still passes. Fix: run the PHP guard against a stubbed Drupal module handler and record any attempted writes.
- **:38** Removing the a11y seed's final "fixture enabled" assertion still passes, because the text match hits the earlier pre-install `moduleExists()` call. Fix: check the closing assertion specifically.

Also noted: when test discovery is on, neither seed checks which site it is running against.

Runtime wiring was verified correct (a stubbed run gives the refusal message and exit 1).
