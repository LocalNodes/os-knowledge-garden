---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 01
subsystem: ui
tags: [design-canvas, ui-spec, tom-asks, governance, static-html]

requires:
  - phase: 22.1-brand-and-design-tokens
    provides: palette B token values the canvas is built from
provides:
  - "25-CANVAS.html: static build reference for every Phase 25 screen and state (V1 to V10 and the Phase 21 payment page copy changes), carrying Tom's rulings D-28 to D-35 and D-38"
  - "25-TOM-ASKS.md: sitting A and B ask list with the Answers table, TA-2 command dry-run checked"
  - "25-UI-SPEC.md reviewed_at 2026-11-08 and a Review record line, which unblocks the Phase 25 UI plans"
affects: [25-03, 25-10, 25-17, 25-18, 25-19, 25-20, 25-21, 25-22, 25-23, 25-24, 25-25, 25-26, 25-27, 25-28]

actuals:
  tokens: 58000
  tasks: 3
  commits: 6

plan_head_before: 3c2dc23566a54347e46a3eb0ce067f305d0bf437
plan_head_after: 2689fc08e88b5717770e5238e5cd6eb98d629f63

tech-stack:
  added: []
  patterns:
    - "One static HTML file with inline CSS, frames tagged data-audience (member, organizer, steward, admin), banned-word check over member frames"

key-files:
  created:
    - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-CANVAS.html
    - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-TOM-ASKS.md
  modified:
    - .planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-UI-SPEC.md

key-decisions:
  - "Tom reviewed a curated 9-board Design canvas instead of the 146-frame HTML. 25-CANVAS.html stays the build reference for the UI plans."
  - "TA-1 is approved with changes D-29 to D-35 and D-38, applied to the canvas to match the ruled copy in 25-UI-SPEC.md."
  - "TA-5 is answer (a); pushing waits for Tom's confirmation of each push."
  - "TA-2 and TA-3 stay open, which the plan's success criteria allow (answered or visibly open)."

patterns-established:
  - "Canvas times use the D-30 forms with MST named: Full, Short, Time and Relative, one sample timeline across all frames."

requirements-completed: [GOV-03, UX-01, GAS-01]

coverage:
  - id: D1
    description: "25-CANVAS.html renders every V1 to V10 screen and state from the UI-SPEC, in palette B token values, with the test-network banner on money and vote frames, and Tom's rulings D-28 to D-35 applied"
    requirement: "UX-01"
    verification:
      - kind: other
        ref: "25-01-PLAN.md Task 1 automated verify (V2 and V3 strings, no script tag or web font, TA-2 row, dry run recorded): exit 0"
        status: pass
      - kind: other
        ref: "25-01-PLAN.md Task 2 automated verify (V1 and V4 to V10 strings, at least 15 member frames, whole-word banned-word check): exit 0"
        status: pass
    human_judgment: true
    rationale: "Design adequacy is a human call. Tom approved the curated Design canvas on 2026-11-08 (TA-1), relayed by the orchestrator."
  - id: D2
    description: "25-TOM-ASKS.md folds every Phase 25 human-only item into sitting A (TA-1 to TA-5), lists sitting B (TA-6), and holds the Answers table; the TA-2 command prints only two addresses (dry run with stubs)"
    requirement: "GAS-01"
    verification:
      - kind: other
        ref: "25-01-PLAN.md Task 1 verify, TA-2 row and 'dry run OK' present"
        status: pass
    human_judgment: true
    rationale: "Tom's real run of the TA-2 command and the faucet funding (TA-3) have not happened. Only a person with his accounts can do them, and they block 25-03."
  - id: D3
    description: "Tom's canvas review is recorded in 25-UI-SPEC.md (reviewed_at and a Review record line) and the TA-1 row is approved with no secret in the ask file"
    requirement: "GOV-03"
    verification:
      - kind: other
        ref: "25-01-PLAN.md Task 3 automated verify, run as written: exit 0"
        status: pass
    human_judgment: false

duration: "continuation about 40 min (the plan spans 2026-11-07 to 2026-11-08, with the wait for Tom's review between Task 2 and Task 3)"
completed: 2026-11-08
status: complete
---

# Phase 25 Plan 01: Design canvas, Tom's asks and the review record Summary

**A 154-frame static design canvas for every Phase 25 screen and state (V1 to V10 plus the Phase 21 payment copy), carrying Tom's rulings D-28 to D-35 and D-38, with his ask list and the review recorded in the UI-SPEC so the UI plans can start.**

## Performance

- **Duration:** continuation about 40 min (plan spans 2026-11-07 17:01 to 2026-11-08, with the wait for Tom's review between)
- **Started:** 2026-11-07T17:01 MST (first task commit a8c8813)
- **Completed:** 2026-11-08T06:06Z
- **Tasks:** 3 of 3
- **Files modified:** 3 (25-CANVAS.html, 25-TOM-ASKS.md, 25-UI-SPEC.md)

## Mandatory reads

This continuation read, in full, before any work: the lane rules (`p25-lane-rules.md`), `execute-plan.md`, the summary template, `25-01-PLAN.md`, `25-CONTEXT.md` § Execution rulings, and `25-UI-SPEC.md` (V2 to V8, Payment rows, Dates and times, and the Copywriting Contract). The lane rules override the generic workflow: this SUMMARY is committed by path, and STATE.md, ROADMAP.md and REQUIREMENTS.md were not touched.

## Accomplishments

- **Canvas covers V1 to V10 and every state.** 154 frames, 64 of them member frames, all passing the whole-word banned-word check. Tool names appear only in the organizer "Technical details for other tools" frame, network names only on V6, V7 and V10.
- **Tom's rulings applied to the canvas** so it matches the ruled copy in the UI-SPEC:
  - D-29: payment rows read "Amount / Paid from / Pay to" with names, never addresses, on V2, V4 ("Carried out") and V5 (form order Title, Currency, Amount, Paid from, Pay to, Why). A new V2 frame shows "An account outside the group". The V9 alert text now says "to Ana Ruiz", not an address.
  - D-30: every time and date uses US form with MST named. The 14:30-style examples are now "2:30 PM MST", "Nov 9, 2:30 PM MST" style, and "November 9, 2026 at 2:30 PM MST". Hover titles on `<time>` hold the Full date. The V10 monthly reset reads "November 30, 2026 at 5:00 PM MST".
  - D-31: the ⅓ ½ ⅔ buttons beside "How many votes a proposal needs" on V6, plus a pressed-state frame and a no-buttons frame.
  - D-32: the empty "How long the safety check lasts, in hours" field with "Hint: 1 hour." in its help text, the admin-details help line, and the new validation line.
  - D-33: the "Add new members to the approval list automatically" checkbox with the spec help text, drawn checked for a request or invite-only group and unchecked for an open group. The V7 summary card carries the matching new-members line, in both variants.
  - D-34: the proposer wording "Members with the proposer role (group managers and the fund's signers always have it)" on V6, and "Members with the proposer role can propose" on V1.
  - D-35: the V7 signing panel shows "Confirmation 2 of 3" above "Confirm it in your wallet."
  - D-28: V8 "Let them propose" and "Remove their proposing" rows, the "Remove their vote and proposing (left the group)" row, the "Selected because ..." reason lines, and the "Always has it (...)" and "Remove ‹name›'s proposing" lines under Who can propose.
  - Also from the spec: the V1 "Changes waiting" notice and the "Changes to approve in ‹group›" email.
- **Review recorded.** `25-UI-SPEC.md` has `reviewed_at: "2026-11-08"` (the 2026-11-06 value was the UI checker's date) and the Review record line under Checker Sign-Off naming the Design canvas Tom reviewed.
- **Ask list on record.** TA-1 approved, TA-5 answered (a), TA-2 and TA-3 open, TA-6 asked later.

## Task Commits

1. **Task 1: V3 vote flow on V2 plus the ask file** - `a8c8813` (docs)
2. **Task 2: every other V screen and state** - `910f195` (docs)
   - Fix found after Task 2: V10 limit-reached meters full - `dde7d75` (fix; first recorded as 786d53c before the branch was rewritten, same content)
3. **Task 3: sitting A, after the relayed reply**
   - Canvas carries D-28 to D-35 - `3288426` (docs)
   - Review record in the UI-SPEC - `2689fc0` (docs)

TA-1 answer row (`e9500ab`) was committed by the orchestrator. **Plan metadata:** the commit that adds this SUMMARY.

## Files Created/Modified

- `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-CANVAS.html` - the build reference for every Phase 25 UI plan
- `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-TOM-ASKS.md` - sitting A and B list and the Answers table
- `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-UI-SPEC.md` - `reviewed_at` and the Review record line

## Decisions Made

- Tom reviewed a curated 9-board Design canvas instead of the 146-frame HTML, and 25-CANVAS.html stays the build reference. The two can differ in layout detail. The ruled copy in 25-UI-SPEC.md is the tie-breaker.
- One sample timeline for the dates, so the frames agree with each other: proposal made Nov 6, 9:12 AM MST; voting ends Nov 9, 2:30 PM MST; ended proposals end at 1:30 PM MST; the safety check ends at 2:30 PM MST; the wrong result is challenged at 2:05 PM MST.
- A free-text proposer body ("at 6:00 PM, starting in December") keeps no timezone, because it is the proposer's own text and not a site-formatted date.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] The generator lacked the V10 full-meter fix**
- **Found during:** Task 3 (applying Tom's changes)
- **Issue:** Rebuilding with `build.py all` overwrote the committed canvas and, as expected, reverted the daily and monthly limit-reached meters to 24% and 16% because the fix was made in the HTML only.
- **Fix:** Added a `full=` parameter to the V10 builder in the generator, then confirmed that a rebuild matched the committed canvas byte for byte before any ruling was applied.
- **Files modified:** generator `v8v9v10.py` (scratchpad, not in the repo)
- **Verification:** `git diff --quiet` on the rebuilt canvas against the committed one
- **Committed in:** `3288426` (part of the canvas rebuild)

**2. [Rule 2 - Missing critical] Spec parity beyond the eight named items**
- **Found during:** Task 3
- **Issue:** Applying D-29 to D-35 alone would have left the canvas disagreeing with the updated spec in places the rulings touch: the old "Only members organizers choose" wording on V1, V6 and V8, the old "Stop ‹name› proposing" button, the old "To / From" rows, the V4 "Carried out" alert copy, and addresses in the V9 alert.
- **Fix:** Brought those places to the spec wording, and added frames for states the spec names that had none: V1 changes waiting, the changes-waiting email, V2 recipient outside the group, V6 fraction pressed and hidden, V6 open group, V7 summary with the setting off, and V8 every-change wording.
- **Files modified:** `25-CANVAS.html`
- **Verification:** Task 1 and Task 2 automated verifies, exit 0
- **Committed in:** `3288426`

**Total deviations:** 2 auto-fixed (1 blocking, 1 missing critical). **Impact on plan:** No scope creep beyond making the canvas match the ruled spec. The extra frames raised the count from 146 to 154.

## Issues Encountered

- The generator lives in the session scratchpad and is not committed. Further canvas changes should edit the HTML directly, or the generator has to be preserved first.
- The `commits:` frontmatter value is the 6 commits that carry the `(25-01)` scope. The plan-head ledger range counts 115 commits because the shared lane tree interleaves other plans' commits, so the range count would not measure this plan.
- The first patch run of the canvas changes partly applied before an assertion stopped it. The partial edits were reviewed and de-duplicated before the build, and no duplicate frame ids remain.

## Known Stubs

None. The "Coming" badge on the V1 organizer card is the BRAND.md honesty marker for Phase 26, not a stub.

## Authentication Gates

None.

## User Setup Required

External services require manual configuration, all Tom-only and not done yet:
- **TA-2:** Tom runs the one command in his own terminal. It creates the Synpress seed, its password and the CI relayer key into GitHub secrets, and prints two public addresses.
- **TA-3:** Tom funds those two addresses with about 0.1 Sepolia ETH each.

Both are open and **block 25-03** (the Wave 0 live check). No secret or seed was written anywhere.

## Next Phase Readiness

- **Ready:** the UI plans (25-10, 25-17 to 25-26) may start. The review record exists, and the canvas matches the ruled copy.
- **Blocked:** 25-03 waits for TA-2 and TA-3.
- **TA-5 is (a)**: drupal.org projects `safe_governance` and `gas_sponsor`, and the GitHub repo `LocalNodes/gas-sponsor-relayer`, are created empty. **Pushing waits for Tom's confirmation of each push**, on 1.0.x or main with no tags, after the phase tests pass. Nothing was pushed from this lane.
- **Not drawn:** the recipient page under a payment for "An account outside the group" has no layout in the spec beyond "shows the account ID with Copy ID and the public record link". The UI plan that builds it should confirm the page copy.

## Threat Flags

None. The canvas is static HTML with no script, network or secret surface, and TM-60 held: the dry run printed only two addresses and the ask file holds no seed or key.

## Self-Check: PASSED

- Files found: `25-CANVAS.html`, `25-TOM-ASKS.md`, `25-UI-SPEC.md`
- Commits found as ancestors of HEAD: `a8c8813`, `910f195`, `dde7d75`, `3288426`, `2689fc0`
- Task 1, Task 2 and Task 3 automated verifies re-run after the final canvas rebuild: all exit 0

---
*Phase: 25-group-governance-snapshot-zodiac-hats*
*Completed: 2026-11-08*
