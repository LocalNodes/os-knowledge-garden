# Phase 21: Real Safe Reads & Balances - Context

**Gathered:** 2026-11-05 (from the orchestrator's answers during `/gsd-plan-phase 21`; no discuss-phase was run)
**Status:** Ready for planning

<domain>
## Phase Boundary

A Group's treasury page shows the truth from the chain: the real Safe a steward linked, its on-chain owners and threshold, and its ETH and ERC-20 balances, each with "Updated…" and a refresh. One server-side JSON-RPC read path (`EthRpcClient`, Guzzle + `brick/math`) does every read. An RPC failure shows an explicit error, never a zero. Every chain id, RPC URL, contract address and explorer link comes from a per-community network registry, and the same code reads a Safe on Ethereum Sepolia and on Base Sepolia. The mock data paths are deleted, and CI gates keep mocks and literal chain ids/addresses from coming back.

Phase 21's new work is **reads**. The existing, working client-side Safe flows (create/deploy, propose, sign, execute through protocol-kit and the user's wallet) are kept unchanged and stay green as a regression check (D-01, D-01a).

Requirements: CHAIN-01, CHAIN-02, CHAIN-03, CHAIN-04. Success criteria are in `.planning/workstreams/v4/ROADMAP.md` § Phase 21.

</domain>

<decisions>
## Implementation Decisions

All decisions below were made by the **orchestrator** on 2026-11-05 unless marked otherwise. None of them is Tom's own call unless it says "Tom".

### Scope: real server-side reads; working client flows kept
- **D-01 (corrected by the orchestrator 2026-11-05, replacing the first version):** The Safe create/deploy and propose/sign/execute flows **work end to end** (Tom has created Safes and signed transactions with them; the orchestrator confirmed in code that `js/safe-deployment.js`, `js/safe-sdk-manager.js` and `js/transaction-manager.js` use Safe protocol-kit with the user's own wallet: `Safe.init`, `signTransaction`, `executeTransaction`). **Keep those flows. Don't remove or disable them.** "The fake data paths are gone" means only the **server-side mocks**: `SafeBlockchainService`'s `mock_mode` (default TRUE), `random_bytes` addresses and transaction hashes, and `crc32` statuses and block numbers (and the matching mock paths in `SafeApiService` and the settings form). Replace them with real reads through `EthRpcClient`, and default `mock_mode` off or remove it. — **Reversibility:** costly (server-side mock code deleted from the drupal.org modules)
- **D-01a:** Before planning, map exactly which server paths (routes, controllers, services, form handlers) the working JS flow calls. That happy path (create/deploy a Safe, propose, sign, execute) stays green as a regression check throughout the phase.
- **D-01b (Tom, via the orchestrator 2026-11-05):** The kept create and propose/sign/execute flows were built at hackathon pace and need **UX polish for non-crypto members**. That polish is in Phase 21's scope, held to the DES-01 design bar (22-UI-SPEC Parts 3 to 6: copy rules, state patterns, accessibility bar) and shown to Tom in the visual preview before it's built.
  - Concrete case: `SafeAccountCreateForm` exposes `advanced.salt_nonce`, which Tom used to reproduce Safe addresses counterfactually. Lay users don't see it. It's **generated automatically, stored with the Safe** so the address can be reproduced, and at most kept behind an **admin-only** advanced setting.
  - Audit the rest of both flows the same way: raw hex, gas wording, network jargon, error messages, empty and loading states. **Each finding is listed in the plan with its fix.**
- **D-01c (orchestrator 2026-11-05):** Stay with **Drupal behaviors and vanilla JS**. No new front-end framework (Tom mentioned experimenting with Vue; none exists in either module) and no new build step, unless research shows a concrete need. If it does, it's raised as a question to the orchestrator, not decided in the plan.
- **D-02:** A steward can also link an **existing** Safe created in Safe{Wallet}, by address. Linking is a Drupal form; it sends no transaction.
- **D-03:** Gas: the existing deploy/execute flow has the steward's own wallet pay gas. **Phase 21 doesn't change that.** Phase 21 adds no new flow that asks anyone to pay gas: the new parts (link a Safe, read owners, threshold and balances, refresh) are reads. Moving deploy/execute to sponsored gas is deferred to the later sponsored-gas phase (GAS-01, UX-01), not removed.

### Network registry (CHAIN-04)
- **D-04:** The network registry lives in the drupal.org module **`safe_smart_accounts`**, as config. The generic drupal.org modules (`safe_smart_accounts`, `group_treasury`) carry **no LocalNodes coupling**. — **Reversibility:** costly (the registry's home and schema are what every later web3 phase reads)
- **D-05:** `localnodes_platform` (or its `localnodes_web3` submodule) only **supplies default registry entries**, through `config/install` / `config/optional` or its install hook. No `hook_update_N()`, no `drush config:set` in the entrypoint (project CLAUDE.md).
- **D-06:** A fresh install ships **two testnet entries: Ethereum Sepolia and Base Sepolia**, each with native ETH plus a test USDC token (6 decimals). **No mainnet entries.**
- **D-07:** The registry carries every chain id, RPC URL, contract address (Safe, Reality, Hats, EAS, arbitrator, DAOstar, as later phases need them) and explorer link. A CI gate fails on any literal chain id or address outside the registry's config files and `tests/`.

### Test Safes and live checks
- **D-08:** Test Safes are a **`checkpoint:human-action` at execution time**: Tom creates one Safe on each testnet (Ethereum Sepolia and Base Sepolia) in Safe{Wallet}, using free faucet test ETH, and pastes the two addresses. Planning does not block on this.
- **D-09:** Every automated test runs on **canned JSON-RPC responses** and needs no live Safe. The live Safes are for the end-to-end check and the walkthrough only.

### Release flow
- **D-10:** **No drupal.org pushes in Phase 21.** Work happens on local branches in the `repos/safe_smart_accounts` and `repos/group_treasury` clones (Phase 19 D-01/D-02 code-home pattern). Pushing to `1.0.x` or tagging needs Tom's word at that point, as in Phase 19. This overrides Phase 19 D-04's autonomous-push permission for this phase. — **Reversibility:** one-way if a push happens, so it never happens without Tom

### Post-research technical calls (orchestrator, 2026-11-05)
- **D-11:** `brick/math` becomes a runtime dependency in **three** places: fresh3 root `composer.json` `require`, `safe_smart_accounts`' own `composer.json`, **and `LocalNodes/os-knowledge-garden`'s `composer.json`** (the deploy image builds from that repo, not fresh3). Constraint `^0.17 || ^1.0`. Note (checked 2026-11-05): fresh3's `origin` **is** `github.com/LocalNodes/os-knowledge-garden`, and `docker/Dockerfile` copies the root `composer.json`/`composer.lock` and runs `composer install --no-dev`. So the fresh3 root edit (with the lock updated) is the os-knowledge-garden edit. It reaches the image when that change lands on `origin/main`. Local `main` is 278 commits ahead of `origin/main`, and Phase 20 shipped through PR branches cut from `origin/main`, so getting it there is a PR, not a push.
- **D-12:** `safe-configuration-manager.js`'s call to the unrouted `/configuration/create-transaction`: check which screen triggers it during the first happy-path run; remove the call if it's dead, route it only if a kept screen uses it.
- **D-13 (orchestrator overruled the first recommendation):** `SafeApiService` is **not** deleted first. `group_treasury.services.yml` injects `@safe_smart_accounts.api_service` into `TreasuryAccessibilityChecker`, which calls `SafeApiService::getSafeInfo()` (lines 49 and 85). Order, in **one plan**: (a) add a real owners/threshold read service in `safe_smart_accounts` (through `EthRpcClient`); (b) switch `TreasuryAccessibilityChecker` to it, with a test; (c) only then delete `SafeApiService` and the other uncalled mocks. Bump `group_treasury`'s `composer.json` / `.info.yml` constraint on `safe_smart_accounts` so the two release together. Before deleting anything, re-grep **all three repos (`safe_smart_accounts`, `group_treasury`, `siwe_login` read-only) plus `html/modules/custom`** for every service id and class being deleted, and **list the callers in the plan**.
- **D-14:** Mock and literal gates are **PHPUnit guard tests inside each module**, each proven by a planted violation, plus a fresh3 shell gate covering `html/modules/custom`. Accessibility runs for the error and last-known states use a **test-only RPC fixture module** that serves fixed JSON-RPC answers.

### Tom's calls on the preview flags (Tom via the orchestrator, 2026-11-05)
- **D-15 (preview decision 3):** Network names (for example "Ethereum Sepolia") appear **only on organizer setup screens** (T3 link, T4 set up, T7 approval settings) and in organizer-only wallet messages, never on member screens. **Extended (orchestrator, 2026-11-05):** the personal shared-account set-up and approval-settings screens count too, because whoever creates a personal account sets it up and pays with their own wallet, the way an organizer does for a group fund. A member viewing an account they didn't set up never sees a network name, and the member-visible Account details block on T1 shows none. The one-line exception is added to 22-UI-SPEC Part 6 (the "testnet, Sepolia" row).
- **D-16 (preview decision 7):** DelegateCall / "Operation type" and "Gas limit" are **not removed**. They move behind the admin-only "Technical details for administrators" block (`administer safe smart accounts`), hidden from stewards and members by default, like `salt_nonce`. The server forces operation 0 (Call) and the wallet's own gas estimate for anyone without that permission.
- **D-17, preview approved (Tom, 2026-11-05, relayed by the orchestrator):** he said everything on https://claude.ai/artifact/NSDdioB5jG8bquyBECcdZf looked good. All 9 screens and all 17 defaults in 21-UI-SPEC "Decisions for the preview" are approved, with #3 and #7 as in D-15/D-16 and the personal shared-account extension of D-15. Execution may start once the plans pass verification. The standing rules still apply: local branches only, no drupal.org push without Tom's word via the orchestrator, no extra DDEV stack, keep the create/sign/execute happy path green, decisions go to the orchestrator, and Tom's hands-on steps (test Safes, live checks) go to the orchestrator first for batching.

### Calls on the planner's assumptions (orchestrator, 2026-11-05)
- **D-18:** The committed `settings.php` line `$settings['extension_discovery_scan_tests'] = TRUE;` (needed so the D-14 fixture module can be enabled) is **guarded by `getenv('IS_DDEV_PROJECT')`**, because settings.php ships to production.
- **D-19:** The shared fresh3 DDEV site gets new config via `installDefaultConfig` plus a field-storage update, not a reinstall. **Before any module reinstall, the executor tells the orchestrator first.**
- **D-20 (orchestrator overruled the `(>=0.2.0)` info.yml coupling):** that constraint couples nothing. `safe_smart_accounts` has no tags, and its info.yml hard-codes `version: 0.1.0`, so with drupal.org packaging versions (1.0.x-dev, 1.0.0-betaN) `>=0.2.0` always passes. The same bug hit siwe_login (fixed in beta6). Instead:
  - (a) remove the hard-coded `version:` line from both modules' `.info.yml` (packaging sets it);
  - (b) couple at runtime: `group_treasury_requirements()` fails with a clear message when the new safe_smart_accounts read service isn't registered (`\Drupal::hasService(...)`), plus a unit test;
  - (b, refined by the orchestrator 2026-11-05) the hook does **not** parse safe_smart_accounts' services.yml from disk. In the `install` phase, it returns no requirement when safe_smart_accounts isn't installed yet: the info.yml dependency installs it first, and an older version fails the container build loudly. `hasService()` is checked only in the `runtime` and `update` phases, plus `install` when safe_smart_accounts is already enabled. One test per phase;
  - (c) composer stays `^1.0`; 21-31 gains an item to release both together as their first tagged releases (`1.0.0-beta1` each), with group_treasury then requiring `drupal/safe_smart_accounts ^1.0@beta`. Tom's word on those pushes comes through the orchestrator.

### Security fixes from Tom's risk review (orchestrator, 2026-11-05)
Tom asked for accepted risks to be fixed where we can. Phase 21 doesn't edit `.planning/THREAT-MODEL.md` (Phase 19 owns it until 19-12 closes), but each plan names which TM row it closes, so THREAT-MODEL.md can be reconciled afterwards.
- **D-21 (TM-38):** the signer autocomplete (`/safe-accounts/autocomplete/signers`) searches only the group's members for a group fund. For a personal account it searches only within the owner's choice, never all users by default. One test.
- **D-22 (TM-39):** safe_smart_accounts' 500 responses (`signTransaction()`, `executeTransaction()`, `updateDeployment()` and any other JSON route) return fixed strings. The exception detail goes to the log. One test.
- **D-23 (TM-34, TM-35, TM-36, TM-43):** closed by the chain reads, with each plan naming the TM id it closes:
  - **TM-35:** the signer list, threshold and executed status come from the chain. The posted `signer` must be the caller's own linked address.
  - **TM-34:** a stored signature is verified server-side before it's accepted. Preferred route: a read-only `eth_call` to the Safe (`checkNSignatures`/`checkSignatures` over the safeTxHash, or recovering the signer from the safeTxHash), so PHP still never holds a key.
  - **TM-36:** `update-deployment` accepts a Safe address and deployment hash only after receipt verification proves the factory created that address.
  - **TM-43:** the next nonce is `max(chain nonce, local max + 1)` under a lock, so two concurrent proposals can't get the same nonce.

### From Phase 19, routed by the orchestrator (2026-11-05)
- **D-24:** The threat model is now published at `docs/security/THREAT-MODEL.md` (PR #39). Both modules' READMEs on 1.0.x link the old, now-404 path (`safe_smart_accounts/README.md:292`, `group_treasury/README.md:197`). Change both links to `https://github.com/LocalNodes/os-knowledge-garden/blob/main/docs/security/THREAT-MODEL.md`, on the `21-real-reads` branches, so the fix ships in the **first tagged releases** (21-31), not as separate releases. TM-38 and TM-39 are recorded there as accepted with "Revisit: Phase 21", and D-21/D-22 close them. Phase 21 reads `docs/security/THREAT-MODEL.md` as its threat-model reference and still doesn't edit it.

### Seams for Phase 21.1, the treasury-aware assistant (orchestrator, 2026-11-05)
Two small asks. If either costs real time, Phase 21.1 does it instead; tell the orchestrator. **D-25 outcome (orchestrator, 2026-11-05): option A.** It is a plan of its own, 21-36, kept in Phase 21. It adds one read-only interface with no writes and no keys, `snapshot(account, refresh)` and `payments(account, pending|recent, limit)`, plus typed value objects. The status and next-in-line logic (including "Replaced") moves out of `PaymentView` into one plain class that both use. A Kernel test calls it with no request on the stack.
- **D-25:** All chain reads used by the treasury (balances, owners, threshold, pending/recent payments) are exposed through **one read-only service with a plain PHP interface**: no Request, form or render coupling, and typed value objects in and out. An AI tool must be able to call it. A Kernel test calls it with no request on the stack.
- **D-26:** The group propose form (T5) accepts **prefill values from a draft**: recipient, amount and description, keyed by a tempstore draft id (for example `?draft=<id>` resolving to a `PrivateTempStore` entry owned by the current user). It **never takes amounts from the query string**, and loading a draft **never submits anything**. Token is not prefilled in Phase 21: payments are native-currency only (preview decision 6). A draft that names a token shows the native form plus a note. Tests: the draft prefills; another user's draft id is ignored; query-string `amount=` is ignored; nothing is created until the person submits.

### Calls on revision 2 (orchestrator, 2026-11-05)
- **D-27 (refines D-21):** On personal accounts, the signer search finds **members of groups the owner belongs to**, never all users. This keeps the approved T4 help text true. Test: a user who shares no group with the owner can't be found.
- **D-28:** A payment the Safe has moved past (pending, nonce below the chain nonce) gets the neutral badge **"Replaced"** and the body line "The group fund moved past this payment, so it can't be sent. Propose it again if it's still needed." It's added as a 21-UI-SPEC copy delta. It needs no separate Tom sign-off now: it's listed as new copy for Tom's eye in the 21-29 walkthrough.
- **D-29:** In 21-32, both READMEs' Security bullets for TM-34/35/36/38/39/43 are updated together with the D-24 link fix. Each bullet names the commit and the test that closes it.
- **D-30 (orchestrator, 2026-11-06; not Tom's call):** EthRpcClient and AbiDecoder stay Safe-agnostic. They will move into a shared EVM read package that siwe_login (ENS) and the governance modules also use (ROADMAP Phase 31 inputs, edbdb75). Plan 21-38 is inserted before 21-06 as its own task, with its own commits and tests. It is not a replan.
  - The client takes a plain `Rpc\RpcEndpointInterface` (chain ID plus RPC URLs). `SafeNetworkInterface` extends it, the smallest change, and a plain `Rpc\RpcEndpoint` value serves non-Drupal callers.
  - Timeouts and the logger are injected through `safe_smart_accounts.services.yml`, so the client no longer reads config.
  - `Abi\Selectors` (Safe ABIs) moves to `Safe\Selectors`, next to the Safe readers.
  - 21-08's decorator type hint changes to match.

- **D-31 (orchestrator, 2026-11-06; scope from Tom, who agreed to add both, ROADMAP 53e299d):** automated wallet testing before 21-30 Run 2, planned as 21-39 to 21-46.
  - **Hostname B + R2:** `fresh3.test` is an extra FQDN; `fresh3.ddev.site` stays the main name. A settings.php block routes the forks only when both `IS_DDEV_PROJECT` is set and the request host ends in `.test`. A test proves it does nothing in production.
  - **Test keys:** anvil's well-known test keys are used only on the local fork and the `.test` host, and the injected wallet's guard enforces this.
  - **Start script:** host-agnostic, because the forks may later run on the Helsinki box. Loopback is the default.
  - **Nightly Synpress workflow:** stays unpushed until Tom's checkpoint (21-46). The repo is public, so the secrets and the go-out decision are Tom's.
  - **Run 2:** an automated run plus Tom's ~10-minute feel-check (21-30 revised to match).
- **D-32 (orchestrator, 2026-11-06):** no Gnosis registry entry in Phase 21, so D-06 is untouched. The Gnosis fork is used only in the 21-39 self-test.
  - **Open decision for Phase 31:** registry config is per site, so a mainnet entry such as Gnosis (chain 100) would also show on fresh3.ddev.site's organizer screens. Decide how the site reads Gnosis when Phase 31 needs it.

- **D-33 (orchestrator, 2026-11-06):** the registry drives the deploy (option c), found at 21-13's pre-GREEN TM-36 check.
  - **What was found:** the kept JS deployed through protocol-kit's 1.3.0 default factory, while the registry names the 1.4.1 factory, so TM-36 would have refused every kept deploy.
  - **New field:** `safe_network` gains a `safe_version` field (for example "1.4.1"). localnodes_web3's config/install sets "1.4.1" on both entries.
  - **Saving an entry:** a per-version table of canonical addresses validates the entry on save. A factory or singleton that isn't canonical for that version is refused with a clear message, and the deploy refuses too.
  - **21-16's JS:** passes protocol-kit `safeVersion` plus `contractNetworks` (factory, singleton, fallback handler) from the entry. It has a test that the deploy transaction targets the registry factory, and that a version or factory mismatch is refused.
  - **TM-36 scope:** TM-36 checks only NEW deploys. Reading and executing existing Safes of any version stays version-agnostic: Tom's 1.3.0 L2 Safe, and the DAOs that Phase 31 connects.
  - **Interim:** until 21-16 and 21-18 land, a deploy on the dev site verifies as failed. Nobody deploys before then.
  - **Dev site:** its existing entries get `safe_version` through the entity API, logged in 21-LIVE-CHECK.

### Carried forward (already decided, not re-asked)
- Design contract: `22-UI-SPEC.md` (DES-01) binds the treasury screen. Phase 21 adds a **delta** in its own folder (components and copy only; it may not change a token, type size, weight, the copy rules or the accessibility bar). Treasury row in Part 7; read-from-the-chain and Test network patterns in Part 3; Last-updated stamp and Short ID components in Part 4; copy rules in Part 6 ("group fund", "public record", "account", no gas words).
- Visual preview before execution (Tom, 2026-11-04): a Design canvas built from the phase's UI-SPEC delta, reviewed by Tom before `/gsd-execute-phase 21`. It covers the treasury screen, the link-a-Safe form **and** the polished create and propose/sign/execute screens (D-01b).
- Communities are any shared purpose, online guilds and DAOs included, not only places (`.planning/gtm/POSITIONING.md`, PLACE-01). Treasury copy assumes no location.
- Network-agnostic (Tom, 2026-11-04): Sepolia is for testing only; nothing hard-codes a network.
- Signing keys never touch PHP. PHP reads chain state only.
- TDD: failing test first, then the code (Phase 18 harness: PHPUnit 9.6 + vitest).
- Safe signatures stored without server-side verification is an accepted risk to revisit in the Safe phases (Phase 19 D-17). The propose/sign flow stays (D-01). **Superseded by D-23 (2026-11-05):** Phase 21 now closes TM-34 by verifying each signature server-side (plan 21-34).
- Safe package versions are re-checked before planning (roadmap criterion 5: protocol-kit at v8, not v7).

### Claude's Discretion
- Registry shape (a config entity per network, or one settings object with a networks map), its schema, and how a Safe or Group points at its network.
- How owners and threshold are read (direct `eth_call` to the Safe contract is preferred over the per-network Safe Transaction Service, which would add a per-network dependency outside the registry; research confirms).
- Caching of reads, where the "last known" value is stored, and how refresh works.
- How the CI gates are written and where they run (grep gates in the fresh3 CI and/or the module repos' own tests).
- What `localnodes_web3_install()` becomes, since it currently writes literal Pocket RPC URLs into `safe_smart_accounts.settings` and `siwe_login.settings`.
- Who the unaided tester is. Default: Tom, as in Phase 22 (he didn't build the screens), unless he names someone else at the checkpoint.

### Constraints on how the work runs (orchestrator brief, 2026-11-05)
- **Phase 19 is still executing in another pane.** Phase 21 reads 19's plans and summaries but never touches 19's files, worktrees or branches: nothing under `repos/siwe_login`, and no edit to `.planning/THREAT-MODEL.md` until 19-12 closes.
- **8 GB machine:** don't start an extra DDEV stack. No `claude --worktree` (its hook provisions a full Open Social stack). Verification uses the existing fresh3 DDEV or site-less PHPUnit via `repos/run-phpunit.sh`.
- Questions go to the orchestrator pane: technical ones the orchestrator answers; product, spending and legal ones go to Tom.

</decisions>

<canonical_refs>
## Canonical References

### Phase scope
- `.planning/workstreams/v4/ROADMAP.md` § Phase 21 (7 success criteria) and § Notes (network-agnostic rule, Phase 21 research flag)
- `.planning/workstreams/v4/REQUIREMENTS.md` CHAIN-01..04, DES-01..03, UX-01, NET-F1 (deferred launch-network choice)
- `.planning/gtm/POSITIONING.md` (community words)

### Design contract
- `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/22-UI-SPEC.md` Parts 1 to 7 (binding), especially Part 3 "Read from the chain" and "Test network", Part 4 "Last-updated stamp" and "Short ID with copy", Part 6 copy rules, Part 7 "Treasury (21)"
- `.planning/workstreams/v4/phases/22-document-importer-cited-group-answers/a11y/` (axe-core / Playwright harness to reuse)

### Prior phase (depends on)
- `.planning/workstreams/v4/phases/19-siwe-hardening-waap-login-threat-model/19-CONTEXT.md` (code-home and release flow, D-01/D-02/D-17)
- `.planning/THREAT-MODEL.md` (covers safe_smart_accounts and group_treasury; read-only for this phase)

### Research to re-check
- `.planning/research/v3.0/STACK.md` (assumed protocol-kit v7), `ARCHITECTURE.md`, `PITFALLS.md`

### Current code
- `repos/safe_smart_accounts/` (drupal.org clone, branch `1.0.x`, symlinked to `html/modules/contrib/safe_smart_accounts`): `src/Service/SafeApiService.php` and `src/Service/SafeBlockchainService.php` (mock paths), `src/Form/SafeSettingsForm.php` (mock toggles), `config/install/safe_smart_accounts.settings.yml` (current `network` map with literal chain ids and addresses), `js/` and `libraries/safe-sdk/` (client-side deploy and transaction code: working, kept, D-01)
- `repos/group_treasury/` (drupal.org clone, branch `1.0.x`): `src/Service/GroupTreasuryService.php`, `src/Controller/GroupTreasuryController.php`, `src/Form/Treasury*Form.php`, `templates/group-treasury-tab.html.twig`, `modules/social_group_treasury/`
- `html/modules/custom/localnodes_platform/modules/localnodes_web3/localnodes_web3.install` (Pocket RPC defaults written as literals)
- `html/sites/default/settings.php` (web3 env overrides: `ETHEREUM_PROVIDER_URL`, `SIWE_CHAIN_ID`, `SIWE_CHAIN_RPC_URL`)

</canonical_refs>

<code_context>
## Existing Code Insights

### Reusable Assets
- `SafeAccount` content entity and its access handler (kept per the 2026-05-31 hybrid assessment: entities and Group integration are competent).
- `group_treasury`'s Group relation plugin (`GroupSafeAccount`), permission provider and role-assign/remove subscribers.
- `TreasuryReconnectForm` may already be close to "link an existing Safe by address".
- `guzzlehttp/guzzle` 7.10.0 is in `composer.lock`; `brick/math` 0.17.2 appears in the lock too (research confirms whether it's a runtime or dev package).

### Established Patterns
- Owned drupal.org modules are edited in `repos/<module>` git clones (nested repos with their own `.git`), on local branches.
- Install-time config lives in module `config/install` or a `hook_install()`, never in the entrypoint.

### Integration Points
- Group treasury tab (Group local task) is where the treasury screen lives.
- Linked owners are shown by name when an owner address maps to a site account (siwe_login stores the address); otherwise as a short ID.

</code_context>

<specifics>
## Specific Ideas

- Test USDC with 6 decimals on both testnets, read through on-chain `decimals()`, never assumed.
- "Needs 2 of 3 organizers to approve a payment" (22-UI-SPEC Part 7) is how the threshold reads.
- The explorer link names the explorer ("See the public record on ‹explorer name›"), and the explorer comes from the registry.

</specifics>

<deferred>
## Deferred Ideas

- **Launch network (Tom's later call; NET-F1):** which real-money network(s) LocalNodes launches on. No mainnet registry entries ship until Tom decides.
- **Move Safe deploy/execute to sponsored gas** (today the steward's wallet pays): the later sponsored-gas phase (Phase 25 onward, GAS-01, UX-01). Deferred, not removed.
- Pushing the safe_smart_accounts / group_treasury changes to drupal.org `1.0.x` and tagging a release: needs Tom's word.
- Reconciling `.planning/THREAT-MODEL.md` with the removed server-side mock paths: after Phase 19 closes.

</deferred>

---

*Phase: 21-real-safe-reads-balances*
*Context gathered: 2026-11-05*
