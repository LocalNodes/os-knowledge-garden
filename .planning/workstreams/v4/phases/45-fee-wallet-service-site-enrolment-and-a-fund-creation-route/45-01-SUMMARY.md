---
phase: 45-fee-wallet-service-site-enrolment-and-a-fund-creation-route
plan: "01"
subsystem: gas-sponsor-relayer
tags: [relayer, fund-creation, sqlite-migration, testnet-gate, mutation-harness, D-02, D-03, D-07, D-17, tdd]
requires: ["45-08"]
provides:
  - "creation slot, attempts and quotas per (site, group, network); db API getCreation(site, group, chainId), countedCreationAttempts(site, chainId, since, actor?), insertCreationAttempt({siteUuid, groupUuid, chainId, actorUuid}, at), quotaVerdict(db, policy, site, chainId, actor, nowS)"
  - "creations.call_target and call_data: the validated call, written once at insert, never by updateCreation (plan 45-02 reads them)"
  - "GET /creations/:groupUuid?chainId= with 400 chain_id_required and 400 invalid_chain_id"
  - "in-place migration of an old relayer database at start (D-17)"
  - "testnet gate in safeCreate and in the creation allow-list (D-07, TM-283)"
  - "mutate.mjs --check and records M168-M178"
affects: [45-02, 45-03, 45-06 (MUTATIONS.md rows for M168-M178), 45-11]
tech-stack:
  added: []
  patterns: ["one schema string (creationsTable) for the fresh CREATE and the rebuild", "one BEGIN IMMEDIATE transaction with rollback for the table rebuild", "query mutants keep the parameter count"]
key-files:
  created:
    - repos/gas-sponsor-relayer/test/unit/db-migration.test.js
  modified:
    - repos/gas-sponsor-relayer/src/db.js
    - repos/gas-sponsor-relayer/src/creations.js
    - repos/gas-sponsor-relayer/src/sends/safeCreate.js
    - repos/gas-sponsor-relayer/src/server.js
    - repos/gas-sponsor-relayer/src/allowlist.js
    - repos/gas-sponsor-relayer/test/unit/safe-create.test.js
    - repos/gas-sponsor-relayer/test/unit/creation-policy.test.js
    - repos/gas-sponsor-relayer/scripts/mutate.mjs
key-decisions:
  - "The creations column list and key live in one JS string (creationsTable) used by the fresh CREATE and by the rebuild's creations_new, so the two schemas cannot drift and the key text occurs once in db.js"
  - "creationStatus is written as separate one-purpose statements (query read, regex check, marked-network count) so each of M172-M174 has a unique find"
  - "Query mutants M168-M170 use `AND ? IS NOT NULL` so the parameter count is kept and the per-network tests, not a crash, catch them"
requirements-completed: [P45-SC1, P45-SC5]
status: complete
duration: ~2h40m wall clock, almost all of it waiting for the shared machine lock
completed: 2026-11-24
commits: 7
plan_head_before: 43f82e6604c24706fdd6551d564e377ed52fd774
plan_head_after: 9f5801f52ec6a48df25a79e62484e2e320cc7f22
actuals:
  tokens: 9300
  tasks: 3
  commits: 7
---

# Phase 45 Plan 01: Per-network creation slot, migration, testnet gate Summary

The relayer's fund-creation slot, its attempts and its quotas are now per (site, group, network); an old relayer database migrates in place; GET /creations reads a named network; and fund creation is refused on any network not flagged `testnet`. All of it is in the relayer clone (branch `p45-fee-wallet-routes`); this file is the only fresh3 file the plan writes. `commits`, `plan_head_before` and `plan_head_after` above are measured with `git rev-list --count` in the relayer clone (the fresh3 worktree has no code commits for this plan).

## What was built

- **Task 1 (tracer): one slot per site, group and network.** `creations` key is `(site_uuid, group_uuid, chain_id)`; `creation_attempts.chain_id`; statements, `getCreation`, `updateCreation`, `insertCreationAttempt`, `countedCreationAttempts` and `quotaVerdict` all take the network. A claim stores the call it validated (`callTarget` = the factory, `callData` = the createProxyWithNonce calldata) in `call_target` / `call_data`; the `updateCreation` statement names neither column, so a not_sent retry never rewrites them. `creationStatus` reads `?chainId=`: present and not `^[1-9][0-9]{0,15}$` gives 400 `invalid_chain_id`; absent gives the one network marked `fundCreation`, 404 `creation_not_found` when none, 400 `chain_id_required` when two. `CREATION_NOT_FOUND` is one module constant. `ROUTES` and the handlers table are untouched. No answer body gained a field; the fixture hash is still `b98a308977a3339ff13baf356e5e100c42a4a68e`.
- **Task 2: migration (D-17).** In `openDb`, after the PRAGMA blocks: when the creations key is exactly `site_uuid,group_uuid`, one `BEGIN IMMEDIATE` transaction creates `creations_new` (from the same `creationsTable` string), copies every column by name, drops and renames; when `creation_attempts` has no `chain_id`, it adds it and fills it from the slot. Any error rolls back and rethrows. A migrated slot has NULL `call_target`/`call_data`; a migrated attempt whose slot is gone keeps a NULL network. `CREATE INDEX creation_attempts_site_chain` follows the migration.
- **Task 3: testnet gate and mutation records.** `safeCreate` returns 403 `network_not_supported` when `entry?.testnet !== true` (separate line after `entry`; M127's find untouched). `buildCreation` skips an entry not flagged testnet (one added line; M161's find untouched; the diff against 601e78e removes no line). `scripts/mutate.mjs` gains `--check` (every find must occur once; no suite run) and records M168-M178 (item `p45`); finds of M136, M151 and M158 moved.

## Commits (repos/gas-sponsor-relayer, branch p45-fee-wallet-routes)

| Hash | Subject | Role |
|---|---|---|
| a88e899 | test(45-01): one creation slot per site, group and network; the stored call (D-02, D-03, red) | Task 1 RED |
| bd5c9c7 | feat(45-01): one creation slot per site, group and network (D-02) | Task 1 GREEN |
| 00e5ebd | test: an old relayer database opens with the per-network slot key (red) | Task 2 RED |
| b112d7d | Migrate an old relayer database to the per-network slot key at start | Task 2 GREEN |
| 1c85dda | test: quotas count per network and fund creation is refused on a network not flagged testnet (red) | Task 3 RED |
| 37af66f | Refuse fund creation on a network not flagged testnet; mutation records for per-network slots | Task 3 GREEN |
| 9f5801f | test: a failed database rebuild leaves no write transaction open | test strengthening (see Deviations) |

Subjects after bd5c9c7 carry no ids by the lead's new lane rule 11; the lead rewords the first two.

## TDD Gate Compliance

The RED/GREEN pairs live in the relayer clone, not the fresh3 branch (lead clarification), so a fresh3-only gate finding no RED commit is not a gate trip.

- Task 1: RED `a88e899`, GREEN `bd5c9c7`. At RED, 5 of 409 tests failed for the stated reasons: 409 `slot_taken` on the second network, no per-network GET (200 with the first network's body for `?chainId=84532`, 200 for malformed ids), no stored call (`callTarget` undefined). GREEN: `# pass 409 / # fail 0`.
- Task 2: RED `00e5ebd` (4 of 5 failed with `no such column: chain_id`; the pre-fund-creation-file test passes at once, as the plan expected), GREEN `b112d7d` (`# pass 414 / # fail 0`).
- Task 3: RED `1c85dda` (3 of 421 failed: the two `safe-create D-07` code tests and the allow-list test; the quota, TM-288 and shipped-file guards pass at once by design and are tied to caught mutants), GREEN `37af66f` (`# pass 421 / # fail 0`).

## Verification

Every test run was wrapped as `flock -w 3000 /tmp/ln-p45-phpunit.lock ...` after a load/memory check (load under 12, at least 6 GB available; readings 11.13 to 11.77 load, 6 to 8 GB).

- `npm --prefix repos/gas-sponsor-relayer test` at the final tree (9f5801f): `# tests 421`, `# pass 421`, `# fail 0`.
- Acceptance counts from that run: `safe-create D-02:` 4 ok lines; `safe-create D-03 store:` 1; `db-migration:` 5; `creation-policy D-02|creation-policy D-07|safe-create D-07|safe-create TM-288:` 7 (two D-02 variants, one D-07, two D-07 code variants, one allow-list D-07, one TM-288).
- `node scripts/mutate.mjs --check`: `all finds occur once`.
- `node scripts/mutate.mjs --list | grep -cP '^M(16[89]|17[0-8])\tp45\t'`: 11 (the plan's `grep -cE` form always prints 0 because GNU grep -E reads `\t` as `t`; reviewer fix 2).
- Other greps: `PRIMARY KEY (site_uuid, group_uuid, chain_id)` in db.js 1; `chain_id_required` in server.js 1; `UPDATE creations SET[^']*call_(target|data)` 0; `call_data TEXT` 1; server.js diff against 601e78e removes no ROUTES/handler line and only `creationStatus` lines plus 45-08's one `safeExec` call line; allowlist.js diff removes 0 lines and adds one code line; fixture hash unchanged.

### Mutation loop

`node scripts/mutate.mjs --only <id>` for each id, one at a time, on the final tree: every id printed `caught`, no `SURVIVED`, no `ERROR`, no ` 0 mutations`.

| Id | Caught by |
|---|---|
| M127, M136, M151, M158, M161, M162 (changed or touched finds) | 1, 12, 3, 8, 1, 3 tests |
| M168 slot read without network | 4 tests |
| M169 site quota counts every network | 3 |
| M170 actor quota counts every network | 3 |
| M171 attempt stored without network id | 12 |
| M172 GET ignores chainId | 3 |
| M173 two marked networks answer the first | 1 |
| M174 malformed chainId not refused | 1 |
| M175 old-schema rebuild skipped | 3 |
| M176 attempts backfill gives NULL network | 1 |
| M177 safeCreate accepts a non-testnet network | 2 (both sponsoring variants) |
| M178 allow-list accepts a non-testnet network | 1 |

Finds that moved: M136 (the `insertCreationAttempt` call now carries `chainId`), M151 (the actor count line passes `chainId`), M158 (the site attempts query has `chain_id = ?`). No other `--check` finding. M176 replaces the backfill's `SELECT c.chain_id` with `SELECT NULL` (one text cannot drop the whole statement), stated in its rule.

### Hand mutation

Removing the migration's `ROLLBACK` line: with the planned tests alone, all 5 `db-migration:` tests still passed (the old-table checks cannot see a missing rollback, as predicted). After the strengthening commit 9f5801f (a second connection takes the write lock after each failed open), the same mutation fails tests 4 and 5 (`# pass 3 / # fail 2`); restored, 5 of 5 pass. The second failure fixture is a trigger that refuses the attempts backfill, so the failure happens after the old creations table was dropped and renamed (a real mid-rebuild rollback), besides the planned pre-existing `creations_new` fixture.

## Deviations from Plan

### Reviewer fixes (lead relay, Rule 1)

1. **M177 would survive** with the plan's `safe-create D-07` test (the allow-list still answers 403). The test now runs for `sponsoring` true and false, expects 403 `network_not_supported` in both, wraps `creationCode` in a counter that must stay 0, and also asserts 0 estimates, 0 sends, 0 attempts, no slot. M177 is caught by both variants. A separate test asserts `buildCreation(...).check` is `{ ok: false, reason: 'network_not_supported' }` for a non-testnet entry (catches M178).
2. **Acceptance grep for M168-M178** uses `grep -cP` (11), not `grep -cE` (always 0).

### Auto-fixed

- **[Rule 1 - Bug] The planned failed-rebuild test could not detect a missing ROLLBACK.** Fixed in 9f5801f as above. Files: `test/unit/db-migration.test.js`. Commit 9f5801f.
- **[Rule 3 - Blocking] Commit subjects.** The plan's acceptance criteria name subject prefixes (`feat(45-01)`, `test(45-01)`, `feat(45-01): migrate`). The lead's lane rule 11 (sent mid-plan) says relayer subjects use product words only, so the last five relayer subjects have no plan or decision ids; the first two keep them and the lead rewords them. The prefix checks are therefore not met by design.
- Task 1 call-site updates were fewer than the plan's "about 22 and 8": about 12 sites in `safe-create.test.js` and 7 in `creation-policy.test.js`. They went into the GREEN commit, not the RED one.
- `test/unit/created-fund.test.js` (45-08) needed no change; it calls none of the changed db methods.
- `test/MUTATIONS.md` is not in this plan's file list and was not touched; plan 45-06 appends rows for M168-M178.

## Known Stubs

None.

## Threat Flags

None. The new `?chainId=` input is regex-checked and bound by prepared statements (T-45-02); no new endpoint, auth path or file access.

## Not verified

- The migration was only exercised on fixture files built from the 601e78e schema text, not on a real dev or DDEV relayer volume.
- Behaviour on a second real network (Base Sepolia) is tested with a stubbed chain and a test copy of networks.json; the shipped `config/networks.json` is unchanged and marks only Ethereum Sepolia.
- `GET /creations` with `?chainId=` for a gas_sponsor client was not run against the PHP side (gas_sponsor sends no query and the single-marked-network path is unit-tested).
- `res.req.url` is used to read the query inside `creationStatus` (Node's `ServerResponse.req`); it works on the suite's Node but was not checked on other versions.

## Self-Check: PASSED

- Relayer commits a88e899, bd5c9c7, 00e5ebd, b112d7d, 1c85dda, 37af66f, 9f5801f exist on branch p45-fee-wallet-routes (`git log 43f82e6..HEAD`, 7 commits; HEAD 9f5801f).
- `test/unit/db-migration.test.js` exists; the relayer working tree is clean.
