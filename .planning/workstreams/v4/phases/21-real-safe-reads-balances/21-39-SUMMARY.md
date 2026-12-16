---
phase: 21-real-safe-reads-balances
plan: 39
subsystem: e2e-test-infrastructure
status: complete
tags: [e2e, anvil, foundry, safe-1.4.1, local-chain, CHAIN-04]
requires: ["21-07"]
provides:
  - "tests/e2e/fork/fork.sh: up / down / reset / status / check / connect / mode / pin"
  - "tests/e2e/fork/selftest.sh <id>"
  - "tests/e2e/.state/forks-run.json (gitignored run state: chainId, mode, block, snapshotId, hostUrl, siteUrl, container, remote, instanceId, startedAt, network)"
  - "DDEV aliases anvil-ethereum-sepolia / anvil-base-sepolia on ddev-${LN_SITE_PROJECT:-fresh3-e2e}_default (fork.sh connect)"
affects: ["21-40", "21-41", "21-42", "21-43", "21-44", "21-45", "21-30"]
tech-stack:
  added: ["Foundry v1.8.6 image (digest-pinned) for anvil, cast and forge"]
  patterns: ["CREATE2 replay through the safe-singleton-factory", "anvil_setCode mock token", "evm_snapshot / evm_revert reset"]
key-files:
  created:
    - tests/e2e/fork/compose.yaml
    - tests/e2e/fork/forks.json
    - tests/e2e/fork/fork.sh
    - tests/e2e/fork/selftest.sh
    - tests/e2e/fork/README.md
    - tests/e2e/fork/vendor/SOURCES.md
    - tests/e2e/fork/vendor/safe-singleton-factory/11155111.json
    - tests/e2e/fork/vendor/safe-singleton-factory/84532.json
    - tests/e2e/fork/vendor/safe-1.4.1/ (9 JSON files)
    - tests/e2e/fork/vendor/MockUSDC.sol
    - tests/e2e/fork/vendor/MockUSDC.json
  modified:
    - .gitignore
decisions:
  - "Base Sepolia's factory replay needs the next block's base fee lowered to 0 and the signer funded with gasPrice x gasLimit + 1 ETH: anvil runs chain 84532 as an OP-stack chain (hardfork Beryl) with an L1 data fee"
  - "tests/e2e/fork/vendor/ is un-ignored with !/tests/e2e/fork/vendor/ (the root vendor/ rule is Composer's)"
  - "The fork URL reaches the container only as the LN_FORK_URL env var, expanded by the container's sh; the command line holds the literal $LN_FORK_URL"
  - "selftest.sh resets the chain once more at the end, so it leaves the chain at its post-setup state"
metrics:
  duration: "about 45 minutes"
  completed: 2026-11-06
actuals:
  tokens: 45500    # chars/4 over the added lines (182207 chars; most is vendored initcode hex)
  tasks: 3
  commits: 3
plan_head_before: f98c8c0bbb41a8c67f27012ffdd12ad741913ed9
plan_head_after: c114449d6e3c49cb7c0d900ee20ff9604d454871
---

# Phase 21 Plan 39: Local anvil chains with the real Safe 1.4.1 contracts Summary

Two local anvil chains, with Ethereum Sepolia's and Base Sepolia's chain ids, now start on
demand on desktop-dev. Each one has the real Safe v1.4.1 contracts at their canonical
addresses and a mock USDC at the registry's USDC address. Both can run at once, they reset to
their post-setup state, and no provider key is needed.

## What was built

- **compose.yaml.** Two opt-in anvil services (one profile per registry id), image
  `ghcr.io/foundry-rs/foundry:v1.8.6@sha256:4a16a86f…2464`, ports on 127.0.0.1 only
  (18545, 18546), 1 GB and 1 CPU each, no restart, no networks block.
- **fork.sh.** `up` reads the chain id and USDC address from localnodes_web3's registry YAML,
  starts the chain, checks the chain id and that it is anvil, replays the singleton factory's
  presigned transaction, deploys the nine Safe contracts through it, places MockUSDC with
  `anvil_setCode`, takes a snapshot and writes the run state. Before each Safe deployment it
  recomputes the CREATE2 address from the vendored salt and initcode; after, it checks the
  runtime code hash. Any failed step brings that chain down with exit 1. `check`, `reset`,
  `status`, `connect`, `mode`, `pin` and `down` work as the plan describes. Non-loopback
  `LN_FORK_BIND` / `LN_FORK_HOST` is refused with exit 2 unless `LN_FORK_ALLOW_REMOTE=1`.
- **selftest.sh.** Steps (a) to (f) from the plan, then a final reset.
- **vendor/.** The factory artifacts for 11155111 and 84532 at safe-singleton-factory commit
  `319ff7e6fed0249d6ceadee7b764ae19c08f2171`, the nine Safe contracts' salt and initcode (each
  creation transaction on Sepolia goes to the factory; the source tx hashes are in
  SOURCES.md), and MockUSDC (solc 0.8.24, built with forge in the pinned image).
- **.gitignore.** The Phase 21 wallet e2e block: tests/e2e/.state/, tests/e2e/.env.fork,
  tests/e2e/.auth/, tests/e2e-live/node_modules/, tests/e2e-live/.cache-synpress/, the
  e2e-evidence/runs/ folder, and `!/tests/e2e/fork/vendor/`.

## How it was verified

- Task 1 verify 1 (one chain up, chain id 0xaa36a7, factory code, run state local and
  loopback, instanceId matches `anvil_metadata`, `CODE OK safe_proxy_factory`, loopback-only
  port, nothing left running): exit 0, before and after the commit (tracer gate).
- Task 1 verify 2 (ignore rules, `LN_FORK_BIND=0.0.0.0` refused with exit 2): exit 0.
- Task 2 verify 1, both chains up at once:

  ```
  (a) ok: 10 dev accounts
  (b) ok: personal_sign, eth_signTypedData_v4, transfer 0xd14d3abb…
  (c) ok: impersonated send mined; refused after stop (No Signer available)
  (d) ok: timestamp moved 3600 s
  (e) ok: back at block 10, transfer receipt gone; instanceId kept by reset
  (f) ok: 11 CODE OK lines, USDC decimals 6, mint shows in balanceOf
  SELFTEST OK ethereum_sepolia
  … same lines …
  SELFTEST OK base_sepolia
  ```
  Run three times in all (after Task 2, after the receipt polling change, after Task 3).
- Task 2 verify 2 (syntax, no BSD-only flags, nine vendor files with every field): exit 0.
- Task 3 verify 1 (mode follows LN_FORK_URL_<ID>; a fork-mode `up` with the sentinel URL
  fails; no sentinel in any output; nothing left running): exit 0. With no pin, `up` exits 2.
  I also ran it once with a temporary pin (block 1000, forks.json restored right after):
  `up` failed in about a second with "did not come up", the output and the run state had no
  sentinel, and nothing was left running. `docker inspect` showed the command line as
  `anvil … --fork-url "$LN_FORK_URL" --fork-block-number 1000`, with the URL itself absent.
  A sentinel in a temporary `tests/e2e/.env.fork` switched only that chain to fork mode;
  the file was removed after.
- Task 3 verify 2 (README placeholder lines, `"forking"` in fork.sh, tracked-file key
  gate): exit 0.
- Acceptance: the image digest appears twice in compose.yaml, `LN_FORK_BIND:-127.0.0.1}`
  twice, no port without a bind address; `evm_revert` 3 and `anvil_setCode` 1 in fork.sh.

**Reset and instanceId:** `evm_revert` keeps anvil's instanceId (recorded by selftest step
(e) on both chains). The run state still re-reads it on every reset.

**Optional fork smoke:** not tried. The orchestrator said to stay in keyless local mode
(LN_FORK_URL_<ID> is not set), so no public RPC was used as a fork source.

## Deviations from Plan

### Auto-fixed issues

**1. [Rule 3 - Blocking] The root `vendor/` ignore rule hid tests/e2e/fork/vendor/**
- **Found during:** Task 1 commit (`git add` refused the vendored files).
- **Fix:** added `!/tests/e2e/fork/vendor/` to the new .gitignore block, with a comment.
  `vendor/x` stays ignored.
- **Commit:** 318f741

**2. [Rule 1 - Bug] The Base Sepolia factory replay was dropped**
- **Found during:** Task 2's first self-test run.
- **Issue:** Base Sepolia's presigned gas price (1000254 wei) is below anvil's default 1 gwei
  base fee, and anvil runs chain 84532 as an OP-stack chain (hardfork "Beryl"), so a
  transaction also pays an L1 data fee. An A/B test on a fresh chain showed that both
  conditions matter: without the lower base fee the send is refused ("max fee per gas less
  than block base fee"), and with exact gasPrice x gasLimit funding it is dropped.
- **Fix:** fork.sh lowers the next block's base fee to 0 only when the presigned price is
  below it (so only on 84532), and funds the signer with gasPrice x gasLimit + 1 ETH. After
  setup, 84532's base fee stays at 0. Recorded in SOURCES.md and the README.
- **Commit:** da7f1bf

**3. [Rule 1 - Bug] anvil's automine can lag the RPC answer**
- **Found during:** the Base Sepolia debugging (a block query right after a send still showed
  the old block).
- **Fix:** fork.sh polls the factory code and each deployment receipt, and selftest.sh polls
  receipts that should exist, for up to 10 s each. The "receipt is gone after reset" check
  doesn't poll.
- **Commit:** da7f1bf

### Other notes

- The plan names Blockscout's field `creation_tx_hash`; the API calls it
  `creation_transaction_hash`. Noted in SOURCES.md.
- The factory's runtime code hash (the same on both real chains) is a constant in fork.sh
  (`FACTORY_CODE_HASH`) and listed in SOURCES.md. The plan didn't give it a vendor file.
- selftest.sh resets the chain again at the end, so the next user finds it at the
  post-setup state. The plan didn't ask for this; it changes nothing that the plan checks.
- `commits: 3` counts this plan's own commits. `git rev-list --count` over the ledger range
  gives 13, because the main lane and Phase 22/25 sessions committed in the same repo in
  parallel.

## Known Stubs

None.

## Threat Flags

None. No product code was changed, and no clone was touched.

## Resume notes (e2e lane)

- 21-40 is next. The chains are down; nothing is running. The DDEV network
  ddev-fresh3-e2e_default doesn't exist yet, so `connect` prints "no DDEV network yet;
  skipped".
- Disk: 42 GB free before the image pull, 40 GB after this plan (the Foundry image is 587 MB).

## Self-Check: PASSED

Commits 318f741, da7f1bf and c114449 are on HEAD; every created file exists.
