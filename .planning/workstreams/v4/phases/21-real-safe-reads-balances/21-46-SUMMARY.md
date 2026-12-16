---
phase: 21-real-safe-reads-balances
plan: 46
subsystem: ci
status: complete
tags: [ci, github-actions, synpress, metamask, sepolia, CHAIN-02, CHAIN-03]
requires: ["21-45"]
provides:
  - ".github/workflows/nightly-wallet-e2e.yml: one nightly real-MetaMask run on live Ethereum Sepolia (schedule and workflow_dispatch, main only)"
  - "tests/e2e-live/compose.ci.yaml: CI overrides on the repo's compose stack (built image, loopback port, web3 on, no demo)"
  - "tests/e2e-live/seed-live.php: the CI organizer linked to the wallet's address, and the run's group"
  - "tests/e2e-live/README.md: what the nightly covers, why it is CI only, secret names, funding, pinned actions"
  - "tests/e2e-live/scripts/workflow-check.sh: the local checks (structure, compose against both base files, PHP lint, action ages)"
affects: ["21-31"]
tech-stack:
  added: ["actions/checkout v7.0.1, docker/setup-buildx-action v4.4.1, docker/build-push-action v7.4.0, actions/setup-node v7.1.0 (all SHA-pinned, 14+ days old)"]
  patterns: ["start a compose stack by naming its services, so unrelated services in the base file are never pulled", "compose create --dry-run to prove which containers a service list creates"]
key-files:
  created:
    - .github/workflows/nightly-wallet-e2e.yml
    - tests/e2e-live/compose.ci.yaml
    - tests/e2e-live/seed-live.php
    - tests/e2e-live/README.md
    - tests/e2e-live/scripts/workflow-check.sh
  modified: []
decisions:
  - "The stack is started with `up -d opensocial mariadb solr qdrant`, never a bare `up`: hub main's docker-compose.yaml has a gas-sponsor-relayer service whose image isn't published, and a bare up fails pulling it ('denied')"
  - "Only seed-live.php is mounted into the site container, not all of tests/e2e-live: the job later builds the wallet's MetaMask profile under that folder"
  - "The image build reads build-image.yml's gha layer cache and writes none, and its build record artifact and summary are off, so the job uploads nothing"
  - "Task 2 (Tom: wallet, secrets, go-ahead) is satisfied by 21-RULINGS-1108; the workflow reaches GitHub only through the orchestrator's code-only PR"
metrics:
  completed: 2026-11-08
estimate:
  tokens: 45000
actuals:
  tokens: 7300
  tasks: 2
  commits: 4
plan_head_before: b0b2d025626149526b096e4860a2421487649588
plan_head_after: a549b14c5fdaedbe33df89f89261aadf4f0da82c
---

# Phase 21 Plan 46: the nightly live-Sepolia wallet run (workflow written, checked, committed locally)

The nightly workflow, its compose override, the CI seed and the README are written and
committed on hub main in this lane, not pushed. Every local check passes against both hub
main's and GitHub main's docker-compose.yaml. The workflow needs only the two secrets and the
one variable the ruling names (SEPOLIA_RPC_URL is optional). Task 2 is satisfied by
21-RULINGS-1108.

## What the job does

`.github/workflows/nightly-wallet-e2e.yml`, once a night at 03:41 UTC and on demand:

1. Checks out without persisted credentials, sets up Buildx, and builds `docker/Dockerfile` into
   `os-knowledge-garden:nightly` (loaded, not pushed; gha cache read only; no build record
   artifact, no summary).
2. Reads the Ethereum Sepolia registry's first public RPC from localnodes_web3's YAML (the
   governance-smoke pattern).
3. `docker compose -f docker-compose.yaml -f tests/e2e-live/compose.ci.yaml up -d opensocial
   mariadb solr qdrant`, with the optional `SEPOLIA_RPC_URL` secret in this step's env only.
4. Polls `http://localhost:8080/user/login` for up to 20 minutes; on failure, the opensocial log
   tail.
5. Runs `seed-live.php` through the image's drush with `vars.SYNPRESS_WALLET_ADDRESS` (passed in
   the step's env, not inline) and exports `LN_LIVE_GROUP`.
6. Node 24; `npm ci --ignore-scripts` at the root and `npm ci --prefix tests/e2e-live
   --ignore-scripts --legacy-peer-deps`; `node_modules/.bin/playwright install --with-deps
   chromium`.
7. `xvfb-run -a npm --prefix tests/e2e-live run cache` with the seed and password secrets.
8. `xvfb-run -a npm --prefix tests/e2e-live run e2e` with the seed and password secrets,
   `LN_LIVE_BASE_URL`, `LN_LIVE_RPC_URL` (the secret, else the registry URL) and
   `LN_LIVE_WALLET_ADDRESS`.
9. Always: the site log tail, then `down -v --remove-orphans`.

Job guards: `permissions: contents: read`, `if: github.ref == 'refs/heads/main'`, concurrency
group `nightly-wallet-e2e`, `timeout-minutes: 45`.

## The relayer gate

Hub main's docker-compose.yaml has `gas-sponsor-relayer` (image
`ghcr.io/localnodes/gas-sponsor-relayer:main`, not published); GitHub main's has no such service.
The job names its four services on the `up` line, and the relayer has no dependency link from
them, so it is never pulled or started with either file. Proof on desktop-dev:

- `docker compose ... create --dry-run --no-build opensocial mariadb solr qdrant` creates exactly
  mariadb, opensocial, qdrant and solr with hub main's file and with GitHub main's file (read
  from `gh api .../contents/docker-compose.yaml?ref=main`, read-only).
- The same dry run without the service names, on hub main's file, fails:
  `Image ghcr.io/localnodes/gas-sponsor-relayer:main Error Head "https://ghcr.io/v2/localnodes/gas-sponsor-relayer/manifests/main": denied`.
- `logs`, `ps`, `exec` and `down -v` don't pull images.

## Verify results (desktop-dev, 2026-11-08)

- Plan verify 1 (workflow structure, the plan's python one-liner): **pass**.
- Plan verify 2 (compose config with hub main's file, `php8.3 -l` in
  `ddev/ddev-webserver:v1.25.4-fresh3-p21-built`, the workflow commit not in GitHub's main and
  not the tip of any GitHub branch): **pass**. Checked again after the last workflow commit
  (ce9af2b, by a read-only `git fetch` of GitHub main into `refs/remotes/github/main` and
  `git ls-remote`).
- Plan verify 3 (each pinned commit at least 14 days old and in the README table): **pass**.
- Acceptance: `grep -c pull_request` is 0. `SYNPRESS_SEED_PHRASE` appears twice, each under a
  step's `env:` reading `${{ secrets.SYNPRESS_SEED_PHRASE }}`.
- `bash tests/e2e-live/scripts/workflow-check.sh --base docker-compose.yaml --base
  <GitHub main's compose file>`: **OK**, three runs in a row. It is stricter than the plan's
  verifies. It also checks: main only; no `secrets.` or `vars.` inline in a run script; only the
  ruling's secrets and variable; checkout without credentials; build not pushed and no build
  record; the merged opensocial values; the dry run's container set. Mutation checks: each of
  these fails it: a bare `up -d`, naming the relayer, the build record upload on, a push
  trigger, an extra secret, an unpinned action.
- Task 2 names (read-only, values never read): `gh secret list` shows SYNPRESS_SEED_PHRASE and
  SYNPRESS_WALLET_PASSWORD (no SEPOLIA_RPC_URL, which is optional); `gh variable list` shows
  SYNPRESS_WALLET_ADDRESS.

### Pinned actions

| Action | Tag | SHA | Commit date |
|--------|-----|-----|-------------|
| actions/checkout | v7.0.1 | 3d3c42e5aac5ba805825da76410c181273ba90b1 | 2026-07-17T18:45:11Z |
| docker/setup-buildx-action | v4.4.1 | f87e5991a6d7451dcb8d9637bfbc97413f497069 | 2026-09-16T07:47:45Z |
| docker/build-push-action | v7.4.0 | c3c9e263c25d99ce0380d002d59b67737d91b0dc | 2026-09-15T07:29:04Z |
| actions/setup-node | v7.1.0 | 949feb2413d6458794dcd2491c4babbbce0c15c1 | 2026-10-08T02:43:26Z |

Each tag was resolved with `gh api repos/<r>/git/ref/tags/<tag>` (annotated tags dereferenced)
and dated with `gh api repos/<r>/commits/<sha>`. Each is the newest release of its action
whose commit is older than the 2026-10-25 cutoff. checkout and setup-node are the same SHAs
governance-smoke.yml already uses.

## Task 2 (Tom)

Satisfied by `21-RULINGS-1108.md`: Tom OK'd the live nightly's first push. The throwaway wallet
is in the CI secrets (address variable 0xc0eE…A4c9, about 1.0 Sepolia ETH). There is no
archive-read key: the registry's public RPC is used. The workflow reaches GitHub only through the
orchestrator's code-only PR (Codex as the merge gate). This lane didn't push or open anything.

## Deviations from the plan

1. **[Rule 2] The stack starts by naming its services.** The plan's `up -d` had no service
   list. The orchestrator's brief asked for this, because of hub main's unpublished relayer
   image.
2. **[Rule 2] Only `seed-live.php` is mounted**, at `/opt/e2e-live/seed-live.php`, not the whole
   `./tests/e2e-live` folder. The job builds the wallet's MetaMask profile in that folder after
   compose up. The path drush reads is unchanged.
3. **[Rule 2] Hardening beyond the plan:** `if: github.ref == 'refs/heads/main'` and
   `persist-credentials: false` (the governance-smoke precedent). Also
   `DOCKER_BUILD_RECORD_UPLOAD: 'false'` and `DOCKER_BUILD_SUMMARY: 'false'`:
   build-push-action uploads a build record artifact by default, and the plan says no artifact.
4. **gha cache read only** (`cache-from: type=gha`, no `cache-to`): it reuses build-image.yml's
   layers and doesn't compete with them.
5. **Root `npm ci --ignore-scripts`** (the plan said `npm ci`). The root lockfile needs no
   install script; Playwright's browsers come from the explicit install step.
6. **`cache` runs `cache-live.ts`, not Synpress's CLI** (21-45 Task B, same reason as Task A's
   deviation 7).
7. **The seed secret is also in the test step's env.** The plan says so, and its verify demands
   exactly two steps. The spec never reads it: the test step needs only the password, to unlock
   MetaMask. Dropping it from that step would be a small tightening, but it needs the plan's
   verify changed (`== 2` to `== 1`). That's the orchestrator's call.
8. **workflow-check.sh dry-runs `compose create`, not `up`.** `up --dry-run` also simulates the
   health-check waits, and once in two runs it failed with "opensocial is missing dependency
   mariadb". `create --dry-run` was steady over 4 runs, and without the service names it still
   hits the relayer pull.
9. **SERVICE_URL_OPENSOCIAL=http://localhost:8080** added to the override: it sets the
   entrypoint's `drush --uri`.

## First-run expectations

- **Module code:** the image is built from the PR's commit on GitHub main. Its composer.lock
  pins drupal/group_treasury 1.0.0-alpha1, drupal/safe_smart_accounts 1.0.0-alpha1 and
  drupal/siwe_login 1.0.0-beta8, the same as hub main. In the local module clones those tags
  point at the Phase 21 heads (group_treasury 3d4fa12, safe_smart_accounts 4a3ee3f, both
  2026-11-07), and that social_group_treasury installs the relation plugin seed-live.php checks
  for. I didn't diff the drupal.org zips against the tags, so "the first run tests current module
  code" is an inference. GitHub's build-image.yml built from that lockfile at 09:08 today. If the
  plugin were missing, the seed step stops with a clear message.
- **The Sepolia switch is unproven.** It's a `wallet_switchEthereumChain` request from the site's
  page after sign-in. MetaMask 13 may first show an incremental network-permission prompt
  (`requestPermittedChainsPermissionIncrementalForOrigin` is in its bundle). The suite clicks
  `confirm-btn` or `confirmation-submit-button` there. If the switch fails, the step "the wallet
  and its network" says so.
- **Wording extrapolated from threshold 2:** "Approved by 0 of 1. Needs 1." after propose, and
  "Approved by 1 of 1." after approval.
- **The fund keeps exactly 0.0001 ETH.** This assumes the Safe transaction pays no gas refund
  (gasPrice 0; the wallet pays the gas), as in the local runs.
- **Timing:** with a warm gha cache the image builds in under a minute (build-image.yml today:
  25 s). A cold build is longer. The install takes about 3.5 minutes. The suite takes one test of
  up to 10 minutes. 45 minutes should be enough, but a cold-cache night is the tightest.
- **The first sign-in creates no new user:** seed-live.php links the address before the run,
  and the spec checks that MetaMask's account equals `SYNPRESS_WALLET_ADDRESS`.
- If SEPOLIA_RPC_URL stays unset, the site and the suite read through
  `https://eth-sepolia-testnet.api.pocket.network` (the registry's first URL).

## Archive-only tests

None. Every chain read is at the latest block (`eth_getBalance` at `latest`) or a fresh receipt
(`eth_getTransactionReceipt`). No test needs archive state, so none is skipped.

## Commits

`commits: 4` is `git rev-list --count b0b2d02..a549b14` (the code commits, before this summary's
docs commit):

- 727ac1a: test(21-46): local checks for the nightly wallet workflow (RED).
- d812c2b: ci(21-46): nightly live-Sepolia wallet run (not pushed).
- ce9af2b: fix(21-46): seed secret named only in step envs; steady compose dry run.
- a549b14: docs(21-46): README's expected SIWE finding matches the run order.

## Threat model check

T-21-122 to T-21-125 and T-21-SC are mitigated as planned. The extra controls are listed in
deviations 2 and 3. No new surface: the site port is bound to 127.0.0.1 on the runner only.

## Self-Check: PASSED

The four created files and workflow-check.sh exist. The four commits are ancestors of HEAD.
The last workflow commit is not on GitHub.

## Addendum, 2026-11-08: least privilege and the shared wallet group

The orchestrator answered the PR entry in 21-ORCH-INBOX.md with two changes before the PR. Both
are made on hub main in this lane and not pushed. The frontmatter above (`commits: 4`,
`plan_head_after: a549b14`) still describes the first run; the new commits are listed here.

1. **The seed reaches only the wallet cache-build step.** The test step no longer has
   `SYNPRESS_SEED_PHRASE` in its env. This closes deviation 7. The spec never reads the seed:
   live-suite-check.sh item 4 checks that only `wallet-setup/live/live.setup.ts` names it, and
   that file reads it inside the setup function, which only `cache-live.ts`'s script entry runs.
   `SYNPRESS_WALLET_PASSWORD` stays in the test step. The spec imports `LIVE_WALLET_PASSWORD`
   (live-sepolia.e2e.ts line 35) and unlocks MetaMask with it (line 148).
2. **One concurrency group for both wallet workflows.** `nightly-wallet-e2e.yml` and
   `governance-smoke.yml` both set `concurrency: { group: sepolia-test-wallet,
   cancel-in-progress: false }`, so the two never send from the shared wallet at the same time.
   In governance-smoke.yml only the group line changed (1 insertion, 1 deletion); hub main's copy
   before the change was identical to GitHub main's.

workflow-check.sh now requires: the seed named in no step except the cache-build step (under any
variable name); the cache-build step's env reading it from `secrets.SYNPRESS_SEED_PHRASE`; that
secret named once in the file; the password only in the cache-build and test steps; and the
shared workflow-level group in both files, with no job-level concurrency. The mutation cases are
now part of the script. Each runs on scratch copies, must fail with its own message, and an
anchor that doesn't match exactly once counts as an error. The script prints `workflow-check:
mutation cases caught 16 of 16 (anchor errors: 0)`. The cases are the six earlier ones (bare
`up -d`, the relayer named, build record upload on, a push trigger, an extra secret, an unpinned
action) and ten new ones: the seed in the test step, the seed under another name in the
compose-up step, the seed removed from the cache-build step, the seed at job level, the password
removed from the test step, the nightly group not shared, the nightly cancel-in-progress true, a
job-level concurrency, the governance group not shared, and the governance cancel-in-progress
true. On the first GREEN run the harness caught one overlap in the checker itself: removing the
seed failed with the "other step" message, not its own. The rule was split before the GREEN
commit.

The plan's Task 1 verify, fails_when, acceptance line, must-haves and T-21-122 row now say "the
cache-build step only" and require the shared group. The amended verify passes on the new
workflows and fails on the old ones ("seed outside the cache-build step").

Checks on desktop-dev, after the GREEN commit:

- `bash tests/e2e-live/scripts/workflow-check.sh --base docker-compose.yaml --base <GitHub main's
  docker-compose.yaml>` (GitHub's copy read with `gh api .../contents/docker-compose.yaml?ref=main`):
  **OK**, three runs in a row. The structure, 16 of 16 mutations, both compose bases (the dry run
  creates mariadb, opensocial, qdrant and solr), the PHP lint and the four action ages.
- The amended checker (GREEN commit) on the old nightly with only its group renamed fails with "the seed secret is
  named in a step other than the cache-build step: ['Live Sepolia wallet run']".
- `bash tests/e2e-live/scripts/live-suite-check.sh`: **OK**.

Commits:

- 49419ac: test(21-46): seed only in the cache-build step; shared wallet concurrency group (RED).
- 3ccb504: ci(21-46): seed only in the cache-build step; both wallet workflows share one
  concurrency group (GREEN).
- This summary addendum, the plan's verify text and the inbox entry are one docs commit after
  them.

The code-only PR is now 13 files: `.github/workflows/governance-smoke.yml`,
`.github/workflows/nightly-wallet-e2e.yml`, and the 11 files under `tests/e2e-live/`.
