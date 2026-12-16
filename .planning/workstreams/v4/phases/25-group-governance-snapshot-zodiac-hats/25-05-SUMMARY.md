---
phase: 25-group-governance-snapshot-zodiac-hats
plan: 05
subsystem: gas-sponsor-relayer
status: complete
tags: [spend-cap, nonce-queue, fee-bump, web3-off-keyless, docker, node24, node-sqlite, anvil-fork]
requires:
  - phase: 25-04
    provides: repos/gas-sponsor-relayer with registration, sponsored Safe exec, allowlist, bearer auth, GET /status
provides:
  - src/cap.js, rolling 24-hour and UTC calendar-month spend caps in integer wei (D-19)
  - src/queue.js, one serial nonce queue per chain with stored pending sends, boot reconcile, fee bumps and a stuck alert
  - GET /status cap readout and the 429 cap_reached answer, with the month window so Drupal can name the month
  - WEB3_ENABLED guard, a keyless relayer that answers 503 web3_disabled except on /healthz (TM-151)
  - Dockerfile and .dockerignore, a digest-pinned non-root image, with the measured hosting cost in the README
affects: [25-06, 25-07, 25-08, 25-09, 25-10]
tech-stack:
  added: []
  patterns:
    - every sponsored send runs estimate, cap.reserve, simulate, queue.enqueue; the queue records the real cost at the receipt
    - the queue owns the nonce and passes nonce and both fees explicitly to viem
    - wei and fees are BigInt end to end; wei columns in sqlite are TEXT
key-files:
  created:
    - repos/gas-sponsor-relayer/src/cap.js
    - repos/gas-sponsor-relayer/src/queue.js
    - repos/gas-sponsor-relayer/Dockerfile
    - repos/gas-sponsor-relayer/.dockerignore
    - repos/gas-sponsor-relayer/test/fork/queue.fork.test.js
    - repos/gas-sponsor-relayer/test/unit/cap.test.js
    - repos/gas-sponsor-relayer/test/unit/queue.test.js
    - repos/gas-sponsor-relayer/test/unit/web3-disabled.test.js
  modified:
    - repos/gas-sponsor-relayer/src/db.js
    - repos/gas-sponsor-relayer/src/chain.js
    - repos/gas-sponsor-relayer/src/config.js
    - repos/gas-sponsor-relayer/src/server.js
    - repos/gas-sponsor-relayer/src/sends/safeExec.js
    - repos/gas-sponsor-relayer/README.md
    - repos/gas-sponsor-relayer/test/helpers/fork.js
    - repos/gas-sponsor-relayer/test/helpers/stub.js
    - repos/gas-sponsor-relayer/test/unit/auth.test.js
decisions:
  - "The cap is one pair of numbers for the whole relayer, summed across chains. Every chain it serves today is a testnet and the unit is wei of ETH; per-chain caps can come when a mainnet is in scope."
  - "A reservation is gas limit x maxFeePerGas + value, where the gas limit is the node's estimate plus one fifth. That is an upper bound of what the send can cost, a little above the plan's estimateGas x maxFeePerGas, so a send cannot overshoot the cap by a gas-limit margin. The receipt replaces it with the real cost."
  - "The spend row is created at reserve time and updated at the receipt, so a restart loses nothing. A credit takes the timestamp of the bond it offsets, so a bond and its credit leave a window together and net spend never goes below zero."
  - "The 429 body is {error, limit, until, monthStartsAt} and /status gains monthStartsAt. This is the copy ruling: gas_sponsor computes the month name from monthStartsAt, and no month name appears in the relayer."
  - "GET /healthz answers the plain text ok, because the plan's container check compares the raw body to ok. README documents the change from JSON."
  - "The web3-off 503 also sets the HTTP reason phrase to web3_disabled. busybox wget in the image prints only the status line of a non-2xx answer, so the plan's container check could not see the body."
  - "config.caps is a non-enumerable property (it holds BigInt, which JSON.stringify cannot serialize, and the existing sentinel-key tests stringify the config)."
  - "Cap env values are validated only when web3 is on. A keyless instance never looks at them, so a stray variable cannot stop its container."
requirements: [GAS-01]
requirements-progress: "GAS-01 second slice: the relayer enforces both caps itself, orders nonces, bumps stuck sends and shows balance and cap in /status. Not marked complete here: ENS, Reality sends and the watcher are 25-06 to 25-08 and the Drupal client is 25-10."
metrics:
  duration: about 1 h of wall clock for the plan (relayer commits 2026-11-07 17:45 to 17:57 MST after reading and design)
  completed: 2026-11-08
actuals:
  tokens: 30000
  tasks: 3
  commits: 6
commits_scope: "6 commits in the local relayer repo (git -C repos/gas-sponsor-relayer rev-list --count 502215d..HEAD). fresh3 itself gets one commit, this SUMMARY, so plan_head_before equals plan_head_after for fresh3 (the SUMMARY commit follows the measurement); the code lives in the other repo."
plan_head_before: 1cd6c8d93058a3310f6052ff534b679d90c924ab
plan_head_after: 1cd6c8d93058a3310f6052ff534b679d90c924ab
relayer_head_before: 502215daaa18e410d4ef6e4c943a57a93b47d6fb
relayer_head_after: e97e240
---

# Phase 25 Plan 05: Spend caps, nonce queue and the relayer image Summary

The relayer now caps its own spend with a rolling 24-hour and a UTC-month limit in integer wei, hands out nonces from one serial queue per chain, resends stuck sends with higher fees, and sits in a digest-pinned non-root image that is 217 MB and uses about 39 to 45 MiB of memory at idle. When web3 is off it is keyless: it never reads the key and answers 503 `web3_disabled` to everything except `GET /healthz`.

## Commits

Relayer repo, `repos/gas-sponsor-relayer` (branch main, no remote, nothing pushed), 6 commits after 502215d:

| SHA | Message |
|-----|---------|
| c8c6dc6 | test(25-05): cap, serial queue and fee bump on a fork |
| 920b847 | feat(25-05): spend caps, serial nonce queue and fee bumps (D-19) |
| 02d0afc | test(25-05): cap and queue edges, and the web3-off guard (D-19, TM-151) |
| 910e34a | feat(25-05): keyless relayer when web3 is off, cap env parsing, plain /healthz (TM-151) |
| e2c1ba2 | feat(25-05): web3_disabled also as the HTTP reason phrase |
| e97e240 | feat(25-05): digest-pinned non-root image and the measured hosting cost (D-01, TM-75, TM-151) |

fresh3 repo: one commit, this SUMMARY (SHA in the final report; a document cannot hold its own hash). `tests/e2e/fork/forks.json` carries the lane-local block pin (re-pinned for each fork run) and is not committed. `.planning/config.json` is untouched by this plan and not committed.

## What was built

**Task 1, tracer (c8c6dc6, 920b847).** RED: `test/fork/queue.fork.test.js` failed on the missing queue, cap readout and 429. GREEN:

- `db.js`: tables `spend` (chain, at in ms, wei as TEXT, kind send|bond|credit, ref), `pending` (chain, nonce, hash and every earlier hash, tx fields, fees, sent block, attempts, status, spend id) and `events`, with the matching accessors.
- `cap.js`: `reserve()`, `release()`, `record()`, `credit()`, `status()` and the error `CapReached {limit, until, monthStartsAt}`. The check and the insert are one synchronous step on `node:sqlite`, so two requests cannot both take the last of the room. Spend exactly at a cap passes; one wei over is refused.
- `queue.js`: `enqueue()` runs sends one at a time per chain in call order, takes the nonce as the larger of the node's pending count and the highest stored pending nonce plus one, and passes nonce and fees to the wallet client. `tick()` finds receipts under any hash a send has had, settles them through `cap.record`, and after 12 blocks resends with the same nonce and both fees raised to `max((fee x 1125 + 999) / 1000, fee + 1)`, at most 3 times; the next 12 blocks later it marks the send `stuck` and stores a `send_stuck` event. `reconcile()` settles mined sends at boot and re-broadcasts ones the node lost.
- `safeExec.js`: registration, allowlist, gas and fee estimate, `cap.reserve`, `eth_call` simulation, `queue.enqueue`; a failed simulation or send releases the reservation. A cap hit is 429 `{error: cap_reached, limit, until, monthStartsAt}` and nothing is broadcast.
- `server.js`: `/status` carries the cap readout; `main()` builds the cap and queue, reconciles, and starts the poll loop only when a key is loaded.
- Fork results (3 tests, all pass): two sends at the same moment mined with consecutive nonces and `/status` `spentDayWei` equal to the sum of the receipts' `gasUsed x effectiveGasPrice`; a send over a 1-wei cap answered 429 with an ISO `until`, the relayer's pending nonce and the Safe's balance unchanged; a send dropped with `anvil_dropTransaction` was resent with the same nonce and higher fees after 12 mined blocks and mined.

**Task 2 (02d0afc, 910e34a).** `cap.test.js` (13 tests), `queue.test.js` (9) and `web3-disabled.test.js` (6) cover the edges: boundary and one wei over; an entry 86400 s old out and 86399 s old in; 31 January 23:59 UTC counting for January only; the 429 `until` for the day and month caps; a bond then its credit leaving net spend unchanged, and a credit that outlives no window; the receipt replacing the reservation; defaults of 5x10^16 and 5x10^17 wei; non-numeric, decimal, negative, exponent and hex cap values refusing to start; a source scan that fails on `parseFloat`, `Math.round`, a `Number(` call or a decimal literal in `cap.js` and `queue.js`; three un-awaited enqueues getting n, n+1, n+2; a rejected send keeping its nonce free; the boot reconcile case from the plan (two stored sends, chain count n+1, first mined, second kept and sent again); the bump table (1000000000 to 1125000000, 1 to 2); three bumps then the alert. GREEN (`config.js`, `server.js`): `web3Enabled` is true only for the exact string `true`; otherwise the key variable is never read (a Proxy over the env proves it for `undefined`, `false`, `TRUE`, `True`, `1`, `yes`, empty and padded values), there is no account, and a guard before auth and routing answers 503 `{error: web3_disabled}` to every request but `GET /healthz`, with a valid token, a wrong one or none. `ROUTES` is checked against the dispatch table at start, and the guard test loops over it. With web3 off `main()` opens no database and builds no chain client, cap or queue.

**Task 3 (e2c1ba2, e97e240).** `Dockerfile` on `node:24-alpine` pinned by the index digest, `npm ci --omit=dev --ignore-scripts` from the checked lockfile (`.npmrc` copied first), only `src/` and `config/` copied, `/data` owned by the `node` user, `USER node`, `ENV SPONSOR_RELAYER_DB=/data/relayer.sqlite SPONSOR_RELAYER_PORT=8080`, a `wget` health check, no `EXPOSE`, no `WEB3_ENABLED` in the image. The README gained the web3-off rule, the cap and nonce behaviour, the `/status` cap fields, the new 429 and 503 bodies, the env table rows, an Image section with the digest and a Hosting cost section.

## Measured hosting cost (D-01)

Measured on desktop-dev on 2026-11-08, replacing the research estimate (image about 150 MB, idle memory 60 to 120 MB):

| Measure | Value |
|---|---|
| Base | `node:24-alpine`, index digest `sha256:a34ab6d7f6f4813f4d0c5469d74685604b962fbdbf5793a7bc7b4998ecb867c8`, linux/amd64 manifest `sha256:ec318aabf188af4e5488847eea4b24452650b9917140563e140762526a37f1df` |
| Image size | 217 MB (217367850 bytes); `node_modules` is 81 MB of it |
| Idle memory, web3 off | 38.7 MiB |
| Idle memory, web3 on, no key | 38.7 MiB |
| Idle memory, web3 on, anvil key, poll loop running | 44.9 MiB |
| Method | `docker stats --no-stream` 60 s after start, no requests |

One container per instance plus a small sqlite volume at `/data`. The image is larger than the research estimate and the memory is lower.

## Verification run

- Task 1 verify (pin, up, `TEST_PATTERN='queue' npm run test:fork`, down): `# pass 5`, `# fail 0` (the 3 tests plus their suite lines), no "fork not reachable". The same fork test failed 3 of 3 before the GREEN commit.
- Task 2 verify: unfiltered `npm --prefix repos/gas-sponsor-relayer test` gives `# pass 59`, `# fail 0` (31 from 25-04 and Task 1, 28 new). `grep -nE 'parseFloat|Math\.round' src/cap.js src/queue.js` prints nothing. The full fork suite `npm run test:fork` gives `# pass 10`, `# fail 0`, run on the final tree; `docker ps` shows no anvil container after each run.
- Task 3 verify chain, verbatim from the plan: exit 0 (health `ok`, `/status` `"configured":false` with web3 on and no key, uid not 0, digest-pinned `FROM`, README strings, then the keyless run: `/healthz` ok, `/status` 503 with `web3_disabled` in the wget output, and the sentinel key `0xabab...` absent from logs and output). `docker run --rm --entrypoint ls gas-sponsor-relayer:p25 /app` lists `config node_modules package-lock.json package.json src` and no `test`. Port list of a running container is empty (no published port).
- Mutation check on a scratch copy (deleted afterwards): removing the web3 guard, reading the key when off, `>=` instead of `>` at the cap boundary, an inclusive 24-hour window, a bump of 1100 instead of 1125, and a `parseFloat` appended to `cap.js` each make `npm test` fail (1, 1, 4, 1, 1 and 1 failing tests).
- No package outside the 13-package lock was installed: `package.json` and `package-lock.json` are untouched, the image installs from the same lock.

## Threat model

| ID | Evidence |
|----|----------|
| TM-73 | Both caps in the relayer, reservation before send, bonds count until credited; boundary, adjacency, month and bond tests; fork test shows 429 with nothing broadcast. |
| TM-74 | One serial queue per chain, sends stored in sqlite, boot reconcile, bumps at 12 blocks at most 3 times, alert event after that; unit and fork tests. |
| TM-75 | `USER node`, uid 1000 checked with `id -u`, no `EXPOSE`, empty port map, digest-pinned base. |
| TM-151 | Unit test over the off values, the Proxy proving the key variable is never read, every route 503 with and without a token, sentinel key absent from bodies and logs; container run with a sentinel key and no `WEB3_ENABLED`: `/healthz` ok, `/status` 503 `web3_disabled`, key not in logs. |
| T-25-SC | Digest-pinned base, `npm ci --omit=dev --ignore-scripts` from the checked lockfile, `.npmrc` `ignore-scripts=true` copied before the install. |

## Deviations from Plan

**1. [Rule 3 - Blocking] `/healthz` answers the plain text `ok`.** 25-04 answered `{"ok": true}`. The plan's must_haves and Task 3 verify compare the raw body to `ok`, so the route now returns `text/plain` `ok`. The 25-04 auth tests asserted status only. README updated.

**2. [Rule 3 - Blocking] `web3_disabled` is also the HTTP reason phrase.** The plan's verify greps busybox `wget -S` output for `web3_disabled`; busybox prints only the status line of a non-2xx answer and not the body. The JSON body is unchanged. Own commit (e2c1ba2).

**3. [Rule 1 - Bug] `getBlockNumber` is called with `cacheTime: 0`.** viem caches the block number for the polling interval (4 s), so a poll right after a send saw the old block and never reached the 12-block mark. Found by the drop test, fixed in the same GREEN commit.

**4. [Rule 2 - Missing critical] A failed simulation or send releases its reservation.** The plan does not say it; without it every refusal after `reserve` would leak cap.

**5. Order inside `safeExec`.** The acceptance text says allowlist, registration, reserve, simulate, enqueue. The code keeps 25-04's registration then allowlist order, because it decides the refusal reason (`safe_not_registered` versus `target_not_allowed`) and 25-04 tests assert it. What matters, that `cap.reserve` runs before any broadcast and before the simulation, holds and is in the file header comment.

**6. Reservation uses a padded gas limit.** The plan says `estimateGas x maxFeePerGas + value`; the code uses the estimate times 6/5 as the gas limit and reserves `limit x maxFeePerGas`. It is the same idea with a margin so the cap holds even if a send uses more than the estimate.

**7. `pending` has more columns than the plan lists** (`id`, `hashes`, `to_addr`, `data`, `value`, `gas`, `spend_id`, `safe`, `kind`, `created_at`) because a resend needs the transaction fields, and every earlier hash must be checked for a receipt. A fourth table, `events`, stores the stuck and replaced alerts; 25-08 can read it for `GET /events`.

**8. `chain.js` lost its `run()` queue** (25-04's ad hoc serial promise chain); `queue.js` replaces it. The unit stub no longer has `run` either.

**9. Commit trailer.** Commits use `Co-Authored-By: Claude Sonnet 5.5`, per the dispatch, not the Opus line in the lane rules file (same as 25-04).

**10. `queue.fork.test.js` failure message** includes the last log lines and pending rows, added while chasing deviation 3 and kept.

## Auth gates

None.

## Known Stubs

None. The 25-04 stubs are closed: `cap` in `GET /status` is filled and the 429 path exists.

Known limitations, not stubs:

- A crash between a successful broadcast and the `pending` insert leaves a reservation in `spend` with no pending row. The reservation keeps counting against the cap until its window ends, which errs on the safe side. The transaction itself is in the node's pool and mines.
- A bump raises fees by one eighth but the reservation is not raised; the real cost replaces it at the receipt.
- `dayResetsAt` is `null` when nothing is in the 24-hour window; Drupal must handle that.

## Threat Flags

None. No new network endpoint, auth path or trust boundary beyond the plan's threat model; the web3-off guard narrows the surface.

## Handoff notes

- 25-06 to 25-08: every send module follows `estimateGas`, `fees`, `cap.reserve(chainId, wei)`, simulate, `queue.enqueue(chainId, buildTx, {reservation, safe, kind})`; copy `src/sends/safeExec.js`. For a bond use `cap.reserve(chainId, gas + bond, {kind: 'bond', ref})` and later `cap.credit(ref, wei)`. A send's value goes in `tx.value`; the queue records `gasUsed x effectiveGasPrice + value` at the receipt.
- 25-08: stuck and replaced sends are rows in `events` (`kind` `send_stuck`, `send_replaced`); `db.listEvents()` reads them.
- 25-09: the image tag is `gas-sponsor-relayer:p25`, port 8080, volume `/data`, health check built in, publish no port. Set `WEB3_ENABLED=true` and the key only for instances that want sponsoring; leave both unset otherwise and the container stays healthy and inert. For web3 off, `/healthz` is the only route that answers.
- 25-10: `gas_sponsor` reads `cap` from `GET /status`, handles `dayResetsAt: null`, and on a 429 with `limit: "month"` builds "The limit for <Month> is reached." from `monthStartsAt` (UTC). No month name is hard-coded anywhere in the relayer. All wei values are decimal strings.
- Fork runs need `fork.sh pin ethereum_sepolia` first and `fork.sh down all` afterwards. `forks.json` must stay uncommitted.

## Self-Check: PASSED

- Files: every path under `repos/gas-sponsor-relayer` in `key-files.created` exists and is tracked.
- Relayer commits c8c6dc6, 920b847, 02d0afc, 910e34a, e2c1ba2 and e97e240 are on the relayer repo's main, and `git status` there is clean. RED commits precede GREEN commits for Tasks 1 and 2.
- `git remote` in the relayer repo prints nothing; nothing was pushed from either repo.
- No STATE.md or ROADMAP.md change; `.planning/config.json` and `tests/e2e/fork/forks.json` are not committed.
