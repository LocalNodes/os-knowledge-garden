---
created: 2026-11-25
title: Four points from the two code reads of the site's enrolment with its fee service (none blocking)
area: fee service safeCreate.js and its site-binding test; tests/e2e/fork/fork.sh; localnodes_web3 Sponsor/SiteEnrolment.php
source: Codex, two reads of the joined site side (report lead-handoff/chief/reviews/p45-joined-alpha1-report.md): "VERDICT: 0 HIGH, 2 MEDIUM, 4 LOW" and "VERDICT: 0 HIGH, 1 MEDIUM, 0 LOW"
severity: 2 MEDIUM, 2 LOW (the reviewer's ratings; from reading)
gate: none for test-network sites
---

1. MEDIUM, fee service (safeCreate.js:334): when the first estimate looks like a failure and the balance read also fails, creating a fund answers "will not work" instead of "try again". The site then records the set-up as held, with no retry. Fix: answer "try again" while funding is unresolved; answer "will not work" only for an independent failure. A new set-up attempt stops; payments and the site go on.
2. MEDIUM, test tooling (tests/e2e/fork/fork.sh:29): the local-only switch clears the provider settings, but an existing fork keeps its provider, so reset and check can still reach it. Fix: refuse reset and check of an existing fork in local-only mode; allow clean-up.
3. LOW (SiteEnrolment.php:218): every empty or not-found refusal reads as "the fee service is an older version", whatever the answer's status, so an empty refusal from a gateway gets the wrong sentence. Fix: keep the status and require "not found". Cron still retries.
4. LOW, fee service test (site-binding.test.js:216): the test seeds an unconfirmed creation, so its created-funds check proves nothing. Fix: seed a confirmed one.
