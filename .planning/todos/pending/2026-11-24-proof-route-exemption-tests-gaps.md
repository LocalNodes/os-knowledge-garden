---
title: The signature-proof exemption tests: forms are not checked against the pages that really show them
created: 2026-11-24
area: web3
gate: launch
---

# Three gaps in the tests of pages exempt from a signature proof

From the Codex read of the `group_treasury` 1.0.0-alpha9 lock bump (branch `p38-lock-alpha9`, 2026-11-24); no HIGH.

1. **Existing before that branch (its MEDIUM 2, from reading):** the forms' real host pages are never compared with the list of exempt forms in `ProofRoutesTest`. A payment form already on the list for a marked page could be embedded on an exempt page (the fund page) and the tests would stay green. Do: render each exempt page and assert that every form on it is one the exemption names; failing first with a marked form planted on the fund page.
2. **A ban not shown to fire:** the fix for its MEDIUM 1 pins every service call the "Not now" form makes and bans `->remove` and `\Drupal::`. Planted calls failed through the `->remove` ban and through the call pin; the `\Drupal::` ban was not shown to fire on its own. Do: one planted static call that only that ban can catch.
3. **The "Not now" test reads text instead of watching what the form does (Gemini read of `f96f54b6`, its MEDIUM, from a run):** the test holds the form to storing only that person's own choice by reading its source, and the same call written another way passes it. Do: hold the rule by what the form does when submitted — submit it and assert that only that person's own choice was stored and no fund, approver, payment or vote changed. Result: `lead-handoff/chief/reviews/p38-not-now-exemption-f96f54b6-gemini.md`.
