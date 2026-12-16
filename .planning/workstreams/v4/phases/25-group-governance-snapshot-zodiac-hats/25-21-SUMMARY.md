---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 21
subsystem: safe-governance-drupal
status: complete
tags: [safe_governance, safe_governance_group, v1, v2, votes-tab, proposal-page, payment-rows, recipient-page, d-29, d-30, d-32, d-34, gov-03, ux-01, tm-126, tm-127, tm-128]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-13 governance_proposal mirror and ProposalSync (lastRead, cacheability, last_known); 25-12 PassRule; 25-17 Votes tab and GovernanceAccess; 25-19 GovernanceDates, HostPowerCheck; 25-20 MembershipQueue, the V1 changes-waiting alert
  - phase: 21-real-safe-reads-balances
    provides: SSA SafeUi (banner, inline alert, amount, updated stamp, copy button library), SafeSnapshotService (fresh fund balance), NetworkRegistry explorer URLs
provides:
  - safe_governance service safe_governance.ui (Ui\GovernanceUi phase(), outcome(), badge(), statusBadge(), timeLine(), votes(), voteCount(), voteNoun(), choiceLabel(), payment(), whatItDoes(), proposalCard(), ownChoice(), resultsBlock(), beforeItPasses(), paymentLine(), isOutsidePayment(), outsideNote(), paymentRows(), votingSummary(), listSkeleton(), safetyCheckAdjective(), safetyCheckLength(), needed())
  - GovernanceDates::ago()
  - templates safe-governance-proposal-card, safe-governance-results-block, safe-governance-voting-summary, safe-governance-payment-rows (D-29, reused by 25-24)
  - library safe_governance/governance with css/governance.css (structural only)
  - setting safe_governance.settings:platform_name (the outside-payment note's platform name; empty reads "this site")
  - safe_governance_group services safe_governance_group.votes_list (VotesList lazy builder, PER_PAGE 20) and safe_governance_group.viewer (Viewer::roles(), statusLine(), address())
  - routes safe_governance_group.proposal (/group/{group}/votes/{governance_proposal}) and safe_governance_group.proposal_recipient (/…/recipient); ProposalController page(), title(), recipient(), recipientTitle()
  - RefreshVotesForm (flood event safe_governance_group.refresh_votes, 1 per 60 s per person; "Refresh votes" on V1, "Refresh results" on V2)
  - MembershipQueue::wears() is public (the viewer's own roles)
  - hub fixture scenarios one_open, batch_final (the proposal-final.json capture), bad_checksum, hub_down
affects: [25-22 (the vote region data-safe-governance-vote on V2; the votes map on the mirror makes ownChoice() and "Needs your vote" exact), 25-23 (Create a proposal links to /votes/new; refuse while paused), 25-24 (payment rows template; carry-out panel slots between details and results; execution_state drives the badges and the card line), 25-25 (V9 alert slot first in the V1 organizer alerts; daily check line in the footer), 25-28 (release notes; platform_name for the distribution), 25-29 (a11y run over V1 and V2 states)]
tech-stack:
  added: []
  patterns:
    - screens render from the mirror only; the voting service is read by cron and Refresh, never during a page render
    - the proposal list is a lazy builder with a skeleton preview, so the page shell renders first
    - a read failure keeps the last-known values labelled with their age; a never-read list shows no list and no empty state
    - the viewer's roles are read once per page and passed to the lazy builder as an argument
key-files:
  created:
    - repos/safe_governance/src/Ui/GovernanceUi.php
    - repos/safe_governance/templates/safe-governance-proposal-card.html.twig
    - repos/safe_governance/templates/safe-governance-results-block.html.twig
    - repos/safe_governance/templates/safe-governance-voting-summary.html.twig
    - repos/safe_governance/templates/safe-governance-payment-rows.html.twig
    - repos/safe_governance/css/governance.css
    - repos/safe_governance/modules/safe_governance_group/src/VotesList.php
    - repos/safe_governance/modules/safe_governance_group/src/Viewer.php
    - repos/safe_governance/modules/safe_governance_group/src/Form/RefreshVotesForm.php
    - repos/safe_governance/modules/safe_governance_group/src/Controller/ProposalController.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/GovernancePagesTest.php
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/one_open.json
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/batch_final.json
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/bad_checksum.json
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/scenarios/hub_down.json
  modified:
    - repos/safe_governance/safe_governance.module
    - repos/safe_governance/safe_governance.services.yml
    - repos/safe_governance/safe_governance.libraries.yml
    - repos/safe_governance/config/install/safe_governance.settings.yml
    - repos/safe_governance/config/schema/safe_governance.schema.yml
    - repos/safe_governance/src/Ui/GovernanceDates.php
    - repos/safe_governance/src/Service/ProposalSync.php
    - repos/safe_governance/tests/src/Kernel/ProposalSyncTest.php
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.routing.yml
    - repos/safe_governance/modules/safe_governance_group/safe_governance_group.services.yml
    - repos/safe_governance/modules/safe_governance_group/src/Controller/VotesController.php
    - repos/safe_governance/modules/safe_governance_group/src/MembershipQueue.php
    - repos/safe_governance/modules/safe_governance_group/tests/src/Kernel/ApproveMembersFormTest.php
decisions:
  - "No voting-service read while a page renders: V1 and V2 read the mirror only. Cron (every minute) and Refresh do the reads. Never read = lastRead failed with no listed_at; last known = failed with a listed_at, labelled with its age."
  - "The vote count is the mirror's scores_total: one member role per person (D-36, D-39 default) makes it the number of voters. A total that isn't whole (another strategy) is shown as the decimal the voting service gave."
  - "'Can vote' and 'can propose' are read from the public record (Hats isWearerOfHat through MembershipQueue::wears()), as the other screens do, once per page; the list gets the result as a lazy-builder argument. The V1 page varies by user with max-age 60."
  - "'Needs your vote' = can vote, open, and no vote of the viewer on the mirror. The mirror has no votes field until 25-22, so GovernanceUi::ownChoice() reads a votes field only when it exists; until then every voter who can vote sees 'Needs your vote'."
  - "Card order: open by end ascending, then counting, then the rest by start descending; ties newer first, then hub id. The created time used is the hub's start (the mirror has no hub created field)."
  - "The pager is a nav labelled 'Proposal pages' with 'Previous page' / 'Next page' links built here, because core's pager template labels its nav with a hidden heading, not aria-label."
  - "The loading skeleton is the lazy builder's #lazy_builder_preview (core 10.1+); the 400 ms delay is a CSS animation in governance.css."
  - "Ruling on 25-13 item 2: a payment is 'started outside' when its last_known plugins carry a batch with mainTransaction. The note replaces 'Payment goes out after …' on V1 cards and, in every phase, 'If it passes, the payment goes out automatically …' on V2 (f056cab, 0f005b3: a passed outside payment's page says it too). The platform name comes from the new platform_name setting, because the guard forbids the distribution's name in this generic module; empty reads 'this site'."
  - "'Payment goes out after ‹time›' on a passed payment's card is the end of voting plus the group's safety check, in the D-30 Time or Short form. 25-24 can replace it with the real step time."
  - "The fund-holds-less alert uses SSA's SafeSnapshotService::current() (fresh read, 21 T6) and shows only on a FRESH snapshot of the same asset; last-known and never-read variants are not shown (no copy exists)."
  - "Fee-limit alert on V1 reads the sponsor's live status (organizers only; the page is already max-age 0 for them because of the host check) and shows the latest reset time of any reached window."
  - "Setup in progress (organizer): the alert body is the V7 step line: 'Approved by n of m. Needs k.' for step 1 (chain read, nothing on failure), the step's own line for steps 2 to 4."
  - "Create a proposal is shown when the proposer rule allows the viewer; it links to /group/{group}/votes/new, which 25-23 builds (a 404 until then). It isn't hidden for members when the host check pauses proposals, because members don't run that check; 25-23 refuses at the route."
  - "Rule 1 fix: ProposalSync refused nothing on a mixed-case recipient with a wrong EIP-55 checksum and threw from Address::checksum(), stopping the group's whole sync. Such a proposal is now refused as malformed and logged; the rest are mirrored."
  - "Results bars are meter elements (width without a style attribute), aria-hidden, one neutral class; the fill colour comes from the distribution's library."
metrics:
  duration: "2026-11-08, one executor (resumed once after a desktop reboot at about 12:15)"
  completed: 2026-11-08
actuals:
  tokens: 37500
  tasks: 3
  commits: 0
plan_head_before: "fresh3 62f7f03; safe_governance c2fbd77"
plan_head_after: "fresh3 fdb89ee plus the follow-up docs commit; safe_governance 0f005b3"
module_commits: 10
requirements-progress: "GOV-03 and UX-01 advance: members can read the group's proposals, status and results in plain words from the mirror. Not marked complete here: voting (25-22), proposing (25-23) and carrying out (25-24) remain, and the lane may run only the ROADMAP verb."
---

# Phase 25 Plan 21: The Votes Tab and the Proposal Page Summary

Members now see the group's proposals on the Votes tab (V1) and read any proposal on its own page (V2), in plain words, from the Drupal mirror of the voting service. Every state has its copy: not set up, setting up, loading, empty, never read, last known, open, counting and final. Payments show who pays and who receives by name, never by address; a recipient without an account here has a small page that shows the full account ID.

## Where the work landed

The plan's precondition asks for Phase 21 to be ticked in ROADMAP.md, and it isn't. This plan ran under the orchestrator's ORCH-INBOX answer (a) to "25-14: the Phase 21 precondition fails as written", as 25-14 to 25-20 did.

Everything is in safe_governance `1.0.x` (10 commits, c2fbd77..0f005b3, not pushed). No fresh3 code commit, so nothing new joins the HOLD list. No SSA, group_treasury, gas_sponsor or relayer file was edited.

Before 25-21, the same executor did the two 25-20 follow-ups the orchestrator asked for (inbox answers 1 and 3), as their own commits:
- d84a3ad (RED) and 798c663 (GREEN): `HostPowerCheck::unreadFact()` takes the stage. After setup, every outage, `host_unknown` alone included, reads "Couldn't check the group's voting setup right now." Before setup the approvers line stays.
- c2fbd77 (test only): a V8 batch the relayer refused or that hit the fee limit keeps "Waiting for approvals", never "Waiting for confirmation" or "Done". This was already true, because the runner only sets the rows' step_detail and the batch has no hash. A mutation that marks the batch sent makes the test fail.

## What was built

**Task 1, the tracer: hub to mirror to card to page.** With scenario `one_open` synced, a member's Votes tab shows the banner, "Votes", "How this group votes" with the summary and pass rule, and one card: the title links to the proposal page, "Open", "Ends in 3 days" in a time element, "7 votes". The proposal page shows "Back to votes", "Pays 0.2 ETH to Kim.", "Results so far" with "For · 4 · 57%" rows and "7 votes so far. It needs at least 5." Another group's proposal is a 404 (TM-127). Tracer gate: the Task 1 filter ran again after GREEN and passed before Task 2 started.

**Task 2, every V1 state.** Order and pager, all eight badges, setup in progress with the step line, the loading skeleton, "No proposals yet", never read, last known with "Last known: 7 votes", the viewer status lines under both proposer rules (D-34), the safety-check length (D-32), the organizer footer with "‹3› waiting", "Changing these settings by a group vote" with "Coming", the fee limit with a D-30 time, D-30 card dates in Denver and Berlin, the outside-payment note, Refresh votes with its flood refusal, and no banned word for members.

**Task 3, every V2 section.** Results so far, Counting the votes (no bars), Final results with the four outcome lines, the 0-vote and short lines, and the last-known count with "Refresh results" while the vote region stays. The D-29 payment rows, the recipient page, the D-32 line (1 hour and 2 hours, each on a page), the fund-holds-less alert, decisions, D-30 meta dates, "See this vote's public record", long titles and escaped user text (TM-126).

## Tests and checks

All PHPUnit runs used `DDEV_NETWORK=ddev-fresh3-p25_default`, `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built` and `PHPUNIT_IGNORE_CONTRIB_DEPRECATIONS=1`.
- GovernancePagesTest: 23 tests, 1,353 assertions, OK.
- Full suites, after b5b563b (before the last pair, f056cab and 0f005b3, which changes only `GovernanceUi::beforeItPasses()`; after it, `GovernancePagesTest|GuardTest` ran again: OK, 30 tests, and phpcs and phpstan stayed clean): safe_governance with its submodule OK, 478 tests, 11,348 assertions (453 at 25-20; +23 GovernancePagesTest, +1 ProposalSyncTest, +1 ApproveMembersFormTest from the follow-up). gas_sponsor OK, 66 tests, 720 assertions.
- phpcs (Drupal, DrupalPractice; php, module, inc, install, yml, twig, js) over all of safe_governance: no output.
- phpstan level 6 with safe_governance's phpstan.neon: no errors.
- Acceptance checks: the four templates use no `--ln-` property and no style attribute; governance.css has no colour or font declaration; the public record URL comes only from the registry's `snapshot_app_url` (GuardTest passes).

## TDD gate compliance

Each task has a RED commit that failed for the missing feature, then a GREEN commit: 9c46a0d then c839bda, 10368bf then fe6f061, c22e676 then b5b563b. The checksum fix is 0176318 then fcbad09. The outside note on a passed payment's page is f056cab then 0f005b3.

## Deviations from Plan

### Auto-fixed issues

**1. [Rule 1 - Bug] A wrong-checksum recipient stopped the proposal sync.**
- Found during: Task 1 (the first fixture had a mixed-case recipient).
- Issue: `ProposalSync::moduleTransaction()` checked only the address format, then `Address::checksum()` threw on a bad EIP-55 checksum, so one bad proposal stopped the whole group's sync.
- Fix: the address must pass `Address::hasValidChecksum()`; otherwise the proposal is refused as malformed and logged. Test `testWrongChecksumRecipientIsRefusedAndTheSyncGoesOn`, scenario bad_checksum.
- Commits: 0176318, fcbad09.

**2. [Rule 3 - Blocking] The ruling's copy names the distribution; the module guard forbids that name.**
- The orchestrator's note reads "outside LocalNodes". GuardTest::testModuleIsGeneric refuses the distribution's name anywhere in the module.
- Fix: a `platform_name` setting (schema and config/install, default empty). With it set, the note reads exactly as ruled; empty, it reads "outside this site". The tests set it to "LocalNodes" and check the ruled sentence.
- Open: the distribution must set it. See question 1.

**3. [Rule 3] Files outside the plan's list.** MembershipQueue::wears() made public (the viewer's roles); Viewer.php, VotesList.php and RefreshVotesForm.php added; GovernanceDates::ago(); four hub fixture scenarios; schema and config/install for platform_name; one pre-existing phpcs docblock in ApproveMembersFormTest (25-20).

**4. Test harness edits after a RED commit, none weakening an assertion.**
- Task 2 GREEN set `platform_name` in the outside-payment test (deviation 2), read the programmed form's redirect with `setProgrammed(FALSE)`, used scenario hub_down instead of read_failed (which answers its first read), and corrected "10 min ago" to Drupal's "10 minutes ago", which matches the UI-SPEC's "‹10 minutes ago›".
- Task 3 GREEN added a fresh 1 ETH fund snapshot in setUp. Without it the fund-holds-less check read the chain, and the canned chain has no eth_getBalance. testFundHoldsLess sets its own lower balance.
- One line was reformatted for phpcs.
- The 2-hour safety-check check moved to its own test, `testLongerSafetyCheckOnThePage`. A ready record's safety check can't change (the record refuses it), so this group is set up with 7200 s, and the assertion is on the rendered page.

## Copy with no UI-SPEC source (flagged)

- "Pays from the group fund to ‹name or an account outside the group›." when the amount can't be read (for example a call that isn't a transfer, as in the batch capture).
- "Couldn't read the amount" in the Amount row when a token's decimals were never read.
- "Proposed by someone without an account here on ‹date›" for an author with no site account.
- "This vote was started outside this site, so its payment won't be sent automatically." when platform_name is empty.
- "Copy ID for the account outside the group" (the Copy ID button's accessible name on the recipient page).
- The singular "1 more vote needed." and "1 vote".

## Known stubs

- The "Your vote" region on V2 is an empty container (`data-safe-governance-vote`) that 25-22 fills.
- "Create a proposal" links to /group/{group}/votes/new, which 25-23 builds.
- "Needs your vote" doesn't know the viewer's own vote until 25-22 adds the votes field (ownChoice() reads it when it exists).
- A member with no linked wallet gets no status line on V1. The "Connect a wallet to vote" state (D-11, siwe_login's own button) belongs to 25-22's "Your vote" states.
These are planned for 25-22 and 25-23 and don't stop this plan's goal.

## Threat model

- TM-126: titles and bodies reach the page through Twig autoescape and `#plain_text` only; a test checks a script-tag title and a bold body render escaped.
- TM-127: the proposal and recipient pages throw a 404 unless the proposal's record belongs to the route group's fund; the recipient page is also a 404 for a decision.
- TM-128: a failed read keeps last-known values labelled "Last known" with their age; a never-read list shows the alert only.

## Hand-offs

- **25-22:** fill `data-safe-governance-vote` (including the "Connect a wallet to vote" state, which V1's status line leaves out); the votes field on the mirror (lowercase address to {choice, …}) makes `GovernanceUi::ownChoice()`, "You voted ‹For›" and "Needs your vote" exact; call `ProposalSync::invalidate()` after a vote.
- **25-23:** build /votes/new; refuse while `HostPowerCheck::pausesProposals()` (V1 hides the primary only through the viewer's roles).
- **25-24:** `GovernanceUi::paymentRows()` and the payment-rows template are the D-29 rows for "Carried out"; the carry-out panel goes between the vote region and the results; set execution_state so the badges read "Carried out", "On hold" or "Couldn't carry out", and refine `paymentLine()` with the real step time. When `GovernanceUi::isOutsidePayment()` is true, the carry-out panel shows `outsideNote()` and no steps, and the pipeline never starts (the relayer can't carry out the batch shape; ruling on 25-13 item 2).
- **25-25:** the wrong-result alert goes first in V1's organizer alerts; the daily check line goes in the organizer footer.
- **25-28:** the distribution sets `safe_governance.settings:platform_name` (question 1).
- **Voting page URL (25-11 hand-off).** The link and the proposal link use `snapshot_app_url`, with `/proposal/{proposal}` removed for the group's page. A read-only, headless scrape of `https://snapshot.box/#/s-tn:fast.snaptest.eth/proposal/0x84182ba3…a67a` reached the app, which parsed the route and answered "Failed to load space." So the address form is accepted, but the page did not render in that browser. It is still unconfirmed (question 2).

## Open questions (none blocks 25-22)

1. **platform_name.** Options: (a) localnodes_web3_install() sets `platform_name: LocalNodes` (a small fresh3 commit, held with the safe_governance gates); (b) keep "this site". Recommendation: (a), in 25-28.
2. **Voting page link.** Options: (a) confirm in a real browser during the 25-27 or 25-29 run; (b) accept the pattern as is. Recommendation: (a).
3. **Fund-holds-less variants.** 21 T6 last-known and never-read variants have no Phase 25 copy, so only the fresh alert shows. Options: (a) add the copy in 25-29; (b) leave fresh-only. Recommendation: (a).

## Self-Check

Self-Check: PASSED. All 13 safe_governance commits named here are ancestors of 1.0.x HEAD 0f005b3. The created files exist, and the four new templates have no `--ln-` property and no style attribute.
