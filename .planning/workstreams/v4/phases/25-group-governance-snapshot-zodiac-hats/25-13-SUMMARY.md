---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 13
subsystem: safe-governance-drupal
status: complete
tags: [safe_governance, snapshot-hub, sequencer, proposal-mirror, queue-worker, cron, ultimate-cron, cache-tags, gov-03, gov-04, d-10, d-21, tm-99, tm-100, tm-101]
requires:
  - phase: 25-group-governance-snapshot-zodiac-hats
    provides: 25-11 safe_governance module (governance_proposal, GovernanceContracts, GuardTest), 25-12 PassRule (ints and decimal strings only)
  - phase: 21-real-safe-reads-balances
    provides: safe_smart_accounts Value\Address and SafeKernelTestBase (alpha1 API only)
provides:
  - Drupal\safe_governance\Snapshot\HubClientInterface and HubClient (service safe_governance.hub_client; proposals, proposal, votes, space, post, finalizeScores; decodeJson, decimal; BACKOFF [1, 2, 4]; PAGE_SIZE 1000)
  - Drupal\safe_governance\Snapshot\HubException (getHubError, getStatus) and HubRateLimitedException
  - Drupal\safe_governance\Service\ProposalSync (service safe_governance.proposal_sync; syncGovernance, lastRead, cacheTag, invalidate, cacheability; READ_INTERVAL 60, FINALIZE_DELAY 60; outcomes not_ready, recent, read, failed)
  - queue safe_governance_proposal_sync, ProposalSyncWorker (#[QueueWorker], cron time 30), safe_governance_cron() in safe_governance.module
  - config/optional/ultimate_cron.job.safe_governance_cron.yml (simple scheduler, '* * * * *')
  - governance_proposal fields author, voting_start, voting_end, snapshot_block, choices, hub_state, scores_state, scores_total, quorum, with getters, isFinal(), getReadAt(), isReadFailed() and toHubProposal()
  - cache tag safe_governance_proposals:<governance id>
  - test module safe_governance_hub_fixture (State keys safe_governance_hub_fixture.scenario and .calls; scenarios two_open_one_final, pending_past_end, read_failed, empty) and tests/fixtures/hub (capture.sh, captured bodies, README)
affects: [25-19 vote route (post, invalidate, HubRateLimitedException copy), 25-21 results and list screens (mirror getters, read_failed, lastRead, cacheability), 25-22 and 25-23 proposal creation (post, invalidate, SafeSnap shape, single transaction, non-empty body), 25-24 execution pipeline (toHubProposal into PassRule, isFinal), 25-25 daily check, a11y runs (hub fixture scenarios)]
tech-stack:
  added: []
  patterns:
    - lossless JSON numbers from a JavaScript service (JSON_BIGINT_AS_STRING plus each float rewritten as its shortest round-trip decimal text)
    - a decorator test module whose unqueued call throws a non-domain exception, so code that catches the domain exception cannot hide a missing answer
    - sync bookkeeping in key-value, so a revisioned config-like record is not revised every minute
    - queue fed by hook_cron with an "only when empty" guard, thin worker, logic in a kernel-tested service
key-files:
  created:
    - repos/safe_governance/src/Snapshot/HubClientInterface.php
    - repos/safe_governance/src/Snapshot/HubClient.php
    - repos/safe_governance/src/Snapshot/HubException.php
    - repos/safe_governance/src/Snapshot/HubRateLimitedException.php
    - repos/safe_governance/src/Service/ProposalSync.php
    - repos/safe_governance/src/Plugin/QueueWorker/ProposalSyncWorker.php
    - repos/safe_governance/safe_governance.module
    - repos/safe_governance/config/optional/ultimate_cron.job.safe_governance_cron.yml
    - repos/safe_governance/tests/fixtures/hub/ (capture.sh, README.md, nine captured bodies)
    - repos/safe_governance/tests/modules/safe_governance_hub_fixture/ (info, services, README, FixtureHubClient, UnqueuedHubCallException, four scenarios)
    - repos/safe_governance/tests/src/Unit/Snapshot/HubClientTest.php
    - repos/safe_governance/tests/src/Kernel/ProposalSyncTest.php
    - repos/safe_governance/tests/src/Kernel/TestClock.php
  modified:
    - repos/safe_governance/safe_governance.services.yml
    - repos/safe_governance/src/Entity/GovernanceProposal.php
    - repos/safe_governance/src/Entity/GovernanceProposalInterface.php
decisions:
  - "governance_proposal gains the hub fields the mirror needs (author, voting_start, voting_end, snapshot_block, choices, hub_state, scores_state, scores_total, quorum). The plan's file list left the entity out, but its must-haves name these fields; last_known keeps the whole last successful read as JSON."
  - "The 60-second limit is per group and covers the one list query: a second sync within 60 s makes no hub call at all. The group's last list read lives in key-value collection safe_governance.proposal_sync, not on the revisioned voting-rules record."
  - "A final proposal (closed and scores final) is written once and never rewritten; no proposal() or finalizeScores() call is ever aimed at it."
  - "finalizeScores() runs only for scores_state pending and only from end + 60 s, followed by one proposal() re-read. If either call fails, the list read's values stand and the next sync asks again."
  - "HubClient keeps ints as ints (decimal strings past PHP_INT_MAX) and turns every float into its shortest round-trip decimal text with no exponent, which is the text the hub sent. ProposalSync stores every count as a decimal string."
  - "HTTP 429 waits 1, 2 and 4 seconds (injectable), then raises HubRateLimitedException; hub reads and sequencer posts both back off."
  - "getHubError() takes the sequencer's error_description (a string, or an object's message), else the first GraphQL error message, else error. Logs hold host, call and a fixed reason only."
  - "The SafeSnap plugin is read in both shapes: the Snapshot app's batches (mainTransaction of each batch) and the sx shape the relayer reads (txs as lists of transactions). Only an entry for the group's own module on the registry's snapshot_network_id counts."
  - "A proposal is not mirrored, and a warning names its voting page and a fixed reason, when it carries more than one transaction for the group's module, has a malformed plugin transaction, lists the module twice, or has an empty title or body."
  - "Cron queues nothing while the last round is still queued. The worker skips a group that is gone or no longer ready."
  - "The cache tag is invalidated when a sync changes what screens show (new or changed mirror, a cleared or set read_failed flag). ProposalSync::invalidate() is for this site's own posts; post() does not know the group."
requirements-completed: [GOV-03, GOV-04]
metrics:
  duration: about 35 min (2026-11-08 11:40 to 12:15 UTC)
  completed: 2026-11-08
actuals:
  tokens: 35000
  tasks: 3
  commits: 0
plan_head_before: 36e295c8d7b4b6c23ec8822e831f87f42343dae4
plan_head_after: 36e295c8d7b4b6c23ec8822e831f87f42343dae4
module_commits: 6
module_head_before: 1a3eb5f
module_head_after: 1faba46
---

# Phase 25 Plan 13: Hub client, proposal mirror, minute sync and cache tags Summary

safe_governance now reads each group's proposals and counts from the testnet hub into governance_proposal records once a minute, asks the sequencer to finalize scores when voting has ended, keeps the last-known values with a flag when a read fails, and posts signed envelopes with backoff on rate limits. Tests use a canned hub that fails on any call it was not given.

## What was built

All code is in `repos/safe_governance` on `1.0.x` (local; its `hub` remote was not pushed). There is no fresh3 code commit.

**Task 1, the tracer (RED 00dff8e, GREEN 5004b30).**
- `tests/fixtures/hub/capture.sh` read the live testnet hub on 2026-11-08 at 11:53 UTC. It ran read-only GraphQL queries for `fast.snaptest.eth` (space, proposals, a final proposal and its votes), an open proposal with fractional scores, an unknown id, an empty space (the Wave 0 smoke space) and a refused query. It also made one `GET /scores/<id>` for a proposal already final, which is idempotent. All nine bodies are saved as returned, and the README records the date, queries and statuses.
- `safe_governance_hub_fixture` decorates `safe_governance.hub_client`.
  - The State key `safe_governance_hub_fixture.scenario` names a file in `scenarios/`.
  - Each call (`proposals:<space>`, `proposal:<id>`, `finalizeScores:<id>`, `post` and so on) takes the next answer from its queue: data, a hub failure, or rate limited.
  - Every call is logged under `safe_governance_hub_fixture.calls`.
  - A call with no answer throws `UnqueuedHubCallException`, a `\LogicException`. ProposalSync catches only `HubException`, so a missing answer fails the test and is never read as "the hub failed".
  - A test asserts that the client in the container is the fixture wrapped around the real `HubClient`.
- `HubClient` reads hub GraphQL with variables, never by putting values into the query text. The reads are `proposals` (first 1000, newest first), `proposal`, `votes` and `space`. It also does sequencer `POST /` and `GET /scores/<id>`.
  - Both URLs come from `GovernanceContracts`, and a network with no URL is refused before any request.
  - Timeouts are safe_smart_accounts' `rpc.timeout` and `rpc.connect_timeout` (8 s and 3 s by default).
  - An unknown proposal or space comes back as NULL. A missing or null list, or any `errors` member, is a `HubException`.
- `ProposalSync::syncGovernance()` reads the group's list once and writes one mirror per proposal: title, body, author, voting times, snapshot block, choices, scores, total and quorum as decimal strings, hub state, scores state, kind, and the payment's `{to, value, data, operation}`.
- The scenario `two_open_one_final` gives three mirrors:
  - the batch-shape payment parses to the 0.2 ETH transfer;
  - the open decision's 2.25 / 0.5 / 0 arrive as `'2.25'`, `'0.5'`, `'0'`;
  - the sx-shape final payment parses to the USDC transfer, and PassRule reads its `toHubProposal()` as passed.

  A sync 59 s later makes no call. A sync 60 s later makes one list call: the open mirrors get the new `read_at` and the final one keeps the old one.
- Tracer gate: after GREEN the Task 1 verify was re-run end to end (4 tests OK), along with GuardTest (6 OK), before Task 2.

**Task 2, posts, limits, finalization and failed reads (RED 75fa455, GREEN ac35362).**
- `post()` sends `{address, sig, data}` as JSON to the sequencer and returns `{id, ipfs, relayer}`. A body with no receipt id is a `HubException`.
- On a 400 such as `{"error":"client_error","error_description":"wrong types"}`, `getHubError()` is `'wrong types'` and `getStatus()` is 400. Neither the exception message nor any log record has it, and no record holds the signature or the typed data. An error object gives its `message`, else the `error` code.
- Rate limits:
  - 429, 429, 200 succeeds with waits [1, 2];
  - four 429s raise `HubRateLimitedException` (status 429) after waits [1, 2, 4];
  - hub reads back off the same way.
- `finalizeScores()` is `GET <sequencer>/scores/<id>` and returns the `result` (`true`). An `error` body throws.
- Number decoding is checked on the capture (`5661406.738784125` arrives as a string) and on edge values: a 30-digit int, 0.1, 1e-19, 1e21 and 2.75, all exact.
- ProposalSync:
  - A pending proposal 100 s past its end gets `finalizeScores` and then one `proposal` read, and ends final (4 / 1 / 0, passed). At 30 s past its end, the only call is the list.
  - A failed list read leaves the open mirror's scores, total, states, title and `read_at` unchanged and sets `read_failed`. The final mirror is untouched. `lastRead()` says `{listed_at: first read, failed: TRUE}`, so a page with no rows can still say the read failed.
  - An empty voting page saves nothing, is a normal read, and is not marked failed.

**Task 3, cron, queue and cache (RED 9c9c99a, GREEN 1faba46).**
- `safe_governance_cron()` queues `{"governance": id}` for each ready record, in id order, and adds nothing while items are still queued.
- `ProposalSyncWorker` (`safe_governance_proposal_sync`, cron time 30) loads the record and syncs it. A gone or not-ready record is skipped with no hub call.
- The cache tag is `safe_governance_proposals:<id>`.
  - It is invalidated on a changed sync and on a failed read, and a test proves each with a cached probe item.
  - An unchanged sync a minute later leaves the probe cached.
  - `invalidate()` (for this site's own posts) clears it.
  - `cacheability()` gives max-age 60 while any mirror is open and `Cache::PERMANENT` once all are final.
- `config/optional/ultimate_cron.job.safe_governance_cron.yml` uses scheduler `simple` with rules `['* * * * *']`, the serial launcher and the database logger. The kernel test enables ultimate_cron, installs optional config and reads the job back: callback `safe_governance_cron`, rules `['* * * * *']`. The shipped file lists `ultimate_cron` under its dependencies. The test skips when Ultimate Cron is not in the codebase, as on drupal.org's CI.

## Commits

| Repo and branch | Commit | What |
|---|---|---|
| safe_governance `1.0.x` | 00dff8e | test: canned hub and the proposal mirror, failing first |
| safe_governance `1.0.x` | 5004b30 | feat: hub client and proposal mirror (GOV-03) |
| safe_governance `1.0.x` | 75fa455 | test: envelope posts, backoff, finalization and last-known reads, failing first |
| safe_governance `1.0.x` | ac35362 | feat: envelope posts, backoff, finalization, last-known reads |
| safe_governance `1.0.x` | 9c9c99a | test: cron, queue worker and cache tags, failing first |
| safe_governance `1.0.x` | 1faba46 | feat: minute-by-minute proposal sync |
| fresh3 `main` | next commit | docs(25-13): this summary, the ROADMAP tick, the resume-table row and an inbox entry |

`commits: 0` is the measured fresh3 count for code (`36e295c..36e295c`). The module has 6 commits of its own, `1a3eb5f..1faba46`.

## Verification run

Every PHPUnit run used `DDEV_NETWORK=ddev-fresh3-p25_default` and `DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p25-built`.

- Baseline before RED: safe_governance suite OK, 194 tests.
- Task 1 verify (`--filter ProposalSyncTest`): OK, 4 tests, 126 assertions. It was re-run as the tracer gate.
- Task 2 verify (`--filter 'HubClientTest|ProposalSyncTest'`): OK, 21 tests, 312 assertions.
- Task 3 verify (the whole suite, then `--filter GuardTest`): OK, 221 tests and 1740 assertions; then OK, 6 tests and 17 assertions.
  - That is 194 before this plan plus 27 new: 14 in ProposalSyncTest and 13 in HubClientTest.
- phpcs (Drupal, DrupalPractice; php, module, inc, install, yml, twig) on `repos/safe_governance`: no output.
- phpstan level 6 with the module's phpstan.neon: `[OK] No errors`.
- `scripts/ci/check-web3-gates.sh`: clean.
- Acceptance checks:
  - `grep -rnE "https://[a-z.]*snapshot\.org" repos/safe_governance/src` prints nothing.
  - HubClient has one logger call, `warn()`, with host, call and a fixed reason. No body, envelope or hub error reaches it, and HubClientTest asserts that on every failure path.
  - `grep -c "\* \* \* \* \*"` on the ultimate_cron job file prints 1.
- After the commits, the four GraphQL query strings in HubClient (proposals, proposal, votes and space, with their variables) were sent once each to the live testnet hub, read-only, for `fast.snaptest.eth`. All four returned data with no `errors`, so the field names in `space()`, which the capture never asked for, exist in the hub schema.
- No test talks to the live hub: the kernel tests go through the fixture, and the unit test runs on Guzzle's MockHandler, where an unqueued request throws. Only capture.sh touched the live services, once, by hand.

## GitHub HOLD list

There is no fresh3 code commit, so nothing is added to the HOLD list. The one fresh3 commit is docs only.

safe_governance uses only safe_smart_accounts 1.0.0-alpha1 API: `Value\Address::isValidFormat()` and `checksum()`, and the kernel base. Nothing calls R1 to R3. The module's own publishing still waits for Tom.

## Deviations from Plan

**1. [Rule 3 - Blocking] governance_proposal gained nine fields outside the file list.** The must-haves need the mirror to hold author, start, end, snapshot block, choices, scores_total, scores_state, state and quorum. 25-11's entity had none of them, and the plan lists only `read_at`, `read_failed` and `last_known` as fields used. The fields are author, voting_start, voting_end, snapshot_block, choices, hub_state, scores_state, scores_total and quorum.
- They are typed and constrained like the existing ones: the counts use the scores' decimal regex, hub_state and scores_state lowercase words, snapshot_block a uint, author an address.
- They come with interface getters, `isFinal()`, `getReadAt()`, `isReadFailed()` and `toHubProposal()`.
- `end` and `state` are named `voting_end` and `hub_state`, so `end` is not a SQL keyword and the hub state can't be confused with `execution_state`.
- The module is not installed on any real site, so no update hook is needed (CLAUDE.md).
- An inbox entry records the gap.

**2. [Rule 3] Files outside the list, all test support.**
- `tests/src/Kernel/TestClock.php`, a settable `TimeInterface`, sits in its own file because phpcs refuses two classes in one.
- `tests/modules/safe_governance_hub_fixture/src/UnqueuedHubCallException.php`.

**3. [Decision] The SafeSnap shape.** The live hub's Snapshot-app proposals use the batch shape `txs[] = {hash, nonce, transactions[], mainTransaction}`. RESEARCH Pattern 4 and the relayer (`moduleTransactions()` in `repos/gas-sponsor-relayer/src/answer.js`) use the sx shape `txs = [[{to, value, data, operation, nonce}]]`. The relayer would refuse a batch-shape plugin as `bad_plugin`. ProposalSync reads both. See the decisions for later plans.

**4. [Rule 2] Proposals that can't be mirrored safely are skipped, not guessed.** A proposal is skipped, with a warning, when:
- it has more than one transaction for the group's module (`module_tx` holds one);
- its plugin transaction is malformed;
- it lists the module twice;
- its title or body is empty (25-11 made both required).

The rest of the list is still mirrored.

**5. [Rule 2] More than the behavior list.**
- `finalizeScores` only for `scores_state` pending, not "invalid", so a broken proposal doesn't call the sequencer every minute.
- GraphQL variables instead of text interpolation.
- Proposal ids and space names are validated before any request.
- Cron doesn't queue while the last round is still queued.
- Reads back off on 429 like posts.

**6. [Test fix] The Ultimate Cron assertion.** The first RED asserted `ultimate_cron` in the installed job's dependencies. A saved config entity recalculates its own dependencies and drops it, so GREEN reads that dependency from the shipped file instead. The installed job's rules and callback are still asserted. Separately, the HubClientTest RED fixed its own mock map before commit, because the mocked GovernanceContracts returned NULL instead of `''` for a missing URL.

## Auth gates

None.

## Known Stubs

None. `votes()` and `space()` are built and tested through the real client, but no caller uses them yet. Their first users are the results screens (25-21) and the settings check (25-18/25-19).

## Deferred Issues

- phpstan prints "You're running an old version of PHPStan" (1.12.x in the fresh3 root), as in 25-11 and 25-12.
- The module README doesn't yet describe the hub sync, the cron job or the fixture module. README.md was not in this plan's file list. The packaging plan should add a short section.
- A proposal deleted on the hub stays in the mirror unchanged. Nothing removes or flags it.

## Threat Flags

None outside the plan's threat model.
- **TM-99 (hub data treated as final when it isn't):** `isFinal()` needs closed and final. `toHubProposal()` hands PassRule decimal strings only. Finalization is asked for explicitly at end + 60 s.
- **TM-100 (shared rate limit):** the 1/2/4 s backoff, the typed `HubRateLimitedException`, one list read per group per minute, and no new cron items while a round is queued.
- **TM-101 (envelopes or hub errors in logs):** fixed log text, and the hub error is kept only in the exception. Tests check every failure path for the signature, the typed data and the hub string.
- **T-25-SC:** no package was installed.
- **New outbound surface (in the plan's model):** HTTPS to the registry's hub and sequencer URLs only.

## Decisions for later plans

- **25-19 (votes) and 25-22/25-23 (proposals):**
  - After a successful `post()`, call `\Drupal::service('safe_governance.proposal_sync')->invalidate($governance_id)`. `post()` does not know the group.
  - Map `HubRateLimitedException` to "Lots of votes are arriving right now".
  - Map `HubException::getHubError()` to the refusal copy.
  - `post()` may wait up to 7 s across three retries inside the web request.
  - `post()` forwards the envelope's `data` as given, so the caller must build `data.types` from `TypedData::typesJson()`, never from `payload()['types']`, which includes EIP712Domain (25-12 carry-over).
- **25-23 (proposal creation):**
  - Emit the sx shape the relayer reads, with exactly one transaction for the group's module on the registry's `snapshot_network_id`.
  - Give every proposal a non-empty body.
  - Proposals made in the Snapshot app use the batch shape. Drupal mirrors them, but today the relayer refuses them as `bad_plugin`. Whether the relayer should also accept the batch shape is in the inbox.
- **25-21 (screens):**
  - Read the mirror getters and `cacheability($record)`, and add the cache tag to list and proposal render arrays.
  - When `isReadFailed()` is set, show "Couldn't load the latest votes right now" with `getReadAt()` as the last-known time.
  - With no rows, use `lastRead($id)['failed']` for the same message.
- **25-24 (pipeline) and 25-25 (daily check):**
  - Feed `toHubProposal()` to PassRule.
  - Act only when `isFinal()`.
  - The mirror never finalizes a proposal it already holds as final, so read it, don't re-sync it.
- **Refresh timing:** the 60 s limit is strict, as the plan asks ("within 60 s makes no hub call"). Ultimate Cron starts each run about a minute after the last, and a run that starts 59 s later is skipped. So a group may refresh every 2 minutes at times. If that matters, the cron rule or the interval needs a deliberate change.
- **a11y runs:** enable `safe_governance_hub_fixture` on the lane site (tests are scanned there) and pick a scenario with `drush state:set safe_governance_hub_fixture.scenario <name>`. Clear `safe_governance_hub_fixture.calls` to replay the queues. Turn the module off before any live run (its README has the commands).

## Self-Check: PASSED

- Files exist: the 13 created source and test files and directories listed under key-files, and the three modified files.
- Commits are ancestors of safe_governance `1.0.x`: 00dff8e, 5004b30, 75fa455, ac35362, 9c9c99a and 1faba46.
