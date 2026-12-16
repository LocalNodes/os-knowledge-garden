---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 19
subsystem: safe-governance-drupal
status: complete
tags: [safe_governance, safe_governance_group, gas_sponsor, setup-runner, v7, host-power-check, d-08, d-09, d-18, d-28, d-30, d-32, d-39, gov-01, gov-02, gas-01, ux-01, tm-119, tm-120, tm-121]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-18 SetupApprovals and SSA createServerBuilt(), 25-17 V6/V7, HostPowerCheck and GovernanceAccess, 25-16 SetupPlanner, 25-13 HubClient and ProposalSync, 25-12 TypedData and SettingsBuilder, 25-10 gas_sponsor and its fixture, 25-15 R5 sponsored execute
  - phase: 21-real-safe-reads-balances
    provides: SSA ReceiptStatusUpdater, ReceiptVerifier, SafeReader, SafeUi
provides:
  - safe_governance service safe_governance.setup_runner (SetupRunner::advance(); DETAIL_* and DETAILS: setup_failed, name_taken, rules_refused, refused, cap, unread, unknown; WORKING; IS_MODULE_ENABLED, QUESTION_TIMEOUT, MODULE_VIEWS)
  - queue safe_governance_setup with SetupStepWorker, fed by safe_governance_cron() for approving, setting_up, naming and publishing records
  - safe_governance service safe_governance.record_writer (RecordWriter::saveInBackground(), orchestrator ruling 2) and SafeGovernance::setBackgroundSave() (@internal, a plain property)
  - safe_governance service safe_governance.dates (Ui\GovernanceDates FULL, SHORT, TIME; full(), short(), timeOrShort(), relative(), timezone(), addCacheContext(); an optional recipient timezone on each format)
  - SetupApprovals::chooseName(), reset(), prepare() with an optional save callable; an executed setup transaction counts for every owner and needs no new signature
  - HostPowerCheck::CHECK_FAILED, UNREAD_REASONS, pausesProposals() (orchestrator ruling 1)
  - template safe-governance-technical-details (theme hook safe_governance_technical_details); GuardTest::TOOL_NAME_FILES names only this file
  - safe_governance_group route safe_governance_group.setup_status (GET /group/{group}/votes/setup/status), SetupStatusController, library safe_governance_group/known-steps (js/known-steps.js), VotesController::panel() and status(), STEPS, REFRESHING, REFRESH_MS
  - V6 name-only mode (VotingSetupForm::needsAnotherName(); the setup route with ?choose=name)
  - gas_sponsor service gas_sponsor.status_memory (StatusMemory::KEY, remember(), lastKnown()); NetworkFeeAccountController::LAST_STATUS_KEY now aliases StatusMemory::KEY
  - gas_sponsor_fixture scenarios setup_ok, setup_refused, name_taken and cap_day for sends; CALLS_KEY, GROUPS_KEY, JOB_KEY, SETUP_HASH, JOB_ID, NAME_HASHES, calls()
affects: [25-20 (owners_seen, the V8 route V7 links to), 25-21 (V1 host alert slot, voting page link), 25-22/25-23 (proposals refused while pausesProposals()), 25-24 (runner pattern, RecordWriter), 25-25 (check_failed), 25-26 (Base Sepolia name check now check_failed; relayer re-registration), 25-28 (release notes), 25-29 (a11y over V7 states)]
tech-stack:
  added: []
  patterns:
    - proof first, send only what is missing, so a re-run never sends twice and a step that needs organizers again moves the record back to approving and walks past every proven step
    - one trusted background-save path that skips a single, named violation and checks what it skips by itself
    - tri-state chain facts (true, false, couldn't read), so a read failure is never reported as a finding
    - a polling panel that replaces itself with server-rendered markup parsed by DOMParser, announcing only step changes
key-files:
  created:
    - repos/safe_governance/src/Service/SetupRunner.php
    - repos/safe_governance/src/Service/RecordWriter.php
    - repos/safe_governance/src/Plugin/QueueWorker/SetupStepWorker.php
    - repos/safe_governance/src/Ui/GovernanceDates.php
    - repos/safe_governance/templates/safe-governance-technical-details.html.twig
    - repos/safe_governance/tests/src/Kernel/SetupRunnerTest.php
    - repos/safe_governance/tests/src/Kernel/BackgroundSaveTest.php
    - repos/safe_governance/tests/js/known-steps.test.mjs
    - repos/safe_governance/modules/safe_governance_group/src/Controller/SetupStatusController.php
    - repos/safe_governance/modules/safe_governance_group/js/known-steps.js
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/SetupProgressTest.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/BackgroundSaveGroupTest.php
    - repos/gas_sponsor/src/StatusMemory.php
    - repos/gas_sponsor/tests/src/Kernel/SetupScenariosTest.php
  modified:
    - repos/safe_governance/safe_governance.module
    - repos/safe_governance/safe_governance.services.yml
    - repos/safe_governance/src/Entity/SafeGovernance.php
    - repos/safe_governance/src/Service/SetupApprovals.php
    - repos/safe_governance/src/Service/HostPowerCheck.php
    - repos/safe_governance/tests/src/Kernel/HostPowerCheckTest.php
    - repos/safe_governance/tests/src/Unit/GuardTest.php
    - repos/safe_governance/README.md
    - repos/safe_governance/modules/safe_governance_group/src/Controller/VotesController.php
    - repos/safe_governance/modules/safe_governance_group/src/Form/VotingSetupForm.php
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.routing.yml
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.libraries.yml
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/VotingSetupFormTest.php
    - repos/gas_sponsor/src/Controller/NetworkFeeAccountController.php
    - repos/gas_sponsor/gas_sponsor.services.yml
    - repos/gas_sponsor/tests/modules/gas_sponsor_fixture/src/FixtureSponsor.php
decisions:
  - "The setup is sent through GasSponsorInterface::sponsorSafeExecution() and SSA's ReceiptStatusUpdater::applyExecution(), not by calling SSA's execute route: cron has no request and the route's access needs a Safe owner. The answers map as the route's do: SponsorCapReached is cap (the until time stored as setup_tx cap_until), SponsorRefused is refused, anything else is unknown; a setup transaction already executed, or pending with a hash, is never sent again (the route's 409 guard)."
  - "Every signature list sent (registration, setup transaction, settings) is the current owners' who approved all three, sorted ascending by owner address and concatenated."
  - "Each status does its own work once per run: approving checks the name is free (or the fund's), registers and sends; setting_up proves; naming reserves and proves; publishing posts once and proves. So the main path takes 5 runs from approving to ready."
  - "A step that needs the organizers again moves the record back to approving: rules_refused (settings signatures cleared), name_taken at reservation, and settings expired while publishing. The runner then re-walks every proven step without sending it again."
  - "An executed setup transaction counts as approved for every owner, and approving it again stores nothing, so re-approving after name_taken or rules_refused needs only the two SafeMessages."
  - "setup_failed resets the predictions, the default voting strategy, the setup transaction reference, both messages and all three signature sets, then prepares a new setup at once from the old settings' group name, saving through the trusted path."
  - "The settings post is refused unless the chain-proven module equals the signed settings' realityAddress: the signed message can't be rewritten (GOV-02 with TM-117/TM-120)."
  - "The hub proof compares strategies[0] name and params with the record's voting_strategy (addresses case-insensitive) and checks network, no admins and the realityAddress separately."
  - "A stop that repeats every minute saves no new revision."
  - "Ruling 1: a fact after setup that can't be read is check_failed, reported once; a missing ENS registry key (Base Sepolia) is check_failed too, not name_not_safe. V7 and V1 show the 22 Part 3 read-failure copy for host_unknown and check_failed. Any reason pauses proposals (pausesProposals())."
  - "Ruling 3: the resolver key and the snapshot text-record read go to Phase 26. Names are registered with resolver 0x0, so the text record is always empty and the controller is the owner, which is checked; adding the key would also need a fresh3 localnodes_web3 commit and a new HOLD entry."
  - "Ruling 4: gas_sponsor.status_memory holds the last good read under the page's existing key and shape; SetupRunner stores a fresh status() through it right after registerGroup(). No test shows the payment page's 60 s cache lag, so no organizer copy mentions it."
  - "The panel refreshes only on steps 2 to 4; a move back to step 1 reloads the page, and the refresh stops at step 5. The status route reads only the record."
  - "The V7 'Approve new members' link goes to /group/{group}/votes/members, the V8 path in 25-UI-SPEC, which 25-20 builds."
  - "The V7 relayer-refusal copy is ours: \"The community's network fee account refused this step, so nothing was sent.\" / \"Tell whoever looks after your community's site.\" (built from the R5 copy; the UI-SPEC has none)."
  - "The voting page link is snapshot_app_url without its /proposal/{proposal} suffix, with {space} filled in."
metrics:
  duration: "2026-11-08, one executor"
  completed: 2026-11-08
actuals:
  tokens: 62830
  tasks: 3
  commits: 1
plan_head_before: "fresh3 e9a5375; safe_governance bd03b9f; gas_sponsor 205ee69"
plan_head_after: "fresh3 cbd827d (docs only); safe_governance cb33619; gas_sponsor cd394ac"
module_commits: 9
requirements-progress: "GOV-01, GOV-02, GAS-01 and UX-01 advance: a fully approved group's governance is now set up with proof at every step. Not marked complete here: the live run is 25-28's judge, and the lane may run only the ROADMAP verb."
---

# Phase 25 Plan 19: Setup Runner Summary

Once enough owners approve, cron now carries out a group's voting setup one proven step at a time: the community's relayer registers the group, sends the setup transaction and reserves the Safe-owned name, and the module posts the Safe-signed rules. Nothing counts as done on the relayer's word. Organizers follow it on V7 to "Voting is ready", with a 30-second refresh, and after setup they see any host power (or "couldn't check" when a read fails).

## Where the work landed

The plan's precondition asks for Phase 21 to be ticked in ROADMAP.md, and it isn't. The orchestrator's ORCH-INBOX answer (a) to "25-14: the Phase 21 precondition fails as written" covers "25-16 and later". This plan ran under that ruling, as 25-14 to 25-18 did.

Everything is in safe_governance `1.0.x` and gas_sponsor `1.0.x`. There is no fresh3 code commit, so there is no new HOLD entry.

## What was built

**Task 1, the tracer: the runner with proof at every step.**
- `SetupRunner::advance()` moves a record approving, setting_up, naming, publishing, ready. Each status reads its proof first and sends only what is missing.
- Proofs:
  - the setup: SSA's receipt check confirms ExecutionSuccess from the fund;
  - the module: enabled on the fund, with owner, avatar and target the fund, and its timeout equal to the record's safety check (or the test override) (D-32);
  - the hats: the top hat worn by the fund, every signer wearing the member hat and, under the proposer-role rule, the proposer hat (D-28);
  - the name: the UniversalHelper reads the fund as owner;
  - the rules: the hub serves the space with the registry's network, no admins, the record's strategy (D-39) and the chain-proven module (GOV-02).
- At ready, `owners_seen` holds the signers read from the chain.
- `SetupStepWorker` runs on queue `safe_governance_setup`, fed by `hook_cron`.
- `RecordWriter::saveInBackground()` is the one trusted path for cron saves (ruling 2). It skips only the "cannot be referenced" violation on the fund, after checking the record exists, still points at its own fund, the fund exists and is on the record's network. The marker is cleared in `finally`.
- gas_sponsor: `StatusMemory::remember()` is shared by the Network Fee Account page and the runner (ruling 4). The fixture answers setup_ok, setup_refused, name_taken and cap_day, and records every send in order.

**Task 2, every failure and its recovery.**
- setup_failed, name_taken (before registration, at reservation, from the job), rules_refused, refused, cap (with the until time), unread, unknown. The class docblock lists each value once, with its V7 copy.
- An expired settings message is never posted.
- `SetupApprovals::chooseName()` rebuilds both SafeMessages for a new name and clears only their signatures. V6 has a name-only mode, opened from V7's "Choose another name".

**Task 3, V7 steps 2 to 5 and the host check.**
- Steps 2 to 5 from the record. Ready shows "Group voting is ready. Members you approve can now vote." with "Approve new members" and "Open votes".
- `GovernanceDates` holds the D-30 patterns once. The fee-limit line reads, for a Denver viewer, "…setup continues after 2:30 PM MST.", "Nov 10, 2:30 PM MST" on another day, and "10:30 PM CET" for a Berlin viewer. The render carries the timezone cache context.
- The status route answers JSON with the step, the status, the detail and the server-rendered panel, and reads no chain. `known-steps.js` asks every 30 s, replaces the panel and announces step changes only.
- "Technical details for other tools", collapsed and for organizers only, is the one template the guard allows tool names in. Members see none of the banned words on V1.
- HostPowerCheck (ruling 1): an outage is `check_failed`, never a fact's own reason. V7 and V1 show the danger alert with its plain reason for a finding, and the read-failure copy for an outage. Members see nothing.

## Commits

| Repo, branch | Commit | What |
|---|---|---|
| gas_sponsor 1.0.x | f7f8ce0 | test: setup scenarios and the shared last-status memory (RED) |
| gas_sponsor 1.0.x | e5625f4 | feat: setup scenarios; StatusMemory::remember() (GREEN) |
| gas_sponsor 1.0.x | cd394ac | fix: the fixture's setup hash had 63 hex digits |
| safe_governance 1.0.x | 6bd43db | test: Task 1 RED, the runner and background saves |
| safe_governance 1.0.x | 8c2a39e | feat: Task 1 GREEN, setup runner with proof at every step |
| safe_governance 1.0.x | af23911 | test: Task 2 RED, every failure and its recovery |
| safe_governance 1.0.x | faff0f1 | feat: Task 2 GREEN, setup failures and recovery |
| safe_governance 1.0.x | 86a2c3a | test: Task 3 RED, V7 progress, refresh, tool names, host alert |
| safe_governance 1.0.x | cb33619 | feat: Task 3 GREEN, V7 progress, refresh, technical details, host-control alert |
| fresh3 main | cbd827d | docs: this summary, the ROADMAP tick and the resume row |

`commits: 1` is `git rev-list --count e9a5375..HEAD` in fresh3: the docs commit only, with no code commit. The module commits are counted under `module_commits`. Nothing was pushed.

## Verification

Every PHPUnit run used `DDEV_NETWORK=ddev-fresh3-p25_default`, `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built` and `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`.

- The plan's verify commands, as written:
  - Task 1: `--filter SetupRunnerTest repos/safe_governance/tests`: OK; `repos/gas_sponsor/tests`: OK, 66 tests (was 58).
  - Task 2: SetupRunnerTest OK, 25 tests; `--filter VotingSetupFormTest` on the submodule: OK, 31 tests.
  - Task 3: the submodule suite: OK, 66 tests, 3,665 assertions (was 49); `--filter GuardTest`: OK, 7 tests.
- Full suites: safe_governance with its submodule: OK, 413 tests, 8,152 assertions (was 312 + 49 = 361). That run started before the last Task 3 edits (VotesController's injected renderer, phpcs fixes); the submodule suite (66) and GuardTest ran again after them, and no core class changed after the run. gas_sponsor: 66. SSA `SponsoredPaymentViewTest|PaymentView`: OK, 29 (the shared last-status key and shape are unchanged). localnodes_web3: OK, 22.
- safe_governance's JS tests: `node --test repos/safe_governance/tests/js/*.test.mjs`: 18 pass, 0 fail (12 before, plus 6 for known-steps.js).
- phpcs (Drupal, DrupalPractice) over all of safe_governance (php, module, inc, install, yml, twig, js) and gas_sponsor: no output.
- phpstan level 6 with each module's phpstan.neon: `[OK] No errors` for both.
- Acceptance criteria:
  - SetupRunner sets ready only in `publishing()`, after `spaceIsProven()` on the hub read. `testEachStepWaitsForItsProof` and the hub tests keep it at publishing while the space isn't served or doesn't match.
  - Each V7 error maps to one step_detail value. `testEveryDetailIsListed` checks that each value appears exactly once in the class docblock list.
  - GuardTest's `TOOL_NAME_FILES` holds only `#^templates/safe-governance-technical-details\.html\.twig$#`. A planted copy under another name, or in a submodule's templates, still fires.
  - Both JS files have no `innerHTML` and no `alert(` (`known-steps.js` parses with DOMParser).
- The relayer and the forks were not started: every verify here uses the kernel fixtures. DDEV was started for the tests and is stopped at the end.

## Deviations from Plan

### Orchestrator rulings and outside-list files

1. **Ruling 2's premise does not hold on Drupal 10.6.** Core's ValidReference check skips a target that was already referenced and that the saver can't view, so a plain anonymous save of an existing record with an unchanged fund passes. That holds both in a plain kernel and on a group fund, even with "view safe smart accounts" granted to anonymous. Only a changed reference, or a new record, meets the access check. RecordWriter was built as ruled, as a defensive path. BackgroundSaveGroupTest proves three things:
   - a background save works as anonymous;
   - another group's fund is refused;
   - the marker never outlives the call: a plain re-pointing save afterwards is refused with "cannot be referenced".
2. **Files beyond the plan's list:**
   - safe_governance:
     - `RecordWriter.php` and the entity marker (ruling 2);
     - `HostPowerCheck.php` with its test (ruling 1);
     - `GuardTest.php` (the acceptance criterion's allowlist);
     - `SetupApprovals.php`: `prepare()` takes a save callable, plus `reset()` and `chooseName()`, and an executed setup counts for everyone (Rule 3);
     - `README.md`;
     - `tests/js/known-steps.test.mjs`;
     - the two BackgroundSave tests.
   - gas_sponsor: `StatusMemory.php`, the controller and services (ruling 4).
   - No SSA, group_treasury or fresh3 file was edited.
3. **The approver plural rule** (the orchestrator's answer to 25-18): `testWaitingForApproversWithoutAnAccount` checks both "1 approver" and "2 approvers without an account here".

### Auto-fixed issues

1. **[Rule 1] The fixture's SETUP_HASH had 63 hex digits** (gas_sponsor e5625f4). The runner refused it as no hash. Fixed in cd394ac, and the fixture test now checks every canned hash's form.
2. **[TDD order] Task 1 GREEN wrote the runner with every branch.** So Task 2 RED failed only on `chooseName()` and the two name-only form tests. The other failure tests went green on the first run, with run counts corrected.
3. **[Test harness] Fixed while going green, with no assertion weakened:**
   - signatures with valid r and s;
   - the name owner follows the name job;
   - a fixture body's `status` field was read as an HTTP status in the JS stub;
   - the Short ID shows the full value as its accessible name;
   - a route with `_method: GET` also lists POST.
4. **[phpcs JS tokenizer]** `known-steps.js` returns `'keep'`, `'stop'` or `'reload'` instead of booleans. It uses a named function instead of an async arrow, and `!0` for importNode's deep flag.

## Known Stubs

| File | Stub | Owner |
|---|---|---|
| modules/safe_governance_group/src/Controller/VotesController.php (`setupSteps()`) | "Approve new members" links to `/group/{group}/votes/members`, which 404s until V8 exists | 25-20 |
| VotesController (`votingPageLink()`) | The voting page URL is derived from `snapshot_app_url`; the form is unconfirmed | 25-21 confirms |

The broken-windows ledger was not written: the lane rules allow only the ROADMAP verb.

## Threat model

- **TM-119** (setup shown done on the relayer's word): every step needs its own proof (receipt, module and hats reads, name owner, hub space). The tests keep each step waiting while its proof is missing.
- **TM-120** (unapproved or expired settings posted): the envelope is the stored message byte for byte (asserted) with the owners' sorted signatures. Nothing is posted after the 6-day window, and nothing is posted when the signed module differs from the chain-proven one.
- **TM-121** (host power after setup): HostPowerCheck runs on V7 and V1 for organizers, and `pausesProposals()` is in place for the proposal plans. An outage never reads as an accusation (ruling 1).

## Threat Flags

| Flag | File | Description |
|---|---|---|
| threat_flag: validation-skip | repos/safe_governance/src/Service/RecordWriter.php | One trusted path skips the access part of the fund reference check for background saves. The skip is bounded: a single violation type on one field, a non-field marker set and cleared in `finally`, and its own existence, same-fund and network checks. No route or form calls it. |
| threat_flag: new-json-route | repos/safe_governance/modules/safe_governance_group/src/Controller/SetupStatusController.php | GET /group/{group}/votes/setup/status, organizers only (manage group voting). It reads the stored record only. Errors give the fixed 500 text. |

## Decisions for later plans

- **25-20:**
  - `owners_seen` is written at ready.
  - V7 links to `/group/{group}/votes/members`, so build V8 at that path.
  - Save any background change to the voting record through `safe_governance.record_writer`.
- **25-21:**
  - V1 has the organizers' host alert after the intro, and the page goes max-age 0 when it is there.
  - Confirm the voting page URL form (snapshot_app_url without `/proposal/{proposal}`).
- **25-22 / 25-23:** refuse new proposals while `HostPowerCheck::pausesProposals($check->check($record, HostPowerCheck::AFTER_SETUP))` is true. Use `safe_governance.dates` for every date. Call `ProposalSync::invalidate()` after a post, as the runner does.
- **25-24:** the runner's pattern carries over: proof first, send only what is missing, a stop that repeats saves nothing, and background saves through RecordWriter.
- **25-25:** `check_failed` and `host_unknown` are "couldn't check" (`UNREAD_REASONS`). Any other reason is a finding.
- **25-26:**
  - On Base Sepolia, the after-setup name check is now `check_failed`, not `name_not_safe`.
  - The relayer re-registration question below belongs with the relayer lane.
- **25-28:** no new fresh3 HOLD. gas_sponsor's release carries `gas_sponsor.status_memory`. safe_governance takes it as an optional service (`@?`).
- **25-29:** `SetupProgressTest` shows how to put up every V7 state (each status, each detail, ready, host alert, outage) for the a11y run.

## Open questions (for the orchestrator)

1. **A name taken after registration can't recover with the relayer as it is.** The relayer answers 409 `safe_registered_with_another_space` to a second registration with a new name (server.js line 128). `/send/ens` also needs the label to equal the registered space. The runner checks the name before registering, so this only bites when someone takes the name between registration and reservation. The runner then records `unknown`.
   - (a) A relayer change: accept a new Safe-signed registration that replaces the space while no name job for the old space has registered.
   - (b) Defer it, as a known limit.
   - Recommendation: (a), in the relayer lane.
2. **A failed setup's new transaction gets a nonce the Safe can't reach yet.** A setup receipt with status 0 means the batch reverted and the Safe nonce stayed unused. SSA's `localNextNonce()` counts the failed row, so the new setup transaction is stored at nonce + 1 and can't run until the old nonce is filled. Phase 21 payments that revert have the same gap.
   - (a) An SSA request: the next nonce ignores failed rows at or above the chain nonce.
   - (b) The runner asks for a sponsored filler at the old nonce, which needs owner signatures.
   - Recommendation: (a).
3. **Relayer-refusal copy (V7).** The UI-SPEC has none, so V7 uses "The community's network fee account refused this step, so nothing was sent." / "Tell whoever looks after your community's site."
   - (a) Accept.
   - (b) Give other wording.
   - Recommendation: (a).
4. **Re-approval after rules_refused or name_taken.** Organizers sign all three items again. The server ignores the setup signature, because the setup already ran, but the wallet still asks three times.
   - (a) Accept for Phase 25.
   - (b) A follow-up that asks only for the items still needed (setup-approve.js and the messages route).
   - Recommendation: (a), with (b) noted for 25-29.

5. **Read-failure copy after setup.** Ruling 1 quotes V6's "Couldn't check the group fund's approvers right now." V7 and V1 use it for every after-setup outage, though the fact that couldn't be read may be the name, the rules or the module.
   - (a) Accept the ruled wording.
   - (b) Give one general line, for example "Couldn't check who controls the group's voting right now.".
   - Recommendation: (b), a wording call for the orchestrator.

## Self-Check: PASSED

- Every created file listed under key-files exists.
- `git -C repos/<repo> merge-base --is-ancestor` confirms:
  - safe_governance 6bd43db, 8c2a39e, af23911, faff0f1, 86a2c3a, cb33619 on `1.0.x`;
  - gas_sponsor f7f8ce0, e5625f4, cd394ac on `1.0.x`.
- Each task's RED commit comes before its GREEN commit in both repos.
- Both module repos are clean. In fresh3, the only uncommitted files are `.planning/config.json`, `tests/e2e/fork/forks.json` and the orchestrator's working copy of `25-ORCH-INBOX.md`. None is committed by this plan.
