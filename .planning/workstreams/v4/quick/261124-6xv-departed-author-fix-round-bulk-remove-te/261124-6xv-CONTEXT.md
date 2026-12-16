# 261124-6xv: departed-author fix round, context and decisions

Lead: the departed-author lane worker (Orca task task_4c8fb70388ec). No person is in this chat;
`.planning/config.json` is `mode: interactive`, so where GSD would ask, the lead decides and records it here.

## Owner's rulings this relies on (`.planning/RULINGS-REGISTER.md`)

- **G4** (11-12): he asked whether a person who left could simply lose edit and delete but keep read access, since the pages seem to be their IP. A person who left keeps **reading** the pages they wrote (with replies), and loses edit, delete, comment, reactions and notices.
- **G5** (11-12): he agreed to both. Pages a leaver only commented on stay closed to them; an organizer removing someone for safety can close their reading too (off by default).
- **Conflict row "A leaver's own pages"**: G4 (owner) vs main's test `HousePrivateContentAccessTest.php:231-244` (code, not a ruling). A lead's rule or code never outranks the owner, so G4 stands and the test must assert G4. Branch commit `b0964ef4` already rewrote that test; nothing further to rule.
- **H3**: no open HIGH; anything below HIGH becomes a todo; one fix round; tests still gate.
- **H30**: cite what was ruled; a shortfall against an approved design is a finding.

## State at start (branch `departed-author`, rebased cleanly onto local main `52ea0d90`)

- HEAD~1: squash of `feat/departed-author-reading` onto main. HEAD: WIP fix round (to be squashed into a clean commit at the end).
- Kernel runner: `scripts/run-phpunit.sh` with env
  `DDEV_NETWORK=ddev-ln-departed-author_default DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.5-ln-departed-author-built PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`,
  wrapped in `timeout -k 10s <secs>`. DDEV project `ln-departed-author` is started. Other lanes share the machine: run only affected classes.

## Problems found (lead's run, 2026-11-24)

1. `DepartedAuthorDepartureFormsTest::testActualBulkDeleteActionRecordsEachRemoval`: Error
   `Typed property ViewsBulkOperationsActionBase::$view must not be accessed before initialization`
   at `views_bulk_operations/src/Plugin/Action/EntityDeleteAction.php:96`, called from
   `social_group/src/Plugin/Action/GroupContentEntityDeleteAction.php:24`. The test calls a VBO action's
   `execute()` without the view context VBO always sets. This is a test-setup defect, not product code.
2. `NoticeSendAccessTest::testNeverMemberCannotReceiveAPreparedNoticeAfterPrivacyChanges` (all 3 data sets)
   fails at line 180: `$this->assertTrue($page->access('view', $member))`. The member is a current member
   of house A; the page sits in houses A and B; both houses then switch to members-only and the page to
   group visibility. NoticeSendAccessTest and its fixtures are byte-identical to main.
   Bisect so far (logs in `logs/`):
   - main's module code, overlay checkout (branch-added files, including the auto-discovered
     `LocalnodesPlatformServiceProvider.php`, still on disk): 29/29 pass (`logs/02-…`).
   - HEAD~1 (feature squash) module code, no-overlay restore: same 3 failures (`logs/03-…`).
   - So the regression is in the feature squash, and in a file the branch MODIFIES rather than adds:
     `localnodes_platform.module`, `localnodes_platform.services.yml`, `src/Mail/GroupNoticeCleanup.php`,
     `src/QueryAccess/PrivateHouseQuerySubscriber.php` (or the libraries/routing yml, unlikely).
   Next: swap those files to main one at a time (git restore --source=main --no-overlay on that one path,
   rerun `--filter NoticeSendAccessTest`, restore from HEAD), then read the culprit diff and find the
   root cause. No cause is assumed here. Treated as HIGH: a current member losing a page they may read.

## Decisions

- D1: Problem 1 is fixed in the test by giving the REAL bulk action the context VBO's processor gives it
  (read `EntityDeleteAction.php:96` and how VBO prepares an action before execute()). Do not replace it with
  a direct relationship delete; that would drop what the test claims to prove. Do not patch contrib. Reason: VBO always initialises `$view` before
  `execute()`; the test bypassed that.
- D2: Problem 2 is fixed in our product code at its root cause, and must not weaken any departed-author guard.
  NoticeSendAccessTest must pass unchanged (it is main's test).
- D3: Card tests must be shown RED on main's module code and GREEN here. Method: no-overlay restore of every
  non-test path of the module from main, keeping the branch's tests:
  `NT=$(cd html/modules/custom/localnodes_platform && ls -d * | grep -v '^tests$' | sed 's|^|html/modules/custom/localnodes_platform/|'); git restore --source=main --staged --worktree --no-overlay -- $NT`
  run, then `git restore --source=HEAD --staged --worktree --no-overlay -- $NT` and confirm `git status --short`
  and `git diff HEAD --stat` are clean for the module. Record literal result lines, and for each red test
  say whether it is red by assertion or by a missing class/service.
- D3b: Each claimed fix-round fix needs its own red/green: the bulk-remove MEDIUM (predelete records a
  removal on the real bulk action path; red against HEAD~1's predelete hook), and the LOWs (created-before-
  departure, blocked/active author, early return + memo). Red = restore that piece from HEAD~1, run, restore.
- D4: Mutation checks (one at a time, revert after each): remove the owner check, the created-before-departure
  check, and the read_closed (safety close) check in `DepartedAuthorAccess`; each must turn a test red.
- D5: STATE.md is NOT updated by this quick task (lane rule: the chief reconciles STATE at merge). Step 7 of the
  quick workflow is skipped on purpose.
- D6: Final history: squash the WIP and fixes into one clean fix-round commit on top of the feature commit. No push.
- D7: Anything below HIGH found along the way goes to `.planning/todos/` as a todo file, not fixed now.
- D8: If the root cause is a per-request memo or static cache, fix it in product code with invalidation
  (notices run in cron and queue workers, where one "request" spans many items), plus a test. Never by a
  cache reset added to a test.
- D9: Evidence logs are kept in `logs/` in this task directory, not only in a session scratchpad.
- D10: Never commit `.planning/workstreams/v4/.verification-ledger.json` (a probe artifact) or STATE.md.

## Lead's decisions after execution (2026-11-24)

- D11: Rebased onto main `c54bbce4`. One conflict in `localnodes_platform.services.yml`: main's export route
  subscriber and the branch's departure services are separate entries, so both were kept.
- D12: History squashed to: feature commit, one fix-round commit (WIP plus the executor's four code commits;
  the resulting tree was checked identical to the pre-squash tree), the todos commit, and this docs commit.
  Executor SHAs quoted in SUMMARY and logs (`801ac178`, `ecb96c0b`, `7b3c9357`, `091e4535`, `e1c909f6`, base
  `177d7bcb`/`a06e24be`) are pre-rebase; their content is in `00c724bf` and `c7a7f433` (pre-review ids).
- D13: `testNonMemberSiteStaffReadNoneOfIt` is red on main only at its precondition. Kept as is: its denial is
  main's own rule, and editing it to force red would test nothing new. Reported, not hidden.
- D14: The walk was done with curl and one-time login links against `ln-departed-author` (the browser MCP
  server is down). Scripts and result are in `walk/`. The first close submit hit the page's search form;
  the script was fixed and the close was redone through the real form (noted at the top of the result).
- D15: STATE.md is not updated (lane rule; the chief reconciles at merge), so quick workflow Step 7 is skipped.
- D16: Reviews (chief's 11-24 messages): Codex is run directly by the lead, read-only; one direct agy try
  inside the worktree, with no skip flag; if it is refused, the chief runs it. One merged list, one fix round.
