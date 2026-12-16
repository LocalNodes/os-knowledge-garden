---
created: 2026-11-28
title: The tests' stand-in for the fund's number can hide a read
area: safe_smart_accounts, test helpers
source: the accounts module's late-first-look fix round (11-28), branch late-first-look-reads-the-fund-number on the hub; second review read of 3035709 (the first read rated it LOW). From reading, not run.
severity: MEDIUM (the higher of the two reads)
gate: none; tests only
---

The tests' one-time stand-in answers any read of the fund's number while it is set up, without checking the fund or the endpoint; its answers skip the request history; and it passes over a queued answer by its value. A future change that moves a read can then pass tests that say nothing was read.

To build: match the exact request, record the stand-in's answers in the history, check that each set-up answer was used, and drop the value-based pass-over.
