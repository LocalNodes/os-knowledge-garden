---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 07
subsystem: gas-sponsor-relayer
status: complete
tags: [reality-eth, zodiac-reality-module, pass-rule, snapshot-hub, bond-reclaim, spend-cap, anvil-fork]
requires:
  - phase: 25-06
    provides: per-Group module discovery from the chain, the Group setup batch, the allowlist that covers discovered modules
  - phase: 25-05
    provides: the serial nonce queue, spend caps with bond and credit entries, the web3-off guard
provides:
  - POST /send/reality/add, /send/reality/answer and /send/reality/execute, each sent and paid by the relayer with no member or organizer signature
  - src/hub.js, the relayer's own reads of the Snapshot hub and the sequencer (GET /scores/<id>), with backoff on 429
  - src/passRule.js, the pass rule as one pure function tested against the shared vector file
  - src/answer.js, the answer decision (yes, no or invalid) made from the relayer's own reads and never from a request
  - src/reclaim.js, a loop that claims and withdraws finalized bonds and credits the spend cap
  - a canned hub stub and a Group helper that 25-08 and 25-26 reuse
affects: [25-08, 25-10, 25-26]
tech-stack:
  added: []
  patterns:
    - a send route names a Group and a proposal and nothing else; transactions, question, answer and bond come from the relayer's own reads of hub and chain
    - the answer decision is split into evaluate (reads) and decideFromVerdict (choice), so the watcher in 25-08 posts only what decide() returns
    - the cap is credited only after the withdraw receipt has status 1
    - fork tests take FORK_NETWORK and build their Group from the relayer's own helpers, so the same flow runs on Base Sepolia in 25-26
key-files:
  created:
    - repos/gas-sponsor-relayer/src/hub.js
    - repos/gas-sponsor-relayer/src/passRule.js
    - repos/gas-sponsor-relayer/src/answer.js
    - repos/gas-sponsor-relayer/src/realityHash.js
    - repos/gas-sponsor-relayer/src/sends/pipeline.js
    - repos/gas-sponsor-relayer/src/sends/reality.js
    - repos/gas-sponsor-relayer/src/reclaim.js
    - repos/gas-sponsor-relayer/test/stub/hub-stub.js
    - repos/gas-sponsor-relayer/test/helpers/group.js
    - repos/gas-sponsor-relayer/test/fork/reality.fork.test.js
    - repos/gas-sponsor-relayer/test/fork/reclaim.fork.test.js
    - repos/gas-sponsor-relayer/test/unit/pass-rule.test.js
    - repos/gas-sponsor-relayer/test/unit/answer.test.js
    - repos/gas-sponsor-relayer/test/unit/reclaim.test.js
  modified:
    - repos/gas-sponsor-relayer/src/config.js
    - repos/gas-sponsor-relayer/src/db.js
    - repos/gas-sponsor-relayer/src/server.js
    - repos/gas-sponsor-relayer/README.md
    - repos/gas-sponsor-relayer/test/helpers/fork.js
    - repos/gas-sponsor-relayer/test/unit/auth.test.js
    - repos/gas-sponsor-relayer/test/unit/guard.test.js
    - repos/gas-sponsor-relayer/test/unit/web3-disabled.test.js
decisions:
  - "The shared pass rule follows the vector file: fewer than two scores never passes, and a non-number anywhere never passes. The plan text says a scores array shorter than three never passes; that stricter rule lives in answer.js as the refusal reason scores_shape, because the relayer spends money on the answer and every proposal Drupal creates is a basic vote with three choices. PHP keeps the looser shared rule."
  - "The credit after a withdraw is the smaller of the bond and the amount withdrawn. A question that paid more than its bond is a gain, not spend to give back, and a question that paid less must not over-credit."
  - "A question a challenger won is closed with the event reality_bond_lost, sends nothing, and the bond stays counted in the cap. Claiming it would cost gas and return nothing to the relayer."
  - "The start block of a question's history is read before the first check in /send/reality/answer, so an answer that lands between the checks and the send cannot fall outside the range reclaim.js reads."
  - "Reclaim reads the final answer with resultFor, not getBestAnswer, because the source guard (guard.test.js) lists the read-only functions the relayer may call and resultFor is on it."
requirements-completed: [GOV-02, GOV-04, UX-01, GAS-01]
requirements-progress: "The relayer side of GOV-02, GOV-04, UX-01 and GAS-01 is proven on a fork: a passed payment is added, answered, waited on and executed with every step sent and paid by the relayer, and the bond comes back. The Drupal client (25-10) and the watcher (25-08) still have to call these routes; the requirement checkboxes belong to the phase orchestrator."
coverage:
  - id: D1
    description: "A passed payment is carried out on a fork: add, answer, wait, execute are each sent and paid by the relayer against a canned hub; the payee gains the payment and the Safe logs ExecutionFromModuleSuccess for the module"
    requirement: "GOV-02"
    verification:
      - kind: integration
        ref: "repos/gas-sponsor-relayer/test/fork/reality.fork.test.js#reality: add, answer, wait and execute, each sent and paid by the relayer"
        status: pass
    human_judgment: false
  - id: D2
    description: "add is refused while the hub says scores are pending, and the relayer calls the sequencer's GET /scores/<id> itself; the answer comes only from the relayer's reads"
    requirement: "GOV-04"
    verification:
      - kind: integration
        ref: "repos/gas-sponsor-relayer/test/fork/reality.fork.test.js#reality: add is refused while the hub says scores are pending, and the relayer asks the sequencer itself"
        status: pass
    human_judgment: false
  - id: D3
    description: "The pass rule is one function tested against the shared vector file (adjacency, empty, Abstain counting toward quorum), and the answer decision is yes, no or invalid at every edge the anti-patterns name"
    requirement: "GOV-04"
    verification:
      - kind: unit
        ref: "repos/gas-sponsor-relayer/test/unit/pass-rule.test.js"
        status: pass
      - kind: unit
        ref: "repos/gas-sponsor-relayer/test/unit/answer.test.js"
        status: pass
    human_judgment: false
  - id: D4
    description: "Bonds come back: a finalized question is claimed and withdrawn, the relayer ends within gas of where it started, and the cap holds a credit equal to the bond; with a second answer the history is rebuilt from events; a lost question sends nothing"
    requirement: "GAS-01"
    verification:
      - kind: integration
        ref: "repos/gas-sponsor-relayer/test/fork/reclaim.fork.test.js"
        status: pass
      - kind: unit
        ref: "repos/gas-sponsor-relayer/test/unit/reclaim.test.js"
        status: pass
    human_judgment: false
  - id: D5
    description: "The README states how the answer is decided and that an answer posted by the relayer carries no special weight"
    requirement: "UX-01"
    verification:
      - kind: other
        ref: "grep -qi 'no special weight' repos/gas-sponsor-relayer/README.md"
        status: pass
    human_judgment: true
    rationale: "Whether the README wording is clear to a steward or an auditor is a reading judgment; a grep only proves the phrase is present"
duration: about 1 h 50 min wall clock from the first RED commit to this summary, including the interruption
completed: 2026-11-08
plan_head_before: 2880722b52855a0131e22cf50657688ede23dcf5
plan_head_after: 1878cf23a42c4b93abc98fae87d257cd8b5395cc
commits: 6
actuals:
  tokens: 26657
  tasks: 3
  commits: 6
---

# Phase 25 Plan 07: Reality steps and bond reclaim Summary

**The relayer sends and pays every Reality step a passed payment needs (add, answer, execute), decides the answer from its own hub reads with one shared pass rule, and reclaims its bonds through a loop that credits the spend cap only after a mined withdraw.**

## Interruption and continuation

The first executor was killed partway through the plan by an API billing error. The error says nothing about the code. This summary comes from the continuation executor, which resumed from the state the first one left:

- Task 1 was complete: RED `b8ab3fe`, GREEN `6b1bcfd`.
- Task 2 had its RED commit `b4408e3`, and its GREEN work (`src/passRule.js` plus an edit to `src/answer.js`) sat uncommitted in the relayer working tree.
- Task 3 had not started.

The continuation read that working-tree diff, ran the Task 2 verify and the unfiltered unit suite (green), and committed the work as `9aefeef` without changing it. It then did Task 3 RED and GREEN. No committed work was redone.

Files read in full before anything else, as the dispatch required: the lane rules (`p25-lane-rules.md`), `workflows/execute-plan.md`, `templates/summary.md`, `references/checkpoints.md` and `references/tdd.md`. The plan, the 25-04, 25-05, 25-06 and 25-09 summaries and the plan's read_first files were read as well.

## Performance

- **Duration:** about 1 h 50 min wall clock from the first RED commit (2026-11-08T01:47Z) to this summary, including the interruption
- **Tasks:** 3
- **Relayer commits:** 6, listed below
- **Files:** 22 changed in the relayer repo (14 created, 8 modified), 1,888 insertions

## Accomplishments

- A passed payment leaves the Safe on a fork with every on-chain step sent and paid by the relayer. The request carries a Group and a proposal; the relayer reads the hub, the sequencer and the chain itself. Fields in a body that try to choose the answer or the bond are ignored, and the fork test proves it by sending them.
- `add` is refused with 409 until the hub says closed and final, and the relayer calls `GET /scores/<id>` itself first. `execute` simulates first: at exactly finalize time plus cooldown the relayer answers 409 `cooldown`, and one second later it sends.
- The pass rule is one pure function loaded against the shared vector file, with non-numbers never passing. The answer decision gives yes, no or invalid at every edge the plan names, including transaction order and a plugin that names another module.
- `reclaim.js` rebuilds the answer history from `LogNewAnswer` events, checks each entry's hash chain locally before sending, claims, withdraws, and credits the cap with the smaller of the bond and the amount withdrawn, only after the withdraw receipt has status 1. On a fork the relayer ends exactly its own gas short of where it started.
- A challenger who answers the same way with a double bond is handled (two history entries, all three bonds assigned in one claim). A challenger who wins with another answer costs the relayer nothing further: no claim, no withdraw, and the bond stays counted.

## Task Commits

All relayer commits are in `repos/gas-sponsor-relayer` (branch main, nothing pushed). They run from `b8ab3fe` onward:

1. **Task 1 RED** - `b8ab3fe` test(25-07): a passed payment carried out on a fork, every step sent by the relayer
2. **Task 1 GREEN** - `6b1bcfd` feat(25-07): Reality add, answer and execute sent by the relayer (D-09)
3. **Task 2 RED** - `b4408e3` test(25-07): pass rule and answer decision edges
4. **Task 2 GREEN** - `9aefeef` feat(25-07): pass rule in one shared function, answer decision uses it (committed by the continuation from the interrupted working tree)
5. **Task 3 RED** - `4cbdcd5` test(25-07): reclaim of Reality bonds on a fork, with challenge and loss
6. **Task 3 GREEN** - `1878cf2` feat(25-07): Reality bonds reclaimed and credited to the cap (TM-82)

**Plan metadata:** this summary, committed in fresh3. The fresh3 commit ledger for 25-07 cannot be used for `commits:` because fresh3 history also holds other lanes' commits made since the ledger was written, so the frontmatter counts the six relayer commits above (`plan_head_before` is the relayer commit before `b8ab3fe`).

## TDD Gate Compliance

All three tasks have a `test(25-07)` commit before their `feat(25-07)` commit. The plan is `type: execute`, not `type: tdd`, so the classifier gate (`gsd_run check tdd-red-evidence`) was not required and was not run.

RED assessments:

- **Task 1** (first executor): `b8ab3fe` committed the fork test, the hub stub and the Group helper before any Reality route existed.
- **Task 2** (first executor): `b4408e3` committed both unit files before `src/passRule.js` existed.
- **Task 3** (continuation): the RED run used a throwaway skeleton `createReclaim()` returning an empty tick, kept out of the commit. With it, setup ran (Group, add, answer, challenge, clock moved to finalize), then all three target tests failed on the planned assertion `the finalized question was handled`. A bare missing-module load error would have been an invalid RED, so the skeleton was used to reach the assertion. The committed RED does not run on its own because `src/reclaim.js` does not exist at that commit; the other fork test files still load, since only `reclaim.fork.test.js` imports it.

## Files Created/Modified

- `src/hub.js` - hub GraphQL read and sequencer score finalizer, URLs from `config/networks.json` or `SPONSOR_RELAYER_HUB_URL_<chainId>` and `SPONSOR_RELAYER_SEQUENCER_URL_<chainId>`
- `src/passRule.js` - the pass rule, pure
- `src/answer.js` - the verdict from hub reads and the yes, no or invalid choice
- `src/realityHash.js` - the module transaction hash, packed hashes and question text
- `src/sends/pipeline.js` - the shared send order: allowlist, estimate, fees, cap reserve, queue
- `src/sends/reality.js` - the three endpoints
- `src/reclaim.js` - the reclaim loop
- `src/server.js` - routes, and the reclaim loop started when a key is configured
- `src/db.js` - the `reality_questions` table and its methods
- `test/stub/hub-stub.js`, `test/helpers/group.js` - the canned hub and the Group helper
- `test/fork/reality.fork.test.js`, `test/fork/reclaim.fork.test.js`, `test/unit/pass-rule.test.js`, `test/unit/answer.test.js`, `test/unit/reclaim.test.js`
- `README.md` - the Reality section and the new environment variables

## Decisions Made

See the `decisions` list in the frontmatter. In short: the shared pass rule follows the vector file and the three-score requirement is relayer-only; credit is bounded by the bond; a lost question sends nothing; the history start block is read before the checks; the final answer is read with `resultFor`.

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] startRelayer also returns its chain clients**
- **Found during:** Task 3 RED
- **Issue:** the reclaim test builds the loop from the relayer's own parts and needs `chains`, which `startRelayer` did not expose. The plan's file list does not include `test/helpers/fork.js`.
- **Fix:** `startRelayer` returns `chains`. The helper does not import `reclaim.js`, so no other fork test is affected.
- **Files modified:** `repos/gas-sponsor-relayer/test/helpers/fork.js`
- **Committed in:** `4cbdcd5`

**2. [Rule 1 - Bug] The fork's copy of anvil account 5 carries an EIP-7702 delegation**
- **Found during:** Task 3 GREEN (the first run: `withdraw:simulation_failed`)
- **Issue:** anvil's well-known keys are swept on public chains. On the Sepolia fork, account 5 (the test relayer key) holds code `0xef0100…` (a delegation). Reality.eth's `withdraw()` pays with `transfer()` (2300 gas), which a delegated account cannot receive, so every withdraw reverted. A fresh production relayer key has no such code.
- **Fix:** the reclaim test clears the code with `anvil_setCode` in its setup and asserts the account holds none. This is test-environment only.
- **Files modified:** `repos/gas-sponsor-relayer/test/fork/reclaim.fork.test.js`
- **Verification:** reclaim fork tests pass on fresh and reused forks.
- **Committed in:** `1878cf2`

**3. [Rule 1 - Bug] The history start block was read after the checks**
- **Found during:** Task 3 GREEN, while writing the history rebuild
- **Issue:** `/send/reality/answer` read the block number after its checks, so an answer from another account landing between the checks and the send could sit before the stored start block and be missing from the rebuilt history.
- **Fix:** the block is read before the first check.
- **Files modified:** `repos/gas-sponsor-relayer/src/sends/reality.js`
- **Committed in:** `1878cf2`

**4. [Rule 3 - Blocking] The source guard rejected getBestAnswer**
- **Found during:** full unit suite before committing Task 3 GREEN
- **Issue:** `guard.test.js` lists the read-only functions the relayer may call; `getBestAnswer` is not on it, so two guard tests failed.
- **Fix:** reclaim reads the final answer with `resultFor`, which is on the list and returns the final answer once a question is final.
- **Files modified:** `repos/gas-sponsor-relayer/src/reclaim.js`
- **Verification:** unit suite 131 of 131, fork suite 20 of 20 after the change.
- **Committed in:** `1878cf2`

**5. [Rule 2 - Missing critical] A unit test for the credit rule**
- **Found during:** Task 3 GREEN
- **Issue:** the acceptance criterion "credits the cap only after withdraw's receipt has status 1" had only a fork test, which cannot make a withdraw revert on purpose.
- **Fix:** added `test/unit/reclaim.test.js` with a fake chain: a reverted withdraw credits nothing and leaves the question open, a mined withdraw credits once, the credit never exceeds the bond or the amount moved, an empty balance sends nothing. It also covers the history shape and refuses an incomplete or commit-reveal history.
- **Files modified:** `repos/gas-sponsor-relayer/test/unit/reclaim.test.js` (created)
- **Committed in:** `1878cf2`

---

**Total deviations:** 5 auto-fixed (2 Rule 1, 2 Rule 3, 1 Rule 2)
**Impact on plan:** no scope growth. The pass-rule decision (frontmatter) was made by the first executor and kept; it departs from the plan's wording in a stricter direction for the relayer only.

## Issues Encountered

- **One unexplained revert on a reused fork.** On the fifth run against the same fork, the challenger's `submitAnswer` in the second reclaim test mined as reverted. I could not reproduce it: three later runs on reused forks and two on fresh forks all passed, and the final unfiltered runs were on fresh forks. The test now replays a reverted challenge one block earlier and names the revert reason, so a recurrence will explain itself.
- **Reality.eth keeps a small remainder.** With a same-answer challenge the relayer's withdrawal plus the challenger's assigned winnings came to 2.975e15 wei of the 3e15 paid in on the fork. The test therefore asserts a range (at least 2.9e15, at most 3e15) instead of equality, which still fails if only the relayer's entry was claimed.

## Known limitations (for 25-08 and later)

- A crash between a mined withdraw and the cap credit leaves the question `claimed` with an empty Reality balance; the next pass records `reality_nothing_to_withdraw` and gives no credit. That errs toward a tighter cap, never a looser one. Persisting the withdrawn amount before sending would close it.
- Reclaim sends go through `cap.reserve` like every other send. A relayer sitting exactly at its cap cannot send the claim gas that would free the bond. The window frees on its own; a cap-exempt reclaim path would be a design change and was not made.
- A question whose history holds a commit-reveal answer is left open with the error `history:has_commitments`. The relayer does not claim those, and nothing in this flow creates one.
- On a Base Sepolia fork (25-26), check whether anvil account 5 carries a delegation there too. The `anvil_setCode` clear lives in `reclaim.fork.test.js` only; any new test that makes the relayer receive Reality funds needs it.

## Authentication Gates

None.

## User Setup Required

None - no external service configuration required.

## Threat Flags

None. The routes, the hub client and the loop sit inside the plan's threat model (TM-79 to TM-82); no new trust boundary was added.

## Known Stubs

None.

## Next Phase Readiness

- 25-08 (the watcher) can post answers through `answer.js` `decide()` and the `reality_questions` table, and reuse `test/stub/hub-stub.js` and `test/helpers/group.js`.
- 25-10 (the Drupal client) can call the three endpoints; the request shapes and refusal codes are in the README Reality section.
- 25-26 runs `reality.fork.test.js` and `reclaim.fork.test.js` with `FORK_NETWORK=base_sepolia`; see the delegation note above.
- Nothing was pushed. `STATE.md` and `ROADMAP.md` were not touched.

## Verification run (continuation, 2026-11-08)

- Task 2 verify (`TEST_PATTERN='pass-rule|answer'`): 53 pass, 0 fail.
- Task 3 verify as written (fork up, `TEST_PATTERN='reclaim'`, fork down, README grep): `T3_VERIFY_OK`, 9 pass, 0 fail.
- Relayer unit suite, unfiltered: 131 tests, 131 pass, 0 fail.
- Relayer fork suite, unfiltered, on a freshly pinned fork: 20 tests, 20 pass, 0 fail; `fork.sh down all` run, no `fresh3-e2e-anvil` container left; `forks.json` not committed.
- `node tests/governance/vectors.mjs --check`: `vectors OK (11 files)`.

## Self-Check: PASSED

Created files exist on disk and the six relayer commits are ancestors of relayer HEAD (checked below at write time).

---
*Phase: 25-group-governance-snapshot-zodiac-hats*
*Completed: 2026-11-08*
