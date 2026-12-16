---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 22
subsystem: safe-governance-drupal
status: complete
tags: [safe_governance, safe_governance_group, v3, vote, eip-712, siwe_login, d-06, d-09, d-11, d-30, gov-03, ux-01, tm-129, tm-130, tm-131]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-12 TypedData (Vote payload, typesJson); 25-13 HubClient (post, votes, HubException, HubRateLimitedException), ProposalSync, the hub fixture; 25-18 sign-typed-data.js (signTypedData, postJson); 25-19 GovernanceDates; 25-20 MembershipQueue::wears(), Viewer; 25-21 the V2 proposal page with its empty vote region, GovernanceUi::ownChoice()
  - external: siwe_login 1.0.0-beta9 (installed on the lane by the orchestrator, html/modules/contrib/siwe_login)
provides:
  - safe_governance service safe_governance.vote_forwarder (Service\VoteForwarder message(), forward(), reasonOf(); reason codes refused, wrong_account, closed, no_power, rate_limited, hub) and Service\VoteRefusedException
  - governance_proposal field votes (JSON: lowercase voter to {choice, created, receipt, confirmed}); GovernanceProposalInterface getVotes(), setVotes()
  - ProposalSync reads votes when counts changed, for a new proposal with votes, or while a vote forwarded here waits; ProposalSync::mergeVotes()
  - setting safe_governance.settings:app (sent with votes; empty by default)
  - template safe_governance_vote_form; library safe_governance/vote (js/vote.js)
  - hub fixture keeps each posted envelope (FixtureHubClient::POSTS_KEY, posts()); scenarios vote_recorded, vote_refusals, votes_read
  - safe_governance_group routes safe_governance_group.vote_message (GET /group/{group}/votes/{governance_proposal}/vote-message) and safe_governance_group.vote (POST …/vote, CSRF header); Controller\VoteController; GovernanceAccess::accessVote() and VOTE
  - safe_governance_group service safe_governance_group.vote_region (VoteRegion: the V3 states, including siwe_login's own Connect your wallet button)
  - MembershipQueue::wears() takes a block tag; Viewer::isWaiting() is public
affects: [25-23 (the proposal form follows VoteForwarder's pattern and the app setting; refuses while HostPowerCheck::pausesProposals()), 25-24 (carry-out panel goes after the vote region), 25-27 (live vote through the sequencer and a real wallet), 25-28 (app and platform_name for the distribution; lane sites need a safe_governance reinstall for the votes field), 25-29 (a11y run over the V3 states)]
tech-stack:
  added: []
  patterns:
    - a vote is a signature, never a send; the server builds the message at the click and only forwards an envelope it has checked field by field
    - the votes map is merged, never replaced, so a vote forwarded here survives until the hub's own list confirms it
    - one V3 state per viewer, with at most two member-role reads per page (now, and at the proposal's snapshot block)
    - another module's own button reused by rendering its element, with a contract test on the behaviour this page relies on
key-files:
  created:
    - repos/safe_governance/src/Service/VoteForwarder.php
    - repos/safe_governance/src/Service/VoteRefusedException.php
    - repos/safe_governance/js/vote.js
    - repos/safe_governance/templates/safe-governance-vote-form.html.twig
    - repos/safe_governance/tests/src/Kernel/VoteForwarderTest.php
    - repos/safe_governance/tests/js/vote.test.mjs
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/vote_recorded.json
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/vote_refusals.json
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/votes_read.json
    - repos/safe_governance/modules/safe_governance_group/src/Controller/VoteController.php
    - repos/safe_governance/modules/safe_governance_group/src/VoteRegion.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/VoteForwardTest.php
  modified:
    - repos/safe_governance/src/Entity/GovernanceProposal.php
    - repos/safe_governance/src/Entity/GovernanceProposalInterface.php
    - repos/safe_governance/src/Service/ProposalSync.php
    - repos/safe_governance/safe_governance.services.yml
    - repos/safe_governance/safe_governance.libraries.yml
    - repos/safe_governance/safe_governance.module
    - repos/safe_governance/config/install/safe_governance.settings.yml
    - repos/safe_governance/config/schema/safe_governance.schema.yml
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/src/FixtureHubClient.php
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios (bad_checksum, batch_final, one_open, pending_past_end, read_failed, two_open_one_final)
    - repos/safe_governance/tests/src/Kernel/ProposalSyncTest.php
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.routing.yml
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.services.yml
    - repos/safe_governance/modules/safe_governance_group/src/Access/GovernanceAccess.php
    - repos/safe_governance/modules/safe_governance_group/src/Controller/ProposalController.php
    - repos/safe_governance/modules/safe_governance_group/src/MembershipQueue.php
    - repos/safe_governance/modules/safe_governance_group/src/Viewer.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/GovernancePagesTest.php
decisions:
  - "The vote message comes from VoteForwarder::message() at the click: from = the caller's linked address in EIP-55 form, this voting page, timestamp now, this proposal, choice 1 to 3, reason '', app from the new app setting, metadata '{}'. The domain has no chainId; the route also returns the network's chainId for the one retry a wallet may ask for (RESEARCH A2)."
  - "forward() accepts the envelope only as {address, sig, data: {domain, types, message}} with exactly those keys; address and message.from equal the caller (else wrong_account); the domain is the Snapshot domain, or it plus the network's own chainId; types are byte for byte {Vote: VOTE_TYPES} as typesJson('Vote') (so reordered keys or fields, or an EIP712Domain entry, are refused); space, proposal, choice (an int 1 to 3), reason, app and metadata equal what message() gives; a 65-byte signature; the proposal open and the timestamp between voting start and now. The envelope is forwarded as received after these checks. Drupal holds no key; VoteForwarderTest asserts the class has no signing code."
  - "Hub refusals map by the sequencer's error_description: 'no voting power' to no_power, 'not in voting window', 'proposal closed' or 'voting has ended' to closed, HubRateLimitedException to rate_limited, any other HubException to hub. These strings come from snapshot-sequencer writer/vote.ts as recalled, not from a capture (see question 3)."
  - "HTTP answers: 400 refused, 403 no_wallet / wrong_account / no_power, 409 closed, 429 rate_limited, 502 hub, 500 the copied JSON error trait. vote.js maps each to its V3 sentence; refused, no_wallet in the browser and anything unknown read as 'Something went wrong on our side, so your vote wasn't recorded.'"
  - "The vote is kept on the mirror at once with its receipt and confirmed FALSE (RESEARCH Pitfall 11), and the group's proposal tag is invalidated. ProposalSync reads votes only when they can have changed (a new proposal with votes, changed counts, or an unconfirmed vote forwarded here), one read per such proposal per sync, to stay inside the hub's 100 requests a minute. The merge keeps the hub's vote per voter unless a vote forwarded here is later, and keeps a forwarded vote the hub doesn't list yet. A failed votes read keeps the known votes and doesn't flag the proposal."
  - "Votes are not refused while HostPowerCheck::pausesProposals() is true. 25-21 decided members don't run that check (it reads several contracts and treats any outage as a pause), the UI-SPEC pauses only new proposals, and the fee-limit copy says 'Votes still work.' This plan creates no proposals. See question 1."
  - "V3 states, one per viewer: not signed in ('Sign in to vote' link, destination this proposal); signed in but not a member or without the vote permission ('Only members of ‹group› can vote.'); member without a linked wallet (Connect a wallet to vote with siwe_login's own button); on the approval list; approved after this vote started (member role now, not at the proposal's snapshot block); the choice group; voted while open (D-30 Short and Full, 'Change your vote', the choice group hidden with their vote checked); closed ('You voted ‹For›.' or 'You didn't vote on this.'). On a closed proposal, visitors and non-members get no Your vote region (no copy fits them)."
  - "Can-vote comes from Hats reads, at most two per page: the member role now, then at the proposal's snapshot block only when the first says yes and the viewer hasn't voted. A viewer who already voted needs no read. If the first read fails, the region says it couldn't check and shows no form; if only the block read fails, the form shows and the hub judges (it answers no_power with the right copy). The region varies by user and timezone, carries the group's proposal tag and the user's own tag, and has max-age 60 after a role read (0 when it failed)."
  - "Connect a wallet to vote (D-11): siwe_login 1.0.0-beta9 has no render element, theme hook or destination support for its button, so VoteRegion renders the element its Wallet tab builds (WalletController::page()['connect']: button#siwe-connect-button, 'Connect your wallet', library siwe_login/siwe_login_connect). Label, behaviour and errors stay siwe_login's. Its script reloads the page it is on after a successful connect, so the member returns to this proposal without a destination parameter; a contract test reads the installed script and fails if that stops being true. Nothing needed is only on siwe_login 1.0.x after beta9."
  - "vote.js uses SSA's flowPanel.inFlight()/restore() for the in-flight button ('Recording your vote…' with a spinner) and walletErrors.classify() for a refusal; the wallet account is checked against the message's from before any prompt."
metrics:
  duration: "2026-11-08, one executor, about 12:55 to 21:30 UTC including an unclean desktop reboot at about 14:02"
  completed: 2026-11-08
actuals:
  tokens: 36410
  tasks: 3
  commits: 0
plan_head_before: "fresh3 78d3118; safe_governance 0f005b3"
plan_head_after: "fresh3 9ac5f44 (docs only) plus this follow-up docs commit; safe_governance 8b7d256"
module_commits: 6
requirements-progress: "GOV-03 and UX-01 advance: members vote For, Against or Abstain with a free wallet approval, change their vote while open, and every refusal reads in plain words. Not marked complete: proposing (25-23) and carrying out (25-24) remain, and the lane may run only the ROADMAP verb."
---

# Phase 25 Plan 22: Casting a Vote (V3) Summary

Members now vote on a proposal's page. They choose For, Against or Abstain, approve the vote in their own wallet for free, and Drupal forwards it to the voting service only when it is the member's own vote for this group and this proposal, while voting is open. The page shows exactly one "Your vote" state per person, including "Connect a wallet to vote" with siwe_login beta9's own button.

## Where the work landed

All code is in safe_governance `1.0.x`: 6 commits, 0f005b3..8b7d256, not pushed. There is no fresh3 code commit, so nothing new joins the 25-28 HOLD list. No file in repos/safe_smart_accounts or repos/siwe_login was edited (`git -C repos/siwe_login status --porcelain` is empty).

The plan's precondition asks for Phase 21 to be ticked in ROADMAP.md. This plan ran under the orchestrator's ORCH-INBOX answer (a) to "25-14: the Phase 21 precondition fails as written", as 25-14 to 25-21 did.

Task 3's own precondition is met: the orchestrator confirmed siwe_login 1.0.0-beta9 is released and ran `ddev composer install` on the lane, and html/modules/contrib/siwe_login/siwe_login.info.yml reads `version: '1.0.0-beta9'`.

| Task | RED | GREEN |
|---|---|---|
| 1. Server side: message, envelope checks, forward, vote kept, votes read | f66756e | 4c81887 |
| 2. The V3 states, the choice group and vote.js | de80135 | 9efcdfc |
| 3. Connect a wallet to vote with siwe_login beta9's button | 00cc528 | 8b7d256 |

The run was cut by an unclean desktop reboot at about 14:02, during Task 2 GREEN. The resumed run reviewed the uncommitted Task 2 work, kept it, and restored one weakened test value (see deviation 4).

## What was built

**Task 1, the tracer.** `GET …/vote-message?choice=1` gives the caller's Vote typed data, timed by the test clock. The browser's envelope `{address, sig, data}` goes to `POST …/vote`. The hub fixture receives exactly that body, the response holds the receipt id, and the mirror's votes map holds the caller with choice 1. Every refusal in the plan happens before any hub call and stores nothing: from or address not the caller, another voting page, another proposal, another route's proposal, a closed proposal, choice 0 or 4 or text, types with keys or fields reordered, a missing CSRF header, a non-member, and a member without the vote permission. The hub's refusals map to codes. ProposalSync reads the votes and merges them. Tracer gate: the Task 1 filters ran again on the committed code (36 tests OK) before Task 2 started.

**Task 2.** VoteRegion renders the V3 states. The choice group is a fieldset with the legend "How do you vote?" and three radios with their descriptions; Abstain names the votes needed, and nothing is checked. vote.js runs the flow: the error summary when nothing is chosen (the button stays enabled), then the message, the wallet approval without chainId and one retry with it, the post, and "Your vote is recorded." with focus. The live region changes once per state.

**Task 3.** A member without a linked wallet sees "Connect a wallet to vote", the body, and siwe_login's own button. No alert styling. After connecting, beta9's script reloads the page and the member is on the approval list.

## Tests and checks

All PHPUnit runs used `DDEV_NETWORK=ddev-fresh3-p25_default`, `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built` and `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`.
- VoteForwarderTest 13 OK; VoteForwardTest 8 OK; ProposalSyncTest 15 OK; GovernancePagesTest 34 OK (23 at 25-21, plus 9 for Task 2 and 2 for Task 3).
- Full suites after 8b7d256: safe_governance with its submodule OK, 510 tests, 12,939 assertions (478 at 25-21; +13 VoteForwarderTest, +8 VoteForwardTest, +11 GovernancePagesTest). gas_sponsor OK, 66 tests, 720 assertions.
- JavaScript, `node --test repos/safe_governance/tests/js/*.test.mjs`: 37 pass, 0 fail, 0 skipped (18 at 25-21, plus 19 in vote.test.mjs).
- phpcs (Drupal, DrupalPractice; php, module, inc, install, yml, twig, js) over all of safe_governance: no output.
- phpstan level 6 with safe_governance's phpstan.neon: no errors.
- Acceptance: VoteForwarder has no signing code (read, and asserted by testForwarderSignsNothing); `grep -cE "innerHTML|alert\(" repos/safe_governance/js/vote.js` is 0; `git -C repos/siwe_login status --porcelain` is empty.

## TDD gate compliance

Every task has a RED commit that failed for the missing feature, then a GREEN commit.
- Task 1 RED (f66756e): VoteForwardTest failed on the missing routes and VoteController; VoteForwarderTest failed on the missing `app` setting schema and service.
- Task 2 RED (de80135): eight V3 page cases failed on the empty region, and all 19 JS cases failed because js/vote.js didn't exist (run with the file moved aside). testNeedsYourVoteIsPerViewer already passed at RED, because Task 1's votes field is what GovernanceUi::ownChoice() reads. It is kept as the V1 per-viewer check.
- Task 3 RED (00cc528): the connect case failed on the missing button. The contract case (beta9's script reloads the page; linking a wallet queues the member) already passed, because it checks beta9 and Task 2 behaviour.

## Deviations from Plan

### Auto-fixed issues

**1. [Rule 3 - Blocking] The JS test lives in the module, not fresh3.** Per the orchestrator's preference, the plan's `tests/web3/governance-vote.test.ts` (vitest) is `repos/safe_governance/tests/js/vote.test.mjs` (node:test), as 25-18 did. Task 2's verify command became `node --test repos/safe_governance/tests/js/*.test.mjs`. There is no fresh3 test file, so no fresh3 commit and no new HOLD entry.

**2. [Rule 3 - Blocking] Reading votes broke every scenario with an open proposal.** The hub fixture fails a test on any call its scenario doesn't list. Six scenarios (bad_checksum, batch_final, one_open, pending_past_end, read_failed, two_open_one_final) now answer `votes:<id>` with an empty list. Those entries are synthetic, not captured from the hub, and each scenario's description says so ("Votes reads (25-22) answer an empty list."). ProposalSyncTest's exact call lists now include those reads (one per new proposal with votes; none when the counts are unchanged). These edits are in 4c81887.

**3. [Rule 3] Files outside the plan's list.**
- FixtureHubClient keeps posted envelopes (POSTS_KEY), and there are three new scenarios. The plan's "the hub fixture receives exactly that body" needed this.
- `app` setting (config/install and schema).
- VoteRefusedException; GovernanceProposalInterface getVotes()/setVotes(); GovernanceAccess::accessVote().
- VoteRegion as its own service, rather than inside ProposalController.
- Viewer::isWaiting() made public; MembershipQueue::wears() takes a block tag.
- Template safe_governance_vote_form and its hook_theme entry.

**4. Test edits after a RED commit. None weakens an assertion.**
- phpcs reformatting: refusal case tables as lists, the signature constants as single literals, `with()` written recursively, and a `forward()` helper.
- Renames for the lowerCamel sniff: testMessageRefusesClosedProposal, testYourVoteOutsideTheGroup (the same Lee-not-a-member case), testYourVoteConnectWallet.
- VoteForwardTest sets the current user before saving the record, because entity reference access needs it. The outsider user is created outside the loop.
- The V3 tests render the build in place, so the region's attachments and cache metadata bubble into the asserted array. They use the base class's squash().
- The second V1 viewer is Kim, a member, not Ana. As an organizer, Ana triggers the host-power reads.
- GovernancePagesTest's `joVoted()` helper replaced three inline `setVotes()` calls. Its first form stored every vote confirmed with a receipt, which weakened the just-cast case. The resumed run restored the exact values: the voted-while-open case has a receipt and is confirmed, the closed case has no receipt and is confirmed, and the V1 case has no receipt and is not confirmed.
- The JS stub keeps a button's initial text as a text node, as a DOM does, so SSA's inFlight() replaces it.
- The Task 3 contract test dropped a manual queue row, because linking the wallet already queues the member through 25-20's hook.

### Not done as planned
- None. Task 3 was built against the installed beta9; nothing waits on siwe_login.

## Copy with no UI-SPEC source (flagged)

- "Couldn't check whether you can vote right now. Reload the page to try again." (the member role couldn't be read; no form shows).
- "You can vote once organizers approve you." (a member with a wallet who neither wears the member role nor waits on Approve new members).
- The error summary's shape: the bold "Fix these to continue" above a list whose one line, "Choose For, Against or Abstain.", links to the first radio (the 22 Part 4 form pattern; V3 gives only the two strings). It is one role="alert" alert per press, separate from the polite signing panel, so a blocking error is announced once.
- No wallet in the browser, an unknown message-route answer, and the route's `refused` all read as V3's "Something went wrong on our side, so your vote wasn't recorded."

## Threat model

- TM-129: Drupal holds no key. The address and from must equal the caller's linked address, and the hub checks the signature against it.
- TM-130: the domain, types, space, proposal, choice, reason, app, metadata and timestamp window are checked exactly. The hub also dedupes and enforces its own time window.
- TM-131: the POST needs the CSRF header token, POST, JSON and member access with the vote permission. The GET message route changes nothing.

## Lane note

governance_proposal gains the votes base field. There is no hook_update_N (CLAUDE.md), so reinstall safe_governance on a lane site before voting live.

## Hand-offs

- **25-23:** build the proposal message and forward the same way (server-built message at the click, field-by-field checks, envelope forwarded as received, codes mapped to copy). Send the same `app` setting. Refuse while `HostPowerCheck::pausesProposals()`.
- **25-24:** the carry-out panel goes between the vote region and the results on V2.
- **25-27:** a live vote through the testnet sequencer with a real wallet will confirm the sequencer's error strings (question 3) and whether WaaP needs the chainId retry (RESEARCH A2).
- **25-28:** the distribution may set `safe_governance.settings:app` (empty sends no app name). Lane and new sites need the reinstall for the votes field.
- **25-29:** the a11y run should include every V3 state: the error summary, the signing panel and the connect state.

## Open questions

1. **Votes while the host-power check pauses proposals.** Options: (a) votes stay open, as built (members don't run the check; the UI-SPEC pauses only new proposals); (b) the vote route also refuses while paused, which needs the full check on every vote and new member copy. Recommendation: (a).
2. **siwe_login's button.** beta9 has no render element, theme hook or destination parameter for "Connect your wallet". VoteRegion takes `WalletController::page()['connect']`, which ties it to that array key. A contract test guards the id, the library and the reload. Options: (a) keep it; (b) a later siwe_login release exposes the button as a render element (or `#theme`) and safe_governance switches to it. Recommendation: (a) now, with (b) as a non-blocking siwe_login todo. Nothing needed is only on 1.0.x after beta9.
3. **The sequencer's error strings.** 'no voting power' and 'not in voting window' are pinned from snapshot-sequencer writer/vote.ts as recalled, not from a capture. Options: (a) confirm them during the 25-27 live run and adjust VoteForwarder's two lists; (b) capture them now from the testnet sequencer. Recommendation: (a). Any other string still reads as the generic "couldn't record" copy, never as success.
4. **The flagged copy above.** Options: (a) accept; (b) other wording. Recommendation: (a).

## Self-Check

Self-Check: PASSED. All six safe_governance commits named here (f66756e, 4c81887, de80135, 9efcdfc, 00cc528, 8b7d256) are ancestors of 1.0.x HEAD 8b7d256, which has a clean working tree. Every created file listed exists. repos/siwe_login and repos/safe_smart_accounts are untouched.
