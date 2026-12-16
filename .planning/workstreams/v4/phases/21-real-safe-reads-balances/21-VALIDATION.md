---
phase: "21"
slug: "real-safe-reads-balances"
# status lifecycle: draft (seeded by plan-phase) → validated (set by validate-phase §6)
status: draft
nyquist_compliant: false
wave_0_complete: false
created: "2026-11-05"
---

# Phase 21 — Validation Strategy

> Per-phase validation contract for feedback sampling during execution. Seeded from `21-RESEARCH.md` § Validation Architecture.

---

## Test Infrastructure

| Property | Value |
|----------|-------|
| **Framework** | PHPUnit 9.6 (Drupal core-dev ^10.6) + Playwright 1.63 / @axe-core/playwright 4.13 |
| **Config file** | `html/core/phpunit.xml` (falls back to `.dist`), `tests/a11y/playwright.config.ts` |
| **Quick run command** | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit` |
| **Full suite command** | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests && bash scripts/run-phpunit.sh repos/group_treasury/tests && bash scripts/ci/check-web3-gates.sh && npx playwright test -c tests/a11y/playwright.config.ts` |
| **Estimated runtime** | ~120 seconds (PHPUnit), plus the Playwright run against the existing fresh3 DDEV |

---

## Sampling Rate

- **After every task commit:** that task's own test file, via `bash scripts/run-phpunit.sh <file>`
- **After every plan wave:** both module `tests/` directories plus `scripts/ci/check-web3-gates.sh`
- **Before `/gsd-verify-work`:** full suite green, gate planted-violation log saved, axe JSON in the phase folder, manual logs, live check
- **Max feedback latency:** 120 seconds

---

## Per-Task Verification Map

Filled in by the planner (task IDs `21-NN-MM`). Requirement → test mapping it must cover:

| Task ID | Requirement / criterion | Behavior | Test Type | Automated Command | File Exists | Status |
|---------|-------------------------|----------|-----------|-------------------|-------------|--------|
| 21-01-01, 21-01-02 | CHAIN-02 / D-01a | Kept happy-path endpoints' contract pinned on unchanged code (keys, CSRF, POST, access) | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php` | ❌ W0 | ⬜ pending |
| 21-02-02 | D-01a / SC2 / SC3 | Happy path live (create → propose → approve → send), run 1 | manual checkpoint | `21-LIVE-CHECK.md` § Run 1 | n/a | ⬜ pending |
| 21-03-01, 21-03-02 | D-11 | brick/math runtime dependency; lock graft changes nothing else | shell | `ddev composer show --locked --no-dev brick/math`; node LOCK GRAFT check | ❌ W0 | ⬜ pending |
| 21-04-01 | CHAIN-01 / SC1 | JSON-RPC result, remote error (HTTP 200 and 5xx), transport fallback in order, malformed, chain mismatch, refused send methods | unit | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Rpc/EthRpcClientTest.php` | ❌ W0 | ⬜ pending |
| 21-04-02 | CHAIN-01 / SC1 | ABI decode; "0x" → NotAContract; dirty word refused; EIP-55 vectors | unit | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Abi && bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Value/AddressTest.php` | ❌ W0 | ⬜ pending |
| 21-33-01, 21-33-02 | CHAIN-01 / CHAIN-03 / D-11 | TokenAmount (2^256-1, 0.52 ETH, 1,250.5 USDC, dust boundary, parse errors, compare); module composer.json requires brick/math and kornrunner/keccak (moved from 21-04 in revision 2) | unit | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Value/TokenAmountTest.php` | ❌ W0 | ⬜ pending |
| 21-05-01..03, 21-11-02 | CHAIN-04 / SC6 | Registry entity, id ≤ 20, unique chain id, https only, order, settings.php override (A1), allowed values | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/NetworkRegistryTest.php`, `SafeNetworkFormTest.php` | ❌ W0 | ⬜ pending |
| 21-06-01 | CHAIN-02 | SafeReader owners/threshold, NotASafe boundaries; checker on real reads | kernel + unit | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeReaderTest.php` ; `bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Unit/TreasuryAccessibilityCheckerTest.php` | ❌ W0 | ⬜ pending |
| 21-06-02 | CHAIN-02 / D-13 | Mock services and toggles deleted after the caller re-grep | shell + suites | mock grep in 21-06 Task 2; both module suites | ❌ W0 | ⬜ pending |
| 21-32-01 | D-20b (refined) | group_treasury_requirements(): runtime/update (and install with safe_smart_accounts enabled) error when safe_smart_accounts.safe_reader is missing; install returns [] while safe_smart_accounts is still to be installed; no disk reads; one test method per phase | unit | `bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Unit/GroupTreasuryRequirementsTest.php` | ❌ W0 | ⬜ pending |
| 21-32-02 | D-20a / D-20c | No hard-coded versions; group_treasury requires drupal/safe_smart_accounts ^1.0 | shell | node JSON parse + jq checks in 21-32 Task 2 | n/a | ⬜ pending |
| 21-32-03 | D-24 / D-29 | Both READMEs link docs/security/THREAT-MODEL.md (old .planning URL gone); Security bullets for TM-34/35/36/38/39/43 say mitigated and name the closing commit and test | shell | the two README checks in 21-32 Task 3 | n/a | ⬜ pending |
| 21-07-01, 21-07-02 | CHAIN-04 / SC6 / D-05 / D-06 / TM-36 prerequisite | Default testnet entries (proved by parsing the YAMLs and saving them as SafeNetwork entities, since localnodes_web3 can't boot in Kernel), no mainnet, safe_proxy_factory slot filled and checksummed, per-network routing, env overrides | kernel | `bash scripts/run-phpunit.sh html/modules/custom/localnodes_platform/modules/localnodes_web3/tests` | ❌ W0 | ⬜ pending |
| 21-07-02 | D-18 | settings.php sets extension_discovery_scan_tests only under IS_DDEV_PROJECT | shell | D-18 guard check (§ Execution constraints) | n/a | ⬜ pending |
| 21-07-03 | SC4 / SC6 / D-14 | fresh3 gate over html/modules/custom + planted proof | shell | `bash scripts/ci/check-web3-gates.sh` ; `gates/fresh3-gate-proof.txt` | ❌ W0 | ⬜ pending |
| 21-08-01, 21-08-02 | D-14 | RPC fixture module scenarios; fixtureDir() resolved by dirname(__DIR__, 3); receipts NULL in scenario ok | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/RpcFixtureModuleTest.php` | ❌ W0 | ⬜ pending |
| 21-09-01..03 | CHAIN-03 / CHAIN-04 / SC6 | Balances with on-chain decimals, TTL 60 s, last-known storage, chain wins, refresh interval, two networks | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeSnapshotServiceTest.php && bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/TwoNetworkReadTest.php` | ❌ W0 | ⬜ pending |
| 21-10-01..03 | DES-01 components | Banner, Short ID, amount, stamp, alerts, receipt panel, error summary | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeUiRenderTest.php` | ❌ W0 | ⬜ pending |
| 21-11-01..03 | CHAIN-04 | Network admin UI; settings hold RPC timing only | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeNetworkFormTest.php && bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SettingsConfigTest.php` | ❌ W0 | ⬜ pending |
| 21-12-01..03 | CHAIN-01 / CHAIN-02 / CHAIN-03 / SC1 | Fund card: balances, approvers (U16 icon-person, aria-hidden, no emoji), never-zero read states, D-15, lazy builder with the user cache context for "(you)" | kernel | `bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/TreasuryBalancesTest.php && bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/TreasuryReadStateTest.php && bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/TreasuryTabRenderTest.php` | ❌ W0 | ⬜ pending |
| 21-13-01, 21-13-02 | CHAIN-01 / TM-36 / TM-35 | Deploy and execution receipt verification in the kept endpoints; ProxyCreation counts only from the registry's safe_proxy_factory; confirmed execution re-reads owners and threshold from the chain | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/ReceiptVerifierTest.php && bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php` | ❌ W0 | ⬜ pending |
| 21-37-01, 21-37-02 | CHAIN-02 / D-16 / TM-43 | Next nonce = max(chain, local + 1) under the nonce lock held for the request (busy case with a second lock backend; n, n+1); DelegateCall and gas admin-only on save (split from 21-13 in revision 3) | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/NextNonceTest.php && bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/OperationForceTest.php` | ❌ W0 | ⬜ pending |
| 21-34-01..03 | CHAIN-02 / D-23 / TM-34 / TM-35 | Sign endpoint verifies approvals: Safe-computed safeTxHash, signer recovered via the ecrecover precompile (eth_call), caller binding, on-chain owners at sign time; refusals store nothing; encoder layout and selector | kernel + unit | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/HappyPathEndpointsTest.php && bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SignatureVerifierTest.php && bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Abi/AbiEncoderTest.php` | ❌ W0 | ⬜ pending |
| 21-35-01, 21-35-02 | D-22 / TM-39 | Every JSON route returns the fixed 500 body; sentinel in the log, never in the body (seven data sets) | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/JsonErrorBodyTest.php` | ❌ W0 | ⬜ pending |
| 21-14-01 | D-04 | LocalNodes treasury styles attached from localnodes_web3 only | kernel | `bash scripts/run-phpunit.sh html/modules/custom/localnodes_platform/modules/localnodes_web3/tests/src/Kernel/TreasuryStylesTest.php` | ❌ W0 | ⬜ pending |
| 21-15-01, 21-15-02 | CHAIN-03 / SC3 | Refresh + flood + 15 s skip; empty, setup, error, network-not-set-up states | kernel | `bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/TreasuryRefreshTest.php && bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/TreasuryStatesTest.php` | ❌ W0 | ⬜ pending |
| 21-16-01, 21-16-02 | CHAIN-04 / U21-U26 | Registry chain in drupalSettings for pages attaching a dependent library (safe_deployment, transaction_manager), resolved with library.dependency_resolver; JS network checks; wallet error copy | kernel + vitest | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/JsSettingsTest.php` ; `npx vitest run tests/web3/safe-js.test.ts` | ❌ W0 | ⬜ pending |
| 21-17-01..03 | CHAIN-02 / SC2 / D-02 | Link form (7-step validation, identity, lock, no transaction), unlink, titles | kernel | `bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/TreasuryLinkFormTest.php && bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/TreasuryUnlinkTest.php` | ❌ W0 | ⬜ pending |
| 21-18-01, 21-18-02 | D-01b / U1-U7 / D-21 / TM-38 | Personal set-up form, generated salt nonce, registry network; signer search limited to the context's candidates (never all users) | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeAccountCreateFormTest.php && bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SignerAutocompleteScopeTest.php` | ❌ W0 | ⬜ pending |
| 21-19-01, 21-19-02 | D-01b / D-16 | Personal propose form, exact amounts, chain nonce, admin-only technical block, hand-post refused | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeTransactionFormTest.php` | ❌ W0 | ⬜ pending |
| 21-20-01, 21-20-02 | D-01b / U14 / D-28 | Payment page states and actions (PaymentView over Service\PaymentState, which holds the status and next-in-line logic); row() output; next in line = chain nonce (failed and superseded payments never block); superseded → "Replaced" badge and body line; sign 403 → not-an-approver copy | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/PaymentViewTest.php` | ❌ W0 | ⬜ pending |
| 21-36-01, 21-36-02 | D-25 / CHAIN-02 / CHAIN-03 | Read-only TreasuryReaderInterface (snapshot, payments) with typed values, called with no request on the stack; statuses from PaymentState (shared with PaymentView) | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/TreasuryReaderTest.php` | ❌ W0 | ⬜ pending |
| 21-21-01..03 | CHAIN-02 / CHAIN-03 / U42 / D-28 | Group payments list and payment page with mapped status badges (no ucfirst; Replaced rows with the finished ones), role-change nonce | kernel | `bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/TreasuryPaymentsTest.php && bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/MembershipChangeNonceTest.php` | ❌ W0 | ⬜ pending |
| 21-22-01, 21-22-02 | D-01b / D-21 / D-27 / TM-38 | Group set-up form and wizard; signer search returns the group's members only for a group fund (a non-member isn't returned) and the owner's groups' members for a personal account (a user sharing no group isn't found); browser deploy flow proven in 21-30 step (d) | kernel | `bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/TreasuryCreateFormTest.php && bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/GroupSignerCandidatesTest.php` | ❌ W0 | ⬜ pending |
| 21-23-01, 21-23-03 | D-01b / D-16 / D-26 | Group propose form; hand-post refused; prefill only from the owner's PrivateTempStore draft (other user's draft ignored, ?amount= ignored, nothing created until submit, token draft leaves amount empty with a note) | kernel | `bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/TreasuryProposeFormTest.php` | ❌ W0 | ⬜ pending |
| 21-24-01, 21-24-02 | D-01b / D-12 / UI-C 43-44 | Approval settings save, all or none (one nonce read, consecutive nonces, one DB transaction); failed nonce read creates nothing and shows the inline alert; group context for the signer search; admin-only details | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SafeAccountManageFormTest.php` | ❌ W0 | ⬜ pending |
| 21-25-01, 21-25-02 | D-01b / T-21-65 | Shared accounts listing (no RPC), second user gets 403, and titles | kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/SharedAccountsListTest.php` | ❌ W0 | ⬜ pending |
| 21-26-01..03 | SC4 / SC6 / D-14 / D-15 | safe_smart_accounts guards, copy rules (YAML titles under /admin excluded by route path), D-15 render proof, planted proof | unit + kernel | `bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Unit/Guard && bash scripts/run-phpunit.sh repos/safe_smart_accounts/tests/src/Kernel/NetworkNameVisibilityTest.php` ; `gates/ssa-guard-proof.txt` | ❌ W0 | ⬜ pending |
| 21-27-01..03 | SC4 / SC6 / D-14 / D-15 | group_treasury guards, copy rules, D-15 render proof, planted proof | unit + kernel | `bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Unit/Guard && bash scripts/run-phpunit.sh repos/group_treasury/tests/src/Kernel/NetworkNameVisibilityTest.php` ; `gates/gt-guard-proof.txt` | ❌ W0 | ⬜ pending |
| 21-28-01..03 | SC7 | axe zero serious/critical on all 40 T1-T8 states reachable without a signature, on fresh3-p21-a11y (R-F); fixture left enabled with scenario ok and registry restored for 21-29 | e2e | from the site dir after `LN_SITE_PROJECT=fresh3-p21-a11y bash tests/e2e/site/site.sh code`: `LN_BASE_URL=https://fresh3-p21-a11y.ddev.site LN_BROWSER_CHANNEL=chromium LN_A11Y_RESULTS_DIR=<fresh3-work>/.planning/workstreams/v4/phases/21-real-safe-reads-balances/a11y npx --no-install playwright test -c tests/a11y/playwright.config.ts treasury.spec.ts treasury-member.spec.ts` | ❌ W0 | ⬜ pending |
| 21-29-01 | SC7 | Recorded walkthrough tracer: T1 member filled with trace, video, axe and keyboard checks, indexed (R-H) | e2e | same site and env as 21-28: `npx --no-install playwright test -c tests/a11y/playwright.config.ts treasury-walkthrough.spec.ts -g "T1 member filled" --output <fresh3-work>/.planning/workstreams/v4/phases/21-real-safe-reads-balances/e2e-evidence/runs/<runId>/walkthrough` | ❌ W0 | ⬜ pending |
| 21-29-02 | SC7 | Every T1-T8 state recorded with axe; scripted keyboard checks (tab order, visible focus clear of the chat toggle, focus after refresh, link and failed submit, modal trap and return, Escape and Enter) | e2e | `treasury-walkthrough.spec.ts treasury-keyboard.spec.ts` as above; `21-A11Y-MANUAL.md` ≥ 15 state rows; `e2e-evidence/WALKTHROUGH.md` | ❌ W0 | ⬜ pending |
| 21-29-03 | SC7 / D-28 / D-14 | Findings fixed or answered; last axe rerun recorded with the fixture in place; human-only list named in `21-WALKTHROUGH.md` (screen reader, unaided read, new copy), not blocking; fixture stays on for Tom's sitting | shell | `a11y/README.md` "Rerun after fixes" line; `21-WALKTHROUGH.md` greps; fixture enabled with scenario ok | n/a | ⬜ pending |
| 21-30-01 | D-01a / SC2 / SC3 / SC6 | Run 2 recorded on the final code: `build.sh --reinstall` on fresh3-e2e, `run.sh all`, R-rows (≥ 20, both chain ids) with trace and video paths; public RPCs re-probed | e2e + shell | `bash tests/e2e/run.sh all`; the region check in 21-30 Task 1 on `21-LIVE-CHECK.md` § Run 2 recorded (21-30) | ❌ W0 | ⬜ pending |
| 21-30-02 | D-01a / D-03 | Walkthrough items resolved (wizard step optional; cancelled-nonce filler named: organizer, Safe{Wallet}, Phase 25 relayer later; deploy-from-approver proven); Tom's one optional live run written and not waited for (R-E) | shell | the region checks in 21-30 Task 2 | n/a | ⬜ pending |
| 21-30-03 | D-01 / D-01a / A3 | Run 2 compared with Run 1; '- A3: ' line (proven on 84532); regressions routed | shell | the checks in 21-30 Task 3 | n/a | ⬜ pending |
| 21-31-01 | D-23 / D-24 | "Threat-model rows closed" table (TM-34, 35, 36, 38, 39, 43 → plans) pointing at docs/security/THREAT-MODEL.md; README fix ships in the first tagged releases | shell | grep loop in 21-31 Task 1 | n/a | ⬜ pending |
| 21-31-02 | D-10 / D-11 / D-20c | Push / tag (1.0.0-beta1 each) / constraint bump / PR decision by Tom, via the orchestrator | decision checkpoint | `21-RELEASE.md` § Decision | n/a | ⬜ pending |

*Status: ⬜ pending · ✅ green · ❌ red · ⚠️ flaky*

---

## Wave 0 Requirements

- [ ] `repos/safe_smart_accounts/tests/` and `repos/group_treasury/tests/` (neither exists yet)
- [ ] `tests/fixtures/rpc/*.json` canned responses (captured live in research)
- [ ] `tests/a11y/helpers/axe.ts`: configurable results directory (hard-coded to the Phase 22 folder today)
- [ ] `tests/a11y` seed for a linked Safe with a stored snapshot
- [ ] `scripts/ci/check-web3-gates.sh` + `.github/workflows/web3-gates.yml`

---

## Execution Constraints

Reworked at the 2026-11-06 cutover for two desktop lanes (rulings R-A to R-H in 21-REPLAN-DESIGN.md). Earlier revisions' 8 GB machine, shared-site, "no new DDEV project", "one fork" and two-PHPUnit-container caps are lifted (R-A). Every plan that runs PHPUnit, DDEV, drush, docker, anvil or Playwright points here.

### Where everything runs (R-A)

- **Host:** all agent work runs on desktop-dev. No Docker or DDEV on the laptop.
- **Working repo:** /home/dev/Code/localnodes/fresh3-work. Every commit happens there, pathspec-only (`git commit --only <paths>`; never -A, `.` or stash; never push). Two lanes commit in it, so an `index.lock` collision is a retry, not a failure.
- **DDEV projects:**

| Project | Use | Owner |
|---------|-----|-------|
| fresh3-p21 | PHPUnit runner: the 21-24 pattern (sync the clone in, then `scripts/run-phpunit.sh` with DDEV_NETWORK=ddev-fresh3-p21_default and DDEV_WEBSERVER_IMAGE=ddev/ddev-webserver:v1.25.4-fresh3-p21-built). Never reinstalled | main lane |
| fresh3-e2e | The e2e lane's full site (21-40): fresh3.test, the local anvil chains, reinstalled by `tests/e2e/site/build.sh --reinstall` | e2e lane; 21-44 and 21-30 use it under its run lock |
| fresh3-p21-a11y | 21-28 and 21-29's site, with the test-only fixture module; left standing for Tom's batched sitting | main lane |

- **Remotes:** on desktop-dev every `origin` is the local hub (/home/dev/hub/fresh3.git, /home/dev/hub/<module>.git), not GitHub or drupal.org, and its main is local main. Plans that check or publish (21-31, 21-46) name https://github.com/LocalNodes/os-knowledge-garden.git and https://git.drupalcode.org/project/<module>.git (push: git@git.drupal.org:project/<module>.git) explicitly, fetch read-only into explicit refs (refs/remotes/github/main, refs/remotes/drupal/1.0.x), and add no remote.
- **Never touch** fresh3-desk, fresh3-a11y or siwe-beta9. `tests/e2e/site/site.sh` and `build.sh` refuse every project but fresh3-e2e and fresh3-p21-a11y.
- **Committed code only on a site:** each lane site is a detached `git worktree` of fresh3-work, and each module clone in it a detached worktree of the matching fresh3-work clone. `site.sh code` moves them to the current HEADs and records the four SHAs. Uncommitted edits never reach a site. `ddev` and `drush` for a site run through `site.sh exec` (or from the site dir).
- **Disk:** about 42 GB free on a 97% full disk (2026-11-06). Run `df` before any project build. build.sh refuses under 15 GB free; run.sh under 10 GB.
- **Load rule (R-G):** if the agent host's 1-minute load stays above 12, pause the e2e lane and tell the orchestrator. R-G names the laptop; after the cutover read it as desktop-dev's load.
- **Node packages:** fresh3-work has none installed (node_modules holds only a vitest cache). Whether `npm ci` runs there is an open question to the orchestrator (3c6cf86). Plans that need Playwright (21-28 to 21-30, 21-41 to 21-45) stop at a precondition until `node -p "require('@playwright/test/package.json').version"` prints 1.63.0. Executors never fetch with npx (`npx --no-install` or explicit binaries only). 21-45 installs only its approved, pinned packages into tests/e2e-live, with scripts off.

### Lane order (R-G)

- **e2e lane** (its own executor): 21-39 → 21-40 → 21-41 → 21-42 → 21-43 → 21-45 (Task A first). 21-46 stays Tom-gated and doesn't block the phase close (R-D).
- **Main lane** (21-24 done): 21-25 → 21-36 → 21-26 → 21-27 → 21-32 → 21-44 → 21-28 → 21-29 → 21-30 → 21-31.
- **Run lock:** 21-44 and 21-30 (main lane) use fresh3-e2e too. build.sh, run.sh and 21-45's recording all take `flock` on tests/e2e/.state/fresh3-e2e.lock in fresh3-work, so builds, suite runs and the recording never overlap.
- `.planning/config.json` has `parallelization: true`. The waves below are the dependency order; the lanes are how the work is staffed.

### Lane rules (R-D)

- Anvil's well-known keys and mnemonic only, against the local anvil chains on the .test host.
- No Sepolia signing from any session.
- Product bugs found by the e2e lane are reported to the orchestrator, never fixed in the lane.

### One writer per module clone

Two plans never commit into the same clone (`repos/safe_smart_accounts` or `repos/group_treasury`, both on branch `21-real-reads`) at the same time, because they share one git index. Every plan that commits in a clone depends, directly or through its chain, on the previous plan that commits there. The e2e lane never commits in a clone.
- safe_smart_accounts order: 21-01 → 21-33 → 21-04 → 21-05 → 21-38 → 21-08 → 21-06 → 21-09 → 21-10 → 21-11 → 21-13 → 21-37 → 21-34 → 21-35 → 21-16 → 21-18 → 21-19 → 21-20 → 21-24 → 21-25 → 21-36 → 21-26 → 21-32, then a11y fixes in 21-28 → 21-29
- group_treasury order: 21-06 → 21-12 → 21-15 → 21-17 → 21-21 → 21-22 → 21-23 → 21-27 → 21-32, then a11y fixes in 21-28 → 21-29, then 21-31

### Waves (from each plan's frontmatter; 46 plans, 28 waves)

| Wave | Plans | Lane / site | Status (2026-11-06) |
|------|-------|-------------|---------------------|
| 1 | 21-01, 21-02, 21-03 | main | done |
| 2 | 21-33 | main | done |
| 3 | 21-04 | main | done |
| 4 | 21-05, 21-38 | main | done |
| 5 | 21-06, 21-07 | main | done |
| 6 | 21-08 (main), 21-39 (e2e) | 21-39: local chains | 21-08 done |
| 7 | 21-09 (main), 21-40 (e2e) | 21-40: builds fresh3-e2e | 21-09 done |
| 8 | 21-10 (main), 21-41 (e2e) | fresh3-e2e | 21-10 done |
| 9 | 21-11, 21-12, 21-14 | main | done |
| 10 | 21-13 | main | done |
| 11 | 21-15, 21-37 | main | done |
| 12 | 21-34 | main | done |
| 13 | 21-35 | main | done |
| 14 | 21-16 | main | done |
| 15 | 21-17, 21-18 | main | done |
| 16 | 21-19 | main | done |
| 17 | 21-20 | main | done |
| 18 | 21-21, 21-24 | main | done |
| 19 | 21-22 (main), 21-25 (main) | fresh3-p21 | 21-22 done |
| 20 | 21-23, 21-36 (main), 21-42 (e2e) | fresh3-p21; fresh3-e2e | 21-23 done |
| 21 | 21-26 (main), 21-43 (e2e) | fresh3-p21; fresh3-e2e | |
| 22 | 21-27 (main), 21-45 (e2e) | fresh3-p21; fresh3-e2e under the lock | |
| 23 | 21-32 (main), 21-46 (e2e, Tom-gated) | fresh3-p21; CI files only | |
| 24 | 21-44 | main, fresh3-e2e under the lock | |
| 25 | 21-28 | main, fresh3-p21-a11y | |
| 26 | 21-29 | main, fresh3-p21-a11y | |
| 27 | 21-30 | main, fresh3-e2e under the lock | |
| 28 | 21-31 | main; decision checkpoint (Tom) | |

No two plans in one wave share a file (checked: 21-36/21-42, 21-26/21-43, 21-27/21-45, 21-32/21-46).

### Ordering notes

- 21-28 depends on 21-44, so the first recorded run happens on the code after the guard plans and before the a11y fixes.
- 21-30 depends on 21-28 and 21-29 because they can still change module code and 21-30 is the run on the final code; on 21-44 for the split; and on 21-45 for the MetaMask recording the split cites. It no longer waits for a fixture teardown: fresh3-e2e never has the fixture module.
- 21-31 no longer depends on 21-46 (R-D).
- PHPUnit 9 runs only the first path it's given (vendor/phpunit/phpunit/src/TextUI/Command.php:288-289), so every command here and in the plans calls `scripts/run-phpunit.sh` once per path, joined with `&&`, or passes one directory.

### D-18 guard check (settings.php ships to production)

Run from the fresh3-work root on desktop-dev. It exits 0 only when settings.php, evaluated without `IS_DDEV_PROJECT`, leaves `extension_discovery_scan_tests` unset, and evaluated with `IS_DDEV_PROJECT=true`, sets it to TRUE:

`R=$(git rev-parse --show-toplevel) && I="${DDEV_WEBSERVER_IMAGE:-ddev/ddev-webserver:v1.25.4-fresh3-p21-built}" && docker run --rm -v "$R:/var/www/html" -w /var/www/html --entrypoint "" "$I" env -u IS_DDEV_PROJECT php8.3 -r '$app_root="html"; $site_path="sites/default"; $settings=[]; $config=[]; $databases=[]; include "html/sites/default/settings.php"; exit(array_key_exists("extension_discovery_scan_tests", $settings) ? 1 : 0);' && docker run --rm -e IS_DDEV_PROJECT=true -v "$R:/var/www/html" -w /var/www/html --entrypoint "" "$I" php8.3 -r '$app_root="html"; $site_path="sites/default"; $settings=[]; $config=[]; $databases=[]; include "html/sites/default/settings.php"; exit(($settings["extension_discovery_scan_tests"] ?? NULL) === TRUE ? 0 : 1);'`

Planning-time proof (on the Mac, 2026-11-05): exit 1 at HEAD (setting absent), exit 0 with the guarded one-line form, exit 1 with an unguarded line. On desktop-dev (DDEV v1.25.4) the default image is fresh3-p21's -built image, which has PHP 8.3.33 (checked 2026-11-06). Used by 21-07 Task 2 (adds the line), 21-08 (production half, an invariant), 21-40 Task 1 and 21-28 Task 1 (before the fixture module is enabled).

### Sites and D-19

D-19 (tell the orchestrator before any module reinstall on the shared dev site) was about the shared Mac site, which agents no longer use. The lane sites are owned by their lanes and reinstalled by build.sh (R-A, R-F). fresh3-p21 is never reinstalled. The test-only fixture module (D-14) is enabled only on fresh3-p21-a11y (21-28), stays on with scenario ok through 21-29 and Tom's batched sitting, and is never enabled on fresh3-e2e. 21-28's no-networks block deletes and restores the two registry entries on fresh3-p21-a11y with their original UUIDs; that's config data, not a module reinstall.

### Standing rule

No plan runs a GSD `state.*` verb or hand-edits STATE.md; the orchestrator reconciles it. (`ddev drush state:set` / `state:delete` in 21-08, 21-28 and 21-29 is Drupal's State API on the dev site, not a GSD verb.)

---

## Manual-Only Verifications

| Behavior | Requirement | Why Manual | Test Instructions |
|----------|-------------|------------|-------------------|
| Real screen-reader listen-through of each screen | SC7 / DES-02 | Needs a person with assistive tech. The recorded walkthrough and scripted keyboard checks (21-29) are the gate (R-H) | Tom's batched sitting with 22-30, not blocking; SC7 stays partly open until then (ruling 3). Log in `21-A11Y-MANUAL.md`'s screen-reader column; reach the site per `21-WALKTHROUGH.md` |
| Unaided tester reads a balance and its "Updated" time | SC7 / DES-03 | Needs a person who didn't build it | Same sitting; `21-WALKTHROUGH.md` § Unaided |
| Tom's judgement on the new copy ("Replaced", the D-26 note, the five read-failure sentences) | D-28 / D-26 | A copy judgement | Same sitting; `21-WALKTHROUGH.md` § New copy for Tom's eye |
| Tom's optional live run with his own wallet on live Ethereum Sepolia | SC2 / SC3 / D-01a (extra) | Real wallet and real gas. The recordings (21-42 to 21-45, rerun by 21-30) are the proof; this run is optional (R-E) | `21-LIVE-CHECK.md` § Tom's optional run (21-30); not blocking |

---

## Validation Sign-Off

- [ ] All tasks have `<automated>` verify or Wave 0 dependencies
- [ ] Sampling continuity: no 3 consecutive tasks without automated verify
- [ ] Wave 0 covers all MISSING references
- [ ] No watch-mode flags
- [ ] Feedback latency < 120s
- [ ] `nyquist_compliant: true` set in frontmatter

**Approval:** pending
