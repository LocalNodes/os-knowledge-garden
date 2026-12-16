---
phase: 60-meetup-site-set-up
verified: 2026-11-29T15:00:00Z
status: passed
score: 11/11 must-haves verified
covered_files:
  - ".github/workflows/provision-instance.yml"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-01-PLAN.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-01-SUMMARY.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-02-PLAN.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-02-SUMMARY.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-03-PLAN.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-03-SUMMARY.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-04-PLAN.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-04-SUMMARY.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-05-PLAN.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-05-SUMMARY.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-06-PLAN.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-06-SUMMARY.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-07-PLAN.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-07-SUMMARY.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-08-PLAN.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-08-SUMMARY.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-09-PLAN.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-09-SUMMARY.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-10-PLAN.md"
  - ".planning/workstreams/v5/phases/60-meetup-site-set-up/60-10-SUMMARY.md"
  - "docker/Dockerfile"
  - "docker/entrypoint.sh"
  - "html/modules/custom/localnodes_group_seeds/localnodes_group_seeds.module"
  - "html/modules/custom/localnodes_group_seeds/src/GroupSeeder.php"
  - "html/modules/custom/localnodes_group_seeds/src/Seed/WelcomeSeed.php"
  - "html/modules/custom/localnodes_platform/src/Account/AdministratorPermissions.php"
  - "recipes/localnodes_base/recipe.yml"
  - "recipes/localnodes_meetup/recipe.yml"
  - "recipes/localnodes_practice_fund/recipe.yml"
  - "tests/walk/cuts/meetup-set-up.pages"
covered_digest: "v4:sha256:f6abf97ac303afe72b68cd583a0dab24e86bc5beff737f2deef26b9932ddb5e6"
behavior_unverified: 0
overrides_applied: 0
re_verification:
  previous_status: passed
  previous_score: 11/11
  gaps_closed: []
  gaps_remaining: []
  regressions: []
  resolved_items:
    - "Info: walk page list header comment named the attendee export (commit 8d6cc2895 removed the words)"
deferred:
  - truth: "The attendee export (social_event_enrolments_export) is switched on by the meetup recipe"
    addressed_in: "Phase 63"
    evidence: "ROADMAP Phase 60 criterion 5 and 60-CONTEXT D-24: Phase 63 switches it on together with its access rules (EVENT-06)"
---

# Phase 60: Meetup site set-up Verification Report

**Phase Goal:** An organiser's fresh meetup site comes up right from the recipes, and every group created on it starts with its welcome discussion, with no hand configuration after install.
**Verified:** 2026-11-29 (re-verified after commit `8d6cc2895`)
**Status:** passed
**Re-verification:** Yes. The only change since the first report (`9caedcd0b`) is one header comment in `tests/walk/cuts/meetup-set-up.pages`.
**Code verified at:** HEAD `8d6cc2895` (first report was on `5b6887250`; between `9caedcd0b` and `8d6cc2895` the only non-planning change is the comment line below). Recipe, entrypoint, seed module and tests (code equals review ref `0946b651d` for the recipe, entrypoint, seed module and tests; plan 09's `e6cffba3f` adds only the provisioning workflow and its test).

**Re-check after `8d6cc2895`:** `git diff 9caedcd0b HEAD -- . ':!.planning'` shows one file, `tests/walk/cuts/meetup-set-up.pages`, one line: the header comment no longer says "the member export". The `.planning` tree is unchanged since `9caedcd0b`. I re-read the whole walk page file: the five page lines (group stream as member and organiser, events tab, about page, search for "Hello") and their `expect open` lines are byte for byte as before, and no line names an export. All eleven truths rest on files this commit did not touch, so the earlier evidence stands. I re-ran the three bash tests on this HEAD: `install-resume` passed 321 failed 0, `provision-workflow` passed 503 failed 0, `funds-on-workflow` 127 passed 0 failed. The diff since the phase base `7ed4eafb3` over the money modules, `localnodes_web3`, `docker-compose.yaml`, `funds-on.yml`, `patches`, `composer.json`, `composer.lock` and `config` is still empty.

## How each item was checked

I did not take the SUMMARY files as evidence. I read the code, and I re-ran the two bash tests that need no running site. Items that need a running site rest on the runs recorded in 60-06, 60-07, 60-08 (fix round) and 60-10, and I say so in each row. I started no Docker site.

Run by me in this verification:
- `bash scripts/ops/tests/install-resume.test.sh`: `passed 321, failed 0`.
- `bash scripts/ops/tests/provision-workflow.test.sh`: `passed: 503  failed: 0`.
- `bash scripts/ops/tests/funds-on-workflow.test.sh`: `127 passed, 0 failed` (shared bash still a byte copy).
- `git diff --name-only 7ed4eafb3..HEAD` over the five money modules, `localnodes_web3`, `docker-compose.yaml` and `funds-on.yml`: nothing. The money boundary (D-12) holds.

Rest on recorded runs (not re-run here): every PHPUnit class (Unit, Kernel, Functional), the fresh walk, the existing-site leg, the funds-off site and the probe.

## Goal Achievement: Observable Truths

| # | Truth (ROADMAP success criterion) | Status | Evidence |
|---|---|---|---|
| 1 | A fresh site gets a working meetup site from the base and meetup recipes, nothing configured by hand | VERIFIED (code read; install on recorded runs) | `recipes/localnodes_base` installs `localnodes_platform`; `recipes/localnodes_meetup` requires base and installs the modules plus config actions. `docker/entrypoint.sh` `apply_recipe` reads the recipe's install list, runs an ordinary `drush en`, reads the module list back (stops on any module off), runs `drush recipe`, then marks the step; a restart skips it. Called after `drush en localnodes_platform` in the fresh-install block, before demo loading. `COPY recipes/` is in the Dockerfile. The mechanism is the one the probe (60-PROBE, `PROBE: CONFIRMED`) proved on a running site; a recipe-only path was shown not to work, so the helper is needed. Recorded run: fresh walk on `0946b65`, exit 0, read-back `groups=all web3=1 sepolia=1 steps=both search=yes`, `meetup_modules_on=4`. install-resume 321 checks pass (run by me). |
| 2 | A member of any group created on the site finds a welcome discussion the organiser never added | VERIFIED (code read; Kernel and walk on recorded runs) | `localnodes_group_seeds_group_insert()` calls `GroupSeeder::seedGroup()` on every new group, so the create form, demo loading and code are all covered. `WelcomeSeed` makes one published `topic` ("Say Hello", plain body) owned by the group's owner (uid 0 for account 1 or anonymous), puts it in the group, visibility follows the group's rule and closes to `group` when in doubt. One-per-group: a done record, plus a pending-uuid note so a crash between save and relationship is repaired, not doubled. A deleted welcome is not made again (done record stays). A failed seed is logged by id only and never reaches the group save. The seed list is a tagged-service list (D-09). Recorded: `WelcomeSeedTest` `OK (13 tests, 438 assertions)`; fresh walk: 14 groups, 14 topics "Say Hello"; the walk member's search for "Hello" finds it; `MeetupRecipeSiteTest::testGroupMadeThroughTheFormGetsOneWelcome` creates a group through the form and finds exactly one welcome by its creator. The organiser's own draft is unchanged (D-17); the two organiser entrypoint calls carry `LOCALNODES_DEFER_INDEXING=1`. |
| 3 | The practice-fund recipe uses the existing practice switch; new demo sites default to practice funds, sign-up sites keep their choice; a site with it off offers no funds | VERIFIED | `recipes/localnodes_practice_fund` installs `localnodes_web3` only. `apply_recipe localnodes_practice_fund` sits in the existing `WEB3_ENABLED=true` branch; a restart after the step still names `drush en localnodes_web3` as before; the redeploy branch is untouched; failure reasons are the known ones. No file in a money module, `docker-compose.yaml` or `funds-on.yml` changed. U14: the `web3` input is `auto` (default), `off` or `practice`; `Validate inputs` resolves it once (no `provision_id` = practice, sign-up run = off; `off`/`practice` as given; anything else refused before any host call) and writes `steps.validate.outputs.web3`; `Configure environment variables` reads only that. I ran the workflow test: 503 pass (eight run-kind by input cases check the resolved value and what Configure writes, with no change to the shared key/token bash, which `funds-on-workflow.test.sh` checks byte for byte). Recorded: Codex twice on `e6cffba3f`, no HIGH. Funds off on a running image site: `money_on=0 meetup=set practice=unset`, six page scans as member and organiser, `fund_findings=0` (60-07; and again on `0946b65`); `FundsOffSiteTest` `OK (1 test, 52 assertions)`. |
| 4 | Streaks, random rewards, fear-of-missing-out prompts and leaderboards start off; a member meets none | VERIFIED | The recipe adds none. `PressureOffTest` (recorded `OK (1 test, 49 assertions)`) checks on a recipe-built site: no listed pressure module on, every placed block on an allow-list taken from the probe's reading of the running site, no placed views block sorted by a count or activity field, no pressure phrase on the home page, group, event or profile as member and organiser. Its guards were shown to fire inside the test itself (a planted streak topic, a planted block, a planted count sort, a planted module). `StaysOffTest::testRecipesNeverInstallThem` and `RecipeFilesTest` stop a recipe from naming a stays-off or money module; the scan fires on a planted entry (read in the test). Running site: the journey lead looked at screenshots of home, group, event and profile at two widths on the funds-off image site and approved (60-07). A person's own look is owed at the owner's weekly look, and I do not count it as blocking. |
| 5 | The recipes switch on `social_event_an_enroll`, `social_event_max_enroll`, `social_content_report`; export waits for Phase 63; Add to calendar stays on; private messages stay off | VERIFIED | `recipes/localnodes_meetup/recipe.yml` install list is exactly `social_event_an_enroll`, `social_event_max_enroll`, `social_content_report`, `localnodes_group_seeds`. No export module is named anywhere in recipes, docker or scripts (grep). `MeetupRecipeSiteTest` (recorded `OK (7 tests, 129 assertions)`) asserts the four are on, report reasons Abuse/Spam/Other and the four `config_modify` files applied, both export modules off and not in `core.extension`, no export action on `/admin/people` as account 1 (shown to fire by two plants, 60-08), iCal-only Add to calendar on, account-free sign-up off by default, and the three message modules off. Running site: fresh walk read-back `export_modules_on=0 export_action=0 meetup_modules_on=4`; `/admin/people` shows five actions, none an export. `AdministratorPermissions` classifies the new report, term and enrolment permissions as withheld (no role is given them); `AdministratorAllowListInstallTest` `OK (5 tests, 168 assertions)`; the administrator role is unchanged on a moved site (362 permissions, 0 withheld stored). The export removal is the D-24 decision and matches the roadmap text, so it is deferred, not a gap. |
| 6 | Email defaults are Daily rather than Immediately per kind; members' own choices stay theirs; profile email stays off | VERIFIED | The meetup recipe's `social_swiftmail.settings` action sets twelve `template_frequencies.<id>` keys to `daily` (one dotted key each, so no sibling is dropped). `MeetupRecipeSiteTest` classifies every email-capable message template into DAILY, STAYS_IMMEDIATE (mentions; confirmations of the member's own act) or NOT_ON_FORM and fails on any unclassified kind, reads the member's own form showing each default, saves a member choice of Immediately and reads it stored in `user_activity_send` while the site default stays daily. Profile email: `social_profile_show_email` read false on the recipe site and another member's page does not show an address; `ProfileEmailPrivacyTest` `OK (4 tests, 41 assertions)` (recorded). The base recipe leaves `localnodes_platform` config where it is (D-04). |
| 7 | Search works with Solr available | VERIFIED (recorded run) | The base wires Solr and the recipes add no database fallback. Fresh walk after `search-api:index`: `search=yes`; the walk member's `/search/content/Hello` answered 200 and showed "Say Hello". Embedding service unreachable on the walk site produced a warning only, Solr results still returned. |
| 8 | A redeploy (existing site) applies no recipe and the site comes up (D-03) | VERIFIED (recorded run) | `apply_recipe` is only called in the fresh-install block. Existing-site leg from the phase base to `0946b65`: `EXISTING-SITE LEG: PASS`, `new_on=0`, recipe step marker unset, 0 BROKEN LOOK, administrator role unchanged. Probe reading 7 and install-resume checks show a resumed install skips a finished step. |
| 9 | Config comes by fresh install only: no update hook, no `config:set`, no `config/sync` export added | VERIFIED | `git diff 7ed4eafb3..HEAD` over `patches`, `composer.json`, `composer.lock` and `config` is empty; the entrypoint diff has no `config:set`, config import or deploy (install-resume check "required modules: no config:set, no config import, no deploy in the entrypoint" passes, run by me). No `hook_update_N` in the new module. |
| 10 | Review gate: tests green and Codex twice with no open HIGH on the cut | VERIFIED (recorded) | 60-08 fix round on `0946b651d`: all phase tests green, both Codex passes `no HIGH`; the first run's one HIGH (people-list export) was closed by taking the export out (D-24), not by an override. Plan 09 passed its own gate on `e6cffba3f`, Codex twice with no HIGH. The remaining findings are filed at the reviewer's rating as todos: reports MEDIUM, site manager email on another organiser's event MEDIUM, welcome retry LOW, CLAUDE.md funds line LOW. Gemini is owed; the project rule says it is not a gate for a test-network site. |
| 11 | Boundary: no money-module file changed | VERIFIED | Empty diff over the five web3 modules and `localnodes_web3`, `docker-compose.yaml`, `funds-on.yml` (run by me). |

**Score:** 11/11 truths verified, 0 present but behavior-unverified.

No truth is an override and none was flagged as relying on an undeclared precondition: the welcome seed and the recipe helper are exercised by tests that create a group through the real form and by real installs, not only by fixtures.

### Deferred Items

| # | Item | Addressed In | Evidence |
|---|------|-------------|----------|
| 1 | Attendee export switched on, with its access rules | Phase 63 | ROADMAP criterion 5; D-24; hard condition row in `.planning/LAUNCH-GATE.md` line 32 |

### Required Artifacts

| Artifact | Expected | Status | Details |
|---|---|---|---|
| `recipes/localnodes_base/recipe.yml` | installs `localnodes_platform` | VERIFIED | 5 lines, one module |
| `recipes/localnodes_meetup/recipe.yml` | requires base, four modules, daily map | VERIFIED | install list and twelve daily keys read |
| `recipes/localnodes_practice_fund/recipe.yml` | installs `localnodes_web3` | VERIFIED | one module, named only here |
| `docker/entrypoint.sh` `apply_recipe` | read, enable, read back, recipe, mark | VERIFIED | read; wired at both fresh-install call sites |
| `docker/Dockerfile` | copies `recipes/` | VERIFIED | one added line |
| `html/modules/custom/localnodes_group_seeds` | seed list and welcome | VERIFIED | info, hook, seeder, interface, `WelcomeSeed`, services all present and wired by tag |
| `AdministratorPermissions.php` | new permissions classified | VERIFIED | report, term and enrolment permissions added to the withheld lists; `administer social_user_export` kept classified on purpose (see 60-08) |
| `tests/walk/cuts/meetup-set-up.pages` | five page lines | VERIFIED | walked on a fresh and a moved site (recorded) |
| `.github/workflows/provision-instance.yml` | U14 input resolved once | VERIFIED | read; 503 checks pass |
| Tests: `RecipeFilesTest`, `StaysOffTest`, `PressureOffTest`, `FundsOffSiteTest`, `MeetupRecipeSiteTest`, `WelcomeSeedTest`, `RecipeSiteTrait`, `install-resume.test.sh` section 15/16 | guards | VERIFIED | all exist and are substantive (read); results recorded in 60-08 |

### Key Link Verification

| From | To | Via | Status |
|---|---|---|---|
| entrypoint fresh install | meetup recipe | `apply_recipe localnodes_meetup` after `drush en localnodes_platform` | WIRED |
| entrypoint `WEB3_ENABLED=true` branch | practice-fund recipe | `apply_recipe localnodes_practice_fund` | WIRED |
| meetup recipe | seed module | `localnodes_group_seeds` in install list | WIRED |
| group insert | welcome | `hook_group_insert` to `GroupSeeder` to tagged `WelcomeSeed` | WIRED |
| provision `Validate inputs` | funds steps | `steps.validate.outputs.web3` | WIRED (test pins that the raw input is read once) |

### Anti-Patterns Found

None blocking. The earlier Info item (walk page list header naming the member export) is fixed in `8d6cc2895` and re-read. No `TBD`, `FIXME` or `XXX` in the phase's added code (checked by the word scan in 60-08 and 60-09 and by reading).

| File | Line | Pattern | Severity | Impact |
|---|---|---|---|---|
| `CLAUDE.md` | 52 | Still says the funds input is "`off` by default"; now `auto` | Info (LOW, filed as todo) | Documentation; the laptop lead owns CLAUDE.md. A manual demo run that leaves the input out now gets practice funds on purpose. |

### Requirements Coverage

| Requirement | Source Plans | Verdict | Evidence |
|---|---|---|---|
| SETUP-01 (fresh meetup site from recipes, Solr, calendar settings, hidden profile email, event and reporting modules, daily email) | 01, 05, 06 | SATISFIED | Truths 1, 5, 6, 7, 8. The export module is out by the D-24 ruling, matching the roadmap's own criterion 5 wording. |
| SETUP-02 (every new group has a welcome discussion) | 02, 03, 05, 06 | SATISFIED | Truth 2 |
| SETUP-04 (optional practice-fund recipe on the existing switch; new demos start with practice funds; sign-up keeps its choice) | 02, 04, 07, 09 | SATISFIED | Truth 3 |
| SETUP-05 (pressure features off on a fresh site; verified on a running site) | 04, 07 | SATISFIED | Truth 4. The automated guard and the journey lead's screenshot look cover it; a person's own look at the owner's weekly look is owed and is not blocking. |

SETUP-03 is Phase 65's (traceability row Pending) and is not part of this phase. No requirement mapped to Phase 60 is orphaned. Bookkeeping to do outside this report: REQUIREMENTS.md still shows SETUP-05 `Pending` and its checkbox unticked, and ROADMAP shows Phase 60 unticked, even though plan 04 and 10 list it complete.

### Human Verification Required

None blocking. A person's own look at the pressure screens (criterion 4) is already owed at the owner's weekly look, per the instruction for this verification.

### Gaps Summary

No gaps. Every success criterion has code evidence, and the items that need a running site have recorded passing runs on the final code (`0946b65` for the recipe and seed code, a bash test for the later provisioning change). The first review gate's HIGH was closed by moving the attendee export to Phase 63 rather than by an override.

Recorded-run reliance, plainly: the PHPUnit results (Kernel and Functional), the fresh walk, the existing-site leg, the funds-off image site and the probe are taken from 60-06, 60-07, 60-08 and 60-10. I re-ran only the bash tests and read all of the code.

Open items that do not block: Gemini read owed; four todos at the reviewer's rating (reports MEDIUM, site manager email MEDIUM, welcome retry LOW, CLAUDE.md line LOW); (the walk header comment item is resolved).

---

_Verified: 2026-11-29 (re-verification)_
_Verifier: Claude (gsd-verifier)_
