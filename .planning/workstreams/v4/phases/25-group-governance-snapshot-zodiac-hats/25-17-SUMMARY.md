---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 17
subsystem: safe-governance-drupal
status: complete
tags: [safe_governance, safe_governance_group, votes-tab, voting-setup, v1, v6, host-power, ostrom-7, gas_sponsor, d-06, d-15, d-28, d-31, d-32, d-33, d-34, gov-01, gov-03]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-01 approved canvas (board 6 with D-31 to D-34), 25-10 gas_sponsor (GasSponsorInterface::status(), gas_sponsor_fixture, hook_gas_sponsor_covered_groups_alter() declared), 25-11 SafeGovernance record and its constraints, 25-12 SpaceName, 25-13 HubClient::space() and the hub fixture, 25-14 R1 AbiEncoder types, 25-16 HatsCodec, EnsV2Codec and HatId
  - phase: 21-real-safe-reads-balances
    provides: safe_smart_accounts SafeUi, ErrorSummaryTrait, SafeReader, EthRpcClient, NetworkRegistry; group_treasury's treasury service and GroupTreasuryKernelTestBase (lane symlinks to the 25-governance-requests branches)
provides:
  - submodule repos/safe_governance/modules/safe_governance_group (Group glue), GPL-2.0-or-later with its parent
  - Group permissions 'view group votes', 'vote', 'propose', 'manage group voting'; safe_governance_group_install() grants them to every group type's admin, group_manager (all four) and member (first three) roles
  - Access\GovernanceAccess (accessView, accessManage, hasPermission; constants VIEW, MANAGE)
  - routes safe_governance_group.votes (/group/{group}/votes, title "Votes") and safe_governance_group.setup (/group/{group}/votes/setup, title "Set Up Group Voting", then "Voting Setup")
  - local task safe_governance_group.votes_tab "Votes", weight 51, after group_treasury's Fund tab (weight 50)
  - Controller\VotesController (votes(), setup(), setupTitle()): V1 not-set-up and setup-in-progress states, and the sent setup's summary card
  - Form\VotingSetupForm (V6), with public statics recordFor(), summaryFor(), summary(), shareButtons(), backUrl() and constants VOTING_DAYS, MAX_SAFETY_HOURS, SHARES, JOIN_FIELD
  - library safe_governance_group/setup-summary (js/setup-summary.js, Drupal.behaviors.safeGovernanceSetupSummary)
  - safe_governance_group_gas_sponsor_covered_groups_alter() (the orchestrator's 25-10 ruling)
  - safe_governance service safe_governance.host_power_check (Service\HostPowerCheck::check(record, stage, ?SafeState): reason codes host_is_owner, host_unknown, name_not_safe, settings_not_safe, module_not_safe, hats_not_safe, arbitrator_not_safe; stages before_setup, after_setup; view selectors OWNER, AVATAR, TARGET, VIEW_HAT)
  - safe_governance.settings host_addresses (empty list, schema sequence of strings)
  - safe_governance.info.yml depends on gas_sponsor:gas_sponsor; composer.json requires drupal/gas_sponsor
  - hub fixture scenarios host_power_clean, host_power_admins, host_power_unreadable
  - fresh3 tests/web3/governance-setup-form.test.ts
affects: [25-18 (V7 approvals on the same setup route; SetupApprovals::prepare() calls SetupPlanner::plan()), 25-19 (V7 progress, host-power alert after setup, name-only mode of this form), 25-20 (V8 queue reads new_member_votes), 25-21 (V1 proposal list in VotesController), 25-26 (Base Sepolia name checks), 25-28 (HOLD list, packaging), 25-29 (a11y over V1 and V6)]
tech-stack:
  added: []
  patterns:
    - a Group glue submodule inside the generic module, with its own Group permissions and an install hook for the default grants, as group_treasury does
    - preconditions that replace the form and a 'ready' flag in form state, so a post can't save when a precondition fails
    - copy owned by the form through '#required_error' and its own validation, with '#step' 'any' and no '#min'/'#max', so core's number messages never reach the summary
    - a host-power check that reports every reason and fails closed per fact, with view selectors pinned to keccak of the fork-proven signatures
    - kernel tests answering the chain from a dispatcher over canned facts instead of a queue, so any unexpected call throws
key-files:
  created:
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.info.yml
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.module
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.install
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.routing.yml
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.links.task.yml
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.group.permissions.yml
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.libraries.yml
    - repos/safe_governance/modules/safe_governance_group/js/setup-summary.js
    - repos/safe_governance/modules/safe_governance_group/src/Access/GovernanceAccess.php
    - repos/safe_governance/modules/safe_governance_group/src/Controller/VotesController.php
    - repos/safe_governance/modules/safe_governance_group/src/Form/VotingSetupForm.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/GovernanceGroupKernelTestBase.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/VotingSetupFormTest.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/CoveredGroupsTest.php
    - repos/safe_governance/src/Service/HostPowerCheck.php
    - repos/safe_governance/tests/src/Kernel/HostPowerCheckTest.php
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/host_power_clean.json
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/host_power_admins.json
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/host_power_unreadable.json
    - tests/web3/governance-setup-form.test.ts
  modified:
    - repos/safe_governance/safe_governance.info.yml
    - repos/safe_governance/safe_governance.services.yml
    - repos/safe_governance/config/install/safe_governance.settings.yml
    - repos/safe_governance/config/schema/safe_governance.schema.yml
    - repos/safe_governance/composer.json
    - repos/safe_governance/phpstan.neon
decisions:
  - "Before setup, 'can vote so far' counts the group's members with a connected account (siwe_login's field_ethereum_address): the members organizers will be able to approve on Approve new members. The fraction buttons use that count, rounded up, at least 1."
  - "V6 does not call SetupPlanner::plan(). 25-16's hand-off said to, but 25-18's must-have puts plan() inside SetupApprovals::prepare(), which then saves the predictions and the voting strategy. V6 saves the record with status approving, the space (<name>.eth), the four rules, new_member_votes and, for administrators, the overrides with test_group; voting_strategy stays empty until 25-18."
  - "The setup route shows the form while the fund has no record (or a draft); once a record exists in any other status it shows the setup view (V7 summary card for now; 25-18 adds the approvals). The form's own 'already set up' precondition covers a stale or posted form and links to the setup route."
  - "Precondition order: no ready fund (no fund, not active, or no registry entry), no connected account, already set up, then the host check. The host check reads the fund once (SafeReader) and passes the state to HostPowerCheck, so the owners aren't read twice; the same read gives 'Needs k of n'."
  - "An unreadable host check (relayer status or owners) fails closed on V6 with a warning alert built from 22 Part 3's read-failure pattern: \"Couldn't check the group fund's approvers right now.\" / \"Refresh this page to try again. If it keeps happening, tell whoever looks after your community's site.\" The UI-SPEC has no copy for this state (question 2)."
  - "The 'Approval settings' link goes to the group fund tab (group_treasury.treasury), where the fund's approvers are changed (question 3)."
  - "After setup, a fact HostPowerCheck can't read is reported with that fact's own reason (fail closed), and logged; there is no separate 'unreadable' code (question 4)."
  - "HostPowerCheck takes the sponsor as an optional service (@?gas_sponsor.sponsor): without it the relayer's account is unknown and the check returns host_unknown. The info.yml still depends on gas_sponsor."
  - "D-33 default: checked when Open Social's join methods hold only request and/or added, unchecked when they include direct; with no join-method values or no field, unchecked when any outsider group role of the type holds 'join group', checked otherwise. The form comment names it Tom's stated exception."
  - "A voting page name is taken when another fund's voting record already uses it, or the network's ENS universal helper reports an owner. A chain read that fails doesn't block (the name is checked again when it's reserved, V7 'Someone reserved ‹name› first'); a network without ENS keys (Base Sepolia) skips the chain check."
  - "Covered groups: an entry maps to a group only when the sponsor's chainId is a registry network, the Safe is a fund account on it, that fund's record has the reported space, and the viewer may see the group. Otherwise the reported name stays."
  - "Page titles in Title Case per 22-UI-SPEC Part 6: 'Set Up Group Voting' and 'Voting Setup'; the tab and the button stay 'Votes' and 'Set up group voting'."
requirements-completed: []
requirements-progress: "GOV-01 and GOV-03: organizers can now choose and save all the group's rules, with the Ostrom 7 check in front of setup. Not marked complete: the setup approvals, sends and voting screens are 25-18 onward."
metrics:
  duration: about 35 min of wall time (2026-11-08 14:09 to 14:44 UTC)
  completed: 2026-11-08
actuals:
  tokens: 40700
  tasks: 3
  commits: 1
plan_head_before: e83af032afbf4397e7f7c9ace79f4fe4b0bad1ae
plan_head_after: 4b43ace
module_commits: 9
module_head_before: de54a8b71058c737dd8e9b904bd0caa39cb265d5
module_head_after: 3cb615e
---

# Phase 25 Plan 17: Votes tab, Set up group voting (V6) and the Ostrom 7 host-power check Summary

A new Group glue submodule, safe_governance_group, gives each group a Votes tab after its fund and the organizers' "Set Up Group Voting" screen, where nothing is chosen for them, every rule and precondition has its UI-SPEC copy, and setup is refused while the site's host is one of the fund's owners. safe_governance gains the host-power check that reports every Ostrom 7 failure, before and after setup, and the Network Fee Account page now names covered groups with a link to their Votes tab.

## What was built

**Task 1, tracer: Votes tab to a saved voting-rules record (RED 7b3b2fa, GREEN bd3dfa5).**
- The submodule depends on group, group_treasury and safe_governance. safe_governance itself now depends on gas_sponsor.
- Four Group permissions; GovernanceAccess checks them through Group's permission checker and never beyond the group's own view access, in group_treasury's handler shape.
- The Votes tab (weight 51, after the Fund tab at 50) and two routes. Anyone without "view group votes" gets no tab and a 403; only "manage group voting" opens the setup route.
- VotesController::votes() shows, under the h2 "Votes" and its intro: the empty card "Voting isn't set up yet" with the organizer's body and the primary "Set up group voting", the member's line with no action, the no-fund state with "Open the group fund", and the setup-in-progress alert or line.
- Submitting garden-tools, 5 votes, 3 days, "Any member who can vote", 1 hour saves one record with space garden-tools.eth, voting_period 259200, reality_timeout 3600, new_member_votes as submitted and status approving, and redirects to the setup route, which shows "Needs at least 5 votes; voting lasts 3 days; any member who can vote can propose."
- The tracer gate re-ran the Task 1 verify after GREEN: OK, 5 tests.

**Task 3, run before Task 2, the host-power check (RED 27c7c7c, GREEN 7f13fd9).** Task 2's preconditions call this service, so it was built first.
- Before setup: the relayer's account from gas_sponsor's status and `host_addresses` (new setting, empty by default) against the fund's owners, compared with Address::equals. An unreadable relayer (unreachable or not set up) or owner list gives host_unknown.
- After setup, also: the voting page name's owner (EnsV2Codec::findExactOwner), admins on the voting page (HubClient::space()), the Reality module's owner(), avatar() and target(), the top hat's wearer (isWearerOfHat), the member and proposer hats' eligibility and toggle (viewHat words 3 and 4), and the Arbitrator's owner(). Each must be the fund.
- Reasons come back in a fixed order, every one found. The four view selectors are pinned in the test against keccak of the signatures the relayer's setup fork test reads.
- Tests: 16, over a chain dispatcher where any unexpected call throws a LogicException that no check catches.

**Task 2, V6 in every state (RED a8a8a3b and fresh3 4b43ace, GREEN c617769).**
- Nothing preselected: the four rule fields have no `#default_value`. A blank submit gives exactly "Choose how many votes a proposal needs.", "Choose how long voting lasts.", "Choose who can propose." and "Choose how long the safety check lasts." in the "Fix these to continue" summary.
- Quorum help: "Your group has 12 members today, and 9 of them can vote so far." 12 is accepted; 13, 0 and 2.5 get "Choose a number from 1 to 12. Your group has 12 members today, so a higher number could never be reached."
- Fraction buttons: 9 can vote gives 3, 5, 6; 10 gives 4, 5, 7. They are `<button type="button" class="btn btn-default">` in a hidden `role="group"` labelled "Fill in a share of the members who can vote", with accessible names such as "⅓ of the 9 members who can vote: 3". None pressed; none rendered when no one can vote.
- Safety check: 0, 1.5 and 169 refused with "Choose a whole number of hours from 1 to 168."; 1 and 168 saved as 3600 and 604800.
- New-members setting: direct+added unchecked; request, added, and request+added checked; without join methods, an outsider role with "join group" unchecks it.
- Name rules: "Ab", "ab--c" and "a b" get the format message; a name the canned chain reports owned gets "This name is taken. Try another."; a group named "!!!" gets an empty prefill.
- Preconditions replace the form: no fund, fund not ready, no connected account, the relayer among the owners (danger alert with "Approval settings"; a post saves nothing), an unreadable relayer, and voting already set up ("Open voting setup").
- "Network: ‹label›", "Needs 2 of 3", the test network banner, and no old fixed safety line. Technical details for administrators only: minutes and seconds land on voting_period_override, reality_timeout_override and reality_cooldown_override with test_group; an organizer's posted value is ignored.
- One `aria-live="polite"` region, the summary card, holding the summary text and a visually hidden announcement line. setup-summary.js shows the buttons, fills the field, says "‹n› votes needed." there once, and updates the sentence; every string goes through Drupal.t or Drupal.formatPlural.
- The install hook grants the voting permissions (tested by calling it).

**Addendum, the orchestrator's 25-10 ruling (RED c7f418c, GREEN d51756a).** `safe_governance_group_gas_sponsor_covered_groups_alter()` replaces a covered voting page name with the group's name linked to /group/{group}/votes when network, Safe and name all match and the viewer may see the group. Five tests, including the rendered Network Fee Account page; an unmapped space, another Safe with the same name, the same Safe on another chain and a viewer who can't see the group all keep the reported name.

**Standards (3cb615e).** phpcs (Drupal, DrupalPractice; php, module, inc, install, yml, twig, and js) and phpstan level 6 are clean. composer.json requires drupal/gas_sponsor and lists group and group_treasury for the submodule. phpstan found a dead catch: saving the record throws EntityStorageException wrapping the record's InvalidArgumentException, so the form now catches that.

## Commits

| Repo and branch | Commit | What |
|---|---|---|
| safe_governance `1.0.x` | 7b3b2fa | test: Votes tab and voting setup form, failing first |
| safe_governance `1.0.x` | bd3dfa5 | feat: Votes tab and voting setup form (D-06) |
| safe_governance `1.0.x` | 27c7c7c | test: Ostrom 7 host-power check, failing first |
| safe_governance `1.0.x` | 7f13fd9 | feat: Ostrom 7 host-power check (criterion 7) |
| safe_governance `1.0.x` | a8a8a3b | test: V6 validation, preconditions, fraction buttons, safety check, new members, failing first |
| fresh3 `main` | 4b43ace | test(25-17): V6 live summary and fraction buttons behavior, failing first |
| safe_governance `1.0.x` | c617769 | feat: V6 validation, preconditions, live summary, fraction buttons, safety check, new members setting |
| safe_governance `1.0.x` | c7f418c | test: Groups covered names the group, linked to its Votes tab, failing first |
| safe_governance `1.0.x` | d51756a | feat: Groups covered shows the group's name, linked to its Votes tab |
| safe_governance `1.0.x` | 3cb615e | chore: phpcs and phpstan level 6 clean; composer requires gas_sponsor |
| fresh3 `main` | next commit | docs(25-17): this summary, the ROADMAP tick, the resume-table row and the inbox entry |

`commits: 1` is the measured fresh3 count `e83af03..4b43ace` before the docs commit. `module_commits: 9` is `git -C repos/safe_governance rev-list --count de54a8b..3cb615e`. Nothing was pushed.

## Verification run

PHPUnit ran with `DDEV_NETWORK=ddev-fresh3-p25_default`, `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built` and `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1` (group_treasury's base).

- RED evidence:
  - Task 1: the kernel base class wasn't found, because the submodule didn't exist yet.
  - Task 3: 16 errors (HostPowerCheck not found).
  - Task 2: 6 errors and 16 failures of 28; vitest 8 of 8 failed (no module JS).
  - Addendum: the two mapping cases failed; the three keep-the-name guards passed.
- Task 1 verify (`--filter VotingSetupFormTest` on the submodule): OK, 5 tests; re-run as the tracer gate.
- Task 3 verify: `--filter HostPowerCheckTest` OK, 16 tests; the submodule suite OK.
- Task 2 verify:
  - `--filter VotingSetupFormTest`: OK, 28 tests;
  - `--filter GuardTest` on safe_governance: OK, 6 tests, which scans the submodule's strings for the banned words;
  - vitest: exit 0, "Tests 8 passed", no "skipped".
- Final runs:
  - safe_governance: OK, 301 tests, 2619 assertions (285 before);
  - safe_governance_group: OK, 33 tests, 1836 assertions;
  - gas_sponsor: OK, 57 tests;
  - localnodes_web3: OK, 22 tests;
  - vitest tests/web3: 151 passed in 7 files.
- phpcs: no output. phpstan level 6: `[OK] No errors`. `scripts/ci/check-web3-gates.sh`: clean.
- Acceptance:
  - `grep -c "weight: 51"` on the links file is 1;
  - VotingSetupForm sets `#default_value` only on the name and the new-members checkbox, and the test asserts the rendered state;
  - an unreadable relayer gives host_unknown (test);
  - `grep -cE "innerHTML|alert\("` on setup-summary.js is 0.
- Mutation checks, run on the files and restored afterwards (git status clean):
  - settingsAreSafes() returning TRUE fails 2 HostPowerCheckTest cases;
  - dropping the buttons' hidden attribute and the round-up fails both fraction tests.
- vitest ran with fresh3-work's installed vitest, read-only, as in 25-15: `/home/dev/Code/localnodes/fresh3-work/node_modules/.bin/vitest run --root /home/dev/Code/localnodes/fresh3-p25 --config <scratchpad>/vitest-lane/vitest.config.mjs`. The lane has no node_modules, so the plan's `npx --no-install vitest` can't run here. Nothing was installed.
- No browser or axe run: the plan asks for none. V1 and V6 join 25-29's a11y pass.

## Deviations from Plan

**1. [Order] Task 3 ran before Task 2.** Task 2's preconditions call HostPowerCheck, which Task 3 creates. Each task kept its own RED and GREEN commits.

**2. [Rule 2] Files outside the plan's list.**
- `safe_governance_group.install`: without it, no role on a fresh site holds the new Group permissions, so no one could set up voting. It mirrors group_treasury's defaults: admin and group_manager get all four, member three.
- `CoveredGroupsTest.php`: the addendum asks for a kernel test.
- Three hub fixture scenarios for the host-power check.
- `composer.json` (the new gas_sponsor requirement) and `phpstan.neon` (an ignore for the `.module` hook's array types, as gas_sponsor has).

Nothing in safe_smart_accounts, group_treasury, gas_sponsor or siwe_login was edited.

**3. [Test harness] The SSA RPC fixture module isn't enabled.** It answers every Safe as the Base test Safe and can't vary owners, a name owner or a module view. Both kernel bases answer the chain from a dispatcher over canned facts instead, and any other request throws.

**4. [Test harness] Fixes between RED and GREEN; no assertion was weakened.**
- The submodule base grants group_treasury's install default "view group_safe_account:safe_account entity". The record's reference to the fund is validated against the saving user's access, as on a real site.
- An unchecked box is posted as NULL; a browser posts nothing.
- addMembers() keeps names and addresses unique across calls.
- The covered-groups viewer sees the group through an outsider role synchronized to a site role, because "administer group" alone doesn't grant view. The test's record is saved as an organizer.

**5. [Copy, design reading] Three readings, all in the inbox entry:**
- the host-unknown alert copy;
- the "Approval settings" link target;
- fail-closed reasons for unreadable facts after setup.

**6. [Gap] No snapshot text record check.** Pattern 8 lists "a snapshot text record pointing elsewhere". The registry holds no resolver address. Names are registered with resolver 0x0 (25-RESEARCH 397-399), so the voting service's controller is the name's owner, which name_not_safe checks. Reading a text record needs a new registry key (the UniversalResolver, 25-RESEARCH line 253) and a resolver read. The class docblock says so. Inbox question 1.

**7. [Process]** The standards commit command ran `cd repos/safe_governance` once, for a `git status`. Every git write used `git -C` with an absolute path, after a root-pin guard run from the lane root.

## Known Stubs

| File | Where | Stub | Owner |
|---|---|---|---|
| repos/safe_governance/modules/safe_governance_group/src/Controller/VotesController.php | votesContent(), ready branch | Once voting is ready, V1 shows only "How this group votes" with the summary sentence; no proposal list, pass rule, safety-check line or viewer status | 25-21 (V1 full list) |
| same | votesContent(), setup-in-progress branch | The organizer's "Voting setup isn't finished." alert has no step line under it ("‹Needs 1 more organizer to approve.›") | 25-18/25-19 (V7 steps) |
| same | setupProgress() | The setup route after submit shows only the summary card's sentence and network line; no pass rule, safety-check or new-members lines, and no known-steps panel | 25-18 (summary card lines for D-32, D-33; approvals panel) |

The plan defines these as later plans' screens. The broken-windows ledger was not written, because lane rules allow only the ROADMAP verb.

## Threat model

- **TM-113 (host power):** HostPowerCheck runs before setup on every build of V6. It fails closed when the relayer's account or the owners can't be read, and checks every Pattern 8 fact after setup except the text record (deviation 6). Tests cover each reason and two together.
- **TM-114 (non-organizer setup, member sees admin fields):** the setup route needs "manage group voting", tested for a member and an outsider. The technical details have `#access` only with "administer safe governance", and a posted value from an organizer is ignored (test).
- **TM-115 (preselected rule):** no default on the four rule fields; the rendered form has no value and no checked radio (test). The new-members default is the documented exception.
- **TM-154 (real group under 1 hour):** hours 1 to 168 only. Sub-hour values come only through the administrator override, which sets test_group, and the record's SafetyCheckLength constraint still applies.
- **T-25-SC:** no package was installed.

Threat flags: none outside the model. The covered-groups hook adds group names to a site-manager-only page, and only for groups the viewer may see.

## GitHub HOLD list (for 25-28)

- **fresh3 4b43ace (tests/web3/governance-setup-form.test.ts) must not reach GitHub main as it stands.** The plan requires it to fail, not skip, when the module JS is missing. On GitHub CI `repos/` is gitignored and absent, so the file would fail on every CI run. It can sync once CI checks out safe_governance, or once the test moves into the module's own JS suite.
- safe_governance now requires gas_sponsor (info.yml and composer.json). It already shipped after SSA alpha2 (25-16), and gas_sponsor goes to drupal.org first.
- No other fresh3 commit.

## Decisions for later plans

- **25-18:**
  - The setup route is `VotesController::setup()`. Extend its `setupProgress()` with the summary card lines and the approvals panel; the route already switches from the form to this view once a non-draft record exists.
  - `SetupApprovals::prepare()` calls `SetupPlanner::plan()`; V6 leaves `voting_strategy`, the hats, the module and the Arbitrator empty.
  - The record's `space` is `<name>.eth`; pass the group's label as the settings name (`SettingsBuilder::build($record, ['name' => $group->label()])`).
- **25-19:**
  - Show the after-setup host alert from `\Drupal::service('safe_governance.host_power_check')->check($record, HostPowerCheck::AFTER_SETUP)` and map the reasons to the UI-SPEC lines. A read failure arrives as the fact's own reason (inbox question 4).
  - The name-only mode belongs in `VotingSetupForm::buildForm()`. Today the form shows "This group's voting is already set up." for any non-draft record, so name_taken needs its own branch before that precondition.
  - **Saving the record off a request will fail.** The record's entity reference to the fund is validated against the current user's view access. A save from cron or a queue (anonymous) gets "This entity (safe_account: N) cannot be referenced". Save under an account that can see the fund, or change the reference validation in safe_governance (inbox question 5).
- **25-20:**
  - `new_member_votes` holds the organizer's D-33 choice.
  - "Can vote so far" before setup counts members with a connected account. After setup, V8's "‹9› members can vote" should count member-hat wearers, so the two numbers mean different things.
- **25-21:** `VotesController::votes()` builds the tab. Replace the ready branch of `votesContent()` with the full list. `VotingSetupForm::summaryFor()` gives the summary sentence.
- **25-26:** on Base Sepolia (no ENS keys) the name checks skip the chain on V6 and fail closed after setup (name_not_safe). The name lives on Ethereum Sepolia, so HostPowerCheck needs the name's network, not the fund's.
- **Live V6 depends on the relayer's status read (25-10 inbox item 4).** V6 reads the sponsor's status on every build and fails closed on any error. The lane relayer's GET /status took 41 s with the forks down, past the client's 10 s timeout, so on such a site V6 shows "Couldn't check the group fund's approvers right now." every time and never the form. That's the intended fail-closed behavior, but the screen can't be seen live until item 4 (a per-chain time box) is fixed, or gas_sponsor_fixture is enabled for a11y runs.
- **25-29:** V6 with its fraction buttons, the precondition alerts and V1's not-set-up states join the a11y run. The kernel base's chain dispatcher shows how to put each state up on purpose.

## Self-Check: PASSED

Run before the docs commit: every key-files path exists; all nine safe_governance commits are ancestors of `1.0.x` HEAD and 4b43ace of fresh3 `main` (`git merge-base --is-ancestor`). `actuals.tokens` is chars/4 over `git -C repos/safe_governance diff de54a8b..3cb615e` plus `git diff e83af03..4b43ace` (151775 + 11057 characters).


- Files exist: every path under key-files. `html/modules/contrib/safe_governance` still links to `repos/safe_governance`, so the submodule is discovered.
- Commits are ancestors:
  - safe_governance `1.0.x`: 7b3b2fa, bd3dfa5, 27c7c7c, 7f13fd9, a8a8a3b, c617769, c7f418c, d51756a, 3cb615e;
  - fresh3 `main`: 4b43ace.
- Each task's RED commit comes before its GREEN commit.
- `git -C repos/safe_governance status` is clean. In fresh3 only `.planning/config.json` and `tests/e2e/fork/forks.json` are modified, and neither is committed.
