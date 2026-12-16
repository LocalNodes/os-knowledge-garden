---
title: Wallet test wait loop, two leftovers from the outside read
created: 2026-11-12
area: tests/e2e-live
gate: none (test code only)
---

Two items the outside read of the wait-loop change left open. Neither can turn a failed run green on its own; both are test-quality follow-ups, so they did not hold the change.

1. **Deadline order and budget.** `wait-loop.ts` checks readiness before it checks the deadline, lets one more pass run when time is exactly up, and gives sleep, reload and load waits no remaining-time budget. A probe with a 100 ms budget returned success at 700 ms of simulated time. The old loop behaved the same way. Fix: check expiry before accepting readiness and bound each awaited step by the time left.
2. **Selector test.** `failure-dump.test.ts` asserts the alert selector through the production constant, so changing the constant to `body` still passes. Fix: assert the literal selector.

Reason recorded for leaving them: both existed before or are test-only weaknesses, the live run has its own job timeout, and the change they came with closes a real leak and a real hang.

3. **Log-row read test.** `setup-reason.test.ts` checks the safe-unserialise option by source text only; an unsafe branch passed those assertions in a probe. Fix: executable PHP fixtures with top-level and nested trap objects. (Production code was probed and does suppress object hooks.)
