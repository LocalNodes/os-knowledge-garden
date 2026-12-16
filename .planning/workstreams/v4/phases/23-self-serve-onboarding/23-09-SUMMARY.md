---
phase: 23-self-serve-onboarding
plan: 09
subsystem: onboarding-site-setup
status: complete
completed: 2026-11-08
tags: [drush, taxonomy, group, kernel-test, place-02, topic-types]

requires:
  - phase: 23-04
    provides: "OrganizerCommands (localnodes:organizer-welcome), the OrganizerWelcomeTest mail set-up"
  - phase: 23-08
    provides: "LOCALNODES_TOPIC_TYPES and SITE_NAME reach the container environment (base64url JSON manifest value)"
  - phase: 22
    provides: "localnodes_import (the upload form and batch used by the online-only test), the Reference topic type"
provides:
  - "drush localnodes:topic-types (alias ln-topic-types): creates the organizer's confirmed page types as topic_types terms, idempotent"
  - "First group inside localnodes:organizer-welcome: one flexible group named after SITE_NAME, no address, no location, the organizer as its only member and group manager, once per site"
  - "State marker localnodes.install_step.first_group"
  - "TopicTypesCommandTest (group phase23, 21 tests) and OnlineOnlyCommunityTest (group phase23, 9 tests)"
affects: [23-12, 23-13, 23-22]

requirements-completed: [ONB-06, PLACE-02]

actuals:
  tokens: 12500      # chars/4 over the diff of the two feat commits (about 50,000 chars), SUMMARY excluded
  tasks: 2
  commits: 2         # MEASURED: git rev-list --count 20b1d2e..HEAD at SUMMARY write; the SUMMARY commit follows this file
plan_head_before: 20b1d2ef6a230a0b75d9b645ec136c249062d5ab
plan_head_after: 47ba9594fa40851ea4f74272544e79129ef6e3ec

key-files:
  created:
    - html/modules/custom/localnodes_platform/tests/src/Kernel/TopicTypesCommandTest.php
    - html/modules/custom/localnodes_platform/tests/src/Kernel/OnlineOnlyCommunityTest.php
  modified:
    - html/modules/custom/localnodes_platform/src/Drush/Commands/OrganizerCommands.php

key-decisions:
  - "The first group is visible to signed-in members of the community only (field_flexible_group_visibility = community). Privacy is the safer start; the organizer can open it up. The plan did not name a visibility."
  - "The mail's second step stays 'Open your group.' The plan says it should read 'Open your community's first group', but the 23-UI-SPEC locks 'Open your group.' as welcome step 2 and says the guide and the success page match it, and OrganizerWelcomeTest asserts it. The group now exists, so the step is already true. Changing the one line is a copy decision for the orchestrator (see Deviations)."
  - "The events map is not present in this tree, so nothing in localnodes_platform_install() changes."
  - "New page types get a weight after the highest existing weight, in the organizer's list order, so they list after Blog, Content, Dialog, News and Reference."

metrics:
  duration: "21 min"
  started: 2026-11-08T04:09:39Z
  completed: 2026-11-08T04:30:16Z
  tasks: 2
  files: 3
---

# Phase 23 Plan 09: Confirmed page types, a first group, and an online-only community proof

**One command now turns the organizer's confirmed page types into real topic types on the new site, the welcome command makes a first group named after the community with no place attached, and a Kernel test proves a community with no location anywhere still saves and shows a group, an event, a Topic and an imported file.**

## Precondition, recorded

Checked from `/home/dev/Code/localnodes/fresh3-p23` before any task work. All parts held: `scripts/ops/tests/provision-workflow.test.sh` exists, `html/modules/custom/localnodes_import` exists, `provision-instance.yml` has `gemini_key_tier`, `OrganizerCommands.php` carries `localnodes:organizer-welcome` (23-04), and `composer.lock` has `goalgorilla/open_social` at 13.1.x. The lane is DDEV project `fresh3-p23`.

## What was built

**Task 1 (tracer): `drush localnodes:topic-types`.** It reads `LOCALNODES_TOPIC_TYPES`. Empty or absent: it prints "No page types to add." and exits 0. Otherwise the value must be base64url (padding optional), then JSON, then a list of strings, with a length limit of 8192 characters; anything else exits 1 with the fixed line "LOCALNODES_TOPIC_TYPES is not a list of names." and never echoes the value (T-23-30). Each name is trimmed, runs of spaces collapsed, and checked against the sign-up form's rule written again in PHP: 2 to 40 characters of letters (any alphabet), digits, spaces and `& - ' /`. A name that fails is skipped and counted ("Skipped N names that are not allowed."). Repeats ignoring case are dropped, and at most twelve names are used. For each name the command reads the whole `topic_types` vocabulary again right before the save and creates a term only when no name matches ignoring case (compared in PHP, so the answer does not depend on the database collation). Terms get `field_topic_type_icon` `icon-topic` and a weight after the highest existing one, in list order. It prints "Added N page types." The four Open Social types and Reference are never touched. A missing vocabulary exits 1 with a fixed line.

**Task 2: the first group and the online-only test.** Inside `localnodes:organizer-welcome`, after the organizer account exists and before the mail, a new method makes one `flexible_group` named after `SITE_NAME` (cut at 255 characters). It has no address and no location. The group type adds the creator as group manager when it saves; the method also covers a type that does not, and a group left by an earlier run (found again by name, type and owner, so a lost marker never makes a second group). Only the organizer is added (T-23-31). The state key `localnodes.install_step.first_group` is set when the group exists. Without `SITE_NAME` the method does nothing and prints nothing, so every earlier 23-04 output is unchanged. If the `flexible_group` type is missing the command exits 1 with a fixed line and the next start retries (D-17). New output lines: "First group created." or "First group already exists." before "Welcome mail sent."

`OnlineOnlyCommunityTest` checks that:
- all five Open Social location fields (group address and location, event address and location, profile address) are `required: false` in the YAML that `site:install` applies, and in the installed config for the four that can be installed in this stack. A code scan also fails if any custom module ships a location-like field as required or calls `setRequired(TRUE)` near one of the five names.
- a flexible group with neither location field saves, validates and renders for a signed-in member. Saving never checks required fields, so each entity is also validated: a location that became compulsory fails there.
- an event with a custom-link meeting (the shipped `custom_link` type with `manual_url`) and no address or location saves, validates, keeps its link, and renders for a member.
- a Topic in the group saves and renders for a member.
- one imported text file goes through the real Upload files form and batch: one finished run, one imported item, one Topic in the group with the file attached, and a group member can view it.
- the command run creates the first group with no address, no location, community visibility, the organizer as the one member and group manager, once per site (a second run and a lost marker both leave exactly one group), and nothing without `SITE_NAME`.

## Events map finding (acceptance criterion)

The events map was not on, and no events-map module exists in this tree. On the lane after a fresh 13.1 install, `ddev drush pm:list --status=enabled` shows `social_event`, `social_event_invite`, `social_event_managers`, `address`, `meeting_api` and `meeting_api_manual`, and no geolocation, map or leaflet module; Open Social's `social_features` folder has none either. A live read of the lane's field config showed `field_event_address`, `field_event_location`, `field_profile_address`, `field_group_address` and `field_group_location` all `required=false`. So nothing changes in `localnodes_platform_install()` (research assumption A17 holds), and `localnodes_platform.install` is untouched. If a map module is ever added, `OnlineOnlyCommunityTest::testNoLocationFieldIsRequired` and the event validation in `testEventWithMeetingLinkAndNoAddressSavesAndRenders` fail on shipped config that makes the address required.

## Test evidence

- **Test-first.** `TopicTypesCommandTest` was run first and failed 21 of 21 (`OrganizerCommands::topicTypes()` undefined, after `setUp` ran fine), then the code made all 21 pass. For Task 2 I wrote the first-group code before its test, then proved each test fails without the behaviour (mutation checks below); the first-group tests were not seen red before the code existed. This is the one place the plan's test-first rule was not followed to the letter.
- **Runs.** `scripts/run-phpunit.sh` with `DDEV_NETWORK=ddev-fresh3-p23_default` and `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p23-built`: `--filter 'OnlineOnlyCommunityTest|OrganizerWelcomeTest|TopicTypesCommandTest'` is 41 tests, 1779 assertions, OK (before the validation assertions were added; `OnlineOnlyCommunityTest` alone is then 9 tests, 1017 assertions, OK). The whole `localnodes_platform` module suite: 107 tests, 2399 assertions, OK, so 23-04's `OrganizerWelcomeTest` (11 tests) still passes unchanged.
- **Mutation checks, each restored afterwards.** Skipping the by-name re-check before each save fails `testNameSavedMeanwhileIsNotCreatedAgain`, `testSecondRunCreatesNothing` and `testCaseOnlyDifferencesAreNotCreated`. Never calling the first-group method fails both first-group tests. Setting the shipped `field_event_address` to `required: true` fails `testNoLocationFieldIsRequired` and the event test.
- **The race backstop.** The plan's must-have names a backstop verification: the command re-checks by name right before each save, and the test proves it by adding the same name (different case) from a second writer between the plan and that check (a no-op `beforeTopicTypeSave()` seam the test overrides). One term exists afterwards.
- **Live on the lane (real Drush, nothing sent).** `drush localnodes:topic-types` with `["Meeting notes","news","Q&A"]` printed "Added 2 page types.", then "Added 0 page types." on the second run; terms had icon `icon-topic` and weights 1 and 2; a bad value printed the fixed line with exit 1. `drush localnodes:organizer-welcome` with a fictional `mail.localnodes.xyz` address and `SITE_NAME` printed "First group created." and "Welcome mail sent."; the group was a `flexible_group`, community visibility, address and location empty, one member with `flexible_group-group_manager`. A second run printed "Welcome mail already sent." and made no second group. I then deleted the test terms, group, account and state keys. The mail went only to the lane's Mailpit; one message from that check remains there.

## Deviations from Plan

**1. [Plan vs. UI-SPEC] The mail's second step was not re-worded.** The plan's must-have says the welcome mail's second step then reads "Open your community's first group". The 23-UI-SPEC (Mail copy, Guide, Success page rows) locks "Open your group." as welcome step 2 and says the guide step and the sign-up success page match it. `OrganizerWelcomeTest` asserts it, and it is the wording 23-04 shipped. With the first group now created, "Open your group." is already accurate, so I kept it rather than split one step across four surfaces. If the orchestrator wants the longer sentence, it is one line in `templates/email/localnodes-organizer-welcome.html.twig` plus one assertion in `OrganizerWelcomeTest`, and the UI-SPEC rows and 23-13's guide copy would need the same change. No code was needed to decide this; I am surfacing it, not settling it.

**2. [Rule 3 - Blocking] The event in `OnlineOnlyCommunityTest` is a plain `event` node, not Open Social's event module.** 22.2 D-06 records that the social_event stack does not boot in a Kernel test. The test installs the shipped `node.type.event`, its fields and the `custom_link` meeting config, and saves a node and a meeting through the entity API. The real event forms, the join button and the meeting link on the page remain covered by the Functional `GroupFeatureDefaultsTest` (22.2). I did not run that Functional test here: `scripts/run-phpunit.sh` looks for a web container named `ddev-fresh3-web`, which this lane does not have.

**3. [Rule 3 - Blocking] The profile address field is checked in YAML only.** The profile module and its types are not part of the Kernel stack. Its `required: false` is read from the YAML that install applies, and from the live lane.

**4. Class and stack choices.** `OnlineOnlyCommunityTest` extends 22's `ImportKernelTestBase` and adds `localnodes_platform` (for class loading, theme hooks and the mail builder only; its AI dependencies stay off, as `LocalNodesEmailTest` documents), the mailer modules, `address`, `datetime_range_timezone`, `meeting_api` and `meeting_api_manual`. `TopicTypesCommandTest` extends 22's `GroupAccessKernelTestBase` with only `localnodes_platform` added.

**5. Choices the plan left open.** First-group visibility is "community" (see key-decisions). A run with an organizer whose `field_group_allowed_visibility` default (public and community) is left as shipped. New page-type weights follow the highest existing weight instead of starting at zero, so the new types do not tie with the defaults.

**Total deviations:** 1 plan-versus-UI-SPEC conflict surfaced for the orchestrator, 2 blocking-issue adjustments (event as a node; profile field from YAML), 1 process note (Task 2 code written before its test).

## Issues Encountered

None that remain. During the build the test hit three set-up problems, each fixed in the test: field config listed before its storage, a view mode id that does not exist as config, and Open Social's Topic preprocess linking to the `latest_topics` view (the shipped view is now installed in the test). The first group's imported-file Topic has an empty body by the importer's design, so the test checks the title and the attached file.

## Known Stubs

None.

## Threat Flags

None beyond the plan's register. T-23-30 (labels from the container environment): re-checked in PHP with the same allow-list, cap of 12, invalid input refused with a fixed line that never echoes the value, Drupal escapes term names; tested. T-23-31 (first group): only the organizer is added, as group manager, created once by the state marker and found again by name and owner; tested. T-23-SC: no composer change.

## Next Phase Readiness

- **23-12 (entrypoint).** Call `$DRUSH localnodes:topic-types` after `drush en localnodes_platform` and before the organizer step, and treat a non-zero exit as a failed provisioning step (D-17). The first group needs no new call: `localnodes:organizer-welcome` makes it, and `SITE_NAME` is already in `docker-compose.yaml`. Both commands print fixed sentences only.
- **23-13 (guide) and 23-22 (dry run).** The first group exists with the community's name and community visibility, so "open your community's first group" can link to the group list; the dry-run steps for upload and cited answer run inside it. The group's visibility (signed-in members only) is worth a line in the runbook.
- **Orchestrator.** Deviation 1 (mail step 2 wording) is waiting for a yes or no.

## Self-Check: PASSED

- Files: the two test files and `OrganizerCommands.php` exist.
- Commits: a0b6b6d (Task 1) and 47ba959 (Task 2) are ancestors of HEAD; `git rev-list --count 20b1d2e..HEAD` was 2 at the time of writing (the SUMMARY commit follows).
- `.planning/workstreams/v4/STATE.md`, `.planning/workstreams/v4/ROADMAP.md`, `.planning/workstreams/v4/REQUIREMENTS.md` and `.planning/config.json` were not touched or staged by this plan; `docker/entrypoint.sh` and `localnodes_platform.install` are unchanged; nothing was pushed; no composer change.
