---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 24
subsystem: safe-governance-drupal
status: complete
tags: [safe_governance, safe_governance_group, gas_sponsor, v4, carry-out, reality, gov-02, gov-04, ux-01, gas-01, d-04, d-06, d-09, d-29, d-30, d-32, tm-135, tm-136, tm-137]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-07 relayer Reality add/answer/execute; 25-10 gas_sponsor intents; 25-12 PassRule; 25-13 HubClient::finalizeScores, ProposalSync; 25-14 R2 ReceiptVerifier::event(); 25-16 RealityModuleCodec; 25-18 known-steps template; 25-19 SetupRunner pattern, GovernanceDates; 25-21 payment rows, isOutsidePayment(); 25-23 module_tx and tx_hash at publish
provides:
  - safe_governance service safe_governance.execution_pipeline (Service\ExecutionPipeline advance(), retry(), carriedOutHere(); DETAIL_* low_balance, cap, refused, mismatch, unread, unknown; WORKING)
  - safe_governance queue safe_governance_execution (Plugin\QueueWorker\ExecutionStepWorker), fed by hook_cron
  - governance_proposal base field execution (map) and GovernanceProposalInterface::getExecution()
  - ProposalSync::refresh(record, mirror) (GET /scores plus one read, written as the sync writes)
  - RealityModuleCodec QUESTION_IDS, QUESTION_COOLDOWN, MINIMUM_BOND, questionIds()
  - safe_governance_group service safe_governance_group.carry_out_panel (CarryOutPanel applies(), status(), build())
  - safe_governance_group routes safe_governance_group.carry_out_status (GET /group/{group}/votes/{governance_proposal}/carry-out-status) and safe_governance_group.carry_out_retry (POST .../carry-out-retry, methods [POST], CSRF header), CarryOutStatusController
  - safe_governance_group library carry-out (js/carry-out.js); known-steps.js keyed refresh for the carry-out panel
  - gas_sponsor_fixture scenarios reality_ok, reality_cap, execute_failed; QUESTION_KEY, START_HASH, ANSWER_HASH, EXECUTE_HASH, EXECUTE_FAILED_HASH
  - hub fixture scenarios execution_final, execution_pending, execution_still_pending (synthetic)
  - 25-23 follow-up: V5 'Confirm in your wallet' button; js/propose.js asks the wallet only from its click
affects: [25-25 (V9 wrong-result alert for on_hold organizers; events feed for escalation), 25-27 (live judge walks this pipeline), 25-28 (lane and new sites reinstall safe_governance for the execution field), 25-29 (a11y over V4, the GET-through-_method routes question)]
tech-stack:
  added: []
  patterns:
    - proof first, send only what is missing, repeated stops save nothing (25-19's runner pattern) applied to a proposal mirror
    - carried_out set in exactly one place, after the server reads the receipt
    - a POST-only JSON route is declared with methods [POST]; the _method requirement alone still matches GET
key-files:
  created:
    - repos/safe_governance/src/Service/ExecutionPipeline.php
    - repos/safe_governance/src/Plugin/QueueWorker/ExecutionStepWorker.php
    - repos/safe_governance/tests/src/Kernel/ExecutionTestBase.php
    - repos/safe_governance/tests/src/Kernel/ExecutionPipelineTest.php
    - repos/safe_governance/tests/src/Kernel/FinalizeScoresTest.php
    - repos/safe_governance/tests/src/Kernel/ModuleReceiptTest.php
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/execution_final.json
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/execution_pending.json
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/execution_still_pending.json
    - repos/safe_governance/modules/safe_governance_group/src/CarryOutPanel.php
    - repos/safe_governance/modules/safe_governance_group/src/Controller/CarryOutStatusController.php
    - repos/safe_governance/modules/safe_governance_group/js/carry-out.js
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/CarryOutPanelTest.php
    - repos/safe_governance/tests/js/carry-out.test.mjs
    - repos/gas_sponsor/tests/src/Kernel/RealityScenariosTest.php
  modified:
    - repos/safe_governance/safe_governance.module
    - repos/safe_governance/safe_governance.services.yml
    - repos/safe_governance/src/Codec/RealityModuleCodec.php
    - repos/safe_governance/src/Entity/GovernanceProposal.php
    - repos/safe_governance/src/Entity/GovernanceProposalInterface.php
    - repos/safe_governance/src/Service/ProposalSync.php
    - repos/safe_governance/modules/safe_governance_group/src/Controller/ProposalController.php
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.routing.yml
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.services.yml
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.libraries.yml
    - repos/safe_governance/modules/safe_governance_group/js/known-steps.js
    - repos/safe_governance/js/propose.js
    - repos/safe_governance/modules/safe_governance_group/src/Form/ProposalFormBase.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/ProposalCreateTest.php
    - repos/safe_governance/tests/js/propose.test.mjs
    - repos/gas_sponsor/tests/modules/gas_sponsor_fixture/src/FixtureSponsor.php
decisions:
  - "The pipeline works on the proposal mirror's execution_state (25-11's list): none and waiting_final (count), passed (start), reporting (answer), safety_check, on_hold and escalated (wait, re-read every run), sending (receipt), and the terminal carried_out, failed (waits for retry()) and not_passed. A decision stops at passed. A payment with no tx_hash or module_tx, or isOutsidePayment()'s batch shape, is never started."
  - "Finalize: from voting_end + 60 s, a pending count gets ProposalSync::refresh() (GET /scores, then one read, written as the minute sync writes it) and waits at waiting_final; the relayer is asked nothing until the count is final (TM-136)."
  - "TM-137 before any send: codec txHash of the stored module_tx (index 0) equals the stored tx_hash and the module's getTransactionHash(); buildQuestion() equals the codec's question; the question id computed from the group's own settings (registry template, record arbitrator, the record's safety check or test override, the module's minimumBond(), registry Reality.eth, the module, nonce 0) equals getQuestionId(question, 0). Proof first: questionIds(keccak(question)) equal to it means started (never started again); non-zero and different is a mismatch. The relayer's reported question id must equal it too, or nothing more is sent (detail mismatch)."
  - "Reporting moves to the safety check once questionIds() holds the id; the answer is posted only if Reality.eth's getFinalizeTS() is 0. In the safety check, isPendingArbitration() is escalated, a best answer other than yes is on_hold, and only isFinalized() with finalize time + questionCooldown() < now (strict, the module's rule) and a fresh balance read (eth_getBalance, or the token's balanceOf) of at least the amount sends execute(chain, safe, proposal, 0)."
  - "carried_out is set in one place: sending(), after ReceiptVerifier::event(network, hash, fund, EXECUTION_FROM_MODULE_SUCCESS_TOPIC, module as a topic word) is CONFIRMED and, for a token payment, the receipt read here holds the token's Transfer from the fund to the recipient for the amount. FAILED (status 0) is failed with reverted TRUE. Anything else keeps sending with detail unread."
  - "retry(): only a failed payment with reverted; the execute hash moves to failed_hashes and the payment goes back to the safety check, then advance() runs at once, so the organizer's one click re-reads the checks and asks the relayer once more. Cron never retries."
  - "The V4 panel maps states to steps: none to reporting is step 2, safety_check, on_hold and escalated step 3 (low_balance shows at step 4), sending and failed step 4, carried_out all done. A problem is an alert in the step row (icon-warning) with the organizers' extra; detail unread keeps the step current and replaces its line with 21's waiting copy. The step-3 line appears once the finalize time is read."
  - "Payment Short ID on Carried out is the execute transaction hash, with the copy label 'Copy ID for the payment'."
  - "The 30-second refresh reuses known-steps.js: a carry-out panel reads drupalSettings.safeGovernance.carryOut, is replaced when the server's key changes (a problem on the same step included), announces step changes only, never reloads, and stops when done. The page gets a visually hidden polite live region beside the panel."
  - "The retry route is declared 'methods: [POST]', and the controller answers 405 to anything else: with only the _method requirement, Drupal lists GET too, and CsrfRequestHeaderAccessCheck lets safe methods through."
metrics:
  duration: "2026-11-08, one executor, about 19:00 to 23:40 UTC with a usage-limit pause"
  completed: 2026-11-08
actuals:
  tokens: 52000
  tasks: 3
  commits: 1  # fresh3: the docs commit only; module_commits counts the module repos
plan_head_before: "fresh3 e13ec99; safe_governance dd68e21; gas_sponsor cd394ac"
plan_head_after: "fresh3: the docs commit that adds this SUMMARY (parent e13ec99); safe_governance 2db8c0c; gas_sponsor 0ddeaaa"
module_commits: 10
requirements-progress: "GOV-04 and UX-01 advance: a passed payment is carried out with every step sent by the community and shown carried out only from the server's receipt read. GAS-01 advances through the sponsored Reality sends. Not marked complete: the daily check (25-25) and the live judge (25-27) remain, and the lane may run only the ROADMAP verb."
---

# Phase 25 Plan 24: Carrying Out a Passed Payment (V4) Summary

A passed payment now goes out of the group fund through the group's Reality module with nobody asked to confirm anything: cron asks the community's relayer to start the question, post the answer and, once the safety check and the cooldown are over and the fund holds enough, carry it out. Drupal shows "Carried out" only after it reads the receipt itself and finds the fund's carried-out event naming the module (plus the token transfer for a token payment). Members and organizers follow it on the proposal page in the V4 panel, refreshed every 30 seconds.

## Where the work landed

All code is in safe_governance `1.0.x` and gas_sponsor `1.0.x`, not pushed. No fresh3 code commit, so nothing new joins the 25-28 HOLD list. No file in repos/safe_smart_accounts, repos/group_treasury, repos/siwe_login or the relayer was edited; the SSA nonce code is untouched (no Safe transaction is created here).

**Precondition.** Met as written: ROADMAP line 69 reads `- [x] **Phase 21: ...** (completed 2026-11-08)`, 21-47-SUMMARY.md and 25-14-SUMMARY.md exist, and SSA's `ReceiptVerifier::event()` with `Selectors::EXECUTION_FROM_MODULE_SUCCESS_TOPIC` is on the lane's SSA branch.

| Work | RED | GREEN |
|---|---|---|
| 25-23 follow-up (orchestrator Q5 b): wallet only from a click | safe_governance 088f83b | ede2702 |
| Fixture scenarios reality_ok, reality_cap, execute_failed | gas_sponsor 40af743 | 0ddeaaa |
| Task 1 (tracer): final count to Carried out, proven by the receipt | safe_governance 50f9c0b | d3dadde |
| Task 2: finalization, receipt proof, carry-out problems | ed223ba | 5b90174 |
| Task 3: V4 panel, refresh, organizer retry | dd98b44 | 2db8c0c |

## What was built

**25-23 follow-up.** The page that comes back after a successful proposal submit shows "Confirm in your wallet" as its one primary (a plain button; "Publish proposal" stays as a default button to save edits). js/propose.js fetches the message from GET /votes/publish/message and asks the wallet only from that click, so popup and embedded wallets (WaaP) work. A refused prompt can be retried by clicking again. 25-23's message and envelope checks are unchanged. vote.js already prompts only inside its click listeners (js/vote.js line 342), so it needs no change.

**Task 1, the tracer.** With cron and an advancing clock, a passed payment (For 2, Against 0, Abstain 1, quorum 2) moves none, passed, reporting, safety_check, sending, carried_out. The fixture logs startExecution(11155111, fund, proposal, [tx_hash]), postAnswer(11155111, fund, proposal) and execute(11155111, fund, proposal, 0), in that order. Execute is not asked for at finalize time + cooldown exactly, and is asked one second later. The question id equals the codec's computation and the module's getQuestionId and questionIds answers. The three hashes, the finalize time and the carried-out time are on the record. Cross-check failures (the module's question id, its transaction hash, the relayer's reported id) send nothing more. Tracer gate: ExecutionPipelineTest 7 OK, gas_sponsor 71 OK and the full safe_governance suite 546 OK before Task 2.

**Task 2.** FinalizeScoresTest, ModuleReceiptTest and six more ExecutionPipelineTest cases, as listed under decisions.

**Task 3.** The V4 panel on V2, between the vote region and the results, the members' status route, the organizers' retry route and the browser refresh and retry.

## Tests and checks

All PHPUnit runs used `DDEV_NETWORK=ddev-fresh3-p25_default`, `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built` and `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`.
- Plan verifies: Task 1 `--filter ExecutionPipelineTest` OK and gas_sponsor OK; Task 2 `--filter 'FinalizeScoresTest|ModuleReceiptTest|ExecutionPipelineTest'` 24 OK; Task 3 CarryOutPanelTest 10 OK inside the full runs below.
- Full suites after 2db8c0c: safe_governance with its submodule OK, 573 tests, 15,855 assertions (538 at 25-23; +1 ProposalCreateTest, +13 ExecutionPipelineTest, +5 FinalizeScoresTest, +6 ModuleReceiptTest, +10 CarryOutPanelTest). gas_sponsor OK, 71 tests, 755 assertions (66 at 25-23; +5 RealityScenariosTest). SSA not touched, so not re-run.
- JavaScript, `node --test repos/safe_governance/tests/js/*.test.mjs`: 67 pass, 0 fail (58 at 25-23; +3 propose follow-up, +6 carry-out).
- phpcs (Drupal, DrupalPractice; php, module, inc, install, yml, twig, js) over safe_governance and gas_sponsor: no output.
- phpstan level 6 with each module's phpstan.neon: no errors.
- Acceptance: `grep -n "'carried_out'" repos/safe_governance/src/Service/ExecutionPipeline.php` shows one move to carried_out, in sending(), after the CONFIRMED check; FinalizeScoresTest and ModuleReceiptTest exist by those names; CarryOutPanelTest asserts no button for members in any state.

## TDD gate compliance

Every pair is RED then GREEN, each committed as soon as it ran.
- Follow-up RED (088f83b): 4 JS failures, the kernel case failing on the missing button.
- gas_sponsor RED (40af743): 4 errors on the missing constants and scenarios.
- Task 1 RED (50f9c0b): every case errored on the missing worker and service.
- Task 2 RED (ed223ba): 10 failures; the other 14 cases passed at RED because they cover Task 1 behaviour or guards (nothing before end + 60 s, a final loss, a passed decision, receipt cases that stay sending).
- Task 3 RED (dd98b44): 9 kernel failures or errors and 6 JS failures; testNoPanel passed at RED (no panel existed yet, and the outside note was 25-21's).

Test edits after a RED commit, none weakening an assertion:
- ExecutionPipelineTest fee limit: the fixture logs refused sends too, and the canned chain reads that log, so the test clears the log after the refused runs; it now also asserts the refused start is asked again on the next run.
- CarryOutPanelTest: the record is saved as a member who may see the fund (the base's reference check), and role reads answer "no role" for the open-vote case; the retry route test also asserts GET is refused (405) and changes nothing.
- carry-out.test.mjs: the posted body is compared as JSON, because it comes from the script's own realm.

## Deviations from Plan

### Auto-fixed issues

**1. [Rule 3] The mirror had nowhere to keep the carry-out proof.** governance_proposal gains a base field `execution` (map) with getExecution(): question_id, reported_question_id, start_hash, answer_hash, execute_hash, failed_hashes, finalize_ts, detail, until, balance, reverted, carried_out_at. No hook_update_N (CLAUDE.md): lane sites reinstall safe_governance.

**2. [Rule 3] The sponsor seam's signatures differ from the plan's wording.** The plan writes `postAnswer(questionId)` and `execute(proposalId, [tx_hash], module_tx, 0)`; gas_sponsor's interface is `postAnswer(chain, safe, proposal)` and `execute(chain, safe, proposal, ?tx_index)`. The interface was kept (changing it would drag the relayer in). TM-137 is met by the cross-checks before each send and the relayer's own reads.

**3. [Rule 2, security] POST-only retry route.** A route with only the `_method: 'POST'` requirement still lists GET, and the CSRF header check lets GET through. The retry route uses `methods: [POST]` and the controller refuses other methods. The same pattern exists on four older routes (question 1).

**3b. Relayer answers, mapped as SetupRunner maps them.** SponsorCapReachedException is cap (with until), SponsorRefusedException is refused, and everything else (SponsorConflictException, the already-sent or trial-run-failed answer, and SponsorUnavailableException, nothing sent) is unknown; the next run's proof-first read settles an already-sent step. A refused or fee-limited step never moves the state on.

**4. Files outside the plan's list.** ExecutionTestBase (shared canned world), ProposalSync::refresh(), RealityModuleCodec constants, CarryOutPanel (the builder the controller and page share), the carry-out library and js/carry-out.js, the known-steps.js carry-out mode, the JS test, two more synthetic hub scenarios, gas_sponsor's RealityScenariosTest.

**5. Not used here, by design.** No Safe transaction is created (addProposal, submitAnswer and executeProposalWithIndex are the relayer's sends to the module; execTransactionFromModule doesn't use the Safe nonce), so SSA's ReceiptStatusUpdater, createServerBuilt() and D-16 aren't involved, and the SSA nonce code is untouched. The voting record isn't saved, so safe_governance.record_writer isn't used; the mirror is saved as ProposalSync saves it. The balance is read directly (eth_getBalance or the token's balanceOf) rather than through BalanceReader, which reads every registry token.

**6. Panel placement.** The UI-SPEC lists V4 after Results; the dispatch's hand-off puts it between the vote region and the results, which binds.

### Not done as planned
- None.

## Copy with no UI-SPEC source (flagged)

- A failure the receipt didn't prove (failed without reverted): "The payment didn't go through." (never "No money moved").
- detail refused: V7's lines from 25-19, "The community's network fee account refused this step, so nothing was sent." / organizers "Tell whoever looks after your community's site."
- detail mismatch reads as V4's "Something went wrong on our side, and nothing was sent. We'll try again."
- Carried out with no recorded time: "The payment went out."
- A refused retry, in the live region: V4's "Something went wrong on our side, and nothing was sent. We'll try again."
- The Short ID's copy label: "Copy ID for the payment".
- V5: "Confirm in your wallet" (the orchestrator's wording) as the button label.

## Threat model

- TM-135: carried_out only after ReceiptVerifier::event() CONFIRMED (the fund's event naming the module) and, for tokens, the Transfer from the fund to the recipient for the amount; the relayer's answers are never proof (ModuleReceiptTest).
- TM-136: nothing is sent while the count is pending; the sequencer is asked from end + 60 s (FinalizeScoresTest).
- TM-137: the stored module_tx is checked against the stored hash and the module's views before the start; the relayer's reported question id must match; execute names index 0 of the stored hash.

## Threat Flags

| Flag | File | Description |
|---|---|---|
| threat_flag: new-json-route | modules/safe_governance_group/safe_governance_group.routing.yml | GET carry-out-status (members, reads only the mirror) and POST carry-out-retry (organizers, CSRF header, POST only, failed-and-reverted only). |

## Lane note

governance_proposal gains the execution field (as 25-22's votes and 25-23's tx_hash). Reinstall safe_governance on a lane site before carrying out live.

## Hand-offs

- **25-25:** on_hold shows members V4's line; the organizers' V9 wrong-result alert is yours. Escalation is read here from Reality.eth's isPendingArbitration(); the relayer's events feed may add more.
- **25-27:** the judge walks this pipeline live: confirm the relayer's reported question id equals the computed one, the cooldown boundary, and the receipt's ExecutionFromModuleSuccess topic word.
- **25-28:** the reinstall for the execution field.
- **25-29:** a11y over V4 in every state (CarryOutPanelTest's states), the live region and the retry button; question 1 below.

## Open questions

1. **Done after hand-back (follow-up above).** Four older POST routes also matched GET (verified on carry_out_retry before its fix; inferred for the four older routes from the same YAML pattern, not tested). setup_approve, setup_restart, vote and proposal_publish declare only `_method: 'POST'`, so Drupal lists GET too and the CSRF header check passes a GET. setup_restart reads no body, so a cross-site GET by a logged-in organizer restarts expired approvals; the others refuse a GET because they need a JSON body. Options: (a) a follow-up RED/GREEN pair now adding `methods: [POST]` to all four plus a route test; (b) leave it to 25-29. Recommendation: (a), small and security-relevant.
2. **The flagged copy above.** Options: (a) accept; (b) other wording. Recommendation: (a).
3. **Escalation source.** Escalated is read from Reality.eth's isPendingArbitration(). The relayer's 25-08 escalation (its own cap reached while challenging) only shows as on_hold until arbitration is requested. Options: (a) keep; (b) 25-25 also maps the relayer's escalation event to escalated. Recommendation: (b) in 25-25.

## Follow-up: POST-only routes (orchestrator ruling on question 1, after hand-back)

| Pair | RED | GREEN |
|---|---|---|
| Kernel route test (RouteMethodsTest) | ce02c99 | c079a02 |
| Shared guard (RouteMethodsGuardTest, orchestrator's addition) | 009d415 | c079a02 |

- **Sweep:** setup_approve, setup_restart, vote and proposal_publish (plus carry_out_retry, already fixed) are the only safe_governance or safe_governance_group routes with `_method: 'POST'` or `_csrf_request_header_token`. The core module has no routing file. GET routes with `_method: 'GET'` (setup_messages, setup_status, vote_message, proposal_message, carry_out_status) still list POST too; they read only and are outside the guard's rule.
- **GET really succeeded before the fix:** a kernel GET with `?_format=json` and an organizer's session matched setup_approve, setup_restart and vote and passed every access check, CSRF header check included. proposal_publish listed GET too, but the kernel probe's GET didn't match it (ResourceNotFoundException); its controller also needs a JSON body.
- **GREEN:** `methods: [POST]` on the four routes. Their controllers are reached only through these routes, so no 405 guard was added in them.
- **Guard:** reads every *.routing.yml in safe_governance and its submodules; a route with a POST `_method` or `_csrf_request_header_token` must declare methods without GET. It failed on exactly the four routes at RED (routing reverted to HEAD for that run). Its own test (testTheGuardBites) checks it catches three bad route shapes in a scratch routing file. SSA's routes are not touched (another agent's).
- **Checks after c079a02:** safe_governance with its submodule OK, 578 tests, 15,957 assertions (573 + 3 RouteMethodsTest + 2 RouteMethodsGuardTest); phpcs over safe_governance clean; phpstan level 6 no errors.

## Self-Check

Self-Check: PASSED. The eight safe_governance commits (088f83b, ede2702, 50f9c0b, d3dadde, ed223ba, 5b90174, dd98b44, 2db8c0c) are ancestors of 1.0.x HEAD 2db8c0c and the two gas_sponsor commits (40af743, 0ddeaaa) of 1.0.x HEAD 0ddeaaa; both working trees are clean. Every created file listed exists. repos/safe_smart_accounts, repos/group_treasury and repos/siwe_login have no changes from this plan. `grep -n "'carried_out'" src/Service/ExecutionPipeline.php` finds one line (434), in sending().
