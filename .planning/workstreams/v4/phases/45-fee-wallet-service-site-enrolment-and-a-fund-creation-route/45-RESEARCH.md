# Phase 45: Fee wallet service: site enrolment and a fund-creation route - Research

**Researched:** 2026-11-24
**Domain:** Node 24 relayer (sqlite, viem, `node --test`), a Drupal contrib client (`gas_sponsor`), a Drupal custom module (`localnodes_web3`), a bash entrypoint, a local anvil rehearsal
**Confidence:** HIGH for the relayer/Drupal/entrypoint seams (files read this session, two probes run); MEDIUM for real-node behaviour (not reachable: no outside contact)

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions

### The route
- **D-01: Adopt `fund-create` as the fund-creation route; do not rebuild it.** `POST /send/safe-create` and `GET /creations/:groupUuid` (19 commits on relayer main `834f82d`, 167 mutants all caught, 396 unit tests pass on the lane clone). The two-reviewer code read covers relayer `main..final` (all 19 commits plus this phase). *Reason:* it was built to the shared contract `fund-creation-contract.json` that gas_sponsor, group_treasury and safe_smart_accounts already test against (blob `b98a3089` in all four), and phase 41 fakes exactly that client surface.
- **D-02: A creation slot is per (site, group, network), not per (site, group).** Chief's note 11-24 (BUILD-GUIDANCE §4 (d), architecture `325fcb9c`): one slot per group blocks practice→real on the same site; "design ... so a group can later have a fund per network". The slot key and the per-site/per-actor quotas carry `chainId`; `GET /creations/:groupUuid` takes an optional `?chainId=`; without it the relayer answers for the one network marked `fundCreation` (today Sepolia) and refuses with 400 `chain_id_required` if more than one is marked. Existing calls (gas_sponsor `fundCreation($groupUuid)`, phase 41's fakes) keep working unchanged. The DB change is a schema step inside the relayer's own `db.js` migration style (no Drupal update hook involved).
- **D-03: A slot's predicted address is fixed at claim and never recomputed** (BUILD-GUIDANCE §4 (b): "Never re-predict the address after money was sent to it"). A repeat of the same intent answers the stored address; any other intent for that slot is 409 `slot_taken`; nothing in this phase resets a slot. A test pins it.
- **D-04: An empty payer must stay retryable.** If the gas estimate fails because the fee wallet holds no test ETH, the answer is 502 `send_failed`/`payer_empty`/`broadcast:false` (retry), never 409 `simulation_failed` (which group_treasury records as HELD, final: `SponsoredFundCreation.php:553-557`). Proven with a zero-balance run on the anvil fork (`anvil_setBalance`) and a unit test of the error mapping. *Reason:* analyzer found `payer_empty` proven only with a stubbed send (`test/unit/safe-create.test.js:526`) while the estimate (`safeCreate.js:253`) runs first; a fresh practice site always starts with an empty fee wallet.

### Site enrolment
- **D-05: Site enrolment is a bearer-authenticated relayer route outside `/send/`** (e.g. `POST /site` and `GET /site`; the planner names it). Body: the site UUID (`strtolower(system.site uuid)`, what `SponsoredFundCreation.php:516` sends). The binding is stored in the relayer's sqlite (on `relayer-data`). **First claim wins and is permanent**: the same UUID again answers 200 (idempotent); any other UUID is 409 `site_mismatch`; no route rebinds, unbinds, enables or changes a limit. *Reason:* the policy file is read once at start in another container and the UUID exists only after install (lead notes); the binding is what gives `perSitePerDay` force (quotas count per site UUID, `creations.js:68-78`); outside `/send/` because `SelfHostedRelayer::failure()` treats a 5xx on `/send/` as an unknown outcome (`SelfHostedRelayer.php:579-605`).
- **D-06: No per-group enrolment.** Every group of the bound site qualifies (every kind of group, not only the everyone-group). The operator file may still list groups as an allow-list for an operator who wants one; with self-binding and no list, all groups of the bound site qualify. `group_not_enrolled` stays for the allow-list case. *Reason:* a bearer holder could enrol any UUID, so a site-driven group list is an audit list, not a bound (analyzer; 1111 plan KTD2 relied on operator curation). The real bounds on a compromised site: the permanent site binding, `perSitePerDay`, the money caps (`cap.js`), one slot per (site, group, network), `fundCreation` only on test networks. README and threat rows say so plainly; they never claim a bound that does not exist.
- **D-07: Creation switched on by what the image ships, not by compose.** The shipped `config/fund-creation.json` becomes `enabled: true` with `siteUuid: ""` meaning "the site binds itself"; an operator-set `siteUuid` still wins (self-binding must then match it). A guard test fails if any `networks.json` entry with `fundCreation: true` is not flagged `testnet: true` (H1, F16). This reverses `creations.js:29`, mutation M153, `creation-policy.test.js:22-26`, README `:463-466` and 1111 plan KTD2/U5; each is updated with the reason. Rollback stays `"enabled": false` plus restart. *Reason:* phase 42 owns `docker-compose.yaml`; the only network that qualifies is a practice one. Recorded as an assumption for the owner: default-on creation for self-hosters on the practice network.
- **D-08: A binding outlives a reinstall that keeps the relayer volume** → `site_mismatch` for ever on that relayer. Accepted and documented: a fresh deploy deletes the volumes (CLAUDE.md "deploy fresh"); the site shows the plain retryable C11 text (`SponsoredFundCreation.php:684-688`), the rest of the site works; the readiness and the drush step say "the fee service is set up for another site". A host-only reset is a todo.

### Drupal side
- **D-09: The client method goes on a new interface, not `GasSponsorInterface`.** gas_sponsor gets `SiteEnrolmentInterface` (planner names it) implemented by `SelfHostedRelayer` (final; private `request()`), its own service alias, and a fixture implementation in `gas_sponsor_fixture`. No existing method of `GasSponsorInterface` changes. *Reason:* a new interface method fatals `FixtureSponsor`, group_treasury's `FakeFundSponsor`, safe_governance's `UnknownOutcomeSponsor`, the anonymous class in safe_smart_accounts' `SponsoredExecuteTest` and phase 41's `StatusFundSponsor`.
- **D-10: `fund-creation-contract.json` stays byte-identical.** Enrolment shapes go in a new fixture shared by the relayer and gas_sponsor only (same "change it in both" rule, a test compares blob hashes or content).
- **D-11: Who enrols: `localnodes_web3`, idempotent and soft.** A service that enrols the site (drush command, planner names it, e.g. `localnodes-web3:enrol`) and a catch-up in `localnodes_web3_cron()` (cron runs every minute) until the relayer answers bound-to-us. The entrypoint calls the drush step non-fatally on every start with web3 on (fresh, resume and redeploy), after the existing `localnodes-web3:check` block, never gating install or ready. An old image (404 with no reason), an unreachable relayer, a missing token, and `site_mismatch` each log one plain line and leave the site working (BUILD-GUIDANCE §5: features "never error"). No token, key or UUID beyond the site's own is printed (GAS-01).
- **D-12: Phase 41's interface is untouched.** Phase 41 depends on `createFund()`, `fundCreation()`, `status()` and on `creation_disabled` / `group_not_enrolled` / `site_mismatch` being 403 before any claim → `SponsorRefusedException` → NOT_SENT, retry TRUE. This phase keeps all of that, so its fakes swap for the real relayer with no change.

### Rehearsal and live run
- **D-13: Local rehearsal on DDEV with the anvil fork** (`scripts/ddev-relayer.sh` builds `repos/gas-sponsor-relayer`, signs only with anvil's public dev account 9; `tests/e2e/fork/fork.sh` local mode). It proves: enrolment binds, a second UUID is refused, a creation goes through to confirmed and `GET /creations` reads it per network, an empty payer is retryable (D-04), the old-image 404 is soft. The driver is a small rehearsal script calling the site's own services (and `require_sponsored_deployment` set in the DDEV site only, never shipped) because nothing on main calls `createFund()` yet (phase 41 unmerged). It is reported as a fork rehearsal, never as the live run. One test site for the lane; load and memory rule before starting it.
- **D-14: The live Sepolia run stops at the first owner item** and becomes the owner list, unless every step needs nothing placed. Expected list: merge the relayer lane branch to its GitHub main so the image workflow publishes; bump the digest in `docker-compose.yaml` (phase 42's file); push gas_sponsor 1.0.x and move `composer.lock` off `eae1283`; provision a practice site; fund its fee wallet with practice ETH (`fund-practice-relayer.yml`, after the todo `2026-11-24-relayer-funding-review-lows.md`); then run the set-up step once phase 41 has merged.

### Threat rows (ids TM-280..TM-289, in the plans' threat tables)
TM-280 self-binding replaces operator-curated groups (EoP; mitigated by binding, quotas, caps, testnet-only); TM-281 rebind resets the site quota (Tampering; no rebind route, test); TM-282 binding outlives reinstall (DoS; accepted, documented, soft); TM-283 shipped enabled meets a future mainnet `fundCreation` entry (EoP; guard test); TM-284 enrol answer read as a send outcome (Tampering; route outside `/send/`); TM-285 old image's 404 blocks install or ready (DoS; non-fatal step, test); TM-286 token or key in drush/log output (Info; output sweep test); TM-287 empty payer becomes HELD (DoS; D-04); TM-288 `actor.uuid` is site-asserted (Spoofing; accepted, per-actor quota bounds an honest site only); TM-289 key or token in rehearsal/live-run evidence (Info; evidence sweep).

### Claude's Discretion
Route and interface names; relayer migration mechanics; whether the cron catch-up stops after a bound answer (state flag) or checks on a slow schedule; the rehearsal script's shape.

### Deferred Ideas (OUT OF SCOPE)
- Host-only reset of a binding or slot (D-08, and phase 41's D-12 reset).
- Real-network creation and who pays (ARCH-03).
- Coolify honouring `COMPOSE_PROFILES` (phase 42, unverified until a practice provision).
- An operator credential separate from the site's bearer (the relayer has one token today, `/ops/recheck` uses it too).
</user_constraints>

<phase_requirements>
## Phase Requirements

No requirement ids are mapped to this phase (CONTEXT lists none; REQUIREMENTS.md was read and `GAS-01` and `UX-01` are the nearest, both Pending under Phase 25 / later). REQUIREMENTS.md is not edited. Proposed phase success criteria for the planner (names are proposals, not ids in any register):

| ID | Criterion | Research support |
|----|-----------|------------------|
| P45-SC1 | A creation slot, its attempts and its quotas are per (site, group, network); an old-schema file migrates in place; `GET /creations/:groupUuid[?chainId=]` answers per network and `chain_id_required` when ambiguous | Q1, Pitfalls 1-2 |
| P45-SC2 | A repeat of a claimed intent answers the stored address with no prediction call; another intent is 409 `slot_taken` | Q2 |
| P45-SC3 | A fee wallet holding nothing answers 502 `payer_empty` `broadcast:false`, slot `not_sent`, no pending row, no open reservation, on both stubbed and anvil runs; a later funded resend of the same intent succeeds | Q3 |
| P45-SC4 | `POST /site` binds first-claim-wins and permanently; `GET /site` reads it; creation reads the bound site; nothing rebinds | Q4 |
| P45-SC5 | `enabled:true, siteUuid:""` ships and self-binds; a non-testnet `fundCreation` network is refused by a guard test and by code | Q4, Pitfall 6 |
| P45-SC6 | `SiteEnrolmentInterface` + fixture in gas_sponsor; no `GasSponsorInterface` change; contract file unchanged; enrolment fixture identical in two repos | Q5 |
| P45-SC7 | `localnodes-web3:enrol` plus cron catch-up plus one non-fatal entrypoint line; every failure soft; no token or key in any output | Q6 |
| P45-SC8 | Fork rehearsal run and reported as a rehearsal; live run ends in a written owner list | Q7, Q8 |
</phase_requirements>

## Summary

The route (`fund-create`) is solid and the lane clone is green: relayer `npm test` ran 396 pass / 0 fail in about 8 s on this machine [VERIFIED: run this session]. Three of the CONTEXT decisions need more than a rename: (a) D-02 changes a SQLite primary key, which SQLite cannot alter, so the relayer's own migration style (`PRAGMA table_info` plus `ALTER`) needs one table rebuild (probe run, works, see Q1); (b) D-03 is not true of the current code order: the prediction check runs before the slot lookup, so an exact repeat after a networks.json or code-hash change gets 400 `prediction_mismatch`, not the stored answer; (c) D-04's premise ("the estimate fails on an empty payer") did not reproduce on anvil, and the real failure there is worse than the CONTEXT thinks (see Q3).

**Q3 finding in one paragraph, scoped honestly.** On a local anvil (`foundry:stable`, anvil 1.5.1) `eth_estimateGas` from a zero-balance account SUCCEEDS, so the code path `simulation_failed` is not what an empty payer hits there. The broadcast is refused with JSON-RPC code -32003 ("Insufficient funds for gas * price + value", capital I). `broadcastOutcome` (queue.js:93-99) only recognises code -32000 with the lower-case geth wording, so it classes this refusal `uncertain`, and `POST /send/safe-create` answered **202 pending with a hash that was never broadcast**, left the slot `pending`, one open spend reservation and one counted attempt. The relayer's own log said "kept as pending". This is the real D-04 defect on anvil. The pinned v1.8.6 anvil and any real Sepolia node were not run (no outside contact, the pinned image is not on this machine): their behaviour is `[ASSUMED]`. The fix therefore needs two independent layers (a node-independent balance read before the reservation, and the -32003 classification), and the second edits `queue.js`, the money path for every send kind, so it carries its own mutation ids.

**Primary recommendation:** Build in this order: (1) relayer db migration + slot key per chain; (2) stored-address-first repeat (D-03); (3) payer-empty hardening (balance pre-check + estimate mapping + -32003 rule); (4) site binding table, `/site` routes and policy self-binding; (5) gas_sponsor interface/fixture + enrolment fixture in both repos; (6) `localnodes_web3` enrol service, drush command, cron step; (7) entrypoint line + stub tests; (8) mutation records; (9) rehearsal tooling and run; (10) owner list. Every relayer plan commits in `repos/gas-sponsor-relayer`, every Drupal-contrib plan in `repos/gas_sponsor`, the rest in the fresh3 worktree.

## Project Constraints (from CLAUDE.md)

- Drupal distribution; pre-launch; every deployed instance is throwaway. Ours: `html/modules/custom/`, `docker/`, `scripts/`, the web3 modules we maintain (gas_sponsor is ours on drupal.org). Contrib/core only by patch in `patches/`.
- Keep a diff that moves money or publishes a release to what its plan says (applies to relayer safeCreate/queue changes: plan each by name).
- `config/install` and `config/optional` are the source of truth; install-time config YAML cannot express goes in `hook_install()`. **No `hook_update_N()` for config. No `drush config:set` in `docker/entrypoint.sh`. No `drush deploy`, no `config:import`, no committing exported YAML to `config/sync/`.**
- The entrypoint is infrastructure only: readiness, install-state detection, module enablement. Enrolment is a drush step that does not write config; that is allowed (it is not a config set) but must stay one non-fatal line.
- Deploy fresh (wipe volumes) to apply config changes. Web3 on only with `WEB3_ENABLED=true`; on a sign-up site the entrypoint runs `localnodes-web3:check` before the marker and ready.
- Session constraints from the task (same authority): never read, print or place a secret or key (only anvil's public dev account 9, as `ddev-relayer.sh` does); never name a `.env` file in a command or recommendation; no outside contact (no public RPC, faucet, GitHub, drupal.org, no image pull); do not touch phase 42's files (`docker-compose.yaml`, provisioning workflows, `CLAUDE.md`, `.env.example`, `docs/SELF-HOST.md`, `compose-env.test.sh`); plain words in anything a visitor reads.
- User global rule (ctx7 for library docs) is in tension with "no outside contact"; no library docs were fetched. All library behaviour here comes from the repo's installed `node_modules` and local probes.
- `.claude/skills` and `.agents/skills` do not exist in this worktree [VERIFIED: `ls` returned "No such file or directory"].

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| Site binding, slot, quotas, caps | Relayer (API/backend + sqlite) | none | Only the relayer holds the key and the money bounds; the site can be compromised |
| Prediction of the Safe address, never recomputed | Relayer (stored at claim) | Drupal reads it | BUILD-GUIDANCE §4 (b) |
| Empty-payer detection | Relayer (balance read, node refusal classification) | Drupal maps `payer_empty` to a plain retry | The relayer owns the payer |
| Enrolment call and retry | `localnodes_web3` (site backend: service, drush, cron) | entrypoint (one non-fatal call) | Token and URL live in `$settings['gas_sponsor']`, only reachable inside Drupal |
| HTTP client for the enrolment route | `gas_sponsor` (generic contrib) | fixture module for tests | One place that knows paths and failure mapping |
| Plain-language messages | Drupal (group_treasury `notSentMessage`) | none | Relayer reasons stay machine words |
| Rehearsal | Local DDEV + anvil containers | none | No outside contact |

## Standard Stack

No new packages anywhere in this phase. Everything uses what the three repos already have.

### Core
| Library | Version | Purpose | Why Standard |
|---------|---------|---------|--------------|
| Node | v24.21.0 on host; `node:24-slim` is v24.22.2 | relayer runtime, `node:sqlite` `DatabaseSync`, `node --test` | already the relayer's runtime [VERIFIED: `node --version`, `docker run node:24-slim --version`] |
| viem | 2.57.10 (relayer lockfile) | RPC, errors (`RpcRequestError`, `InsufficientFundsError` regex `/insufficient funds\|exceeds transaction sender account balance/`) | already used; its node-error class list is at `node_modules/viem/_esm/errors/node.js:90-114` [VERIFIED: read] |
| PHP | 8.3.6 host | gas_sponsor and localnodes_web3 Unit tests | runs there [VERIFIED: 67 tests OK on `SelfHostedRelayerFundCreationTest`] |
| PHPUnit via Drupal core | `html/core/phpunit.xml.dist` | Unit/Kernel tests | existing |
| bash | - | entrypoint and `install-resume.test.sh` | existing |

### Supporting
| Tool | Purpose | When to Use |
|------|---------|-------------|
| `scripts/mutate.mjs` (534 lines) | mutation record for the relayer | every new or changed money/boundary rule |
| `tests/e2e/fork/fork.sh` local mode | keyless anvil on 18545 with Safe 1.4.1 and MockUSDC | fork test, rehearsal |
| `scripts/ddev-relayer.sh` | relayer in DDEV signed by anvil dev account 9 only | rehearsal |
| `scripts/run-phpunit.sh` | Kernel tests in a DDEV sidecar | the localnodes_web3 cron Kernel test |

### Alternatives Considered
| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| Table rebuild for the new PK | A new `creations_v2` table side by side | A rebuild keeps one table name for all prepared statements; side-by-side needs two code paths. Rebuild chosen |
| `site_binding` as its own table | A `meta`-style key/value row | The relayer already has a key/value table at db.js:140-142 (name not re-read here); a dedicated one-row table with `CHECK (id = 1)` makes first-claim-wins an atomic `INSERT OR IGNORE` and is testable alone |
| Chain in the dedupe key | none needed | `findLatestByDedupeKey(chainId, key)` is already per chain (safeCreate.js:227, creations.js:91), so `dedupeKeyOf` stays |

**Installation:** none.

## Package Legitimacy Audit

No external packages are installed or added by this phase (relayer, gas_sponsor, localnodes_web3, entrypoint all use existing dependencies; the rehearsal uses images already on the machine).

| Package | Registry | Age | Downloads | Source Repo | Verdict | Disposition |
|---------|----------|-----|-----------|-------------|---------|-------------|
| (none) | - | - | - | - | - | - |

**Packages removed due to [SLOP] verdict:** none
**Packages flagged as suspicious [SUS]:** none

## Architecture Patterns

### System Architecture Diagram

```
 Site (Drupal)                                   Relayer (Node, sqlite on relayer-data)
 -------------                                   --------------------------------------
 entrypoint (fresh/resume/redeploy, web3 on)
   |- drush localnodes-web3:enrol  (non-fatal)---+
 cron (every minute) -> SiteEnrolment::run() ----+--> POST /site {siteUuid}   (bearer, outside /send/)
   state: enrolled? last attempt? stop reasons          |  first claim wins -> site_binding(1 row)
                                                        |  201 new | 200 same | 409 site_mismatch
                                                        |  403 creation_disabled (policy off)
                                                        |  503 web3_disabled / unavailable | 404 (old image)
 group_treasury SponsoredFundCreation::start()          |
   |- gas_sponsor.sponsor->createFund() --------------> POST /send/safe-create
   |                                                    1 policy: enabled? bound site == body site? allow-list?
   |                                                    2 network: fundCreation && testnet (NEW code gate)
   |                                                    3 stored slot for (site,group,chain)?  exact repeat -> stored answer (NEW order)
   |                                                    4 prediction check vs fresh relayer prediction (only for a NEW claim)
   |                                                    5 claim slot+attempt in one transaction (quota per site/chain)
   |                                                    6 balance pre-check (NEW) -> 502 payer_empty broadcast:false
   |                                                    7 estimate -> fees -> cap.reserve -> queue.enqueue
   |                                                    8 broadcastOutcome: -32003 insufficient funds => 'refused' (NEW)
   |- gas_sponsor.sponsor->fundCreation(group) -------> GET /creations/:groupUuid[?chainId=]
   |                                                    bound site + (chain given | the one fundCreation chain)
   v                                                    404 creation_not_found | 400 chain_id_required | 200 view
 plain C08/C11 messages (unchanged)
```

### Recommended Project Structure (by repo; plans must say which repo commits which file)

```
repos/gas-sponsor-relayer/            (branch p45-fee-wallet-routes, origin ~/hub bare repo)
  src/db.js            slot PK rebuild, creation_attempts.chain_id, site_binding table + API
  src/creations.js     policy parse (self-binding), boundSite(), quotaVerdict(db,policy,site,chainId,actor,now)
  src/server.js        ROUTES + handlers: POST /site, GET /site; creationStatus(chainId)
  src/sends/safeCreate.js   order change (D-03), balance pre-check, testnet gate, bound-site read
  src/queue.js         broadcastOutcome -32003 rule (own mutation ids)
  config/fund-creation.json  enabled:true, siteUuid:"", groups:[], limits {1,3}
  test/fixtures/site-enrolment-contract.json   (new; proposal name)
  test/unit/*, test/MUTATIONS.md, scripts/mutate.mjs, README.md
repos/gas_sponsor/                    (branch p45-fee-wallet-routes)
  src/SiteEnrolmentInterface.php, src/Value/SiteEnrolment.php (proposals)
  src/SelfHostedRelayer.php (implements both), gas_sponsor.services.yml (new public alias)
  tests/modules/gas_sponsor_fixture/... FixtureSiteEnrolment
  tests/fixtures/site-enrolment-contract.json, tests/src/Unit/SelfHostedRelayerSiteEnrolmentTest.php
fresh3 worktree
  html/modules/custom/localnodes_platform/modules/localnodes_web3/
    src/Sponsor/SiteEnrolment.php, src/Drush/Commands/Web3EnrolCommands.php, localnodes_web3.module (cron)
  docker/entrypoint.sh, scripts/ops/tests/install-resume.test.sh
  scripts/rehearsal/p45-*.sh|php, 45-run-test.sh (runner), tests/e2e/fork/compose.yaml (image override)
```

### Pattern 1: Migration in the relayer's own style (probe-verified)
**What:** detect old shape with `PRAGMA table_info`, rebuild in one transaction. Keep `CREATE TABLE IF NOT EXISTS` for fresh files with the new PK.
```js
// db.js, after the CREATE TABLE block (proposal; probe in scratchpad mig.mjs ran this SQL)
const pk = db.prepare('PRAGMA table_info(creations)').all().filter((c) => c.pk).sort((a, b) => a.pk - b.pk).map((c) => c.name);
if (pk.join(',') === 'site_uuid,group_uuid') {
  db.exec('BEGIN');
  db.exec(`CREATE TABLE creations_new (... same columns ..., PRIMARY KEY (site_uuid, group_uuid, chain_id));
    INSERT INTO creations_new SELECT <all columns> FROM creations;
    DROP TABLE creations; ALTER TABLE creations_new RENAME TO creations;`);
  db.exec('ALTER TABLE creation_attempts ADD COLUMN chain_id INTEGER');
  db.exec('UPDATE creation_attempts SET chain_id = (SELECT c.chain_id FROM creations c WHERE c.site_uuid = creation_attempts.site_uuid AND c.group_uuid = creation_attempts.group_uuid) WHERE chain_id IS NULL');
  db.exec('COMMIT');
}
```
Probe output (this session): `pk before site_uuid,group_uuid` / `pk after site_uuid,group_uuid,chain_id`, attempt row backfilled with chain 11155111 [VERIFIED: probe run]. The in-code version must roll back on error and must work on a file where `creation_attempts` already has `chain_id` (fresh schema creates it with the column).

### Pattern 2: Bound-site helper
One function `boundSite(policy, db)` returning the operator `policy.siteUuid` if non-empty, else the DB binding, else `null`. Replace the two reads of `policy.siteUuid` (safeCreate.js:183 and server.js:218) with it.

### Anti-Patterns to Avoid
- **Re-predicting for a repeat:** never compare a repeat's `predictedAddress` with a fresh prediction before consulting the stored slot (see Q2).
- **A route under `/send/` for enrolment:** `SelfHostedRelayer::failure()` turns any non-provable `/send/` failure into an unknown outcome (D-05).
- **Treating "estimate failed" as the empty-payer signal:** it is node-dependent (Q3).
- **`git add -A` in the fresh3 worktree:** `.ddev/config.local.yaml` is not gitignored here (`git check-ignore` printed nothing) [VERIFIED].

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| First-claim-wins binding | read-then-write | one `INSERT OR IGNORE` into a one-row `CHECK (id = 1)` table, then read | Two requests cannot both win; mirrors the slot claim's synchronous transaction |
| Idempotent JSON validation | ad-hoc checks | the existing exact-key helpers (`sameKeys`, `UUID`) in creations.js | Established pattern, frozen objects |
| Route 401 coverage | hand tests | add the new routes to `ROUTES` in test/unit/auth.test.js:8 | The table-equality test fails otherwise |
| Rehearsal chain | a fresh anvil setup | `tests/e2e/fork/fork.sh up ethereum_sepolia` local mode + `scripts/ddev-relayer.sh` | Already deploys Safe 1.4.1 and MockUSDC at registry addresses |
| Output secrecy | a custom redactor | print fixed sentences only (pattern: `Web3CheckCommands`), plus a sweep test | Same rule as `localnodes-web3:check` |

**Key insight:** every new rule here sits on a money or authority boundary; each needs a mutation id, not only a unit test.

## Research Answers (the nine questions)

### Q1. Slot per (site, group, network): where the key lives, and the migration

Where the (site, group) key is used (all read this session unless marked):
- `creations` table PK `(site_uuid, group_uuid)` [VERIFIED: db.js:168 `PRIMARY KEY (site_uuid, group_uuid)`], `chain_id INTEGER NOT NULL` is already a column [VERIFIED: db.js:151].
- `creation_attempts` has no chain column [VERIFIED: db.js:172-179, index `creation_attempts_site ON creation_attempts (site_uuid, state, at)` at :180].
- Statements and calls (line numbers from the earlier read this session, re-confirm at plan time): `getCreation` (269), `updateCreation` (273), `siteAttempts`/`actorAttempts` (277-278), `insertCreationAttempt` (633), `countedCreationAttempts` (641); safeCreate.js:216, 224, 226 [VERIFIED above]; creations.js:68-78 `quotaVerdict` [VERIFIED]; server.js:216-223 [VERIFIED].
- `dedupeKeyOf(site, group)` is `safe-create:${siteUuid}:${groupUuid}` [VERIFIED: safeCreate.js:164]. The queue lookup is already `findLatestByDedupeKey(v.chainId, dedupeKey)` [VERIFIED: safeCreate.js:227, creations.js:91, 117], so the dedupe key does NOT need the chain.
- The deployed image (commit 550c0f2) has no creation table: `git show 550c0f2:src/db.js | grep -c creations` printed `0` [VERIFIED]; so only dev/DDEV volumes can hold slots. (That the pinned digest corresponds to 550c0f2 is [CITED: docker-compose.yaml comment]; not verified here.)

Recommendation:
- Rebuild `creations` with `PRIMARY KEY (site_uuid, group_uuid, chain_id)` (Pattern 1); add `creation_attempts.chain_id INTEGER` with backfill; add an index `(site_uuid, chain_id, state, at)`.
- Signatures: `getCreation(site, group, chainId)`, `countedCreationAttempts(site, chainId, since, actor?)`, `insertCreationAttempt({siteUuid, groupUuid, chainId, actorUuid}, at)`. `quotaVerdict(db, policy, siteUuid, chainId, actorUuid, nowS)`.
- Test impact: about 22 call sites in `test/unit/safe-create.test.js` and 8 in `creation-policy.test.js` use the old db signatures (e.g. `db.countedCreationAttempts(REQ.siteUuid, 0)` at safe-create.test.js:~645, `db.getCreation(REQ.siteUuid, REQ.groupUuid)` at :~619); they change mechanically. Also `recoverCreations` already uses `slot.chainId` [VERIFIED: creations.js:117].
- `GET /creations/:groupUuid`: the router already works on `url.pathname`, so `?chainId=` is tolerated today (server.js router, read earlier). Behaviour: `chainId` given and a valid integer: look up that slot; not given: the one network marked `fundCreation` (from `networks`), and if more than one is marked, 400 `{error:'bad_request', reason:'chain_id_required'}`; a chain not marked or an unbound site: 404 `{error:'not_found', reason:'creation_not_found'}` (the frozen contract's 404 shape [VERIFIED: contract `statusResponses.none` = `{"status":404,"body":{"error":"not_found","reason":"creation_not_found"}}`]). gas_sponsor's `fundCreation($uuid)` sends no query and keeps working [CITED: earlier read of SelfHostedRelayer.php].

### Q2. D-03: never re-predict

Current order [VERIFIED: safeCreate.js:203-204]: `const initializer = buildInitializer(...)` then `if (predictAddress(deployment, initializer, v.saltNonce, code.hash) !== v.predictedAddress) return badRequest('prediction_mismatch');`, and only after that, at :216, the slot is looked up. Also the network gate (:189) and `creationCode` read (:195) run before the slot. Consequence: after a `networks.json` edit or a different creation-code hash, an exact repeat of a claimed intent answers 400 or 403, not the stored address. The stored address is `slot.predictedAddress` [VERIFIED: safeCreate.js:169 answer() uses `slot.predictedAddress`, :230 stores `v.predictedAddress`], and `updateCreation` is called with `claimed` that carries the new request's values only for a `not_sent` slot (same digest, so same values).

Recommendation: after the policy steps (:182-184) and before the network gate, do one read: `slot = db.getCreation(site, group, chainId)`; if `slot && slot.digest === digest && slotState(db, slot).status !== 'not_sent'` return `answer(slot, state, 202, true)`; if `slot && slot.digest !== digest` return 409 `slot_taken`. The digest is `intentDigest(v)` (pure, no chain read). Keep the in-transaction recheck at :216-222 for the race. Tests: (a) repeat after switching the stub's creation-code reader to a different hash still answers the stored address and the creation-code reader's call count does not rise; (b) a different intent is 409 `slot_taken`; (c) `GET` unchanged; (d) after not_sent then resend, SQL columns `intent_uuid, digest, predicted_address, owners, threshold, salt_nonce, chain_id` are byte-equal before and after (an SQL dump compare). Mutants: stored-address-first order; `updateCreation` never changes intent/predicted/digest.

### Q3. D-04: empty payer (the key finding, with its scope)

Observed this session, in a throwaway local container, **anvil 1.5.1-stable in local mode only**:
1. `eth_estimateGas` from a zero-balance account **succeeds** (also with value and fee fields). So on this node `simulation_failed` (409) is not what an empty payer hits.
2. `eth_sendRawTransaction` from a zero-balance key is refused with JSON-RPC code **-32003**, viem `TransactionRejectedRpcError`, details "Insufficient funds for gas * price + value" (capital I).
3. `broadcastOutcome` [VERIFIED: queue.js:96-97]:
```js
  const answer = list.find((x) => x?.name === 'RpcRequestError' && x.code === REFUSAL_CODE);
  if (answer && REFUSALS.some((r) => r.test(String(answer.details ?? '').trim()))) return 'refused';
```
with `const REFUSAL_CODE = -32000;` [VERIFIED: queue.js:76] and `/^insufficient funds for gas \* price \+ value/i` as the first of the REFUSALS [VERIFIED: queue.js:63]. The anvil answer matches the text (the regex is case-insensitive) but not the code, so the result is `'uncertain'` (queue.js:98).
4. Measured result of a relayer run on a local anvil fork with `anvil_setBalance` 0 on the relayer account: `POST /send/safe-create` answered **202 pending with a phantom hash**; slot `pending` forever; 1 pending queue row; 1 open spend reservation; log line "the node's answer was lost or unclear; kept as pending". What the queue does with that phantom row later was not traced (it keeps the row as possibly live; a receipt would never come). Treat "stuck for ever until an operator looks" as `[ASSUMED]`.
5. A minimal rule added in a scratch copy (a new `RpcRequestError` code -32003 + details `/^insufficient funds for gas \* price \+ value/i` returning 'refused', inserted before `const answer = ...`) turned the same run into 502 `{"error":"send_failed","reason":"payer_empty","broadcast":false}`, slot `not_sent`, 0 pending rows, 0 open spend [VERIFIED: probe run, scratch copy only].

Everything beyond local anvil 1.5.1 is `[ASSUMED]`: pinned anvil v1.8.6 (image not on this machine; pulling it is outside contact), geth (-32000, lower-case wording, which the existing REFUSALS rule already handles), reth/erigon/Alchemy/Pocket (unknown code and wording), and whether a real node's `eth_estimateGas` rejects an empty payer (CONTEXT's premise; geth estimates with gasPrice 0 so likely not, `[ASSUMED]`).

So D-04 must be built node-independent first, with the node-specific classification as a second layer:

1. **Primary (node-independent): a balance read before the cap reservation.** In `safeCreate`, after fees and `gasLimit`, read `clients.publicClient.getBalance({address: config.address})`; if `balance < gasLimit * fees.maxFeePerGas`: `giveBack()`, log one line, return `{status: 502, body: {error:'send_failed', reason:'payer_empty', broadcast:false}}`. If the balance read itself throws, proceed (unreadable is not empty; the later layers still apply). Test stub already has a `balance` option (default 5 ETH in test/helpers/stub.js, read earlier), so the unit test is cheap: `balance: 0n`.
2. **Estimate catch:** if the estimate error text matches `/insufficient funds|exceeds transaction sender account balance|insufficient allowance/i` (viem's own `InsufficientFundsError.nodeMessage` for the first two [VERIFIED: node_modules/viem/_esm/errors/node.js:114]), return payer_empty instead of 409 `simulation_failed`, still after `giveBack()`. A genuine revert stays 409.
3. **Belt: queue.js `broadcastOutcome`:** add an `RpcRequestError` with code -32003 whose details match the same insufficient-funds regex to 'refused' (insert before `const answer`, so the mutation harness' two-line `find` pair `return 'refused';\n  return 'uncertain';` and M4's `x?.name === 'RpcRequestError' && x.code === REFUSAL_CODE` text still match exactly once). **This edits the money path for every send kind (safe-exec, ens, reality), not only safe-create.** It needs its own plan task, its own mutation ids and the full relayer suite plus fork tests; the diff must be exactly the rule and its tests.
4. Safe-create's existing mapping at :295 (`INSUFFICIENT_FUNDS = /insufficient funds/i`, [VERIFIED: safeCreate.js:162]) then maps a refused enqueue to `payer_empty`.

Tests to write (red first): unit: `balance: 0n` gives 502 payer_empty, attempts counted 0, reservations open 0, slot `not_sent`, `calls.send === 0`, and an immediate funded resend of the same intent gives 202; unit: `estimateError` insufficient-funds gives payer_empty; unit: `sendError` constructed with code -32003 and the capital-I details gives payer_empty (helper `refusal(message, code)` in test/helpers/node.js:23 accepts a code, read earlier); queue unit: the new -32003 rule, a -32003 with other text stays 'uncertain'. Fork test: `anvil_setBalance` to 0, POST gives 502 payer_empty and the db is clean, restore, resend gives 202 and the slot ends confirmed after `untilFinalized`. Existing stubbed test near safe-create.test.js:526 (`'an empty payer (insufficient funds)'`) stays.

### Q4. Site binding (D-05..D-07)

Proposed names (all proposals): table `site_binding(id INTEGER PRIMARY KEY CHECK (id = 1), site_uuid TEXT NOT NULL, bound_at INTEGER NOT NULL)`; route `POST /site` body exactly `{"siteUuid":"<lower-case uuid>"}`; `GET /site` returns `{"bound":false}` or `{"bound":true,"siteUuid":"..."}`.

Answers (proposed; the contract fixture for these is new):
| Case | Status | Body |
|------|--------|------|
| first bind | 201 | `{"siteUuid":..., "bound":true, "created":true}` |
| same UUID again | 200 | same, `created:false` |
| other UUID | 409 | `{"error":"conflict","reason":"site_mismatch"}` |
| bad body / not exact key / not a lower-case UUID | 400 | `{"error":"bad_request","reason":"invalid_body"}` (pick one reason word and keep it) |
| creation policy disabled | 403 | `{"error":"forbidden","reason":"creation_disabled"}` (discretion; avoids binding on a relayer an operator switched off) |
| web3 off | 503 | existing `web3_disabled` (the web3-off gate answers before routes, see web3-disabled.test.js:105-130) |
| no/wrong bearer | 401 | existing `requireToken` |

Policy semantics (reverses creations.js:29):
- Remove [VERIFIED: creations.js:29] `if (value.enabled && value.siteUuid === '') return { ok: false, error: 'an enabled policy names its siteUuid' };`. `enabled:true` with `siteUuid:""` is self-binding. A non-empty `siteUuid` is the operator's and wins: `POST /site` must equal it; a stored DB binding is then ignored (`boundSite` returns the operator value first). If an operator sets `siteUuid` later than a self-bind to another site, the operator wins, the old slots are simply not read; GET /site reports the operator's site. This is the answer to "rebinding", and it is an Open Question for the lead only for wording.
- Unbound relayer + `POST /send/safe-create`: `v.siteUuid !== boundSite` where `boundSite` is null/'' gives the existing 403 `site_mismatch` [VERIFIED: safeCreate.js:183, and the contract has `{"status":403,"body":{"error":"forbidden","reason":"site_mismatch"}}`]; no new reason word is needed, so group_treasury maps it to C11 plain text already (`site_mismatch` case [VERIFIED: SponsoredFundCreation.php:684-688 region read this session]).
- `groups: []` currently fails the allow-list [VERIFIED: safeCreate.js:184 `if (!policy.groups.includes(v.groupUuid)) return forbidden('group_not_enrolled');`]. D-06 needs: empty list = no allow-list; non-empty list and group absent = `group_not_enrolled`. `[ASSUMED]` that the same holds with an operator `siteUuid` and an empty list (CONTEXT does not say; both readings are safe, the simpler one is chosen). Listed as an Open Question.
- Shipped `config/fund-creation.json` becomes `{enabled:true, siteUuid:"", groups:[], limits:{perActorPerDay:1, perSitePerDay:3}}`. `Dockerfile` copies `src` and `config` into the image [CITED: earlier read], so it ships.
- Tests that change: `creation-policy.test.js` "shipped file is valid and off" (22-26), the "enabled policy names its site" cases (`{...GOOD, siteUuid: ''}` in the bad list and the `invalid.json` load test), safe-create.test.js C11 tests (~121-135: `'creation off'`, `'a wrong site'`, `'an unenrolled Group'` [VERIFIED: read lines 118-125]). The unenrolled-Group case needs a policy with a non-empty `groups` list.
- Testnet guard (D-07): the guard test asserts every `networks.json` entry with `fundCreation: true` has `testnet: true`. Also gate in code (recommended, cheap, covers a mistyped future entry): in safeCreate.js:189 and allowlist.js:141 (`entry?.fundCreation !== true || entry.sponsoring === false`, earlier read) require `entry.testnet === true`. Both are new mutants.
- Route-table updates: `ROUTES` in server.js (28-44) and its handler table (equality check throws if they differ, server.js:346 earlier read); test/unit/auth.test.js:2-26 list [VERIFIED: read]; test/unit/web3-disabled.test.js sorted list at :108 [VERIFIED: read lines 105-112] and its per-route loop; README HTTP table (~50-72), "Sponsored fund creation" section (434-470, notably the sentence "No route enrolls a Group" at :463 and the "shipped file is off" at :466-467) and the config table row (:632).

### Q5. gas_sponsor interface and fixtures (D-09, D-10)

- `SelfHostedRelayer` is `final`, has private `request(string $method, string $path, ?array $json, array $expected, ?int &$code = NULL)` and `failure()` (earlier read, SelfHostedRelayer.php ~579-605): 429 `setup_limit` on the create path; 403/400/404/413 to `SponsorRefusedException(reason)`; 409 to `SponsorConflictException`; 503 to `SponsorNotConfiguredException`; 401 to `SponsorUnavailableException('unauthorized')`; `/send/` 502 `broadcast:false` to Unavailable; any other `/send/` failure to `SponsorOutcomeUnknownException`; other paths to Unavailable. Routes outside `/send/` can therefore never produce OutcomeUnknown (this is TM-284's test).
- Add `SiteEnrolmentInterface` (proposal: `enrolSite(string $site_uuid): SiteEnrolment` and `siteBinding(): ?SiteEnrolment`), implemented by `SelfHostedRelayer` (`final class SelfHostedRelayer implements GasSponsorInterface, SiteEnrolmentInterface`), alias `gas_sponsor.site_enrolment` (public, factory-free: `alias` to `gas_sponsor.relayer`, mirroring the existing `gas_sponsor.sponsor` alias in gas_sponsor.services.yml). `GasSponsorInterface` and its methods (status, registerGroup, sponsorSafeExecution, registerName, job, startExecution, postAnswer, execute, events, sendStatus, createFund, fundCreation) are untouched.
- Failure mapping (all existing exception classes): 409 `site_mismatch` to `SponsorConflictException` (carry the reason); 404 with reason `not_found`/none to `SponsorRefusedException` reason `not_found` (the old image: soft, "fee service is old"); 403 `creation_disabled` to Refused; 503 `web3_disabled` to `SponsorNotConfiguredException`; 401 to Unavailable; transport to Unavailable.
- Fixture: `tests/modules/gas_sponsor_fixture` decorates `gas_sponsor.sponsor` with `FixtureSponsor` (scenarios through State key `gas_sponsor_fixture.scenario`, calls under CALLS_KEY, earlier read). Add `FixtureSiteEnrolment` decorating the new alias with the same scenario mechanism: scenarios `bound`, `already_bound`, `site_mismatch`, `old_image`, `disabled`, `unreachable`, `unauthorized`.
- Guards that matter [VERIFIED: GuardTest.php read in full]: the module's non-test files may not contain any of: a 40-hex address, chain ids (`11155111`, `84532`, `31337`...), host names, the words `sepolia/hardhat/mainnet/goerli/holesky`, and `local\s*nodes` (case-insensitive; "localnodes" or "Local nodes" in code, YAML, json, even comments in scanned types) [VERIFIED: patterns at GuardTest.php:43-47 and :74]. Member-visible strings (`t()`, `TranslatableMarkup`, twig `|t`) may not contain the banned words list (`gas`, `transaction(s)`, `module(s)`, `safe` capitalised, `signature(s)`, `sepolia`, `testnet(s)` and others, GuardTest.php:64-69). New code and docblocks in gas_sponsor must name neither the distribution nor a network; the site UUID wording "site" is fine. `tests/` is skipped from scanning (:84 `SKIP_SEGMENTS`), so the fixture and test files may name them.
- `RouteMethodsGuardTest` only reads `*.routing.yml` [VERIFIED: read in full]; gas_sponsor adds no route here, so it is unaffected.
- D-10: `fund-creation-contract.json` blob `b98a308977a3339ff13baf356e5e100c42a4a68e` stays untouched (re-hash at the end: `git hash-object` in both repos). New fixture `site-enrolment-contract.json` (proposal) in relayer `test/fixtures/` and gas_sponsor `tests/fixtures/`; no CI sees both repos, so each test pins the same sha256 constant, and a lane-side script compares the two copies. 
- **Contract wording conflict (Open Question 1):** the frozen contract's `rules.slot` reads "one per (siteUuid, groupUuid), for ever" [VERIFIED: jq output]; D-02 makes it one per (site, group, network). D-10 forbids editing the file. For the single practice network the statements agree; the per-network extension must be stated in the new fixture and the relayer README so nothing contradicts the frozen text silently.
- Tests: `tests/src/Unit/SelfHostedRelayerFundCreationTest.php` (MockHandler + history + SENTINEL token; 67 tests OK in ~3 s on host) is the pattern; a Kernel test for the fixture follows `SetupScenariosTest` (modules `['system','user','gas_sponsor','gas_sponsor_fixture']`). Kernel tests do not run on the host (below).

### Q6. localnodes_web3: drush, cron, entrypoint (D-11)

Facts read: `Web3CheckCommands` uses `#[CLI\Command(name: 'localnodes-web3:check')]`, prints only the relayer address on stdout or `Web3 check failed: <code>` on stderr with exit 1; no `drush.services.yml` (Drush discovers commands by attribute). `localnodes_web3.module:340-342` [VERIFIED: grep output this session]: `function localnodes_web3_cron(): void { FeeStatusRefresh::fromContainer(\Drupal::getContainer())->run(); }`. `FeeStatusRefresh` is the model: closure sponsor, never throws, `fromContainer`. Cron job `config/optional/ultimate_cron.job.localnodes_web3_cron.yml` runs `'* * * * *'` (earlier read). Token and URL exist only in `$settings['gas_sponsor']` (set at html/sites/default/settings.php:254-258 from env `SPONSOR_RELAYER_URL`/`SPONSOR_RELAYER_TOKEN`); `localnodes_web3` never reads them, only the `gas_sponsor.site_enrolment` service does.

Design (names proposals):
- `Drupal\localnodes_web3\Sponsor\SiteEnrolment`: constructor takes a `\Closure` returning `SiteEnrolmentInterface`, `StateInterface`, a time closure and the site UUID closure (`strtolower((string) \Drupal::config('system.site')->get('uuid'))`, same value `SponsoredFundCreation.php:516` sends). Method `run(bool $force = false): string` returns a fixed code from a closed list, e.g. `bound`, `already_bound`, `site_mismatch`, `service_old`, `not_set_up`, `creation_off`, `unreachable`, `skipped`.
- State keys (proposals): `localnodes_web3.site_enrolled` (flag; once `bound` or `already_bound`, cron stops asking), `localnodes_web3.site_enrol_last` (`{time, code}`), and `site_mismatch` sets `localnodes_web3.site_enrol_stop` (permanent; the drush command with `--force` still asks). Retry cadence for `service_old`, `unreachable`, `not_set_up`, `creation_off`: not more than once per 10 minutes (cron runs each minute; a slow schedule stops log noise) `[ASSUMED]` cadence, discretion.
- Drush: `localnodes-web3:enrol` (alias none), output only fixed sentences: `Site enrolled with the fee service.`, `Site was already enrolled.`, `The fee service is set up for another site.`, `The fee service is an older version and cannot enrol sites yet.`, `The fee service is not set up here.`, `The fee service could not be reached.`. Never the token, the key, the UUID or a URL. Exit code 0 for every soft outcome (the entrypoint treats it as non-fatal anyway) so a manual run on an old image does not look like an install failure; a bad invocation is the only non-zero.
- Cron: add a call after `FeeStatusRefresh` in `localnodes_web3_cron()`, wrapped so it never throws.
- D-08/D-11 conflict (Open Question 2): `Web3ReadinessCheck` gates ready; D-11 says enrolment never gates. Recommended resolution: enrolment is NOT a readiness code and not part of the check output; the "set up for another site" line comes from the enrol command and one log line, and is the only place D-08's wording is realised. The planner must not add an enrolment code to `Web3ReadinessCheck`'s fixed code list (and its 9-test class).
- Tests: `localnodes_web3` cannot be enabled in a Kernel test (the comments in `Web3ReadinessCheckTest` and `FeeStatusOnCronTest` say so, earlier read), so: Unit tests with the fixture class under `UnitTestCase`, plus one Kernel test of the cron hook via `require_once` of the `.module` file (pattern `FeeStatusOnCronTest`, extends `SafeKernelTestBase`). `Web3ReadinessCheckTest` ran 9 tests OK in 0.3 s from the module dir [VERIFIED: run].
- Entrypoint [VERIFIED: docker/entrypoint.sh:284-300] `web3_ready_check` loops `$DRUSH localnodes-web3:check`. The check block is `if [ "${WEB3_ENABLED:-false}" = "true" ] && [ "${ORGANIZER_DONE:-false}" = "true" ] && [ "${SIGNUP_RUN:-false}" = "true" ]; then FAIL_REASON=web3_check_failed; web3_ready_check; FAIL_REASON=install_failed; fi` followed by `$DRUSH state:set "$INSTALL_MARKER" ...` [VERIFIED: lines 451-457]. In the redeploy branch the ready block (inside `if [ -n "$ORGANIZER_EMAIL" ] && [ -n "${PROVISION_ID:-}" ] && ...`, ~620-648) only runs for sign-up sites. So enrolment must not live inside either gate: add one helper
```bash
web3_enrol() {   # non-fatal: a failure here never changes install, ready or exit status
  [ "${WEB3_ENABLED:-false}" = "true" ] || return 0
  $DRUSH localnodes-web3:enrol || echo "Warning: the fee service enrolment step did not finish; cron will retry."
}
```
and call it (a) in `run_post_install()` after the check block and before the install-marker line, and (b) in the redeploy branch after the module enable (and not when `REDEPLOY_W3_EN_FAILED=true`), before the demo-module step. The script runs under `set -e` with an EXIT trap using `FAIL_REASON`, so the `||` form is required. Unattended-run cost: one drush bootstrap per start.
- Entrypoint test [VERIFIED: install-resume.test.sh:187-191]: the drush stub is a `case` with per-command arms; an unknown command falls to the end and exits 0 (`esac; exit 0`, lines 217-218), so an unstubbed enrol would silently pass; add `localnodes-web3:enrol)` arm that records the call in the existing `seq` log, honours a `FAIL_ENROL` knob (print a fixed line to stderr, exit 1), and checks: enrol called once on fresh, resume and redeploy with `WEB3_ENABLED=true`; zero with web3 off; with `FAIL_ENROL=1` the exit code, the ready callback and the install marker are unchanged. The ordered-sequence assertions use `order()` which greps a fixed verb list (`site:install|en localnodes_platform |localnodes:topic-types|localnodes:organizer-setup|...`) [VERIFIED: read line 355 region], so an extra enrol line does not disturb them. Baseline: `bash scripts/ops/tests/install-resume.test.sh` = 241 passed, 0 failed, ~8 s [VERIFIED: run, no Docker].

### Q7. Rehearsal (D-13), keyless and offline

Facts [VERIFIED by running this session unless noted]:
- `fork.sh up ethereum_sepolia` local mode works with a plain anvil (`--chain-id 11155111`), deploys vendored Safe 1.4.1 at the canonical addresses and MockUSDC at the registry USDC address; all 11 `fork.sh check` lines `CODE OK`; about 4 s.
- **The pinned compose image `ghcr.io/foundry-rs/foundry:v1.8.6@sha256:4a16a86f...` is not on this machine.** Only `ghcr.io/foundry-rs/foundry:stable` (anvil 1.5.1, digest 0437...) is. `fork.sh up` as committed would pull from ghcr.io = outside contact. Workaround proved in a scratch copy: use `:stable`. Recommended tracked change (our file, not phase 42's): `image: ${LN_FORK_IMAGE:-<pinned reference>}` in tests/e2e/fork/compose.yaml, and set `LN_FORK_IMAGE=ghcr.io/foundry-rs/foundry:stable` locally. Needs a lead ruling only if the lead would rather allow a one-off pull.
- The anvil container name (`fresh3-e2e-anvil-ethereum-sepolia`) and host port 18545 are machine-global (forks.json, earlier read): another lane running `fork.sh` collides. Check `docker ps` first; the scratch container from this research was removed (`fork.sh down all` printed `down all`, no anvil or `fresh3-e2e` network remains).
- `test/helpers/fork.js:72` throws when the node is not forking (`meta.forkedNetwork` check, earlier read), so `npm run test:fork` cannot run keyless as committed. With a one-line relaxation (`if (!meta?.forkedNetwork && process.env.FORK_ALLOW_LOCAL !== '1') throw ...`) `FORK_ALLOW_LOCAL=1 node --test --test-concurrency=1 test/fork/safe-create.fork.test.js` passed 4/4 in 0.7 s. Only that one fork file was run; the other fork files were not tried.
- Fork mode (`LN_FORK_URL_*`) needs a provider URL: outside contact; use local mode only.
- The relayer Dockerfile builds on a `node:24-...` base by digest that is not local, and runs `npm ci --omit=dev` [VERIFIED: `docker history` of the other lane's built relayer image shows `RUN npm ci --omit=dev` and copy steps]; a DDEV relayer build here may pull the base and run npm (outside contact). Fallbacks: (a) reuse a locally built image tag if the lead agrees, (b) rehearse the relayer as `docker run` of `node:24-slim` (already local, v24.22.2) with the repo mounted read-only and `node src/server.js` (healthz answered `ok` in this session, no network), exposing the port on 127.0.0.1 and joining the anvil network. Option (b) was verified for startup only (web3 off). Ask the lead which; flagged as Open Question 4.
- DDEV lane project: none exists. Create an untracked `.ddev/config.local.yaml` modelled on phase 41's (name `ln-p45-fee-wallet-routes`, `web_environment` with `WAAP_ENVIRONMENT=staging`, `WEB3_ENABLED=true`, `SAFE_RPC_URL_ETHEREUM_SEPOLIA=http://anvil-ethereum-sepolia:8545`, an unused `host_webserver_port` such as "22998"; used: 22993-22997, 22999, 23038, 23999, 24043, 24051). It is not gitignored; never `git add -A`. The image `ddev/ddev-webserver:v1.25.5-ln-p45-fee-wallet-routes-built` must be built (extra package layer cached `[ASSUMED]`; else apt = outside contact).
- Sequence: `scripts/ddev-relayer.sh enable` (builds the relayer, writes the generated token; never print it), `ddev start`, `fork.sh up ethereum_sepolia` (with the image override), `LN_SITE_PROJECT=ln-p45-fee-wallet-routes fork.sh connect`, `ddev drush site:install social -y` then `git checkout HEAD -- html/sites/default/settings.php`, `ddev drush en localnodes_platform -y`, `ddev drush en localnodes_web3 -y`, `ddev drush cr` (from tests/e2e/site/build.sh:105-121, which is restricted to phase-21 project names, so copy the steps, not the script).
- Driver: a `drush php:script` seeded like tests/e2e/seed-e2e.php (organizer, approver, member with anvil dev accounts, a flexible group) calling the real `group_treasury.sponsored_fund_creation` service `start(GroupInterface $group, AccountInterface $actor, string $actor_address, SafeNetworkInterface $network, array $owners, int $threshold, string $salt_nonce, string $label)` (group_treasury 1.0.x `3590ed3`). `start()` does not read `isRequired()`, so `require_sponsored_deployment` (default false [VERIFIED: safe_smart_accounts config/install settings, line 27, earlier read]) need not be set; it requires `mayCreate` (member with 'manage group_treasury'). The prediction reads `proxyCreationCode` from the RPC, hence the RPC override env. After `start()`, mine blocks (`anvil_mine`) until finalized for confirmed.
- Rehearsal checks (D-13): enrol binds; a second UUID gives 409; creation reaches confirmed and `GET /creations` reads per network; empty payer (`anvil_setBalance` 0 on the relayer account then restore) is retryable and a later resend works; old-image 404 soft (run a relayer from the pinned older code or a stub returning plain 404). Reported as a fork rehearsal, never as the live run.
- Evidence sweep (TM-289): the sweep must find the token without naming an env file: read it from the running site with `ddev exec printenv SPONSOR_RELAYER_TOKEN` into a shell variable and `grep -F` the evidence files for it, never echoing the variable. Same for the relayer account's 40-hex address is fine to appear; any 64-hex string is a failure candidate except tx hashes (sweep reports counts, not values).

### Q8. D-14 owner items (confirmed by reading)

- Relayer `.github/workflows/image.yml` runs on push to `main` (and manual), builds `ghcr.io/localnodes/gas-sponsor-relayer`, runs `npm test` first, pushes SHA and `main` tags and prints the digest in the step summary [CITED: earlier read].
- fresh3 `docker-compose.yaml:192-193` pins `ghcr.io/localnodes/gas-sponsor-relayer@sha256:b9361ab8...bd476` (commit comment 550c0f2). Phase 42's file; not touched here. `git branch -a --contains 550c0f2` in the relayer clone lists only `remotes/origin/archive/1120/p25-repos-gas-sponsor-relayer/ci-image` and the lane `main` is `834f82d` ("ci: build the image and publish it to GitHub Container Registry") [VERIFIED: ran]; the digest-to-commit link is [CITED] only.
- `composer.json` requires `"drupal/gas_sponsor": "^1.0@dev"`; `composer.lock` pins `dev-1.0.x` at `eae128341a5722796fed798e03a179a002f27e87` (lock ~4772-4777, earlier read). Moving it needs the gas_sponsor lane branch merged to 1.0.x and pushed (not in this lane).
- `.github/workflows/governance-judge.yml` takes input `relayer_sha`, refused unless it is in the relayer's main history [VERIFIED: header comment line 5 and the 40-hex check at lines 54-57]. So the lane branch must reach the GitHub main first.
- `fund-practice-relayer.yml` (manual dispatch, practice wallet secret, 0.1 Sepolia ETH, reads the relayer address stored by the sign-up app from the ready callback). The owner todo exists at `.planning/todos/pending/2026-11-24-relayer-funding-review-lows.md` [VERIFIED: `ls` in this worktree printed the exact path].
- Phase 41 must merge before the set-up step runs. The live run stops at the first owner item and becomes a written owner list in the phase directory; it never names a key, a token or a faucet account.

### Q9. Test commands that run on this machine

| Where | Command | Result this session |
|-------|---------|---------------------|
| relayer unit | `cd repos/gas-sponsor-relayer && npm test` (env `TEST_PATTERN` filter; no trailing args) | 396 pass / 0 fail, ~8 s |
| relayer mutation | `node scripts/mutate.mjs --list`, `--only M<n>`, `--markdown` | not run in full (167 mutants x ~8 s ~ 22+ min serial; parallel scratch copies were used before) |
| relayer fork | local anvil + `FORK_ALLOW_LOCAL=1 node --test --test-concurrency=1 test/fork/safe-create.fork.test.js` (after the helper relaxation) | 4/4 in 0.7 s |
| gas_sponsor Unit | `php vendor/bin/phpunit -c html/core/phpunit.xml.dist html/modules/contrib/gas_sponsor/tests/src/Unit/SelfHostedRelayerFundCreationTest.php` (run from the fresh3 root, through the symlink) | 67 tests OK, ~3 s |
| localnodes_web3 Unit | from the module dir: `php ../../../../../../vendor/bin/phpunit -c ../../../../../core/phpunit.xml.dist tests/src/Unit/Readiness/Web3ReadinessCheckTest.php` (path of that test file as in the repo) | 9 tests OK, 0.3 s |
| entrypoint | `bash scripts/ops/tests/install-resume.test.sh` | 241 passed, 0 failed, ~8 s |
| Kernel | host PHP has no `pdo_sqlite`/`pdo_mysql`: Kernel tests fail on host (8 errors with an sqlite DSN) | use `scripts/run-phpunit.sh` sidecar mode with `DDEV_NETWORK` and `DDEV_WEBSERVER_IMAGE`, needs a running lane DB container (after `ddev start`) |

Load rule: phase 41's runner `41-run-test.sh` (flock `/tmp/ln-p41-phpunit.lock` 3000 s, load check loop with 5-minute waits and a 15-minute deadline exit 75, requires a path under `html/modules/custom/`, exit 1 on "No tests executed", `timeout -k 10s 1700`) is the pattern; adapt as `45-run-test.sh` with lock `/tmp/ln-p45-phpunit.lock`, load <= 12 and MemAvailable >= 6 GB (`/proc/meminfo`). Machine at research time: load ~11.6, 31 GB total, ~9 GB available [VERIFIED: read]; the load rule would have delayed any Kernel or DDEV start at that moment. Whether relayer `npm test` and the mutation harness fall under that rule is `[ASSUMED]` (they are host-side Node, not DDEV); mutation runs are CPU heavy, so run them with the same load check.

## Common Pitfalls

### Pitfall 1: The slot key change misses a call site
**What goes wrong:** a quota or slot read keeps (site, group) and answers across networks, or a not-updated test passes by accident.
**Why:** about 30 call sites across db.js, safeCreate.js, creations.js, server.js and two test files.
**How to avoid:** change the db signatures first so the callers fail to compile logically (undefined chain arg), run the suite red, then fix. Add a two-network unit test: same site and group, Sepolia slot `pending`, a second marked network claims independently, and quotas count per chain.
**Warning signs:** a test with one `chainId` only.

### Pitfall 2: The table rebuild loses rows or half-applies
**How to avoid:** one transaction; `INSERT ... SELECT` lists every column by name; the migration test starts from a file made with the OLD schema text (the schema string from `601e78e`), inserts a slot and an attempt, opens with the new `openDb`, and asserts the rows survive, the PK is three columns and the attempt has a chain. Test a second open (idempotent) and a mid-migration failure rolls back.

### Pitfall 3: Mutation harness `find` strings
`scripts/mutate.mjs` needs each `find` to occur exactly once or the whole run errors. Touching text near these breaks them: M124-M126 (policy/site/group checks, safeCreate.js ~182-184), M127/M161 (fundCreation gate), M130 (prediction check), M132-M139 (claim transaction, incl. M136 `insertCreationAttempt` call), M148-M156 (creations.js, M153 is the `siteUuid === ''` rule and is RETIRED with its reason), M157/M158 (db.js attempts query `WHERE site_uuid = ? AND state = 'counted' AND at > ? ORDER BY at, id`), M162 (server.js not_found reason), M163 (`? 'payer_empty' : 'send failed'`), M3/M4 (queue.js `broadcastOutcome`). The id list is from the earlier read of `scripts/mutate.mjs`; run `node scripts/mutate.mjs --list` and re-check each `find` against the changed text before and after each plan. New mutants start at M168 for: chain in the slot key; chain in quotas; chain in the attempts query; first-claim-wins; mismatch 409; no rebind; self-binding allowed; empty-groups allows all; bound-site read in both places; testnet gate in safeCreate and allowlist; -32003 insufficient funds; balance pre-check threshold; `?chainId=` handling; `chain_id_required`; stored-address-first repeat; `updateCreation` leaves predicted/intent/digest. Regenerate `test/MUTATIONS.md` with `--markdown`.

### Pitfall 4: D-03 test passes while the order is wrong
Assert that the creation-code reader and the prediction function were not called (call counts), not only the answer.

### Pitfall 5: `payer_empty` fixed only for anvil
A fix that only edits `queue.js` (-32003) passes on anvil and misses a real node with different wording. Keep the balance read first.

### Pitfall 6: Default-on creation reaching a non-test network
`enabled:true` ships in the image. The guard test and the code gate (`testnet === true`) are the two layers (TM-283). A mutation that drops the code gate must be caught by a unit test that adds a `fundCreation:true` non-testnet entry in the stub networks.

### Pitfall 7: Enrolment step breaks an entrypoint path
Unguarded call under `set -e`, a call inside the sign-up-only block (skipped for manual sites), or a call that prints a token. Use the `web3_enrol` helper above and the three-path stub tests.

### Pitfall 8: gas_sponsor guard words
A docblock saying "Sepolia", "LocalNodes" or a literal chain id fails `GuardTest` (it scans comments too).

### Pitfall 9: Machine-global anvil and DDEV ports
Check `docker ps` and ports 18545/18546 before `fork.sh up`; take the lane lock; remove the container at the end.

## Code Examples

### Bound-site and binding claim (relayer; proposal)
```js
// db.js: first claim wins, one row, no UPDATE statement exists for it
const claimSite = db.prepare('INSERT OR IGNORE INTO site_binding (id, site_uuid, bound_at) VALUES (1, ?, ?)');
const readSite = db.prepare('SELECT site_uuid FROM site_binding WHERE id = 1');
bindSite(siteUuid, nowS) { // atomically: claim then read; returns {siteUuid, created}
  return atomically(() => { const r = claimSite.run(siteUuid, nowS); const row = readSite.get(); return { siteUuid: row.site_uuid, created: r.changes === 1 }; });
}
```
A test asserts the source of `db.js` contains no `UPDATE site_binding` and no `DELETE FROM site_binding` (so "no rebind" cannot regress silently), and that no route handler name suggests one.

### Insufficient-funds classification (relayer queue.js; verified by probe in a scratch copy)
```js
const INSUFFICIENT_FUNDS_CODE = -32003; // anvil: TransactionRejectedRpcError
const rejected = list.find((x) => x?.name === 'RpcRequestError' && x.code === INSUFFICIENT_FUNDS_CODE);
if (rejected && /^insufficient funds for gas \* price \+ value/i.test(String(rejected.details ?? '').trim())) return 'refused';
```

### Stubbed unit test of the empty payer (relayer)
```js
test('safe-create D-04: a fee wallet with no balance is payer_empty, retryable, nothing counted', async () => {
  const s = await stub({ chainsOpts: { balance: 0n } }); // stubChains option, default is 5 ETH
  try {
    const res = await post(s, REQ);
    assert.equal(res.status, 502);
    assert.deepEqual(res.json, { error: 'send_failed', reason: 'payer_empty', broadcast: false });
    assert.equal(s.chains.calls.send, 0);
    assert.equal(s.db.getCreation(REQ.siteUuid, REQ.groupUuid, REQ.chainId).status, 'not_sent');
    assert.equal(s.db.countedCreationAttempts(REQ.siteUuid, REQ.chainId, 0).length, 0);
  } finally { await s.close(); }
});
```
(The option path `chainsOpts: { balance }` matches the `startStub({creationPolicy, chainsOpts, now, ...})` signature read earlier; confirm the exact key at plan time.)

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| Operator-written enrolment file | Site self-binds through a bearer route | this phase | Needed because the UUID exists only after install |
| One slot per (site, group) | One per (site, group, network) | this phase (chief's note) | Practice to real on the same site later |

**Deprecated/outdated:** `creations.js:29` rule and M153; README's "No route enrolls a Group" and "shipped file is off" text.

## Runtime State Inventory

(This is a schema change plus a new binding, not a rename; included because slot keys change.)

| Category | Items Found | Action Required |
|----------|-------------|-----------------|
| Stored data | Relayer sqlite `creations`/`creation_attempts` on dev/DDEV volumes only; deployed image 550c0f2 has no such tables (`grep -c creations` = 0) | In-place rebuild in `openDb` (data migration); no Drupal change |
| Live service config | Phase 41 fakes `FakeFundSponsor`/`StatusFundSponsor` implement `GasSponsorInterface` only | none, interface untouched (D-12) |
| OS-registered state | none found: no systemd/pm2 for the relayer in this repo | none |
| Secrets/env vars | `SPONSOR_RELAYER_URL`, `SPONSOR_RELAYER_TOKEN` read only by settings.php:254-258 | none; names unchanged |
| Build artifacts | The relayer image is rebuilt only on a push to its main (owner item) | listed in the owner list |

## Environment Availability

| Dependency | Required By | Available | Version | Fallback |
|------------|------------|-----------|---------|----------|
| node | relayer tests | yes | v24.21.0 | - |
| php + phpunit (host) | gas_sponsor and localnodes_web3 Unit tests | yes | 8.3.6 | - |
| php pdo_sqlite/pdo_mysql (host) | Kernel tests | no | - | DDEV sidecar via `scripts/run-phpunit.sh` (needs `ddev start`) |
| docker | anvil, DDEV | yes | 29.9.3 | - |
| ddev | rehearsal, Kernel | yes | v1.25.5 | - |
| anvil/cast/forge on host | fork tests | no | - | foundry container only |
| foundry image pinned v1.8.6 | `fork.sh up` as committed | no (not local) | - | `ghcr.io/foundry-rs/foundry:stable` (local, anvil 1.5.1) via the `LN_FORK_IMAGE` override |
| relayer base image (pinned digest) | `ddev-relayer.sh enable` build | no (not local) | - | `node:24-slim` run with the repo mounted (startup verified), or a lead-approved pull |
| jq, curl, openssl, flock | scripts | yes | - | - |
| Provider RPC / faucet / GitHub | live run | not allowed | - | owner list |

**Missing with no fallback:** the live Sepolia run (by rule).
**Missing with fallback:** pinned foundry image, relayer base image, Kernel DB.

## Validation Architecture

### Test Framework
| Property | Value |
|----------|-------|
| Relayer | `node --test` (Node 24), `npm test`; mutation `scripts/mutate.mjs`; fork `test/fork/*.fork.test.js` |
| gas_sponsor / localnodes_web3 | PHPUnit (Drupal core `html/core/phpunit.xml.dist`), host Unit; Kernel in the sidecar |
| Entrypoint | `scripts/ops/tests/install-resume.test.sh` (bash, stubbed drush) |
| Quick run | relayer `TEST_PATTERN=safe-create npm test` (about 3 s, `[ASSUMED]`); PHP single file as in Q9 |
| Full suite | relayer `npm test`; gas_sponsor Unit directory; `bash scripts/ops/tests/install-resume.test.sh`; mutation in parallel scratch copies |

### Phase success criteria to tests
| Criterion | Behaviour | Type | Command | File exists |
|-----------|-----------|------|---------|-------------|
| P45-SC1 | two networks, same site+group, independent slots and quotas | unit | `npm test` | Wave 0: new cases in safe-create/creation-policy tests |
| P45-SC1 | old-schema file migrates in place | unit | `npm test` | Wave 0 new `test/unit/db-migration.test.js` (proposal) |
| P45-SC1 | `?chainId=`, `chain_id_required`, 404 shape | unit | `npm test` | Wave 0 |
| P45-SC2 | repeat answers stored address; call counts 0; different intent 409; columns unchanged | unit | `npm test` | Wave 0 |
| P45-SC3 | balance 0 / estimate insufficient / -32003 each 502 payer_empty, clean db | unit + fork | `npm test`; `FORK_ALLOW_LOCAL=1 node --test --test-concurrency=1 test/fork/...` | Wave 0 |
| P45-SC4 | bind 201/200/409, 400s, 401, web3-off 503, no rebind, creation reads bound site | unit | `npm test` | Wave 0 `test/unit/site-binding.test.js` (proposal) |
| P45-SC5 | shipped policy valid and on; testnet guard; code gate | unit | `npm test` | changes to creation-policy.test.js |
| P45-SC6 | client maps each status; no OutcomeUnknown outside `/send/`; fixture scenarios; sha pins; contract blob unchanged | unit | php single-file command | Wave 0 `SelfHostedRelayerSiteEnrolmentTest.php`, `FixtureSiteEnrolmentTest.php` |
| P45-SC7 | enrol service codes, drush output sweep, cron catch-up and stop flags | unit + kernel | php; sidecar | Wave 0 |
| P45-SC7 | entrypoint three paths, non-fatal | bash | `bash scripts/ops/tests/install-resume.test.sh` | extend |
| P45-SC8 | rehearsal run; evidence sweep | script | rehearsal driver | Wave 0 |

### Sampling Rate
- Per task commit: the file-scoped test of that task.
- Per wave merge: the repo's full suite for each repo touched (relayer `npm test` always; mutation runs of the changed ids).
- Phase gate: relayer `npm test` green, `scripts/mutate.mjs` all caught for the new and changed ids, PHP Unit green, entrypoint test green, guard scripts green (`scripts/ci/check-web3-gates.sh` scans `html/modules/custom` for literal chain ids, addresses, hosts and network names with an exact-line allowlist; the new localnodes_web3 files must pass it, so keep chain words out of them).

### Wave 0 Gaps
- [ ] Relayer: the `FORK_ALLOW_LOCAL` relaxation in `test/helpers/fork.js` (or leave fork test not runnable keyless and say so).
- [ ] `tests/e2e/fork/compose.yaml` `LN_FORK_IMAGE` override.
- [ ] New relayer test files, mutants M168+ and README updates.
- [ ] Enrolment fixture in both repos with matching sha256 pins.
- [ ] gas_sponsor interface, fixture and tests.
- [ ] localnodes_web3 service, command, cron, tests.
- [ ] `install-resume.test.sh` enrol arm and checks.
- [ ] `45-run-test.sh` runner (lock and load rule) and lane DDEV project file (untracked).
- [ ] Rehearsal driver and evidence sweep scripts.

## Security Domain

### Applicable ASVS Categories
| ASVS Category | Applies | Standard Control |
|---------------|---------|-----------------|
| V2 Authentication | yes | existing bearer `requireToken` (`src/auth.js`) on every new route; add them to the 401 list |
| V3 Session Management | no | stateless bearer |
| V4 Access Control | yes | site binding first-claim and permanent; allow-list when set; per-site and per-actor quotas; caps |
| V5 Input Validation | yes | exact-key JSON, lower-case UUID regex, integer `chainId` query |
| V6 Cryptography | no new use | no new key or hash handling; sha256 of fixtures only for content pinning |
| V7 Error handling/logging | yes | fixed sentences; no token, key, URL or other site's UUID in output |

### Known Threat Patterns (TM-280..TM-289 mapped to concrete tests)
| Id | Pattern | STRIDE | Mitigation | Concrete test |
|----|---------|--------|------------|----------------|
| TM-280 | self-binding replaces operator-curated groups | EoP | permanent binding, `perSitePerDay`, caps, one slot per (site,group,network), testnet only; README states honestly that groups are not a bound | unit: all groups of the bound site qualify; unbound site 403 `site_mismatch`; quota still bites at the 4th group; mutants: self-binding allowed, empty-groups allows all |
| TM-281 | rebind resets the site quota | Tampering | no UPDATE/DELETE of `site_binding`, no route | unit: second UUID 409 and quotas still the first site's; source guard for UPDATE/DELETE; mutant: no-rebind |
| TM-282 | binding outlives reinstall | DoS | accepted, documented, soft C11 text | unit: C11 mapping already tested in group_treasury; drush enrol test prints the "another site" sentence; rehearsal second-UUID check |
| TM-283 | shipped enabled meets a future non-test `fundCreation` | EoP | guard test + code gate `testnet === true` | guard test over `networks.json`; unit with a stub non-testnet entry refused `network_not_supported`; two mutants |
| TM-284 | enrol answer read as a send outcome | Tampering | route outside `/send/` | gas_sponsor unit: a 500 on `/site` gives Unavailable, never OutcomeUnknown |
| TM-285 | old image 404 blocks install/ready | DoS | non-fatal step, cron soft | entrypoint stub with `FAIL_ENROL=1`: exit, ready and marker unchanged; unit: 404 with no reason gives `service_old`, one log line |
| TM-286 | token or key in drush/log output | Info | fixed sentences only | unit output sweep of command output and logger messages across every code path with a sentinel token; relayer log sweep |
| TM-287 | empty payer becomes HELD | DoS | D-04 three layers | Q3 tests; group_treasury unchanged (`payer_empty` maps C08 retry) |
| TM-288 | `actor.uuid` site-asserted | Spoofing | accepted; per-actor quota bounds an honest site only | README sentence + a unit test that the per-site quota binds even when each request names a fresh actor |
| TM-289 | key or token in rehearsal/live evidence | Info | evidence sweep | `grep -F` of the token read from the running site into a shell variable, and a scan for 64-hex strings other than tx hashes, over every file written to the evidence directory |

Other STRIDE items worth tests: `GET /site` and `POST /site` answered only with the bearer (401 list); `chainId` query injection (non-integer is 400 or 404, never reaches SQL, statements are prepared); UUID case folding (`POST /site` with upper-case is rejected, the site lower-cases).

## Assumptions Log

| # | Claim | Section | Risk if Wrong |
|---|-------|---------|---------------|
| A1 | Real Sepolia nodes: geth-style refusal (-32000, lower-case wording) handled by the existing rule; others unknown | Q3 | An empty payer stays `uncertain` on some provider; the balance pre-check is the node-independent guard |
| A2 | Real nodes' `eth_estimateGas` may not reject an empty payer (CONTEXT premise is anvil-untrue) | Q3 | If they do, the estimate-catch mapping covers it |
| A3 | Pinned anvil v1.8.6 behaves like 1.5.1 on a zero-balance send | Q3, Q7 | Tests written against 1.5.1 may need a re-run when the pinned image is available |
| A4 | Empty `groups` list = no allow-list also with an operator `siteUuid` | Q4 | Operator who set a site expects an empty list to refuse all; low risk, documented |
| A5 | Status codes 201/200 for bind, 403 `creation_disabled` for POST /site when policy off | Q4 | Client mapping differs; pick in plan and pin in the new fixture |
| A6 | Enrol cron back-off at 10 minutes | Q6 | Noise or slow catch-up; discretion |
| A7 | DDEV web image build uses cached layers; relayer image build may pull and run npm | Q7 | Needs a lead ruling on outside contact |
| A8 | The phantom pending row never resolves by itself | Q3 | Effect size of the defect; the fix removes it either way |
| A9 | Relayer npm tests and mutation runs fall under the machine load rule | Q9 | Over-waiting, harmless |
| A10 | Pinned image digest b9361ab8 corresponds to commit 550c0f2 | Q8 | Owner list wording only |

## Open Questions

1. **D-10 vs D-02 (contract wording).** The frozen `rules.slot` says one per (siteUuid, groupUuid), for ever.
   - Known: D-10 forbids editing the contract; behaviour on one network is identical.
   - Unclear: whether the lead wants a contract note.
   - Recommendation: leave byte-identical; state the per-network rule in the new enrolment fixture and README; flag in the plan summary.
2. **D-08 vs D-11 (readiness).** D-08 says "the readiness ... say[s] 'the fee service is set up for another site'"; `Web3ReadinessCheck` gates ready, D-11 says enrolment never gates.
   - Recommendation: do not add an enrolment code to the readiness check; the drush step and one log line carry the sentence. Planner to confirm with the lead if the readiness text is wanted.
3. **Rebinding with a later operator `siteUuid`.** Recommendation in Q4 (operator wins; DB binding ignored; GET /site shows the operator's site). Confirm wording only.
4. **Outside-contact items.** (a) pinned foundry image is not local, `LN_FORK_IMAGE` override proposed; (b) relayer base image digest not local for `ddev-relayer.sh enable`; (c) DDEV web image extra layer. Each has a fallback; the lead decides whether a one-off pull is allowed.
5. **Empty `groups` with an operator `siteUuid` (A4).**
6. **Old-image 404 shape.** An old relayer image answers `{error:'not_found'}` without `reason`; gas_sponsor sees `SponsorRefusedException` reason `not_found` (earlier read of `failure()`); confirm the mapping at plan time with a unit test.
7. **Whether to keep the unreadable-balance path permissive** (proceeds). Chosen yes; the queue's existing rules still guard.

## Sources

### Primary (HIGH confidence, files read or runs made this session)
- `repos/gas-sponsor-relayer/src/queue.js:56-99`, `src/sends/safeCreate.js:155-304`, `src/db.js:140-215`, `src/server.js:200-230`, `src/creations.js` (all), `test/unit/auth.test.js:1-26`, `test/unit/web3-disabled.test.js:105-112`, `test/unit/safe-create.test.js:114-150, 608-660`, `test/fixtures/fund-creation-contract.json` (codes, responses, rules.slot), `node_modules/viem/_esm/errors/node.js:90-114`
- `repos/gas_sponsor/tests/src/Unit/GuardTest.php` (all), `RouteMethodsGuardTest.php` (all)
- `repos/group_treasury/src/Service/SponsoredFundCreation.php:675-700`
- `docker/entrypoint.sh:284-300, 446-460, 618-650`, `scripts/ops/tests/install-resume.test.sh:160-218, 355-370, 612-622`, `scripts/ci/check-web3-gates.sh:1-80`, `localnodes_web3.module:340-342`
- `.planning/workstreams/v4/REQUIREMENTS.md`, `45-CONTEXT.md`, `45-LEAD-NOTES.md`, 1111 plan (`SPONSORED-FUND-CREATION-PLAN-1111.md` lines 93, 162-166, 205)
- Runs: relayer `npm test` 396/0; anvil local probes (estimate, send, balance 0, relayer run, patched relayer run); `fork.sh up/check/down`; fork safe-create test 4/4 with the one-line relaxation; `mig.mjs` migration probe; `docker run node:24-slim` relayer startup; entrypoint test 241/0; PHP Unit runs (67 tests, 9 tests)

### Secondary (MEDIUM)
- Earlier-session reads of `SelfHostedRelayer.php`, `gas_sponsor.services.yml`, the fixture module, `Web3CheckCommands.php`, `FeeStatusRefresh.php`, `settings.php:212-278`, `ddev-relayer.sh`, `tests/e2e/*`, `docker-compose.yaml:185-207`, `composer.lock`, workflows: line numbers cited from them should be re-checked at plan time

### Tertiary (LOW)
- Real-node behaviour on a zero-balance send (A1-A3): no source reachable

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH (no new packages)
- Architecture: HIGH for relayer and Drupal seams; MEDIUM for rehearsal build steps
- Pitfalls: HIGH for the migration, order and mutation points (probed or read); MEDIUM for real-node payer-empty behaviour

**Research date:** 2026-11-24
**Valid until:** 2026-12-08 (the relayer branch, phases 41 and 42 move fast; re-read db.js, safeCreate.js and the compose file before planning)
