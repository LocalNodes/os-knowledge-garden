---
phase: 61-join-and-welcome
plan: 09
subsystem: testing
tags: [walk, playwright, docker-walk, funds-on, sign-in, group-rules, existing-site-leg, screenshots]

requires:
  - phase: 61-join-and-welcome
    provides: "The rules pages, prompt, join landing, not-found behaviour (plans 01 to 06), the walk changes (plan 07) and the funds-off check (plan 08)"
provides:
  - "The fresh walk of the cut, passing, with the members-only rules and acceptance pages looked at from outside (6 pages, rules name looked for)"
  - "The funds-on sign-in read on a running practice site: order, title, no password field, manager page"
  - "Two existing-site legs (fresh kind and moved) run to PASS, with 404 at the members-only group's rules addresses read back by gid"
  - "Eleven screenshot pairs and the built note beside the drawing, with 19 differences listed by kind"
affects: [61-11]

actuals:
  tokens: 5200
  tasks: 3
  commits: 0

tech-stack:
  added: []
  patterns:
    - "A signed-out page read with an untracked Playwright script that records lines and the visibility of each control"

key-files:
  created: []
  modified: []

key-decisions:
  - "The moved leg started from hub main's merged tip (eccbd9e2aa9aefc8840e5a4f826fec07293c310b), as the journey lead directed, not from the phase base; the demo's members-only group is in both (one members-only line at each ref)"
  - "No status message was counted after a redirect on the walk sites (the demo module mutes them); state was read from page content and drush"
  - "STATE.md was not touched (concurrent phases)"

requirements-completed: [JOIN-01, JOIN-03, JOIN-04]
plan_head_before: 48c810014b25a7aaa02ab6542e8cfaeaa769ce43
plan_head_after: 48c810014b25a7aaa02ab6542e8cfaeaa769ce43
commits: 0

coverage:
  - id: D1
    description: "Funds-on sign-in on a practice site built from the cut: title Sign in, S11 order, no password field, Manager sign-in opens the password form, members-only rules 404 signed out"
    requirement: JOIN-01
    verification:
      - kind: e2e
        ref: "test-results/p61/signin-on.txt (signin_findings=0); Task 1 automated verify TASK1-VERIFY-PASS"
        status: pass
    human_judgment: false
  - id: D2
    description: "The fresh walk passes and the outsider and site manager find no member name, topic or rules name on six pages of the members-only group"
    requirement: JOIN-03
    verification:
      - kind: e2e
        ref: "test-results/walk/join-and-welcome-48c8100/run.txt (walk exit status: 0) and summary.txt"
        status: pass
    human_judgment: false
  - id: D3
    description: "The two existing-site legs exit 0 with a PASS first line, the module is off before and on after, and the 404s at the read-back gid hold"
    requirement: JOIN-04
    verification:
      - kind: e2e
        ref: "test-results/p61/freshpages.status, moved.status; summary.txt and enable-after.txt of each leg"
        status: pass
    human_judgment: false
  - id: D4
    description: "The legs' own look checks: no BROKEN LOOK line anywhere in either leg"
    verification:
      - kind: e2e
        ref: "Task 2 automated verify: 3 of its checks FAIL (fresh summary, moved summary, moved enable-after): 4 BROKEN LOOK lines each, no active tab on the publish and acceptances pages"
        status: fail
    human_judgment: true
    rationale: "A real difference from the drawing (the group's tab strip is missing on two pages); the plan makes no code fix; for the review brief and the owner's look"
  - id: D5
    description: "How each built page looks against the drawing at 1280 and 390"
    verification: []
    human_judgment: true
    rationale: "Eleven screenshot pairs and 19 listed differences are for the owner's look; no test asserts how a page looks"

duration: 35min
completed: 2026-11-29
status: complete
---

# Phase 61 Plan 09: The funds-on sign-in, the cut's walk legs and the built note Summary

**On sites built from the cut, the funds-on sign-in shows Sign in, wallet, email link, Manager sign-in in order with no password field; the fresh walk and both existing-site legs finish with PASS and 404 at the members-only group's rules pages; but both legs also record four BROKEN LOOK lines (no tab strip on the rules publish and acceptance pages), so the plan's Task 2 check FAILS and is reported as failing. Screenshots and a 19-line differences note sit beside the drawing. Every site is deleted.**

## Performance

- **Duration:** about 35 min of wall time (Task 1 walk 6.4 min, fresh-kind leg 5.5 min, moved leg 5.9 min, the rest reading and writing)
- **Started:** 2026-11-30T00:20Z (approx.) **Completed:** 2026-11-30T00:46Z
- **Tasks:** 3 of 3 run; Task 1 and Task 3 verify lines PASS, Task 2 verify line FAILS (see below)
- **Tracked files changed by this plan:** none (only this SUMMARY and ROADMAP). Records are untracked under `test-results/`; screenshots and the note are outside the repository.

## Commits

No task commit: no task changes a tracked file (`git status --porcelain -- html recipes tests docker scripts` was empty before and after each task). `commits: 0` is measured against `plan_head_before` = HEAD at dispatch.

## Task 1: the fresh walk and the funds-on sign-in

`cut=48c810014b25a7aaa02ab6542e8cfaeaa769ce43` (docs-only after the last code commit `9b3b578e2`; `git diff --stat 9b3b578e2 HEAD -- html recipes tests docker scripts` is empty). Project `p61-walk-fresh`, port 38162 (free).

- Walk: `WALK_PROJECT=p61-walk-fresh WALK_PORT=38162 WALK_KEEP_UP=1 tests/walk/local.sh "$C" join-and-welcome`. Last lines of its run record: `seconds: build 2, up and install 243, seed 32, walk 107, total 384` and `walk exit status: 0`.
- Both verdict lines: `# members-only outsider: PASS (no member name and no topic on 6 pages)` and `# members-only sitemanager: PASS (no member name and no topic on 6 pages)` (the administrator's line is also a PASS, "recorded, not failed"). On the members-only group (gid 14): `/rules` and `/rules/acceptances` answered 404 with "Page not found" for the outsider, site manager and administrator; its `/group`, `/about`, `/membership` and `/stream` pages answered 403. The members-only group's rules name was looked for because the read-back shows it current (the walk's names list is built from the seed's `closed.rules`; the seed output itself was not kept, so that is read from the code path and the read-back, not from a printed line).
- Read-back (`test-results/p61/fresh-readback.txt`): `web3=1 sepolia=1 steps=both agreements=1 closed_rules=Walk circle rules`.
- Every line of `test-results/p61/signin-on.txt`:

```
cut=48c810014b25a7aaa02ab6542e8cfaeaa769ce43
login_h1=Sign in
order=Sign in>Use a browser wallet>Email me a sign-in link>Manager sign-in
shown: sign_in=0 wallet=0 email_link=1 manager=1
password_fields_plain=0
manager_password=1 manager_url=/user/login?manager=1
closed_signed_out: status=404 names=0
signin_findings=0
```

- **Shown to a person:** the "Email me a sign-in link" and "Manager sign-in" links were shown; the "Sign in" and "Use a browser wallet" buttons stayed hidden. The script blocks every address except the local site (the walk's no-outside-contact rule), so the wallet library that the browser wallet choice waits for (loaded from a public CDN) never loads and the sign-in script never marks either button ready. In that state the card shows the line "Signing in with a browser wallet is not available right now. Use Sign in instead." with no Sign in control on the page; listed in the built note (signin-on). The order was read from the rendered page with hidden wrappers included; this summary does not call a hidden control shown.
- Wallet proof tests (existing, run, not changed): `SignInEntryTest`, `ProofRoutesTest` and `SignatureSessionTest` in `localnodes_web3`, with the lane's Kernel runner command; last line `OK (43 tests, 1331 assertions)` (no FAILURES or ERRORS line, so the result is a clean OK).
- Screenshots: `test-results/p61/shots/signin-on-1280.png` and `signin-on-390.png`. The script never pressed Sign in, the wallet button or the email link, and no one-time link was used on this task (the sign-in read is signed out).
- Teardown: `tests/walk/site.sh stop`, then `docker rm`/`docker volume rm` filtered by `com.docker.compose.project=p61-walk-fresh`: containers `p61-walk-fresh-opensocial-1`, `-solr-1`, `-qdrant-1`, `-mariadb-1`, `-gas-sponsor-relayer-1`, `-walk-port-1`; volumes `p61-walk-fresh_mariadb-data`, `_opensocial-files`, `_opensocial-private`, `_qdrant-data`, `_relayer-data`, `_solr-data`. No network remains.
- Task 1 automated verify, run as written: `TASK1-VERIFY-PASS` (including the grep that no `user/reset/<n>/` appears anywhere under `test-results/p61`).

## Task 2: the existing-site legs

`C` = the cut above; `D=test-results/walk/join-and-welcome-48c8100`.

**Precondition:** `git show <ref>:html/modules/custom/neighbors_demo/content/entity/group.yml | grep -c 'field_flexible_group_visibility: members'` printed 1 at the phase base `53c0b1bc5dbca9a60bf72e993e406d1aa8cae7ad` and 1 at hub main's merged tip `eccbd9e2aa9aefc8840e5a4f826fec07293c310b`; `grep -c 'DEMO_MODULE: neighbors_demo' tests/walk/compose.walk.yaml` printed 1.

**Fresh-kind leg** (project `p61-walk-freshpages`, port 38163): `WALK_PROJECT=p61-walk-freshpages WALK_PORT=38163 WALK_OUT="$D/fresh-pages" WALK_SEED_AFTER=tests/walk/seed-rules.php tests/walk/existing.sh "$C" "$C" join-and-welcome`; exit status 0 (`test-results/p61/freshpages.status`). First lines of `fresh-pages/summary.txt`:

```
# EXISTING-SITE LEG: PASS
# account 1 before the walk: blocked
# account 1 unblocked for the walk: active
# account 1 after the walk, blocked again: blocked
# BROKEN LOOK: /group/1/rules/publish, organizer, desktop: no active tab in the strip (...; looked at: header yes, active tab "(none)" not in view, title "Creekside Neighbors Commons", 5 buttons)
# BROKEN LOOK: /group/1/rules/acceptances, organizer, desktop: no active tab in the strip (...; 4 buttons)
# BROKEN LOOK: /group/1/rules/publish, organizer, phone 390 px: no active tab in the strip (...; 5 buttons)
# BROKEN LOOK: /group/1/rules/acceptances, organizer, phone 390 px: no active tab in the strip (...; 4 buttons)
# local build; installed from 48c8100, then started on 48c8100 (join-and-welcome); project p61-walk-freshpages
# required modules off before the cut's start: none
```

Also: `# site kind: fresh`, `# READBACK rules=2 accepted_first=1 accepted_changed=0 members_only=5`, `# members_only_group: gid=5 visibility=members`, no NOT AS CANVAS and no NOT AS EXPECTED line. The member's `/group/5/rules` answered 200 (the member is in that group); the first account, site manager and administrator in no group got 404 at `/group/5/rules` (and `/rules/publish`, `/rules/acceptances` for the listed walkers); the member sent to the list's address ends on `/group/1/stream` (the About page hop).

**Moved leg** (project `p61-walk-moved`, port 38164), command run with the journey lead's before-ref: `WALK_PROJECT=p61-walk-moved WALK_PORT=38164 WALK_OUT="$D/existing-site" WALK_PAGES=tests/walk/cuts/join-and-welcome-moved.pages WALK_SEED_AFTER=tests/walk/seed-rules.php WALK_ENABLE_AFTER=group_agreements WALK_PAGES_AFTER_ENABLE=tests/walk/cuts/join-and-welcome-after-module.pages tests/walk/existing.sh eccbd9e2aa9aefc8840e5a4f826fec07293c310b "$C" join-and-welcome`. **Before-ref: hub main's merged tip `eccbd9e2aa9aefc8840e5a4f826fec07293c310b`, not the phase base** (a real existing site runs what hub main has). Exit status 0. First ten lines of `existing-site/summary.txt`:

```
# EXISTING-SITE LEG: PASS
# account 1 before the walk: blocked
# account 1 unblocked for the walk: active
# account 1 after the walk, blocked again: blocked
# local build; installed from eccbd9e, then started on 48c8100 (join-and-welcome); project p61-walk-moved
# required modules off before the cut's start: none
# required modules off after the cut's start: none
# site-role group roles: 4 read, 0 differ, after the cut's start
# site kind: moved
# administrator role before the cut's start: is_admin 0, 384 permissions stored (sha c75f46fd8935), 0 of the 124 withheld permissions stored, 0 unclassified stored
```

Also `# READBACK rules=module-off` and the read-back line `# members_only_group: gid=5 visibility=members` (read from the moved site's database; the seed made nothing there). `enable-after.txt` up to the after-module page lines:

```
module group_agreements: off before, on after turning it on (read back)
administrator role after turning on group_agreements: is_admin 0, 384 permissions stored (sha c75f46fd8935), 0 of the 124 withheld permissions stored, 0 unclassified stored
administrator role: unchanged by turning on group_agreements
pages after turning on group_agreements (tests/walk/cuts/join-and-welcome-after-module.pages): exit 0 (after-module/)
```

The three 404 page lines at the read-back gid 5 (desktop):

```
sitemanager /group/5/rules (desktop): status 404 -> sitemanager-group_5_rules.png
admin-none /group/5/rules/acceptances (desktop): status 404 -> admin-none-group_5_rules_acceptances.png
first-account /group/5/rules (desktop): status 404 -> first-account-group_5_rules.png
```

The rules pages of the moved site's own group opened (status 200 for the administrator running the group at `/rules`, `/rules/publish` with `input[name="name"]: 1`, and `/rules/acceptances`), and the stock pages passed. The same four BROKEN LOOK lines appear (admin-runs, publish and acceptances, desktop and phone), in `summary.txt` and in `enable-after.txt`.

**Task 2 automated verify, run as a series of its checks (real output):** 17 PASS and 3 FAIL. The three FAILs are the same finding: `fresh no BROKEN LOOK/NOT AS` (the fresh leg's summary), `enable-after no BROKEN LOOK/NOT AS EXPECTED` and `moved summary no BROKEN LOOK/NOT AS` (the moved leg). Per the plan, nothing was weakened and neither leg was rerun with changed inputs, and no code was changed (a fix is not made in this plan). The finding: on `/group/{id}/rules/publish` and `/group/{id}/rules/acceptances` the group's tab strip is not drawn at all (screenshots `organizer-group_1_rules_publish.png`, `organizer-group_1_rules_acceptances.png`), where the drawing keeps the strip with Rules marked; both pages also lack the drawing's headings. It is in the built note as lane differences and needs a fix plan or a decision to accept; the legs' PASS lines are unaffected because BROKEN LOOK never changes PASS or FAIL.

**Teardown:** each site deleted by its own project label (`com.docker.compose.project=p61-walk-freshpages` and `p61-walk-moved`): containers `-opensocial-1`, `-solr-1`, `-mariadb-1`, `-gas-sponsor-relayer-1`, `-qdrant-1`, `-walk-port-1` of each; moved volumes `p61-walk-moved_mariadb-data`, `_opensocial-files`, `_opensocial-private`, `_qdrant-data`, `_relayer-data`, `_solr-data`; no `p61-` container, volume or network remains. For the fresh-kind site the volume-removal command printed "no such volume" for its six names (the legs' script had already left none by label); the final listing shows none. No other project was touched: many stopped containers and images of other lanes' walks were seen in `docker ps -a` and left alone, as were the running DDEV projects, `ddev-router` and the `p63-checks-*` site.

## Task 3: the screenshot pairs and the built note

Copied to `~/Code/localnodes/lead-handoff/questions/` as `phase-61-<frame>-1280.png` and `-390.png`: `choice-a`, `first`, `unchecked`, `accepted`, `publish`, `changed`, `list`, `refused`, `hidden`, `signin-off`, `signin-on` (22 files; `choice-b` has none, as planned). The fresh-kind leg's walked group is gid 1. Note: `/home/dev/Code/localnodes/lead-handoff/questions/phase-61-group-rules-built.md`, first line `cut=48c810014b25a7aaa02ab6542e8cfaeaa769ce43`, last line `differences=19 decided=6 stock=4 lane=9`. Task 3 automated verify: `TASK3-VERIFY-PASS`.

I opened and read the 1280 pictures of choice-a, first, unchecked, accepted, publish, changed, list, refused and signin-on against the drawing's frames; the 390 pictures were taken and stored and the walk's look checks ran on them, but I did not read each against its frame (the note says so).

The 19 difference lines (kind in brackets):

- decided (6): choice (b) not built; publish form's agreement line in place of the decision choice; welcome topic keeps "Say Hello"; stock's join message left; prompt (not rules page) for a member who joins another way; never-accepted prompt "Please read and accept {name}."
- stock cannot give (4), each with its sentence for the laptop lead in the note (no message was sent): the group's header line "Open group · Demo · You're a member" is absent; the tab strip holds Open Social's extra tabs; the join and rules-changed lines sit in stock's green message box; the topics page keeps stock's filter column, "New post" and "Create Topic".
  - "The group's header line is Open Social's own block, so the built pages show stock's header without the visibility and role line."
  - "The tab strip's list comes from Open Social, so extra tabs show; only the Rules tab's place is ours."
  - "The message colour, edge and close button are stock's."
  - "The topics list is Open Social's view; only the prompt above it is ours."
- built differently by the lane (9, not accepted): "You can keep posting while you read the new rules." sits with the prompt above the topic list; the refused frame lands on the About page and on the group's stream; the tab strip is missing on publish and list; the headings "Publish Group Rules", "New rules" and "Rules Acceptance" are missing; "Back to rules" is plain text; the "Your acceptance" card sits in the left column with touching edges; the lead-in sentence "These are the rules for taking part in {group}." is missing; the unchecked error shows twice; the funds-on sign-in card tells a visitor to "Use Sign in instead" while no Sign in control is shown (local site, no outside network).

## Deviations from Plan

**1. [Instruction from the journey lead] The moved leg's before-ref is hub main's merged tip, not the phase base**
- **Found during:** Task 2 (dispatch notes)
- **Issue:** a real existing site runs what hub main has.
- **Fix:** ran `tests/walk/existing.sh eccbd9e2aa9aefc8840e5a4f826fec07293c310b "$C"`; the precondition's `git show` was run against both refs (1 and 1). The plan's verify line is independent of the ref and its non-BROKEN-LOOK checks passed.

**2. [Plan wording] No status message was counted after a redirect**
- The walk sites load the demo module, which mutes every status message (the known todo); the legs and the funds-on read use page content and drush, and the demo was not uninstalled on these sites (the walk scripts own them).

**3. [Plan wording] "About page"**
- The measured landing is used: a member refused a page is sent to the About page, which sends a member on to `/group/{id}/stream`; the built note keeps the words "About page".

**Total deviations:** 1 instruction followed, 2 wording notes. No code fix (none allowed here).

## Issues Encountered

- **Task 2's verify fails on BROKEN LOOK lines** (above). Real, reproduced on both legs, at both widths; fix not in this plan. For the phase verification and plan 11.
- My first read-back script printed its own source because the file lacked the opening PHP tag; fixed in the throwaway script and rerun. Nothing in the repository.

## Known Stubs

None.

## Threat Flags

None. No one-time sign-in link, key or `.env` content was printed or written: the funds-on read is signed out, the legs kept their links inside the walk scripts' environment, and the verify greps `test-results/p61` for `user/reset/<n>/` and finds none. Every teardown was filtered by this plan's project label; no prune.

## State updates

`state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.record-session` and every other STATE step were skipped (concurrent phases lane rule); STATE.md and state.json were not touched. Stop point: plan 09 complete, plan 10 or 11 next. ROADMAP progress updated through `roadmap update-plan-progress`. REQUIREMENTS.md was left alone (lane rule: this plan's files, its SUMMARY and ROADMAP only); the BROKEN LOOK finding is a reason not to mark JOIN-04 complete before the phase check.

## Self-Check: PASSED

- Records exist: `test-results/p61/signin-on.txt`, `fresh-readback.txt`, `wallet-proof-tests.txt`, `freshpages.status`, `moved.status`, the walk folder `test-results/walk/join-and-welcome-48c8100/`; the 22 screenshots and the built note exist in the questions folder.
- No task commit exists (none was due); no site, container, volume or network of a `p61-` project remains.
- Tasks 1 and 3 automated verifies passed as written. Task 2's verify FAILS on three checks, reported above; this Self-Check covers existence of the claims, not a pass of that line.
