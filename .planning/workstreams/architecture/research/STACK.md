# Stack Research: Architecture for every kind of group (milestone A1.0)

**Domain:** Drupal 10 / Open Social 13 community-site distribution with an opt-in web3 layer (kinds of group, roles, per-group features, Community Safe, public consensus record, funding rounds, directory, sharing public pages between sites)
**Researched:** 2026-11-24 (read-only; no product code, no transactions, no accounts)
**Confidence:** MEDIUM. Package versions, licences and repo facts are verified this run. Three behaviours are not: WaaP typed-data signatures, EAS on the chosen network, and how Open Social behaves with ggroup or group_permissions. Each is a named spike in section 11.

**Mode:** ecosystem plus comparison, scoped to eight target areas. Existing validated capabilities in `.planning/PROJECT.md` were not re-researched.

**Process note:** the `research-plan` / `classify-confidence` / `research-store` seam was not run. Its cache writes land outside this milestone's one permitted output path. Confidence is therefore tagged by hand with the legend below.

## Legend

| Tag | Meaning |
|-----|---------|
| **V** | Verified this run against a primary source (URL in Sources, keys in brackets, e.g. [DO-REL]). Meets the gate's VERIFIED. |
| **F** | On file in the repo with a path (and line where given); not re-run this run. Also meets the gate's VERIFIED (file:line), one level below V in strength. |
| **U** | UNVERIFIED. A spike (section 11) or a phase research step must settle it. Never cite as fact. |
| **Layer** | `core` = works with `WEB3_ENABLED=false` (A9). `web3` = lives in `localnodes_web3` or its modules and runs only when web3 is on. |

Where the owner has not ruled, the entry gives a recommendation and the alternative. Nothing here is a decision.

## 0. Headline findings (read these first)

1. **Most of the end state needs no new library.** The PHP stack already holds the needed pieces: `kornrunner/keccak` 1.1.0, `simplito/elliptic-php` 1.0.12, `brick/math` 0.17.2, `web-token/jwt-library` 4.2.5, `firebase/php-jwt` 7.2.1, `symfony/http-client`, `drupal/address` 2.0.6 (lock). The Node relayer already has `viem`. The additions are small extensions to our own modules (EIP-712 hasher, Safe owner/approveHash encoders, anchor adapter, directory entities, public manifest) plus a few pinned external contracts. **F:** `composer.lock`, `composer.json`; **V:** relayer `package.json` shows `viem 2.57.10` only [GH-RELAYER].
2. **One Drupal group type plus per-group kind data beats a group type per kind.** Open Social 13.1.0 ships one real group type, `flexible_group` (`social_group_secret` is a deprecated stub "kept for the upgrade path from Open Social 12.x", V [OS-SECRET]). Our custom code mentions `flexible_group` 273 times across 65 files (`git grep -c`, 2026-11-24, includes tests and comments), and the pinned contrib ties to it (F: `SOURCES-SWEEP-1124.md` section B). Subgroup (the tree module) cannot nest a type inside itself (V, [SUBGROUP-SRC]). ggroup can (V, [GGROUP-SRC]).
3. **Group 2.3.2 is frozen by Open Social.** Both 13.1.0 and the 14.0.0 tag (2026-11-23) require `drupal/group` exactly `2.3.2` [OS-COMPOSER]. Group 3.3.5 and 4.0.0-alpha3 are not reachable until Open Social moves. Plan on Group 2.x APIs only.
4. **Drupal 10 reaches end of life on 2026-12-09, 15 days from now** [DRUPAL-EOL]. Open Social 14.0.0 still requires core `^10.6.19` (V, [OS-COMPOSER]). `search_api_solr` 4.4.0 and Group 4 need Drupal 11 (V, [DO-REL]). This is outside the eight areas, but every later phase inherits it. Raise it with the chief as a cross-milestone risk.
5. **EAS is not in the official deployments for Gnosis Chain** (V, [EAS-README], [EAS-DEPLOY-DIR]). `NETWORK-CHOICE-1112.md` names Gnosis the first choice and never checked EAS. The anchor must therefore be an adapter: EAS where it is officially deployed, plain calldata everywhere. Wording matters: "not in the official list", not "does not exist" (U: whether a third-party EAS exists on Gnosis).
6. **Nested Safe ownership is not supported by our PHP verifier today.** `safe_smart_accounts` `SignatureVerifier::assertRecovers()` accepts only 65-byte EOA signatures with v of 27, 28, 31 or 32. It rejects `v == 0` (contract signature) and `v == 1` (approved hash) as `bad_signature` (V, [SSA-SIGV]). `siwe_login`'s verifier likewise accepts only a 65-byte (130 hex) EOA signature (V [SIWE-SIGV]; it also has a `ContractWalletNotSupportedException` class, [SIWE-TREE]). A group Safe that owns the Community Safe needs the `approveHash` path (recommended) or EIP-1271 contract signatures.
7. **WaaP supports `eth_signTypedData_v4` and `personal_sign` per its docs, but the docs do not say the signature is ecrecover-verifiable** (V that the docs are silent, [WAAP-SIGN]). The sign-in verifier is EOA-only and WaaP login runs through it (F: `.planning/PROJECT.md` key decisions row 120). So EOA behaviour is likely. EIP-712 through WaaP is UNVERIFIED until spike S1.
8. **The directory, group kinds and hub pull need no web3 and no new contrib.** They are `core` additions. Everything touching wallets, Safes, Hats, EAS and rounds is `web3`.

## 1. Compatibility baseline (applies to every area)

| Package | Pinned now | Newest relevant | Notes | Tag |
|---------|-----------|-----------------|-------|-----|
| Drupal core | 10.6.21 (lock) | 10.6.x; D10 EOL 2026-12-09 | Open Social 14.0.0 needs `^10.6.19` | V [DRUPAL-EOL], [OS-COMPOSER] |
| Open Social | `~13.1.0` | 14.0.0 (tag 2026-11-23, no GitHub release) | 14.0.0 keeps `group 2.3.2`, `flexible_permissions 2.0.1`, PHP `^8.3` | V [OS-COMPOSER] |
| drupal/group | 2.3.2 | 2.3.2 (2.3.x-dev 2026-09-10) | Group 3.3.5 (`^10.3 \|\| ^11`) and 4.0.0-alpha3 (`^11.4 \|\| ^12`) exist; blocked by Open Social | V [DO-REL] |
| search_api_solr (GPL-2.0-or-later, Drupal.org policy) | 4.3.10 (lock) | 4.3.14 (2026-08-11, `^10.6 \|\| ^11`); 4.4.0 (`^11.3` only) | No area here needs a bump. `composer.json` patches this module with `composer-exit-on-patch-failure`, so any bump must re-roll `patches/search-api-solr-log-without-text.patch`. 4.4 waits for D11 | V [DO-REL]; F `composer.json` |
| ai_vdb_provider_qdrant | dev-1.0.x | 1.3.3 (2026-07-25) | 1.0.x, 1.2.x, 1.3.x all supported | V [DO-REL] |
| Qdrant server (Apache-2.0) | v1.13.2 (compose) | v1.20.2 (2026-11-16) | Granular JWT keys need 1.9.0 or later, so 1.13.2 already has them | V [QDRANT-REL], [QDRANT-SEC] |
| Safe contracts | 1.4.1 L2 (canonical on all 9 candidate chains) | v1.5.0 (2025-07-03) | Do not move to 1.5.0 in this milestone: Zodiac, Hats and our verifier are built and pinned on 1.4.1 | F `NETWORK-CHOICE-1112.md`; V [SAFE-REL] |
| viem (relayer) | 2.57.10 | 2.58.6 | protocol-kit 8.0.11 needs only `viem ^2.52.2` | V [NPM] |

## Recommended Stack

### Core Technologies, by target area

#### Area 1. Group kinds and templates (layer: core)

| Technology | Version | Purpose | Why | Maturity / licence | Tag |
|------------|---------|---------|-----|--------------------|-----|
| Open Social `flexible_group` (one group type) | 13.1.0 | The only group type carrying all kinds | Every group today is this type (`social_group_secret` is a deprecated stub, V [OS-SECRET]); only 1 comparison against the type name exists in our code; the fund relation and manager role are built on it | Stable; GPL-2.0-or-later | F A1 in `MILESTONE-ASSUMPTIONS.md`; V [OS-TREE] |
| Open Social `field_group_type` plus vocabulary `group_type` (term with icon) | in 13.1.0 | Carrier for "label to shape" mapping | Already an entity reference on `flexible_group` to taxonomy `group_type`. Our `kind` or template key can hang off the term or a config entity, so the form shows what people call themselves | Stable | V [OS-FLEX-CONFIG] |
| New config entity `localnodes_platform.group_template.*` (ours) | n/a | Per-kind template: roles, features, defaults, wording | Mirrors the existing `localnodes_platform.community_template.*` (schema plus `group_template: null` placeholder already on main). Config in `config/install`, no update hooks (CLAUDE.md) | Ours | V file `localnodes_platform.schema.yml:17-63`, `community_template.market.yml` |
| `hook_social_group_types_alter` / `hook_social_group_hide_types_alter` / `hook_social_group_settings_alter` | 13.1.0 | The extension points if a second type is ever needed | Documented in `social_group.api.php`. No module of ours implements them | Stable | V [OS-API] |
| Landing-tab registry `*.group_landing_tabs.yml` with `alterInfo('group_landing_tabs')` | 13.1.0 | Gate which tabs (library, events, decisions, fund, shop) a group shows | Plugin manager with an alter hook and `membership` visibility per tab. A per-group feature list can filter it | Stable | V [OS-TABS] |
| `drupal/group_permissions` | 2.0.0-rc4 (2026-09-29), GPL-2.0-or-later | Candidate for the "advanced path" (U8): per-group permission overrides | README: "lets selected groups use their own permissions without requiring additional group types or duplicate group roles". Requires `group ^2.0 \|\| ^3.0`, core `^10 \|\| ^11`. Off until enabled per group type | RC. Compatibility with Open Social's insider/outsider roles is U (spike S2) | V [GP-README], [DO-REL] |

Recommendation (owner-open, G7 and kinds are his): keep one group type. Store per-group `kind`, template id and enabled-feature list as fields on the group. Enforce features in one access service plus the tab alter hook. Treat `group_permissions` as an optional spike for the advanced path only, not core.

Why not one Drupal group type per kind: each type needs its own 11 role configs (the `flexible_group` install ships 11 `group.role.flexible_group-*` files, including member, group_manager, outsider, anonymous, verified and three "insider" roles; `admin-insider` is `scope: insider` mapped to the site role `administrator`, V [OS-FLEX-CONFIG]; the `cm` and `sm` insiders are by name only, U), its own relationship types for membership, event and topic content, its own fields and displays (V [OS-FLEX-CONFIG]). Our fund relation (`social_group_treasury.install:48`) and manager-role construction (`MembershipQueue.php:182`) are `flexible_group`-only (F sweep). Cost is under-counted if "extra types" looks cheap.

**Nesting (G7, parked, only placed):**

| Technology | Version | Fit | Why | Maturity / licence | Tag |
|------------|---------|-----|-----|--------------------|-----|
| `drupal/ggroup` (graph) | 2.0.0-rc5 (2026-09-03) for Group 2.x | Fits one-type nesting | `composer.json` requires `drupal/group ^2.0`. The constraint validator blocks only "own subgroup" and cycles; the deriver makes one `Subgroup (type)` relation per group type, so `flexible_group` can contain `flexible_group` | RC, actively maintained, GPL-2.0-or-later | V [GGROUP-SRC], [GGROUP-PAGE] |
| `drupal/subgroup` (tree) | 2.1.0 (2025-01-15) for Group 2.x | Does not fit | Nested-set depth/left/right stored on the **group type**. `doAddLeaf` throws "Cannot use a group type that already has groups as a leaf". A type has one fixed tree position | Stable, "Minimally maintained" | V [SUBGROUP-SRC], [SUBGROUP-PAGE] |

Neither has Open Social integration. Open Social 13.1.0 and 14.0.0 do not require either in `composer.json`; `'subgroup'` appears only in the module list of kernel-test base classes, with no `.module` or `.yml` reference (V [OS-COMPOSER], [OS-CODE-SEARCH]). Do not install either in this milestone. When G7 unpark: ggroup 2.0.x plus spike S3 (stream, membership lists, notifications, AI assistant scope). Subgroup's role inheritance would be wanted but its type tree rules it out.

#### Area 2. Roles: Drupal roles versus Hats (layers: core for Drupal roles; web3 for Hats)

| Technology | Version | Purpose | Why | Maturity / licence | Tag |
|------------|---------|---------|-----|--------------------|-----|
| Drupal Group roles (per group type) plus site roles (insider/outsider mirrors) | Group 2.3.2 | Source of truth for permissions and for sites with web3 off | A9: web3-off sites must work; Hats reads are RPC-dependent and cannot sit on every page-render permission check. Roles are per type, so kind-specific *named* roles are labels over a few capability roles | Stable | F A8, A9; V [OS-FLEX-CONFIG] |
| Membership field `field_affiliation_function` (label "Function", field type `string`) on `group_membership` | 13.1.0 | Free-text role label already on every membership | Existing carrier for "Treasurer", "Vendor" labels without new Group roles | Stable | V [OS-FLEX-CONFIG] (file list) |
| Hats Protocol v1 core (`0x3bc1…d137`, same bytecode on 9 chains) | v1 (release 11 Jul) | On-chain mirror of roles; Snapshot voting weight source | Already called by `HatsCodec` (`mintTopHat`, `createHat`, `mintHat`, `batchMintHats`, `setHatWearerStatus`, `isWearerOfHat`, `lastTopHatId`). Core has an `audits` directory; the v1-beta.2 and v1.0 release notes cite a Trust Security audit and a Sherlock contest (152 auditors) | AGPL-3.0 (we only call it); contracts immutable; company wound down | V [HATS-REPO], [HATS-RELEASES], [SGOV-HATS]; F `NETWORK-CHOICE-1112.md` §1, §6 |
| `HatsModuleFactory` v0.7.0 at `0x0a3f85fa597B6a967271286aA0724811acDF5CD9` | v0.7.0 (2024-03-19) | Cheap clone factory for eligibility, toggle and hatter modules | Same address on Sepolia, Gnosis, Arbitrum One, Ethereum, Optimism, Polygon, Celo, Base, Base Sepolia, Avalanche | MIT | V [HATS-FACTORY] |
| `MultiClaimsHatter` (the "claims hatter") | v0.2.0 (2024-05-22) | Eligible wearers claim their own hat; `claimHatFor` lets a bot claim for them | Fits "members never pay gas": the fee wallet claims for an eligible wearer, no Safe-owner batch signature per join (replaces the A5 batch step). Needs a hatter hat above the role hats | MIT. No audit mentioned in README (U, not "unaudited"); matches the owner-open reviewer item (F `.planning/todos/pending/2026-11-08-member-hat-auto-grant-contract.md`: the member hat is `<top>.1` with the Safe as admin today; a claims hatter needs the member hat moved under a hatter hat, set up in the owners' own setup batch, with a contract and package review first, "Tom's call on the reviewer") | V [HATS-MCH]; U audit |
| Eligibility modules: Allowlist, Agreement, Hat Wearing, Passthrough, Hats Election, Staking, ERC20/721/1155, JokeRace | per `modules.json` | Rules per hat | Allowlist, Agreement, Hat Wearing, Passthrough, Election, Multi Claims Hatter, Season Toggle are deployed on Sepolia, Gnosis and Arbitrum One | MIT; repo `modules-registry` last pushed 2025-08-04 | V [HATS-REGISTRY] |
| `Eligibilities Chain` and `Toggles Chain` | per `modules.json` | Combine several conditions on one hat | Deployed only on Goerli, Optimism and Sepolia. **Not on Gnosis or Arbitrum One**, so "member AND agreement signed" must be built as two hat levels with Hat Wearing Eligibility on Gnosis or Arbitrum | MIT | V [HATS-REGISTRY] |
| Season Toggle | per `modules.json` | Terms and seasons for steward or officer hats (Ostrom, accountable roles) | Deactivates hats after the season by default | MIT | V [HATS-REGISTRY] |
| Hats tree linking: `requestLinkTopHatToTree`, `approveLinkTopHatToTree`, `unlinkTopHatFromTree`, `relinkTopHatWithinTree` | v1 | Place a group's tree under a community hat, and let a group leave (X5) | In `Hats.sol`, bounded by `MAX_LEVELS`. Matches nesting and "a group that leaves keeps its fund" | AGPL-3.0 | V [HATS-SOL] |
| Snapshot strategies `hats-protocol-hat-id`, `hats-protocol-hat-ids` | score-api (pushed 2026-11-23) | Vote weight from hat wearing | `hat-ids` takes a JSON string of dotted ids, 1 vote if the voter wears any. Reads `isWearerOfHat` at the snapshot block through Snapshot's own RPC; no Hats subgraph | Repo declares no licence in API metadata (U what applies) | V [SNAP-STRAT]; F `NETWORK-CHOICE-1112.md` §3 |

**Hats tree patterns per kind (starting patterns for architecture phase 2; the lane's recommendation, not decided):**

| Kind | Tree shape beyond the minimal tree (top, Safe admin, member, proposer) | Eligibility and toggle choice | Notes |
|------|---------------|-------------------------------|-------|
| Co-op house, tenant union | Top, admin (group Safe), hatter hat (worn by MultiClaimsHatter), member, proposer, plus officer hats (secretary, treasurer) | Member: Agreement Eligibility (house agreement) behind the claims hatter. Proposer: Hat Wearing Eligibility on member. Officers: Season Toggle (annual) | Small; Safe owners mirror to proposer as today (`SignerSync`) |
| Market (host plus vendors) | Market group tree with member and steward; each vendor group links its own top hat under a market "vendor" hat | Vendor: Allowlist (host approves). Steward: Season Toggle | Shop is not core to every group (owner view); hats do not need a shop |
| Maker space | Member, steward per workshop area, key-holder | Member: Allowlist or ERC-721/ERC-20 if the space uses a pass token. Steward: Hat Wearing plus Season Toggle | Workshop as subgroup is G7 (parked) |
| Meetup, gathering | Often **no Hats at all**: one organiser and attendees | Web3 off; Drupal roles only | Votes and a fund are optional per group (A3 must stop being a hard dependency) |
| Guild or DAO (RaidGuild-style deep tree) | Many role hats under branch hats; Hats Election Eligibility for elected roles | Season Toggle per term; Staking Eligibility if a token exists | The owner's point that a fixed member plus proposer setup is opinionated; the tree is template data, not code |
| Giving project, fund-only group | Funder, contributor, steward | Allowlist plus Agreement Eligibility | Pair with Area 6 rounds |

Hats removes a member through `setHatWearerStatus(hat, wearer, eligible, standing)`. `standing = false` sanctions without losing history, which fits graduated sanctions (Ostrom 5) (V [HATS-SOL], F `HatsCodec::setHatWearerStatus`).

**Do not add Hats Signer Gate v2 now.** `hats-zodiac` v2.0.0 (2024-12-19, LGPL-3.0, Sherlock audit Dec 2024) turns hat wearers into Safe signers and acts as module and guard that stop signers changing owners or threshold (V [HATS-ZODIAC]). That collides with F8 (signers are whoever the group makes signers), with the owner handover ladder (owner changes must be possible) and with the Reality module's authority over the Safe. Its own README warns that if the Safe has authority over the signer hat, signers may change threshold or owners. Keep the built mirror (`SignerSync`: Safe owners to proposer hats). Revisit only if "roles are the source of truth for signers" is ruled.

**Do not add** `@hatsprotocol/sdk-v1-core` (0.12.4, 2025-04-08) or `@hatsprotocol/modules-sdk` (1.6.0, 2025-12-01): our PHP `HatsCodec` and relayer `viem` already encode the calls, and the vendor is closing (V [NPM], F `NETWORK-CHOICE-1112.md` §1). Do not use the `hats-strategy` Snapshot strategy: it is Hats.finance's vault strategy, a different project (V [SNAP-STRAT]). Do not use `hats-protocol-single-vote-per-org`: it reads Hats subgraphs through Snapshot's proxy (F `NETWORK-CHOICE-1112.md` §3).

**Snapshot voting strategies per kind.** Consensus decisions (D1, D18) are not Snapshot: they are site-run and anchored. Snapshot stays for money votes. Member vote: `hats-protocol-hat-id`. Weighted by role (D15, stored as data): needs a per-group research spike; `multichain` and delegation strategies exist in score-api but their combination with Hats is U. Avoid `whitelist` with a remote URL for binding votes: the list is whatever the URL returns when the score is computed, not at the proposal's snapshot block (the lane's inference, U).

#### Area 3. Per-group features and one way to spend (layers: core for feature switches; web3 for spending)

| Technology | Version | Purpose | Why | Maturity / licence | Tag |
|------------|---------|---------|-----|--------------------|-----|
| Feature list per group plus single access service (ours) | n/a | Switch library, events, decisions, fund, votes, shop per group | Open Social has no per-group feature switch, only the tab registry and type-wide permissions. One service plus the `group_landing_tabs` alter is the least invasive route | Ours | V [OS-TABS]; design U |
| Safe `MultiSendCallOnly` 1.4.1 and `safe_governance` `MultiSendCodec` | 1.4.1 | One batch payment from a Safe | Canonical on all 9 chains; codec already exists | LGPL-3.0 | F `NETWORK-CHOICE-1112.md`; V [SGOV-TREE] |
| Safe `AllowanceModule` (safe-modules repo is LGPL-3.0; the module folder shows no licence file of its own, U) | `allowances/v1.0.0` (2026-02-25) | Candidate for on-chain enforcement of the small-payment allowance (F24, off by default) | Registry of per-delegate, per-token allowances on a Safe; works only as an enabled module; signatures are EIP-712 | Safe repo; audit status U | V [SAFE-ALLOW] |
| Zodiac Roles modifier | sdk 4.1.3 (2026-08-25) | Candidate: scoped call permissions | Scopes who may call what; licence field shows NOASSERTION | audit status U | V [ZODIAC-ROLES] |

No new library for "one way to spend": it is a design question (spend is a closed decision with an amount, D1/D17, then one Safe transaction). The on-chain enforcement question (F20, F24, F31: signers can pay around a vote) is a **phase 3 research flag**, with three candidates: the Allowance module, Roles modifier, and our reviewed guard or fallback-handler contract (approved in principle, outside review planned: F `.planning/PROJECT.md:123`; the contract is not in this repo, whose `contracts/` holds only `practice-token`). Do not claim enforcement on a public page until one is chosen and reviewed (A11).

#### Area 4. Community Safe at set-up and the handover ladder (layer: web3)

| Technology | Version | Purpose | Why | Maturity / licence | Tag |
|------------|---------|---------|-----|--------------------|-----|
| Safe 1.4.1 contracts (L2 singleton, proxy factory, MultiSendCallOnly, fallback handler) | 1.4.1 (v1.4.1-3 tag 2024-10-02) | The Community Safe and group Safes | Same contracts as group funds; canonical on all 9 candidate networks | LGPL-3.0 | F `NETWORK-CHOICE-1112.md`; V [SAFE-REL] |
| Owner handover calls: `addOwnerWithThreshold`, `swapOwner(prevOwner, old, new)`, `removeOwner(prevOwner, owner, threshold)`, `changeThreshold` | 1.4.1 | F32 handover (organisers first, groups later) and NEST-01's "no temporary owner remains" | In `OwnerManager.sol` v1.4.1-3 (`prevOwner` is the linked-list predecessor from `getOwners()`). Our `Selectors.php` has `GET_OWNERS`, `GET_THRESHOLD`, `NONCE`, `GET_TRANSACTION_HASH`, `GET_MESSAGE_HASH` but none of the four owner calls | LGPL-3.0 | V [SAFE-OWNER], [SSA-SEL] |
| Our `safe_smart_accounts` (alpha7) extensions | pinned alpha7 | Add four owner selectors plus encoders; add `approvedHashes(address,bytes32)` read | The README lists `createAddOwnerTx`, `createRemoveOwnerTx`, `createSwapOwnerTx` as supported, so encoders exist at some level; confirm in phase 4 research whether they are reachable from the ladder | Ours, GPL-2.0-or-later | V [SSA-README] (README claim); U coverage |
| `approveHash` nested pattern | Safe 1.4.1 | Group Safe as owner of the Community Safe | `checkNSignatures` accepts `v == 1` when `approvedHashes[currentOwner][dataHash] != 0`; `approveHash` is `external` and called by the owner. A group's passed vote executes `communitySafe.approveHash(txHash)` through the group Safe's Reality module; the final `execTransaction` carries `v = 1` signatures (r = owner address, s = 0). No EIP-1271 and no off-chain collection | LGPL-3.0 | V [SAFE-SOL] |
| EIP-1271 contract signature pattern (`v == 0`) | 1.4.1 | Alternative when humans co-sign nested in Safe{Wallet} | protocol-kit `SigningMethod.SAFE_SIGNATURE` plus `buildContractSignature`; the parent Safe address is required as preimage for 1.3.0 and 1.4.1 | MIT | V [SAFE-DOCS] |
| Safe{Wallet} "Nested Safes" | current | Human co-signing UI for a Safe that is a signer of another Safe | Safe's help centre: "Nested Safes allow you to use one Safe as a signer for another Safe"; says nothing explicit about many Safe owners on one Safe | n/a | V [SAFE-NESTED] |
| `@safe-global/protocol-kit` | 8.0.11 (2026-10-28 npm, tag 2026-11-16) | **Test oracle only**: cross-check our PHP and relayer encodings in fork tests | Its only runtime dependencies are `viem ^2.52.2`, `abitype`, `semver`, `@safe-global/types-kit`, `safe-deployments`, `safe-modules-deployments` | MIT | V [NPM] |

Recommendation: the `approveHash` path for group-Safe ownership of the Community Safe, because group decisions already pass through the group Safe's Reality module (v4 Phase 28 design) and nothing has to be collected off-chain. Required code: the verifier must read `approvedHashes(owner, hash)` on chain and accept `v == 1` for owners that are contracts, and `SignerSync` must not mint proposer hats to contract addresses without a decision about how a Safe votes (a contract wearer cannot sign Snapshot ballots without EIP-1271). Alternative: EIP-1271 contract signatures, which suit a human co-signing in Safe{Wallet}.

Community-level vote with "one vote per Group": a hat per group in a community "delegates" branch with `maxSupply = 1`, voted with `hats-protocol-hat-ids`, avoids Safe-signed Snapshot ballots (the lane's pattern, U in practice). The alternative is group Safes as Snapshot voters through EIP-1271 ballots, which needs SafeMessage collection (Snapshot supports EIP-1271 and EIP-6492 per its FAQ, F `qf-round-options.md` row 37).

Handover end state ("no temporary owner remains", NEST-01) is checked by reading `getOwners()` and `getThreshold()` (selectors exist): a read-only invariant, no new dependency.

**What the plan on file already says (read this run).** NEST-01 (F `.planning/workstreams/v4/REQUIREMENTS.md:99`) names the EIP-1271 route: "nested owner signatures (protocol-kit v8 `SigningMethod.SAFE_SIGNATURE` and `buildContractSignature`)", with the Reality module "enabled at creation". NEST-02 (`:100`) has each Group's community vote "signed by the Group Safe on-chain through its Reality module", which is already an on-chain act by the group Safe and so fits `approveHash` naturally. NEST-02 also names `hats-protocol-single-vote-per-org` or a plain whitelist; prefer the chain-direct `hats-protocol-hat-ids` instead, because the single-vote strategy reads Hats subgraphs (F `NETWORK-CHOICE-1112.md` §3). ATT-02 (`:95`) plans `attestByDelegation` for EAS, so the EAS ABI, schema and relayer allowlist work will exist and Area 5 reuses it. These are differences to bring to architecture phase 4, not decided here.

**Dependency on the approved fallback handler (U).** Three things above need the Safe's `isValidSignature` to keep working: the EIP-1271 alternative, Safe-signed Snapshot ballots, and Safe{Wallet} nested co-signing. The Principle 3 fallback-handler contract is approved in principle with an outside review planned (F `.planning/PROJECT.md:123`) and is not in this repo (`contracts/` holds only `practice-token`). Until its source is read and shown to keep `isValidSignature`, treat those three as U. The `approveHash` route does not depend on it.

**Creation at set-up and who pays (F32, A13).** Today's path: `SponsoredFundCreation` (group_treasury) has the fee service deploy a group's Safe so the organiser sends nothing, controlled by `DeploymentMode::sponsorshipRequired`; `PredictedAddress` and `SafeDeploymentController` exist in `safe_smart_accounts` (file listings only, internals not read: U). A fund is attached to a group: `GroupTreasuryService::addTreasury()` adds relationship `group_safe_account:safe_account` and throws "Group already has a treasury" (V [GT-SERVICE]; one fund per group, `GroupTreasuryService.php:91` in the sweep). A Community Safe therefore has no home today. Two options for architecture phase 4: attach it to the whole-community group (the template's `everyone: true` group), or keep it as a site-level `safe_account` entity with no group relationship. Whether `safe_governance` (without `safe_governance_group`) can govern a non-group Safe is U. Who pays creation is an owner question (td `2026-11-11-practice-round-then-real-fund.md:27,33`); do not build a host-paid creation without his word (H4).

**Do not add** `@safe-global/api-kit` (5.0.4) or the Safe Transaction Service: our model is chain reads plus our own database, and a hosted service is a new dependency and a new place that can disagree with the chain (F `safe_smart_accounts` README lines 280-281 on "Drupal's copy follows the chain"). Do not move to Safe 1.5.0 here.

#### Area 5. Public consensus record, D18 (layers: web3 for signing and anchoring; core for the record and hash chain)

| Technology | Version | Purpose | Why | Maturity / licence | Tag |
|------------|---------|---------|-----|--------------------|-----|
| EIP-712 typed data signed with `eth_signTypedData_v4` | n/a | Each member signs their response to a closed or open decision | Domain separation (chainId, app name, version, decision id) stops a response signed for one decision counting for another; the wallet shows structured fields; anyone can verify with standard tools | Standard | V WaaP docs list the method [WAAP-SIGN]; ecrecover-verifiable result U (spike S1) |
| WaaP (`@human.tech/waap-sdk`) | 2.4.2 (2026-11-03) | The member wallet | Docs: `personal_sign` is "EIP-191 compliant and can be verified using standard Ethereum libraries"; typed-data signature format is not described; every action needs approval in the WaaP modal | npm shows an empty licence field (U) | V [WAAP-SIGN], [NPM] |
| New `Eip712` hasher in `siwe_login` `Siwe/` (ours) | n/a | `digest = keccak256(0x1901 ‖ domainSeparator ‖ hashStruct(message))`, then the same recover as today | `SignatureVerifier` already does keccak (`kornrunner/keccak 1.1.0`) and `Elliptic\EC secp256k1` recovery over a digest. Only the digest builder is new. About 150 lines; test with the EIP-712 spec vectors and vectors generated by viem | Ours | V [SIWE-SIGV]; design U |
| Low-s check on recorded signatures (ours) | n/a | Stops a recorded signature being re-encoded to different bytes | Our `recoverAddress()` checks `r, s ∈ [1, n-1]` only (its own comment says elliptic-php does not check). For a record whose fingerprint covers signatures, require `s ≤ n/2` or exclude signature bytes from identity. This is a nearby finding in our own code (CLAUDE.md "ours") | Ours | V [SIWE-SIGV] |
| viem `verifyTypedData` util | 2.58.6 | Independent third-party check | The util verifies EOA signatures; the public-client action also verifies ERC-1271 and ERC-6492 contract signatures. An outsider can verify an exported record with the published domain, types, message and signature | MIT | V [VIEM-DOCS], [NPM] |
| Fingerprint: EIP-712 `hashStruct(ClosedDecision{decisionId, textHash, outcome, closedAt, responsesDigest})` | n/a | One 32-byte value per closed decision (D18) | One encoding scheme for signatures and fingerprint, language-neutral, no JSON canonicalisation library. `responsesDigest` = keccak of the sorted response struct hashes (flat). Merkle only **within one decision** if a member needs a per-response inclusion proof. Batching several decisions under one root contradicts "one fingerprint per closed decision" | n/a | design; D18 F `MILESTONE-ASSUMPTIONS.md` §1 |
| Salted fingerprint for private groups (ours) | n/a | A private decision's fingerprint must not be guessable from its text | Random 32-byte salt per decision, kept in the site database and its backup; the fingerprint hashes the salt in. The public sees only the hash; a later change shows when the salt and record are revealed to a reviewer | Ours | design U |

**Anchor options (recommendation: adapter with two implementations):**

| Option | Where it works | Cost | Strengths | Weaknesses | Tag |
|--------|----------------|------|-----------|-----------|-----|
| **EAS `attest`** (non-revocable schema with one field, `bytes32 fingerprint`; no decision id, text or URL on chain, so a private group's anchor reveals nothing but the hash, per A15/D18; a public group's record page carries the link to the attestation instead) | Official EAS v0.26 deployments: Ethereum, Optimism and Base (predeploy `0x4200…0021`), Arbitrum One (`0xbD75…c458`), Arbitrum Nova, Polygon, Scroll, zkSync, Celo, Telos, Soneium, Ink, Unichain, Blast, Linea; testnets incl. Sepolia, Base Sepolia, OP Sepolia, Arbitrum Sepolia, Polygon Amoy. **No Gnosis folder** in `deployments/` | Storage-writing call; not measured here (U). Expect several times the calldata option | Standard attester field, schema registry, easscan style explorer, same pattern as v4 Rung 2 "EAS contribution attestations", so one wiring serves both. MIT contracts | Not on Gnosis (the first-choice network); the attester is the fee wallet's address; relayer allowlist and cap must learn the call | V [EAS-README], [EAS-DEPLOY-DIR]; cost U |
| **Plain calldata self-transaction** from the fee wallet (`to` = fee wallet, data = 6-byte tag ‖ 32-byte fingerprint) | Every EVM chain, no contract | Standard EVM pricing is 21,000 base plus 16 gas per nonzero calldata byte, about 21.6k gas (not measured here) | Zero contract risk, zero deployment, works on Gnosis. Public verification: "transaction from address X, X published as `relayer_address`, containing this tag" | No explorer schema, no indexer, no revocation; verification needs the tx hash stored with the record | cost as protocol knowledge; U measured |
| Merkle batch of many decisions per day | any | lowest | Fewer transactions | Contradicts D18 ("one fingerprint per closed decision"); needs proofs to read anything | rejected |
| Own minimal `Anchor` contract with an event | any | low | Indexable log | New deployment plus review (owner-open: contract review before community use); no gain over EAS or calldata | defer |

Recommendation: an `AnchorAdapter` with `EasAnchor` (used where the chosen network has an official EAS) and `CalldataAnchor` (default, and the only choice on Gnosis). Per-network settings go beside the existing `safe_smart_accounts.network.*` config entities (V those exist for `ethereum_sepolia` and `base_sepolia` in `localnodes_web3/config/install`). The relayer gets a new send kind next to its allowlist; its spend cap counts only `gasUsed × effectiveGasPrice + value` and misses the OP-stack L1 data fee (F `NETWORK-CHOICE-1112.md`), so anchoring on Base, Optimism or Celo waits for the cap fix. Encode the EAS call with `viem` `encodeFunctionData`; do not add `@ethereum-attestation-service/eas-sdk` (2.10.0, MIT), which pulls `ethers ^6.13` next to viem in a one-dependency relayer (V [NPM]).

**What the record is on a site with web3 off (A9, S9).** There are no wallets, so no member signatures and no anchor. The record is a database row plus a hash chain (each closed decision's hash includes the previous one) and an export. It is tamper-evident only to someone who holds an earlier export. No public page may call it an on-chain or public record (F: register row D18 note that the landing-page line "with a public record" is true for payment votes only until this is built; W4/F20 on public claims). Third-party timestamping (for example OpenTimestamps) is a possible later add and is U here.

**Do not add:** `sleepfinance/eip712` (545 downloads), `amashukov/secp256k1-php` and similar low-adoption Packagist libraries (V [PACKAGIST]); write the hasher in the module that already owns the verifier. Do not add a PHP JSON-canonicalisation library: hash the typed struct instead.

#### Area 6. Funding rounds with real money, F28 (layer: web3)

| Technology | Version | Purpose | Why | Maturity / licence | Tag |
|------------|---------|---------|-----|--------------------|-----|
| Own QF computation in PHP with `brick/math` | 0.17.2 (already in lock) | Compute matches from members' real contributions | About 20 lines of maths. Integer micro-USDC arithmetic and a documented rounding rule make the table reproducible. Sybil control is free: contributors are known members | MIT | F `qf-round-options.md` §9; V `composer.lock` |
| Capital-constrained QF formula (Octant "ProperQF": payout = Σc + α·((Σ√c)² − Σc)) | n/a | Fit the match to a fixed pool | Fair when the pool is small. The Octant docs are the primary quote; the α definition in my search came from a secondary explainer and the Buterin-Hitzig-Weyl paper (arXiv 2010.01193 and 1809.06421) must be read before coding | n/a | F `qf-round-options.md` finding 1 (H); α definition U |
| Pool in the Community Safe or a group Safe; payout as one Safe MultiSend batch | Safe 1.4.1 | Move money only by a separate step after a closed decision with an amount (D1, D17) | Reuses `MultiSendCodec` and the vote/executor path | LGPL-3.0 | V [SGOV-TREE] |
| Round result fingerprint through the Area 5 anchor | n/a | Verifiable record of the published table | Reuses the same adapter; no new tool | n/a | design |
| Donations as real USDC transfers from the member's wallet to the group Safe | n/a | "Real money, not practice" (F28 amended) | WaaP Gas Tank sponsors only if the origin and each top-level `to` target are allowlisted, never on testnets, and only transactions (not signatures) are described | n/a | V [WAAP-GAS] |
| USDC gasless authorisation (EIP-3009 `transferWithAuthorization`, or EIP-2612 `permit`) | per network | Let the fee wallet pay a member's donation fee | Depends on which USDC the launch network has; I found nothing on native USDC or EIP-3009 for Gnosis | U | U (spike S8) |

Recommendation (F28 ruled, "rounds on our own pages" is the lead's, not ruled): compute QF ourselves and run rounds on our own pages. Alternative if an outside verifiable record is wanted: add Snapshot quadratic voting with an allowlist, noting it is quadratic **voting** with a manual payout, not donation-weighted QF.

| Rejected tool | State | Why not | Tag |
|---------------|-------|---------|-----|
| Allo Protocol v2 contracts | Repo last pushed 2025-04-08, no releases, AGPL-3.0; Allo is in maintenance mode, Grants Stack shut down 2025-05 | Maintenance-mode contracts to audit and drive from our pages for a pool of a few hundred to a few thousand dollars | V [GH-ALLO]; F `qf-round-options.md` §8 |
| Octant v2 contracts and voting app | Core pushed 2026-08-11, latest release 1.3.0 (2026-07-01), licence NOASSERTION | Mainnet-only factory, role-gated hosted rounds, half of wallet donations burned, no WaaP | V [GH-OCTANT]; F `qf-round-options.md` |
| Giveth QF, Flow State Flow QF, clr.fund/MACI, Gardens v2, EasyRetroPGF, Updraft | partner-run or dormant or not QF | See `qf-round-options.md` §8 | F |

#### Area 7. Directory of organisations, N1 to N4, G13 (layer: core)

| Technology | Version | Purpose | Why | Maturity / licence | Tag |
|------------|---------|---------|-----|--------------------|-----|
| New module `localnodes_directory` with content entity types `directory_entry`, `directory_relation`, `directory_claim` (ours) | n/a | Own record for an organisation, a typed relation with a source, a claim | An entry has no members, a listing state (listed, claimed, has-own-site, hidden draft), proof of claim, "where we got this" and "last checked", and never nests (constraint 4) and never names a person (constraint 5). A Group gives membership, roles, join methods, stream, notifications and an AI assistant scope, none of which an unclaimed seeded entry should have. A Group per entry would also put seeded entries into the group-assistant corpus (Core Value) | Ours | design from F `directory-skeleton.md` §E and decisions; U (G13 is his) |
| Search API content-entity datasource (core of Search API) | search_api 1.43.0 (lock) | Index entries into the existing Solr and Qdrant indexes | Content entities index with no extra module | GPL-2.0-or-later | F `composer.lock` |
| `drupal/address` | 2.0.6 (lock; Open Social allows `^1.12 \|\| ^2.0.1`) | The "Where" field | Already installed | GPL-2.0-or-later | V [OS-COMPOSER]; F lock |
| `drupal/metatag` | 2.2.0 (lock) | Open Graph and structured-data tags on entry pages | Already installed. Schema.org JSON-LD can be a small block of our own; `schema_metatag` is not installed and not needed | GPL-2.0-or-later | F lock |
| Link-back and domain-email claim proof | n/a | N3 "link back or email from its own domain" | Reuse `localnodes_import` `SafeFetcher` (SSRF-safe fetch) and `WebPageExtractor` to read the group's page for our token; use core mail for the domain-email token. No new library | Ours | V [LNI-TREE] |

Recommendation: a custom entity, not a Group and not a node. The alternative to an own entity (G13's other option, simply a Group) is a Group used for organisations that are already communities on this site; the entry then references the Group (has-own-site state). Do not make every entry a Group. Seed from the upstream MIT lists with `symfony/yaml` (core), credited per choice 6.

#### Area 8. Sharing public pages between sites (layers: core for pull and AT Protocol events; web3 none)

**Route A, hub pull (recommended base).**

| Technology | Version | Purpose | Why | Tag |
|------------|---------|---------|-----|-----|
| Public manifest endpoint on each site (ours) | n/a | The pages a signed-out visitor can read, with `changed`, canonical URL, licence, author and host credit exactly as printed | Same criterion as the existing public index; no new module. `simple_sitemap` is not installed and a sitemap cannot carry credit or licence | F A18 and `federation-and-hubs.md`; design U |
| `localnodes_import` fetch pipeline as the hub reader | in repo | Fetch, extract and refresh other sites' pages with attribution | The importer already has `SafeFetcher`, `SafeFetcherFactory`, `WebPageExtractor`, `WebPage`, `DetectedLicense`, `RefreshFromSource`, `MediaWikiClient`, `ImportRun`/`ImportItem` entities. A hub is the importer pointed at a manifest list. `TopicFactory` creates a local Topic node and its `group_node:topic` relationship in one call (its docblock, lines 36-50), so the hub's pages are local entities and **`ai_search`'s local-entity access check should work unchanged** | V [LNI-TREE] and `TopicFactory.php` docblock; F `federation-and-hubs.md:25` for the `checkEntityAccess` behaviour; that hub pages pass it unchanged is U until spiked |
| Hub owner's own AI key | n/a | The hub pays for its answers | no change | F |

**Route B, shared public Solr and Qdrant (the owner's sketch; defer, not ruled).**

| Technology | Version | Purpose | Why or why not | Tag |
|------------|---------|---------|----------------|-----|
| `search_api_solr` multisite: `SolrMultisiteDocument` datasource (id `solr_multisite_document`, config `target_index`, `target_hash`) and the server `site_hash` option | 4.x (lock 4.3.10; 4.3.14 available) | A hub reads another site's Solr documents | Datasource exists in the 4.x branch with the description "Search through a different site's content". The hash filter is applied by the querying site, so it prevents accidents, not a misbehaving site (F `federation-and-hubs.md:24`). Real isolation is one Solr collection per site with per-collection credentials (Solr Basic Auth connectors are documented in the module README); U whether standalone Solr's rule-based authorization suits our compose setup | V [SAS-MULTISITE], [SAS-README]; isolation U |
| Qdrant granular JWT keys (`jwt_rbac: true`) | since v1.9.0; server v1.20.2 current | Per-site write key, hub read key | Per-collection `r` or `rw`, `exp`, `value_exists` revocation; HS256 signed with the admin key. Row-level payload claims are absent from the current docs, consistent with the maintainer note on payload filters (F `federation-and-hubs.md:26`). Mint tokens in PHP with `firebase/php-jwt` 7.2.1 (already in lock) or `lcobucci/jwt` 5.6.1 | V [QDRANT-SEC] |
| `ai_vdb_provider_qdrant` remote connection | 1.3.3 or dev-1.0.x | Point a site at a remote Qdrant | `host` may start with `http://` or `https://`; `api_key` comes from the Key module. No patch needed to connect | V [QDRANT-PROV] |
| `ai_search` foreign-result path | `~1.3@alpha` (lock 1.3.0-alpha6) | Cite vectors from another site | The backend loads the local entity and checks access (F); no foreign-result path exists. Needs a patch in `patches/` with a draft issue in `patches/issues/<name>.md` (CLAUDE.md). This is the cost that makes B the second step | F; patch effort U (spike S7) |

Recommendation (owner-open, FED-01): A first, B later as an optimisation for hosted sites on one embedding model (3072-dim, F `federation-and-hubs.md:23`). If B is chosen, one collection per site plus a scoped key is the wall, not a shared collection with filters.

**AT Protocol (events only; owner-open) versus ActivityPub.**

| Option | Version | Maturity / licence | Fit | Tag |
|--------|---------|--------------------|-----|-----|
| **Own thin module** writing `community.lexicon.calendar.event` (required `name`, `createdAt`; also `startsAt`, `endsAt`, `mode`, `status`, `locations` with geo and address, `uris`) and `...rsvp` | lexicon repo MIT, pushed 2026-07-27, event schema last changed 2026-05-18 | Recommended if the owner says yes | Neither Drupal module writes this record (below). Session by app password (`com.atproto.server.createSession`, then `com.atproto.repo.putRecord`) with `symfony/http-client` and the Key module, both present; upgrade to OAuth with DPoP later using `web-token/jwt-library` (4.2.5 present) | V [LEXICON-REPO]; app-password route F `beacon-atproto-events.md` §d |
| `drupal/bsky` | 1.0.0-alpha4 (2025-12-22), "Seeking co-maintainer(s)", 11 sites | Alpha, no stable release; depends on `potibm/phluesky` | Sends posts through ECA, not custom records | V [BSKY-PAGE] |
| `affinitybridge/drupal-atmosphere` (GitHub only) | not on drupal.org, 4 stars, pushed 2026-04-09, no licence in API metadata | Publishes a Bluesky post plus a `site.standard.document`; OAuth 2.1 with PKCE, DPoP and PAR; needs `web-token/jwt-library ^4.1`; `hook_atmosphere_content_parser` | Wrong record type for events; could be reference code for the OAuth part | V [ATMO-README] |
| `drupal/activitypub` | 1.0.0-alpha28 (2026-09-07), 31 sites, "Minimally maintained" | **Not covered by the security advisory policy**; "use at your own risk" | Fediverse follow of site content; Event objects not confirmed. Not a sharing route between our sites | V [AP-PAGE]; Event support U |

Beacon (Techne) does not index outside accounts today (F `beacon-atproto-events.md` §c, not re-run), so publishing events reaches Smoke Signal, atmo.rsvp and OpenMeet readers of the same record, not Beacon, until Techne lists it (his contact, not ours).

### Supporting Libraries (additions, ranked by need)

| Library | Version | Purpose | When to use |
|---------|---------|---------|-------------|
| Our `Eip712` class in `siwe_login` | n/a | Typed-data digest for D18 | Phase 5 build, after spike S1 |
| Our `AnchorAdapter` (EAS and calldata) plus relayer send kind | n/a | One fingerprint per closed decision | Phase 5 build; needs the network choice for EAS |
| `localnodes_directory` | n/a | Directory entities | Phase 7 build |
| Public manifest controller | n/a | Hub pull route | Phase 8 build |
| `drupal/group_permissions` | 2.0.0-rc4 | Per-group permission overrides | Only if spike S2 passes and the advanced path needs it |
| `drupal/ggroup` | 2.0.0-rc5 | Nested groups | Only when G7 unparks; after spike S3 |
| `@safe-global/protocol-kit` | 8.0.11 | Fork-test oracle for Safe signatures and owner txs | Dev dependency of the fork harness, not the relayer |
| `firebase/php-jwt` (already in lock) | 7.2.1 | Mint scoped Qdrant tokens | Only if route B is chosen |

### Development Tools

| Tool | Purpose | Notes |
|------|---------|-------|
| Existing fork harness `tests/e2e/fork/` (`fork.sh`, `compose.yaml`, `forks.json`, `selftest.sh`, `vendor/`; run as `fork.sh up ethereum_sepolia`, F `.planning/ORCHESTRATOR-HANDOFF-1111.md:65`) | Run nested-Safe `approveHash`, owner-swap and anchor transactions against a fork | `.env.fork` holds the URL; never print it |
| viem `hashTypedData` and `verifyTypedData` | Generate and check EIP-712 test vectors outside PHP | Use as the oracle for the PHP hasher |

## Installation

No installs are done in this milestone (research only). For the later build lanes:

```bash
# Core PHP, only if the spike passes and the owner rules it
composer require 'drupal/group_permissions:^2.0@RC'     # spike S2 only
composer require 'drupal/ggroup:^2.0@RC'                 # only when G7 unparks

# Fork-test harness only (not the relayer); check the harness's own dependency model first
npm install -D @safe-global/protocol-kit@8.0.11

# Infrastructure
# docker-compose.yaml: qdrant/qdrant:v1.13.2 -> v1.20.2 (only when route B or a security reason applies)
```

## Alternatives Considered

| Recommended | Alternative | When to use the alternative |
|-------------|-------------|-----------------------------|
| One `flexible_group` type plus per-group kind data | A Drupal group type per kind via `hook_social_group_types_alter` | If a kind needs a different membership model or relationship set that cannot be a feature switch. Budget a duplicate role, relationship, field and view set per type, and rework the `flexible_group` mentions (273 across 65 files under `html/modules/custom`, `git grep -c`, includes tests and comments) |
| Drupal roles as source of truth, Hats mirroring | Chain as source of truth (Hats read for every permission) | Never for a site with web3 off (A9). Possible later for a web3-only kind if the RPC read is cached and the fallback is defined |
| `approveHash` for nested Safe ownership | EIP-1271 contract signatures (protocol-kit `SAFE_SIGNATURE`) | When a human co-signs in Safe{Wallet} or the child Safe's owners must sign off-chain |
| EAS where official, calldata everywhere | Calldata only | If the launch network has no official EAS (Gnosis) and no outside explorer is needed |
| Own QF maths on our pages | Snapshot quadratic voting with allowlist | If an outside verifiable record is wanted and a manual payout is acceptable (QV, not donation-weighted QF) |
| Directory as an own content entity | A Group per organisation | Only for organisations that are themselves communities on this site (reference the Group from the entry) |
| Hub pull (route A) | Shared public pair (route B) | Hosted sites on one embedding model, once an `ai_search` foreign-result patch exists |
| Own AT Protocol event publisher | `drupal/atmosphere` code as reference or `drupal/bsky` | Reference only |

## What NOT to Use

| Avoid | Why | Use instead |
|-------|-----|-------------|
| Subgroup (`drupal/subgroup`) for nesting | Fixed position per group type; a type with existing groups cannot become a leaf; no Open Social integration | ggroup 2.0.x when G7 unparks |
| A second Drupal group type per kind (now) | Duplicates roles, relationships, fields; breaks the `flexible_group`-only fund relation and manager role | Per-group kind data on `flexible_group` |
| Group 3.x or 4.x | Open Social 13.1.0 and 14.0.0 pin `2.3.2` | Group 2.3.2 APIs |
| Hats Signer Gate v2 | Locks Safe owners and threshold; clashes with F8, the handover ladder and Reality | Existing `SignerSync` mirror |
| Hats SDKs; `hats-strategy` (Hats.finance); `hats-protocol-single-vote-per-org` | Closing vendor; wrong project; subgraph dependency | viem and our codec; `hats-protocol-hat-id(s)` |
| Snapshot `whitelist` with a remote URL for binding votes | Result depends on the URL at compute time (inference, U) | Hat-based strategy |
| Safe Transaction Service, `api-kit`, Safe 1.5.0 | Extra hosted dependency; version churn mid-milestone | Chain reads, 1.4.1 |
| `protocol-kit` in the relayer's runtime | Grows a one-dependency, security-sensitive container | Use viem there; protocol-kit only in tests |
| `@ethereum-attestation-service/eas-sdk` in the relayer | Brings `ethers ^6.13` next to viem | viem `encodeFunctionData` with the EAS ABI |
| Merkle batching across decisions | Contradicts D18 | One fingerprint per closed decision |
| Low-adoption PHP EIP-712 or secp256k1 packages (`sleepfinance/eip712`, `amashukov/*`) | Little review for signature code | Own hasher on the libraries already in the lock |
| Allo v2, Octant v2, Giveth, Flow State, clr.fund/MACI for rounds | See Area 6 | Own computation |
| `drupal/activitypub` for sharing between our sites | Alpha, no security advisory coverage, Event support unconfirmed | Hub pull |
| `drupal/bsky` or drupal-atmosphere as the events publisher | Wrong record, alpha or unpublished | Own thin module |
| A Group per directory entry; a graph database | Wrong abstraction; PROJECT.md already rules the graph DB out | Content entities plus typed relation entity |
| A shared Qdrant collection with payload-filter isolation | Not supported by current JWT claims | One collection per site plus scoped key |
| `drush config:set` lines in the entrypoint, `hook_update_N()` for new config, `config:import` | CLAUDE.md config rules | Module `config/install` and `hook_install()` |

## Stack Patterns by Variant

**If the owner rules "one group type" (kinds, his):**
- Use per-group kind data plus a template config entity; keep `flexible_group` literals but route them through one helper.
- Because the fund relation, manager role and the many `flexible_group` mentions are built on one type.

**If the owner rules "a type per kind":**
- Implement `hook_social_group_types_alter`, ship per-type config in each kind's module, and rewrite the `flexible_group` literals. Expect Open Social views and visibility fields (`field_flexible_group_visibility`) to need per-type counterparts.

**If an organisation is its own record (G13):**
- Use `localnodes_directory` entities. If it is a Group instead, accept membership, stream and assistant scope for unclaimed entries and gate them off in the template.

**If the launch network has an official EAS (Ethereum, Arbitrum One, Polygon, Celo, Base, OP):**
- Use `EasAnchor`, sharing the schema registry work with v4 Rung 2.

**If the launch network is Gnosis (NETWORK-CHOICE first choice):**
- Use `CalldataAnchor`. Check separately that Hats modules (present on Gnosis, V), Safe 1.4.1 (present) and a USDC suited to gasless donations exist (USDC type U).

**If the host pays the Community Safe's creation (his yes or no, A13):**
- Reuse `SponsoredFundCreation`'s sponsored path with the fee wallet. If he says no, the organisers' wallets create it, or the fee wallet is topped up first by a community decision (F2: members and communities pay, not the host).

**If web3 is off:**
- Group kinds, roles (Drupal only), feature switches, directory, hub pull and AT Protocol events all work. Consensus has a hash-chained local record with no on-chain claim. No rounds, no Community Safe, no anchoring.

**If AT Protocol is declined:**
- Skip the module; the hub pull and manifest are unaffected.

**If hub pull and shared pair are both wanted:**
- Build A first; B adds an `ai_search` patch, scoped credentials per site and a pinned embedding model.

## Version Compatibility

| Package A | Compatible with | Notes |
|-----------|-----------------|-------|
| Open Social 13.1.0 and 14.0.0 | `drupal/group 2.3.2`, `flexible_permissions 2.0.1`, core `^10.5.6` (13.1.0) or `^10.6.19` (14.0.0) | 14.0.0 does not yet support Drupal 11. Drupal 10 EOL 2026-12-09 |
| ggroup 2.0.0-rc5 | `drupal/group ^2.0`, core `^10.3 \|\| ^11` | 3.0.0-rc3 needs Group 3; do not mix |
| Subgroup 2.1.0 | `drupal/group ^2.0` | 3.1.0 needs Group `^3.0` |
| group_permissions 2.0.0-rc4 | `group ^2.0 \|\| ^3.0`, core `^10 \|\| ^11` | Open Social interaction U |
| search_api_solr 4.3.14 | core `^10.6 \|\| ^11.0` | 4.4.0 is `^11.3` only |
| protocol-kit 8.0.11 | viem `^2.52.2` | Relayer pin 2.57.10 satisfies it |
| Safe 1.4.1 | Hats modules and Zodiac Reality as pinned | Do not mix 1.5.0 during this milestone |
| Qdrant JWT RBAC | server 1.9.0 or later | Admin key signs HS256; rotating the key invalidates every token |
| Hats module registry | Sepolia, Gnosis, Arbitrum One | `Eligibilities Chain`, `Toggles Chain` are not on Gnosis or Arbitrum One |

## 11. Spikes and open verification (each changes a recommendation)

| # | Spike | Settles | Area |
|---|-------|---------|------|
| S1 | One real WaaP wallet on Sepolia signs `eth_signTypedData_v4`; verify with `ecrecover` in PHP and `verifyTypedData` in viem; record domain `chainId` behaviour and what the modal shows (the typed-data field names are what a member reads, so they must pass F13 and W1: no wallet, chain or token words) | Whether D18 signing works with the sign-in wallet as built | 5 |
| S2 | `group_permissions` 2.0.0-rc4 on Open Social 13.1.0: insider/outsider roles, group UI, upgrade path | Whether per-group permission overrides are usable | 1 |
| S3 | ggroup 2.0.0-rc5 on Open Social: stream, membership lists, notifications, AI assistant scope, permission inheritance (not checked) | Whether nesting stays on `flexible_group` | 1 |
| S4 | Fork test: group Safe `approveHash` on the Community Safe, `execTransaction` with `v = 1`; owner swap ladder; read `approvedHashes` in PHP | Nested ownership end to end | 4 |
| S5 | Measure gas for EAS `attest` versus calldata on Sepolia; check EAS on the chosen network | Anchor choice and fee-wallet budget | 5 |
| S6 | MultiClaimsHatter plus Allowlist or Agreement Eligibility on Sepolia; name the reviewer (his) | Whether the claims-hatter replaces the Safe-owner batch | 2 |
| S7 | Effort for an `ai_search` foreign-result patch | Whether route B is worth it | 8 |
| S8 | Which stablecoin and which gasless-transfer standard exist on the launch network | Rounds on Gnosis or others | 6 |
| S9 | Per-role weighted Hats voting in Snapshot (strategy combination) | D15 on guild-style kinds | 2 |

## Sources

Verified this run (V):
- [DO-REL] Drupal release history API, e.g. https://updates.drupal.org/release-history/group/current (also `subgroup`, `ggroup`, `group_permissions`, `search_api_solr`, `activitypub`, `bsky`, `ai_vdb_provider_qdrant`), read 2026-11-24
- [DRUPAL-EOL] https://www.drupal.org/about/core/policies/core-release-cycles/schedule (Drupal 10 EOL 2026-12-09)
- [SUBGROUP-PAGE] https://www.drupal.org/project/subgroup ; [SUBGROUP-SRC] https://git.drupalcode.org/project/subgroup/-/raw/2.1.x/composer.json and `.../src/Entity/GroupTypeSubgroupHandler.php`
- [GGROUP-PAGE] https://www.drupal.org/project/ggroup ; [GGROUP-SRC] https://git.drupalcode.org/project/ggroup/-/raw/2.0.x/composer.json, `.../src/Plugin/Validation/Constraint/GroupSubgroupConstraintValidator.php`, `.../src/Plugin/Group/Relation/SubgroupDeriver.php`
- [GP-README] https://git.drupalcode.org/project/group_permissions/-/raw/2.0.x/README.md and `composer.json`
- [OS-COMPOSER] https://github.com/goalgorilla/open_social (composer.json at tags 13.1.0 and 14.0.0 and on default branch `main`, via GitHub API; `main` and 14.0.0 both require core `^10.6.19`, group 2.3.2 and name neither subgroup nor ggroup; tag 14.0.0 commit dated 2026-11-23)
- [OS-SECRET] https://github.com/goalgorilla/open_social/blob/13.1.0/modules/social_features/social_group/modules/social_group_secret/social_group_secret.info.yml ("Deprecated stub module kept for the upgrade path from Open Social 12.x to 13.x"); [GT-SERVICE] https://git.drupalcode.org/project/group_treasury/-/raw/1.0.x/src/Service/GroupTreasuryService.php
- [OS-TREE] module list of `modules/social_features/social_group/modules` at tag 13.1.0; [OS-FLEX-CONFIG] `.../social_group_flexible_group/config/install` file list and `field.field.group.flexible_group.field_group_type.yml`; [OS-API] `social_group.api.php`; [OS-TABS] `social_group.group_landing_tabs.yml` and `social_group_default_route/src/GroupLandingTabManager.php` (`alterInfo('group_landing_tabs')`); [OS-CODE-SEARCH] GitHub code search for `subgroup` in `goalgorilla/open_social`
- [HATS-REPO] https://github.com/Hats-Protocol (org repo list, pushed dates, licences); [HATS-SOL] `hats-protocol/src/Hats.sol` (link functions, `MAX_LEVELS`, `setHatWearerStatus`); [HATS-RELEASES] https://github.com/Hats-Protocol/hats-protocol/releases ; [HATS-FACTORY] https://github.com/Hats-Protocol/hats-module/releases/tag/v0.7.0 ; [HATS-MCH] https://github.com/Hats-Protocol/multi-claims-hatter README ; [HATS-REGISTRY] https://github.com/Hats-Protocol/modules-registry `modules.json` ; [HATS-ZODIAC] https://github.com/Hats-Protocol/hats-zodiac README
- [SNAP-STRAT] https://github.com/snapshot-labs/score-api/tree/master/src/strategies/strategies (`hats-protocol-hat-id`, `hats-protocol-hat-ids`, `hats-strategy`, `whitelist`)
- [SAFE-DOCS] Context7 `/safe-global/safe-docs` (protocol-kit `signTransaction`, `SAFE_SIGNATURE`, `buildContractSignature`, `createSwapOwnerTx`); [SAFE-SOL] https://raw.githubusercontent.com/safe-global/safe-smart-account/v1.4.1-3/contracts/Safe.sol (`approveHash`, `checkNSignatures` `v == 0` and `v == 1`); [SAFE-OWNER] `.../contracts/base/OwnerManager.sol` ; [SAFE-REL] https://github.com/safe-global/safe-smart-account/releases ; [SAFE-NESTED] https://help.safe.global/articles/5578582438-nested-safes ; [SAFE-ALLOW] https://github.com/safe-global/safe-modules/tree/main/modules/allowances ; [ZODIAC-ROLES] https://github.com/gnosisguild/zodiac-modifier-roles
- [EAS-README] https://github.com/ethereum-attestation-service/eas-contracts (README deployment list, v0.26); [EAS-DEPLOY-DIR] `.../tree/master/deployments` (no `gnosis`)
- [VIEM-DOCS] Context7 `/wevm/viem` (`verifyTypedData`)
- [WAAP-SIGN] https://docs.waap.human.tech/for-apps/sign ; [WAAP-GAS] https://docs.waap.human.tech/for-apps/gastank
- [SSA-SIGV] https://git.drupalcode.org/project/safe_smart_accounts/-/raw/1.0.x/src/Service/SignatureVerifier.php ; [SSA-SEL] `.../src/Safe/Selectors.php` ; [SSA-README] `.../README.md` ; [SIWE-SIGV] https://git.drupalcode.org/project/siwe_login/-/raw/1.0.x/src/Siwe/SignatureVerifier.php ; [SIWE-TREE], [SGOV-TREE], [SGOV-HATS] file listings and `HatsCodec.php` from the same project repos (branch 1.0.x)
- [QDRANT-SEC] https://raw.githubusercontent.com/qdrant/landing_page/master/qdrant-landing/content/documentation/security.md ; [QDRANT-REL] https://github.com/qdrant/qdrant/releases ; [QDRANT-PROV] https://git.drupalcode.org/project/ai_vdb_provider_qdrant/-/raw/1.0.x/src/Plugin/VdbProvider/QdrantProvider.php and `src/QdrantClient.php`
- [SAS-MULTISITE] https://git.drupalcode.org/project/search_api_solr/-/raw/4.x/src/Plugin/search_api/datasource/SolrMultisiteDocument.php ; [SAS-README] `.../README.md`
- [LNI-TREE] repo file listing `html/modules/custom/localnodes_import/src/Fetch` and `Service`; [GH-RELAYER] https://github.com/LocalNodes/gas-sponsor-relayer (`package.json`: viem 2.57.10, node >=24)
- [LEXICON-REPO] https://github.com/lexicon-community/lexicon (MIT, `community/lexicon/calendar/event.json`, `rsvp.json`)
- [BSKY-PAGE] https://www.drupal.org/project/bsky ; [AP-PAGE] https://www.drupal.org/project/activitypub ; [ATMO-README] https://github.com/affinitybridge/drupal-atmosphere
- [GH-ALLO] https://github.com/allo-protocol/allo-v2 ; [GH-OCTANT] https://github.com/golemfoundation/octant-v2-core
- [NPM] npm registry `npm view` results 2026-11-24 for protocol-kit, api-kit, eas-sdk, hats SDKs, viem, snapshot.js, `@human.tech/waap-sdk`
- [PACKAGIST] https://packagist.org/search.json (queries `eip712`, `ethereum signature`)

On file, not re-run (F): `.planning/PROJECT.md`; `MILESTONE-BRIEF.md`, `MILESTONE-ASSUMPTIONS.md`, `SOURCES-SWEEP-1124.md` (all in this workstream folder); `.planning/research/regen-1124/federation-and-hubs.md`, `qf-round-options.md`, `directory-skeleton.md`, `beacon-atproto-events.md`, `owner-rulings-1124.md`; `.planning/research/NETWORK-CHOICE-1112.md`; `composer.json`, `composer.lock`, `docker-compose.yaml`, `CLAUDE.md`; `html/modules/custom/localnodes_platform` community-template config and schema.

Not verified (U): see section 11 and the U tags above.

---
*Stack research for: architecture milestone A1.0 (LocalNodes)*
*Researched: 2026-11-24*
