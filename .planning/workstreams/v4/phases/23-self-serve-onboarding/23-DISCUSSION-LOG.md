# Phase 23 discussion log

Human reference only. Not read by the researcher, planner or executors.

**Date:** 2026-11-06. **How:** the planner scouted the code, decided the technical questions itself, and sent seven product, spend and legal questions to the orchestrator (fresh3-64). The orchestrator answered the same day.

| # | Question | Options | Ruling |
|---|----------|---------|--------|
| Q1 | How invited people get through the closed sign-up flow | A invite by email; B private preview deploy; C open the flag | A, with conditions: single-use, short-lived, email-bound token; the server sets the invited flag in session metadata and the webhook re-checks the list; the public gate stays closed; tests for uninvited refused and invited provisions |
| Q2 | Launch-day shape | A waves by kind of group; B one email to all; C invite-only | A as the default; "Tom confirms" in the runbook |
| Q3 | Server room | A waves capped by room; B second server; C both | A now with the polite "full" path; B is a runbook item for Tom |
| Q4 | Price and early-access perks | — | Any price plus an optional per-wave code; Tom sets them before launch |
| Q5 | Lawyer review of terms | — | Terms draft plus a blocking "lawyer reviewed" checkpoint before the first non-test pilot; who and budget go to Tom |
| Q6 | Who pays for sign-up AI and the default tier | — | LocalNodes paid key localnodes-ai-1104, capped per site; billing is a precondition (still closed, Tom reopening) |
| Q7 | Is production Stripe in test mode | — | Not checked (secret). Tom confirms it in a blocking checkpoint; don't assume test mode |

**Planner decisions the orchestrator accepted:** paid sign-ups use `demo_module none` and `gemini_key_tier paid`; the one-time login link goes in the email only; the welcome mail moves to Drupal with the 22.1 template, after the SMTP transport; a failed status frees the lock for retry; refund after 2 failed tries; bring-your-own keys never go in workflow inputs; a size of 9-11 days is fine, to be confirmed after planning; DDEV runs on desktop-dev in an orchestrator-assigned lane.

**Deferred:** second server (runbook), WAAP-F3, three "explore" todos.
