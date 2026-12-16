# Phase 23: Tom's asks, batched

**In short:** Phase 23 asks Tom for things in one sitting only, sitting A, at the canvas review (23-01 Task 3). Launch-day calls wait for sitting B, which is a runbook step after Phase 25, not Phase 23. Everything else is decided or checked without Tom.

Rules (standing user rule and memory "Tom out of verification loops"):
- Ask Tom only for spend, legal, accounts and keys, and product and brand calls. No test walkthroughs, spot-checks or manual test runs.
- The orchestrator (fresh3-64) sends sitting A as **one message**, in the order below, with the one command first for each item. Nothing reaches Tom as a dialog from a phase pane.
- Each answer goes into the Answers table, one row per item, with the date and no secret value. A plan that needs an answer checks its row in a `<precondition>` and halts if the row is still `open`. It never asks Tom again by itself.
- If some answers are still open after sitting A, the orchestrator re-sends **only the open items, together, once**.

## Sitting A: at the canvas review (23-01 Task 3, wave 1)

| ID | Ask | Why only Tom | Needed by (halts until answered) |
|----|-----|--------------|----------------------------------|
| TA-1 | Look at the canvas (`xdg-open .planning/workstreams/v4/phases/23-self-serve-onboarding/23-CANVAS.html`) and reply "approved" or list changes (D-24) | Product and brand call | Every UI plan: 23-05, 23-13, 23-19, 23-20, 23-26, 23-28 |
| TA-2 | Approve or rewrite the one added privacy sentence for LANDING.md §3.9 about the hashed invite list (research Open Question 6; text in 23-UI-SPEC.md) | Legal and brand wording | The first early-access wave (launch runbook step 4); no Phase 23 build waits on it |
| TA-3 | Open https://www.drupal.org/project/ai_provider_openrouter and reply whether the new contrib module drupal/ai_provider_openrouter 1.1.9 may be added (research Package Legitimacy Audit) | Approving new third-party code on member data | 23-16 Task 1 (composer change) |
| TA-4 | Create an OpenRouter test key with a small credit limit, turn on Zero Data Retention in that account's privacy settings, and hand the key over by the private route as `OPENROUTER_TEST_KEY` in the desktop-dev shell (never in chat or a file) | Account, key and spend | 23-06 Task 1 (live probe); 23-23 Task 2 (the bring-your-own test site) |
| TA-5 | Run `vercel env ls production` in the localnodes-onboarding project, or open Vercel → Settings → Environment Variables, and confirm `NUXT_STRIPE_SECRET_KEY` is an `sk_test_` key and `NUXT_STRIPE_PRICE_ID` a test-mode price, without pasting either. In Stripe (Test mode), confirm the localnodes.xyz webhook sends `checkout.session.completed` and `checkout.session.expired`. Confirm the Coolify token in the os-knowledge-garden secret `COOLIFY_API_TOKEN` has `read:sensitive` (D-11, OPS-DIAGNOSIS §5) | Account dashboards; reading the values would expose secrets | 23-21 Task 2, then every dry-run task in 23-22 and 23-23 |
| TA-6 | Turn billing on for the Gemini key's project localnodes-ai-1104 with a per-site cap (D-19) | Spend | 23-21 Task 2, then the first dry-run sign-up in 23-22 |
| TA-7 | Reply "agent OK" to let the orchestrator install `scripts/ops/capacity-push.sh` as a systemd timer on the VPS (it reads /proc and df and posts three numbers every 5 minutes), or "no agent" (research Open Question 8) | A lasting change on the production server | 23-21 Task 2. With "no agent", the dry run pushes one reading by hand over SSH before each sign-up and nothing is installed; the launch runbook then waits for an agent decision |
| TA-8 | Create the Resend contact property `waiting_for_room` for the "LocalNodes early access" segment (the runbook gives the one command; Resend dashboard → Audience → Properties as fallback) (D-08) | Account | 23-21 Task 2, then the full-server check in 23-22 Task 2 |
| TA-9 | Name the lawyer and the budget for the site terms review (D-25). The orchestrator may already have this from Tom; then this row is just recorded | Legal and spend | Sending the /terms text once 23-26 is merged; the verdict is recorded at 23-23 Task 3 |

## Sitting B: launch day (not Phase 23)

Asked from `.planning/gtm/LAUNCH-RUNBOOK.md`, marked "Tom confirms", after Phase 25. Phase 23 builds every one of these as config and never asks for them:

- Launch shape: waves by kind of group (D-07)
- Price and per-wave perks or codes (D-09)
- Stripe live mode (D-11)
- A second server (D-08)
- `HOST_REPORT_EMAIL` for real sites (research Open Question 5). Dry-run sites use a test inbox the orchestrator picks.

## Not asked of Tom

- OpenRouter models and vector size: the orchestrator decides from the probe evidence (23-06 Task 2).
- Which backup each AI choice may fail over to: same provider, same key only (23-10; research Open Question 4).
- The guide walkthrough and the keyboard and screen-reader evidence: automated runs plus independent-model review (23-22 Task 3, 23-29). The unaided human run is recorded as "human pass deferred", for Phase 24's outside organizer.
- The lawyer's verdict comes from the lawyer, relayed by the orchestrator (23-23 Task 3). It is not a Tom sitting.

## Answers

One row per item. Answer values the plans check: TA-1 `approved`; TA-2 `approved` or `rewritten`; TA-3 `approved` or `rejected`; TA-4 `key provided`; TA-5 `confirmed`; TA-6 `billing on`; TA-7 `agent OK` or `no agent`; TA-8 `property created`; TA-9 `named`.

| ID | Answer | Date | Recorded by |
|----|--------|------|-------------|
| TA-1 | approved (with changes T-1 to T-5, recorded in `23-RULINGS-1108.md`); the reviewed artifact was the curated Design canvas, all nine boards | 2026-11-08 | orchestrator (relayed) |
| TA-2 | rewritten (Tom's text; the orchestrator changed "encrypted" to "scrambled form", because the invite list is a keyed hash); exact text in `23-RULINGS-1108.md` and 23-UI-SPEC | 2026-11-08 | orchestrator (relayed) |
| TA-3 | approved (drupal/ai_provider_openrouter 1.1.9); 23-16 runs the package check (maintainers, release age, how it sends requests and handles keys, advisories) before the composer change | 2026-11-08 | orchestrator (relayed) |
| TA-4 | key provided, ZDR on: `~/.openrouter-test.env` on desktop-dev, $5 limit; ZDR on for all providers (Google and open-weight models on "Allow Safety Retention"), training and prompt-publishing free endpoints off | 2026-11-08 | orchestrator (relayed) |
| TA-5 | open: partly verified by the orchestrator (Coolify `read:sensitive`, Stripe CLI on the sandbox account); 23-21 Task 2 checks `livemode` and the webhook events without exposing values | 2026-11-08 | orchestrator |
| TA-6 | billing on | 2026-11-07 | orchestrator |
| TA-7 | agent OK (Tom agreed); install stays an orchestrator deploy step at 23-21, never from a lane | 2026-11-08 | orchestrator (relayed) |
| TA-8 | property created (`waiting_for_room`, a String: send `"true"`) | 2026-11-08 | orchestrator |
| TA-9 | later; a candidate is named (withheld from the public copy) | 2026-11-08 | orchestrator (relayed) |

TA-6 note (orchestrator, 2026-11-07): done. The Gemini project is `localnodes-ai-test`, on Cloud Prepay with a 1000/day cap on gemini-3.8-flash. This is a different project from `localnodes-ai-1104`, the one named in the ask and in D-19; the answer `billing on` stands for the key plans 23-21 and 23-22 use. Tom is not asked TA-6 again.

### Landing build 23-44 questions (2026-11-11)

| ID | Answer | Date | Recorded by |
|----|--------|------|-------------|
| 23-44 Q1 (delete old home sections and their tests) | yes, as a small follow-up after `lane/landing-v5` merges; not before | 2026-11-11 | orchestrator, delegated |
| 23-44 Q2 (1440 layout shift 0.0427 vs 0.01) | font job now, before 23-45: preload Montserrat and a metric-matched fallback; one attempt; ≤0.01 keeps the budget, otherwise budget 0.05 plus a launch todo with the measured number | 2026-11-11 | orchestrator, delegated |
| 23-44 Q3 ("No single person holds the purse") | keep it; (withheld from the public copy: legal advice) | 2026-11-11 | orchestrator, delegated |
