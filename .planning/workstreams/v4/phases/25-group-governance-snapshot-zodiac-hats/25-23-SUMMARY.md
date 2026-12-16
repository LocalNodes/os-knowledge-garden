---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 23
subsystem: safe-governance-drupal
status: complete
tags: [safe_governance, safe_governance_group, v5, propose, eip-712, d-06, d-16, d-28, d-29, d-30, d-34, gov-03, gov-04, ux-01, tm-132, tm-133, tm-134]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-12 TypedData (Proposal payload, typesJson); 25-13 HubClient, ProposalSync, the hub fixture; 25-15 R4 group_treasury.payment_builder; 25-16 RealityModuleCodec (txHash, crossCheckTransactionHash); 25-18 sign-typed-data.js; 25-19 GovernanceDates, HostPowerCheck::pausesProposals(); 25-20 MembershipQueue::wears(), readyRecord(); 25-21 V1 'Create a proposal' link, V2 page, GovernanceUi::isOutsidePayment(); 25-22 the VoteForwarder pattern and the app setting
provides:
  - safe_governance service safe_governance.proposal_builder (Service\ProposalBuilder forDecision(), forPayment(), message())
  - safe_governance service safe_governance.proposal_publisher (Service\ProposalPublisher publish(), reasonOf(); codes refused, wrong_account, not_proposer, rate_limited, hub, rejected, unavailable, mismatch) and Service\ProposalRefusedException
  - governance_proposal base field tx_hash and GovernanceProposalInterface::getTxHash(); PaymentTransaction refuses a decision with a tx_hash
  - library safe_governance/propose (js/propose.js)
  - hub fixture scenarios proposal_published, payment_published, proposal_refusals (all synthetic)
  - safe_governance_group routes safe_governance_group.proposal_new (/group/{group}/votes/new), .proposal_new_payment (/votes/new/payment), .proposal_new_decision (/votes/new/decision), .proposal_message (GET /votes/publish/message?draft=), .proposal_publish (POST /votes/publish?draft=, CSRF header)
  - safe_governance_group GovernanceAccess::accessPropose(), mayPropose(), PROPOSE
  - safe_governance_group ProposalChoiceController, Form\ProposalFormBase, Form\DecisionProposalForm, Form\PaymentProposalForm, ProposalPublishController
  - safe_governance_group services safe_governance_group.proposal_drafts (ProposalDrafts, PrivateTempStore collection safe_governance_group.proposal_draft) and safe_governance_group.published_notice (PublishedNotice, the V2 success alert once)
affects: [25-24 (carry out: module_tx and tx_hash are on the mirror at publish), 25-25 (the daily check compares a question's hash with the proposal's tx_hash), 25-27 (live proposal through the sequencer; confirm the 'validation failed' string), 25-28 (lane and new sites need a safe_governance reinstall for tx_hash), 25-29 (a11y over V5, the error alerts and the signing panel)]
tech-stack:
  added: []
  patterns:
    - a proposal is a signature, never a send; the server builds the message at the click, keeps it with the person's own draft, and forwards only an envelope whose message is exactly that one
    - a payment's module transaction is built by R4 and its hash is checked against the module itself before the message is offered for signing
    - access that reads the chain is never cached and fails closed
key-files:
  created:
    - repos/safe_governance/src/Service/ProposalBuilder.php
    - repos/safe_governance/src/Service/ProposalPublisher.php
    - repos/safe_governance/src/Service/ProposalRefusedException.php
    - repos/safe_governance/js/propose.js
    - repos/safe_governance/tests/src/Kernel/ProposalBuilderTest.php
    - repos/safe_governance/tests/js/propose.test.mjs
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/proposal_published.json
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/payment_published.json
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/proposal_refusals.json
    - repos/safe_governance/modules/safe_governance_group/src/Controller/ProposalChoiceController.php
    - repos/safe_governance/modules/safe_governance_group/src/Controller/ProposalPublishController.php
    - repos/safe_governance/modules/safe_governance_group/src/Form/ProposalFormBase.php
    - repos/safe_governance/modules/safe_governance_group/src/Form/DecisionProposalForm.php
    - repos/safe_governance/modules/safe_governance_group/src/Form/PaymentProposalForm.php
    - repos/safe_governance/modules/safe_governance_group/src/ProposalDrafts.php
    - repos/safe_governance/modules/safe_governance_group/src/PublishedNotice.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/ProposalCreateTest.php
  modified:
    - repos/safe_governance/safe_governance.services.yml
    - repos/safe_governance/safe_governance.libraries.yml
    - repos/safe_governance/src/Entity/GovernanceProposal.php
    - repos/safe_governance/src/Entity/GovernanceProposalInterface.php
    - repos/safe_governance/src/Plugin/Validation/Constraint/PaymentTransactionConstraintValidator.php
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.routing.yml
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.services.yml
    - repos/safe_governance/modules/safe_governance_group/src/Access/GovernanceAccess.php
    - repos/safe_governance/modules/safe_governance_group/src/Controller/ProposalController.php
decisions:
  - "The Proposal message is built when the browser asks for it, right after the server-checked submit: type basic, choices For/Against/Abstain, start = timestamp = now, end = start + the record's voting_period exactly, snapshot = eth_blockNumber now, discussion '', labels [], privacy '', app from safe_governance.settings:app, plugins '{}' for a decision. The builder's whole result (typed data, chain id, kind, module_tx, tx_hash) is kept with the person's own draft ('built'), because the click's time and block can't be rebuilt at publish."
  - "ProposalPublisher::publish() checks, before any hub call: envelope keys exactly {address, sig, data} and {domain, types, message}; address and message.from = the caller's linked account (else wrong_account); a 65-byte signature; the domain is the Snapshot domain, or it plus the network's chainId; types byte for byte typesJson('Proposal'); the message === the built one (so title, text, choices, block and payment can't change); the built message's sender is the caller; space and end − start are the record's now; the message is at most 900 s old and at most 60 s ahead. Then the envelope is forwarded as received."
  - "Hub refusals: no error string (no answer, no receipt) → hub; 'validation failed' → not_proposer (the 'minute or so' copy, Pitfall 5); any other string → rejected (generic copy); HubRateLimitedException → rate_limited. 'validation failed' is pinned from snapshot-sequencer writer/proposal.ts as recalled, not captured."
  - "HTTP answers: 400 refused, 403 no_wallet / wrong_account / not_proposer, 429 rate_limited, 502 hub / rejected, 503 unavailable (latest block or module unreadable), 500 mismatch and the copied JSON error trait."
  - "A payment's transaction comes from R4's toTransaction() at the message click, from the values the form checked with R4's validate(). forPayment() accepts only {to (EIP-55), value (whole units, decimal string), data, operation 0}; operation 1 is refused (D-16: this plan creates no Safe transaction, so createServerBuilt() isn't involved). The hash at index 0 is RealityModuleCodec::txHash(chainId, module, tx + nonce 0); the module's own getTransactionHash() is read over eth_call at 'latest' and must be equal, else mismatch (logged with the two hashes, the module and the network, never an amount or recipient)."
  - "The plugin is the sx shape the relayer and ProposalSync read: {safeSnap: {safes: [{network: registry snapshot_network_id, realityAddress: the record's module (EIP-55), multiSendAddress: registry multi_send, umaAddress: null, txs: [[{to, value, data, operation: '0', nonce: '0'}]]}], valid: true}}. A hub read of it keeps the mirror a payment with the same module_tx and tx_hash, and isOutsidePayment() stays FALSE (tested through ProposalSync)."
  - "The mirror is written at publish with kind, title, body, module_tx, tx_hash (payments only), author (EIP-55), voting_start/end, snapshot_block, choices, hub_state active, scores_state pending, scores 0/0/0, scores_total 0 and quorum from the record; an existing mirror with that hub id (a sync that won the race) is updated instead. If the mirror can't be saved, the publish still answers 200 and redirects to the Votes tab; the next read brings it in."
  - "Who may propose (D-28, D-34, TM-133): Group permission 'view group votes' and 'propose', then the linked account wears member_hat (any_member) or proposer_hat (proposer_hat) at 'latest' through MembershipQueue::wears(), then HostPowerCheck::pausesProposals(check(record, AFTER_SETUP)) is false. Unread roles and an unreadable host check refuse. The result has max-age 0 and is per user. The same check guards all five routes, the JSON ones included."
  - "Drafts (21 D-26): PrivateTempStore safe_governance_group.proposal_draft, key = Crypt::randomBytesBase64(16), value {group, kind, values, built?}. Only ?draft=<id> is read; another person's id, another group's or another kind's reads as nothing; loading a draft fills the form in with start: false. A failed publish keeps the draft; a successful one deletes it and keeps the V2 success line under 'published.<proposal id>', shown once by a lazy builder."
  - "The browser flow: the form posts natively (server validation and the error summary work without JavaScript); the rebuilt page carries {draft, start: true, messageUrl, publishUrl, draftUrl}; propose.js replaces the address with draftUrl, gets the message, signs, posts, and assigns the redirect. The wallet prompt therefore follows the page load of the submit's answer, not a click handler (see question 5)."
  - "Payment form (D-29): Title, Currency (radios only when the fund can pay more than one asset: native first, then each registry token whose decimals the fund's snapshot has read, the rule R4 applies; nothing checked), Amount (R4's element; label 'Amount' until a currency is chosen), Paid from (a read-only line linking the Group fund tab), Pay to (R4's recipient element, only #title changed), Why. Balance help per asset uses T5's two sentences; the form doesn't use SSA's SafeTransactionFormTrait, so it builds no recipient or amount element."
  - "Page titles are in Title Case per 22 Part 6: 'Create a Proposal', 'Propose a Payment', 'Propose a Decision' (the UI-SPEC writes them in sentence case)."
metrics:
  duration: "2026-11-08, one executor, about 15:20 to 18:30 UTC"
  completed: 2026-11-08
actuals:
  tokens: 47300
  tasks: 3
  commits: 1  # fresh3, measured: git rev-list --count e1e0863..HEAD after the docs commit (docs only); safe_governance has module_commits 8
plan_head_before: "fresh3 e1e0863; safe_governance 8b7d256"
plan_head_after: "fresh3: the docs commit that adds this SUMMARY (parent e1e0863); safe_governance dd68e21"
module_commits: 8
requirements-progress: "GOV-03 and UX-01 advance: members the rule allows put a payment or a decision to a vote from the group's own screens, free, with the payment's transaction fixed and checked against the module. GOV-04 advances: the mirror holds the transaction and hash the carry-out step (25-24) executes. Not marked complete: carrying out (25-24), the daily check (25-25) and the live judge (25-27) remain, and the lane may run only the ROADMAP verb."
---

# Phase 25 Plan 23: Creating a Proposal (V5) Summary

Members the group's rule allows now create proposals from the group's own screens: a payment from the group fund, in its native currency or a registry token, or a plain decision. The site builds the Proposal message at the click, the proposer approves it in their own wallet for free, and the site forwards it only when it is exactly that message from the proposer's linked account. A payment's transaction comes from the group payment form's own builder (R4), and its hash is checked against the voting module itself before anyone is asked to sign.

## Where the work landed

All code is in safe_governance `1.0.x`, not pushed. There is no fresh3 code commit, so nothing new joins the 25-28 HOLD list. No file in repos/safe_smart_accounts, repos/group_treasury or repos/siwe_login was edited.

**Precondition.** The plan's precondition asks for Phase 21 to be ticked in ROADMAP.md and for R4's SUMMARY to exist. When this plan ran, both were true as written: ROADMAP line 69 reads `- [x] **Phase 21: Real Safe Reads & Balances** … (completed 2026-11-08)`, the grep `grep -qE '^- \[x\] \*\*Phase 21' .planning/workstreams/v4/ROADMAP.md` succeeds, and 25-15-SUMMARY.md (R4) exists. The dispatch said Phase 21 was still unticked and asked for the ORCH-INBOX answer (a) override that 25-14 to 25-22 used. That override was not needed here; it is recorded for continuity only.

| Task | RED | GREEN |
|---|---|---|
| 1. Decision proposal end to end (tracer) | 5036260 | 281db9a |
| 2. Payment proposals, currency choice, module transaction and its check | 82c635b | 7a968ae |
| 3. Who may propose, drafts, the browser flow, every publish error | ddc1ab6 | b1bf669 |

## What was built

**Task 1, the tracer.** A member who can vote, under "any member who can vote", opens `/group/{group}/votes/new` and gets two choice cards (each one link, no primary, "Back to votes") with "Members vote on it for 3 days. It needs at least 5 votes to pass." The decision form validates on the server, keeps a draft and comes back with `{draft, start: true, messageUrl, publishUrl, draftUrl}`. `GET …/votes/publish/message?draft=` returns the Proposal typed data built now; `POST …/votes/publish?draft=` with the member-signed envelope reaches the hub fixture exactly as posted, the mirror holds the decision (no module_tx, no tx_hash), and the answer is `{redirect: '/group/{gid}/votes/{id}', message: 'Your proposal is open for voting until January 18, 2027 at 1:00 AM MST.'}` in the viewer's timezone (D-30 Full). The proposal's page shows that line once as a focused success alert. Refused before any hub call: end − start not the group's period (the acceptance case, both an edited `end` and a period changed since the message), another account, another title, voting page, block, choices or plugins, reordered types, a short signature, an unknown draft and another person's draft. Tracer gate: both Task 1 filters ran again on the committed GREEN (ProposalBuilderTest 5 OK; ProposalCreateTest, GovernancePagesTest and VoteForwardTest 47 OK) before Task 2.

**Task 2.** `ProposalBuilder::forPayment()` with the module transaction from R4, its hash checked against the module's getTransactionHash(), and the sx safeSnap plugin. It matches the reality.json vectors: 0.01 ETH to Jo hashes to 0x6603…5a18, and the 2.5-unit token transfer to 0xc66e…ab5e. A canned mismatch refuses with `mismatch` and logs only hashes; an unreadable module refuses with `unavailable`; a delegate call, a non-address, a float value and missing data are refused. The payment form follows D-29, the Currency radios appear only with two assets, and the amount label follows the chosen asset. T5's balance help shows in its fresh, last-known and never-read forms. A pasted account ID with no site user is accepted. The published payment keeps its kind, module_tx and tx_hash through a ProposalSync read of the hub's listing, and isOutsidePayment() stays FALSE.

**Task 3.** The proposer-rule cases: under any_member, losing the member role gives 403 on all five routes, and unreadable roles refuse. Under proposer_hat, a member without the proposer role gets 403 and V1 shows no primary with "You can vote. Members with the proposer role can propose.", while a signer gets in. A group manager whose add_proposer row is waiting gets 403 until the canned isWearerOfHat reads true, then gets in. A host-power finding (module owner a stranger) or an outage of the check gives every proposer 403, and organizers see V1's paused alert. Drafts: the payment form reloaded by its draft id keeps every typed value with start: false. `?amount=` is ignored with or without a draft. Another person's id, or a payment draft on the decision form, fills nothing in. The hub's four refusals answer not_proposer 403, hub 502, rate_limited 429 and rejected 502, and each keeps the draft. propose.js runs the browser flow.

## Tests and checks

All PHPUnit runs used `DDEV_NETWORK=ddev-fresh3-p25_default`, `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built` and `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`.
- ProposalBuilderTest 10 OK (248 assertions); ProposalCreateTest 18 OK (1,219 assertions after dd68e21); GuardTest 7 OK.
- Full suites after dd68e21: safe_governance with its submodule OK, 538 tests, 14,346 assertions (510 at 25-22; +10 ProposalBuilderTest, +18 ProposalCreateTest). gas_sponsor OK, 66 tests, 720 assertions.
- The plan's Task 3 verify, adapted: the submodule tests are inside the full run above; `--filter GuardTest repos/safe_governance/tests` 7 OK.
- JavaScript, `node --test repos/safe_governance/tests/js/*.test.mjs`: 58 pass, 0 fail, 0 skipped (37 at 25-22, plus 21 in propose.test.mjs).
- phpcs (Drupal, DrupalPractice; php, module, inc, install, yml, twig, js) over all of safe_governance: no output.
- phpstan level 6 with safe_governance's phpstan.neon: no errors.
- Acceptance: `grep -cE "innerHTML|alert\(" repos/safe_governance/js/propose.js` is 0; PaymentProposalForm builds no recipient or amount element (both come from `group_treasury.payment_builder`'s buildElements(); only the recipient's #title, the amount's #title before a currency is chosen, #default_value and a data attribute are set); the publish route refuses end − start ≠ the group's period (testPeriodMismatchIsRefused).

## TDD gate compliance

Every task has a RED commit, then a GREEN commit; one follow-up pair after Task 3.
- Task 1 RED (5036260): ProposalBuilderTest errored on the missing service safe_governance.proposal_builder (5 of 5); ProposalCreateTest on the missing routes, DecisionProposalForm and ProposalPublishController (4 errors and 1 failure: the tracer's first access assertion).
- Task 2 RED (82c635b): ProposalBuilderTest's five payment cases errored on the missing forPayment(); ProposalCreateTest's eight payment cases on the missing route and PaymentProposalForm.
- Task 3 RED (ddc1ab6): the JS test failed 17 of 21. Four passed at RED, each for a stated reason: the scripts-exist check (Task 1 had shipped a focus-only js/propose.js), start: false and the wrong-account-before-signing case (both pass trivially when the script does nothing), and the success-alert focus (in the Task 1 script). The five kernel cases (rules, host pause, drafts, hub refusals) already passed, because accessPropose and the drafts had to land with the Task 1 tracer routes, which the plan gives the proposer rule. To show they bite, a mutation run (mayPropose() always TRUE, every hub error read as 'hub') failed all four of the access and refusal cases. The files were then restored.
- Follow-up (b046473 RED, dd68e21 GREEN): the tracer now asserts that the rebuilt form keeps the typed title and text. Run against the old ProposalFormBase, the assertion failed; the fix fills the rebuilt form from the draft it just saved.

Test edits after a RED commit. None weakens an assertion.
- ProposalBuilderTest: TOKEN_TX's address was a mistyped EIP-55 checksum. It is now the vector's own address in correct EIP-55 form, and the case asserts the same values. The nested-array assertion is laid out for phpcs.
- ProposalCreateTest: rebuild() builds the form with retrieveForm(), because rebuildForm() caches the form state, which core forbids on the test's GET request. The request pushed for drafts carries the test session. The "nothing chosen" currency case posts no value for the radio group, as a browser does, instead of ''. Lee's not-a-member assertion was added to the tracer.

## Deviations from Plan

### Auto-fixed issues

**1. [Rule 3 - Blocking] The JS test lives in the module, not fresh3.** The plan's `tests/web3/governance-propose.test.ts` (vitest) is `repos/safe_governance/tests/js/propose.test.mjs` (node:test), as the dispatch asked and as 25-18 and 25-22 did. Task 3's verify ran `node --test repos/safe_governance/tests/js/*.test.mjs`. There is no fresh3 test file, so no fresh3 code commit and no new HOLD entry.

**2. [Rule 3 - Blocking] tx_hash had no home.** The plan's mirror "stores kind, module_tx and tx_hash at once", but governance_proposal had no tx_hash. A base field was added (0x plus 64 lowercase hex), with getTxHash(). The PaymentTransaction constraint now also refuses a decision that carries one. A payment mirrored from elsewhere has none. There is no hook_update_N (CLAUDE.md); see the lane note.

**3. [Rule 3] Files outside the plan's list.**
- safe_governance: ProposalPublisher and ProposalRefusedException (the envelope checks and the forward, kept apart from the builder as VoteForwarder is), GovernanceProposal and its interface, the constraint validator, and three synthetic hub scenarios. Each scenario's description says it is synthetic, and the error strings are as recalled.
- safe_governance_group: ProposalFormBase (what both forms share), ProposalDrafts (the draft store), PublishedNotice (the V2 success alert once, as a lazy builder), ProposalController (one placeholder for it), VotesController (V1's link now uses the route), and services.yml.

**4. Routes.** The plan names four routes. The message is a fifth, `GET /group/{group}/votes/publish/message?draft=`, because the message is built when the browser asks, after the server-checked submit. The form's own submit returns the draft id, not the message.

**5. Not exercised here, by design.** This plan creates no Safe transaction, so D-16 and `SafeTransactionService::createServerBuilt()` are not involved; forPayment() refuses operation 1 outright. Nothing saves the voting record, so `safe_governance.record_writer` is not used. `safe_governance.dates` gives every date (D-30 Full on the form and in the success line). group_treasury, safe_smart_accounts and siwe_login are untouched. The currency list is computed in the form by R4's own rule, because R4's asset() is protected (see question 3).

### Not done as planned
- None.

## Live-site notes

- **Cost of the proposer check.** accessPropose() runs on every one of the five routes and is never cached. Each access reads the proposer's role on chain once, then runs the full host-power check: about a dozen eth_calls, one hub `space` read and one relayer `/status` read. gas_sponsor's StatusMemory only remembers the last status for display; it does not shield the `/status` read. A proposal costs about four such checks: the form, its submit, the message and the publish. 25-29 should measure this on the dev site and decide whether a short per-group memo of the check is safe (Ostrom 7: it must still fail closed).
- **Two sequencer facts are not verified here.** (1) The proposal-validation refusal string 'validation failed'. (2) Whether the sequencer accepts a Proposal whose timestamp and start are up to 900 s old (ProposalPublisher::MAX_AGE). 25-27's live run confirms both, with 25-22's question 3.

## Copy with no UI-SPEC source (flagged)

- "Amount" as the amount's label before a currency is chosen (two or more currencies).
- Currency radio labels are the asset's symbol ("ETH", "USDC").
- T5's two balance sentences, reused for a token: "The group fund has 5 USDC right now." / "Last known: 5 USDC, 3 hours ago."
- "Voting isn't set up yet" (V1's empty-state heading), shown as an alert on the choice screen and the forms when no ready record exists (access normally prevents it).
- Page titles in Title Case per 22 Part 6: "Create a Proposal", "Propose a Payment", "Propose a Decision" (the UI-SPEC writes the h1s in sentence case).
- no_wallet, refused, rejected, mismatch and anything unknown all read as V5's "Something went wrong on our side, so the proposal wasn't published. Your draft is saved." rate_limited and unavailable read as V5's hub-failed sentence.
- The voting box's one-vote form: "It needs at least 1 vote, and more For than Against."

## Threat model

- TM-132: the transaction comes from R4's validated values; its hash is checked against the module's own getTransactionHash() before signing; the publish accepts only the exact message built at the click; the mirror stores module_tx and tx_hash at publish.
- TM-133: route access needs the Group permission plus the member or proposer role read from the chain at the latest block, and passes only while the host-power check finds nothing and can run. The hub's own validation at the snapshot block refuses too (not_proposer).
- TM-134: address and from must equal the caller's linked account; the proposer's wallet signs; Drupal holds no key; the publish POST needs the CSRF header.

## Lane note

governance_proposal gains the tx_hash base field (and 25-22's votes). There is no hook_update_N (CLAUDE.md), so reinstall safe_governance on a lane site before proposing live.

## Hand-offs

- **25-24:** a payment made here has module_tx and tx_hash on its mirror from the publish; startExecution and execute can use them as stored. Proposals mirrored from elsewhere have no tx_hash (and isOutsidePayment() decides whether they're carried out).
- **25-25:** compare a question's transaction hash with the proposal's tx_hash.
- **25-27:** a live proposal through the testnet sequencer: confirm 'validation failed' and the 900 s message age, and check that the wallet prompt on the submit's answer page works with WaaP (question 5).
- **25-28:** lane and new sites need the reinstall for tx_hash. The `app` setting is sent with proposals too.
- **25-29:** the a11y run covers V5: the choice cards, both forms, the error summary, the signing panel, every publish alert and the V2 success alert's focus. Measure the proposer check's cost (live-site notes).
## Open questions

1. **V1's "Create a proposal" while the host-power check pauses proposals.** Members don't run the check on V1 (25-21: it reads several contracts and fails closed). A member therefore still sees the primary, and clicking it gives a plain 403. Organizers see the paused alert. Options: (a) keep as built; (b) a friendly page in place of the 403 when the only failing part is the host check: "New proposals are paused. Organizers have been told." (new copy needed); (c) run the check on V1 for everyone and hide the primary. Recommendation: (b) in 25-29; (c) costs a dozen chain reads on every member's view.
2. **The sequencer's strings and the message age.** 'validation failed' (not_proposer) and the acceptance of a 900 s-old Proposal are pinned from recall. Options: (a) confirm both in the 25-27 live run, with 25-22's question 3; (b) capture now from the testnet sequencer. Recommendation: (a). An unknown string reads as the generic copy, never as success.
3. **R4 stays untouched.** The form lists the currencies with R4's own rule (native, then registry tokens whose decimals the fund's snapshot has read), because TreasuryPaymentBuilder::asset() is protected. Options: (a) keep; (b) a small additive public `assets(group)` on R4 in group_treasury's 25-governance-requests branch, which both forms would use. Recommendation: (b) when group_treasury is next opened (before alpha2), so the rule lives in one place.
4. **The flagged copy above.** Options: (a) accept; (b) other wording. Recommendation: (a).
5. **The wallet prompt follows a page load, not a click.** The form posts natively, so server validation and the error summary need no JavaScript. The page that comes back starts the flow, and the wallet is asked to sign without a fresh click in that page. MetaMask allows this. A popup-based wallet (WaaP) may block it. Options: (a) keep, and confirm with WaaP in 25-27; (b) the rebuilt page shows "Confirm in your wallet" as a button the person presses (one extra click, new copy). Recommendation: (a) now, with (b) ready if WaaP blocks the popup.

## Self-Check

Self-Check: PASSED. The eight safe_governance commits (5036260, 281db9a, 82c635b, 7a968ae, ddc1ab6, b1bf669, b046473, dd68e21) are ancestors of 1.0.x HEAD dd68e21, whose working tree is clean. Every created file listed exists. repos/siwe_login, repos/safe_smart_accounts and repos/group_treasury have no changes from this plan.
