---
created: 2026-11-11
title: Pre-check "already sent" 409 puts Send payment back for the same payment
area: safe_smart_accounts
grade: LAUNCH
---

Codex round 2 (SSA 8eb3e41..0dc5af4), 2026-11-11, [LAUNCH] LOW, INTRODUCED, at `js/transaction-manager.js:469` and `js/safe-configuration-manager.js:310`.

A stale tab that gets the pre-check's "This payment was already sent" 409 puts **Send payment** back for that same payment. This breaks the 21-26 rule that a payment, once sent, never shows Send again. The next click is still refused before the wallet broadcasts, so no fee can be lost, which is why it sits below PILOT.

Fix: on the already-sent 409, reload the payment's state and show the pending view, keeping Send hidden, as the report-time 409 branch already does. Bring the button back only for a sibling-busy refusal on a payment that has not been sent. Add JS tests for both cases.
