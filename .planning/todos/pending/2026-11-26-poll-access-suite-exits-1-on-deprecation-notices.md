---
created: 2026-11-26
title: The quick poll's access suite passes its tests but its runner exits 1 on deprecation notices
area: localnodes_quick_poll tests (QuickPollAccessTest), the test runner's deprecation settings
source: the votes-tab work's report, 11-26 night; laptop lead: "a todo (the runner should not fail on notices from code outside the change), not a hold"
severity: LOW (test tooling)
gate: none
---

`QuickPollAccessTest`: `OK (14 tests, 349 assertions)`, then exit 1 on 14 unsilenced `explode(): Passing null` deprecation notices from code outside the module's diff. Find the caller, fix it if it is ours or list it as a known notice if it is not, so a green suite exits 0.
