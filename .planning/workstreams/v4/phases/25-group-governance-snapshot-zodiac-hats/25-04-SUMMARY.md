---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 04
subsystem: gas-sponsor-relayer
status: complete
tags: [node24, viem, node-sqlite, safe-eip1271, allowlist, bearer-auth, anvil-fork]
requires:
  - phase: 25-02
    provides: viem 2.57.10 package verdict (PASSED), registration.json vector, fork notes, Safe set-up pattern
provides:
  - repos/gas-sponsor-relayer, a new local git repo (branch main, no remote, GPL-2.0-or-later)
  - POST /groups with owner-signed registration checked on-chain through isValidSignature (D-18)
  - POST /send/safe-exec for registered Safes behind a static allowlist, a delegatecall rule and an eth_call simulation
  - bearer auth on every route but /healthz, an empty-config refusal path, and GET /status
  - README.md, the API contract that gas_sponsor (25-10) codes against
affects: [25-05, 25-06, 25-07, 25-08, 25-09, 25-10]
tech-stack:
  added: [viem 2.57.10 (exact pin, --ignore-scripts, lockfile identical to the 25-02 verdict set)]
  patterns:
    - createServer(deps) with injected config, networks, db, chains and logger, so unit tests run in process with a stubbed chain
    - one allowlist builder over config/networks.json plus registered Safes; check() returns {ok, reason}
    - planted-violation guards run on a temp copy of src/
key-files:
  created:
    - repos/gas-sponsor-relayer/package.json
    - repos/gas-sponsor-relayer/package-lock.json
    - repos/gas-sponsor-relayer/.npmrc
    - repos/gas-sponsor-relayer/.gitignore
    - repos/gas-sponsor-relayer/LICENSE
    - repos/gas-sponsor-relayer/README.md
    - repos/gas-sponsor-relayer/config/networks.json
    - repos/gas-sponsor-relayer/src/server.js
    - repos/gas-sponsor-relayer/src/config.js
    - repos/gas-sponsor-relayer/src/auth.js
    - repos/gas-sponsor-relayer/src/db.js
    - repos/gas-sponsor-relayer/src/chain.js
    - repos/gas-sponsor-relayer/src/allowlist.js
    - repos/gas-sponsor-relayer/src/registration.js
    - repos/gas-sponsor-relayer/src/sends/safeExec.js
    - repos/gas-sponsor-relayer/test/unit/allowlist.test.js
    - repos/gas-sponsor-relayer/test/unit/auth.test.js
    - repos/gas-sponsor-relayer/test/unit/guard.test.js
    - repos/gas-sponsor-relayer/test/unit/registration.test.js
    - repos/gas-sponsor-relayer/test/unit/safe-exec.test.js
    - repos/gas-sponsor-relayer/test/fork/registration.fork.test.js
    - repos/gas-sponsor-relayer/test/fork/safe-exec.fork.test.js
    - repos/gas-sponsor-relayer/test/helpers/fork.js
    - repos/gas-sponsor-relayer/test/helpers/stub.js
    - repos/gas-sponsor-relayer/test/fixtures/vectors/
  modified: []
decisions:
  - "A failed eth_call simulation answers 409 simulation_failed. The result must also decode to true: a Safe with gasPrice 0 does not revert when its inner call fails, it only emits ExecutionFailure, and the sponsor would still pay the gas."
  - "Bearer tokens are hashed with sha256 before crypto.timingSafeEqual, so the compare always sees equal-length buffers and the token length does not leak. The result matches the plan's wording (a short or long token answers 401)."
  - "The allowlist holds no deployModule tuple although the selector is in SELECTORS: 25-RESEARCH's Don't Hand-Roll table puts ModuleProxyFactory.deployModule inside the owners' Safe batch, so the relayer never sends it. 25-07 adds the Zodiac module's addProposal and executeProposalWithIndex tuples with the per-Group module address."
  - "An empty networks entry (no contract address in it) makes that chain unknown to the allowlist: every send on it is refused, even for a Safe registered there."
requirements: [GAS-01, UX-01]
requirements-progress: "GAS-01 first slice only (registration, sponsored Safe exec, allowlist, auth). Caps, ENS, Reality sends and the watcher come in 25-05 to 25-08. UX-01: GET /status is the data source for the steward readout; its cap field is null until 25-05. Not marked complete here."
metrics:
  duration: about 1 h of executor time (2026-11-08T00:22Z to 00:40Z of wall clock after a long reading and design pass)
  completed: 2026-11-08
actuals:
  tokens: 22000
  tasks: 3
  commits: 6
commits_scope: "6 commits in the NEW relayer repo, measured with git -C repos/gas-sponsor-relayer rev-list --count. fresh3 itself gets one commit, this SUMMARY (plan_head_before = plan_head_after below because the SUMMARY commit follows the measurement; the code lives in the other repo)."
plan_head_before: a588bfbd8f0e06a53581389208ef1a981e6ba26c
plan_head_after: a588bfbd8f0e06a53581389208ef1a981e6ba26c
---

# Phase 25 Plan 04: Gas sponsor relayer, registration and sponsored Safe exec Summary

A new Node 24 service holds the community's only sending key and, for a Safe that its owners registered with an EIP-1271 signature, sends an owner-signed `execTransaction` and pays the gas. It was proven end to end on an anvil fork of Ethereum Sepolia. The static allowlist, the delegatecall rule, bearer auth, the empty-config refusals and `GET /status` are in, each with a test, and the README holds the API contract for `gas_sponsor` (25-10).

## Commits

Relayer repo, `repos/gas-sponsor-relayer` (branch main, no remote, nothing pushed):

| SHA | Message |
|-----|---------|
| 14a9436 | test(25-04): registration and sponsored Safe exec on a fork |
| 282e0b9 | feat(25-04): registration and sponsored Safe exec (D-18) |
| c1ee702 | test(25-04): allowlist, auth, empty config and planted guards |
| 8bf3427 | feat(25-04): allowlist, delegatecall rule and bearer auth (criterion 5) |
| 3efd953 | test(25-04): status shape, pending count and unreachable chains |
| 502215d | feat(25-04): status endpoint contract and the API README |

fresh3 repo: this SUMMARY is the only commit. `tests/e2e/fork/forks.json` still carries the lane-local block pin from 25-02 (re-pinned three times in this plan) and is not committed.

## What was built

**Task 1, tracer (14a9436, 282e0b9).** The repo scaffold (GPL-2.0-or-later `LICENSE` with an "or later" header, `.npmrc` with `ignore-scripts=true`, viem 2.57.10 as the only dependency), then:

- `POST /groups`: rebuilds the `SponsorRegistration` typed data from the request's chain, Safe and space plus the relayer's own address and `SPONSOR_RELAYER_COMMUNITY`, hashes it, and calls `isValidSignature(digest, signature)` on the Safe. Only `0x1626ba7e` registers the Group (201). A revert, an EOA or any other value is a 403.
- `POST /send/safe-exec`: field rules, registration, allowlist, an `eth_call` simulation, then `sendTransaction` through a per-chain serial queue. It answers 202 with the hash.
- `config/networks.json` for 11155111 and 84532 with a `_sources` object per chain citing 25-RESEARCH for every address, hub and sequencer URLs, the public RPC URLs from the fresh3 registry YAML, and a testnet flag. ENS rows exist for 11155111 only.
- `node:sqlite` `groups` and `sends` tables; viem public and wallet clients per chain.

Fork results (verify chain run verbatim, then once more on the final tree with every fork test): 7 of 7 pass. Registration: a valid 2-owner signature is accepted and listed in `/status`; one owner plus a non-owner, a signature for a different space, a signature made for another community and a signature naming another relayer address are each refused with 403. Safe exec: the registered Safe (holding 0.01 ETH) pays 0.001 ETH to a fresh address, the receipt has status 1, the payee holds exactly 0.001 ETH, the Safe's balance fell by exactly 0.001 ETH (it paid no gas) and the relayer's balance fell. An unregistered Safe is refused with 403 and the relayer's pending nonce, the Safe's balance and the payee's balance are unchanged.

**Task 2 (c1ee702, 8bf3427).** `allowlist.js` exports `SIGNATURES`, `SELECTORS` (twelve named constants), `DELEGATECALL_TARGET_KEYS`, and `build(networks, groups)` returning `{tuples, check}`. `check(chainId, target, selector, operation, innerTo)` answers `{ok}` or `{ok: false, reason}`; operation 1 is allowed only when `innerTo` is one of MultiSend, MultiSendCallOnly, CreateCall or SignMessageLib for that chain. Addresses compare case-insensitively. `auth.js` holds `requireToken`. The tests: selector constants against `toFunctionSelector` and against the values in 25-RESEARCH; a one-hex-digit-different target and library are refused; `no-direct-hats` proves no tuple targets a Hats address or carries mintHat, batchMintHats, setHatWearerStatus, mintTopHat, createHat or enableModule; the sentinel key (an anvil dev key) is absent from every response body, log line and the serialized config across success, refusal, bad-JSON and failing-send paths, including an RPC error whose message contains the key; and `guard` copies `src/` to a temp dir, plants a literal address, a stray selector, an ABI string for `mintHat` and a `functionName: 'enableModule'`, and requires each guard function to report exactly those findings while the real tree reports none.

**Task 3 (3efd953, 502215d).** `GET /status` answers `{configured, address, chains: {id: {balanceWei, pending}}, cap: null, groups}`. Balances are decimal strings of integer wei (tested with a 30-digit value), `pending` is pending nonce minus latest nonce, and a chain whose RPC fails reads `{error: "unreachable"}` with no RPC URL in the body. `README.md` documents the key rule, the registration scheme, every endpoint with the plan that adds it (`/send/ens` 25-06, `/send/reality/*` 25-07, `/events` 25-08), request and response bodies for the shipped ones, error codes 400, 401, 403 `{reason}`, 409, 413, 429 `{until}`, 502 and 503, the environment variables, and the statement that an answer the relayer posts to Reality.eth carries no special weight and can be challenged by anyone, the Group Safe owning the arbitrator (D-09, D-07). It also carries the WAAP-F3 seam note.

## Verification run

- Task 1 verify chain (pin, up, `TEST_PATTERN='registration|safe-exec' npm run test:fork`, down): `# pass 7`, `# fail 0`, no "fork not reachable". Re-run as the tracer gate before Task 2. A final full fork run on the finished tree also gave 7 of 7. `docker ps` shows no anvil container after each run.
- Task 1 acceptance: `jq -e '.dependencies | keys == ["viem"] and .viem == "2.57.10"'` prints `true`; `git remote` prints nothing; `head -3 LICENSE` names the GNU General Public License, version 2.
- Task 2 verify chain: 28 pass, 0 fail, with passing tests named allowlist, no-direct-hats, auth, planted and empty config. `grep -rnoE '0x[0-9a-fA-F]{40}' src` prints nothing. `timingSafeEqual` appears in `auth.js`.
- Task 3 verify chain: 31 pass, 0 fail, a passing status test, and every README string present.
- Mutation check on scratch copies (deleted afterwards): `requireToken` returning true, the delegatecall block disabled, the registration check removed, a Hats row added to the static rows, and the refund-field check removed each make `npm test` fail (1, 3, 1, 1 and 1 failing tests).
- Lockfile: the 13-package set in the relayer's `package-lock.json` is byte-identical in name, version and sha512 integrity to the 25-02 verdict lockfile (`tests/governance/package-lock.json`; same sha256 over the sorted package/version/integrity list). `npm ci --ignore-scripts` found 0 vulnerabilities. No package outside the PASSED verdict was installed.

## Deviations from Plan

**1. [Rule 3 - Ordering] Allowlist, auth and registration code landed in Task 1.** The tracer cannot send without registration, the field rules and an allowlist check (the plan's own must_haves require them on the first sent transaction), and the server needs bearer auth to be usable. So Task 2's and Task 3's RED commits mostly pass on arrival; only four tests failed (a test-side one-digit case that flipped to the same address, the ERC-1271 magic typed as a literal, and the 413 path resetting the socket). Those fixes are 8bf3427. The mutation check above is the evidence that the tests fire. The test commit comes before its fix commit in both tasks. **Orchestrator ruling (2026-11-08):** this ordering is accepted; the five planted-mutation runs stand as the evidence that the Task 2 and Task 3 tests fire. The relayer repo is backed up to the local bare hub /home/dev/hub/gas-sponsor-relayer.git (pushed at each wave end); the orchestrator mirrors it to the VPS hub. That is a backup, not publishing (D-20).

**2. [Rule 1 - Design detail] Simulation must return true.** The plan says "only after an eth_call simulation succeeds". With `gasPrice` 0 a Safe does not revert when the inner call fails, it returns false, so a revert-only check would sponsor a failed payment. The relayer decodes the result and refuses unless it is true. It answers 409 `simulation_failed`, a code the plan did not name; the README documents it.

**3. [Rule 2 - Security hardening] Token compare hashes both sides.** Instead of the plan's literal "length mismatch → 401 without comparing", both tokens are hashed with sha256 and the digests are compared with `timingSafeEqual`. The behaviour is the same, and the token length no longer leaks through timing.

**4. [Rule 3 - Blocking] Lockfile source.** `npm install` today could resolve a transitive newer than the verdict covers (viem and ox cleared the 14-day floor by only about 3 days). The lockfile was therefore taken from 25-02's verified one (renamed) and installed with `npm ci --ignore-scripts`, then compared package by package. There was nothing to re-gate.

**5. [Rule 3 - Blocking] Fork tests run serially.** Both fork files share one anvil and one payer account; run in parallel they collided on a nonce ("replacement transaction underpriced"). `test:fork` passes `--test-concurrency=1`. Test scripts use quoted globs (`test/unit/*.test.js`) rather than the directory argument, since a directory argument is not expanded by `node --test` on Node 24.

**6. Small additions, no scope change.** `.npmrc` with `ignore-scripts=true`; `test/helpers/fork.js` and `test/helpers/stub.js`; `test/unit/registration.test.js` (digest against the fresh3 vector, using the copied `registration.json`) and `test/unit/safe-exec.test.js`; four extra registration refusal cases; a `Connection: close` 413 path; `loadNetworks` and `chainIsConfigured` in `config.js`. Verify-chain output files went to the session scratchpad instead of `/tmp`.

**7. Commit trailer.** Commits use `Co-Authored-By: Claude Sonnet 5.5`, per the orchestrator's instruction, not the Opus line in the lane rules file.

## Auth gates

None.

## Known Stubs

- `cap: null` in `GET /status` is intentional; 25-05 fills it and adds the 429 path. The README says so.
- `POST /send/ens`, `/send/reality/*` and `GET /events` are documented as planned and not implemented (25-06, 25-07, 25-08). A request to them answers 404.
- `.planning/WINDOWS.md` was not appended: these are planned work, not defects.

## Threat Flags

| Flag | File | Description |
|------|------|-------------|
| threat_flag: network_endpoint | repos/gas-sponsor-relayer/src/server.js | The relayer is a new HTTP service. It binds `0.0.0.0` by default (`SPONSOR_RELAYER_HOST`) so the container is reachable on the internal network; 25-09 must publish no port (TM-72). Every route but `/healthz` needs the bearer token, and `/healthz` returns only `{"ok": true}`. |

## Handoff notes

- 25-05: add the cap to `/status` and the 429 `{until}` path; add the `WEB3_ENABLED` guard in `config.js` (tests already set it in their own env and pass `process.env.WEB3_ENABLED`).
- 25-07: the allowlist needs the per-Group Zodiac module tuples (`addProposal`, `executeProposalWithIndex`) added to `build()`. `SELECTORS` already holds both, validated against keccak. The deployModule decision above needs a one-line check against that plan.
- 25-09: container image, `.ddev` service and the no-published-port rule. The relayer reads its key and token only from the environment.
- 25-10: code `SelfHostedRelayer` against the README. Wei values are decimal strings; owner signatures go in ascending address order.
- Fork runs need a fresh `fork.sh pin ethereum_sepolia` first and `fork.sh down all` afterwards. `forks.json` must stay uncommitted.

## Self-Check: PASSED

- Files: all paths under `repos/gas-sponsor-relayer` in `key-files.created` exist (checked by `ls` and `git ls-files`).
- Relayer commits 14a9436, 282e0b9, c1ee702, 8bf3427, 3efd953 and 502215d are on the relayer repo's main (`git log`), and `git status` there is clean.
- `git remote` in the relayer repo prints nothing; nothing was pushed.
- No STATE.md or ROADMAP.md change.
