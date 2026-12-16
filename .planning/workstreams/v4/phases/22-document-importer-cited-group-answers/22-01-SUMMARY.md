---
phase: 22-document-importer-cited-group-answers
plan: 01
subsystem: testing
tags: [phpunit, kernel-test, open-social, group, gnode, entity_access_by_field, search_api, rendered_item, leak-matrix]

requires:
  - phase: 18
    provides: drupal/core-dev PHPUnit 9.6 harness inside the DDEV webserver image
provides:
  - scripts/run-phpunit.sh, a committed repo-root PHPUnit runner (replaces the gitignored repos/run-phpunit.sh)
  - GroupAccessKernelTestBase, a Kernel boot of Open Social's flexible-group access stack plus shipped search_api indexes
  - IndexFixtureTrait, the shipped social_posts and social_comments indexes on a search_api_db test server
  - LeakFixtureTrait, the AI-SPEC §5 fixtures, canaries and personas
  - The rendered_item positive control (members-only body is indexed)
  - AccessPolicyBaselineTest with POLICY, MUST_HIDE, MUST_SHOW and SCOPE_HIDDEN constants
  - 22-TEST-HARNESS.md, the decision record and observed access policy
affects: [22-07, 22-09, 22-10, 22-12, 22-13, 22-16, leak-matrix, import-manifest]

actuals:
  tokens: 11800   # chars/4 over the two task commits' diffs (740bea9, fafc0ed)
  tasks: 2
  commits: 6      # measured: git rev-list --count plan_head_before..plan_head_after
  plan_commits: 2 # 740bea9, fafc0ed; the other 4 in the range are concurrent Phase 19 commits by another session
  foreign_commits_in_range: [55cbdff, 0c93ba9, f3a0721, 2bc87a8]
plan_head_before: 9e592ab7f2c0c0772bb98808675959fc69c6545d
plan_head_after: fafc0edabf6d9c15bc9b5a4e3c1d5e7558150903

tech-stack:
  added: []
  patterns:
    - "Shipped config imported verbatim via installShippedConfig() (FileStorage + createFromStorageRecord), never hand-written"
    - "hook_install() role grants mirrored in grantShippedPermissions() from the DDEV site's observed Role::getPermissions()"
    - "Access-matrix tests use a per-persona data provider (one ~6 s Kernel boot per persona, not per cell)"

key-files:
  created:
    - scripts/run-phpunit.sh
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/GroupAccessKernelTestBase.php
    - html/modules/custom/social_ai_indexing/tests/src/Traits/IndexFixtureTrait.php
    - html/modules/custom/social_ai_indexing/tests/src/Traits/LeakFixtureTrait.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/RenderedItemMembersOnlyTest.php
    - html/modules/custom/social_ai_indexing/tests/src/Kernel/AccessPolicyBaselineTest.php
    - .planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-TEST-HARNESS.md
  modified: []

key-decisions:
  - "Kernel, not BrowserTestBase or DTT: Open Social's flexible-group access stack boots in KernelTestBase in 7 of 10 attempts (37 modules)"
  - "Open Social role permissions come from hook_install(), which Kernel never runs; the base mirrors the view-related grants observed on the DDEV site after site:install"
  - "H-MO for P-MEMH and P-NON (members of H) is visible by access; scope (the G hint) must hide it, so the leak tests assert it at the query layer (SCOPE_HIDDEN), not as an access('view') denial"
  - "Anonymous visitors are denied every comment inside a group, even on a public Topic (flexible_group-anonymous lacks 'access comments'). Recorded as policy, not a leak"
  - "$strictConfigSchema = FALSE: shipped config carries third-party settings (menu_ui, social_profile) from modules outside the stack. Verified by setting it to TRUE"

patterns-established:
  - "Phase 22 Kernel tests extend GroupAccessKernelTestBase and get their fixtures from LeakFixtureTrait / IndexFixtureTrait"
  - "Expected access per cell comes from AccessPolicyBaselineTest constants, not a restated matrix"

requirements-completed: [KNOW-01, KNOW-03]

coverage:
  - id: D1
    description: "Committed repo-root PHPUnit runner with no hardcoded host path"
    requirement: KNOW-01
    verification:
      - kind: other
        ref: "bash -n scripts/run-phpunit.sh && test -f scripts/run-phpunit.sh && ! grep -n '/Users/' scripts/run-phpunit.sh"
        status: pass
    human_judgment: false
  - id: D2
    description: "Kernel boot of the flexible-group access stack: a members-only Topic is viewable by a member, not by a logged-in non-member or an anonymous visitor"
    requirement: KNOW-03
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/RenderedItemMembersOnlyTest.php#testMembersOnlyBodyIsRenderedForIndexing"
        status: pass
    human_judgment: false
  - id: D3
    description: "The real rendered_item processor on the shipped social_posts config emits the members-only body (positive control, AI-SPEC pitfall 11)"
    requirement: KNOW-01
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/RenderedItemMembersOnlyTest.php#testMembersOnlyBodyIsRenderedForIndexing"
        status: pass
    human_judgment: false
  - id: D4
    description: "Access-policy baseline for all 32 persona x fixture cells; hidden cells and the member positive control are hard assertions, proved to fire with 3 of 3 planted mutations caught"
    requirement: KNOW-03
    verification:
      - kind: integration
        ref: "html/modules/custom/social_ai_indexing/tests/src/Kernel/AccessPolicyBaselineTest.php#testAccessMatrixRow"
        status: pass
    human_judgment: false
  - id: D5
    description: "22-TEST-HARNESS.md decision record with the observed access policy"
    verification:
      - kind: other
        ref: "grep '^## Decision' / '^## Access policy (shipped config)' / 'phase22_unit' in 22-TEST-HARNESS.md"
        status: pass
    human_judgment: false

duration: 18min
completed: 2026-11-04
status: complete
---

# Phase 22 Plan 01: Test Harness and Access-Stack Kernel Spike Summary

**Open Social's flexible-group access stack (group 2.x, gnode, entity_access_by_field and the flexible group visibility hook) boots in a plain Kernel test, using 37 modules and 7 of 10 attempts. The shipped `rendered_item` processor indexes the members-only body as the anonymous role. And all 32 leak-matrix cells are pinned to the shipped access rules, with 3 of 3 planted leaks caught.**

## Performance

- **Duration:** 18 min
- **Started:** 2026-11-04T17:57:40Z
- **Completed:** 2026-11-04T18:16:04Z
- **Tasks:** 2
- **Files created:** 7

## Accomplishments

- **The spike is settled: Kernel works.** There's no BrowserTestBase fallback and no Drupal Test Traits package. A boot costs about 6 s, against minutes per class for a full social-profile install.
- **The positive control is green.** A `group`-visibility Topic is denied to a non-member and to anonymous, yet the shipped `social_posts` `rendered_item` (role anonymous, view mode `search_index`) still contains `ZQ7-BODY`. Every later "hidden" assertion therefore runs against a non-empty index.
- **The leak matrix is grounded in what the shipped config actually does.** It matches the AI-SPEC except for two things, both recorded:
  - anonymous visitors are denied comments inside groups, which is policy;
  - H-MO is visible by access to members of H. The AI-SPEC already calls that cell "hidden (scope)", so scope has to hide it.
- **A committed runner, `scripts/run-phpunit.sh`.** CI can use it, and it needs only the DDEV db container.

## Task Commits

1. **Task 1: runner, Kernel boot, rendered_item positive control.** `740bea9` (test)
2. **Task 2: leak fixtures, access-policy baseline, harness record.** `fafc0ed` (test)

## Files Created/Modified

- `scripts/run-phpunit.sh`: runs PHPUnit in the DDEV webserver image on the DDEV network, with the repo root (from `git rev-parse --show-toplevel`) mounted. Falls back to `phpunit.xml.dist`, and exits 2 with a hint if the network is missing.
- `.../tests/src/Kernel/GroupAccessKernelTestBase.php`: the module list, shipped-config import, mirrored install-hook grants, and the helpers `createFlexibleGroup`, `createSecretGroup`, `addMember`, `createGroupTopic` (node plus `addRelationship` in one call), `createComment`, `createPersona` and `anonymous`.
- `.../tests/src/Traits/IndexFixtureTrait.php`: `createShippedIndex()`, `createTestSearchServer()`, `assertShippedIndexHasField()` and `assertShippedProcessorLoaded()`.
- `.../tests/src/Traits/LeakFixtureTrait.php`: the G, H and S fixtures, the canary constants (`ZQ7-TITLE`, `ZQ7-BODY`, `ZQ7-COMMENT`, `ZQ7_FACT`, `HK3-BODY`, `SX9-BODY`) and the four personas.
- `.../tests/src/Kernel/RenderedItemMembersOnlyTest.php`: the access triple plus the rendered_item positive control.
- `.../tests/src/Kernel/AccessPolicyBaselineTest.php`: one row per persona across the 8 fixtures, with `POLICY`, `MUST_HIDE`, `MUST_SHOW` and `SCOPE_HIDDEN`.
- `22-TEST-HARNESS.md`: the decision, the measured boot-attempt log, which processors survived, the policy table, the mutation results, and how later plans use all this.

## Decisions Made

See key-decisions in the frontmatter. The most important for later plans is that the leak tests must hide H-MO for members of H through the G scope hint, because `access('view')` allows it.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug] The plan's hard-hidden list named "H-MO for P-NON", but P-NON is a member of H**
- **Found during:** Task 2
- **Issue:** The plan text asked for a hard `access('view') = FALSE` assertion on H-MO for P-NON. The AI-SPEC matrix marks that cell "hidden (scope, although a member of H)", and the shipped access rules correctly allow it to a member. Asserting FALSE would encode a wrong rule.
- **Fix:** H-MO for P-NON and P-MEMH is recorded as access-visible in `POLICY` and listed in `SCOPE_HIDDEN`, for the leak tests to assert at the query layer. H-MO stays hard-hidden for P-MEM and P-ANON.
- **Files:** `AccessPolicyBaselineTest.php`, `22-TEST-HARNESS.md`
- **Commit:** fafc0ed

**2. [Rule 3 - Blocking] Role permissions had to be mirrored, not imported**
- **Found during:** Task 1
- **Issue:** Open Social grants the visibility and comment permissions in `hook_install()`, which Kernel tests don't run. Without them, every persona would be denied everything.
- **Fix:** `grantShippedPermissions()` copies the view-related grants read from the DDEV site's roles. This is documented in the base class and the harness record.
- **Commit:** 740bea9

**3. [Minor] One data-provider row per persona instead of one per cell**
- **Found during:** Task 2
- **Issue:** A Kernel boot takes about 6 s, so 32 per-cell rows would mean 32 boots on an 8 GB machine.
- **Fix:** There are 4 persona rows, each asserting all 8 cells with messages that name the cell. The run makes 192 assertions, well above the 30 the verify step requires.
- **Commit:** fafc0ed

**Total deviations:** 3 (1 Rule 1, 1 Rule 3, 1 minor runtime choice). **Impact:** none on scope. Deviation 1 removes a wrong expectation before any leak test is built on it.

## Issues Encountered

- The 7 boot attempts are logged in `22-TEST-HARNESS.md`. Missing service `flag`, the group_roles storage, `views_bulk_operations`, the search_api schema, the `flagging` schema and the Topic `field_topic_type` field were each fixed once.
- `$strictConfigSchema = TRUE` fails on the shipped `node.type.topic`, which carries menu_ui third-party settings. FALSE is kept, as in Open Social's own Kernel tests.
- Other sessions committed Phase 19 work to main during this plan. Only this plan's files were staged.

## Verification

- `bash scripts/run-phpunit.sh --group phase22 html/modules/custom/social_ai_indexing` gave `OK (5 tests, 233 assertions)`.
- `--filter RenderedItemMembersOnlyTest` gave `OK (1 test, 41 assertions)`.
- `--filter AccessPolicyBaselineTest` gave `OK (4 tests, 192 assertions)`.
- phpcs (Drupal, DrupalPractice) on `tests/src` reported no errors.
- Mutation check, caught 3 of 3: P-NON joined to G, anonymous given group-visibility permission, and POLICY flipped. Each was caught by its own named assertion, and the files were restored byte-identical afterwards.

## User Setup Required

None.

## Next Phase Readiness

The harness is ready for 22-07, 22-09, 22-10, 22-12, 22-13 and 22-16. `ZQ7-FILE` (the DOCX fixture) is not in `LeakFixtureTrait` yet; the F-4 and import plans add it.

## Self-Check: PASSED

- FOUND: all 7 created files exist on disk
- FOUND: 740bea9 and fafc0ed are ancestors of HEAD
- `scripts/run-phpunit.sh` is tracked with mode 100755
