# Phase 21 e2e replan: rulings and draft design (2026-11-06, cutover)

**Status:** APPLIED 2026-11-06 by the desktop planner: plans and VALIDATION/ROADMAP in 55669dd, Phase 25 carried input in f8801ce, follow-up fixes (site sync, MetaMask resolver rules) in ee94bd5, plan-checker revision round 1 (hub remotes in 21-31 and 21-46, ROADMAP waves) in 5948910. Tom accepted the six draft flags as drafted. Where the plans differ from the draft below (checked against the tree), the plans win; the planner's report lists each correction. A gsd-plan-checker round is next.

## Rulings (orchestrator, 2026-11-06; Tom backs them; he asked for Synpress or something similar to be used)

- **R-A: no Docker or DDEV on the laptop.** All PHPUnit, phpcs, DDEV, drush, docker, anvil and Playwright work runs on desktop-dev.
  - fresh3-p21 is the PHPUnit runner.
  - fresh3-e2e is the e2e lane's own full site: site:install social, en localnodes_web3, seed. The lane owns it.
  - Never touch fresh3-desk, fresh3-a11y or siwe-beta9.
  - Remove the 8 GB, shared-site, "no new DDEV project" and "one fork" caps. Two chains at once is fine. vitest may run anywhere.
- **R-B: 21-40.** The executor sets additional_fqdns in fresh3-e2e and restarts it itself. Chromium uses `--host-resolver-rules`, with no sudo and no /etc/hosts. Keep R2 (settings.php checks IS_DDEV_PROJECT and a .test host, with a test proving it does nothing in production). autonomous: true.
- **R-C: 21-39 no-key mode is the default.**
  - Plain anvil with `--chain-id` 11155111 and 84532.
  - Replay the safe-singleton-factory presigned tx, then deploy Safe 1.4.1 at the canonical addresses. CanonicalDeployments and the registry stay unchanged.
  - Mock ERC-20 for USDC.
  - Fork mode only when LN_FORK_URL_<ID> is set (Tom's archive key, whenever it comes).
  - The real-Safe link case (0x3E852dEF104033D32EB20f45e0A82B76a37BF142) is fork-only, and skipped with a reason otherwise.
- **R-D: recorded evidence replaces the human feel-check.**
  - 41 to 43 record a Playwright trace and video for every flow, on both chain ids, under the phase folder. An index is committed, and the big files are gitignored.
  - **Synpress local recording:** real MetaMask with anvil's well-known mnemonic, local anvil chain plus the .test host only. It goes in **21-45 Task A**.
  - **Package check PASSED** (orchestrator): @synthetixio/synpress 4.1.2 (last modified 2026-06-01) and its five 0.0.14 dependencies (core, cache, phantom, metamask, ethereum-wallet-mock) are all published by the same three maintainers (noisekit, drptbl, frugalchimp). Repository github.com/Synthetixio/synpress (phantom's metadata has no repo field, but it has the same maintainers). None has preinstall, install or postinstall scripts. Pin exact versions in the lockfile. 45's blocking checkpoint is removed.
  - **21-46** (nightly CI: throwaway wallet, CI secrets, push, D-10) stays Tom-gated and does NOT block the phase close. Remove 46 from 21-31's depends_on.
  - **Lane rules:**
    - anvil keys and mnemonic only, against the local anvil chain on the .test host;
    - no Sepolia signing from any session;
    - product bugs are reported, never fixed in the lane.
- **R-E: 21-44 / 21-30. Run 2 is automated with recordings.**
  - 44's split names the evidence index and the Synpress recording, with no F1 to F6.
  - 21-30:
    - Task 1 reruns on the final code in fresh3-e2e.
    - Task 2 becomes ONE OPTIONAL human run, non-blocking.
    - Task 3's gates accept recorded-run rows with trace and video paths.
    - Keep the "Rerun on the final code" line and the '- A3: ' line (A3 is proven on 84532).
    - Fold in the LIVE-CHECK walkthrough items: the wizard step (optional), the cancelled-nonce filler (it must be NAMED who sends it), and deploying from an account whose linked wallet is an approver.
    - No Mac dev-site steps.
- **R-F: 21-28 / 21-29 move to the desktop.**
  - The a11y harness runs on a desktop site, never fresh3-desk or fresh3-a11y.
  - A clean site:install replaces the installDefaultConfig/pmu dance.
  - Keep the fixture-module order.
  - Propose how Tom reaches the desktop site.
- **R-G: order.**
  - e2e lane: 39 → 40 → 41 → 42 → 43 → 45 Task A, with its own executor.
  - Main lane: 24 → 25 → 36 → 26 → 27 → 32 → 44 → 28 → 29 → 30 → 31.
  - Update 21-VALIDATION § Execution constraints for two desktop lanes, including: if the laptop's 1-minute load stays above 12, pause the e2e lane and tell the orchestrator. (After the cutover, every agent runs on the desktop; keep the rule as written and read it as the agent host's load.)
- **R-H: 21-29 becomes recorded evidence.**
  - Playwright trace and video of each walkthrough screen and state, axe on each, and scripted keyboard checks.
  - Tom's pass is optional, not a gate.
  - Any criterion that truly needs a human is NAMED in a short list. The orchestrator batches those with Tom's 22-30 walkthrough, and they don't block 21-29. Decide whether it can be autonomous: true.

## Facts found (reliable)

- **Phase 22's desktop pattern** (22-28-SUMMARY.md, 22-LIVE-CHECK.md):
  - built from a git bundle;
  - the router serves `http://<project>.ddev.site:33000` (port 80 taken; no HTTPS listed);
  - Playwright's bundled Chromium on Node v24.21.0 from nvm;
  - `tests/a11y/playwright.config.ts` reads LN_BASE_URL and LN_BROWSER_CHANNEL=chromium;
  - PARALLEL-NEXT.md: the desktop disk is tight (about 53 GB free), so run `df` before building any project.
- **`.ddev/config.local.yaml` is gitignored** (.ddev/.gitignore line 15). Put fresh3-e2e's `additional_fqdns: ["fresh3.test"]` there, and drop `.ddev/config.yaml` from 21-40's files_modified.
- **SIWE on a fresh install:**
  - siwe_login.install sets expected_domain to the request host at install time;
  - settings.php overrides it only when SERVICE_FQDN_OPENSOCIAL is set;
  - the validator checks the port exactly.
  
  So the fresh3-e2e build script sets expected_domain to the .test host and port first (e.g. fresh3.test:33000), then the ddev.site host. That is test-site setup only; siwe_login's code is untouched. 21-40's "message names fresh3.ddev.site" becomes "names the .test host".
- **Registry and contract addresses:**
  - Base Sepolia USDC is 0x036CbD53842c5426634e7929541eC2318f3dCF7e.
  - Only safe_proxy_factory (0x4e1DCf7A…ec67) is filled, and safe_version is 1.4.1.
  - CanonicalDeployments 1.4.1: singleton 0x41675C09…461a, L2 singleton 0x29fcB43b…C762, proxy factory 0x4e1DCf7A…ec67, fallback handler 0xfd0732Dc…Ec99.
- **Already gitignored:** test-results/.
- **Laptop commands in other plans:**
  - 21-31 line 77 runs `bash scripts/run-phpunit.sh` on the Mac; it should run on desktop fresh3-p21.
  - 21-46's second verify runs `ddev exec php -l` and `docker compose … config`; both move to the desktop.
- **Cosmetic:** 41, 42, 43, 44, 45, 46, 28, 29 and 30 each end with a doubled `</output>` line.

## Draft design per plan

- **Common (R-A).** Files are written and committed in the working repo. `tests/e2e/site/sync.sh` (created in 39) has two modes:
  - `tests`: rsync tests/e2e, tests/e2e-live and package*.json;
  - `code` (added in 40): ship the committed HEADs of fresh3 and the three clones by git bundle to the target project, then git init/fetch/checkout -f there, so the main lane's uncommitted edits never reach the site. It records the four HEADs in tests/e2e/.state/site-identity.json.
  
  More pieces:
  - `LN_DESK_PROJECT` picks the target, default fresh3-e2e. The script refuses fresh3-desk, fresh3-a11y, siwe-beta9 and fresh3-p21.
  - `tests/e2e/site/on-desk.sh '<cmd>'` runs the command in that project with nvm loaded.
  - Each `<automated>` step is marked (desk) or (Mac).
  - A run lock (flock) on fresh3-e2e is shared by run.sh, build.sh and 45's recording.
  - **After the cutover:** everything runs on the desktop. sync.sh can become a local copy from ~/Code/localnodes/fresh3-work into the project dir, or the project can be a git worktree. The planner chooses.
- **21-39 (R-C).**
  - Keep the tests/e2e/fork/ paths and names (fork.sh, forks.json, forks-run.json). Add `mode` (local or fork).
  - **Chains:** anvil `--chain-id` from the registry YAML. 11155111 runs on :18545 and 84532 on :18546, both at once.
  - **Safe deployment:**
    - Replay the safe-singleton-factory's presigned tx per chain id. Vendor artifacts/<chainId>/deployment.json from github.com/safe-global/safe-singleton-factory at a pinned commit, fund the deployer, and send the raw tx. The factory lands at 0x914d7Fec6aaC8cd542e72Bca78B30650d45643d7.
    - Deploy Safe 1.4.1 through it: the four CanonicalDeployments slots plus multi_send, multi_send_call_only, sign_message_lib, create_call and simulate_tx_accessor (a judgement call, so protocol-kit finds code; flag it).
    - The initcode comes from each contract's real Sepolia deployment tx input (salt plus initcode), found through Blockscout's keyless API and the registry's keyless RPC. Vendor it with the source tx hash and the runtime code hash.
    - Verify each address with `cast create2` against CanonicalDeployments and safe-deployments, and verify the code hash.
  - **Mock USDC:** MockUSDC.sol (6 decimals, public mint), compiled once with forge in the pinned foundry image. Commit the runtime hex. Place it with anvil_setCode at the registry's USDC address, so the registry is unchanged.
  - **Reset:**
    - local mode: evm_snapshot after setup; reset = evm_revert, then a new snapshot, recorded;
    - fork mode: anvil_reset with forking.blockNumber.
  - **Fork mode:** only when LN_FORK_URL_<ID> is set. `fork.sh pin <id>` and `fork.sh mode <id>` (prints local or fork, never the URL). In fork mode the script only checks the canonical contracts. USDC is real, minted through a masterMinter impersonation.
  - **Gnosis:** drop it (D-32: no registry entry). Update the 39 ROADMAP line.
  - **Key and autonomy:** drop user_setup (the key is optional, explained in the README). Keep the tracked-file key gate. autonomous: true.
  - **Network:** attach to the DDEV network with `docker network connect --alias anvil-<id>` when ddev-fresh3-e2e_default exists. A compose external network would fail before the site exists.
  - **Self-test** on both chains: signing, impersonation, time travel, reset, canonical code hashes.
  - Add the R-D lane must_haves.
  - **Tasks:**
    - T1 tracer: the sync/on-desk scripts, one chain, the factory plus the proxy factory at their canonical addresses;
    - T2: the full set plus USDC on both chain ids, reset and the self-test;
    - T3: the fork-mode switch, the README and the .gitignore block.
  - **.gitignore block:** tests/e2e/.state/, .env.fork, .auth/, tests/e2e-live/node_modules/, .cache-synpress/, and /.planning/workstreams/v4/phases/21-real-safe-reads-balances/e2e-evidence/*/. The top-level index .md files stay tracked.
- **21-40 (R-B).**
  - T1 tracer:
    - `sync.sh code` plus tests/e2e/site/build.sh: ddev start, composer install, site:install social, en localnodes_web3, the SIWE domain set-up, and `--reinstall`.
    - The settings.php block (additions only).
    - The drush proof on fresh3-e2e: `--uri` with the .test host reads the local chain through EthRpcClient, and the ddev.site host doesn't. Compare against an untouched dev account (e.g. account 7), not account 0, whose gas is spent during setup.
    - Set DDEV_WEBSERVER_IMAGE to fresh3-e2e's -built image for the D-18 guard check.
  - T2 (auto):
    - additional_fqdns goes in fresh3-e2e's .ddev/config.local.yaml. The executor restarts the project itself, then runs `fork.sh connect`.
    - Check with `curl --resolve` and headless Chromium using `--host-resolver-rules=MAP fresh3.test 127.0.0.1`. If the site is HTTP only, add `--unsafely-treat-insecure-origin-as-secure` for that origin.
  - autonomous: true.
- **21-41.**
  - No shared-site wording.
  - The bundled Chromium, with trace 'on' and video 'on'.
  - The runId comes from LN_E2E_RUN_ID; outputDir is per runId.
  - The SIWE domain is the .test host.
  - Add the R-D must_haves.
  - Precondition: the fixture module is not enabled on fresh3-e2e.
- **21-42.**
  - One test per flow (set up, fund, balances).
  - **Link (b):** the real pre-existing Safe, fork mode only, skipped with a reason otherwise. Ethereum Sepolia uses 0x3E852dEF104033D32EB20f45e0A82B76a37BF142 (Run 1b's Safe, v1.3.0) per the ruling. Base Sepolia keeps 21-RESEARCH's 0x821abd6a…. This differs from the plan's current 0x7350…; FLAG IT.
  - **Link (a)**, a Safe made on the local chain outside the app, is the no-key link proof.
  - Remove the shared-site machinery: the non-E2E snapshot comparison, the fresh3.ddev.site refresh and the non-E2E-groups guard. Update T-21-111, T-21-112 and T-21-126.
  - mintTestUsdc: the mock's mint in local mode, masterMinter in fork mode.
  - Index each flow's evidence in e2e-evidence/INDEX.md.
  - depends_on unchanged: [41, 12, 13, 15, 17, 22].
- **21-43.**
  - Separate tests for propose, approve (organizer), approve (approver), send and reload-while-waiting.
  - run.sh: the runId, the lock, both chain ids, then the evidence copied to e2e-evidence/<runId>/ with INDEX rows (network | flow | spec › test | trace .zip | video .webm | result).
  - depends_on unchanged.
- **21-44.**
  - depends_on [43, 27, 32], wave 24.
  - fresh3-e2e, after `build.sh --reinstall` on the current code.
  - The Run 2 split maps each step to the recorded evidence (INDEX) and the Synpress recording (e2e-evidence/SYNPRESS.md, or "in progress in 21-45"). No F1 to F6.
  - The A3 line becomes "- A3 on the local chains: ".
  - It points 30 at "### Run 2 recorded (21-30)".
- **21-45 (R-D).**
  - Remove the checkpoint and record the PASSED check verbatim. Exact pins, `--before` 14 days, `--ignore-scripts`.
  - **T1 tracer (Task A), the local recording:**
    - The anvil mnemonic sits in a separate wallet-setup/anvil-local.setup.ts. Exempt that exact phrase from the 12-word grep, and never assign it to SYNPRESS_SEED_PHRASE.
    - Guards: the target is .test or loopback, and the chain passes assertSuiteFork.
    - Use chain id **84532**, because MetaMask has a built-in Sepolia (11155111) that could route to Infura.
    - Chromium uses `--host-resolver-rules` to block every host except loopback, the .test host and the site CDN, so a mechanism enforces "no Sepolia signing".
    - xvfb-run if the desktop has it, else Chromium's new headless mode. If neither works without sudo, stop and report.
    - Two MetaMask accounts, dev 0 and dev 1.
    - Video of SIWE, deploy, propose, approve ×2 and send. Index: e2e-evidence/SYNPRESS.md.
  - T2: the live-Sepolia spec as written, never run locally. Its list and refusal checks run on the desktop.
  - Add the R-D must_haves. autonomous: true.
- **21-46.**
  - Stays autonomous: false.
  - The T-21-SC row: the packages were checked by the orchestrator (see 45).
  - The second verify runs on the desktop.
  - Note that it doesn't block the close.
- **21-28 (R-F).**
  - A separate desktop project, **fresh3-p21-a11y**, built by build.sh with LN_DESK_PROJECT: a clean site:install, en localnodes_web3, the D-18 guard check, then en of the fixture module. Remove the installDefaultConfig/pmu/D-19 dance.
  - **Why not fresh3-e2e:** 44, 30 and 45 share fresh3-e2e under the lock. Leaving the fixture module on there through 28 and 29 would break 45's recording and make 30 wait. fresh3-p21 stays a pure PHPUnit runner (21-31 runs its suites there).
  - Run with LN_BASE_URL=http://fresh3-p21-a11y.ddev.site:33000 and LN_BROWSER_CHANNEL=chromium.
  - Keep the order 44 → 28 → 29.
- **21-29 (R-H).**
  - autonomous: true.
  - T1 tracer: tests/a11y/treasury-walkthrough.spec.ts (trace and video) for T1 member filled, plus axe and keyboard checks, indexed in e2e-evidence/WALKTHROUGH.md.
  - T2: every walkthrough screen and state, plus treasury-keyboard.spec.ts (tab order, visible focus never under the chat toggle, focus after refresh, link and a failed submit, modal trap and return, Escape and Enter). Results go in 21-A11Y-MANUAL.md.
  - T3: fixes and answers, the last axe rerun, then fixture teardown.
  - **Human-only list (non-blocking, batched with Tom's 22-30):**
    1. a real screen-reader listen-through;
    2. an unaided read of a balance and its "Updated…" time by someone who didn't build the screens (DES-03);
    3. Tom's judgement on the new copy (Replaced, the D-26 note, the five read-failure sentences).
  - **FLAG:** ROADMAP SC7 literally requires a manual screen-reader pass and an unaided tester, so phase verification will show SC7 partly open until that sitting.
  - **Tom's access:** an SSH tunnel, `ssh -N -L 33000:127.0.0.1:33000 desktop-dev`, then open http://<project>.ddev.site:33000 on the Mac (*.ddev.site resolves to 127.0.0.1, so no hosts file or sudo is needed).
- **21-30 (R-E).**
  - autonomous: true. The optional human step is an auto task that writes Tom's optional-run instructions and sends them to the orchestrator without waiting.
  - **T1:**
    - sync.sh code, then build.sh --reinstall on fresh3-e2e;
    - check that the fixture module is off;
    - run.sh all with recordings;
    - re-probe the public RPCs;
    - "### Run 2 recorded (21-30)" begins "Rerun on the final code: <date>, passed", with R-rows (network | flow | trace | video | result) for 10 flows × 2 chain ids.
    - No Mac dev-site step.
  - **T3 gates:**
    - at least 20 R-rows, each with e2e-evidence/….zip and .webm paths and no TBD, region-scoped;
    - the Comparison table;
    - "- A3: " proven on 84532.
  - **Walkthrough items:**
    - the wizard step: optional, for Tom;
    - **the cancelled-nonce filler, PROPOSED:** an organizer sends it from their own wallet (D-03), as a 0 ETH self-transfer at that nonce, made in Safe{Wallet} with the nonce set by hand. The in-app sponsored no-op goes to the sponsored-gas phase (GAS-01/UX-01). The orchestrator may overrule this.
    - deploying from an account whose linked wallet is an approver: proven by the e2e organizer (dev 0 is an approver).
  - depends_on [28, 29, 44, 45]. Adding 45 is the planner's own addition; FLAG IT.
- **21-31.** Remove 21-46 from depends_on (R-D). Line 77's PHPUnit runs on desktop fresh3-p21.

## Proposed depends_on and waves

| Plan | depends_on | wave |
|---|---|---|
| 39 | [07] | 6 |
| 40 | [39] | 7 |
| 41 | [39, 40] | 8 |
| 42 | unchanged | 20 |
| 43 | unchanged | 21 |
| 45 | [43] | 22 |
| 46 | [45] | 23 |
| 44 | [43, 27, 32] | 24 |
| 28 | + 44 | 25 |
| 29 | [28] | 26 |
| 30 | [28, 29, 44, 45] | 27 |
| 31 | [29, 30, 03, 32] | 28 |

- No same-wave file overlap (checked 36/42, 26/43, 27/45, 32/46).
- ROADMAP's "46 plans in 27 waves" would become 28 waves. Ask the orchestrator before changing that line.
- The plan-list titles for 39, 40, 44, 45, 28, 29 and 30 need updating. The count stays 46.

## 21-VALIDATION.md, still to do
- **§ Execution constraints:**
  - rewrite it for two desktop lanes; remove the 8 GB cap, the docker slot check and the shared-site D-19 section;
  - add the load rule;
  - add the fresh3-e2e run lock;
  - list the projects: fresh3-p21 for PHPUnit, fresh3-e2e for the e2e lane, fresh3-p21-a11y for 28 and 29;
  - add the new wave table.
- **Outside that section:** fix the map rows for 21-28 to 21-30 and the Manual-Only table.

## Flags for the orchestrator, from the draft
1. The 42 link-case Safe address differs from the plan (0x3E85… per the ruling, versus the plan's 0x7350…).
2. 30 now depends on 45.
3. SC7 stays partly open until Tom's sitting.
4. The cancelled-nonce filler proposal (an organizer's manual Safe{Wallet} tx; the sponsored no-op later).
5. The extra Safe contracts deployed in local mode (multi_send and the rest).
6. The ROADMAP wave count, 27 → 28.
