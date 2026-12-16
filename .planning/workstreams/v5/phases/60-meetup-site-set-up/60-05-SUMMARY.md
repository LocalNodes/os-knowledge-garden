---
phase: 60-meetup-site-set-up
plan: 05
subsystem: setup
tags: [drupal, recipes, open-social, swiftmail, permissions, functional-test, launch-gate]

requires:
  - phase: 60-meetup-site-set-up
    provides: group seed module (plan 03), recipe-built test site trait and guards (plan 04), probe table and readings (plan 01), PHPUnit runner (plan 10)
provides:
  - final meetup recipe: five modules and twelve daily email keys from the probe's table
  - MeetupRecipeSiteTest, the fresh-site defaults on a recipe-built site with the daily map guard
  - 23 permissions the meetup modules add, classified as withheld for the administrator role, with a meetup-on leg of the allow-list test
  - two launch-gate rows and their todo files
affects: [60-06 and later (walk cut, image-built sites), the reports step, the export columns step]

plan_head_before: fbb59309ce005edaab83d47c9e8d425831873066
plan_head_after: d39e4a238692eccd9c272889c908fbc2d971b8f9

actuals:
  tokens: 7900
  tasks: 3
  commits: 3

tech-stack:
  added: []
  patterns:
    - "a daily-map guard: every email-destination message template must sit in exactly one of three constants, and the test names an unclassified or undaily id"
    - "a meetup-on leg inside the allow-list install test, between the web3-off and web3-on legs"

key-files:
  created:
    - html/modules/custom/localnodes_platform/tests/src/Functional/MeetupRecipeSiteTest.php
    - .planning/todos/pending/2026-11-28-meetup-member-export-is-on-for-staff-before-its-columns-are-set.md
    - .planning/todos/pending/2026-11-28-stock-report-queue-shows-members-only-group-reports-to-staff.md
  modified:
    - recipes/localnodes_meetup/recipe.yml
    - html/modules/custom/localnodes_platform/src/Account/AdministratorPermissions.php
    - html/modules/custom/localnodes_platform/tests/src/Functional/AdministratorAllowListInstallTest.php
    - .planning/LAUNCH-GATE.md

key-decisions:
  - "The three report_reasons permissions that the Verified role holds are withheld like the rest, as the plan says; the effect on handing out Verified is an open blocker below"
  - "The three unflag report_* permissions go under groups; the member-level select and view permissions of the report_reasons vocabulary go under modules (rules the plan did not cover)"
  - "The launch-gate todo files say what two reads found: no role holds the export or report permissions on a meetup site today"

patterns-established:
  - "Guard tests end with a planted gap shown failing, quoted in the summary"

requirements-completed: [SETUP-01, SETUP-02]

coverage:
  - id: D1
    description: "The meetup recipe installs the four stock modules and localnodes_group_seeds, and sets template_frequencies.<id> to daily for exactly the twelve ids the probe's table marks daily"
    requirement: SETUP-01
    verification:
      - kind: integration
        ref: "MeetupRecipeSiteTest::testModulesReasonsAndConfigFilesArePresent, ::testEveryEmailKindIsDecidedAndTheDailyOnesAreDaily"
        status: pass
    human_judgment: false
  - id: D2
    description: "Every email kind is daily except the mentions and confirmations of the member's own act, which stay immediate; kinds not on the form keep stock's; an unclassified kind fails the test"
    requirement: SETUP-01
    verification:
      - kind: integration
        ref: "MeetupRecipeSiteTest::testEveryEmailKindIsDecidedAndTheDailyOnesAreDaily, ::testMentionsConfirmationsAndHiddenKindsStayImmediate, ::testMemberFormShowsDefaultsAndTheMembersOwnChoiceWins"
        status: pass
    human_judgment: false
  - id: D3
    description: "A member who saved Immediately for a kind on their own form keeps it while the site default reads daily"
    requirement: SETUP-01
    verification:
      - kind: integration
        ref: "MeetupRecipeSiteTest::testMemberFormShowsDefaultsAndTheMembersOwnChoiceWins"
        status: pass
    human_judgment: false
  - id: D4
    description: "Profile email hidden, private-message modules off, add to calendar on with iCal only, account-free sign-up off by default"
    requirement: SETUP-01
    verification:
      - kind: integration
        ref: "MeetupRecipeSiteTest::testProfileMessagesCalendarAndSignUpDefaults"
        status: pass
    human_judgment: false
  - id: D5
    description: "A group made through the group form by an ordinary account gets exactly one welcome authored by that account, who can open its edit page"
    requirement: SETUP-02
    verification:
      - kind: integration
        ref: "MeetupRecipeSiteTest::testGroupMadeThroughTheFormGetsOneWelcome"
        status: pass
    human_judgment: false
  - id: D6
    description: "Every permission the site defines with the meetup modules on is classified for the administrator role; the role holds none of the 23 withheld here"
    requirement: SETUP-01
    verification:
      - kind: integration
        ref: "AdministratorAllowListInstallTest::testFreshInstallAdministratorAllowList (meetup on leg)"
        status: pass
    human_judgment: false
  - id: D7
    description: "The launch gate names the member export open to staff and the stock report queue inside members-only groups, each with a todo file"
    requirement: SETUP-01
    verification:
      - kind: other
        ref: "the plan's Task 3 automated grep line (passes)"
        status: pass
    human_judgment: true
    rationale: "Whether the row text is accurate given that no role holds the permissions today is a judgment for the journey lead (see Issues)"

duration: about 2h (start time not recorded; estimated from the previous plan's last commit)
completed: 2026-11-29
status: complete
---

# Phase 60 Plan 05: Final meetup recipe, its site test, permissions and launch-gate rows Summary

**The meetup recipe now installs five modules and sets twelve daily email keys from the probe's table; a recipe-built site is proved to start with those defaults, a member's own choice beating them, and one welcome per form-made group; 23 new permissions are withheld from the administrator; two launch-gate rows with todo files record what stock opens to staff.**

## Performance

- **Duration:** about 2h (start not recorded)
- **Completed:** 2026-11-29
- **Tasks:** 3
- **Files:** 7 (3 created, 4 modified)

## Accomplishments

- `recipes/localnodes_meetup/recipe.yml`: `localnodes_group_seeds` is the last install entry; `template_frequencies.<id>: daily` for the twelve ids of the probe's Reading 3 table in its order (`create_post_profile`, `create_comment_reply`, `create_comment_post_profile`, `create_like_node_or_post`, `member_added_by_event_organiser`, `create_comment_author_node_post`, `join_to_group`, `request_event_enrollment`, `activity_on_events_im_organizing`, `request_to_join_a_group`, `create_comment_following_node`, `create_content_in_joined_group`). No mention kind, no confirmation kind.
- `MeetupRecipeSiteTest` (6 tests): modules, report reasons and the four config_modify files; the daily map guard; the stays-immediate and off-the-form kinds; the member's form showing each kind at its default and a member's own Immediately choice stored in `user_activity_send` and shown again while the site default stays daily; profile email hidden (and not on another member's information page), message modules off, iCal only, account-free sign-up off; a group made through the form gets one `Say Hello` topic authored by the creator, whose edit page opens (200). Which setting it reads is said in the class comment: `social_swiftmail.settings`, `template_frequencies.<id>`; the email kinds are `EmailActivityDestination::getSendEmailMessageTemplates()`.
- `AdministratorAllowListInstallTest`: a meetup-on leg between web3-off and web3-on (installs the four stock modules and the seed module by the normal installer, then `assertEveryPermissionClassified('meetup on')`, then asserts the 23 are withheld and not held by the administrator).
- Two launch-gate rows and two todo files, as the plan words them.

## Task Commits

1. **Task 1: final meetup recipe and its site test** - `0098c3649` (feat)
2. **Task 2: permissions classified, meetup-on leg** - `80f1aa087` (feat)
3. **Task 3: launch-gate rows and todo files** - `d39e4a238` (docs)

## Permissions classified (all on `WITHHELD`, none on `ALLOWED`)

| Permission | Reason key | Basis |
|---|---|---|
| administer social_content_report settings | modules | plan rule: a module's own settings |
| create terms in report_reasons | modules | plan rule: the vocabulary's administration |
| delete term revisions in report_reasons | modules | same |
| delete terms in report_reasons | modules | same |
| edit terms in report_reasons | modules | same |
| reorder terms in report_reasons | modules | same |
| reset report_reasons | modules | same |
| revert term revisions in report_reasons | modules | same |
| view term revisions in report_reasons | modules | same |
| select terms in report_reasons | modules | **not covered by the plan's rules**: member-level pick of a reason; closest reason is the module's own vocabulary |
| select unpublished terms in report_reasons | modules | same call |
| view term names in report_reasons | modules | same call |
| view terms in report_reasons | modules | same call |
| view unpublished term names in report_reasons | modules | same call |
| view unpublished terms in report_reasons | modules | same call |
| view vocabulary name of report_reasons | modules | same call |
| administer social_user_export | sign_in | plan rule: exporting members |
| manage all enrollments | lists | plan rule: managing sign-ups across all events |
| view inappropriate reports | groups | plan rule |
| close inappropriate reports | groups | plan rule |
| unflag report_comment | groups | **not covered by the plan's rules**: undoing a report flag; closest is the report handling the plan sends to groups |
| unflag report_node | groups | same call |
| unflag report_post | groups | same call |

`flag report_comment`, `flag report_node` and `flag report_post` were already on the site manager's list and are allowed, not counted. `REASONS`, the site manager's list and every role's grants are unchanged. The first run of the meetup leg listed exactly these 23 as unclassified (before the edit); after it the class passes.

## Daily-guard failures shown (planted gaps, restored; `git status` clean)

- Test copy with `join_to_group` removed from all three constants: `Every email kind is in DAILY, STAYS_IMMEDIATE or NOT_ON_FORM (an unclassified kind is named here). Failed asserting that two arrays are identical.` with `+    0 => 'join_to_group'`. (Tests: 1, Failures: 1)
- Recipe copy with `template_frequencies.join_to_group: daily` dropped: `Every DAILY email kind reads daily in social_swiftmail.settings (the id is named here).` with `+    0 => 'join_to_group reads NULL'`. (Tests: 1, Failures: 1)

## RED and GREEN (Task 1)

Run before the recipe edit (`MeetupRecipeSiteTest`, 6 tests, 4 failures): the seed module is not on (`localnodes_group_seeds is on after the meetup recipe`), the daily keys read NULL for 11 ids, the form-made group holds no topic (`actual size 0 matches expected size 1`). The fourth failure (three community-update selects `localnodes_newsletter`, `event_enrollees`, `flexible_group_bulk_mailing` read as unclassified on the form) was a test bug, not planned behavior: those are not message templates; I added `COMMUNITY_UPDATES` and an assertion that none is a template. After the recipe edit: `OK (6 tests, 113 assertions)`. RED and GREEN went into one commit, as the plan's single commit line says (not the separate-commit cycle of `tdd.md`; the plan is `type: execute`).

## Verify results (honest)

- Task 1 verify line (`install-resume.test.sh` then the five classes): `install-resume` printed `passed 321, failed 0`; the runner printed `OK (14 tests, 265 assertions)` and **exited 1**, so the line's `rc -eq 0` part **fails as written**.
- Task 2 verify line: `OK (5 tests, 175 assertions)`, **exited 1**: fails as written on `rc`.
- Task 3 verify line: passes. Acceptance greps: Task 1: 1 / 12 / 0 / 6; Task 2: 1 / 1 / 1.
- Plan-level run on the final tree (`d39e4a238`, before this summary), `MeetupRecipeSiteTest|PressureOffTest|FundsOffSiteTest|RecipeFilesTest|StaysOffTest|AdministratorAllowListInstallTest`: `OK (19 tests, 440 assertions)`, exit 1.
- Kernel `AdministratorAllowListTest` (with `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`, as the environment notes say): `OK (7 tests, 271 assertions)`, exit 0.
- `PressureOffTest` passed with the final recipe; `system_menu_block:account` stays on its allow-list (no new block appeared from the five modules).
- phpcs (Drupal, DrupalPractice) on the new test: one error left, `Do not disable strict config schema checking`, the same line every sibling Functional test carries (Open Social's shipped config needs it).

## The Functional runner's exit code (orchestrator note)

- **Where the `explode()` deprecation is:** `html/profiles/contrib/social/modules/social_features/social_swiftmail/src/Service/SocialSwiftmailHelper.php` line 51, `array_filter(explode(PHP_EOL, $disabled_greeting_keys))`, where `$disabled_greeting_keys = $settings->get('disabled_user_greeting_keys')` is NULL on a first install. It is called from `social_swiftmail_install()` (`social_swiftmail.install` line 69) during `site:install`, so every Functional test that installs the social profile raises it once. Found with a throwaway test that hooked the error handler (deleted, not committed). It is Open Social contrib: I did not edit it; the journey lead can patch it the repo's way (`patches/` plus `patches/issues/<name>.md`; a cast `(string)` before `explode` is the fix our own `localnodes_platform.install` line 824 already uses).
- **A patch there will not turn the runner green on its own.** The bridge's default is `max[total]=0` across every group but legacy. With core's ignore list, the contrib list and an explode pattern all ignored (run by `docker exec` with the combined ignore file, the runner left as it is), one short Functional test still printed `OK` and **exited 1** on 721 `self` notices: 605x `ModuleHandler::getName()`, 100x `getBaseThemes()`, `FileSystem::saveData()` integer argument, `ConfigFormBase::__construct()` null, the `entity_target_id` view-argument update (about ten views), deprecated modules `ckeditor` and `ckeditor5_premium_features_fullscreen`, and the `system.css_js_query_string` state. The web branch of `scripts/run-phpunit.sh` also never reads the `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS` opt-in (it `exec`s before it), so Group's `group.membership_loader` notice (144 indirect) counts too. For a green gate the journey lead needs either an ignore list that covers these for Functional runs or a gate that reads `OK (...)` instead of the exit code.

## Decisions Made

- Followed the plan's classification rules; the two calls it did not cover are in the table above.
- The todo files state that no role holds the export or report permissions on a meetup site today (read twice), instead of repeating the plan's row wording as if a role held them.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 1 - Bug, in the test] Community-update selects counted as unclassified email kinds**
- **Found during:** Task 1, first run
- **Issue:** the member form also carries `localnodes_newsletter`, `event_enrollees`, `flexible_group_bulk_mailing` in its email section; they are not message templates.
- **Fix:** `COMMUNITY_UPDATES` constant and an assertion that none is a message template.
- **Files modified:** `MeetupRecipeSiteTest.php`
- **Committed in:** `0098c3649`

**2. [Plan variance] More than the plan's one test method per behavior list**
- Added a check that another member's information page does not show a member's address (T-60-17), and that the member form lists no unclassified kind. Both inside tests that already existed for neighbouring behavior.

**3. [Plan text] Todo files word the staff access as found**
- Plan Task 3 gives the row text; I kept it word for word in `LAUNCH-GATE.md`, but the todo files add what the two reads found (no role holds the permissions today).

**Total deviations:** 1 auto-fixed (Rule 1), 2 variances. **Impact:** none beyond the five planned files plus the two todo files.

## Issues Encountered

- **BLOCKER (needs the journey lead): after the meetup recipe the administrator can no longer hand out the Verified role.** A throwaway read on a recipe-built test site (file deleted afterwards) printed `before recipe: verified mayHandOut=true`; `after recipe: verified mayHandOut=false outside=["select terms in report_reasons","view term names in report_reasons","view terms in report_reasons"]`. `contentmanager` and `sitemanager` stay true. The report module grants those three to Verified; `mayHandOut()` refuses a role holding anything outside `grantable()`. This is not caused by withholding them: they were unclassified before this plan's edit and unclassified is not grantable either. The plan says nothing goes on `ALLOWED`, so I did not move them. Moving the three read/pick permissions to `ALLOWED` (read rights on the report reasons only) would restore it; that is a policy call for the journey lead. No existing test covers hand-out with the meetup modules on (`testAdministratorHandsOutOnlyRolesBelowItsOwn` does not install them). Not added as a failing test.
- **Launch-gate rows versus the reads.** The rows say the stock report queue "shows them" and the export is "open to the staff roles stock gives it". Both reads (probe Reading 1 and a recipe-built test site in this plan) found **no role** holding `administer social_user_export`, `manage all enrollments`, `view inappropriate reports`, `close inappropriate reports` or `administer social_content_report settings`, though stock's install hooks grant them to content manager and site manager (`social_content_report.install`, `social_user_export.install`, `social_event_an_enroll.install`). The probe reads the platform's role protection as the cause (code-read, not run per permission). The rows are as the plan words them; the todo files say it plainly. The journey lead may want the row text to say "when a staff role is given the permission".
- **Redeploy leg missing.** Plan 03 left a redeploy leg to this plan; this plan's tasks have none. The probe's Reading 7 shows an already-applied recipe is skipped, so on an existing site moved to the new image the seed module and the eleven new daily keys do not arrive (only a fresh deploy gets them). `install-resume.test.sh` passes (321) with the final recipe, but it is a stub test. The walk cut's existing-site leg must cover it, or a decision is needed to apply the recipe again.
- Each Functional test takes about 2.5 minutes (a full `social` install each).

## Known Stubs

None.

## Threat Flags

None. The edits add no route, form, schema or network path.

## User Setup Required

None - no external service configuration required.

## Next Phase Readiness

- Recipe, site test, allow-list leg and gate rows are in; the walk cut and the image-built site plans can use the final recipe.
- Open for the journey lead: the Verified hand-out blocker, the redeploy leg, the Functional exit code, and the row wording above.

## Self-Check: PASSED

- All seven files exist; commits `0098c3649`, `80f1aa087`, `d39e4a238` are ancestors of HEAD; `git rev-list --count` from the ledger base is 3.
- Acceptance greps and the Task 3 line pass; `git status` clean apart from the pre-existing untracked `state.json`.

---
*Phase: 60-meetup-site-set-up*
*Completed: 2026-11-29*
