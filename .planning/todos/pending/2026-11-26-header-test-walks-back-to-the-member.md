---
created: 2026-11-26
title: The group header test walks back to the member, or its description says what it walks
area: localnodes_consensus tests (DecisionsWhoDecidesTest::testGroupHeaderBlocksCheckAccess)
source: Codex, second read of the group header patch, 11-26
severity: LOW (the reviewer's rating; the runtime failure it would catch is unverified, the finding is the missing coverage)
gate: none
---

The test's description says a member sees the header "before and after" other visitors, with no cache cleared; the test never comes back to the member. Add a last pass as the member over the same pages without clearing caches (header and card are there), or narrow the description to what is walked.
