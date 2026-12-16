---
created: 2026-11-26
title: The emailed-link offer waits 20 seconds when sign-in goes away after a click
area: localnodes_web3/js/signin.js (sync)
source: Codex, both reads of the sign-in order work at 9fbbefc49 (LOW in the first pass, MEDIUM in the second; non-blocking)
severity: MEDIUM (the higher of the two reviewer ratings)
gate: none
---

Sign-in fallback when the sign-in goes away after a click. In localnodes_web3/js/signin.js, sync() offers the emailed link when the panel's button disappears only while no sign-in is being watched (`lost && !watching`). If a member clicks "Sign in" and the panel's mount then disappears within 20 seconds, the page waits for the 20-second timer and shows the line as "stalled" without moving focus to "Email me a sign-in link". The link stays visible and usable, so sign-in is not blocked. Fix: in sync(), when the button is lost while a watch is active, stop the watch and offer the link as failed (focus moves); add a spec that clicks, removes the mount at 5 s, and expects state "failed" with focus on the link before 20 s.
