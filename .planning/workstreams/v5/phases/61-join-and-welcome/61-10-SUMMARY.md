---
phase: 61-join-and-welcome
plan: 10
subsystem: testing
tags: [review-gate, codex, word-scan, money-guard, php-tests, launch-gate, gemini-owed]

requires:
  - phase: 61-join-and-welcome
    provides: "Plan 21's funds-off and walk records on cut 639228d7f, plan 22's closed-list compare and built note (lane=0 other=1 todo=2)"
provides:
  - "The gate record test-results/p61/gate.txt: final_ref 17b1de8d4278db27413e21c0886bb36bb4a5729c, open_high=0, gemini=owed"
  - "Two Codex reads of that ref (the second fresh) and a Gemini prompt written and owed, all under .chief-reviews/ (not in git)"
  - "Six todo files and two launch-gate rows for the findings"
affects: [61-11]

requirements-completed: [JOIN-01, JOIN-02, JOIN-03, JOIN-04, JOIN-05, JOIN-06]
plan_head_before: 17b1de8d4278db27413e21c0886bb36bb4a5729c
plan_head_after: f9ec4c922
commits: 1

actuals:
  tokens: 30000
  tasks: 3
  commits: 1

coverage:
  - id: D1
    description: "The word scan of added lines is clean and shown to fire; nothing changed in the money modules, contrib, patches or the composer files"
    requirement: JOIN-06
    verification:
      - kind: command
        ref: "Task 1 automated verify (exit 0, TASK1-VERIFY-PASS); test-results/p61/word-scan.txt ends word_scan_hits=0"
        status: pass
    human_judgment: false
  - id: D2
    description: "npm test and bash scripts/test/php.sh pass on one ref; the funds-off and walk records ran on the same code"
    requirement: JOIN-06
    verification:
      - kind: command
        ref: "test-results/p61/gate-tests.txt (npm_test_exit=0, php_sh_exit=0, fundsoff_ref and walk_ref on identical code)"
        status: pass
    human_judgment: false
  - id: D3
    description: "Codex read the diff twice on one ref, the second pass fresh, and neither leaves an open HIGH; the Gemini prompt is written and owed"
    requirement: JOIN-06
    verification:
      - kind: command
        ref: "Task 2 and Task 3 automated verifies (TASK2-VERIFY-PASS, TASK3-VERIFY-PASS)"
        status: pass
    human_judgment: false
  - id: D4
    description: "Whether the reviewers' ratings are right and whether leaving the MEDIUM findings as todos is the right call"
    verification: []
    human_judgment: true
    rationale: "Ratings are copied as given; the sorting of each finding into a todo or a launch-gate row is mine, by the plan's rule"

duration: 270min
completed: 2026-11-30
status: complete
---

# Phase 61 Plan 10: The review gate Summary

**One review ref, 17b1de8d4278db27413e21c0886bb36bb4a5729c, with a clean word scan, no money or contrib change, `npm test` and `php.sh` green, and two Codex reads (the second fresh) that leave no open HIGH; no fix round was needed, the findings went to six todo files and two launch-gate rows, and the Gemini read is owed.**

## Precondition

Met before step 1: plan 21's summary records `fundsoff_findings=0`, `signin_findings=0` and both existing-site legs as PASS on cut 639228d7f; `grep -c '^result: issue'` on 61-UAT.md printed 0; the built note's last line is `differences=23 decided=7 stock=13 lane=0 other=1 todo=2`; no `p61-` container was running at the start or at the end (`docker ps | grep -c p61` printed 0). The lane's DDEV runner `ddev-ln-meetup-setup-*` ran the PHP tests and was left running as it was found.

## Task 1: word scan, money-module guard, tests on one ref

No tracked file changed in this task, so there is no task commit.

**Word scan** (`test-results/p61/word-scan.txt`, in full):

```
scan over git diff origin/main...HEAD -- recipes docker html/modules/custom tests scripts at HEAD 17b1de8d4278db27413e21c0886bb36bb4a5729c
added lines scanned: 7453 (after dropping the group-tag and canvas lines)
pattern fires on the sample line (+ per D-03 and R3-1128): yes (1 match)
regex hits: none
read by hand: comments, labels, test names and quoted two-word strings; no person name. Two role words seen, not names (a "laptop lead" in a walk README line, "the owner's drawing" in a comment); left as they are.
word_scan_hits=0
```

There was no hit, so there is no removal commit and no second scan (nothing changed between the scan and the final one; the pattern is the plan's `RX`). The hand read: the capitalised words inside comments (Open, Social, About, Rules, Group, Topics...) and the quoted two-word strings (invented group names such as "Fictional Garden Circle", stock labels such as "Say Hello") hold no person's name. The two role words are not names, and I left the lines alone so the cut stays on the code that was walked.

**Money-module guard:** `git diff --quiet origin/main...HEAD` over `html/modules/custom/localnodes_platform/modules/localnodes_web3`, `html/modules/contrib`, `patches`, `composer.json` and `composer.lock` succeeded; the other money modules (`siwe_login`, `safe_smart_accounts`, `group_treasury`, `safe_governance`, `gas_sponsor`) are not in this repository's custom folder, and the guard's contrib path holds them, so the one guard covers them.

**Review ref** `R=17b1de8d4278db27413e21c0886bb36bb4a5729c` (HEAD before any commit of this plan):

- `npm test`: exit 0; `Tests  169 passed | 157 skipped (326)` and `Test Files  14 passed | 6 skipped (20)`. I did not look into why 157 are skipped; the run exit 0 is the gate's own measure.
- `bash scripts/test/php.sh`: exit 0; `php tests: 482 units, 3602 tests, 111248 assertions, 0 failures, 0 errors, 0 skipped, 126341 deprecation notices`; report `/home/dev/orca/workspaces/fresh3-orca/new-milestone-prototype/test-results/php/run-20261130T160204Z-1642165/report.xml`. No `RED` line.
- Step 4: the code under `html`, `recipes`, `tests`, `docker` and `scripts` is identical at `R` and at the cut 639228d7ffb639f2876c6dbb44207798c8d82a84 of the funds-off records and of the walk records (`git diff --quiet` held; the commits after the cut are `.planning/` only), so plan 21's running-site tasks were not run again and no Docker test site was started. `fundsoff_ref` and `walk_ref` are both that cut. The pictures and the built note keep plan 22's compare at the same cut.

Task 1's automated verify printed `TASK1-VERIFY-PASS`; `git check-ignore -q .chief-reviews/61-review-brief.md` succeeds.

## Task 2: brief, Codex twice, Gemini prompt

- Brief `.chief-reviews/61-review-brief.md`, first line `Ref: 17b1de8d4278db27413e21c0886bb36bb4a5729c`; carries lines 5 and 8 of `review-note.md` word for word, the drawing's path, merge `31dae4070` and its three conflict files, the seven decided differences with their decision numbers (the journey lead's, as the context file says), and the rest of the built note's differences as differences. It holds none of my conclusions.
- First pass: `CODEX_HOME=$HOME/.codex-laptop codex exec -s read-only -C "$PWD" -o .chief-reviews/61-codex-first-pass.md "$(cat .chief-reviews/61-review-brief.md)" < /dev/null`, exit 0.
- Second pass: a new `codex exec` call with the same brief and nothing added, `-o .chief-reviews/61-codex-second-pass.md`, exit 0.
- `test-results/p61/gate-ref.txt`: `brief_ref`, `first_pass_ref` and `second_pass_ref` all `17b1de8d4278db27413e21c0886bb36bb4a5729c`.
- **Gemini: owed.** Prompt `.chief-reviews/61-gemini-prompt.md`, ref `17b1de8d4278db27413e21c0886bb36bb4a5729c`, not run. Gemini is not a gate for a test-network or funds-off site; the read is owed before any real-money network.

Task 2's automated verify printed `TASK2-VERIFY-PASS`. No command was refused.

## Task 3: findings and the fix round

Neither pass has a HIGH, and neither found a leak of private data, a money move or a break of the main path. Both passes name the money modules unchanged. By the plan, the fix round is for a HIGH or such a finding; there was none, so no code changed and no round was made, no second round of tests, walk or Codex was needed, and the final ref is the review ref.

Findings with the reviewer's rating as given (FP = first pass, SP = second pass):

| # | Finding | Rating | What was done |
|---|---|---|---|
| 1 | Existing site moved to the new image does not get `group_agreements` (recipe applies on fresh install only; no enabled module requires it) (FP, SP) | MEDIUM | Todo `2026-11-30-a-moved-site-does-not-get-the-group-rules-module-launch-gate.md` (P2) and a LAUNCH-GATE row: it cannot happen on a fresh install; the context file decided the moved-site walk turns the module on by hand |
| 2 | Moved-site walk leg records the after-enable pages but does not fail on them (`tests/walk/existing.sh`) (SP) | MEDIUM | Todo `2026-11-30-moved-site-walk-leg-records-the-after-enable-pages-only.md` (P2). I read this cut's `enable-after.txt`: the module read off then on and every after-module line shows its expected answer, so this cut did not pass by the gap |
| 3 | Join form opened with a `destination` address goes there, not to the rules (`JoinRedirect.php:66`) (FP, SP) | LOW | Todo `2026-11-30-join-form-with-a-destination-address-skips-the-rules-landing.md` (P3) |
| 4 | Accepting saves the current revision, not the one read, if rules are published between load and submit (`AcceptRulesForm.php:151`) (FP, SP) | LOW, unlikely | Todo `2026-11-30-accepting-rules-saves-the-current-revision-not-the-one-the-member-read.md` (P3) |
| 5 | List and panel print display names with no cache dependency on the user (`AcceptanceListController.php:84`, `AcceptancePanelBlock.php:137`) (FP) | LOW | Todo `2026-11-30-acceptance-list-and-panel-names-can-show-an-old-display-name.md` (P3) |
| 6 | Funds-off phone tab strip: two clipped rows, no active tab (FP: MEDIUM; SP: LOW) | MEDIUM (FP), LOW (SP) | Already a launch-gate todo from plan 22; I appended both ratings to its file; its LAUNCH-GATE row keeps its "not rated" text |
| 7 | Look differences already in the built note (header, tabs, message boxes, side column, phone card order, topics page, welcome card, Rules box size, "Access denied" and "Page not found" case, table look, 390 indent, card title and spacing sizes, "What changed" and "Your acceptance" sizes) (FP, SP) | LOW each | No action: each is already a line of the built note (decided, stock cannot give or launch-gate); the reviewers say that label does not approve it, and the note lists them as differences |
| 8 | Look differences the built note does not name: label "group rules" not a link, acceptance record spacing, footer mark and alignment, floating assistant control, phone header "Menu" without people and bell, 12 px hints, 14 px error, 20 px checkbox, 14 px phone body text, 20 px page title, error-page height, fixture content, straight apostrophes (FP, SP) | LOW each | Todo `2026-11-30-look-differences-the-gate-reads-found-beyond-the-built-note-launch-gate.md` (P3) and a LAUNCH-GATE row; first seen after the second round, so the two-round limit sends them there. The built note's count line is plan 22's own and is unchanged |
| 9 | Wallet line "Use Sign in instead" with no Sign in control, in a money module file (FP, SP) | LOW, pre-existing, outside this diff | No action: already the money lead's todo `2026-11-29-wallet-unavailable-line-names-a-hidden-sign-in-button.md`; the file is not in this diff |

Both passes also report the implementation checks satisfactory on reading (membership boundaries, hidden-group conversion before stock redirects, uniqueness, immutability, clean-up, cache contexts on the prompt and panel, no config update hook, no `docker/entrypoint.sh` or `config/sync` change) and both read the merge resolutions in `tests/walk/existing.sh`, `existing.spec.ts` and `README.md` as keeping both sides' intent. `git show --remerge-diff` could not run in the read-only sandbox; both passes compared the files against both parents instead. The reviewers ran PHP lint, shell and TypeScript syntax checks and `git diff --check` (passed) and did not run site tests.

Code-reading findings 1 to 5 are from reading (the second pass says so), not from a run. The one point I checked myself is finding 2's script text.

`test-results/p61/gate.txt`:

```
final_ref=17b1de8d4278db27413e21c0886bb36bb4a5729c
tests_ref=17b1de8d4278db27413e21c0886bb36bb4a5729c
fundsoff_ref=639228d7ffb639f2876c6dbb44207798c8d82a84
walk_ref=639228d7ffb639f2876c6dbb44207798c8d82a84
first_pass_ref=17b1de8d4278db27413e21c0886bb36bb4a5729c
second_pass_ref=17b1de8d4278db27413e21c0886bb36bb4a5729c
first_pass_file=.chief-reviews/61-codex-first-pass.md
second_pass_file=.chief-reviews/61-codex-second-pass.md
open_high=0
gemini=owed
```

**Gate result: pass.** Every ref has the final ref's code (`git diff --quiet` over `html recipes tests docker scripts` holds for each), both passes leave no open HIGH, the tests are green on it, no `61-open-high.md` exists, and the money guard holds. Task 3's automated verify printed `TASK3-VERIFY-PASS`.

## Commits

- `f9ec4c922` docs(61-10): todos and launch-gate rows for the gate's Codex findings (six new todo files, one appended, two LAUNCH-GATE rows). No code, test, recipe, script or Docker file changed in this plan.

## Deviations from Plan

None in the plan's own steps. Two points to know: the first `php.sh` run took about two and a half hours and Codex about ten minutes per pass; and I did not create the plan commit ledger file before the first commit (no commit came before the one above), so `plan_head_before` is the HEAD recorded at the start, `17b1de8d4278db27413e21c0886bb36bb4a5729c`.

## State and roadmap

STATE.md and state.json were not touched and no `state.*` verb was run (concurrent phases). ROADMAP.md progress was updated with `roadmap update-plan-progress` only.

## Known Stubs

None. No code was added.

## Threat Flags

None. No new surface; the brief names files and behaviour only, Codex ran with `-s read-only`, and the review files stay out of git (T-61-25); no finding was relabelled and no check changed (T-61-26).

## Self-Check: PASSED

Verified present: the brief, both pass files, the Gemini prompt, `test-results/p61/gate.txt`, `gate-ref.txt`, `gate-tests.txt` and `word-scan.txt`, the six new todo files, the two LAUNCH-GATE rows; commit `f9ec4c922` is an ancestor of HEAD; `docker ps` shows no `p61` container.
