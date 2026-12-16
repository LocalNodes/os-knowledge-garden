---
created: 2026-11-11
title: With the launch open, a failed first price read followed by a retry loses the invite's code answer, so a typed pilot code shows paid words
area: onboarding
gate: launch
source: Codex code review round 2 of 23-45 (`lane/23-plain-words`), one MEDIUM left when the 2-round circuit breaker was spent
---

**What happens:**
- The launch is open, and the visitor has a live invite cookie.
- If the first `/api/price` read fails, `codesApply` stays false (`app/components/OnboardingForm.vue:69`).
- The submit retry calls `readPrice` (`app/utils/onboarding-flow.ts:246`). It keeps only the price text and drops the reply's `invited` and `inviteCode`.
- On the next press, the form shows paid words and skips the code check, but checkout still applies a typed pilot code.
- Money is not affected: the pilot is applied correctly. The visitor sees the wrong words for their offer.

**Why it waits:** paid sign-ups are closed today, so the precondition (launch open) cannot occur for the first pilots. Pilot grade before launch grade.

**Fix:** keep the `invited` and `inviteCode` that the recovered reply carries, in the state that `codesApply` and the offer words read. Test: launch open, invite cookie, first price read fails, the retry succeeds, then a typed pilot code shows the pilot words and runs the submit check.

**Before:** the launch flag (`NUXT_LAUNCH_OPEN`) is turned on in production.
