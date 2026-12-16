---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 20
subsystem: safe-governance-drupal
status: complete
tags: [safe_governance, safe_governance_group, v8, v1, membership-queue, member-batches, signer-sync, d-05, d-09, d-16, d-28, d-30, d-33, d-34, gov-01, ux-01, gas-01, tm-122, tm-123, tm-124, tm-125, tm-155, tm-156]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-19 SetupRunner pattern, RecordWriter, GovernanceDates, owners_seen at ready; 25-18 SSA createServerBuilt() and CanonicalDeployments; 25-16 MembershipBatcher; 25-11 GovernanceMemberChange; 25-15 R5 createNonceFiller(); 25-10 gas_sponsor and its fixture
  - phase: 21-real-safe-reads-balances
    provides: SSA SignatureVerifier and sign route, ReceiptStatusUpdater, SafeReader
provides:
  - safe_governance service safe_governance.membership_runner (MembershipRunner::propose(), advance(), withdraw(), inProgress(), batchedRows(), count(), typedData(); DETAIL_BATCH_FAILED, DETAIL_CAP, DETAIL_REFUSED; outcome constants)
  - MembershipBatchException (NOTHING_SELECTED, IN_PROGRESS, NOT_READY, NOT_WAITING, NO_FUND, ALREADY_SENT)
  - queue safe_governance_membership with MembershipStepWorker, fed by safe_governance_cron() for records with a batch in progress
  - safe_governance service safe_governance.signer_sync (SignerSync::sync(), keepsRole(), givenHere()), run by safe_governance_cron() for every ready record
  - hook_safe_governance_keeps_proposer_role() (safe_governance.api.php)
  - GovernanceMemberChange change remove_member_and_proposer, field step_detail, getStepDetail(); interface STATUS_BATCHED, STATUS_DONE, STATUS_WITHDRAWN
  - safe_governance_group services safe_governance_group.membership_queue (MembershipQueue::onRelationship(), onWallet(), isManager(), readyRecord(), linkedAddress()) and safe_governance_group.changes_notice (ChangesNotice::rowAdded(), selectedCount(), organizers(), memberName(), userFor(), changeLabel(), SETTING_REASONS)
  - safe_governance_group hooks group_content and group_relationship insert/update/delete, user_update, governance_member_change_insert, mail (key changes_waiting), safe_governance_keeps_proposer_role
  - routes safe_governance_group.members (/group/{group}/votes/members), safe_governance_group.members_withdraw (/group/{group}/votes/members/withdraw/{safe_transaction}), safe_governance_group.members_autocomplete
  - forms ApproveMembersForm (approveLabel()), WithdrawChangesForm (question()); MembersAutocompleteController; library safe_governance_group/approve-members
  - V1 "Changes waiting" alert for organizers (VotesController::changesWaiting())
  - HostPowerCheck::unreadFact(), UNREAD_APPROVERS, UNREAD_SETUP (25-19 follow-up, inbox answer 5)
  - tests-only module safe_governance_proposer_fixture
affects: [25-21 (V1 layout: the changes-waiting alert sits after the host alert), 25-22/25-23 (who can propose reads the proposer hat; V8 is where the role changes), 25-25 (unreadFact for the daily check copy), 25-26 (a11y states of V8), 25-28 (release notes; nothing new on the HOLD list), 25-29 (V8 states for the a11y run, JS tests)]
tech-stack:
  added: []
  patterns:
    - membership facts become waiting queue rows only; every role change still needs an owner-signed Safe batch
    - a batch is done only when the receipt check and the Hats reads agree, so nothing is shown done on the relayer's word
    - reads first, then writes, so a failed read leaves nothing half done (SignerSync)
    - one place lists the reasons a row was selected on its own; the notice, the reason lines and the V1 alert all read it
key-files:
  created:
    - repos/safe_governance/src/Service/MembershipRunner.php
    - repos/safe_governance/src/Service/MembershipBatchException.php
    - repos/safe_governance/src/Service/SignerSync.php
    - repos/safe_governance/src/Plugin/QueueWorker/MembershipStepWorker.php
    - repos/safe_governance/safe_governance.api.php
    - repos/safe_governance/tests/src/Kernel/MembershipRunnerTest.php
    - repos/safe_governance/tests/src/Kernel/SignerSyncTest.php
    - repos/safe_governance/tests/modules/safe_governance_proposer_fixture/safe_governance_proposer_fixture.info.yml
    - repos/safe_governance/tests/modules/safe_governance_proposer_fixture/safe_governance_proposer_fixture.module
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.services.yml
    - repos/safe_governance/modules/safe_governance_group/src/MembershipQueue.php
    - repos/safe_governance/modules/safe_governance_group/src/ChangesNotice.php
    - repos/safe_governance/modules/safe_governance_group/src/Form/ApproveMembersForm.php
    - repos/safe_governance/modules/safe_governance_group/src/Form/WithdrawChangesForm.php
    - repos/safe_governance/modules/safe_governance_group/src/Controller/MembersAutocompleteController.php
    - repos/safe_governance/modules/safe_governance_group/js/approve-members.js
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/MembershipQueueTest.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/ApproveMembersFormTest.php
  modified:
    - repos/safe_governance/src/Entity/GovernanceMemberChange.php
    - repos/safe_governance/src/Entity/GovernanceMemberChangeInterface.php
    - repos/safe_governance/src/Service/MembershipBatcher.php
    - repos/safe_governance/src/Service/HostPowerCheck.php
    - repos/safe_governance/safe_governance.module
    - repos/safe_governance/safe_governance.services.yml
    - repos/safe_governance/tests/src/Kernel/HostPowerCheckTest.php
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.module
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.routing.yml
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.libraries.yml
    - repos/safe_governance/modules/safe_governance_group/src/Controller/VotesController.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/SetupProgressTest.php
decisions:
  - "D-33 is built as the resolved queue fallback: with 'Add new members to the approval list automatically' on, a join with a linked wallet makes a selected add_member row (new_members_setting); off, an unselected one (joined). No eligibility module, claims hatter or Roles scope: only the top-hat wearer (the Safe) mints <top>.1, and a mint on a Drupal membership fact would hand the host power over who votes (Ostrom 7)."
  - "The leaver row is a fifth change value, remove_member_and_proposer, in the proposer exclusive set. MembershipBatcher expands it to both Hats removals, so one checkbox removes both roles in one batch (D-28 amendment)."
  - "Batch state lives on the member change rows (status batched, batch reference, step_detail), not on the voting record, whose step_detail SetupRunner owns."
  - "MembershipRunner::propose() is the one entry point for a batch; the form calls it. It refuses a second batch while one is in progress. The batch goes through SSA createServerBuilt() with MULTI_SEND_CALL_ONLY, which also refuses a non-canonical registry MultiSendCallOnly (the 25-18 canonical check)."
  - "advance() sends only when the chain's threshold of current owners signed (read through SafeReader, not the stored threshold), with signatures sorted by owner; the relayer is asked for sponsorSafeExecution and nothing else. Done needs SSA's receipt check (CONFIRMED) and every Hats read to agree (adds worn, removals not worn). A failed or cancelled batch puts its rows back, selected, with step_detail batch_failed."
  - "Withdraw deletes an unsent batch when nothing waits behind its nonce, so the next batch reuses it; otherwise it cancels it and asks SSA createNonceFiller() for the no-op at that nonce (the GT 21-30 rule). A sent batch can't be withdrawn."
  - "SignerSync reads every fact before writing: a new signer who already wears the proposer hat gets no row, because a mint to a wearer reverts the whole batch."
  - "Group managers keep the proposer role through hook_safe_governance_keeps_proposer_role(), which safe_governance_group answers; 'given the role on this page' is the last done proposer row for the address being an organizer's add_proposer."
  - "The organizers' email goes only for rows the group's settings selected (ChangesNotice::SETTING_REASONS); rows an organizer adds on V8 (reason organizer) send nothing. The email holds no date or time, so there is nothing to put in the recipient's timezone."
  - "Leaving withdraws a still-waiting join or proposer grant for that member (not a batched one)."
  - "25-19 follow-up (inbox answer 5): HostPowerCheck::unreadFact() maps check_failed to the voting setup and host_unknown alone to the approvers; V7 and V1 show \"Couldn't check the group's voting setup right now.\" or the approvers line accordingly."
metrics:
  duration: "2026-11-08, one executor"
  completed: 2026-11-08
actuals:
  tokens: 56500
  tasks: 3
  commits: 0
plan_head_before: "fresh3 38ab11a; safe_governance cb33619"
plan_head_after: "fresh3 38ab11a; safe_governance fbfa642"
module_commits: 8
requirements-progress: "GOV-01, UX-01 and GAS-01 advance: joining a group now leads to a member role only through the fund's own approval and a sponsored send, never minted by the host. Not marked complete here: the live run is 25-28's judge, and the lane may run only the ROADMAP verb."
---

# Phase 25 Plan 20: Approve New Members Summary

Group membership now becomes a vote only through the group fund's own approval. A join, a newly linked wallet, a departure, a group-manager role change or a signer change becomes a waiting row on "Approve new members" (V8). Organizers approve the selected rows as one batch; the fund's owners sign it; the community's relayer sends it; and a row is done only when the receipt and the Hats reads agree. The host never mints, removes or changes a role.

## Where the work landed

The plan's precondition asks for Phase 21 to be ticked in ROADMAP.md, and it isn't. This plan ran under the orchestrator's ORCH-INBOX answer (a) to "25-14: the Phase 21 precondition fails as written", which covers 25-16 and later, as 25-14 to 25-19 did.

Everything is in safe_governance `1.0.x`. No fresh3 code commit, so nothing new joins the HOLD list. No SSA, group_treasury, gas_sponsor or relayer file was edited.

## What was built

**Task 1, the tracer: join to vote, end to end (kernel).**
- `MembershipRunner::propose()` builds one batch with MembershipBatcher (batchMintHats for additions, setHatWearerStatus(hat, wearer, false, true) for removals) inside a DelegateCall to the canonical MultiSendCallOnly, stored through SSA `createServerBuilt()` (D-16). The rows become batched.
- Owners sign it through SSA's sign route, which checks each signature with SignatureVerifier.
- `advance()`, from cron through queue `safe_governance_membership`, sends it through `sponsorSafeExecution` once the chain threshold of current owners signed, then records the receipt through SSA's ReceiptStatusUpdater. Done needs the receipt and the Hats reads to agree. A status-0 receipt returns the rows, selected, with step_detail batch_failed.
- The membership hooks for both Group hook names route into `_safe_governance_group_membership_change()`, whose try/catch logs the exception class only.
- Tracer gate: Task 1's verify ran again after GREEN and passed before Task 2 started.

**Task 2, the queue rules.**
- No wallet, nothing; a wallet linked later queues the member in every group with ready voting (hook_user_update).
- Leaving queues a removal only for a wearer; a non-signer who also wears the proposer hat gets one row removing both; a signer keeps the proposer role while a signer. A waiting join is withdrawn.
- Already wearing, a duplicate event, or voting not ready: nothing.
- D-33: selected rows and the organizers' email "Changes to approve in ‹group›", once per organizer per group per hour (flood); members get nothing.
- D-34: group manager role gained or lost under the proposer-role rule: selected add_proposer (became_manager) or remove_proposer (stopped_manager), skipping signers and roles given on V8; none under any_member.
- SignerSync (D-28 amendment): chain owners against owners_seen; selected became_signer and stopped_signer rows; owners_seen moves only after the rows are saved; a failed read changes nothing.

**Task 3, V8 and the V1 notice.**
- `/group/{group}/votes/members`, organizers only, as specified in 25-UI-SPEC V8: intro with "Needs k of n", the waiting table, reason lines, "Select all ‹n›", the zero-one-many primary, the empty submit error, the batch in progress with its badge and "Approve these changes", "You can approve more changes once these are done.", "Withdraw these changes" (modal confirm), "Who can propose", the two collapsed lists and the read-failure warning, the empty card, the failed-batch alert.
- Dates use GovernanceDates' Short format in the viewer's timezone, with the timezone cache context (D-30).
- V1 "Changes waiting" for organizers.

**25-19 follow-up (orchestrator inbox answer 5, coordinator message).** After setup, an outage reads "Couldn't check the group's voting setup right now."; the approvers line stays only where the approvers are what wasn't read.

## Commits

| Repo, branch | Commit | What |
|---|---|---|
| safe_governance 1.0.x | fe8767c | test(25-19 follow-up): an outage after setup names the voting setup, failing first |
| safe_governance 1.0.x | c090af4 | feat(25-19 follow-up): "Couldn't check the group's voting setup right now." |
| safe_governance 1.0.x | 629d590 | test: Task 1 RED, join to vote end to end |
| safe_governance 1.0.x | dd5440b | feat: Task 1 GREEN, member roles via Safe-approved, sponsored batches |
| safe_governance 1.0.x | fd43eb4 | test: Task 2 RED, queue rules, setting, managers, signers |
| safe_governance 1.0.x | 74ce232 | test+feat: Task 2 GREEN |
| safe_governance 1.0.x | a893470 | test: Task 3 RED, V8 |
| safe_governance 1.0.x | fbfa642 | feat: Task 3 GREEN, V8 Approve new members |
| fresh3 main | the docs commit that adds this file | docs: this summary, the ROADMAP tick and the resume row |

`commits: 0` is `git rev-list --count 38ab11a..38ab11a` in fresh3, measured when this file was written: no fresh3 code commit. The docs commit that carries this file comes after. Module commits are under `module_commits` (`git -C repos/safe_governance rev-list --count cb33619..fbfa642` = 8). Nothing was pushed.

## Verification

Every PHPUnit run used `DDEV_NETWORK=ddev-fresh3-p25_default`, `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built` and `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`.

- The plan's verify commands, as written:
  - Task 1: `--filter MembershipRunnerTest repos/safe_governance/tests`: OK, 7 tests; `--filter MembershipQueueTest` on the submodule: OK (1 test at Task 1, 12 at Task 2). Re-run after GREEN as the tracer gate: passed.
  - Task 2: MembershipQueueTest OK, 12 tests, 581 assertions; SignerSyncTest OK, 7 tests, 175 assertions.
  - Task 3: the submodule suite OK, 91 tests, 4,943 assertions (was 66); `--filter GuardTest`: OK, 7 tests.
- Full suites after the last commit:
  - safe_governance with its submodule: OK, 453 tests, 9,905 assertions (was 413).
  - gas_sponsor: OK, 66 tests (unchanged; no gas_sponsor file was edited).
  - localnodes_web3: OK, 22 tests.
  - safe_governance JS: `node --test repos/safe_governance/tests/js/*.test.mjs`: 18 pass, 0 fail.
  - SSA was not run: no SSA file changed.
- phpcs (Drupal, DrupalPractice; php, module, inc, install, yml, twig, js) over all of safe_governance: no output. phpstan level 6 with safe_governance's phpstan.neon: no errors.
- Acceptance criteria:
  - The relayer is asked only for sponsorSafeExecution in the flow (MembershipRunnerTest asserts the fixture's intents list is exactly that).
  - The only queueing of `remove_member` in the submodule is `MembershipQueue::left()` (read the module: the other mentions are the change label and an open-row check).
  - Every automatically created row is a waiting GovernanceMemberChange; MembershipQueue, SignerSync and ChangesNotice never call MembershipBatcher or gas_sponsor, and the fixture's call log stays empty in MembershipQueueTest and SignerSyncTest.
  - V8 offers no control that removes a current member's vote, and signers and group managers have no "Remove ‹name›'s proposing" button (ApproveMembersFormTest).
- The relayer and the forks were not started; every verify here uses the kernel fixtures. DDEV was started for the tests and is stopped at the end.

## Deviations from Plan

### Orchestrator rulings and scope

1. **Phase 21 precondition:** run under ORCH-INBOX answer (a), as above.
2. **25-19 follow-up added mid-plan** (coordinator message, inbox answer 5): one RED/GREEN pair, fe8767c and c090af4.
3. **Files beyond the plan's list:**
   - safe_governance: `GovernanceMemberChange(Interface).php` (the combined leaver change, step_detail, status constants), `MembershipBatcher.php` (expands the combined row), `MembershipBatchException.php`, `safe_governance.api.php`, the tests-only module `safe_governance_proposer_fixture` (SignerSyncTest needs a group-manager answer without the Group stack), `HostPowerCheck.php` and its test (the follow-up).
   - safe_governance_group: `safe_governance_group.services.yml`, `MembershipQueue.php`, `ChangesNotice.php`, `MembersAutocompleteController.php`, `SetupProgressTest.php` (the follow-up).

### Auto-fixed issues and test-harness changes (no assertion weakened)

1. **[Rule 3] SSA reads the fund again after a confirmed send** (chain wins), so the runner test's canned chain answers `eth_getBalance`.
2. **[Rule 1] A hook failure can log more than one line.** Group saves the account alongside a membership, so the user-update hook also runs. The test checks each logged line names only the class, instead of exactly one line.
3. **Singular email line.** The first email goes at the first selected row, so it reads "1 change is waiting…"; the test asserts that form.
4. **Programmed form submissions** post the pressed button's label and NULL for unchecked boxes, as a browser does; otherwise Drupal falls back to the default value of a pre-selected row.
5. **The page title is Title Case** ("Approve New Members", 22 Part 6) and is checked on the route; the form does not repeat it as a heading.
6. **phpcs and phpstan:** a test method name, nullable reads, a deprecated Group membership loader replaced by `GroupMembership::loadByUser()` and `$group->getMembers()`.

## Copy with no UI-SPEC source (open question 2)

- Email body, singular: "1 change is waiting for organizers to approve in ‹group›, for example ‹name›: ‹change›."
- V1 notice, singular: "1 change is waiting for organizers to approve."
- V8 lists, singular: "1 member can't be approved yet because they haven't connected a wallet. They show above once they do." / "1 member can vote."
- Withdraw modal, singular: "Withdraw this change?"
- A signer with no account here, in the table, the batch list and the email: "an approver without an account here" (from the 25-18 approver copy).
- V8 when voting isn't ready: "Voting isn't set up yet" / "Members can be approved here once group voting is set up." + "Open voting setup".
- V8 errors: "Choose a member who can vote." / "‹name› can already propose." / "Something went wrong on our side, so the changes weren't sent for approval. Try again in a minute." / "These changes were already sent, so they can no longer be withdrawn."
- Batch line with no proposer account: "an organizer".
- Fee-limit and relayer refusal on a batch are recorded (step_detail cap or refused) but V8 shows no line for them yet.

## Known Stubs

| File | Stub | Owner |
|---|---|---|
| ApproveMembersForm (batch section) | step_detail cap and refused are stored on the batched rows but not shown; V7's fee-limit copy needs the relayer's until time, which the runner doesn't store for batches | 25-29, or a follow-up if the orchestrator wants it now |
| js/approve-members.js | No node:test yet (setup-approve.js and known-steps.js have them) | 25-29 |

The broken-windows ledger was not written: the lane rules allow only the ROADMAP verb.

## Threat model

- **TM-122** (host mints or removes roles): every role change runs inside the owner-signed batch; MembershipRunnerTest asserts the relayer's call log holds only sponsorSafeExecution, and MembershipQueueTest and SignerSyncTest assert it stays empty until organizers approve.
- **TM-123** (an organizer removes a current vote): no V8 control removes a vote (asserted); `remove_member` is queued only by the leave hook.
- **TM-124** (two votes through two addresses): one member role per linked address; already-wearing and duplicate rows are skipped.
- **TM-125** (a batch shown done without proof): done only after the receipt check and the Hats reads agree (asserted both ways).
- **TM-155** (automatic rows give power): automatic rows are only waiting entries; nothing batches or sends before organizers approve.
- **TM-156** (ex-signer keeps the proposer role): the accepted window until organizers approve the selected "Remove their proposing" row.

## Threat Flags

| Flag | File | Description |
|---|---|---|
| threat_flag: new-json-route | repos/safe_governance/modules/safe_governance_group/src/Controller/MembersAutocompleteController.php | GET /group/{group}/votes/members/autocomplete, organizers only (manage group voting). Answers member names and user ids of members who can vote; reads the chain, at most ten matches; a read failure answers []. |
| threat_flag: email | repos/safe_governance/modules/safe_governance_group/src/ChangesNotice.php | Organizers' notice email, flood-limited per organizer and group; names one member and one change. |

## Decisions for later plans

- **25-21:** V1 shows "Changes waiting" right after the host alert; V1's cache carries `governance_member_change_list`.
- **25-22 / 25-23:** the proposer role is the proposer hat; V8 is where it is granted and removed. `ChangesNotice::changeLabel()` holds the change names.
- **25-25:** `HostPowerCheck::unreadFact()` says which fact an outage left unread.
- **25-26 / 25-29:** ApproveMembersFormTest shows how to put up each V8 state. Add a node:test for approve-members.js.
- **Lane site schema:** GovernanceMemberChange gained the base field `step_detail` and the change value `remove_member_and_proposer`. Kernel tests install the schema fresh, but the lane's installed DDEV site doesn't have the column yet. Before V8 is used live on fresh3-p25, reinstall safe_governance there (or apply the entity definition updates); no `hook_update_N()` (CLAUDE.md).
- **Known limit (25-19 inbox question 2, SSA, after this plan):** after a batch with a status-0 receipt, SSA's next nonce still counts the failed row, so the next batch is stored one nonce too high until the SSA fix lands. MembershipRunner's docblock says so.

## Open questions (for the orchestrator)

1. **Inbox answer 5, how "approvers" is read.** `unreadFact()` shows the approvers line when only host_unknown is set. After setup, an owners-read failure almost always also fails the Hats reads (check_failed), so in practice the approvers line now shows only when the relayer's own status can't be read, where the owners were read and the host's account wasn't. (a) Keep it; (b) show the setup line for every outage after setup. Recommendation: (b) if you read "approvers" literally; it is a one-line change in `unreadFact()`.

2. **Copy with no UI-SPEC source** (list above). (a) Accept as written; (b) give other wording. Recommendation: (a).
3. **Fee limit and relayer refusal on V8.** The runner records them on the batch, but V8 shows nothing, because V7's fee-limit line needs an until time. (a) Store the relayer's until time for batches and show V7's copy on V8 in 25-29; (b) show it now with a plain line and no time. Recommendation: (a).

## Self-Check: PASSED

- Every created file listed under key-files exists.
- `git -C repos/safe_governance merge-base --is-ancestor` confirms fe8767c, c090af4, 629d590, dd5440b, fd43eb4, 74ce232, a893470 and fbfa642 on `1.0.x`.
- Each RED commit comes before its GREEN commit.
- safe_governance is clean. In fresh3, `.planning/config.json` and `tests/e2e/fork/forks.json` stay uncommitted, as the lane rules say.
