---
target: "/onboarding (form, error summary, full state) (first pass), anonymous (the invited person: invited details set as the a11y suite does), http://localhost:3121/onboarding"
total_score: 29
max_score: 40
na_heuristics: 
p0_count: 0
p1_count: 0
target_identity: "url:http://localhost:3121/onboarding"
timestamp: 2026-11-09T06-05-05Z
slug: localhost-3121-onboarding
---
DEGRADED: single-context (the executor has no sub-agent tool). The design review was written down before the detector ran on this pass (`pass-notes-nuxt-first.md` and the measurements in `nuxt-measure/`, taken before any `detect`).

Context loading did not run: `impeccable context` finds no PRODUCT.md or DESIGN.md under `.planning/brand/`. Per the orchestrator's ruling (inbox Q7, 2026-11-08: manual-read) both files were read directly from `.planning/brand/` before this critique, and no root copies exist, in fresh3 or in the onboarding worktree.

Screen: /onboarding (form, error summary, full state). Persona: anonymous (the invited person: invited details set as the a11y suite does). Pass: first. Site: the Nuxt dev server on http://localhost:3121/onboarding from the worktree `/home/dev/Code/localnodes/onboarding-p21b` (branch `feat/22.1-critique-fixes`, base `4b8cc45`), started with `NUXT_LAUNCH_OPEN=true`, no third-party keys. Desktop 1280x800 and mobile 390x844 were both scanned; counts are the worse of the two.

## Design Health Score

| # | Heuristic | Score |
|---|-----------|-------|
| 1 | Visibility of System Status | 3 |
| 2 | Match System / Real World | 3 |
| 3 | User Control and Freedom | 3 |
| 4 | Consistency and Standards | 2 |
| 5 | Error Prevention | 3 |
| 6 | Recognition Rather Than Recall | 3 |
| 7 | Flexibility and Efficiency | 3 |
| 8 | Aesthetic and Minimalist Design | 3 |
| 9 | Error Recovery | 3 |
| 10 | Help and Documentation | 3 |
| | **Total** | **29/40** |

## Priority Issues

- [P2] Controls under 44px: inputs 40, the primary "Continue to card details" 40, "Suggest page types", "Add a type", "Apply code" 32, header links 32, mobile menu button 32. All pass WCAG 2.5.8 (24px); same class as 22.1-11's 35px import buttons (P2)
- [P2] Weight 500 on field labels, nav links and button labels; the brand has 400 and 600 only (labels 14/600)
- [P2] The header carries a second filled primary, "Get early access", beside the form's own primary; brand: one primary per screen. Header chrome is Tom-approved (LANDING.md "Look"), so PUT TO TOM, not changed
- [P2] Full state: page title "Name Your Community - LocalNodes" over an h1 "Waiting for Room"
- [P3] Error summary heading is 16/600 (off the four sizes); error text has a border and words but no icon; on mobile a stray "." follows the footer wordmark

## Deterministic scan

`impeccable detect --cdp 9222 --target <path> --json` (desktop and mobile, `detect/NUXT-*-detect.json`), and `impeccable detect <url> --viewport 1280x800|390x844 --json` (URL mode, same findings):
- overused-font (warning): Montserrat is Tom's approved typeface (BRAND.md section 6, 2026-11-06), false positive, not fixed (D-13)
- bounce-easing (advisory, P3): reported on `body` at line 0 on every page, no element named; the only looping keyframes in the app are the garden illustration's `ping` on /success, so it is a stylesheet-level match, not a defect to fix here
- straggler / unbalanced-heading (advisory, P3): one-word last lines in paragraphs and two headings; recorded, not fixed (mobile form: "later.", "Reference.", "site.")

P0: 0. P1: 0.
