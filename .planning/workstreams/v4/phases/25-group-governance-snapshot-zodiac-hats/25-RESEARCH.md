# Phase 25: Group Governance (Snapshot + Zodiac + Hats) - Research

**Researched:** 2026-11-06
**Domain:** Snapshot testnet hub, Zodiac Reality module on Reality.eth, Hats Protocol, ENSv2 on Sepolia, a self-hosted gas sponsor relayer, generic Drupal contrib modules
**Confidence:** HIGH for protocol facts and addresses (source read at pinned commits, live chain and hub reads). MEDIUM for the relayer design and plan size (design, not yet built).

---

## Q1 VERDICT (D-08 hard gate): YES

**Question:** Does `testnet.hub.snapshot.org` accept a Gnosis Safe EIP-1271 signature for space settings when the Safe and the space's ENS name are both on Sepolia?

**Answer: YES.** The source code routes the check to Sepolia, and the hub has already accepted settings signed by Sepolia-only Safe 1.4.1 accounts. Two gaps remain. Neither changes the verdict. Wave 0 of the plan closes both with one live smoke run before anything is built on it.

Evidence chain:

1. **The running sequencer is pinnable.** `GET https://testnet.seq.snapshot.org/` returns `{"name":"sequencer","SNAPSHOT_ENV":"testnet","version":"0.1.3#66f070d",...}`. The sequencer now lives in `snapshot-labs/sx-monorepo/apps/sequencer`, and `66f070d6f7` is that repo's HEAD (2026-11-06T20:44Z). All code quotes below are from that commit. [VERIFIED: live endpoint + gh api]
2. **Settings are verified on `DEFAULT_NETWORK`, not on the space's network.** `apps/sequencer/src/ingestor.ts@66f070d6f7`:
   - line 23: `defaultNetwork: process.env.DEFAULT_NETWORK ?? '1'`
   - line 60: `network = networkMetadata.defaultNetwork;`
   - lines 109-123: for every type **except** `'settings', 'alias', 'revoke-alias', 'profile', 'delete-space'`, it runs `const space = await getSpace(...)` and `network = space.network;`
   - lines 131-139: `const isValidSig = await verify(body.address, body.sig, body.data, network);`
   - `src/helpers/provider.ts` lines 24-31: `verify()` is `snapshot.utils.verify(address, sig, data, network, PROVIDER_OPTIONS)`.
   So a `settings` message is checked on `DEFAULT_NETWORK`. Proposals and votes are checked on the space's own `network`. [VERIFIED: sx-monorepo@66f070d6f7]
3. **The controller is also resolved on `DEFAULT_NETWORK`.** `src/writer/settings.ts` line 44: `const controller = await getSpaceController(msg.space, SNAPSHOT_ENV);`; line 73: `if (!isAdmin && !isController) return Promise.reject('not allowed');`; line 75-76: only the controller may change admins. `src/helpers/utils.ts` lines 358-370: for any TLD other than `shib`/`sonic`, `networkId = ... ?? DEFAULT_NETWORK`. [VERIFIED: sx-monorepo@66f070d6f7]
4. **The EIP-1271 path.** `snapshot.js/src/verify/evm.ts@6ebeb614`: it tries `verifyTypedData` (ecrecover) first; on a mismatch it calls `isValidSignature(bytes32 _hash, bytes _signature)` on `getProvider(network)` and expects `0x1626ba7e`, then falls back to the old `isValidSignature(bytes,bytes)` → `0x20c13b0b`. Safe 1.4.1 `CompatibilityFallbackHandler.sol` (tag v1.4.1, `bf943f80`) line 80: the `bytes32` overload returns `UPDATED_MAGIC_VALUE` (`0x1626ba7e`, line 19). Match. [VERIFIED: source]
5. **Observed: the testnet hub's `DEFAULT_NETWORK` is Sepolia (11155111).** `bloom-ballot-182c.eth` was created on the testnet hub on 2026-11-06. Its first message is `type: settings` from `0x042abe4EE65cBC71Bd11297DCea2d69e1650a596`. The name has no owner on mainnet (ENS registry `owner()` = `0x0`). On Sepolia, the ENSv2 UniversalHelper `findExactOwner` returns `0x042abe4E…a596`. The controller check can only have passed on Sepolia. This is inferred from behaviour; the env value itself isn't published. [VERIFIED: hub GraphQL + Sepolia and mainnet eth_call, 2026-11-06]
6. **Observed: the hub accepted Safe EIP-1271 settings signatures on Sepolia.** Of 805 distinct addresses that signed 5,311 `settings` messages on the testnet hub, three are Safe proxies:

   | Space | Safe | Settings accepted | Sepolia code | Mainnet code |
   |---|---|---|---|---|
   | `kleros-zodiac.eth` | `0x75c522FA585e669123bF5115BEE8eA637628D94C` | 2025-03-11 (×2) | Safe 1.4.1, 3 owners, threshold 1 | none (`0x`) |
   | `defdef.eth` | `0x81e7f9CEFD42cdb4E8a1ff937659463714d2A4f9` | 2024-10-30 (×3) | Safe 1.4.1, 1 owner, threshold 1 | none |
   | `ubucks-test.eth` | `0xf2fCE576D739e791CdF96Cae7982516D13Ebf32a` | 2024-10-29 (×3) | Safe 1.4.1, 1 owner, threshold 1 | none |

   All three have singleton (slot 0) `0x29fcB43b46531BcA003ddC8FCB67FFE91900C762` (SafeL2 1.4.1) and fallback handler slot `0xfd0732Dc9E303f09fCEf3a7388Ad10A83459Ec99` (CompatibilityFallbackHandler 1.4.1). Each signature is 65 bytes (one owner's ECDSA signature over the Safe-wrapped hash). These addresses have no code on mainnet, so `isValidSignature` can only have returned the magic value on a Sepolia RPC. `defdef.eth` and `ubucks-test.eth` have `admins: []`, so the Safe was the controller, not an admin. [VERIFIED: hub GraphQL `messages`, Sepolia + mainnet `eth_getCode`/`getStorageAt`, 2026-11-06]
7. **No pending-signature path.** The sequencer has no "wait for the Safe to approve on-chain" retry (grep of `apps/sequencer/src/ingestor.ts` and `helpers/relayer.ts` @`66f070d6f7` for `pending`, `'0x'`, `signedMessages`: no match; `relayer.ts` only signs receipts with `RELAYER_PK`). The envelope must carry the complete signature when posted. `snapshot.js` `send()` routes `sig === '0x'` to a separate `relayerURL` only when one is configured; we don't use that. [VERIFIED: source]
8. **Which Safe versions work.** Any Safe whose fallback handler implements `isValidSignature(bytes32,bytes)` → `0x1626ba7e`: Safe 1.4.1 + CompatibilityFallbackHandler 1.4.1 (observed) and Safe 1.3.0 + its CompatibilityFallbackHandler (same overload; not observed here). Phase 21 deploys 1.4.1 (D-33).

**Gaps (both closed by Wave 0's live smoke run):**
- (a) **No Safe-signed settings observed since the hub moved to ENSv2 owner lookup** (`snapshot.js` `45b12d6`, 2026-09-22). The 1271 routing doesn't depend on the ENS version, and ENSv2 owner lookup returns the name's owner address whatever it is. ENSv2 mints names as ERC-1155 tokens to the owner (`PermissionedRegistry.sol@07e55a05` line 502: `_mint(owner, tokenId, 1, "")`), and Safe 1.4.1's handler accepts them (`CompatibilityFallbackHandler is TokenCallbackHandler`, `onERC1155Received`). Low risk, but not observed.
- (b) **No settings observed from a Safe with threshold ≥ 2.** It follows from Safe's `checkSignatures` (signatures concatenated in ascending owner order), but it's not observed.

**What this means for the build (load-bearing):** owners do **not** sign Snapshot's typed data. They sign Safe's `SafeMessage{bytes message}` under the Safe's own EIP-712 domain, where `message = abi.encode(snapshotHash)`. `CompatibilityFallbackHandler.sol@v1.4.1`:
- `isValidSignature(bytes32 _dataHash, bytes calldata _signature)` → `validator.isValidSignature(abi.encode(_dataHash), _signature)` (lines 77-80)
- `encodeMessageDataForSafe`: `keccak256(abi.encode(SAFE_MSG_TYPEHASH, keccak256(message)))`, then `abi.encodePacked(bytes1(0x19), bytes1(0x01), safe.domainSeparator(), safeMessageHash)` (lines 56-58)
- `if (_signature.length == 0) { require(safe.signedMessages(messageHash) != 0, "Hash not approved"); } else { safe.checkSignatures(messageHash, messageData, _signature); }`
- `SAFE_MSG_TYPEHASH = 0x60b3cbf8b4a223d68d641b3b6ddf9a298e7f33710cf3d3a9d1146b5a6150fbca` (line 14; recomputed with viem: `keccak256("SafeMessage(bytes message)")` matches).

The empty-signature branch (`signedMessages`) is the one Phase 26 will use. The space's `network` must be `"11155111"`, so votes and proposals (and Phase 28's Safe votes) are checked on Sepolia.

---

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions

The orchestrator made every decision below on 2026-11-06, with Tom's standing rules applied. The one exception is D-02, which is Tom's call and still open.

#### Keys, hosting and code home
- **D-01 (Q1: A):** Each community gets its own **sponsor relayer as a separate container**. The container holds the key and enforces the allowed targets and the spend cap itself, so a compromised Drupal can't get around either. **The key never touches PHP.** Phase 21's rule still holds: PHP only reads chain state.
  - Drupal asks the relayer to send a call. Before sending, the relayer checks the call against its allowlist (chain id, target address, function selector) and its cap.
  - A new key is generated at provisioning and stored as an env secret, never in config export.
  - Stewards can see the balance and the cap.
  - The relayer sits behind one interface, so a WaaP Gas Tank backend can replace it later (WAAP-F3).
  - The plan states the hosting cost: one more container per instance, plus a DDEV service on desktop-dev.
  - Any later sponsor funding with real money is Tom's call.
  - **Reversibility:** costly. The provisioning flow, the docker-compose file, the DDEV setup and every on-chain send path in later phases (27, 29, 30) depend on this shape.
- **D-02 (Q2, Tom, 2026-11-06):** For the Phase 25 judge, criterion 7 (Tom isn't a signer, hat admin or space admin) is met by a **dedicated test-operator wallet that isn't Tom's**: the CI-secret throwaway wallet from the Synpress plan (Phase 21 plans 21-39..46), driven by Synpress.
  - **No Claude session generates, holds or sees that wallet's seed.** Tom creates it with one command, straight into the CI secret. Plan that as a `checkpoint:human-action` giving him the one command.
  - Tom's Run 1 Safe (`0x3E85…F142`) can't be the pilot Group's Safe.
  - A **real human organizer** (Tom is looking for one in a local blockchain meetup group) is a later Rung 2 item (Phase 35), **not** a Phase 25 blocker.
- **D-03 (Q5: A):** The new code lives in **generic drupal.org-style module(s) with no LocalNodes coupling**, following Phase 21's D-04 pattern. Examples: a governance module covering Snapshot, Reality and Hats, plus a sponsor-relayer client module. The planner picks the names and how the code splits.
  - **Built to be published on drupal.org from day one (Tom, 2026-11-06):**
    - drupal.org coding standards, clean under phpcs and phpstan;
    - a contrib README and composer.json;
    - no LocalNodes coupling (hooks and config instead);
    - its own tests;
    - GPL-2.0-or-later;
    - no CLAUDE.md or other agent files left in the module unless Tom asks.
  - Work happens on local branches only.
  - **Publishing a new drupal.org project, pushing to it or tagging a release waits for Tom's word through the orchestrator.**
  - `localnodes_web3` only supplies defaults through `config/install` or its install hook. Never `hook_update_N()` and never `drush config:set` in the entrypoint.
  - **Reversibility:** one-way once published, because a drupal.org project name and its public API can't be withdrawn. So nothing is published without Tom.

#### How the Group governs
- **D-04 (Q3: A):** **Snapshot (testnet hub) → Reality.eth → Zodiac Reality module** (mastercopy `0x4e35DA39Fa5893a70A40Ce964F993d891E607cC0`, module proxy factory v1.2.0 `0x000000000000aDdB49795b0f9bA5BC298cDda236`).
  - **oSnap is not used in v4.0.** It is recorded as a mainnet candidate under NET-F1, and its real-stablecoin bond is Tom's spending call at that point.
  - Why Reality.eth: it has code on Sepolia itself, and criterion 6 needs a real Sepolia run, not a fork. GOV-02 names it. Phase 30's arbitrator and its Kleros path both plug into Reality.
- **D-05 (Q6):** **A member hat is authorized by the Safe and only sponsored by the host.**
  - The Group Safe wears (or is) the admin of the member and proposer hats.
  - A member who joins the Group in Drupal goes into an **"Approve new members"** queue.
  - Organizers approve a batch with the existing Phase 21 propose/sign flow: off-chain owner signatures, checked server-side by `SignatureVerifier`. The calls are `mintHat`, or `batchMintHats` through MultiSend.
  - The relayer only submits `execTransaction` and pays its gas. It is never `msg.sender` of a mint.
  - Leaving the Group queues the removal of the hat in the same way. Removing a member against their will waits for Phase 29's member vote.
  - One member hat per SIWE-linked address.
- **D-06 (Q11):** **Proposals are created in our screens.** There are two kinds:
  - (a) a **payment**, which reuses the Phase 21 T5 propose form: native currency or test USDC from the Group Safe, with the SafeSnap transaction attached;
  - (b) a **plain decision** with no transaction.
  - Voting is single choice: For, Against or Abstain.
  - At setup the organizer **must choose** quorum, voting period and the proposer rule (any member, or proposer-hat wearers only). **Nothing is preselected** (Ostrom 2). Hints may be shown.
  - The Snapshot app appears only as a "public record" link.
- **D-07 (Q7):** **The interim arbitrator** is Reality.eth's reference `Arbitrator`, **owned by the Group Safe**, never by the host.
  - Phase 30 replaces it with the community panel arbitrator (DISP-04) through a passed proposal. `setArbitrator` can only be called by the Safe.
  - GOV-02 is marked **"partial: the arbitrator moves in Phase 30"** in REQUIREMENTS traceability. The orchestrator makes that edit, not this phase.
- **D-08 (Q12):** **Space name and setup.**
  - The relayer registers the space's **Sepolia ENS name with the Group Safe as owner from the start**.
  - The space has **no admins**.
  - Space settings are signed by the Safe: the owners' off-chain signatures, accepted through EIP-1271. This removes the old "Sepolia ENS is an action for Tom" step.
  - **Research must check that the testnet hub accepts a Safe EIP-1271 signature for space settings on Sepolia.** If it doesn't, **stop and go back to the orchestrator before planning around it.**
  - **Reversibility:** costly. ENS ownership and the space controller are the base that Phase 26's "settings only by proposal" builds on.

#### Gas and on-chain sends
- **D-09 (Q9):** **Who sends what.**
  - Votes are signatures sent to the Snapshot hub. They need no gas.
  - The relayer sends every step anyone is allowed to call:
    - start execution (the Reality module's `addProposal`);
    - post the answer (Reality.eth `submitAnswer`, with a small testnet bond that is refunded to the relayer);
    - execute (`executeProposal`).
  - Group payments (Safe `execTransaction`) become sponsored too. This closes Phase 21's deferred item "move execute to sponsored gas".
  - Deploying a Safe stays paid by the organizer. Setup steps that go through the Safe (enabling the module, the Hats tree, ENS, settings) are sponsored.
  - The allowlist is built from the registry, plus the Group's own Safe, Reality module, Reality.eth, the Hats contract and the ENS contracts. **A call to any other target is refused** (criterion 5), with a test.
  - **Orchestrator note (must be in the plan):**
    - The host's relayer posting Reality answers is acceptable on testnet, because any answer can be challenged and the arbitrator belongs to the Group Safe. **The plan spells out that an answer from the host carries no special weight.**
    - A **daily wrong-answer check** compares each open question on the Group's module with the Snapshot result. **Its alert must reach the Group's organizers.**
- **D-10 (Q8):** **Network.**
  - The code reads everything from the registry. The `reality`, `hats`, `eas` and `arbitrator` fields already exist, empty, in `safe_network` config.
  - **The Phase 25 judge runs on Ethereum Sepolia.** Base Sepolia is covered by fork or canned-RPC tests.
  - **Note for Phase 30:** its Kleros test (DISP-05) needs a Group on Base Sepolia.

#### Dependencies and boundaries
- **D-11 (Q4):** **siwe_login beta9 is an external dependency, not a Phase 25 plan.**
  - Phase 19 resumed beta9 on 2026-11-06 on desktop-dev (project `siwe-beta9`). Its scope: "Connect your wallet" on the account page, the list of allowed chain IDs, and the field-access lock.
  - beta8 is released (tag `5f21667` on `1.0.x` `a461e5d`).
  - Phase 25 plans name beta9 landing as a precondition for the vote flow's "Connect a wallet to vote" state. They **don't edit `repos/siwe_login`**.
- **D-12:** **Phase 21 isn't closed.** Phase 25 **doesn't edit `repos/safe_smart_accounts` or `repos/group_treasury`** until the orchestrator says Phase 21 is closed.
  - Each Phase 25 wave names the Phase 21 plans it waits on: the registry (`SafeNetwork`, `NetworkRegistry`), `EthRpcClient` and its move to a shared package (D-30), `SafeReader`, `ReceiptVerifier`, `SignatureVerifier`, the T5 propose form and D-26 drafts.
  - Any change Phase 25 needs inside SSA or GT is listed as a request to the orchestrator, not done.
- **D-13 (Q10):** **The "codify written rules and hierarchies" todo doesn't block this phase.**
  - The Group's voting settings (quorum, period, proposer rule) are stored as **one structured Drupal record per Group**, so a recorded-rules feature can drive them later.
  - The Hats tree stays minimal: top hat, then admin (the Safe), then member and proposer.
  - Subgroup stays out. The todo becomes its own `/gsd-explore`.

#### Carried forward (already decided, not re-asked)
- Design contract:
  - Write a UI-SPEC delta in this phase folder through `/gsd-ui-phase 25`. It cites `22-UI-SPEC.md` and may add components and copy only.
  - **Tom reviews a visual preview (Design canvas) before execution.**
  - 22-UI-SPEC Part 7 "Proposals and voting (25, 26, 28)" is the screen pattern.
- Copy (22-UI-SPEC Part 6; POSITIONING.md):
  - **No crypto words on member screens.** Snapshot, space, strategy, ENS, Reality.eth, Zodiac, module, arbitrator, Hats, gas and bond don't appear. Use "vote", "voting settings", "the group's voting page" and "the step that carries out a passed proposal".
  - Network names appear only on organizer setup screens (Phase 21 D-15).
  - The test-network banner shows on every screen that involves money or votes.
  - Funds and votes must make sense with no crypto terms (localism segment).
- Accessibility: axe-core WCAG 2.2 AA with zero serious or critical issues, plus a manual keyboard and screen-reader pass. Reuse the `22-document-importer-cited-group-answers/a11y/` harness.
- Unaided tester: Tom (he didn't build the screens) unless he names someone else.
- Receipts: nothing shows as "Carried out" or "executed" until the receipt is confirmed server-side (GOV-04, criterion 6). The transaction hashes are recorded in the phase folder.
- TDD: failing test first. Automated tests use canned JSON-RPC and canned hub responses, or Phase 21's anvil forks (D-31). Live Sepolia is only for the judge and the walkthrough.
- Phase rules: nothing Docker on the Mac (DDEV and tests run on desktop-dev; ask the orchestrator for a site). No drupal.org push without Tom. Decisions go to fresh3-64. STATE.md is untouched, and the resume point lives in `.continue-here.md`.
- Ostrom 7: provisioning refuses if the host holds any power over the Safe, the space, ENS or Hats. The host's relayer is a gas payer only.

### Claude's Discretion
These are for the researcher and planner:
- Module names and boundaries.
- The relayer container's stack (Node plus viem is the working assumption), its API, and how its cap is measured (per day or per month).
- How the approval queue batches mints.
- Reality.eth testnet values (timeout and cooldown of about 5 to 10 minutes, the minimum bond).
- The Snapshot strategy parameters: `hats-protocol-hat-id` or `single-vote-per-org`.
- How a WaaP member's vote signature reaches the hub (browser snapshot.js, or relayed by Drupal).
- How the proposal list is cached and synced from the hub.
- How the fork tests are set up.

### Deferred Ideas (OUT OF SCOPE)
- **oSnap (UMA Optimistic Governor):** a mainnet candidate under NET-F1. The real-stablecoin bond is Tom's spending call at that point.
- **A WaaP Gas Tank replacing the relayer** (WAAP-F3): once LocalNodes is on a mainnet L2.
- **Sponsoring the Safe deploy itself:** stays organizer-paid in Phase 25.
- **Settings only changeable by a proposal:** Phase 26.
- **The community dispute panel arbitrator:** Phase 30, swapped in by a proposal.

#### Reviewed Todos (not folded)
- **Explore codifying written rules and hierarchies** (charter → settings; Subgroup ↔ Hats): not folded. It gets its own `/gsd-explore`. Phase 25 leaves the seam described in D-13.
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description (REQUIREMENTS.md) | Research support |
|----|-------------|------------------|
| GOV-01 | Snapshot space on the testnet hub, own Sepolia ENS name; voters = member-hat wearers (one per SIWE address); organizer sets quorum, period, proposer rule at setup | Q1 verdict; ENSv2 registration path (§ ENSv2); `hats-protocol-hat-id` strategy (live-verified on 11155111); `basic` validation for the proposer rule; quorum is an absolute number (Open Question OQ-1) |
| GOV-02 | Zodiac Reality module on Reality.eth Sepolia, short timeout/cooldown, arbitrator, SafeSnap configured | Reality module v2.0.0 source (setUp, addProposal, executeProposalWithIndex, hashes); Reality 3.0 Sepolia `0xaf33…49CA`; reference Arbitrator deployed by the Safe via CreateCall; `plugins.safeSnap` shape. Partial per D-07 |
| GOV-03 | Members see proposals, status, how to vote on a Group page (DES-01/02) | Hub GraphQL queries and caching (§ Hub sync); pass rule; UI follows 22-UI-SPEC Part 7 (UI-SPEC delta is a separate step) |
| GOV-04 | One real proposal passes and executes on Sepolia through the Reality module; receipt confirmed server-side before "executed" | Execution pipeline; module-execution receipt check (`ExecutionFromModuleSuccess`); Synpress judge runbook |
| UX-01 | No member pays gas or needs ETH in any judged flow | Votes and proposals are EOA signatures checked by ecrecover (WaaP is an EOA, in-repo fixture); every send goes through the relayer |
| GAS-01 | Per-community relayer, key at provisioning (env secret), allowlist + cap, balance/cap for stewards, one interface (WAAP-F3) | Relayer design (§ Pattern 5); allowlist with selectors computed; key generation in `provision-instance.yml`; `GasSponsorInterface` seam |
</phase_requirements>

## Project Constraints (from CLAUDE.md)

- Config lives in module `config/install` / `config/optional` or a `hook_install()`. **No `hook_update_N()`** for config. **No `drush config:set` in `docker/entrypoint.sh`.** **No `drush deploy` / `config:import`.**
- The entrypoint holds infrastructure only: service readiness checks (a relayer readiness check is allowed there), install detection, site install, module enable, demo content, permissions, indexing.
- Web3 stays opt-in through `localnodes_web3` (`WEB3_ENABLED=true`). New governance modules are enabled from there, not from the platform module.
- Single Docker image for all instances. The relayer is a **separate** image and service (D-01), so it does not break "one Drupal image".
- Deploy fresh to apply config changes.
- User memory rules that bind this phase: no Docker on the laptop; never bare `npx tsc`; members never pay gas; decisions route to the orchestrator (fresh3-64); hands off STATE.md; Coolify deletes go to Tom.

## Summary

Every part D-04 to D-10 names exists and works on Ethereum Sepolia today, and the D-08 gate passes (see the verdict above). Two facts change the plan's shape. First, **Sepolia ENS is now ENSv2.** Names are registered through a new `ETHRegistrar` (`0xf633e7fc17e2bbe0d0965d18ec1821dcb754a3d3`) that takes an explicit `owner` (so the Safe owns the name from the start while the relayer pays) and charges an ERC-20 (mock USDC, about 8 USDC a year, free to mint on Sepolia). No text record is needed: with no `snapshot` record, the controller is the name's owner. Second, **the Snapshot quorum is an absolute vote count**, not a percentage, and Snapshot's quorum plugin can't read a hat's supply. "30% of members" can't be stored as-is (Open Question OQ-1).

The governance path is: the Group Safe runs **one owner-signed setup transaction** (a MultiSend batch) that deploys a reference Reality.eth `Arbitrator` owned by the Safe (through Safe's `CreateCall`), deploys and enables a Zodiac Reality module (through the module proxy factory), and creates a minimal Hats tree (top hat worn by the Safe, a member hat and a proposer hat, both with the Safe as eligibility and toggle). The relayer registers the ENS name with the Safe as owner. The owners then sign the space settings as a `SafeMessage`, and Drupal posts that envelope to the testnet sequencer. Votes and proposals are EIP-712 signatures from the member's own wallet. WaaP wallets are EOAs (in-repo fixture), so the hub checks them with ecrecover and the member needs no ETH. A passed payment proposal goes through `addProposal` → `submitAnswer` → timeout + cooldown → `executeProposalWithIndex`, all sent by the relayer, and only shows "Carried out" after Drupal reads the receipt itself.

The relayer is a small self-hosted Node 24 + viem service (one dependency) in its own repo and image. It enforces a static (chain, target, selector) allowlist baked into its image, learns per-Group addresses only from a **Safe-signed registration** (checked on-chain through EIP-1271), checks every Reality answer against the hub itself before posting it, and caps spend per rolling day and per month. A compromised Drupal can drain at most the cap and can't add targets.

**Primary recommendation:** Build three things: `safe_governance` (generic drupal.org module, with a `safe_governance_group` submodule), `gas_sponsor` (generic drupal.org client module with one interface and a relayer backend), and the `gas-sponsor-relayer` container. Start with a Wave 0 live smoke run on Sepolia (Safe-owned ENSv2 name + Safe-signed settings with threshold 2). Treat the 5-10 minute Reality timeout as a security finding: a daily check is far too slow to catch a wrong answer, so the relayer must also watch and challenge (OQ-3). Budget about 13 days, not 7.

## Architectural Responsibility Map

| Capability | Primary tier | Secondary tier | Rationale |
|---|---|---|---|
| Voting, proposal records, vote tallies | Snapshot hub (external) | Drupal (cache + mirror) | The hub is the system of record; Drupal mirrors for screens and the pass rule |
| Vote and proposal signatures | Browser (member wallet) | Drupal (forwards envelope) | Only the member's key can sign; Drupal never signs |
| Space settings signatures | Browser (Safe owners) | Drupal (collects, concatenates, posts) | The Safe is the controller; Drupal only assembles |
| Membership (hats) | Chain (Hats, Safe-authorized) | Drupal (approval queue) | Authority is the Safe; Drupal queues and builds the batch |
| On-chain sends and gas | Relayer container | — | Key isolation (D-01); allowlist and cap enforced outside PHP |
| Execution of passed proposals | Chain (Reality module) | Relayer (sends), Drupal (orchestrates queue) | The module enforces the oracle result; anyone may call |
| Receipt confirmation (GOV-04) | Drupal (EthRpcClient reads) | — | Drupal never trusts the relayer's word |
| ENS name | Chain (ENSv2, owner = Safe) | Relayer (pays) | Ownership is the space controller |
| Wrong-answer detection | Relayer (watcher) | Drupal (daily report, organizer alert) | Speed needs the watcher; humans need the report |
| Per-Group voting settings record | Drupal DB (content entity) | Snapshot (signed copy) | D-13: one structured record per Group |

## Standard Stack

### Contracts (all `eth_getCode` non-empty on 2026-11-06 unless stated)

| Contract | Ethereum Sepolia (11155111) | Base Sepolia (84532) | Source |
|---|---|---|---|
| Zodiac Reality module mastercopy (RealityETH) v2.0.0 | `0x4e35DA39Fa5893a70A40Ce964F993d891E607cC0` | same | `gnosisguild/zodiac` `src/contracts.ts` lines 73-75 @`b7988c0e` |
| Zodiac ModuleProxyFactory v1.2.0 | `0x000000000000aDdB49795b0f9bA5BC298cDda236` | same | same file, lines 88-91 |
| Hats Protocol v1 | `0x3bc1A0Ad72417f2d411118085256fC53CBdDd137` | same | score-api `hats-protocol-hat-id/examples.json`; live `lastTopHatId()` = 3758 on Sepolia |
| Reality.eth v3.0 (ETH) | `0xaf33DcB6E8c5c4D9dDF579f53031b514d19449CA` | `0x86b653Dc9aa6d7311109276925927087573f91CB` | `RealityETH/reality-eth-monorepo` `packages/contracts/chains/deployments/{11155111,84532}/ETH/RealityETH-3.0.json` |
| Reality.eth v3.2 (ETH) | `0xB7982f20CC159a40eba4b0eA86fd6cbA6Ff810e1` | none | `.../11155111/ETH/RealityETH-3.2.json` |
| Reality.eth test Arbitrator (owned by Reality.eth, **not** ours) | `0x50A7485f583273A4e5D341a25E4555D3C5A810dE` | none | `.../11155111/ETH/Arbitrator.json` (commit `b2fe200b3e`, 2026-09-16) |
| Safe MultiSend 1.4.1 | `0x38869bf66a61cF6bDB996A6aE40D5853Fd43B526` | same | `safe-global/safe-deployments` `src/assets/v1.4.1/multi_send.json` @`ca9cb0d2d5` |
| Safe MultiSendCallOnly 1.4.1 | `0x9641d764fc13c8B624c04430C7356C1C7C8102e2` | same | `.../multi_send_call_only.json` |
| Safe CreateCall 1.4.1 | `0x9b35Af71d77eaf8d7e40252370304687390A1A52` | same | `.../create_call.json` |
| Safe SignMessageLib 1.4.1 (Phase 26) | `0xd53cd0aB83D845Ac265BE939c57F53AD838012c9` | same | `.../sign_message_lib.json` |
| Safe CompatibilityFallbackHandler 1.4.1 | `0xfd0732Dc9E303f09fCEf3a7388Ad10A83459Ec99` | same | `.../compatibility_fallback_handler.json` |
| Multicall3 (used by score-api) | `0xcA11bde05977b3631167028862bE2a173976CA11` | same | `snapshot.js/src/networks.json` |
| ENSv2 ETHRegistrar | `0xf633e7fc17e2bbe0d0965d18ec1821dcb754a3d3` | **no ENS** | `ensdomains/bigname` `docs/sepolia-deployment.md` line 32 (deployment `ens_v2_sepolia_20261001` @`07e55a05`) |
| ENSv2 ETHRegistry | `0xd4ebcbbdf463c9c45784603db0ddd499bc44a8b4` | — | same doc line 33 |
| ENSv2 RootRegistry | `0xB458D6a3a77919449d03e7A6903C26827c1eC43f` | — | live `ROOT_REGISTRY()` of the UniversalResolver and UniversalHelper agree |
| ENSv2 UniversalHelper (Snapshot pins it) | `0xd453e5Bdb62CC3beA84341B1e306319C8Ffd7DFe` | — | `snapshot.js/src/networks.json` `11155111.ensUniversalHelper`; `contracts-v2@07e55a05 deployments/sepolia/UniversalHelper.json` |
| ENS UniversalResolver proxy | `0xeEeEEEeE14D718C2B47D9923Deab1335E144EeEe` | — | bigname doc line 57 |
| ENSv2 MockUSDC (payment token) | `0x240b0316df57887dbbe58b586508b19e633a14aa` | — | bigname doc line 43; `isPaymentToken` = true (live) |

Not deployed on Sepolia: UMA Optimistic Governor (irrelevant, D-04).

### Libraries

| Component | Choice | Version | Why |
|---|---|---|---|
| Relayer runtime | Node.js | 24.x LTS (24.21.0 on desktop-dev) | `node:http` + `node:sqlite` built in (sqlite loads on 24.21.0), so one npm dependency |
| Relayer chain client | `viem` | pin **2.57.10** (published 2026-10-22; latest 2.57.16 is flagged "too-new") | Encoding, signing, nonce, receipts, ENS helpers; already used in this repo's tooling |
| Relayer tests | `node:test` + anvil forks (21-39 `fork.sh`) | built in | No test framework dependency |
| Drupal modules | PHP 8.2+, Drupal ^10 \|\| ^11, Group 2.x | core 10.6.3, group 2.3.1, Open Social 13.0.0 (composer.lock) | Match SSA/GT |
| PHP hashing | `kornrunner/keccak` ^1.0, `brick/math` | already required by SSA | Keccak and big ints; no new PHP deps |
| Browser signing | vanilla JS + Drupal behaviors, `window.ethereum` / `window.waap` `eth_signTypedData_v4` | — | 21 D-01c: no build step, no snapshot.js in the browser |
| Wallet E2E | `@synthetixio/synpress` 4.1.2 (Phase 21-45) | already gated by 21-45 Task 1 | Reuse, don't re-add |
| A11y | `@axe-core/playwright` 4.13.0, `@playwright/test` 1.63.0 | root `package.json` (`npm run test:a11y`) | Existing harness |

### Alternatives considered

| Instead of | Could use | Why not |
|---|---|---|
| Self-hosted relayer | OpenZeppelin Defender Relayer | Hosted service retired 2026-07-01; sign-ups closed since 2025-06-30 [CITED: openzeppelin.com/news/defender-sunset-faq] |
| Self-hosted relayer | OpenZeppelin Relayer (open source) | Rust, AGPL-3.0, Redis in examples [CITED: docs.openzeppelin.com/relayer]. Its selector allowlist and Group registration weren't confirmed; it would still need our Snapshot check and bond reclaim |
| Self-hosted relayer | Gelato Relay | Key and allowlist live in a third party; per-community dashboard set-up; paid; not self-hostable for self-hosters [ASSUMED] |
| Self-hosted relayer | ERC-4337 paymaster (Pimlico) | Members' WaaP wallets are EOAs; Safe execs would need the Safe 4337 module; much larger change |
| `hats-protocol-hat-id` | `hats-protocol-single-vote-per-org` | Fails on 11155111: live score-api answer `"Cannot read properties of undefined (reading 'tree')"`; its code has subgraph URLs only for networks 1, 10, 5, 137, 100, 42161 |
| Reality.eth 3.0 | Reality.eth 3.2 | Only 3.0 exists on Base Sepolia (and Kleros home proxy there points at it). Use 3.0 on both for one code path |
| PHP Snapshot client | `@snapshot-labs/snapshot.js` 0.18.0 in the browser | Needs a bundler (no build step allowed); we only need EIP-712 JSON + one POST |

**Installation (relayer repo only):**
```bash
npm install --save-exact viem@2.57.10 --ignore-scripts
```

## Package Legitimacy Audit

| Package | Registry | Age | Downloads | Source repo | Verdict | Disposition |
|---|---|---|---|---|---|---|
| `viem` | npm | latest 2.57.16 published 2026-11-03 | 9.69M/week | github.com/wevm/viem | [SUS] reason `too-new` (latest only) | Approved **pinned to 2.57.10** (≥14 days old); no postinstall script. Planner adds the usual `checkpoint:human-verify` for a new install, or reuses Phase 21's pattern (`npm --before`, lockfile with integrity) |
| `@synthetixio/synpress` | npm | 4.1.2 (2026-01-10) | — | github.com/Synthetixio/synpress | covered by 21-45 Task 1 | Reuse Phase 21's gate; no new install in Phase 25 |
| `@snapshot-labs/snapshot.js` | npm | 0.18.0 | — | github.com/snapshot-labs/snapshot.js | not installed | Read for reference only; **not** a dependency |

**Removed ([SLOP]):** none. **Flagged [SUS]:** `viem` (latest-version age only; pin avoids it).

## Architecture Patterns

### System Architecture Diagram

```
 Member browser (WaaP EOA / MetaMask)                Organizer browser (Safe owner)
   | sign Vote / Proposal (EIP-712, no chainId)        | sign SafeTx (setup batch, mint batch)
   v                                                    | sign SafeMessage(settings hash), relayer registration
 Drupal routes (CSRF, member must own `from`) <---------+
   |  validate envelope shape, space, group           |
   |---- POST envelope ---------------------------> testnet.seq.snapshot.org (checks sig: votes on space.network,
   |                                                 |   settings on DEFAULT_NETWORK=Sepolia; controller = ENS owner)
   |<--- GraphQL (proposals, votes, scores) ------- testnet.hub.snapshot.org  <--- score.snapshot.org
   |                                                                 (hats-protocol-hat-id via Multicall3 on Sepolia)
   |  pass rule: closed + final + total>=quorum + For>Against
   v
 Drupal queue workers (setup, mint batches, execution pipeline, daily check)
   |  GasSponsorInterface ("sponsor this action")
   v
 gas-sponsor-relayer container (key in env, sqlite state)
   |  1 allowlist (chain,target,selector) from image  2 Group registry from Safe-signed registration
   |  3 cap (rolling day, month)  4 own hub check before any answer  5 nonce queue + fee bump
   v
 Ethereum Sepolia: Safe.execTransaction(MultiSend: CreateCall->Arbitrator, ModuleFactory.deployModule,
   Safe.enableModule, Hats.mintTopHat/createHat/mintHat) | ENSv2 commit/register(owner=Safe)
   | RealityModule.addProposal -> Reality.submitAnswer -> (timeout+cooldown) -> executeProposalWithIndex
   | Reality.claimWinnings + withdraw (bond back)
   ^
 Drupal EthRpcClient reads receipts/logs/state (GOV-04)  -- never trusts relayer responses
```

### Recommended module and repo shape (Q10)

```
repos/safe_governance/                 # NEW drupal.org project (GPL-2.0-or-later), depends: safe_smart_accounts
  src/Snapshot/HubClient.php           # GraphQL reads + sequencer POST, cache tags
  src/Snapshot/TypedData.php           # Snapshot EIP-712 (Space, Proposal, Vote) + SafeMessage digests
  src/Reality/ModuleCodec.php          # setUp initializer, addProposal/execute calldata, tx hash, question id
  src/Hats/HatsCodec.php               # tree batch, mint/remove batches, dotted <-> uint256 hat ids
  src/Ens/EnsV2Codec.php               # makeCommitment/register calldata; owner read via UniversalHelper
  src/Safe/MultiSendCodec.php          # packed MultiSend payload (op,to,value,len,data)
  src/Entity/SafeGovernance.php        # content entity, revisionable: ONE record per Safe+network (D-13)
  src/Entity/GovernanceProposal.php    # content entity: mirror of each hub proposal created here
  src/Service/PassRule.php, ExecutionPipeline.php, WrongAnswerCheck.php, HostPowerCheck.php,
              ModuleReceiptVerifier.php
  src/Plugin/QueueWorker/*             # setup steps, execution steps, daily check
  js/*.js                              # behaviors: sign vote, sign proposal, sign SafeMessage
  modules/safe_governance_group/       # Group 2.x glue: "Votes" tab, approval queue from group_relationship
                                       #   insert/delete, organizer permissions, uses GroupTreasuryService::getTreasury()
repos/gas_sponsor/                     # NEW drupal.org project: GasSponsorInterface + plugin manager
  src/Plugin/GasSponsor/SelfHostedRelayer.php   # HTTP client to the container (URL+token from settings.php/env)
  src/Controller/StewardStatus.php     # balance + cap readout (GAS-01)
repos/gas-sponsor-relayer/             # NEW non-drupal repo + GHCR image (Node 24 + viem)
html/modules/custom/localnodes_platform/modules/localnodes_web3/
  config/install/*.yml                 # defaults: registry slots + third_party_settings for new addresses
```

Names are proposals. `updates.drupal.org/release-history/<name>/current` returns "No release history was found for the requested project" for `safe_governance`, `gas_sponsor`, `sponsor_relayer`, `hats_protocol`, `snapshot_governance`. That does **not** prove a name is free (UNVERIFIED); checking the project page needs a browser (drupal.org shows a bot challenge). Alternative split: `group_governance` as its own project, mirroring SSA + GT. Fewer projects is less to publish; the planner and orchestrator choose.

**Per-Group record (D-13): use a revisionable content entity**, keyed by Safe account + network, with base fields: `space` (ENS name), `top_hat`, `member_hat`, `proposer_hat` (uint256 as decimal strings), `module`, `arbitrator`, `quorum_votes` (int), `voting_period` (seconds), `proposer_rule` (`any_member` | `proposer_hat`), `status` (setup steps), setup tx hashes. Why not a config entity: per-Group data is created at runtime by organizers, and config is deployable site configuration (and this project bans cim). Why not fields on `group`: that couples to Open Social's group bundles. Revisions give Phase 26 its history for free. The Group link comes from `safe_governance_group` through GT's `getTreasury()`.

**Extra contract addresses without editing SSA (D-12):** `SafeNetwork::CONTRACT_SLOTS` is fixed and unknown keys are refused (`git show 21-real-reads:src/Entity/SafeNetwork.php` lines 75-85: `'safe_singleton', 'safe_l2_singleton', 'safe_proxy_factory', 'fallback_handler', 'reality', 'hats', 'eas', 'arbitrator', 'daostar'`; `contractErrors()` lines 453-460 calls `unknownKeys`). But the schema is `safe_smart_accounts.network.*: type: config_entity` (schema line 55-56), and Drupal 10.6 always exports `third_party_settings` for config entities (`ConfigEntityType::getPropertiesToExport`, core 10.6.x line 165). `preSave()` validates only the listed properties (lines 278-288). So `safe_governance` declares `safe_smart_accounts.network.*.third_party.safe_governance` in its schema and stores: `multi_send`, `multi_send_call_only`, `create_call`, `zodiac_module_factory`, `zodiac_reality_mastercopy`, `ens_registrar`, `ens_payment_token`, `ens_universal_helper`, `snapshot_hub`, `snapshot_sequencer`, `snapshot_network_id`, `reality_template_id`. The existing `reality` and `hats` slots hold Reality 3.0 and Hats. The registry `arbitrator` slot stays empty: the interim arbitrator is per Group (D-07) and lives in the Group record.

The localnodes_web3 defaults go in its existing YAML (`safe_smart_accounts.network.ethereum_sepolia.yml`, which today has `reality: ''`, `hats: ''`, `eas: ''`, `arbitrator: ''` at lines 30-33) plus a `third_party_settings.safe_governance` block, with `dependencies.module` gaining `safe_governance`.

### Pattern 1: Group setup in one Safe transaction

**What:** one owner-signed `execTransaction` to MultiSend 1.4.1 (delegatecall-capable, needed for CreateCall), sponsored by the relayer.

Batch, in order:
1. `CreateCall.performCreate2(0, ArbitratorInitCode, salt)` (operation 1, delegatecall) → the Arbitrator's constructor runs with `msg.sender` = the Safe, and `Arbitrator.sol` constructor sets `owner = msg.sender` (`development/contracts/Arbitrator.sol` lines 21-22). Address = CREATE2(Safe, salt, keccak(initcode)), known in advance. Init code: `packages/contracts/bytecode/Arbitrator.bin`, vendored at a pinned monorepo commit.
2. `Arbitrator.setRealitio(reality)` (onlyOwner).
3. `ModuleProxyFactory.deployModule(mastercopy, initializer, saltNonce)` with `initializer = setUp(bytes)` (`0xa4f9edbf`) over `abi.encode(owner=Safe, avatar=Safe, target=Safe, oracle=reality, uint32 timeout, uint32 cooldown, uint32 expiration, uint256 bond, uint256 templateId, address arbitrator)` (RealityModule.sol v2.0.0 lines 87-113). Proxy address = CREATE2(factory, `keccak256(abi.encodePacked(keccak256(initializer), saltNonce))`, ERC-1167 code `602d8060093d393df3363d3d373d3d3d363d73‖mastercopy‖5af43d82803e903d91602b57fd5bf3`) (zodiac-core `ModuleProxyFactory.sol` lines 19-50).
4. `Safe.enableModule(module)` (call to itself, `0x610b5925`).
5. `Hats.mintTopHat(Safe, details, imageURI)` → top hat id = `uint256(++lastTopHatId) << 224` (Hats.sol lines 117-136). Predict it as `lastTopHatId()+1`.
6. `Hats.createHat(topHat, "Member", maxSupply, eligibility=Safe, toggle=Safe, mutable=true, "")` → id `topHat | (1 << 208)`, dotted `<n>.1`.
7. `Hats.createHat(topHat, "Proposer", ...)` → dotted `<n>.2`.
8. `Hats.mintHat(memberHat, organizer)` (and proposer hat if the rule needs it).

`createHat` refuses a zero eligibility or toggle (`Hats.sol` lines 162-163). With eligibility = the Safe, which has no `getWearerStatus`, `isEligible()` falls back to `!badStandings` (lines 1098-1124).

D-13 says "top hat, then admin (the Safe), then member and proposer". The top hat **worn by the Safe** is the admin. A separate admin hat adds nothing here. Planner note: if the orchestrator reads D-13 as a distinct admin hat, member becomes `<n>.1.1` and proposer `<n>.1.2`.

Race: if someone else mints a top hat between batch build and execution, step 6 reverts (`NotAdmin`), the whole Safe tx reverts, and the Safe nonce isn't used. Rebuild and re-sign. Low risk (3758 top hats in total on Sepolia).

### Pattern 2: ENSv2 name with the Safe as owner (relayer pays)

ENSv2 `ETHRegistrar` @`07e55a05`:
```solidity
function commit(bytes32 commitment) external;
function makeCommitment(string label, address owner, bytes32 secret, IRegistry subregistry,
    address resolver, uint64 duration, bytes32 referrer) external pure returns (bytes32);
function register(string label, address owner, bytes32 secret, IRegistry subregistry,
    address resolver, uint64 duration, IERC20 paymentToken, bytes32 referrer) external returns (uint256);
```
`register` pulls payment from `msg.sender` (`SafeERC20.safeTransferFrom(paymentToken, msg.sender, BENEFICIARY, base + premium)`, line 150) and mints to `owner` (line 151-158). So the relayer pays and the Safe owns.

Live values (Sepolia, 2026-11-06): `MIN_COMMITMENT_AGE` = 60 s, `MAX_COMMITMENT_AGE` = 86400 s, `MIN_REGISTER_DURATION` = 2419200 s (28 days). Price for a 21-character label: 8.000021 USDC per year or 0.613701 USDC per 28 days. MockUSDC `mint(address,uint256)` succeeded in an `eth_call` from an arbitrary address (open mint).

Relayer steps: `MockUSDC.mint(relayer, amount)` (testnet-only flag) → `approve(registrar, amount)` → `commit(makeCommitment(label, Safe, secret, 0x0, 0x0, 365 days, 0x0))` → wait ≥ 61 s → `register(...)`. Use `subregistry = 0x0` and `resolver = 0x0`. Observed: `bloom-ballot-182c.eth` has resolver `0x0` and its settings were accepted.

No `snapshot` text record: `getEnsSpaceController` falls back to the owner when the record is empty (`snapshot.js/src/utils.ts` lines 576-591). That's also what Phase 26 criterion 1 wants ("unset or points to the Group Safe").

Mainnet note (NET-F1): the payment token is per network (registry), and mainnet registration costs real money (Tom's call).

### Pattern 3: Space settings signed by the Safe

1. Drupal builds `settings` JSON (below) and the Snapshot message `{from: Safe, space: name, timestamp: now, settings: JSON string}` with `types = {Space: [from address, space string, timestamp uint64, settings string]}` and `domain = {name: 'snapshot', version: '0.1.4'}` (`snapshot.js/src/sign/index.ts` lines 40-51; `types.ts` lines 131-138).
2. Drupal computes `snapshotHash = EIP712(domain, Space, message)`.
3. Each owner signs `SafeMessage{message: abi.encode(snapshotHash)}` with domain `{chainId: 11155111, verifyingContract: Safe}` through `eth_signTypedData_v4`.
4. Drupal checks each signature (owner recovered, owner in `getOwners()`), sorts by owner address ascending, concatenates, and POSTs `{address: Safe, sig, data: {domain, types, message}}` to `https://testnet.seq.snapshot.org/`.
5. All signatures must arrive within the sequencer's timestamp window: `message.timestamp` must be no more than 300 s ahead and no more than 6 days old (`ingestor.ts`: `over = 300`, `under = 60 * 60 * 24 * 6`). Rebuild if it expires.

Settings JSON (keys from `snapshot.js/src/schemas/space.json`; required `name`, `network`, `strategies`):
```json
{
  "name": "<Group name>",
  "network": "11155111",
  "symbol": "VOTE",
  "admins": [], "moderators": [], "members": [],
  "strategies": [{"name": "hats-protocol-hat-id", "network": "11155111",
                  "params": {"address": "<hats>", "hatId": "<n>.1"}}],
  "validation": {"name": "basic", "params": {"minScore": 1, "strategies": [
                  {"name": "hats-protocol-hat-id", "network": "11155111",
                   "params": {"address": "<hats>", "hatId": "<n>.1 or <n>.2"}}]}},
  "voting": {"type": "basic", "period": <seconds>, "quorum": <votes>, "delay": 0, "privacy": ""},
  "filters": {"onlyMembers": false},
  "plugins": {"safeSnap": {"safes": [{"network": "11155111", "realityAddress": "<module>"}]}},
  "treasuries": [{"name": "Group fund", "address": "<Safe>", "network": "11155111"}]
}
```
Hats strategy params: `address` (pattern `^0x[a-fA-F0-9]{40}$`) and `hatId` (string, dotted decimal like `"68.1.1"`), both required, no other keys (`hats-protocol-hat-id/schema.json`). The strategy is a pure Multicall of `isWearerOfHat(address,uint256)` (`index.ts` lines 1-35). Dotted id → uint256: first part as 8 hex digits, each later part as 4 hex digits, right-padded to 64 (`HatIpToHex`, lines 37-73). Live: `POST https://score.snapshot.org/api/scores` with network `11155111`, hat `3758.1.1`, wearer `0xc027…Fbf9` → `{"0xc027e08266Ed3B9d8baC131b49b50a626a34Fbf9":1}`.

Validation: `basic` with `minScore: 1` and inner hat strategies (score-api `validations/basic/index.ts` lines 14-34). The sequencer runs it at proposal time (`writer/proposal.ts`). Votes need no `voteValidation`: a non-wearer gets VP 0 and is refused with `'no voting power'` (`writer/vote.ts`). Both `11155111` and `84532` are `premium: true` on the testnet hub (live `networks` query), so non-turbo spaces may propose (`checkNonPremiumNetworksOnSpace`).

### Pattern 4: Votes and proposals (Q6, Q9)

**Constraint confirmed:** the hub checks the signer's own signature (`verify(body.address, body.sig, body.data, network)`). Drupal can only forward an envelope the member's wallet signed.

**WaaP is an EOA.** `repos/siwe_login` branch `origin/waap-connector` (`a5e8d60`), `modules/siwe_login_waap/tests/src/Kernel/WaapSignatureFixtureTest.php` lines 15-19: "A real WaaP-EOA signature verifies through siwe_login's single path. The fixtures were captured from live WaaP staging sign-ins…"; lines 162-163: "The WaaP address is an EOA: eth_getCode answers "0x"". The hub's first check is ecrecover (`verify/evm.ts`), so no chain call and no ETH is involved. WaaP's docs list `eth_signTypedData_v4` [CITED: docs.waap.human.tech/for-apps/sign].

**Route (recommended): browser signs, Drupal forwards.**
- The page gets the exact message from Drupal (timestamp, proposal id, choice index).
- JS calls `eth_signTypedData_v4` with `types` byte-identical to snapshot.js `voteTypes` (`Vote: from string, space string, timestamp uint64, proposal string, choice uint32, reason string, app string, metadata string`; types.ts lines 204-215). The sequencer accepts only known type sets: it hashes `JSON.stringify(types)` after deleting `EIP712Domain` and looks it up in `hashedTypes.json`. Key order matters.
- JS POSTs `{address, sig, data}` to a Drupal route. Drupal checks: CSRF, logged-in member, `from` = the member's linked address, `space` and `proposal` belong to this Group, choice in 1..3, types match. It forwards to the sequencer and stores the returned `{id, ipfs, relayer}` receipt.
- Why forward rather than POST from the browser: Drupal records the vote at once (the hub's GraphQL indexes later), one place handles retries and errors in plain words, and the member's browser makes no third-party call. Cost: all members share one IP for the sequencer limit of 100 requests/minute (`helpers/rateLimit.ts`: `windowMs: 60 * 1e3, max: 100`). Fine at Group scale.
- Domain without `chainId`: snapshot.js adds `chainId` only for Trust wallet (`sign/index.ts` lines 83-86), and the hub accepts either form (it checks only `name` and `version`). If WaaP refuses a domain without `chainId`, add `chainId: 11155111`. Wave 0 spike.

**Proposal creation:** Drupal prepares the `Proposal` message (types.ts lines 140-158): `type: 'basic'`, `choices: ['For','Against','Abstain']`, `start = timestamp`, `end = start + voting.period` (the sequencer requires `end - start === space.voting.period`), `snapshot` = a recent Sepolia block, `plugins` = JSON string, `privacy: ''`, `app` from config. The proposer's wallet signs; Drupal forwards.

Payment proposals carry `plugins.safeSnap` in the sx-monorepo shape: `{"safeSnap": {"safes": [{"network": "11155111", "realityAddress": "<module>", "multiSendAddress": "<…>", "umaAddress": null, "txs": [[{"to", "value", "data", "operation": "0", "nonce": "0"}]]}], "valid": true}}` (`apps/ui/src/helpers/safesnap/transactions.ts` `SafeSnapExecutionData`, `createSafeSnapExecution`). This shape is only for the Snapshot app's public record. Drupal's own record holds the module transaction and its hash.

**Hub sync and caching:**
- GraphQL `https://testnet.hub.snapshot.org/graphql`: `proposals(first, where:{space}, orderBy:"created", orderDirection:desc) { id title state start end snapshot quorum choices scores scores_total scores_state author plugins }`, `proposal(id)`, `votes(where:{proposal}) { voter choice vp created }`.
- Cache with Drupal cache tags `safe_governance:<id>`. Max-age 60 s while a proposal is open, permanent once `state=closed` and `scores_state=final`. Invalidate the tag on our own vote or proposal POST.
- Cron pulls only open proposals. Hub limit without a key is 100 requests/minute; with a key 200,000/month, sent as `x-api-key` [CITED: docs.snapshot.box/tools/api/api-keys]. Make the key optional config (`settings.php`), not code.

**Pass rule (single source in `PassRule`):** passed ⇔ `state == 'closed'` ∧ `scores_state == 'final'` ∧ `scores_total >= quorum` ∧ `scores[0] (For) > scores[1] (Against)`. Snapshot's own app counts quorum as `scores_total` for hub spaces, Abstain included (`sx-monorepo apps/ui/src/helpers/quorum.ts`, `getProposalCurrentQuorum`). The relayer uses the same rule (shared fixture tests on both sides).

### Pattern 5: The sponsor relayer (Q5)

**Code home:** a new local repo `repos/gas-sponsor-relayer` (name UNVERIFIED for availability), its own image on GHCR, not drupal.org. A Node service can't ship in a Drupal module. Only `gas_sponsor` (the client) goes to drupal.org. Licence: OQ-6.

**API (internal network only; bearer token shared with Drupal from env):**

| Endpoint | Does | Checks before sending |
|---|---|---|
| `GET /status` | address, balance per chain, cap and spend (day, month), pending | — |
| `POST /groups` | register a Group: `{chainId, safe, signature}` | `signature` is a Safe EIP-1271 signature over typed data `SponsorRegistration{relayer, chainId, safe, community}`; relayer calls `isValidSignature` on-chain. Drupal can't forge it |
| `POST /send/safe-exec` | `Safe.execTransaction(...)` | Safe registered; `gasPrice == 0`, `gasToken == 0`, `refundReceiver == 0`; if `operation == 1` then `to` ∈ {MultiSend, CreateCall, SignMessageLib}; `eth_call` simulation passes; cap |
| `POST /send/ens` | mint (testnet flag), approve, commit, wait, register | `owner` is a registered Safe; label rules; cap |
| `POST /send/reality/add` | `addProposal(proposalId, txHashes)` | module is the Safe's own (computed from the registered Safe; `isModuleEnabled`, `avatar()`); relayer calls the sequencer's `GET /scores/:proposalId` itself, then the hub must say `closed` and `final` |
| `POST /send/reality/answer` | `submitAnswer(qid, answer, 0)` with `value = minimumBond` | relayer fetches the hub proposal **itself**, applies the pass rule, checks the txHashes match the proposal's plugin, then picks the answer. Bond ≤ configured max |
| `POST /send/reality/execute` | `executeProposalWithIndex(...)` | module registered; `resultFor(qid) == 1`; cooldown elapsed (simulate) |
| background | `claimWinnings` + `withdraw`; fee-bump stuck txs; watcher (OQ-3) | — |

**Allowlist:** static (chainId, target, selector) tuples in a JSON file baked into the image (per-network addresses from the table above), plus per-Group targets (Safe, its module, its arbitrator) learned **only** through `POST /groups` and on-chain derivation. Selectors (computed with viem, matching the source constants): `execTransaction` `0x6a761202`, `deployModule` `0xf1ab873c`, `addProposal` `0x8dcd2661`, `executeProposalWithIndex` `0x14604b8c`, `submitAnswer` `0x77f325df`, `claimWinnings` `0x1101a0fd`, `withdraw` `0x3ccfd60b`, `createTemplate` `0x83bf4609`, ENSv2 `commit` `0xf14fcbc8`, `register` `0xcff3e7c2`, ERC-20 `approve` `0x095ea7b3`, MockUSDC `mint` `0x40c10f19`. Anything else → HTTP 403 with a logged refusal (criterion 5 test).

The relayer never calls Hats, Arbitrator or `enableModule` directly. Those run inside owner-signed Safe transactions (D-05: never `msg.sender` of a mint). Inner calls of a signed Safe tx aren't restricted by target (owners authorized them; payments go to arbitrary recipients). Only delegatecall targets are restricted.

**Cap:** count `gasUsed × effectiveGasPrice + value` per send (bonds count until reclaimed). Enforce a rolling 24-hour cap and a calendar-month cap. Check before sending with `estimateGas × maxFeePerGas + value`. Defaults are OQ-5. Stewards see both in `GET /status` through `gas_sponsor`.

**Nonce:** one serial queue per chain. Pending txs are stored in sqlite. On boot, reconcile with `eth_getTransactionCount(address, 'pending')`. If a tx isn't mined after ~12 blocks, resend with the same nonce and fees × 1.125 (nodes need at least a 10% bump), up to N times, then alert.

**Bond refund:** after `isFinalized(qid)`, call `claimWinnings(qid, [0x00…00], [relayer], [bond], [answer])` for a single-answer history (the docs say "history_hashes: Second-last-to-first … (Final one should be empty)"; RealityETH-3.0.sol lines 712-723), then `withdraw()` (`0x3ccfd60b`). With challenges, rebuild history from `LogNewAnswer` events.

**Key:** `SPONSOR_RELAYER_PRIVATE_KEY` env. In `provision-instance.yml`, a new step generates it with `K=0x$(openssl rand -hex 32)`, runs `echo "::add-mask::$K"`, and stores it with the existing `update_env` Coolify helper (lines 152-163). It's never printed, never in config. DDEV: generate once into a gitignored `.ddev/.env.relayer`. The address shows in `/status`.

**WAAP-F3 seam:** the PHP interface is intent-based ("sponsor setup", "sponsor exec", "start execution", "post answer", "execute", "register name"), not "send raw tx". A WaaP Gas Tank funds the user's own EOA, which then sends. An intent interface fits both backends.

**Hosting cost:** one more container per instance (node:24-alpine + viem; idle RSS about 60-120 MB, image about 150 MB) [ASSUMED: estimate, measure in Wave 1], a sqlite volume, and a `.ddev/docker-compose.relayer.yaml` service on desktop-dev.

### Pattern 6: Execution pipeline (GOV-04)

1. After `end`, **call `GET https://testnet.seq.snapshot.org/scores/<proposalId>`**, then read the hub until `state == 'closed'` and `scores_state == 'final'`. Apply the pass rule. Plain decisions stop here.
   - Nothing finalizes scores on its own. `scores_state` becomes `'final'` only when `updateProposalAndVotes()` runs after the end (`apps/sequencer/src/scores.ts@66f070d6f7` line 195: `scores_state: proposal.state === 'closed' ? 'final' : 'pending'`). It runs on a new vote (`writer/vote.ts` line 237) or on `GET /scores/:proposalId` (`src/api.ts` lines 56-70). No scheduler in `apps/sequencer/src` calls it.
   - Observed: `bloom-ballot-182c.eth` proposal `0xb2a3f2fba4445f4672c2b2151ba32675ca5e3144f22910205ea1b159300425f2` is `state: closed` with `scores_state: pending` and `scores: []` (hub, 2026-11-06).
   - The call waits until 60 s after `end` before computing (`FINALIZE_SCORE_SECONDS_DELAY = 60`, `scores.ts` lines 9 and 132-139). Call it at `end + 60 s`, retry with backoff, and don't hold an HTTP worker on it (queue item). Both Drupal's pipeline and the relayer's own check (`/send/reality/add`, `/send/reality/answer`) may call it; it's idempotent (returns `true` once final, line 123).
2. Passed payment: relayer `addProposal(proposalId, [txHash])`. `proposalId` is the hub id string, verbatim. The module asks Reality with `askQuestionWithMinBond(template, question, arbitrator, timeout, 0, nonce, minimumBond)` (RealityModuleETH).
3. Relayer `submitAnswer(qid, 0x…01, 0)` with `value = minimumBond`.
4. After `timeout` (finalized) and `cooldown`: relayer `executeProposalWithIndex(proposalId, txHashes, to, value, data, operation, 0)`. The module requires `resultFor == 1`, bond ≥ `minimumBond`, `finalizeTs + cooldown < now`, not expired, not executed (RealityModule.sol lines 327-397).
5. Drupal reads the receipt: status 1, a Safe `ExecutionFromModuleSuccess(module)` log from the Safe, and the Transfer log for ERC-20. Only then "Carried out".
6. Relayer reclaims the bond.

Hashes (RealityModule.sol v2.0.0):
- `txHash = keccak256(0x19‖0x01‖keccak256(abi.encode(0x47e79534…9218, chainId, module))‖keccak256(abi.encode(0x72e9670a…c2ad, to, value, keccak256(data), operation, nonce)))` (lines 11-21, 449-490), where `nonce` = index in `txHashes`.
- `question = proposalId ‖ 0xe2909f ("␟") ‖ lowercase-hex-no-0x(keccak256(abi.encodePacked(txHashes)))` (lines 402-411, 492-513).
- `questionId = keccak256(abi.encodePacked(keccak256(abi.encodePacked(uint256 template, uint32 0, question)), arbitrator, uint32 timeout, uint256 minimumBond, oracle, module, uint256 nonce))` (lines 415-436).
- Don't hand-roll trust: compute in PHP **and** cross-check with the module's own views (`getTransactionHash` `0x2b500041`, `buildQuestion` `0x39eafa6f`, `getQuestionId` `0xcc3b43b1`, `questionIds` `0xdc89a198`) over `eth_call`.

Template: `zodiac-module-reality/src/tasks/defaultTemplate.json`: `{"title": "Did the Snapshot proposal with the id %s pass the execution of the array of Module transactions with the hash 0x%s? … If this question was asked before the Snapshot proposal was resolved it should ALWAYS be resolved to INVALID!", "lang": "en", "type": "bool", "category": "DAO proposal"}`. Create it once per Reality instance (`createTemplate`, permissionless) and store the id in the network's third-party settings.

**Testnet values (recommendation):** `timeout` 600 s, `cooldown` 300 s, `expiration` 0 (valid forever; a non-zero value must exceed cooldown by ≥ 60 s, lines 118-121), `minimumBond` 0.001 ETH (1e15 wei). Reality refuses a zero bond (`require(msg.value > 0, "bond must be positive")`, RealityETH-3.0.sol line 211), so the minimum must be positive. The judge then needs about 15 minutes after the vote closes. See OQ-3 before fixing these.

### Pattern 7: Membership approval queue (D-05)

- `hook_group_relationship_insert()` / `_delete()` for plugin `group_membership` (Group 2.3.1) queue "add" / "remove" items when the member has a linked address. One member hat per address: skip if `isWearerOfHat`.
- Organizer page "Approve new members": select rows → one Safe tx to `MultiSendCallOnly` with `Hats.batchMintHats(uint256[], address[])` (`0x52a6b265`) for adds and `setHatWearerStatus(memberHat, wearer, false, true)` (`0xafaae55a`) for removes. That's allowed because the Safe is the hat's eligibility address (`Hats.sol` lines 354-365). `eligible=false, standing=true` burns the hat without marking bad standing, so a re-join can be minted later (lines 482-506).
- Owners sign through the Phase 21 flow; `SignatureVerifier` checks; the relayer sponsors `execTransaction`; Drupal confirms the receipt.
- A member who gets a hat after a proposal's `snapshot` block can't vote on that proposal (VP is read at that block). Say so in copy.

### Pattern 8: Ostrom 7 host-power check

Before setup and on the settings page, read and refuse if any is true: a host address (relayer address, configured host operator addresses) is a Safe owner; top hat wearer ≠ Safe; ENS owner ≠ Safe; `snapshot` text record set to anything but the Safe; space `admins` non-empty; module `owner()` ≠ Safe; arbitrator `owner()` ≠ Safe; any hat's eligibility or toggle ≠ Safe.

### Anti-patterns to avoid
- **Signing Snapshot typed data with an owner key and posting it as the Safe.** It fails: the hub calls the Safe's `isValidSignature`, which checks owner signatures over the **Safe-wrapped** hash.
- **Calling `addProposal` before the Snapshot vote closes.** The template says such questions must resolve INVALID.
- **Trusting the relayer's HTTP response as proof of execution.** GOV-04 requires a server-side receipt read.
- **Percent quorum written as a number.** Snapshot's `voting.quorum` is absolute.
- **`hats-protocol-single-vote-per-org` on testnets.** No subgraph for 11155111 or 84532.
- **MultiSendCallOnly for the setup batch.** CreateCall needs delegatecall; use MultiSend 1.4.1 there, CallOnly elsewhere.

## Don't Hand-Roll

| Problem | Don't build | Use instead | Why |
|---|---|---|---|
| Executing passed votes | Custom executor contract | Zodiac Reality module v2.0.0 | Audited; SafeSnap-compatible |
| Answer oracle and disputes | Custom oracle | Reality.eth 3.0 + reference `Arbitrator` | Bond escalation and arbitration solved; Phase 30 plugs in |
| Voter list | Drupal-side whitelist or `api` strategies | Hats + `hats-protocol-hat-id` | Host can't edit the voter list (Ostrom 7) |
| Module tx hash / question id | Trust PHP alone | PHP + module's own `getTransactionHash`/`getQuestionId` views | One mismatch makes a proposal unexecutable |
| Arbitrator deployment | Relayer deploys then transfers ownership | Safe delegatecall to `CreateCall.performCreate2` | The host never owns it, even briefly |
| Proxy deployment | CREATE from relayer | `ModuleProxyFactory.deployModule` inside the Safe batch | Deterministic address; owner set in initializer |
| Nonce and fee bumping | Ad hoc retries | viem account + one serial queue with persisted pending txs | Stuck-nonce bugs |
| Snapshot vote counting | Our own tally | Hub `scores`, `scores_total`, `scores_state` | Hub is the record |

**Key insight:** every on-chain authority (Safe, hats, module, arbitrator, ENS) must belong to the Safe from the first block. Any "deploy, then hand over" step briefly gives the host power and breaks Ostrom 7.

## Common Pitfalls

1. **Wrong hash signed for settings.** Owners must sign `SafeMessage{abi.encode(snapshotHash)}` under the Safe's domain. Test: a PHP unit vector computed with viem; a fork test calling `isValidSignature` on a forked Safe.
2. **Signature window.** Settings envelopes die 6 days after their `timestamp`. Collecting threshold signatures slowly fails. Rebuild the message and re-collect.
3. **Types JSON drift.** The sequencer matches `sha256(JSON.stringify(types))`. A reordered key gives `'wrong types'`. Pin the exact JSON in one PHP constant and test it against `hashedTypes.json`.
4. **Period mismatch.** `end - start` must equal `voting.period` exactly, else `'invalid voting period'`.
5. **Proposer rule at the snapshot block.** Validation runs at the proposal's `snapshot` block unless `useLatestBlock`. A just-minted proposer fails. Copy: "You can propose from the next block after your role is added", in plain words.
6. **Answer front-running and wrong answers with a 10-minute timeout.** Anyone can call `addProposal` with other txHashes for a real proposal id and answer "yes" with the minimum bond. If nobody challenges within `timeout`, it finalizes, and after `cooldown` anyone can execute and move the Safe's funds. A daily check can't catch that. See OQ-3.
7. **Top hat id race** (Pattern 1).
8. **Base Sepolia has no ENS.** The testnet hub resolves names and checks settings on Ethereum Sepolia (`DEFAULT_NETWORK`). A Base Sepolia Group's Safe must also exist at the same address on Ethereum Sepolia to sign its settings (same `SafeProxyFactory` initializer and salt on both chains; 1.4.1 addresses are identical on both). Votes still verify on `space.network` (84532). Phase 30 note.
9. **AbiEncoder limits.** SSA's encoder takes only `address, uint8, uint256, bytes32, bytes` (`AbiEncoder.php` lines 1-36 doc block). Phase 25 needs `string`, `bool`, `uint32`, `uint64` and dynamic arrays. Request R1.
10. **Receipt event differs.** Module execution emits `ExecutionFromModuleSuccess(module)`, not `ExecutionSuccess(txHash, payment)`, so Phase 21's `ReceiptVerifier::execution()` doesn't apply. Request R2.
11. **Hub indexing lag.** A vote accepted by the sequencer appears in GraphQL a little later. Show the sequencer receipt immediately ("Your vote is recorded").
12. **Sequencer rate limit by IP** (100/min). Many Groups on one instance share it. Queue and back off on HTTP 429.
13. **Scores never become final unless someone asks.** A closed proposal stays `scores_state: pending` until `GET /scores/:proposalId` is called (Pattern 6 step 1). If the pipeline only polls GraphQL, it waits forever.
14. **Space names must be ENSIP-15 normalized lowercase.** The sequencer refuses `'Invalid space id'` unless `ensNormalize(message.space) === message.space.toLowerCase()` (`ingestor.ts@66f070d6f7` lines 99-104). Slugify Group names (lowercase, hyphens, no spaces or confusables) **before** `makeCommitment`, because the registered label is permanent. Also set `message.from` to the EIP-55 checksummed address equal to the envelope's `address` (snapshot.js `sign()` does `getFormattedAddress`).

## Code Examples

### SafeMessage typed data for a settings signature (browser, vanilla JS)
```js
// Source: Safe 1.4.1 CompatibilityFallbackHandler.sol lines 14, 56-58, 77-80
const typedData = {
  types: {
    EIP712Domain: [{ name: 'chainId', type: 'uint256' }, { name: 'verifyingContract', type: 'address' }],
    SafeMessage: [{ name: 'message', type: 'bytes' }],
  },
  primaryType: 'SafeMessage',
  domain: { chainId: settings.chainId, verifyingContract: settings.safe }, // from drupalSettings, never literals
  message: { message: settings.snapshotHash }, // abi.encode(bytes32) == the 32 bytes themselves
};
const sig = await provider.request({
  method: 'eth_signTypedData_v4',
  params: [account, JSON.stringify(typedData)],
});
```

### Snapshot vote envelope (browser → Drupal → sequencer)
```js
// Source: snapshot.js src/sign/index.ts lines 40-51, 71-92; src/sign/types.ts lines 204-215
const types = { Vote: [
  { name: 'from', type: 'string' }, { name: 'space', type: 'string' },
  { name: 'timestamp', type: 'uint64' }, { name: 'proposal', type: 'string' },
  { name: 'choice', type: 'uint32' }, { name: 'reason', type: 'string' },
  { name: 'app', type: 'string' }, { name: 'metadata', type: 'string' } ] };
const domain = { name: 'snapshot', version: '0.1.4' };
// message comes from Drupal: {from, space, timestamp, proposal, choice, reason:'', app, metadata:'{}'}
const data = { domain, types, message };
const sig = await provider.request({ method: 'eth_signTypedData_v4', params: [account, JSON.stringify({
  types: { EIP712Domain: [{ name: 'name', type: 'string' }, { name: 'version', type: 'string' }], ...types },
  primaryType: 'Vote', domain, message })] });
await fetch(Drupal.url(settings.voteRoute), { method: 'POST', headers: { 'Content-Type': 'application/json',
  'X-CSRF-Token': settings.csrfToken }, body: JSON.stringify({ address: account, sig, data }) });
```

### Hat id from dotted form (PHP, mirrors score-api `HatIpToHex`)
```php
// Source: score-api src/strategies/strategies/hats-protocol-hat-id/index.ts lines 37-73
function hatIdToHex(string $dotted): string {
  $parts = array_map('intval', explode('.', $dotted));
  $hex = str_pad(dechex(array_shift($parts)), 8, '0', STR_PAD_LEFT);
  foreach ($parts as $p) { $hex .= str_pad(dechex($p), 4, '0', STR_PAD_LEFT); }
  return '0x' . str_pad($hex, 64, '0', STR_PAD_RIGHT);
}
```

### One command for Tom: throwaway wallet straight into CI secrets (D-02)
Run in your own terminal, not in a Claude pane. Nothing secret is printed. It refuses to overwrite an existing secret.
```bash
R=LocalNodes/os-knowledge-garden; gh secret list -R "$R" | grep -q '^SYNPRESS_SEED_PHRASE' && echo "SYNPRESS_SEED_PHRASE already set; reusing it" || { J="$(cast wallet new-mnemonic --json)" && jq -r '(.data // .).mnemonic' <<<"$J" | gh secret set SYNPRESS_SEED_PHRASE -R "$R" && openssl rand -base64 24 | gh secret set SYNPRESS_WALLET_PASSWORD -R "$R" && jq -r '(.data // .).accounts[0].address' <<<"$J" | gh variable set SYNPRESS_WALLET_ADDRESS -R "$R"; unset J; }; gh variable get SYNPRESS_WALLET_ADDRESS -R "$R"
```
Facts: `gh secret set` and `gh variable set` read the value from stdin when `--body` is omitted (gh 2.100.0 `--help`). `cast wallet new-mnemonic` prints JSON when JSON output is on; Foundry master wraps it as `{schema_version, success, data: {mnemonic, accounts[{address, private_key}]}}` (`crates/cli/src/json.rs`), older releases print `{mnemonic, accounts}`; the `(.data // .)` filter handles both. `--json` placement after the subcommand is [ASSUMED]; if it's rejected, `cast` exits non-zero and nothing is set. Needs Foundry (`foundryup`) on that machine; Docker is not to be used on the Mac. On macOS, `/bin/bash` 3.2 and zsh implement `<<<` with a short-lived temp file, so the phrase touches disk for an instant (it's never printed). Run it under bash ≥ 5.1, or accept that brief temp file.

If 21-46 Task 2 already created `SYNPRESS_*`, Phase 25 reuses that wallet (D-02 says it's the same wallet), and the command only prints the address.

## State of the Art

| Old approach | Current | When | Impact |
|---|---|---|---|
| Snapshot sequencer in `snapshot-labs/snapshot-sequencer` | `snapshot-labs/sx-monorepo/apps/sequencer` (live build `66f070d6f7`) | 2026 | Cite sx-monorepo for live behaviour |
| ENS v1 `ETHRegistrarController` (ETH payment, commit/reveal) | ENSv2 `ETHRegistrar` (explicit `owner`, ERC-20 payment, ERC-1155 names) | Sepolia v2 redeploy 2026-10-01; Snapshot reads v2 owners since 2026-09-22 | Registration code and costs change; owner can be the Safe from the start |
| Snapshot v1 UI SafeSnap plugin (`space.plugins.safeSnap.address`) | sx-monorepo reads `plugins.safeSnap.safes[].realityAddress` | 2025-2026 | Write the `safes[]` form |
| OZ Defender Relayer | retired 2026-07-01; OSS OpenZeppelin Relayer | 2025-2026 | Not an option |

## Requests to the orchestrator (D-12: changes inside SSA/GT, not done here)

| # | Module | Request | Needed by |
|---|---|---|---|
| R1 | SSA `Abi/AbiEncoder` (or the D-30 shared EVM package) | Add `string`, `bool`, `uint32`, `uint64`, and dynamic arrays (`bytes32[]`, `uint256[]`, `address[]`). Fallback: `safe_governance` ships its own encoder (duplication) | Waves 1-3 |
| R2 | SSA `ReceiptVerifier` | A generic "receipt status 1 and contains event X from address Y" check (module executions emit `ExecutionFromModuleSuccess`) | Wave 3 |
| R3 | SSA `SignatureVerifier` | Verify owner signatures over an arbitrary EIP-712 digest (SafeMessage), not only SafeTx | Wave 2 (settings), Wave 1 (registration) |
| R4 | GT `TreasuryTransactionProposeForm` / SSA | A service or alter hook that turns the T5 form values into `{to, value, data, operation}` without creating a `SafeTransaction` | Wave 3 |
| R5 | SSA execute button | Route "send" for a fully signed SafeTx to `gas_sponsor` (closes Phase 21's deferred "sponsored execute"), behind a setting | Wave 2 |
| R6 | — | **No registry change needed** if `third_party_settings` is accepted (above). Otherwise new `CONTRACT_SLOTS` | Wave 1 |

## Assumptions Log

| # | Claim | Section | Risk if wrong |
|---|---|---|---|
| A1 | `cast wallet new-mnemonic --json` accepts `--json` after the subcommand | Code Examples | Command errors; nothing leaks; use `cast --json wallet new-mnemonic` |
| A2 | WaaP accepts an EIP-712 domain without `chainId` | Pattern 4 | Add `chainId` to the domain (hub accepts it) |
| A3 | Relayer memory ~60-120 MB idle | Pattern 5 | Hosting estimate off |
| A4 | Gelato key/allowlist model and pricing | Alternatives | None (not chosen) |
| A5 | Using the hub proposal id verbatim as `proposalId` matches what Snapshot's app shows | Pattern 6 | Only the public-record display; our records are self-consistent |
| A6 | Threshold ≥ 2 Safe settings and a Safe-owned ENSv2 name work on the live hub | Q1 gaps | Wave 0 smoke run catches it; stop and go back to the orchestrator |
| A7 | drupal.org names `safe_governance`, `gas_sponsor` are free | Module shape | Pick other names before publishing |

## Open Questions (rulings for the orchestrator)

1. **OQ-1 Quorum as a percentage.** CONTEXT's example "Needs 30% of members to vote" can't be stored: Snapshot's `voting.quorum` is an absolute number, and the `quorum` plugin's `balance` mode calls a no-argument view, so it can't read `hatSupply(hatId)` (`utils.ts getQuorum`, sx-monorepo `apps/sequencer`). Options: (a) the organizer picks a number of votes ("At least 5 votes; your Group has 12 members today"); (b) Drupal stores a percentage and the Safe re-signs settings whenever membership changes. **Recommendation: (a).** (b) adds signatures to every approval batch, and in Phase 26 it would need a proposal each time.
2. **OQ-2 Admin hat.** Is the Safe-worn top hat the "admin" in D-13, or is a separate admin hat wanted? Recommendation: top hat = admin (member `<n>.1`, proposer `<n>.2`).
3. **OQ-3 (security) Wrong answers finalize in minutes.** With a 10-minute timeout, a malicious `addProposal` + "yes" answer can finalize and execute long before a daily check. Recommendation: the relayer also runs a **watcher** (every block or minute) on registered modules. It answers INVALID or "no" with double bond to any question that doesn't match a passed hub proposal with the same txHashes, and alerts organizers at once. The daily check stays as the organizer report (D-09). Also consider a longer judge timeout (1 hour) with fork tests for the short path. Bond escalation can drain the relayer up to its cap; past that, the Group Safe's arbitrator is the backstop.
4. **OQ-4 Relayer registration proof.** Accept the Safe-signed `SponsorRegistration` message (one extra signature at setup)? Without it, any Safe with valid owner signatures could get sponsored up to the cap.
5. **OQ-5 Cap defaults.** Suggest 0.05 Sepolia ETH per rolling day and 0.5 per month for testnet instances, configurable by env. Real-money funding is Tom's call (D-01).
6. **OQ-6 Relayer licence and repo name.** GPL-2.0-or-later to match the modules, or AGPL-3.0 for a network service? Repo under `LocalNodes/` or a neutral org? Publishing waits for Tom either way.
7. **OQ-7 Criterion 5 evidence for WaaP.** Synpress drives MetaMask only, and `siwe_login_waap` is unreleased (TM-54). Proposal: the CI judge proves zero-ETH voting with a second MetaMask account derived from the same seed (balance asserted 0); the WaaP-email part is shown in the manual unaided walkthrough with a fresh WaaP email account on the dev site.
8. **OQ-8 Judge timing.** The live judge needs voting period + 60 s score finalization (`GET /scores/:id`) + timeout + cooldown, plus set-up, in one CI job (45-minute limit in 21-46). Suggest period 10 min, timeout 600 s, cooldown 300 s for the judge Group only: about 27 minutes after the proposal is created. If OQ-3 leads to a longer timeout, the judge needs a longer job limit or a two-job split (vote job, then an execute job that resumes from recorded state).
9. **OQ-9 Snapshot API key.** Optional per instance. Whose wallet owns it? Not needed for the judge.

## Environment Availability

| Dependency | Required by | Available (desktop-dev) | Version | Fallback |
|---|---|---|---|---|
| Node.js | relayer, tooling | ✓ | 24.21.0 | — |
| npm | relayer | ✓ | bundled | — |
| PHP | module unit tests | ✓ | 8.3.6 | DDEV web container |
| composer | modules | ✓ | present | — |
| docker / ddev | relayer service, forks, Drupal | ✓ (not used by this research) | present | — |
| jq, openssl, gh | key generation, CI | ✓ | jq 1.7, gh 2.100.0 | — |
| cast / anvil / forge | forks, Tom's command | ✗ on host | — | Foundry image pinned in 21-39 (`ghcr.io/foundry-rs/foundry:v1.8.6@sha256:4a16…2464`); Tom installs Foundry on the machine where he runs the one command |
| Sepolia RPC | everything | ✓ publicnode (rate-limited `getLogs` ranges: use ≤ 2,000 blocks) | — | Provider key from 21-39 |
| Testnet hub, sequencer, score API | votes | ✓ live | sequencer `0.1.3#66f070d` | — |

**Missing with no fallback:** none. **Missing with fallback:** Foundry on the host (use the pinned image on desktop-dev; Tom installs it locally for his command).

## Validation Architecture

### Test frameworks

| Component | Framework | Config | Quick run | Full suite |
|---|---|---|---|---|
| `safe_governance`, `gas_sponsor` | PHPUnit (Unit, Kernel, Functional) in DDEV, Phase 21 pattern | module `tests/`, core `phpunit.xml` | `ddev exec vendor/bin/phpunit -c html/core html/modules/contrib/safe_governance/tests/src/Unit` | `ddev exec vendor/bin/phpunit -c html/core --group safe_governance,gas_sponsor` |
| Standards | phpcs (Drupal, DrupalPractice), phpstan | module dirs | `ddev exec vendor/bin/phpcs --standard=Drupal,DrupalPractice <module>` | + `vendor/bin/phpstan analyse <module>` |
| Relayer | `node:test` | `package.json` `"test": "node --test"` | `npm test -- --test-name-pattern=allowlist` | `npm test` (unit) + `npm run test:fork` (21-39 forks) |
| Fork integration | anvil forks of Sepolia / Base Sepolia at pinned blocks (21-39 `fork.sh`) | `tests/e2e/fork/forks.json` | `bash tests/e2e/fork/fork.sh up ethereum_sepolia` then `npm run test:fork` | both networks |
| Live judge | Synpress 4.1.2 + Playwright (21-45/46), CI only | `tests/e2e-live/` | — | `workflow_dispatch` of the nightly job with a governance spec |
| Accessibility | `@axe-core/playwright` 4.13.0 | `tests/a11y/playwright.config.ts` | `npm run test:a11y -- --grep governance` | `npm run test:a11y` |
| Canned hub/RPC | Guzzle `MockHandler` (PHP) and a local stub server (relayer) with fixtures captured from live reads | `tests/fixtures/` | in unit/kernel runs | — |

Fixture rule: expected hashes (Snapshot Space/Vote/Proposal digests, SafeMessage digest, Reality txHash, question string, questionId, hat ids, MultiSend payload, ENS commitment) are produced once by a pinned viem script and committed with the script and inputs. PHP and relayer tests compare against the same JSON. A fork test cross-checks against the module's own views.

### Requirement → test map

| Req / criterion | Behaviour | Type | Automated command | File exists? |
|---|---|---|---|---|
| GOV-01 / C2 | Settings JSON has hat strategy, `basic` validation, absolute quorum, period, `admins: []`, `network "11155111"` | unit | `phpunit --filter SettingsBuilderTest` | ❌ Wave 0 |
| GOV-01 / C2 | SafeMessage digest over Snapshot Space hash equals fixture; owner sigs sorted and concatenated | unit | `phpunit --filter SafeMessageDigestTest` | ❌ Wave 0 |
| GOV-01 / C2 | Forked Safe `isValidSignature(snapshotHash, sigs)` returns `0x1626ba7e` | fork | `npm run test:fork -- --test-name-pattern=settings-1271` | ❌ |
| GOV-01 / C2 | Live: Safe-owned ENSv2 name + settings accepted (threshold 2) | live smoke | Wave 0 manual-scripted run, hashes recorded | ❌ |
| GOV-01 / C1 | Join queues add; leave queues remove; one hat per address | kernel | `phpunit --filter MembershipQueueTest` | ❌ |
| C1 | Mint batch encodes `batchMintHats`; remove encodes `setHatWearerStatus(...,false,true)`; relayer never `msg.sender` of Hats | unit + relayer unit | `phpunit --filter HatsCodecTest`; `npm test -- --test-name-pattern=no-direct-hats` | ❌ |
| GOV-02 / C3 | Setup batch: CreateCall delegatecall, setRealitio, deployModule initializer, enableModule, hats; predicted addresses equal fork results | unit + fork | `phpunit --filter SetupPlannerTest`; `npm run test:fork -- --test-name-pattern=setup` | ❌ |
| GOV-02 | Module tx hash, question string, questionId equal fixtures and the module's views on a fork | unit + fork | `phpunit --filter RealityCodecTest` | ❌ |
| GOV-03 / C4 | Proposal list, page, vote flow render from canned hub data; badges Open/Passed/Didn't pass/Carried out | functional | `phpunit --filter GovernancePagesTest` | ❌ |
| C4 | axe WCAG 2.2 AA, zero serious/critical, every state | a11y | `npm run test:a11y -- --grep governance` | ❌ |
| C4 | Unaided tester walkthrough + keyboard/screen-reader pass | manual-only | Tom's walkthrough log | — |
| GOV-04 / C6 | "Carried out" only after receipt with `ExecutionFromModuleSuccess`; failed or missing receipt keeps "waiting" | kernel | `phpunit --filter ModuleReceiptTest` | ❌ |
| GOV-04 / C6 | Pass rule fixtures (quorum met/missed, tie, Abstain counts to quorum) | unit (PHP + relayer) | `phpunit --filter PassRuleTest`; `npm test -- --test-name-pattern=pass-rule` | ❌ |
| GOV-04 / C6 | After `end + 60 s` the pipeline calls the sequencer's `GET /scores/:id`, retries while `scores_state` is `pending`, and never asks the Reality question before `final` | kernel (canned sequencer + hub) | `phpunit --filter FinalizeScoresTest` | ❌ |
| C6 | Live judge: proposal passes and executes from the Safe through the module; hashes recorded | live (Synpress, CI) | workflow_dispatch | ❌ |
| UX-01 / C5 | Vote route forwards a member-signed envelope; refuses `from` ≠ member address, wrong space, wrong types | kernel | `phpunit --filter VoteForwardTest` | ❌ |
| C5 | Zero-ETH account votes and the execution completes (relayer pays) | live (Synpress second account) | in judge spec | ❌ |
| GAS-01 / C5 | Non-allowlisted target or selector → 403; planted violation proves the guard fires | relayer unit | `npm test -- --test-name-pattern=allowlist` | ❌ |
| GAS-01 | Cap refuses over-budget send; balance and cap shown to stewards | relayer unit + PHP functional | `npm test -- --test-name-pattern=cap`; `phpunit --filter StewardStatusTest` | ❌ |
| GAS-01 | Registration needs a valid Safe 1271 signature; forged → refused | fork | `npm run test:fork -- --test-name-pattern=registration` | ❌ |
| GAS-01 | Key never in PHP config or logs; no literal addresses outside registry/config/tests (planted violation) | guard | `phpunit --filter NoLiteralAddressesTest`; shell gate in `web3-gates.yml` | ❌ |
| D-09 | Wrong-answer check: mismatch between `getBestAnswer` and hub result alerts organizers | kernel | `phpunit --filter WrongAnswerCheckTest` | ❌ |
| C7 / Ostrom 7 | Host-power check refuses a host owner, admin, ENS owner, hat wearer | kernel | `phpunit --filter HostPowerCheckTest` | ❌ |
| D-10 | Base Sepolia: same flow on a Base Sepolia fork with registry entry `base_sepolia` (Reality `0x86b6…91CB`) | fork | `npm run test:fork -- --network base_sepolia` | ❌ |

### Sampling rate
- **Per task commit:** the touched module's unit filter + relayer `npm test` (under 30 s each).
- **Per wave merge:** full PHPUnit groups, relayer unit + fork suite, phpcs/phpstan.
- **Phase gate:** all of the above green, a11y green, the live judge evidence file present, before `/gsd-verify-work`.

### Wave 0 gaps
- [ ] Fixture generator script (viem 2.57.10) and committed vectors.
- [ ] `tests/src/Unit` skeletons for each codec; Guzzle `MockHandler` helpers (copy Phase 21's pattern).
- [ ] Relayer repo with `node:test`, stub hub server, fork harness hooked to 21-39's `fork.sh`.
- [ ] Guard tests with planted violations (allowlist, literal addresses).
- [ ] Live smoke script for the Q1 gaps (Safe threshold 2, Safe-owned ENSv2 name, settings accepted).

## Security Domain

### Applicable ASVS categories

| Category | Applies | Control |
|---|---|---|
| V2 Authentication | yes | SIWE login (siwe_login); vote route requires a session and `from` = linked address |
| V3 Session | yes | Drupal sessions; CSRF tokens on vote and proposal routes |
| V4 Access control | yes | Group permissions for organizers; relayer bearer token; relayer allowlist + registration |
| V5 Input validation | yes | Envelope schema (exact types), address checksums (`Address` value object), integer bounds for quorum and period |
| V6 Cryptography | yes | keccak via `kornrunner/keccak`, ECDSA recovery via SSA's existing path, viem in relayer; never hand-roll |
| V7 Errors and logging | yes | No key or token in logs; relayer refusals logged with reason |

### Threats (proposed THREAT-MODEL rows, starting at TM-58; the orchestrator reconciles)

| Pattern | STRIDE | Mitigation |
|---|---|---|
| Compromised Drupal drives the relayer to arbitrary targets | Elevation | Static allowlist in the image; per-Group targets only via Safe-signed registration; planted-violation test |
| Gas drain through valid but useless sends | DoS | Rolling-day and month caps; simulation before send |
| Relayer key leak | Information disclosure | Env secret only, masked in CI, never in PHP or config export |
| Wrong or malicious Reality answer finalizes | Tampering | Relayer checks the hub before answering; watcher challenges (OQ-3); daily organizer report; Safe-owned arbitrator; host answer carries no special weight |
| Host mints or removes hats | Elevation | Mints only inside owner-signed Safe txs; relayer has no Hats selectors |
| Settings changed by one person | Tampering | No admins; controller = Safe; Phase 26 tightens further |
| Vote spoofing via Drupal | Spoofing | Hub verifies the member's signature; Drupal can't sign |
| Envelope replay | Tampering | Hub dedupes by message hash (`doesMessageExist`) and the timestamp window |

## Recommended plan breakdown (sketch) and dependencies

| Wave | Plans (rough days) | Waits on |
|---|---|---|
| 0 | Fixtures + test skeletons + guard tests (0.5); live Q1 smoke on Sepolia with the operator wallet and a funded relayer key: Safe threshold 2, ENSv2 name owned by the Safe, settings accepted (0.5, includes `checkpoint:human-action` for Tom's one command and faucet funding) | 21-39 forks; 21-45/46 secrets (or the one command) |
| 1 | Relayer container: API, allowlist, registration, cap, nonce queue, bond reclaim, hub check, watcher; Dockerfile; compose + DDEV service; provisioning key step (2.5). `gas_sponsor` module + steward status (1). `safe_governance` codecs, hub client, typed data, third-party settings, entities (1.5) | 21-38 (shared EVM package), registry (done), R1 ruling |
| 2 | Organizer setup flow: settings form (nothing preselected), setup batch, ENS, settings signatures, host-power check (2). Membership queue + mint/remove batches (1.5) | 21-34 `SignatureVerifier`, 21-13 `ReceiptVerifier`, R3, R5 |
| 3 | Proposals: list/page/vote per UI-SPEC delta, create (payment via T5 + plain decision), vote and proposal JS, hub sync and cache, execution pipeline, receipt check, daily check + organizer mail (2.5) | 21-23 T5 form, D-26 drafts, R2, R4; Phase 19 beta9 for "Connect a wallet to vote"; UI-SPEC delta + Tom's canvas review |
| 4 | a11y + manual pass; Synpress judge spec on live Sepolia; Base Sepolia fork run; threat-model rows; READMEs, phpcs/phpstan; evidence file with hashes (1.5) | 21-46 CI workflow; Tom's push decision |

**Total: about 13 days, against a 7-day roadmap budget.** The relayer alone is about 2.5 days, and ENSv2, the Safe-message settings flow and the execution pipeline are each their own piece. Say so to the orchestrator; parallel lanes (relayer vs. Drupal codecs) shorten the calendar time, not the effort.

**Judge funding (Q7):** the operator wallet needs about 0.05 Sepolia ETH (Safe deploy plus Phase 21 runs). The CI relayer key needs about 0.05 Sepolia ETH (setup tx, mint batch, addProposal, bond 0.001, execute, claim). Both come from a faucet (21-LIVE-CHECK "Getting test ETH"), as a Tom step. ENS payment is mock USDC minted by the relayer. **Where hashes go:** the judge prints tx hashes (no secrets) in the job summary; the executor copies them into `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-JUDGE.md` with Blockscout links and the server-side receipt result.

## Sources

Provenance: every `path@commit lines` citation in this file is a read made in this session (clone, `gh api` contents at that ref, or `git show` on the read-only `repos/*` branches), and every "live" value is a read-only call made on 2026-11-06. These count as `[VERIFIED: <path@commit>]`. Items in the Assumptions Log are `[ASSUMED]`. Items under Secondary are `[CITED]`. The proposal and vote checks quoted from the old `snapshot-sequencer` repo also exist at the live commit: `writer/proposal.ts@66f070d6f7` lines 75 (`'space is using a non-premium network'`) and 144-146 (`isValidPeriod` / `'invalid voting period'`), `writer/vote.ts@66f070d6f7` line 111 (`'no voting power'`).

### Primary (HIGH)
- `snapshot-labs/sx-monorepo@66f070d6f7` `apps/sequencer/src/{ingestor.ts, writer/settings.ts, helpers/utils.ts, helpers/provider.ts, helpers/rateLimit.ts}`; `apps/ui/src/helpers/{quorum.ts, safesnap/transactions.ts, safesnap/strategies.ts}`, `apps/ui/src/networks/offchain/plugins.ts`
- `snapshot-labs/snapshot-sequencer@f5778892` (pre-move copy, same logic)
- `snapshot-labs/snapshot.js@6ebeb614` `src/verify/evm.ts`, `src/utils.ts`, `src/utils/ens.ts`, `src/networks.json`, `src/sign/{index.ts,types.ts}`, `src/schemas/space.json`, `src/constants.json`
- `snapshot-labs/score-api@58d87767` `src/strategies/strategies/hats-protocol-{hat-id,hat-ids,single-vote-per-org}`, `src/strategies/validations/basic`
- `gnosisguild/zodiac@b7988c0e` `src/contracts.ts`; `gnosisguild/zodiac-module-reality` tag v2.0.0 (`95e1251e`) `contracts/RealityModule*.sol`, `src/tasks/defaultTemplate.json`; `gnosisguild/zodiac-core@b5fad243` `contracts/factory/ModuleProxyFactory.sol`
- `Hats-Protocol/hats-protocol@cccb71a0` `src/Hats.sol`, `src/Interfaces/IHats.sol`
- `RealityETH/reality-eth-monorepo@40b9886a` `packages/contracts/{chains/deployments/11155111,84532, development/contracts/Arbitrator.sol, flat/RealityETH-3.0.sol, bytecode/Arbitrator.bin}`; deployments commit `b2fe200b3e`
- `safe-global/safe-deployments@ca9cb0d2d5` `src/assets/v1.4.1/*.json`; `safe-global/safe-smart-account` tag v1.4.1 (`bf943f80`) `contracts/handler/*`
- `ensdomains/contracts-v2@07e55a05` `contracts/src/registrar/{ETHRegistrar.sol, interfaces/IETHRegistrar.sol}`, `deployments/sepolia/*.json`; `ensdomains/bigname@13da57b9` `docs/sepolia-deployment.md`
- `foundry-rs/foundry` master `crates/cast/src/cmd/wallet/mod.rs`, `crates/cli/src/json.rs`
- `drupal/drupal` 10.6.x `core/lib/Drupal/Core/Config/Entity/ConfigEntityType.php`
- Live reads 2026-11-06: testnet hub GraphQL (`spaces`, `messages`, `proposals`, `networks`), `testnet.seq.snapshot.org`, `score.snapshot.org/api/scores`, Sepolia/Base Sepolia/mainnet `eth_getCode`/`eth_call`/`getStorageAt` via publicnode
- In-repo: `repos/safe_smart_accounts@21-real-reads` (`14137a3`), `repos/group_treasury@21-real-reads` (`5df7a87`), `repos/siwe_login` `origin/waap-connector` (`a5e8d60`), `localnodes_web3/config/install/safe_smart_accounts.network.ethereum_sepolia.yml`, `.github/workflows/provision-instance.yml`, Phase 21 plans 21-39..46

### Secondary (MEDIUM)
- [Snapshot API keys](https://docs.snapshot.box/tools/api/api-keys)
- [WaaP sign messages](https://docs.waap.human.tech/for-apps/sign)
- [OpenZeppelin Relayer docs](https://docs.openzeppelin.com/relayer)
- [OpenZeppelin Defender sunset FAQ](https://www.openzeppelin.com/news/defender-sunset-faq), [announcement](https://www.openzeppelin.com/news/doubling-down-on-open-source-and-phasing-out-defender)

### Tertiary (LOW)
- [KeeperHub comparison](https://keeperhub.com/compare/defender) (competitor source, not relied on)

## Metadata

**Confidence:**
- Q1 verdict: HIGH (source at the live commit plus observed acceptances; two named gaps closed by Wave 0).
- Contract addresses and signatures: HIGH (official deployment files + live bytecode).
- Snapshot strategy and validation: HIGH (source + live score-api call).
- Relayer design: MEDIUM (design; standard parts).
- Plan size: MEDIUM.

**Research date:** 2026-11-06. **Valid until:** about 2026-11-20 for the hub and ENSv2 facts (both moved in the last two months); about 2026-12-06 for contract facts.
