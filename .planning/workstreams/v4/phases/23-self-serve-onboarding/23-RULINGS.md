# Phase 23: orchestrator rulings during execution

Rulings from the orchestrator (BRIEF-1103 LocalNodes go-to-market) given while Phase 23 ran. Plans that these rulings touch must follow them even where the plan text says otherwise.

| Date | ID | Ruling | Affects |
|------|----|--------|---------|
| 2026-11-07 | P-1 | 22.1 waves 3-4 had no owner, so the Phase 23 pane runs 22.1-03, then 22.1-07, then 22.1-08 first, as written and test-first. 23-03 and 23-01 run alongside. 22.1's other plans (05, 06, 09-12) are not Phase 23's; a 22.1 resume note lists them. | D-27 preconditions for 23-02, 23-04 and later |
| 2026-11-07 | P-2 | Onboarding repo: commit only on the local branch `lane/phase-23` in `~/Code/localnodes/localnodes-onboarding`, push URL `no_push`. GitHub main auto-deploys the live landing page through Vercel. The orchestrator opens and merges onboarding PRs, after the Stripe-mode check. Where a plan precondition says "merged on the onboarding checkout's main", read it as "committed on `lane/phase-23`". | 22.1-08 and every Nuxt plan |
| 2026-11-07 | P-3 | After 22.1-08: 23-02, then 23-04, in order, with no rebase workaround. | 23-02, 23-04 |
| 2026-11-07 | P-4 | Leave the DDEV site fresh3-p25 running; it belongs to the Phase 25 session. Phase 23's Drupal lane is `~/Code/localnodes/fresh3-p23` (DDEV project fresh3-p23). | All Drupal plans |
| 2026-11-08 | R1 | Full server: 23-17 also saves the waiting address on the capacity read for an invited session, so "We'll email you when there's room" holds on the full-server screen, which has no checkout button. Cover it with a test. | 23-17 |
| 2026-11-08 | R2 | The canvas went to Tom in the 22-UI-SPEC Part 1 teal, with the "review wording and states, not colour" caveat. Palette B arrives with 22.1-08. | 23-01 Task 3 |
| 2026-11-08 | R3 | TA-8 is asked as the Resend dashboard path only. The API command goes into the 23-21 runbook from Resend's docs when that plan runs. | 23-21 |
| 2026-11-08 | R4 | Title Case for page titles on the sign-up pages is correct (Tom, 2026-11-07, 22-UI-SPEC Part 6). Buttons, alerts and body text stay sentence case. | 23-19, 23-20, 23-28 and every sign-up screen |
