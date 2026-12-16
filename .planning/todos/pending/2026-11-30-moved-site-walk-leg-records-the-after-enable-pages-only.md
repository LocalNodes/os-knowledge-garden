priority: P2 | cluster: tests
created: 2026-11-30
title: The moved-site walk leg records the pages after the module is turned on and does not fail on them
source: the phase gate's second Codex pass of ref 17b1de8d4278db27413e21c0886bb36bb4a5729c (.chief-reviews/61-codex-second-pass.md); rated MEDIUM; confirmed by reading `tests/walk/existing.sh` (the block under `WALK_ENABLE_AFTER`, whose own comment says "Recorded only: PASS or FAIL does not change").

What happens: on a moved site the walk first opens the stock pages, then turns one module on by hand, then opens the rules pages again into `after-module/`. The second page run's exit status is written as a line into `enable-after.txt` and its steps and look lines are copied into the summary, but it does not change the leg's PASS or FAIL. A broken rules page, refusal or members-only answer after the module is on would show as lines in the summary, not as a failed leg. The closing walk's `enable-after.txt` for this cut was read: the module read back off then on, and every after-module line shows its expected answer (403, 404 or 200), so this cut did not pass by this gap; the gap is that a later cut could.

To close: make a failed read-back of the module, or a non-zero exit of the after-module page run, set the leg's status to FAIL, and seed one populated rules state on the moved site so the pages are opened with rules in them.  The script is our own (`tests/walk/existing.sh`).

Reviewer's rating: MEDIUM (second pass), kept.
