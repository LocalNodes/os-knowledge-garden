---
created: 2026-11-28
title: Accounts tests: one stale comment and four cases no test would catch
area: safe_smart_accounts, tests
source: the accounts module's late-first-look fix round (11-28), branch late-first-look-reads-the-fund-number on the hub; named by the review reads. From reading, not run.
severity: LOW (the comment, reviewer's rating); the four missed cases carry no rating of their own
gate: none; tests only
---

Stale text: the comment over the send-by-hand test in SponsoredExecuteTest still describes a reverted send costing a fee; the test now gets a refusal before anything is sent.

Cases a wrong change would pass unnoticed:
- A saved search with a later start than the new one (the test's saved search has no start at all).
- An unfinished search after a reverted send treated as "not there".
- A failed payment at an unused number refused only by the community route (the test covers the wallet check only).
- The approvals of a failed payment cleared during its allowed check (the test does not compare them).
