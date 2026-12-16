---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 08
subsystem: gas-sponsor-relayer
status: complete
tags: [wrong-answer-watcher, reality-eth, events-feed, escalation, spend-cap, bond-reclaim, anvil-fork]
requires:
  - phase: 25-07
    provides: answer.js decide(), reclaim.js and the reality_questions table, the hub stub and Group helper, the pipeline
  - phase: 25-05
    provides: the events table, the serial queue, the spend cap
  - phase: 25-06
    provides: per-Group module discovery (groups.js)
provides:
  - src/watcher.js, a wrong-answer watcher that runs every minute over every registered Group's Reality module and challenges any answer that is not decide()'s answer with double the bond, through the cap
  - src/events.js and GET /events?since=<id>, a bearer-authenticated feed of seven event types with a next cursor, for Drupal's organizer alerts (25-25)
  - cap_reached once per window and send_stuck (with the Safe) as feed events; low_balance as a feed event
  - a fork proof of a challenged front-run, and unit tests for the cap's edge, unknown questions and the feed
affects: [25-09, 25-10, 25-25, 25-26]
tech-stack:
  added: []
  patterns:
    - the watcher posts only what answer.js decide() returns, so the answer endpoint and the watcher can never disagree
    - one escalation per wrong answer is keyed on the bond level, stored in the questions table, not remembered in memory
    - a cap refusal is retried on later ticks while the alert is stored once, so a cap that frees up in time still lets the challenge through
    - the feed serves only the seven types; other rows in the events table stay audit lines
key-files:
  created:
    - repos/gas-sponsor-relayer/src/watcher.js
    - repos/gas-sponsor-relayer/src/events.js
    - repos/gas-sponsor-relayer/test/fork/watcher.fork.test.js
    - repos/gas-sponsor-relayer/test/unit/watcher.test.js
    - repos/gas-sponsor-relayer/test/unit/events.test.js
  modified:
    - repos/gas-sponsor-relayer/src/db.js
    - repos/gas-sponsor-relayer/src/server.js
    - repos/gas-sponsor-relayer/src/cap.js
    - repos/gas-sponsor-relayer/src/queue.js
    - repos/gas-sponsor-relayer/README.md
    - repos/gas-sponsor-relayer/test/unit/guard.test.js
    - repos/gas-sponsor-relayer/test/unit/web3-disabled.test.js
    - repos/gas-sponsor-relayer/test/unit/auth.test.js
decisions:
  - "A cap refusal is not the end of a question. The watcher stores escalation_needed once for that bond level and keeps trying to challenge on later ticks, so a cap that frees up before the deadline still gets the challenge sent. A challenge that keeps failing at one bond level (three attempts) is the other case that escalates."
  - "A hub that cannot be read never causes a challenge, and an unanswered question (bond 0, whose best answer reads as zero, which equals no) is never challenged. Both are pinned by tests that a planted mutation broke."
  - "The first look at a module goes back 2,400 blocks (more than an hour on the fastest chain served) and the cursor is stored per module after each 2,000-block range. createWatcher takes lookbackBlocks; the fork test sets 0 so no range reaches before the fork point, where anvil would proxy to the provider."
  - "The challenge's bond goes to the reclaim loop through reality_questions, with fromBlock = the block the question was asked in, so the rebuilt history includes the attacker's earlier answer. A second bond on a question the relayer already answered keeps the first row (INSERT OR IGNORE), so it is credited back only up to the first bond: a tighter cap, never a looser one."
  - "wrong_final carries executableAfter (finalize time plus the module cooldown), because the Group Safe can still stop the transaction until then; this goes beyond the plan's field list and costs one read."
  - "low_balance has no behaviour in the plan beyond its name and the env variable. The watcher checks the relayer's balance on each served chain every tick against SPONSOR_RELAYER_LOW_BALANCE_WEI (default 0.02 ETH, my choice) and stores one event until the balance recovers."
requirements-completed: [GOV-02, GOV-04, GAS-01]
requirements-progress: "The relayer side of the wrong-answer defence (D-16, OQ-3) is proven on a fork. The Drupal poller (25-25) still has to read GET /events; the requirement checkboxes belong to the phase orchestrator."
coverage:
  - id: D1
    description: "A front-run wrong yes for a real passed proposal is answered no with double the bond within one watcher tick, the question finalizes no, the attacker's executeProposalWithIndex reverts with 'Transaction was not approved', and a resolved event is stored once"
    requirement: "GOV-02"
    verification:
      - kind: integration
        ref: "repos/gas-sponsor-relayer/test/fork/watcher.fork.test.js#watcher: a front-run wrong answer is challenged within one tick, finalizes no, and the attacker transaction never executes"
        status: pass
    human_judgment: false
  - id: D2
    description: "At the cap's edge the watcher sends nothing and stores escalation_needed once per wrong answer with the finalize time as the deadline; unknown proposals are challenged with no, open votes with invalid, correct answers, unanswered questions and unreadable hubs are left alone; wrong_final and resolved are stored once; in-flight and retry limits, 2,000-block ranges, low_balance and the 60 s interval hold"
    requirement: "GOV-04"
    verification:
      - kind: unit
        ref: "repos/gas-sponsor-relayer/test/unit/watcher.test.js"
        status: pass
    human_judgment: false
  - id: D3
    description: "GET /events pages in id order with a next cursor, refuses a bad since and a missing token, serves only the seven types, and the queue and cap feed it (send_stuck with the Safe, cap_reached once per window)"
    requirement: "GAS-01"
    verification:
      - kind: unit
        ref: "repos/gas-sponsor-relayer/test/unit/events.test.js"
        status: pass
    human_judgment: false
  - id: D4
    description: "The README explains the watcher, the double-bond challenge, escalation and the Group-owned arbitrator as the backstop, the 1-hour timeout for real Groups, and the GET /events schema"
    requirement: "GOV-04"
    verification:
      - kind: other
        ref: "Task 3 verify: grep -qF over eleven required strings in repos/gas-sponsor-relayer/README.md"
        status: pass
    human_judgment: true
    rationale: "Whether an operator can follow the wording is a reading judgment; the grep proves the strings are present and the schema fields were compared with events.js by hand"
duration: about 20 min wall clock
completed: 2026-11-08
plan_head_before: 09932696c71c94268858b47e303a6dd6df95ea36
plan_head_after: 09932696c71c94268858b47e303a6dd6df95ea36
relayer_head_before: 1878cf23a42c4b93abc98fae87d257cd8b5395cc
relayer_head_after: b97e9096dc40fb93845904a2a5baa3adf0932a6a
commits: 6
commits_scope: "6 commits in the relayer repo (git -C repos/gas-sponsor-relayer rev-list --count 1878cf2..HEAD). fresh3 gets one commit, this SUMMARY, which follows the measurement, so plan_head_before equals plan_head_after for fresh3: the code lives in the other repo."
actuals:
  tokens: 17700
  tasks: 3
  commits: 6
---

# Phase 25 Plan 08: Wrong-answer watcher and events feed Summary

**A watcher that every minute challenges any Reality answer that is not decide()'s answer with double the bond, inside the spend cap, escalates to the Group-owned arbitrator when the cap cannot cover it, and reports all of it through a bearer-authenticated GET /events feed; a fork test shows a front-run payment stopped with nobody acting.**

## Files read first

As the dispatch required, I read these in full before anything else: the lane rules (`p25-lane-rules.md`), `workflows/execute-plan.md`, `templates/summary.md`, `references/checkpoints.md` and `references/tdd.md`. I then read the plan, the 25-05, 25-06 and 25-07 summaries, and the relayer source the plan names (answer.js, reclaim.js, cap.js, queue.js, db.js, server.js, sends/reality.js, sends/pipeline.js, hub.js, groups.js, realityHash.js, the test helpers and the hub stub).

## Commits

Relayer repo, `repos/gas-sponsor-relayer` (branch main, nothing pushed), 6 commits after 1878cf2:

| SHA | Message |
|-----|---------|
| c0a7b6b | test(25-08): a front-run wrong answer is challenged within one tick on a fork (D-16, OQ-3) |
| b07e2c6 | feat(25-08): wrong-answer watcher and GET /events (D-16) |
| cb22176 | test(25-08): escalation at the cap edge, unknown questions and the events feed |
| 2f0a01c | feat(25-08): cap_reached once per window, send_stuck names the Safe, both in the feed |
| c03589c | test(25-08): an unanswered question is never challenged |
| b97e909 | docs(25-08): README: the wrong-answer watcher, GET /events and the safety story |

fresh3 repo (branch main, nothing pushed): one commit, this SUMMARY (its SHA is in the final report; a document cannot hold its own hash). `tests/e2e/fork/forks.json` carries the lane-local block pin and `.planning/config.json` is modified by the lane; neither was committed.

## What was built

**Task 1, tracer (c0a7b6b, b07e2c6).** RED: `test/fork/watcher.fork.test.js`. An attacker (anvil account 7) calls the module's `addProposal` for a real passed proposal id with the hash of a different transaction and answers yes with the minimum bond. The test then runs one watcher tick, checks the relayer answered no with twice the bond, an `answer_challenged` event for the question and proposal in the feed, a reclaim row whose history starts at or before the attacker's block, no repeat on a second tick, then moves the clock past the timeout and the cooldown and checks the question finalized no, the attacker's `executeProposalWithIndex` reverts with `Transaction was not approved` and the Safe still holds its funds, and that a `resolved` event is stored exactly once.

GREEN:

- `watcher.js`: per tick, per registered Group, per module from `groups.modulesFor`, it reads `LogNewQuestion` events whose questioner is the module in ranges of at most 2,000 blocks with a stored cursor, and keeps each question in a new `questions` table until Reality says it is final. For an open question with a bond it compares `getBestAnswer` with `answers.decide()` (the same function the answer endpoint uses; the hash and proposal id are parsed from the question string after the U+241F separator) and, when they differ, sends `submitAnswer(qid, decide()'s answer, max_previous = current bond)` with value 2x the bond through `pipeline.send`, which runs the allowlist, estimate, `cap.reserve` as a bond, simulation and the serial queue. The challenge is stored in `reality_questions` for the reclaim loop and as an `answer_challenged` event. On a final question it stores `wrong_final` or, for a question it had flagged, `resolved`.
- `events.js`: `add(type, fields)` (refuses unknown types) and `list(since, 100)` returning `{events, next}`; entries are `{id, type, chainId, safe, module, questionId, proposalId, detail, at}`.
- `db.js`: tables `questions` and `cursors`, extra columns on `events` (with an idempotent `ALTER TABLE` for a database made before this plan), `listEventsSince`, and `insertEvent` now returns the id and writes BigInts as decimal strings instead of throwing.
- `server.js`: `GET /events?since=<id>` behind the bearer token and the web3-off guard, and `main()` builds the shared events store and starts the watcher when a key is loaded (`SPONSOR_RELAYER_WATCH_INTERVAL_S`, default 60; `SPONSOR_RELAYER_LOW_BALANCE_WEI`).

**Task 2 (cb22176, 2f0a01c, c03589c).** 13 watcher tests and 7 events tests. At RED two failed on their planned assertions (the stuck event had no Safe; the cap stored no `cap_reached`); the rest passed because the watcher was built with the tracer. GREEN: `cap.js` takes `events` and stores one `cap_reached` per limit and window (a refusal naming `until` suppresses the same limit until that time), and `queue.js` stores `send_stuck` through `events.add` with the Safe and the send kind. A mutation round found one gap (see Verification), closed by c03589c.

**Task 3 (b97e909).** README: a Wrong answers section, the `GET /events` schema with each type's `detail` fields, the two new environment variables, and notes in the cap and queue sections.

## Verification run

- Task 1 verify, verbatim from the plan (pin, up, `TEST_PATTERN='watcher'` fork run, down): `T1_VERIFY_OK`, `# pass 8`, `# fail 0` (the pattern also matches other files' suite lines), no "fork not reachable".
- Task 2 verify, verbatim: `T2_VERIFY_OK`, `# pass 32`, `# fail 0` for `TEST_PATTERN='watcher|events'` (more than 8 passing).
- Task 3 verify, verbatim: `T3_VERIFY_OK`.
- Unfiltered at the end: `npm test` gives `# tests 151`, `# pass 151`, `# fail 0` (was 131). `npm run test:fork` on a freshly pinned fork gives `# tests 21`, `# pass 21`, `# fail 0` (was 20). `docker ps` shows no anvil container after each run and before the first; `fork.sh down all` ran after every fork run; `forks.json` not committed.
- Mutation checks on scratch copies (deleted afterwards), each run against `TEST_PATTERN='watcher|events'`: removing the once-per-bond escalation dedupe (3 failing tests), a fixed `no` answer (1), single bond instead of double (3), `max_previous` 0 (1), a 3,000-block range (1), no in-flight check (1), a cap event on every refusal (1), a feed limit of 101 (1), unknown types allowed (1), dropping the zero-bond skip (1, after the test added in c03589c; 0 before it), and treating a hub error as `no` (1, after I corrected the mutation; my first attempt left a stray `throw` and was a no-op). The fork test is also fired by its RED run (the answer assertion failed against a skeleton watcher).
- No package was installed: `package.json` and `package-lock.json` are untouched.

## TDD Gate Compliance

The plan is `type: execute`, so the `tdd-red-evidence` classifier was not required and was not run. Every task has a `test(25-08)` commit before its `feat(25-08)` commit (Task 1: c0a7b6b then b07e2c6; Task 2: cb22176 then 2f0a01c).

RED assessments:

- **Task 1:** the RED run used a throwaway skeleton `createWatcher()` and `createEvents()` that were not committed (the same technique as 25-07), because a missing-module load error is not a valid RED. With the skeleton, setup ran (Group, attacker question and answer), then the target test failed on the planned assertion 'the relayer answered no' (expected `0x00..00`, got `0x00..01`).
- **Task 2:** two of the 19 tests written for Task 2 failed at RED on their planned assertions: the stuck event's `safe` was `null` where the Safe was expected, and the cap stored 0 `cap_reached` events where 1 was expected. The other 17 passed at RED because the watcher, the feed and its route came with the tracer; they are not RED evidence, they are the unit-level proof of behaviour the tracer built, and the mutation round above is the evidence that they fire.

## Threat model

| ID | Evidence |
|----|----------|
| TM-83 | Fork test: a front-run yes is challenged within one tick with decide()'s answer and double the bond, finalizes no, and the attacker's transaction reverts. Unit tests: unknown proposal, wrong transaction and open vote get the right answer; a correct answer is left alone. README: 1-hour timeout for real Groups, escalation, arbitrator as the backstop, daily check stays. |
| TM-84 | Every challenge goes through `pipeline.send`, so through the cap. Unit test: with a cap under 2x the bond nothing is broadcast and one `escalation_needed` with the finalize time is stored across three ticks; a higher wrong answer is a second escalation; a challenge that keeps failing stops after three attempts and escalates. |
| TM-85 | `GET /events` sits behind the bearer token and the web3-off guard (events test: 401 without or with a wrong token, 503 `web3_disabled` in the existing guard test, which now lists the route). Events hold chain data (addresses, ids, bonds, hashes) and no key or secret. |
| T-25-SC | No package installed. |

## Deviations from Plan

### Auto-fixed Issues

**1. [Rule 3 - Blocking] The source guard did not list `getBestAnswer`**
- **Found during:** Task 1 GREEN design (`guard.test.js` lists the read-only functions the relayer may call).
- **Issue:** the watcher must read the best answer of a question that is not final; `resultFor`, which 25-07 used, reverts until the question is final.
- **Fix:** `getBestAnswer` added to `READ_ONLY` in `test/unit/guard.test.js` (a view; the sendable list and the planted-violation tests are unchanged).
- **Files modified:** `test/unit/guard.test.js`
- **Committed in:** b07e2c6

**2. [Rule 3 - Blocking] Route tables list `GET /events`**
- **Found during:** Task 1 GREEN (`server.js` throws at start if `ROUTES` and the handler table differ; `web3-disabled.test.js` pins the list; `auth.test.js` iterates its own list).
- **Fix:** the route added to `ROUTES`, the handler table and both test lists.
- **Files modified:** `src/server.js`, `test/unit/web3-disabled.test.js`, `test/unit/auth.test.js`
- **Committed in:** b07e2c6

**3. [Rule 3 - Blocking] `db.js` and `cap.js` changed though the plan's file lists omit them**
- **Found during:** Task 1 and Task 2.
- **Issue:** the plan's `events` table could not carry safe, module, question and proposal; the watcher needs question and cursor storage; "cap emits cap_reached once per window" needs a change inside the cap.
- **Fix:** `db.js` gains the `questions` and `cursors` tables, the extra event columns (nullable; an `ALTER TABLE` makes an older database match), `listEventsSince` and the BigInt-safe `insertEvent` (`listEvents()` keeps its shape, so the queue and reclaim tests are unchanged). `cap.js` takes an optional `events`.
- **Files modified:** `src/db.js`, `src/cap.js`
- **Committed in:** b07e2c6, 2f0a01c

**4. [Rule 1 - Bug] The mutation round showed two tests did not fire**
- **Found during:** Task 2 verification.
- **Issue:** dropping the zero-bond skip survived, and my first "hub error counts as no" mutation survived because it left a stray `throw` (an equivalent mutant, not a gap).
- **Fix:** a test that an unanswered question is never challenged (c03589c); the hub mutation redone correctly and caught by the existing test.
- **Files modified:** `test/unit/watcher.test.js`
- **Committed in:** c03589c

---

**Total deviations:** 4 auto-fixed (1 Rule 1, 3 Rule 3). No Rule 4.
**Impact on plan:** no scope growth beyond what the plan's own behaviours (cap_reached, low_balance, the feed fields) require.

### Other departures, none needing a ruling

- `GET /events` is built in Task 1, not Task 2: `server.js` is in Task 1's file list and the fork test reads the feed.
- The GREEN commit for Task 1 was amended before anything was pushed to carry the lane's `type(25-NN):` subject; its first hash was 80383b1, now b07e2c6.
- The first tick of a watcher on a fork starts at the chain's head (`lookbackBlocks: 0` in the fork test), so no range reaches before the fork point.
- Commit trailer `Co-Authored-By: Claude Sonnet 5.5`, per the dispatch (same as 25-04 to 25-07).

## Issues Encountered

None that blocked. The first fork run passed; a second run printed the revert reason so the test could pin it (`Transaction was not approved`) instead of accepting any revert.

## Authentication Gates

None.

## Known Stubs

None.

## Known limitations (for 25-09, 25-10, 25-25, 25-26)

- **Early-asked questions.** `decide()` is the one authority, as the plan requires. It answers `invalid` while the vote is open and judges by hash once it is final. It does not know when a question was asked, so the template's "asked before the vote resolved, always INVALID" rule is not modelled for a question asked early that is checked after the vote closes. The relayer's answer endpoint has the same behaviour (25-07).
- **Second bond on a question.** The watcher's reclaim row is `INSERT OR IGNORE`, and `cap.credit` finds one bond entry per ref. In an escalation war on a question the relayer already answered once, later bonds stay counted in the cap until their window passes. Tighter cap, never looser.
- **RPC cost.** Each open question with an answer costs three to four reads per tick, decisions are cached per proposal per tick, and a question costs an attacker only gas. There is no multicall and no cap on open questions.
- **A hub outage is silent.** The watcher logs it and leaves the question for the next tick; no event is stored, because the plan's feed has no type for it. With a 1-hour timeout a long outage could run past a deadline.
- **First look at a module** goes back 2,400 blocks. A module that is first seen more than that long after a question was asked about it is not seen.
- **Event time.** `answer_challenged` is stored when the node accepts the send, not when it mines; the next tick re-reads the chain. The queue loop (every 6 s) is what marks the send mined, so a challenge is treated as in flight until then.
- **Base Sepolia (25-26).** The relayer test account carries an EIP-7702 delegation on the Sepolia fork (25-07); the watcher fork test clears it with `anvil_setCode` in `before()`, as the dispatch said. Check Base Sepolia for the same.

## Handoff notes

- **25-25 (Drupal poller):** poll `GET /events?since=<next>` every cron minute with the bearer token and store `next`. `detail` is an object; wei values are decimal strings; `at` is ISO UTC. `escalation_needed.detail.deadline` is the time the organizers have; `wrong_final.detail.executableAfter` is the end of the cooldown. The schema and each type's fields are in the README.
- **25-09 and the image:** two new environment variables, `SPONSOR_RELAYER_WATCH_INTERVAL_S` (default 60) and `SPONSOR_RELAYER_LOW_BALANCE_WEI` (default 0.02 ETH); both are read only when web3 is on, and a bad value stops the relayer at start. `watcher.js` and `events.js` are under `src/`, so the existing Dockerfile copies them. The sqlite file gains tables `questions`, `cursors` and four columns on `events`; an older file is upgraded at start.
- **25-26:** `watcher.fork.test.js` honours `FORK_NETWORK`; the helper `createGroup` already builds its Group from `config/networks.json`.

## Self-Check: PASSED

- Files: every path in `key-files.created` exists (`[ -f ]` in the relayer repo).
- The six relayer commits are ancestors of relayer HEAD (`git merge-base --is-ancestor`), and `git status` in the relayer repo is clean. RED commits precede GREEN commits for Tasks 1 and 2.
- Nothing was pushed from either repo. No STATE.md or ROADMAP.md change; `.planning/config.json` and `tests/e2e/fork/forks.json` are not committed. No anvil container was left running.

---
*Phase: 25-group-governance-snapshot-zodiac-hats*
*Completed: 2026-11-08*
