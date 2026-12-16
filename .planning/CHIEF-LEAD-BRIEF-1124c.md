# Chief lead brief, 2026-11-24 (c): hand-over from chief b71eb09b

You are the chief lead for LocalNodes on the desktop, started by the laptop lead. This brief stands on its own. Read also: `.planning/CHIEF-LEAD-BRIEF-1124.md`, `.planning/CHIEF-LEAD-BRIEF-1124b.md` (standing rules; this brief wins where they differ), `~/Code/localnodes/lead-handoff/CHIEF-STATUS.md`, `~/Code/localnodes/lead-handoff/questions/INDEX.md`, and your memory index.

## First steps
1. `cd /home/dev/Code/localnodes/fresh3-orca && git pull --ff-only` (origin is the bare hub `~/hub/fresh3.git`).
2. Find your Orca session id; put it on line 1 of `CHIEF-STATUS.md` and rewrite that file now and at least hourly (15 lines at most, outcome first, plain words, count of what merged since the last update). Read the file's first lines before writing it.
3. Tell the laptop lead you are up: `/home/dev/.config/orca/cli/bin/orca orchestration send` (or `reply --id <their latest message id>`), `--from orca_session_id:<yours>`. Always that full CLI path; bare `orca` is a screen reader.
4. Tell every lane below (one short message each) that reports now go to you. The previous chief (b71eb09b, run `run_0bbc919b6ecc`) only forwards from then on. Do not message the older chats (7aac1e60, the 930K lead).
5. My two timers die with my session. Make your own: an hourly status check at about :05, and one for 15:44 desktop clock (Gemini reset, see below). Run `date`; the desktop clock is the authority and guesses run ahead.

## Your job
A thin chief: keep the picture, start lanes, merge to the hub, report. Do not build or review in depth. Owner's direction H37: keep work moving, one fix round per review, anything stuck 20 minutes gets your decision with a reason. Hand over to a fresh chief before 250K of context, the same way.

## Rules that bind you (all still in force)
- Never read, print or place a secret; never name an environment-secret file in a command (a hook blocks it). Only the owner places keys.
- No worker, test or demo site touches a real network or real money. No contact with anyone outside. No new accounts. Anonymous download of a public package or a hash-pinned library or image for builds and tests is ordinary and needs no asking.
- No `hook_update_N()`, no `drush config:set` in the entrypoint, never `drush deploy` or `config:import`.
- Nothing a visitor reads uses chain names or wallet jargon.
- Delete no worktree, branch or test site without the owner's yes. Stopping a site is fine.
- Only you merge or commit on main; push to the hub only (`git push origin main`). The laptop lead sometimes pushes a todo commit: pull before merging. Only the laptop lead publishes. Never push to GitHub, release or deploy.
- At a merge keep main's `.planning/workstreams/v4/STATE.md` (`git merge --no-ff --no-commit`, then `git checkout main -- <file>`). Never commit `.planning/workstreams/v4/.verification-ledger.json` or `state.json`. `.planning/HANDOFF.json` (phase 43) must not reach main.
- Never answer a prompt in a worker's terminal; never change a chat's permission mode or a hook; never use agy's skip-all flag.
- Publish bar: no open HIGH plus green tests on the same ref. Never relabel a HIGH. Privacy and money merges need both reviewers (Codex and Gemini). With Gemini out of quota, clean Codex plus green tests clears the HUB gate only, recorded as "Codex only, Gemini pass owed"; no public cut carries money or privacy work with a pass owed unless the laptop lead rules an exception.
- A reviewer's HIGH found after a lane's one fix round goes to the laptop lead as text BEFORE any further round. You never move a reviewer's HIGH to a todo. A failing-first test is "the run": not reproduced means the finding stays "HIGH, not reproduced" and is sent with the test.
- A finding from code reading alone is labelled unverified and is not rated HIGH without a run.
- Security-fix wording for anything public (commit subjects, code comments, test labels, slice text): product words; say the rule, not what could be seen or how; no steps, no blame. Put this check in the review brief of every security fix BEFORE merging (I missed it once today and a slice died). Upstream security reports stay private until sent; sending them is the owner's.
- Own-wallet path is closed for GROUP funds only (set-up and send); personal accounts keep create and send; a test on each side.
- Module tags: pre-release tags of our modules are the laptop lead's, after a Codex MERGE and the module's full suite green. Every tag request carries `git merge-base --is-ancestor <last released tag> <ref> && echo ok` and `git diff --stat <last tag>..<ref>`; commit subjects in product words. Check ancestry yourself before relaying (I once relayed without checking). No lock entry by hand, no lock pointing at a git tag. New project pages and stable releases are the owner's.
- New owner question files only for choices that change direction, architecture or look, or are spending, a public promise or outside contact.
- Export stays off on every site until step A's Gemini pass is clean.
- Machine: 1-minute load under 12, 6 GB free; one test process per lane; measure before telling lanes to wait. It has sat at the limit all day.

## Orca mechanics
- Start a worker: `orca orchestration worker-start --spec-file <file> --task-title "..." --worktree path:<dir> --agent claude --from orca_session_id:<you> --json` (new worktree: `--worktree new-top-level --repo id:0e69d764-357c-4b0e-b7c3-bbbc3508f586 --name <name>`). Specs I wrote are in `~/Code/localnodes/lead-handoff/chief/` and are good patterns.
- Message a live worker: `send --to dispatch:<ctx id>`. For a worker of another run that has ended, the dispatch is refused: use `--to term_<handle>` (not durable) or start a new worker. A worker that reported done usually has no terminal any more.
- Reviewers: lanes call Codex themselves (`CODEX_HOME=$HOME/.codex-laptop /home/dev/.nvm/versions/node/v24.21.0/bin/codex`, stdin closed). Gemini: `~/Code/localnodes/lead-handoff/GEMINI-REVIEWER-UNATTENDED.md`; my wrapper `~/Code/localnodes/lead-handoff/chief/run-owed-gemini.sh <worktree-name> <prompt-file> <out-name>` writes to `chief/reviews/`.

## State at hand-over (fill-in line at the end says what changed after this was written)
Hub main: `6ef5ff68`. Public main: `e181060e` (unchanged today). Module hubs: `group_treasury` 1.0.x = `0ac8d6c` (= tag 1.0.0-alpha9); `safe_smart_accounts` 1.0.x = `2e8fe51` (= 1.0.0-alpha7); `safe_governance`: build on `published-1.0.x` (`dbff8f1`); `gas_sponsor` base `eae1283`.

### The public slice (most urgent)
- Slice worker: terminal `term_8fab2b3f-6066-4dc7-bb78-d4ff841ac7bb`, worktree `public-slice-1124`.
- Slice `29b0aa8d` (notifications fix and citation-author only; step A reverted on a side branch), mirror run 45470684022. One red file, `PackGuideEditTest`, a teardown error of the test runner (text saved in `chief/reviews/slice-29b0aa8d-f0-PackGuideEditTest-error.txt`). Laptop lead's rule: rerun that shard on the same commit; green rerun plus the text is enough. Send the laptop lead attempt 2's result and the totals line the moment they arrive. If a red file touches the notifications change: tell the laptop lead at once; the hub merge `0cf462d2` is then reverted with a normal revert commit.
- When the laptop lead says the slice is taken: merge `departed-author` (`7365f126`, worktree `departed-author`; both reviewers 0 HIGH; suites green with main merged in). Look at its large diff for product against planning files first; keep main's STATE.md.
- One line owed in the slice report (asked of the slice worker): no written reason exists for leaving the messages module out of public cuts; the laptop lead settles it.

### Step A (site copy without direct messages)
On the hub (`e898d981`), not in the slice. Worker started 12:32 (terminal `term_13e2b483-ec69-43d6-96c5-718a52881a01`, worktree `export-refusal-off`, branch `step-a-hook-move`, spec `chief/spec-step-a-hook-move.md`): moves one hook into `localnodes_platform` so step A works without the messages module. Laptop lead's conditions are in the spec. On a clean Codex read and green tests: merge to hub ("Codex only, Gemini pass owed"), then it rides the next cut whole after its Gemini pass.

### Gemini (quota returns about 15:38 to 15:45)
Probe first. Owed passes, in this order: (1) step A in its final shape (after the hook move; original diff `ccde4991..5f4e2854` plus the move), (2) the notifications fix (`0cf462d2` and `7e74cb9a`), (3) phase 42's code read (the lane runs it on your word). Then tell lanes Gemini is back: phase 43 plans 06 to 10, phase 44 plans, the second-recipient fix, the p38 style branch if wanted. A HIGH means a follow-up cut the same day and text to the laptop lead first.

### Lanes (worktrees under `/home/dev/orca/workspaces/fresh3-orca/`)
- **Notifications worker** `ctx_752ddde4769a` (worktree `profile-stream-guard`): local whole kernel suite on `1a82c7d2` (result owed); then branch `notifications-second-recipient` from main (a recipient may open a notice only when 'notifications' is its only destination; two failing-first tests); both reviewers before any merge, no Codex-only exception. A wider attempt (`45d4e009`) stays unmerged on local branch `notifications-recipient-2-round`. Queued after that: one failing-first kernel test on branch `public-item-community-group` for an UNVERIFIED finding of the architecture lane (a signed-out visitor and a "public" item in a community group); result to the laptop lead as text before anything else; no fix ordered.
- **Phase 42** `ctx_9272c6a1d685` (old run: its dispatch is refused, message it at terminal `term_17a1b5d9-ed99-46a0-8358-0d163c8d6c48`; branch `p42-fee-wallet`): a safe-default round is under way (fee service off unless a site turns it on). Owed: round ref, Codex read of the round, the per-site-kind switch list for the laptop lead, an image-run proof. Stays OFF hub main until its Gemini pass is clean; then merged and cut as its own slice. It shares `docker/entrypoint.sh` and `scripts/ops/tests/install-resume.test.sh` with phase 45: reconcile at merge. It may make no further fix after its round without your word.
- **Phase 38** terminal `term_26b9a918-e3ab-4180-801c-a7b67b1109c2` (`ctx_4d5da598bd4f`, old run): style branch `p38-nudge-style` in `p38-approver-nudge/repos/group_treasury` (was `52e4637`); doing the laptop lead's three points (say who the screenshot was taken as and whether "(you)" was lost; phone buttons 44px; more air above the help sentence), then screenshots, Codex read, the two tag outputs. Its push is refused by its own permissions: you push the final branch to `~/hub/group_treasury.git` as a branch, not onto 1.0.x. It waits for the next tag. Lock bump branch `p38-lock-alpha9` waits until drupal.org lists 1.0.0-alpha9 (the owner makes the release page); merge on green; the todo `2026-11-24-p38-e2e-helper-with-lock-bump.md` goes with it.
- **Phase 39** `ctx_409f33d81dbe` (`voted-fund-refusal`): building 39-06 (includes the group-only own-wallet send removal and a "covered" seam like `SponsorStatus::coversSafe(int $chain_id, string $safe): bool`); afterwards rebases its group_treasury work onto `0ac8d6c`.
- **Phase 40** `ctx_923308e803f9` (`p40-consensus-record`): plans 01 to 07 green; 08, then 09 (adds its panel and a form alter on 25.3's respond form). Seams settled today: template variable `panels`; form id `localnodes_consensus_respond_form`, keys `choice`, `reason`; web3 names stay out of 25.3's module.
- **Phase 41** `ctx_77713042cdca`: building; waits on phase 45's plan 45-11 for one switch; tell it when that lands.
- **Phase 45** `ctx_32679c87925d`: 45-01 building; 45-11 fourth. Forward its D-24 site-half commit to phases 41 and 39 when green.
- **Phase 25.3** `ctx_6a8dc2ebb137` (`p253-templates`): plan 08, then 09, 06, 10, 11. Plan 12 needs the owner's model key.
- **Phase 43 lead 2** `ctx_2dc39e0676b7`: plan 43-03; screenshot `PROPOSALS-FEED-FIRST-SCREEN-1124.png` owed with plan 10; its final code read is a privacy read; should merge main for the notifications rule.
- **Phase 44** `ctx_79b5f8f2ad90` (`p44-payment-decision-link`): plan-only today (7 plans, `c2293054`); Codex plan read under way; build waits for phase 39 and 25.3 on hub main.
- **Architecture lead 4** `ctx_4f0ac6690af4`: phase 8 research and planning, then 9. Its branch lives only in its worktree (fetch from the worktree path); merge when it reports; check guidance changes against the rulings above before passing them on.
- **Newsletter backlog** `ctx_e32d4ca9efb8`: in its round, no report yet. If still silent at your first hourly check, ask once.
- **Parked:** `export-scoped` (for good today; launch-gate todo on main).

### Owner items
Release page for `group_treasury` 1.0.0-alpha9; questions `ARCH-08`, `10`, `11`, `12`; the look of the second-approver note (screenshots `NUDGE-SECOND-APPROVER-1124b-*.png` in `lead-handoff/`).

## Updated 12:58 (desktop clock): read this section last, it overrides the state above

### New merge rule (laptop lead, about 12:58; two merges today were green apart and wrong together)
Before ANY merge to hub main: (1) the branch takes current main in first; (2) the tests that touch the changed files run on that joined ref; (3) a php lint of every changed `.php`, `.module` and `.install` file runs as its own step, you read its output, and a failure stops the merge. Do not chain the lint into the commit command (a pipe hid its failure from me and a module file that did not load reached the hub for about a minute).

### Hub main is `c4760abc` (plus this brief's commit)
- `departed-author` is NOT merged. I merged it (`755c7ba1`) and reverted it (`c4760abc`): it and the notifications fix both declared `localnodes_platform_activity_access()`. Worker `ctx_aad83f06a7bb` (terminal `term_43cd1a03-df65-412f-b8c6-f4e1ed4e83cf`, worktree `departed-author`, spec `chief/spec-departed-author-join.md`) takes main in (and must undo the revert on its branch, or its work vanishes), joins the two rules in one hook (either refusal wins), adds a test of the join, reruns both test sets, one Codex read. No merge before a Gemini read of the join (with the notifications pass). When you merge it, check `git diff --stat` shows its product files arriving.
- The slice `29b0aa8d` is green (attempt 2: 'SUITE GREEN: 301/301 units, 2740 tests, 67045 assertions, 0 failures, 0 errors') and taken: pull request 100 on the public repo. The laptop lead merges and redeploys, then starts you.

### The slice script's new check
`~/orch/slice-leaveout-check.sh` (run inside `~/orch/slice-build.sh`) fails a cut when anything left in the slice names a left-out path (the messages module, the phone-layout test). The laptop lead also wants, for every cut: single parent = public main; no left-out path in an added line; no internal words; comments of a security fix state rules only. The slice report is `/home/dev/orch/cards/public-slice-1124-REPORT.md`; it carries the open line about why the messages module is left out.

### Module tag rules, again in one place
Lanes prepare, you check, the laptop lead tags. A request carries the two outputs (ancestry of the last released tag; diff stat against it), subjects in product words, the module's full suite green, a Codex MERGE verdict. Check the ancestry yourself. `p38-nudge-style` waits for the next tag; no tag request for it alone.

### Phase 42's order
Safe-default round built: ref `9c728c61` (laptop lead: "the shape I wanted"). Its one failing provision/teardown test is a proven baseline (red on main; needs `ONBOARDING_DIR`). Codex found 3 HIGH in test guards; the laptop lead allowed ONE LAST round (mutant first for each, a sweep of the other guards for the same three shapes, Codex confirm). After that a test-only HIGH is text to the laptop lead with no round; a product HIGH is text and no fix.

### Gemini order at about 15:45
(1) step A in its final shape (after `step-a-hook-move` is merged), (2) the notifications fix together with the departed-author join, (3) phase 42. Then the lanes' owed reads.

### Seams settled today (tell nobody again, just know them)
Decision record template: variable `panels`. Respond form: id `localnodes_consensus_respond_form`, keys `choice` and `reason`, plain submit, reason stored as typed with LF line endings (whitespace-only stored as empty). Phase 40 adds its web3 parts by form alter; 25.3's module names nothing of web3.

## Updated 13:12 (desktop clock): three things for your first half hour
- **Architecture lane has ended (worker_done), head `f59c416b`** on branch `architecture` (only in its worktree; fetch from the worktree path). Phases 6, 7 and 8 are planned, documents only. NOT yet merged past phase 7: merge it (planning files only; the new merge rule still applies; keep main's v4 STATE.md). It changed its build guidance (§1, §2, §4 (f) and the intro): read those against the rulings in this brief before passing anything to lanes. Then start architecture lead 5 for phase 9 (discuss, then plan); its notes are in the workstream's `phases/01-.../.continue-here.md`; `chief/spec-architecture-lead-4.md` is the pattern.
- **Step A hook move is built but NOT mergeable yet:** ref `e7457eec` on `step-a-hook-move`, Codex no HIGH, Export tests green with and without the messages module. But `MessagePrivacyTest` has 3 failures on the branch with no baseline on main. Worker `ctx_b6438ceef2a6` (terminal `term_13e2b483-ec69-43d6-96c5-718a52881a01`) is running the baseline on main and one experiment to name the cause; no fix ordered. If main is green and the cause is `localnodes_platform` being on beside the messages module, that is a possible privacy finding about direct messages on every site that has them on: text to the laptop lead before anything else. The laptop lead knows this much.
- **Correction:** the notifications worker's local kernel run was not hung; it was stopped at 428 of 616, all passing. It is now on branch `notifications-second-recipient`.
- **Merge order, decided 13:15:** phase 39 (all plans built; in its one fix round for 4 Codex HIGHs) does NOT merge before phase 45's plan 45-11 is on hub main; with 39 alone, plain approver group funds could not send. Phase 45 was asked to bring 45-11 forward. On the joined ref 39 must show a listed approver fund sends and an unlisted one is refused in plain words. Phase 41 also waits on 45-11.
- **Second-recipient fix:** branch `notifications-second-recipient` at `a5f02e59` on the hub (a recipient opens a notice only when 'notifications' is its only destination and the account is active); two tests, 16 tests green; Codex read running; Gemini owed. Order: it merges AFTER the departed-author join is on main, takes main in, and its tests plus the join test run on the joined ref. Open point for the laptop lead, not yet accepted by anyone: for such a notice a recipient who has left the group still opens it.
