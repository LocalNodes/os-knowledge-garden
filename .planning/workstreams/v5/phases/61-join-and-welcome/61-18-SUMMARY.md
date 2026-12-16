---
phase: 61-join-and-welcome
plan: 18
subsystem: testing
tags: [walk, playwright, docker-walk, funds-off, funds-on, sign-in, group-rules, existing-site-leg, gap-closure]

requires:
  - phase: 61-join-and-welcome
    provides: "Gap plans 12 to 17 (headings, tab strip with Rules active, rules form, accept flow, publish card, the refused frame as a plain 403) and the walk checks of plans 08 and 09"
provides:
  - "One cut, 6a26f298d880b0bae8511694d8498bdc725b0fc1 (HEAD after plans 12 to 17), with plan 08's funds-off checks and plan 09's fresh walk, funds-on sign-in read, fresh-kind leg and moved leg all passing"
  - "No BROKEN LOOK, NOT AS CANVAS or NOT AS EXPECTED line anywhere in the cut's records; the four 'no active tab in the strip' lines of cut 48c8100 are gone"
  - "A member is refused with 403 on the acceptance list and the publish page, on the page's own address, at 1280 and 390, on the fresh-kind site and on the moved site after the module is turned on"
  - "The records plan 19 compares and plan 10 checks: test-results/p61/fundsoff.txt, signin-on.txt, the walk folder test-results/walk/join-and-welcome-6a26f29/ and five funds-off picture pairs plus the funds-on pair under test-results/p61/shots/"
affects: [61-19, 61-10]

requirements-completed: [JOIN-01, JOIN-02, JOIN-03, JOIN-04, JOIN-05, JOIN-06]
plan_head_before: 6a26f298d880b0bae8511694d8498bdc725b0fc1
plan_head_after: 6a26f298d880b0bae8511694d8498bdc725b0fc1
commits: 0

actuals:
  tokens: 6000
  tasks: 2
  commits: 0

coverage:
  - id: D1
    description: "On a funds-off site built from the cut: stock 'Log in', a fresh member joins, lands on the rules, is told the unticked error, accepts and opens the welcome; a group without rules lets them straight in; the members-only rules stay not found from outside"
    requirement: JOIN-02
    verification:
      - kind: e2e
        ref: "test-results/p61/fundsoff.txt (fundsoff_findings=0); Task 1 automated verify TASK1-VERIFY-PASS"
        status: pass
    human_judgment: false
  - id: D2
    description: "Fresh walk of the cut passes with the members-only rules and acceptance pages not found from outside; the funds-on sign-in shows Sign in, wallet, email link, Manager sign-in in order with no member password field; wallet-proof tests pass"
    requirement: JOIN-01
    verification:
      - kind: e2e
        ref: "test-results/walk/join-and-welcome-6a26f29/run.txt (walk exit status: 0); test-results/p61/signin-on.txt (signin_findings=0); wallet-proof-tests.txt (OK (43 tests, 1331 assertions))"
        status: pass
    human_judgment: false
  - id: D3
    description: "Both existing-site legs pass with no broken look; a member is refused with 403 on the list and the publish page at both widths on the fresh-kind site and on the moved site after the module is on"
    requirement: JOIN-06
    verification:
      - kind: e2e
        ref: "test-results/walk/join-and-welcome-6a26f29/fresh-pages/summary.txt and existing-site/{summary,enable-after}.txt; Task 2 automated verify TASK2-VERIFY-PASS"
        status: pass
    human_judgment: false
  - id: D4
    description: "How the pages look at 1280 and 390 beside the drawing"
    verification: []
    human_judgment: true
    rationale: "Plan 19 puts the pictures beside the drawing and reads them; no test here asserts how they look. Three were opened here (organiser publish at 1280, organiser list at 390, member 403 at 1280)."

duration: 28min
completed: 2026-11-30
status: complete
---

# Phase 61 Plan 18: The closing walk on the cut after the gap fixes Summary

**On one cut (6a26f298d880b0bae8511694d8498bdc725b0fc1, HEAD after plans 12 to 17) every running-site check of plans 08 and 09 passes: the funds-off checks, the fresh walk, the funds-on sign-in read, the fresh-kind leg and the moved leg, with no broken-look line left and the member refused with a plain 403 on the list and the publish page, on both kinds of site and at both widths. Every site is deleted. No tracked file changed.**

## Performance

- **Duration:** about 28 min of wall time (clock 04:23 to 04:51 on the machine)
- **Tasks:** 2 of 2; both automated verify lines run as written and passed (`TASK1-VERIFY-PASS`, `TASK2-VERIFY-PASS`)
- **Tracked files changed:** none (`git status --porcelain` is empty before this summary; `git status --porcelain -- html recipes tests docker scripts` is empty throughout)

## Commits

No task commit: neither task changes a tracked file. `commits: 0` is measured: `plan_head_before` and `plan_head_after` are both `6a26f298d880b0bae8511694d8498bdc725b0fc1`, and there is no code change (docs-only plan, so a 0 is legitimate). The only commit of this plan is the summary and roadmap one.

## The cut

`cut=6a26f298d880b0bae8511694d8498bdc725b0fc1`. `git diff --quiet <cut> HEAD -- html recipes tests docker scripts` holds; the cut holds `html/modules/custom/group_agreements/src/EventSubscriber/RulesPageRefusalSubscriber.php` (plan 17's subscriber). The first lines of `fundsoff.txt` and `signin-on.txt` are both `cut=6a26f298d880b0bae8511694d8498bdc725b0fc1`. Plan 10 Task 1 step 4 compares these `cut=` lines with its review ref.

Old records kept: `test-results/p61/before-9b3b578/` (made with `mkdir`, no `-p`) holds the earlier `fundsoff.txt` (cut 9b3b578e2), `fundsoff-run1.txt`, `fundsoff-readback.txt`, `fundsoff-up.log`, `fundsoff-up.out`, `signin-on.txt` (cut 48c810014), `fresh-readback.txt`, `fresh-walk.log`, `freshpages-run.log`, `freshpages.status`, `moved-run.log`, `moved.status`, `wallet-proof-tests.txt` and `shots/`. The old walk folder `test-results/walk/join-and-welcome-48c8100/` is left where it is (a different folder name from this cut's). The five scripts and `d16-mutation.txt` stayed in place.

## Task 1: the cut on a funds-off site (plan 08's Tasks 2 and 3)

Project `p61-fundsoff`, port 38161, built with `test-results/p61/fundsoff-up.sh` from HEAD; `WEB3_ENABLED: "false"` with the relayer at `scale: 0` (compose accepted it, so no fee-service container ran).

`fundsoff-demo.txt` (the demo modules were uninstalled in-site before the checks, `drush pm:uninstall neighbors_demo social_demo -y` then `drush cr`, as plan 08 recorded):

```
neighbors_demo=0 social_demo=0
```

`fundsoff-readback.txt`:

```
money_on=0 agreements=1 meetup=set
```

`meetup=set` is read as in plan 08: `localnodes_group_seeds`, `group_agreements` and `social_event_an_enroll` are on and `social_swiftmail.settings` `template_frequencies.create_post_profile` reads `daily`.

Every line of `test-results/p61/fundsoff.txt`:

```
cut=6a26f298d880b0bae8511694d8498bdc725b0fc1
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

Every recorded line equals its expected line. Pictures: `first`, `unchecked`, `accepted`, `hidden`, `signin-off`, each at 1280 and 390 (ten files in `test-results/p61/shots/`). The members-only group "Quiet Circle" was a fixture made by `fundsoff-members-only.php` on the throwaway site (not product seeding).

**Teardown (Task 3 steps):** `tests/walk/site.sh stop <cut> p61-fundsoff` removed the networks `p61-fundsoff_walk` and `p61-fundsoff_walk-edge`; then, filtered by the label `com.docker.compose.project=p61-fundsoff` only, `docker rm -f` removed five containers (`p61-fundsoff-opensocial-1`, `-mariadb-1`, `-qdrant-1`, `-solr-1`, `-walk-port-1`; no relayer container since it was at scale 0) and `docker volume rm` removed six volumes (`p61-fundsoff_mariadb-data`, `_opensocial-files`, `_opensocial-private`, `_qdrant-data`, `_relayer-data`, `_solr-data`). The same teardown also ran once for the first attempt (see Deviations).

## Task 2: the fresh walk, funds-on sign-in and both existing-site legs (plan 09's Tasks 1 and 2)

**Fresh walk** (project `p61-walk-fresh`, port 38162): `WALK_PROJECT=p61-walk-fresh WALK_PORT=38162 WALK_KEEP_UP=1 tests/walk/local.sh 6a26f298d880b0bae8511694d8498bdc725b0fc1 join-and-welcome`. Last lines of `test-results/walk/join-and-welcome-6a26f29/run.txt`:

```
commit: 6a26f298d880b0bae8511694d8498bdc725b0fc1 (join-and-welcome), way: image localnodes-walk:6a26f29 (project p61-walk-fresh)
seconds: build 0, up and install 183, seed 24, walk 111, total 318
walk exit status: 0
```

Verdict lines of its `summary.txt` (the members-only group is gid 14: `/rules` and `/rules/acceptances` answered 404 "Page not found" to the outsider, the site manager and the administrator; its group, about, membership and stream pages answered 403):

```
# members-only outsider: PASS (no member name and no topic on 6 pages)
# members-only sitemanager: PASS (no member name and no topic on 6 pages)
# members-only administrator: PASS (no member name and no topic on 6 pages) (recorded, not failed, until the laptop lead rules)
```

Read-back (`fresh-readback.txt`): `web3=1 sepolia=1 steps=both agreements=1 closed_rules=Walk circle rules`.

Every line of `test-results/p61/signin-on.txt`:

```
cut=6a26f298d880b0bae8511694d8498bdc725b0fc1
login_h1=Sign in
order=Sign in>Use a browser wallet>Email me a sign-in link>Manager sign-in
shown: sign_in=0 wallet=0 email_link=1 manager=1
password_fields_plain=0
manager_password=1 manager_url=/user/login?manager=1
closed_signed_out: status=404 names=0
signin_findings=0
```

Shown to a person: the "Email me a sign-in link" and "Manager sign-in" links were shown; the "Sign in" and "Use a browser wallet" buttons stayed hidden. As in plan 09, the read script blocks every address except the local site (the walk's no-outside-contact rule), so the wallet library from a public CDN never loads and the sign-in script never marks either button ready. The order was read from the rendered page with hidden wrappers included; this summary does not call a hidden control shown. The script never pressed Sign in, the wallet button or the email link. Pictures: `signin-on-1280.png` and `signin-on-390.png`.

Wallet-proof tests (existing, run, not changed): `SignInEntryTest`, `ProofRoutesTest` and `SignatureSessionTest` in `localnodes_web3` with the lane's Kernel runner command; result line `OK (43 tests, 1331 assertions)`, no FAILURES, ERRORS or "No tests executed" line.

Teardown of `p61-walk-fresh`: `site.sh stop` removed its two networks; then by label `docker rm -f` removed six containers (`p61-walk-fresh-opensocial-1`, `-walk-port-1`, `-qdrant-1`, `-solr-1`, `-mariadb-1`, `-gas-sponsor-relayer-1`) and `docker volume rm` the six volumes (`p61-walk-fresh_mariadb-data`, `_opensocial-files`, `_opensocial-private`, `_qdrant-data`, `_relayer-data`, `_solr-data`).

**Preconditions** of the legs, run at both refs: `git show 53c0b1bc5dbca9a60bf72e993e406d1aa8cae7ad:html/modules/custom/neighbors_demo/content/entity/group.yml | grep -c 'field_flexible_group_visibility: members'` printed 1, and at hub main's merged tip `eccbd9e2aa9aefc8840e5a4f826fec07293c310b` it printed 1. `grep -c 'DEMO_MODULE: neighbors_demo' tests/walk/compose.walk.yaml` printed 0 here (the line now reads `DEMO_MODULE: ${WALK_DEMO_MODULE:-neighbors_demo}`, so the walk's default demo is still `neighbors_demo`; wording of the old grep, not a change of fact; see Deviations).

**Fresh-kind leg** (project `p61-walk-freshpages`, port 38163): `WALK_PROJECT=p61-walk-freshpages WALK_PORT=38163 WALK_OUT="$D/fresh-pages" WALK_SEED_AFTER=tests/walk/seed-rules.php tests/walk/existing.sh 6a26f298d880b0bae8511694d8498bdc725b0fc1 6a26f298d880b0bae8511694d8498bdc725b0fc1 join-and-welcome`, with `D=test-results/walk/join-and-welcome-6a26f29`. Status 0 (`freshpages.status`). First ten lines of `fresh-pages/summary.txt`:

```
# EXISTING-SITE LEG: PASS
# account 1 before the walk: blocked
# account 1 unblocked for the walk: active
# account 1 after the walk, blocked again: blocked
# local build; installed from 6a26f29, then started on 6a26f29 (join-and-welcome); project p61-walk-freshpages
# required modules off before the cut's start: none
# required modules off after the cut's start: none
# site-role group roles: 4 read, 0 differ, after the cut's start
# site kind: fresh
# administrator role before the cut's start: is_admin 0, 384 permissions stored (sha c75f46fd8935), 0 of the 124 withheld permissions stored, 0 unclassified stored
```

Also `# READBACK rules=2 accepted_first=1 accepted_changed=0 members_only=5` and `# members_only_group: gid=5 visibility=members`. The walked group is gid 1 (`# pages: group 1, member sage_clearwater, organizer mira_solano; exit 0`). There is no BROKEN LOOK, NOT AS CANVAS or NOT AS EXPECTED line in the file. The member's four page lines:

```
member /group/1/rules/acceptances (desktop): status 403 -> member-group_1_rules_acceptances.png
member /group/1/rules/publish (desktop): status 403 -> member-group_1_rules_publish.png
member /group/1/rules/acceptances (phone): status 403 -> member-group_1_rules_acceptances-phone.png
member /group/1/rules/publish (phone): status 403 -> member-group_1_rules_publish-phone.png
```

(At cut 48c8100 the same member line read `status 200, ended at /group/1/stream`.) Teardown: by label `docker rm -f` removed six containers (`p61-walk-freshpages-opensocial-1`, `-qdrant-1`, `-mariadb-1`, `-solr-1`, `-gas-sponsor-relayer-1`, `-walk-port-1`) and `docker volume rm` the six volumes (`p61-walk-freshpages_mariadb-data`, `_opensocial-files`, `_opensocial-private`, `_qdrant-data`, `_relayer-data`, `_solr-data`); its two networks were removed by the leg.

**Moved leg** (project `p61-walk-moved`, port 38164), started only after the last site was deleted, with hub main's merged tip as the before-ref: `WALK_PROJECT=p61-walk-moved WALK_PORT=38164 WALK_OUT="$D/existing-site" WALK_PAGES=tests/walk/cuts/join-and-welcome-moved.pages WALK_SEED_AFTER=tests/walk/seed-rules.php WALK_ENABLE_AFTER=group_agreements WALK_PAGES_AFTER_ENABLE=tests/walk/cuts/join-and-welcome-after-module.pages tests/walk/existing.sh eccbd9e2aa9aefc8840e5a4f826fec07293c310b 6a26f298d880b0bae8511694d8498bdc725b0fc1 join-and-welcome`. Status 0 (`moved.status`). First ten lines of `existing-site/summary.txt`:

```
# EXISTING-SITE LEG: PASS
# account 1 before the walk: blocked
# account 1 unblocked for the walk: active
# account 1 after the walk, blocked again: blocked
# local build; installed from eccbd9e, then started on 6a26f29 (join-and-welcome); project p61-walk-moved
# required modules off before the cut's start: none
# required modules off after the cut's start: none
# site-role group roles: 4 read, 0 differ, after the cut's start
# site kind: moved
# administrator role before the cut's start: is_admin 0, 384 permissions stored (sha c75f46fd8935), 0 of the 124 withheld permissions stored, 0 unclassified stored
```

Also `# READBACK rules=module-off` and `# members_only_group: gid=5 visibility=members` (the demo's group, read from the moved site's database; the seed made nothing). The walked group is gid 1. `enable-after.txt` up to the after-module page lines:

```
module group_agreements: off before, on after turning it on (read back)
administrator role after turning on group_agreements: is_admin 0, 384 permissions stored (sha c75f46fd8935), 0 of the 124 withheld permissions stored, 0 unclassified stored
administrator role: unchanged by turning on group_agreements
pages after turning on group_agreements (tests/walk/cuts/join-and-welcome-after-module.pages): exit 0 (after-module/)
```

The three 404 page lines at gid 5 (desktop), and the member's four 403 lines on the moved site after the module is on (no member line existed there at cut 48c8100):

```
sitemanager /group/5/rules (desktop): status 404 -> sitemanager-group_5_rules.png
admin-none /group/5/rules/acceptances (desktop): status 404 -> admin-none-group_5_rules_acceptances.png
first-account /group/5/rules (desktop): status 404 -> first-account-group_5_rules.png
member /group/1/rules/publish (desktop): status 403 -> member-group_1_rules_publish.png
member /group/1/rules/acceptances (desktop): status 403 -> member-group_1_rules_acceptances.png
member /group/1/rules/publish (phone): status 403 -> member-group_1_rules_publish-phone.png
member /group/1/rules/acceptances (phone): status 403 -> member-group_1_rules_acceptances-phone.png
```

The administrator running the group opened `/rules`, `/rules/publish` (with `input[name="name"]`) and `/rules/acceptances` at status 200 with their headings (`Group Rules`, `Publish Group Rules`, `Rules Acceptance`) visible at both widths. No BROKEN LOOK or NOT AS EXPECTED line in `enable-after.txt` or `summary.txt`. Teardown: by label `docker rm -f` removed six containers (`p61-walk-moved-opensocial-1`, `-solr-1`, `-qdrant-1`, `-mariadb-1`, `-gas-sponsor-relayer-1`, `-walk-port-1`) and `docker volume rm` its six volumes (`_mariadb-data`, `_opensocial-files`, `_opensocial-private`, `_qdrant-data`, `_relayer-data`, `_solr-data`); its two networks were removed by the leg.

**Look.** Three pictures opened here as a sanity read (plan 19 owns the compare): the organiser's publish page at 1280 has the heading "Publish Group Rules", the strip with Rules active and the "New rules" card with "Publish rules" and "Cancel"; the organiser's list at 390 has the heading "Rules Acceptance", the strip with Rules active, "Back to rules" as a button and the table; the member's publish visit at 1280 is the site's own "Access denied / You are not authorized to access this page." page. The walk's own look checks ran on all of them and recorded nothing. The 390 pictures of the member's 403 and the other pages were taken and checked by the walk but not each opened here.

No one-time sign-in link, key or `.env` content was printed or written: `! grep -rE 'user/reset/[0-9]+/' test-results/p61` holds. Not touched: every other project on the machine (the DDEV sites `ddev-ln-build-events`, `ddev-ln-meetup-setup`, `ddev-ln-phase63`, `ddev-router`, `ddev-ssh-agent` were running before and after, unchanged).

## Deviations from Plan

**1. [Rule 3 - Blocking] The untracked funds-off driver could not tick the box with Playwright's `check()`**
- **Found during:** Task 1 (first attempt, at the tick step after `accept_unticked`)
- **Issue:** `page.getByLabel('I agree to the group rules').check()` timed out: the box is 368 wide and the label overlays it ("`<label for="edit-agree">` intercepts pointer events"); nothing was recorded in `fundsoff.txt` (the script appends at its end). A probe showed a real click on the label ticks the box, so it is how a person ticks it, not a fault of the page.
- **Fix:** In the untracked driver `test-results/p61/fundsoff-walk.mjs` only, line 121 now clicks `label[for="edit-agree"]`. No expected line, recorded line, input or tracked file changed. Because the first attempt had already published rules, joined the newcomer and made a members-only group, that site was deleted by its project label and the whole task was run once from the start on a new site (the demo uninstall, set-up, readbacks and walk all from scratch), so `fundsoff.txt` holds one clean run.
- **Verification:** the second attempt gives `fundsoff_findings=0`.
- **Commit:** none (no tracked file)

**2. [Plan wording] The precondition grep for the demo module**
- `grep -c 'DEMO_MODULE: neighbors_demo' tests/walk/compose.walk.yaml` prints 0; the file now sets `DEMO_MODULE: ${WALK_DEMO_MODULE:-neighbors_demo}`, so the default demo is `neighbors_demo` as before (the legs ran and read their members-only group from it). Not a change in the walk files made by this cut's plans.

**3. [Instruction followed] The moved leg's before-ref is hub main's merged tip `eccbd9e2aa9aefc8840e5a4f826fec07293c310b`**, as the plan says; the precondition `git show` printed 1 at that ref and 1 at the phase base.

**Total deviations:** 1 Rule 3 (driver click, untracked), 1 wording note, 1 instruction followed. **Impact:** none on the code under test; no recorded line differs from its expected line.

## Findings

None. Every check of both tasks passed; no line is reported as failing.

## Known Stubs

None.

## Threat Flags

None. T-61-42: links passed through the environment only and the final grep for a reset path under `test-results/p61` finds none. T-61-43: one site at a time, every removal filtered by `com.docker.compose.project=<this plan's project>`, no prune; the final verify reads only the four projects of this plan, and the other lanes' sites were left as they were.

## State updates

`state.advance-plan`, `state.update-progress`, `state.record-metric`, `state.record-session` and every other STATE step were skipped (concurrent phases lane rule); STATE.md and state.json were not touched. Stop point: plan 18 complete, plan 19 next. ROADMAP progress updated through `roadmap update-plan-progress` only. REQUIREMENTS.md was left alone (lane rule: this plan's files, its SUMMARY and ROADMAP only).

## Next Phase Readiness

Plan 19 compares the pictures with the drawing (`test-results/p61/shots/` for the funds-off and funds-on frames; the walk folder `test-results/walk/join-and-welcome-6a26f29/fresh-pages/` for the group pages) and rewrites the built note; plan 10 compares the `cut=` lines of `fundsoff.txt` and `signin-on.txt` with its review ref.

## Self-Check: PASSED

- Records exist: `test-results/p61/fundsoff.txt`, `fundsoff-demo.txt`, `fundsoff-readback.txt`, `signin-on.txt`, `fresh-readback.txt`, `wallet-proof-tests.txt`, `freshpages.status`, `moved.status`, the walk folder `test-results/walk/join-and-welcome-6a26f29/` and the twelve pictures in `test-results/p61/shots/` (five funds-off frames plus `signin-on`, each at 1280 and 390).
- No commit was due for either task; `git status --porcelain` is empty; no container, volume or network of `p61-fundsoff`, `p61-walk-fresh`, `p61-walk-freshpages` or `p61-walk-moved` remains.
- The automated verify of Task 1 and of Task 2 were run as written and printed `TASK1-VERIFY-PASS` and `TASK2-VERIFY-PASS`.
