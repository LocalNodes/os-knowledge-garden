---
phase: 61-join-and-welcome
plan: 08
subsystem: testing
tags: [vitest, playwright, docker-walk, funds-off, sign-in, group-rules, join]

requires:
  - phase: 61-join-and-welcome
    provides: "The rules pages, prompt, join landing, welcome card and members-only not-found behaviour (plans 01 to 06) and the walk changes of plan 07"
provides:
  - "signInTitle(web3Off): the exact login title for the site's state (tests/a11y/helpers/sign-in-title.ts)"
  - "A Vitest guard in npm test that goes red when the either-word title pattern returns, shown to fire by a mutation run"
  - "The funds-off half of JOIN-01 and JOIN-02 and JOIN-05 shown on a running funds-off site built from the cut, as a fresh member, with records under test-results/p61/ (untracked)"
affects: [61-09, 61-11]

actuals:
  tokens: 2600
  tasks: 3
  commits: 1

tech-stack:
  added: []
  patterns:
    - "A guard that reads a Playwright spec as text and a helper's output, run in npm test with no site"
    - "Status messages after a redirect are read from the document the site sent, because the page's own scripts remove them a few seconds after load"

key-files:
  created:
    - tests/a11y/helpers/sign-in-title.ts
    - tests/a11y/sign-in-title.test.ts
  modified:
    - tests/a11y/smoke.spec.ts
    - .planning/todos/done/2026-11-28-the-smoke-test-of-the-sign-in-title-accepts-the-old-words.md

key-decisions:
  - "The funds-off site's demo content module (and the demo module it needs) is uninstalled on the throwaway site before the checks, as the walk's pack sites do, because that module drops every status message"
  - "meetup=set is read as: the three meetup modules on and the recipe's daily-email setting 'daily'"
  - "Where the plan says the member 'ends on the About page' the measured address /group/{id}/stream is asserted and the About-page hop is stated in words"
  - "STATE.md was not touched (concurrent phases)"

requirements-completed: [JOIN-01, JOIN-02, JOIN-05]
plan_head_before: 31dae40707edd470e6e49e3250533a5ac371c4b1
plan_head_after: 9b3b578e2b04a9b12af35bee1477f4218c35cde9
commits: 1

coverage:
  - id: D1
    description: "The sign-in title smoke test expects exactly 'Sign in' where the sign-in is on and exactly 'Log in' where it is off; a Vitest guard in npm test fails when the either-word pattern returns"
    requirement: JOIN-01
    verification:
      - kind: unit
        ref: "tests/a11y/sign-in-title.test.ts (5 tests); mutation run recorded in test-results/p61/d16-mutation.txt: 2 failed with the either-word helper, 5 passed restored"
        status: pass
    human_judgment: false
  - id: D2
    description: "On a funds-off site built from the cut the sign-in page, read from the rendered page, is stock 'Log in' with the name and password fields and no wallet, email-link or manager choice"
    requirement: JOIN-01
    verification:
      - kind: e2e
        ref: "test-results/p61/fundsoff.txt: signin: h1=Log in name=1 pass=1 wallet=0 email_link=0 manager=0"
        status: pass
    human_judgment: false
  - id: D3
    description: "A fresh verified member joins an open group with rules, lands on its rules, is refused with the box unticked, accepts with it ticked and opens the welcome from the rules page; joins a group with no rules straight in and opens the welcome from the topics; opening the join page again leaves one membership and no error page"
    requirement: JOIN-02
    verification:
      - kind: e2e
        ref: "test-results/p61/fundsoff.txt: join_rules, accept_unticked, accept_ticked, welcome, join_no_rules, join_again"
        status: pass
    human_judgment: false
  - id: D4
    description: "Signed out, the rules address of a members-only group made on that site for the check answers 404 with no group or rules name"
    requirement: JOIN-05
    verification:
      - kind: e2e
        ref: "test-results/p61/fundsoff.txt: members_only_readback ... members_only=1 rules_current=1 newcomer_member=0; hidden_signed_out: status=404 names=0"
        status: pass
    human_judgment: false
  - id: D5
    description: "How the pages look at 1280 and 390 wide beside the drawing (first, unchecked, accepted, hidden, signin-off)"
    verification: []
    human_judgment: true
    rationale: "Pictures are in test-results/p61/shots/ for plan 09's picture pairs and the owner's look; no test asserts how they look"

duration: 25min
completed: 2026-11-29
status: complete
---

# Phase 61 Plan 08: The funds-off check and the sign-in title guard Summary

**The login title in the smoke test is now exact for the site's state, with a guard in `npm test` that fails when the old either-word pattern comes back; and on a funds-off site built from the cut, a fresh member signed in the stock way, joined, landed on the rules, was refused unticked, accepted ticked and opened the welcome, while a members-only group's rules answered 404 from outside. The site is gone.**

## Performance

- **Duration:** about 25 min (no timestamp was taken at the start; read back from the first test run and the teardown), most of it the image build (3.5 min), the full `npm test` (6 min) and finding why messages did not show
- **Tasks:** 3 of 3
- **Files:** 2 created, 2 modified, one todo moved (tracked); the funds-off records are untracked under `test-results/p61/`

## Commits

| # | Commit | What |
|---|--------|------|
| 1 | 9b3b578e2 | the helper, the guard, the one-line smoke test change and the todo moved to done |

Tasks 2 and 3 change no tracked file (a site, its records and its teardown), so they have no commit. `git status --porcelain` is empty after them.

## Task 1: the title guard

- `signInTitle(web3Off)` returns `/^Log in$/` when the sign-in is off and `/^Sign in$/` when it is on. `smoke.spec.ts` imports it and uses `signInTitle(process.env.LN_WEB3_OFF === '1')`; `grep -cF 'Sign in|Log in' tests/a11y/smoke.spec.ts` prints 0 (was 1) and `grep -c signInTitle` prints 2 (was 0).
- `tests/a11y/sign-in-title.test.ts` (5 tests): exact for each state, neither matches 'Sign in or log in', 'Log in to Sign in' or 'Sign in Log in', the smoke test calls the helper with the env flag and no longer has either word pattern.
- Mutation run (`test-results/p61/d16-mutation.txt`): with both returns changed to `/^(Sign in|Log in)$/`, `npm test -- tests/a11y/sign-in-title.test.ts` exits 1:

```
 FAIL  tests/a11y/sign-in-title.test.ts > signInTitle > matches exactly "Log in" where the sign-in is off
 Test Files  1 failed (1)
      Tests  2 failed | 3 passed (5)
```

  Restored, the same run exits 0:

```
 ✓ tests/a11y/sign-in-title.test.ts (5 tests) 3ms
 Test Files  1 passed (1)
      Tests  5 passed (5)
```

  Only the restored state was committed.
- The todo is in `.planning/todos/done/` with one closing line.
- Whole suite, `npm test`: `Test Files  14 passed | 6 skipped (20)`, `Tests  169 passed | 157 skipped (326)`, exit 0.
- **Not run, and why:** the VALIDATION row that runs `smoke.spec.ts` with and without `LN_WEB3_OFF=1` as a Playwright run. That spec needs the DDEV a11y site and its `ddev drush` global setup, which the lane's Docker walk sites do not have. In its place: the guard, shown to fire. The page title was read on this plan's funds-off site (`h1=Log in`); plan 09's funds-on site gives the other half.

## Task 2: the funds-off site

`cut=9b3b578e2b04a9b12af35bee1477f4218c35cde9` (HEAD with the Task 1 commit; `git status --porcelain -- html recipes tests docker` was empty and no `p61-` project ran before it). Project `p61-fundsoff`, port 38161, the walk's compose files plus an untracked overlay (`test-results/p61/compose.fundsoff.yaml`: `WEB3_ENABLED: "false"` on the site and on the fee service, which has `scale: 0`). Compose accepted `scale: 0`, so no fee-service container ran at all.

Read-back (`test-results/p61/fundsoff-readback.txt`): `money_on=0 agreements=1 meetup=set`. `meetup=set` means `localnodes_group_seeds`, `group_agreements` and `social_event_an_enroll` are on and the recipe's `social_swiftmail.settings` daily setting reads `daily`.

Every recorded line of `test-results/p61/fundsoff.txt` (the file the verify reads):

```
cut=9b3b578e2b04a9b12af35bee1477f4218c35cde9
members_only_readback: gid=6 members_only=1 rules_current=1 newcomer_member=0
signin: h1=Log in name=1 pass=1 wallet=0 email_link=0 manager=0
signin_status: 200
publish_first: current=Shared care — first landed=/group/1/rules
join_rules: landed=/group/1/rules message=1 box_unticked=1
accept_unticked: saved=0 error=1
accept_ticked: saved=1 message=1
welcome: opened=1 title=Say Hello
join_no_rules: landed=/group/4/stream accept_step=0 welcome_opened=1
join_again: status=200 ended=/group/1/stream memberships=1
hidden_signed_out: status=404 names=0
fundsoff_findings=0
```

In words: the sign-in page of the funds-off site is stock "Log in" with the username-or-email and password fields and shows no wallet, no "Email me a sign-in link" and no manager choice (`curl` of `/user/login` also answered 200). The organiser published "Shared care — first" through the publish form (agreement line "Agreed at the first meetup"). The newcomer pressed Join on the first group, landed on its rules with "You've joined {group}. Please read and accept the group rules." and the box unticked; pressing Accept rules unticked saved no row and showed the error; ticking and accepting saved one row and said "You accepted Shared care — first."; "Open welcome discussion" opened "Say Hello". Joining the second group (no rules) landed on its stream with no accept step, and "Say Hello" opened from its topics. Opening the first group's join address again was sent to the About page, which sends a member on to the group's stream: status 200, ended on `/group/1/stream`, one membership. The members-only group "Quiet Circle" (made on this site by `test-results/p61/fundsoff-members-only.php`, read back as members-only with its rules current and the newcomer outside it) answered 404 signed out with neither name in the page source.

Screenshots at 1280 and 390 wide: `first`, `unchecked`, `accepted`, `hidden` and `signin-off`, ten files in `test-results/p61/shots/`. Two were opened and read (`unchecked-1280`, `hidden-390`): the unticked press shows the "1 error has been found: I agree to the group rules" alert and the box's own error; the hidden page says "The requested page could not be found."

Automated verify of Task 2 (the plan's line, run as written): `TASK2-VERIFY-PASS`, including the grep that no `user/reset/<n>/` appears anywhere under `test-results/p61`.

## Task 3: the teardown

`tests/walk/site.sh stop 9b3b578e2b04a9b12af35bee1477f4218c35cde9 p61-fundsoff` stopped the site and removed its two networks `p61-fundsoff_walk` and `p61-fundsoff_walk-edge`. Then, filtered by the label `com.docker.compose.project=p61-fundsoff` only, `docker rm -f` removed its five containers (`p61-fundsoff-opensocial-1`, `-solr-1`, `-qdrant-1`, `-mariadb-1`, `-walk-port-1`) and `docker volume rm` removed its six volumes (`p61-fundsoff_mariadb-data`, `_opensocial-files`, `_opensocial-private`, `_qdrant-data`, `_relayer-data`, `_solr-data`). No prune, no other project's name. The other projects on the machine (`ddev-ln-build-events`, `ddev-ln-meetup-setup`, `ddev-ln-phase63`, `ddev-router`, `ddev-ssh-agent` and one more running container I did not start) were listed afterwards and left as they were. Verify: `TASK3-VERIFY-PASS`. The cut's image `localnodes-walk:9b3b578` and its export under `~/.cache/localnodes-walk/9b3b578` were kept (the plan asks for the site's containers, volumes and networks to go; an image is cache and may serve a later run of the same cut).

## Deviations from Plan

**1. [Rule 3 - Blocking] The walk site's demo module drops every status message**
- **Found during:** Task 2 (first two runs: `join_rules ... message=0` and `accept_ticked ... message=0`, `fundsoff_findings=2`; the first run's lines are kept in `test-results/p61/fundsoff-run1.txt`)
- **Issue:** the compose file starts the site with `DEMO_MODULE=neighbors_demo`, which needs Open Social's `social_demo`; `social_demo`'s own messenger mutes every status message (`docker/entrypoint.sh` says so at the pack install step, and the walk README says it for the site-manager jobs walk). The pages the site sent held no message at all: the same was true of a stock save ("The changes have been saved." not in the page after a profile save) and of the organiser's own "You published ..." line, so it was not this phase's code. I first suspected a failure in the new code, so I read the raw page the site sent after each click (the message's text is also removed from the page by scripts a few seconds after load, so the final reads are taken from the document the site sent), checked a stock message, then found the cause in the entrypoint's comment and `drush pm:list`.
- **Fix:** on this throwaway site only, `drush pm:uninstall neighbors_demo social_demo -y` and `drush cr`, as the pack sites do. Content stays. No tracked file changed. The walk was then reset (acceptances, the first group's rules and the newcomer's memberships removed by drush) and run again from the start; `fundsoff.txt` holds only that last full run.
- **Consequence for plan 09:** the cut's fresh walk and the existing-site leg run on the neighbors demo site, where no message after a redirect can be counted. Plan 09's checks for "You've joined ..." and "You accepted ..." must run on a site with the demo module off, or must not look for message text.
- **Commit:** none (no tracked file)

**2. [Plan wording] The sign-in page's name field is `name_or_mail`, not `name`**
- **Found during:** Task 2 (first run: `name=0`)
- **Issue:** the stock login form has "Username or email address" as `input[name=name_or_mail]`.
- **Fix:** the script counts a visible `name_or_mail` or `name` field as the name field. The expected line is unchanged and holds.

**3. [Plan wording] "ends on the group's About page"**
- The measured address is asserted, as the environment notes ask: `/group/1/stream`, one membership, status 200, no error page. The About-page hop is described in words above.

**4. [Process] Debug runs left throwaway state, cleaned before the final run**
- Debug scripts (in the scratchpad, since deleted) published two more rule revisions in the first group and saved the organiser's account page; the reset removed the rules of the first group, the acceptances and the memberships before the final run. Group 4's rules and the members-only group were never touched after the read-back.

**Total deviations:** 1 Rule 3 (site fixture), 2 plan-wording notes, 1 process note. **Impact:** none on the code under test; plan 09 must know the demo-module fact.

## Known limits and things not proven

- The members-only read-back line was taken before the browser walk; the group and its rules were not touched between it and the 404 check. The signed-out 404 was read once.
- The funds-off site is a neighbors demo site with the demo module off afterwards, not a freshly installed empty site; its sign-in page and the rules flows do not depend on that.
- Plan 09 runs the funds-on half and the walk legs; this plan did not.
- The "Say Hello" title appears where the drawing says "Welcome to ..."; already on the owner's look list from plan 06.

## Known Stubs

None.

## Threat Flags

None. No one-time sign-in link, key or `.env` content was printed or written to a file: each link lived in a shell variable and the script's environment; every debug print of a command's output was passed through a mask for `user/reset/` addresses, and the verify greps `test-results/p61` for such an address and finds none. Every teardown command was filtered by the project label; no prune.

## State updates

`state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.record-session` and every other STATE step were skipped (concurrent phases lane rule); STATE.md and state.json were not touched. Stop point: plan 08 complete, plan 09 next. ROADMAP progress updated through `roadmap update-plan-progress`. REQUIREMENTS.md was left alone (lane rule: this plan's files, its SUMMARY and ROADMAP only).

## Self-Check: PASSED

- Created files exist: `tests/a11y/helpers/sign-in-title.ts`, `tests/a11y/sign-in-title.test.ts`, the moved todo in `.planning/todos/done/`; the ten screenshots and `test-results/p61/fundsoff.txt` exist.
- Commit `9b3b578e2` is an ancestor of HEAD.
- Tasks 1 to 3 automated verifies were run as written and passed (`TASK2-VERIFY-PASS`, `TASK3-VERIFY-PASS`; Task 1's line was run in parts and then `npm test`).
