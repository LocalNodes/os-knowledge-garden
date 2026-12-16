---
phase: 23-self-serve-onboarding
plan: 45
status: complete
completed: 2026-11-24
mode: done in substance before this lane; checked, not rebuilt
---

# 23-45 summary: plain words on the sign-up path

**Done before this lane, merged in the sign-up app** as `75065d2` "Sign-up pages and mails say what things cost in plain words (#14)" (branch commits `d9e446d`, `a969f9c`, `039a210`, `ac9269e`). Checked on onboarding hub `main` 2026-11-24.

## Evidence, step by step

- **Step 1 (continue page and notice mail):** `app/utils/pilot-continue-flow.ts:22` "Your free pilot ends on ${date}. If you do nothing, we won't charge you anything."; `:27` the price-missing sentence; `server/utils/mail-copy.ts:316` "After that, the site costs ${price} only if you choose to keep it; we charge only if you say yes."
- **Steps 2 to 4 (form, progress, failure words, error page, AI choice):** `039a210` (the AI choice names each option in plain words and explains an API key), `ac9269e` (the error page says a page is missing or could not open and never shows the code).
- **Step 5 (guards):** `a969f9c` (one check reads everything a sign-up path shows against the plain-words rules; the claims check bans two more phrases).
- **Review:** Codex round 2 (`23-45-CODE-REVIEW-R2.md`) left one finding NOT RESOLVED at **MEDIUM** (price recovery on `OnboardingForm.vue:69` bypasses the initial-success path when launch is open with an invite cookie), no HIGH. Under H3 it is a todo, not a round; it is covered by `.planning/todos/pending/2026-11-11-open-launch-price-retry-loses-invite-offer.md`, and only bites with `NUXT_LAUNCH_OPEN` on, which is the owner's (U9).

## Out of scope, as planned

The late yes and the two money findings went to the todo the plan names (scope split, orchestrator ruling 12:55); the late yes then shipped as `5d5f6a3` (#19).
