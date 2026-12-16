---
phase: 21-real-safe-reads-balances
plan: 29
subsystem: a11y, safe_smart_accounts, group_treasury
status: complete
tags: [a11y, criterion-7, recorded-evidence, keyboard, title-case, CHAIN-03]
requires:
  - phase: 21-real-safe-reads-balances
    provides: "21-28's axe harness and fresh3-p21-a11y with the RPC fixture on; Phase 22's keyboard helpers (tests/a11y/helpers/keyboard.ts)"
provides:
  - "Phase 21 page titles in Title Case (Tom, 2026-11-07), pinned by PageTitlesTest in both modules and tests/a11y/treasury-titles.spec.ts"
  - "tests/a11y/treasury-walkthrough.spec.ts (41 recorded states) and treasury-keyboard.spec.ts (14 checks); helpers/treasury-states.ts shared with 21-28's specs"
  - "e2e-evidence/WALKTHROUGH.md, 21-A11Y-MANUAL.md, 21-WALKTHROUGH.md, gates/21-29-two-model-review.md, gates/21-29-teardown.txt"
  - "Fixes: T6 page title, payment-page tab bar, stacked payment rows below 768px"
affects: [21-30, 21-31, 22]
tech-stack:
  added: []
  patterns: ["route _title_callback for a page title Open Social shows (render #title is ignored)", "states declared by a shared function so axe specs and the recorded walkthrough replay the same set-ups"]
key-files:
  created:
    - tests/a11y/helpers/treasury-states.ts
    - tests/a11y/treasury-walkthrough.spec.ts
    - tests/a11y/treasury-keyboard.spec.ts
    - tests/a11y/treasury-titles.spec.ts
    - repos/safe_smart_accounts/tests/src/Unit/Guard/PageTitlesTest.php
    - repos/group_treasury/tests/src/Unit/Guard/PageTitlesTest.php
    - repos/group_treasury/tests/src/Unit/SocialGroupTreasuryTabsTest.php
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/e2e-evidence/WALKTHROUGH.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-A11Y-MANUAL.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-WALKTHROUGH.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/gates/21-29-two-model-review.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/gates/21-29-teardown.txt
  modified:
    - tests/a11y/treasury.spec.ts
    - tests/a11y/treasury-member.spec.ts
    - tests/a11y/playwright.config.ts
    - tests/e2e/helpers/treasury.ts
    - tests/e2e/group-fund.e2e.ts
    - repos/safe_smart_accounts (routing.yml, SafeAccountController, three forms, PaymentView, css/components.css, five kernel tests)
    - repos/group_treasury (routing.yml, GroupTreasuryController, four forms, social_group_treasury.module, five kernel tests)
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/21-UI-SPEC.md
    - .planning/workstreams/v4/phases/21-real-safe-reads-balances/a11y/README.md (+ the 40 axe JSON files, rerun)
key-decisions:
  - "The T4 h1 conflict went to Tom's 2026-11-07 list (the later-dated rule): 'Set Up Group Fund'. The same rule gives 'Create Shared Account' for the personal create page"
  - "Tabs, the hidden child tasks, the toolbar link, h2s, buttons and links stay sentence case; admin routes keep their own titles"
  - "Open Social takes the page title from the route, so T6's payment title needed a _title_callback"
  - "CopyRulesTest has no sentence-case rule, so no page-title exception was needed; PageTitlesTest enforces Title Case instead"
  - "Copy changes from the two-model review are proposals for the orchestrator, not made here"
metrics:
  started: 2026-11-07T12:55Z
  completed: 2026-11-07
estimate:
  tokens: 70000
actuals:
  tokens: 60000   # chars/4 over the diffs: specs and helpers ~120 KB (most of helpers/treasury-states.ts is 21-28's moved code), PHP and tests ~25 KB, docs ~95 KB; the 40 axe JSON files are generated
  tasks: 3
  commits: 23    # MEASURED own commits: fresh3 10 (9 above plus this docs commit; the ledger range 00b55bb..HEAD held 43 with this one, the rest are other lanes'), SSA 3943e9c..97ec95c = 6, GT c1c06ef..4817422 = 7
plan_head_before: "fresh3 00b55bb0b09da651a4f19d3ab7e9cddfff98b208; SSA 3943e9c6ff46161e319537b51dbd2663adcd7694; GT c1c06ef605840a60a3249e07b8516a21ac0034fe"
plan_head_after: "fresh3 this docs commit; SSA 97ec95c19b77f7b9bf5409bcb00783f48462dff5; GT 4817422defe00e1f07a110c3ff17f4c44255ebfb"
---

# Phase 21 Plan 29: recorded walkthrough, keyboard checks and Title Case page titles Summary

**Every group fund state is now recorded with a trace, a video and axe (41 states, 0 violations of any level), and 14 scripted keyboard checks pass. The Phase 21 page titles are in Title Case, as Tom asked. The recordings found three real problems, and all three are fixed test-first. What still needs a person is named in one short list, and it doesn't block this plan.**

## The h1 conflict and the final titles

- **The conflict.** UI-SPEC T4 said the create page's h1 is "Set up the group fund". U36 said the page title is "Set up group fund". Both are dated 2026-11-05. On the site, Open Social shows the route title, so the h1 was "Set up group fund".
- **The later-dated rule wins.** Tom's call of 2026-11-07 lists "Set Up Group Fund" and "Create Shared Account". So U36's wording won, in Title Case.
- **The same rule for the personal page:** "Create a shared account" became "Create Shared Account".

Final page titles (browser `<title>` and main title):

| Page | Title |
|------|-------|
| Group fund tab | "Group Fund" (browser title; the h1 is the group's name) |
| Set up a group fund (and the wizard step) | "Set Up Group Fund" |
| Link page | "Link an Account You Already Have" |
| Link page, change mode | "Change Linked Account" |
| Unlink, no-JS page | "Unlink Group Fund" |
| Unlink modal title | "Unlink the Group Fund from ‹group›?" |
| Propose (group and personal) | "Propose a Payment" |
| Payment page (group and personal) | "Payment: ‹amount› to ‹recipient›"; changes: "Change: Add ‹name› as an Approver", "Change: Remove ‹name› as an Approver", "Change: Change to Needing ‹k› of ‹n› Approvals"; fallback "Payment Details" |
| Profile listing | "Shared Accounts" |
| Personal create | "Create Shared Account" |
| Approval settings | "Approval Settings" |

Unchanged on purpose: the tabs ("Fund", "Shared accounts", the hidden child tasks), the toolbar link "Shared accounts", the h2 "Group fund", every button and link. Admin pages keep their own titles.

How it's held in place:
- `PageTitlesTest` in each module checks every non-admin route title, every form title, the title callbacks and the unlink question against the Part 6 rule. Its own planted cases prove the rule fires.
- `tests/a11y/treasury-titles.spec.ts` reads the real `<title>` and h1 on the site (11 pages).
- CopyRulesTest has no sentence-case rule, so it needed no page-title exception.
- 21-UI-SPEC has the new row "Page titles (Tom, 2026-11-07)" and updated T4, T6, T8 and Typography lines.

## Commits

repos/safe_smart_accounts, 21-real-reads (pushed):
1. `59acfb5` test: page titles are in Title Case (RED)
2. `2476d32` fix: page titles in Title Case
3. `297c112` test: the payment page's title is the payment's (RED)
4. `27ebf6d` fix: the payment page's title is the payment's
5. `e0da9aa` fix: payment rows stack into cards below 768px (RED is the fresh3 reflow check)
6. `97ec95c` style: one-line doc summaries (phpcs)

repos/group_treasury, 21-real-reads (pushed):
1. `992b2da` test: page titles are in Title Case (RED)
2. `9f6bedf` fix: page titles in Title Case
3. `a3728b5` test: the group payment page's title (RED)
4. `d6e8704` fix: the group payment page's title is the payment's
5. `c24d8e3` test: no secondary tab bar on the group payment page (RED)
6. `2dd47c8` fix: the group payment page has no secondary tab bar
7. `4817422` style: one-line doc summary (phpcs)

fresh3 main (pushed to the desktop hub; hashes after replays onto the moving hub):
1. `94733d7` test(21-29): Phase 21 page titles in Title Case
2. `930bbd0` test(21-29): unlink modal title and the T6 payment page title on the site
3. `bbd4842` test(21-29): recorded walkthrough tracer, T1 member filled (the specs)
4. `a99d7e3` test(21-29): walkthrough tracer reads the focus indicator after its transition
5. `8ff772e` test(21-29): recorded walkthrough tracer, T1 member filled (the index)
6. `fe66bfc` test(21-29): scripted keyboard checks on T1 to T8
7. `8e67064` test(21-29): the link focus check deletes the account it linked
8. `ca4f4e4` test(21-29): recorded walkthrough of every state and scripted keyboard checks
9. `5c15299` docs(21-29): walkthrough results, fixes, and the human-only list
10. this docs commit (SUMMARY, teardown record, ROADMAP)

## What was recorded

- **Run 20261107T133921Z** on fresh3-p21-a11y: `55 passed (3.3m)`, `server-side AI calls during the run: []`.
  - Code: fresh3 `8e67064`, SSA `e0da9aa`, GT `2dd47c8`, siwe_login `e929122`. The later SSA `97ec95c` and GT `4817422` change doc comments only.
  - 41 recorded states: the member's 6, then the organizer's 35, in 21-28's order. Each has a trace, a video and an axe result. Every one: 0 serious, 0 critical, 0 moderate, 0 minor.
  - 14 keyboard checks. Each Tab walk is saved as `focus-<screen>.json`.
- The index is `e2e-evidence/WALKTHROUGH.md` (59 video links). The big files stay in the gitignored `e2e-evidence/runs/` (110 MB).
- Some tests have two videos (`video.webm` and `video-1.webm`). The index links the first. Both are in the folder.
- 21-A11Y-MANUAL.md has one row per state, the keyboard and reflow rows, and the findings.

## Keyboard checks (all pass)

- Tab order follows the document order on T1, T3, T5, T6 and T7. Shift+Tab walks the same stops back. Nothing traps focus.
- Focus is visible at every stop (a 2px teal outline), and no stop is hidden or under the chat toggle.
- After "Refresh balances", focus is on the Balances heading. After linking, it's on the success alert. After a failed submit (T3 "0x123", T5 empty), it's on the error summary.
- The unlink modal opens on "Keep group fund linked", keeps Tab and Shift+Tab inside, closes on Escape, and gives focus back to "Unlink group fund".
- Enter on "Propose a payment" opens the propose page.
- "Copy ID" is reachable and announces "Copied" once (HTTPS).
- At 200% zoom (640 CSS px) and at 320 px: no sideways scrolling, and nothing in the content runs past the right edge.

## Findings, fixed or answered

| # | Finding | Result |
|---|---------|--------|
| 1 | The payment page's h1 and browser title read "Payment Details", not the payment (UI-SPEC T6). Open Social uses the route title and ignores the render array's `#title` | Fixed: route title callbacks over `PaymentView::pageTitle()`. SSA RED `297c112`, GREEN `27ebf6d`; GT RED `a3728b5`, GREEN `d6e8704` |
| 2 | The group payment page showed the hidden child tasks as a tab bar, including "Set up group fund" for a group that has one | Fixed: GT RED `c24d8e3`, GREEN `2dd47c8` |
| 3 | At 320 px the payments table cut off its Status and Approvals columns (T1, T7) | Fixed: rows stack into cards below 768px, structural CSS only. RED `tdd-red/21-29-reflow-320-red.txt`, GREEN SSA `e0da9aa` |
| 4 | The AI assistant panel shows its body over the Balances table even while collapsed. It hides the USDC amount at 1280 px and every amount on a phone. It's inert, so focus never goes under it | Answered: Phase 22's widget (social_ai_indexing). Reported to the orchestrator |
| 5 | Some Tab stops have an empty name in the walk's record | Answered: the walk records text content; inputs are named by their labels, and axe's name rules pass |

## Copy review

All new strings from 21-18 to 21-28, 21-32, 21-36, fixes 1 to 14 and this plan's titles (52 items) went to two models that didn't build the screens: Codex and a fresh Claude instance. They checked each one against 22-UI-SPEC Part 6. Raw answers: `gates/21-29-two-model-review.md`.

**What was done with it:** no copy was changed in this plan. Copy that the UI-SPEC already approved, and new copy for Tom's eye, isn't this plan's to rewrite (the plan records copy proposals for the orchestrator). The consensus set below goes to the orchestrator as one proposed test-first copy pass.

- **Both models say change (17):** C03, C06, C14, C17, C21, C22, C26, C29, C30, C32, C33, C36, C37, C45, C48, C51, C52.
- **They split (11):** C07, C15, C19, C23, C25, C28, C40, C41, C42, C49, C50.
- **Three break a hard Part 6 rule** (an error message of three sentences, where the rule says one or two): C33, C37, C45.
- **C52 (titles):** both say the Title Case is right. Codex would keep the unlink modal's question in sentence case. Claude finds "Change: Change to Needing…" repetitive.
- **No banned word** in any of them; CopyRulesTest already checks that.

| id | source | string | Codex | Claude | consensus |
|----|--------|--------|-------|--------|-----------|
| C01 | 21-18 | No network is set up on this site yet, so a shared account can't be created. Tell whoever looks after your community's site. | OK | OK | OK (both) |
| C02 | 21-18 | Network: ‹label› | OK | OK | OK (both) |
| C03 | 21-18 | Setting up didn't go through. No shared account was created. | CHANGE | CHANGE | CHANGE (both) |
| C04 | 21-18 | Remove person ‹n› | OK | OK | OK (both) |
| C05 | 21-18 | Copy ID for your shared account | OK | OK | OK (both) |
| C06 | 21-18 | This account is someone else's shared account on this site. Only one of its approvers can link it. | CHANGE | CHANGE | CHANGE (both) |
| C07 | 21-19 | People approve each payment before it's sent. Needs ‹k› of ‹n› people to approve a payment. | OK | CHANGE | split |
| C08 | 21-19 | Your shared account has ‹amount› right now. | OK | OK | OK (both) |
| C09 | 21-19 | Something went wrong on our side, and nothing was saved. Try proposing again. | OK | OK | OK (both) |
| C10 | 21-19 | Payment proposed. People who approve payments can now approve it. | OK | OK | OK (both) |
| C11 | 21-22 | No network is set up on this site yet, so a group fund can't be set up. Tell whoever looks after your community's site. | OK | OK | OK (both) |
| C12 | 21-22 | Copy ID for the group fund | OK | OK | OK (both) |
| C13 | 21-22 | Something went wrong on our side, and nothing was saved. Try setting it up again. | OK | OK | OK (both) |
| C14 | 21-22 | Do this later | CHANGE | CHANGE | CHANGE (both) |
| C15 | 21-23 | This draft was for a payment in another currency. Payments here are in ETH only, so enter the amount yourself. | CHANGE | OK | split |
| C16 | 21-24 | This change is already proposed. It shows in the list below until it's approved and sent. | OK | OK | OK (both) |
| C17 | 21-24 | Last known: needs ‹k› of ‹n› people to approve a payment. | CHANGE | CHANGE | CHANGE (both) |
| C18 | 21-24 | Nothing changed, so nothing was proposed. | OK | OK | OK (both) |
| C19 | 21-24 | List at least one person who approves payments. / List at least one organizer who approves payments. | CHANGE | OK | split |
| C20 | 21-24 | This shared account isn't set up on the public record yet. | OK | OK | OK (both) |
| C21 | 21-24 | Setting up the shared account didn't finish. / Setting up the group fund didn't finish. | CHANGE | CHANGE | CHANGE (both) |
| C22 | 21-24 | Sending the change / Sending… / Your wallet is sending the change. / Change sent. / Copy ID for this change / This change didn't go through. Nothing changed. | CHANGE | CHANGE | CHANGE (both) |
| C23 | 21-25 | Accounts that need one or more people to approve each payment. | CHANGE | OK | split |
| C24 | 21-25 | Your shared account / Group fund for ‹group› | OK | OK | OK (both) |
| C25 | 21-25 | Needs ‹k› of ‹n› people to approve a payment. / Open it to see the latest. | OK | CHANGE | split |
| C26 | 21-25 | Couldn't read this right now. | CHANGE | CHANGE | CHANGE (both) |
| C27 | 21-25 | You approve payments / You can propose payments | OK | OK | OK (both) |
| C28 | 21-25 | Ready / Setup not finished / Setup didn't finish | OK | CHANGE | split |
| C29 | 21-25 | No shared accounts yet / A shared account holds money that needs one or more people to approve each payment. / Create shared account (button) | CHANGE | CHANGE | CHANGE (both) |
| C30 | 21-25 fix 2 | We couldn't finish setting up this account. Nothing was changed. | CHANGE | CHANGE | CHANGE (both) |
| C31 | 21-25 fix 6 | Group funds aren't turned on for this kind of group yet, so a group fund can't be set up here. Tell whoever looks after your community's site. | OK | OK | OK (both) |
| C32 | 21-25 fix 7 | Enter a smaller amount. | CHANGE | CHANGE | CHANGE (both) |
| C33 | 21-25 fix 11 | Setting up a group fund needs your wallet, so the page has to finish loading first. Nothing was set up. Try again in a moment. | CHANGE | CHANGE | CHANGE (both) |
| C34 | 21-25 fix 12 | Your wallet may have sent this. Checking… | OK | OK | OK (both) |
| C35 | 21-25 fix 12 | Your wallet may have sent this, and we couldn't check it yet. Look at your wallet's activity before you try again. | OK | OK | OK (both) |
| C36 | 21-25 fix 12 | The public record has moved past this one, so it was sent or replaced. Reload this page to see which. | CHANGE | CHANGE | CHANGE (both) |
| C37 | 21-25 fix 12 | The account is on the public record, but this site couldn't record it yet. Reload this page. If it still isn't set up, tell whoever looks after your community's site. | CHANGE | CHANGE | CHANGE (both) |
| C38 | 21-25 fix 12 | Your wallet ran into a problem. Check your wallet, then try again. | OK | OK | OK (both) |
| C39 | 21-26 | Welcome! You can now create a shared account. / Welcome back! Your shared accounts are below. | OK | OK | OK (both) |
| C40 | 21-26 | Your shared accounts | CHANGE | OK | split |
| C41 | 21-27 | Adding ‹user› as an approver of the group fund is proposed. It shows on the group fund page until it's approved and sent. | OK | CHANGE | split |
| C42 | 21-27 | Removing ‹user› as an approver of the group fund is proposed. It shows on the group fund page until it's approved and sent. | OK | CHANGE | split |
| C43 | 21-27 | ‹user› is already an approver of the group fund, so no change was proposed. / ‹user› isn't an approver of the group fund, so no change was proposed. | OK | OK | OK (both) |
| C44 | 21-27 | A change already in the list below will make payments need 1 approval once it's sent. / … need ‹count› approvals once it's sent. | OK | OK | OK (both) |
| C45 | 21-27 | Setting up a shared account needs your wallet, so the page has to finish loading first. Nothing was set up. Try again in a moment. | CHANGE | CHANGE | CHANGE (both) |
| C46 | 21-32 | A change already in the list below will change who approves payments once it's sent. | OK | OK | OK (both) |
| C47 | 21-32 | Fund | OK | OK | OK (both) |
| C48 | 21-20/D-28 | Replaced / The group fund moved past this payment, so it can't be sent. Propose it again if it's still needed. / This account moved past this payment, so it can't be s… | CHANGE | CHANGE | CHANGE (both) |
| C49 | 21-19/21-23 | We couldn't read the shared account right now. Try proposing again in a minute. / We couldn't read the group fund right now. Try proposing again in a minute. | CHANGE | OK | split |
| C50 | 21-24 | We couldn't read the shared account right now. Try saving again in a minute. / We couldn't read the group fund right now. Try saving again in a minute. | CHANGE | OK | split |
| C51 | 21-21 | The approver change couldn't be proposed because the group fund couldn't be read. Try changing the role again in a minute. | CHANGE | CHANGE | CHANGE (both) |
| C52 | 21-29 | Group Fund / Set Up Group Fund / Link an Account You Already Have / Change Linked Account / Unlink Group Fund / Unlink the Group Fund from ‹group›? (modal title) / Pro… | CHANGE | CHANGE | CHANGE (both) |

## Human-only list (not blocking; batched with Tom's 22-30 walkthrough)

1. A real screen-reader listen-through (VoiceOver in Safari). Results go in 21-A11Y-MANUAL.md's screen-reader column.
2. An unaided read by a person who didn't build the screens (DES-03). The goal is in 21-WALKTHROUGH.md. Two models already did it: both found "Updated just now", and both were stopped from reading every amount by the AI assistant panel (finding 4).
3. Tom's reaction to the new copy (21-WALKTHROUGH.md "New copy for Tom's eye", with both models' verdicts).

Access, for when a sitting is scheduled: rebuild fresh3-p21-a11y first (it was deleted after this plan), then `ssh -N -L 33000:127.0.0.1:33000 desktop-dev` and http://fresh3-p21-a11y.ddev.site:33000. The one-time login is made then, never stored.

**SC7 stays partly open** until that optional sitting (ruling 3).

## Verification

| Check | Result |
|-------|--------|
| Task 1 verify (tracer, run 20261107T132408Z) | 1 passed; a `.webm` and a `trace.zip` exist; `git check-ignore` holds for the video |
| Task 2 verify (both specs, run 20261107T133921Z) | 55 passed; 21-A11Y-MANUAL.md has 55 rows starting `\| T[1-8]`; WALKTHROUGH.md has 59 `.webm` links |
| Task 2 acceptance | `grep -cE "test\\(" tests/a11y/treasury-keyboard.spec.ts` = 14 (at least 6); both specs listed next to Phase 22's, whose lines are unchanged |
| Task 3 verify 1 | No FAIL or OPEN rows; "Rerun after fixes: 2026-11-07T13:44Z, 41 passed"; 21-WALKTHROUGH.md has every required line |
| Task 3 verify 2 (corrected fixture check) | Before teardown: the module line was there and the scenario was `ok` |
| 21-28's two axe specs, rerun on fresh3 da9f378 / SSA 97ec95c / GT 4817422 | 41 passed; 0 serious, 0 critical on all 40 states; titles spec 11 passed |
| Full safe_smart_accounts suite (fresh3-p21, at 97ec95c) | OK (695 tests, 10337 assertions) |
| Full group_treasury suite (fresh3-p21, at 4817422) | OK (214 tests, 7784 assertions) |
| vitest tests/web3 | 6 files, 133 passed (no JS changed) |
| phpcs (Drupal, DrupalPractice) on every changed PHP and YAML file | No new findings after SSA 97ec95c and GT 4817422. The ones left are older lines (git blame: before this plan) |
| TDD evidence | tdd-red/21-29-titles-ssa-red.txt, 21-29-titles-gt-red.txt, 21-29-t6-title-red.txt, 21-29-payment-tabs-red.txt, 21-29-reflow-320-red.txt |

## Teardown (after 21-29 was complete)

Recorded in `gates/21-29-teardown.txt`.

- **Fixture off.** Before: `drush config:get core.extension module | grep -E '^[[:space:]]+safe_smart_accounts_rpc_fixture:'` printed `  safe_smart_accounts_rpc_fixture: 0`, scenario `ok`. Then `drush pmu safe_smart_accounts_rpc_fixture -y`. After: the same grep prints nothing (exit 1, count 0), and `config:get core.extension module.safe_smart_accounts_rpc_fixture` prints `null`.
- **Anvil containers:** none on `ddev-fresh3-p21-a11y_default` (only the site's web, db, solr and qdrant), and none running. Nothing to disconnect.
- **Path confirmed** before deleting: `site.sh dir` and `ddev describe` both gave `/home/dev/Code/localnodes/fresh3-p21-a11y`, project `fresh3-p21-a11y`; it was a registered worktree of fresh3-work and of both module clones.
- **Deleted** in site.sh's documented order: `ddev delete -Oy fresh3-p21-a11y`; `git worktree remove --force` for the two module worktrees; `rm -rf` of the siwe_login `--shared` clone; `git worktree remove --force` of the site dir. That last step unregistered the worktree but couldn't delete the qdrant container's root-owned storage (191 MB), so a root container removed only `.ddev/qdrant/storage`, then `rm -rf` removed the dir. No DDEV project, docker network or worktree named fresh3-p21-a11y is left. The stale `tests/e2e/.state/site-identity-fresh3-p21-a11y.json` (gitignored) was removed too.
- **Free disk:** 36 GB before, **37 GB after** (38,613,084 KB available).

## Deviations from Plan

1. **[Ruling] Title Case first.** The Title Case change was done before Tasks 1 to 3, so the recordings show the final titles ("evidence from the code it covers").
2. **[Rule 1] Three product fixes found by the recordings** (findings 1 to 3), each test-first, in SSA and GT. Files beyond the plan's list: both PageTitlesTest files, SocialGroupTreasuryTabsTest, treasury-titles.spec.ts, the gates files.
3. **[Rule 3] 21-28's specs were refactored.** Their states moved into `helpers/treasury-states.ts`, so the walkthrough replays exactly the same set-ups. The two specs call it unchanged. The member tests were renamed ("T1 member filled" and so on), so the plan's `-g "T1 member filled"` matches.
4. **[Rule 3] The walkthrough runs in the steward project only.** Its member block switches session with `test.use({ storageState })`. The plan said the member project. This keeps the steward block's registry-deleting hooks from running twice.
5. **[Rule 3] The walkthrough's axe JSON goes to the run folder** (`runs/<RID>/walkthrough/axe/`), not `a11y/`. `a11y/` holds 21-28's rerun, as Task 3 asks.
6. **[Rule 3] Phase 22's new server-side AI deny.** Mid-plan, Phase 22's `global-setup.ts` began refusing any site whose settings.php doesn't switch the deny on. I appended the two lines from tests/a11y/README.md to the lane site's settings.php after each `site.sh code`. They were never committed.
7. **[Ruling] fresh3-p21-a11y was deleted** after 21-29 (orchestrator, 2026-11-07), although the plan said keep it for Tom. 21-WALKTHROUGH.md says how to rebuild it.
8. **[Incident, fixed before any push] One commit took another lane's hunks.** `976a3a3` used `git commit --only tests/a11y/playwright.config.ts` while the Phase 22 lane had just edited the same file (it added `server-ai.spec.ts` and `globalTeardown`). Its HEAD then pointed at their uncommitted `global-teardown.ts`. Before pushing, I rebuilt the commit through a private index with only my three lines (`bbd4842`), moved main to it, and reset that one index entry. Their hunks are back as their own unstaged changes. I made no more edits to that file.
9. **[Rule 1] The link focus check left an account behind.** Unlinking keeps the account, and it then counts as the steward's personal one (a known deferred item), which hid the T4 personal create form. The check now deletes the account it linked (`8e67064`). Three stray accounts on the lane site were deleted.
10. **Copy changes are proposals only** (§ Copy review).
11. **Not walked separately:** T4 and T8 keep axe and reflow only, as the plan's keyboard set is T1, T3, T5, T6, T7.

## Open decisions (for the orchestrator)

Resolved 2026-11-07 (orchestrator rulings): items 1 to 4 and 6 are done in the follow-up (see the addendum below). Item 5 went to Phase 22's merge-review fix batch; 21-30 re-checks it.

1. **The copy pass:** apply the 17 consensus changes (and decide the 11 splits) in one test-first pass? C33, C37 and C45 break the two-sentence rule.
2. **Unlink modal title:** keep "Unlink the Group Fund from ‹group›?" (Part 6's own example is "Refresh ‹page title› from Its Source?") or sentence case (Codex)?
3. **"Create Shared Account" vs "Create a Shared Account":** I followed Tom's list (no article). The old route and form had the article.
4. **"Change: Change to Needing ‹k› of ‹n› Approvals"** reads twice "Change". Claude proposes "Change: Need ‹k› of ‹n› Approvals".
5. **Finding 4, the AI assistant panel over the Balances table:** a fix for the Phase 22 lane (screenshots in `e2e-evidence/runs/20261107T133921Z/unaided/`).
6. **The AI-deny lines:** `site.sh code` wipes them on every sync. Suggest site.sh (or a settings.local.php include) adds them for lane sites.

## Steps skipped under the lane rules

- STATE.md not edited. No `state.*` verbs, no `requirements.mark-complete`.
- `gsd query commit` not used. Commits are pathspec-only (and one private-index commit, deviation 8).
- ROADMAP had no other uncommitted hunk, so `roadmap update-plan-progress 21` was run. It ticked 21-29 and also 21-45 (its SUMMARY exists) and wrote 43/46. 21-45 was unticked again by hand, so Phase 21 reads **42/46**.
- Pushes went to the desktop hub only. When the hub moved, my own commits were replayed on it (rebase-own.sh).

## Known Stubs

None.

## Threat Flags

None. The title callbacks only read the payment and the fund. The lane site, with its fixture module, is deleted.

## Self-Check: PASSED

- FOUND: tests/a11y/helpers/treasury-states.ts, treasury-walkthrough.spec.ts, treasury-keyboard.spec.ts, treasury-titles.spec.ts; both PageTitlesTest files; SocialGroupTreasuryTabsTest.php; e2e-evidence/WALKTHROUGH.md; 21-A11Y-MANUAL.md; 21-WALKTHROUGH.md; gates/21-29-two-model-review.md; gates/21-29-teardown.txt; the five tdd-red/21-29-*.txt files.
- FOUND (SSA HEAD ancestors): 59acfb5, 2476d32, 297c112, 27ebf6d, e0da9aa, 97ec95c.
- FOUND (GT HEAD ancestors): 992b2da, 9f6bedf, a3728b5, d6e8704, c24d8e3, 2dd47c8, 4817422.
- FOUND (fresh3 HEAD ancestors): 94733d7, 930bbd0, bbd4842, a99d7e3, 8ff772e, fe66bfc, 8e67064, ca4f4e4, 5c15299.

## Addendum: 21-29 follow-up (orchestrator rulings, 2026-11-07)

Two jobs: the copy pass from the two-model review (test-first), and lane-only settings moved out of the tracked settings.php.

### A. Copy pass

- **All 17 strings both models flagged are changed.** Where the two proposals differed, the plainer one that stays true was taken. The choices and reasons are in `gates/21-29-two-model-review.md` ("What was applied").
- **C33, C37 and C45 are now two sentences** (the error-message rule).
- **The 11 splits:** 4 changed (C15 Codex; C25, C41, C42 Claude), 7 kept (C07, C19, C23, C28, C40, C49, C50). One line each in the review file.
- **Titles:** "Create a Shared Account" and "Change: Need ‹k› of ‹n› Approvals". The unlink modal title stays Title Case.
- **One string on several screens:** changed only where the review judged it. The group fund page keeps "Couldn't read this right now." and "Last known: needs…", because an alert there already says what happened and what to do.
- **Old wording can't come back:** CopyRulesTest::RETIRED (SSA, read by GT too) bans every replaced string that's gone from every screen. The RED run proves each pattern fires.
- **Locators:** tests/e2e/group-fund.e2e.ts, tests/a11y/treasury-titles.spec.ts and tests/a11y/helpers/treasury-states.ts follow the new copy. Not run here; 21-30 reruns the browser suites. tests/e2e-live had no matching locator.
- 21-UI-SPEC: the changed rows are tagged "copy pass, orchestrator 2026-11-07", plus one new row listing the rest.

Commits:
- SSA (21-real-reads, pushed): RED `89a628d`, GREEN `fc530c9`.
- GT (21-real-reads, pushed): RED `b65544b`, GREEN `955684f`.
- fresh3 main: RED `57d5cd4` (vitest, locators, RED evidence), and the docs commit with this addendum.

### B. Lane-only settings

- The tracked settings.php now ends with the standard `settings.local.php` include (fresh3 `c795c6b`).
- `.gitignore` and `.dockerignore` cover `html/sites/*/settings.local.php`.
- `site.sh code` (and so `build.sh`) writes the AI-deny lines Phase 22's a11y global-setup needs into that file. Nothing is written into the tracked settings.php any more.
- Proof on fresh3-e2e (`gates/21-29-settings-local-proof.txt`): two `site.sh code` syncs, the tracked settings.php stays clean in `git status`, the file shows as ignored, and the running site reads `{"deny":true,"scan":true}`.
- Note for the Phase 22 lane: `LANE-SETTINGS-NOTE.md`.

### Verification

| Check | Result |
|-------|--------|
| SSA full suite, RED (new tests, old code) | 13 failures, including CopyRulesTest with 15 retired hits (`tdd-red/21-29-copy-ssa-red.txt`) |
| GT full suite, RED | 15 failures, including CopyRulesTest with 8 retired hits (`tdd-red/21-29-copy-gt-red.txt`) |
| vitest tests/web3, RED | 10 failed, 124 passed (`tdd-red/21-29-copy-vitest-red.txt`) |
| SSA full suite at `fc530c9` | OK (696 tests, 10361 assertions) |
| GT full suite at `955684f` | OK (214 tests, 7784 assertions) |
| vitest tests/web3 | 6 files, 134 passed |
| phpcs (Drupal, DrupalPractice) on the 25 changed PHP and YAML files | No finding on a changed line. The rest are older lines |

### Deviations

1. **[Rule 1] C22's next step.** Both models said "send it again". A failed receipt is final and the Send button stays hidden (now pinned in vitest: no restore), so that isn't possible. It now says "Propose it again if it's still needed." (C48's next step).
2. **C03's group twin changed too** ("…so no group fund was created. Try setting it up again."). It's the same message for the group flow.
3. **C29's twin on the personal create page's intro changed too.**
4. **C15 drops "ether"** from Codex's wording. The currency symbol comes from the network, so the sentence names only the symbol.
5. **[Rule 2] `.dockerignore` covers settings.local.php,** so a stray local file never ships in an image built from a dev checkout. The include itself is the standard unguarded one.
6. **The deny lines are written for both lane sites** (fresh3-e2e and fresh3-p21-a11y). The deny does nothing until Phase 22's global-setup enables the guard module.
7. **fresh3-e2e was synced (code only, plus `drush cr`) to fresh3 `c795c6b`,** for the proof. Its modules are still SSA `97ec95c` and GT `4817422`. 21-30's build.sh brings it to the new heads.
8. **Pushing main also pushed two Phase 22 commits** that were already on the shared main (`f75b42d`, `6279c70`). A push of main always carries them.
