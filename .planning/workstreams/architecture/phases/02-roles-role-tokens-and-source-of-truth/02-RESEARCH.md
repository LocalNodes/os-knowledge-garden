# Phase 2: Roles, role tokens and source of truth - Research

**Researched:** 2026-11-24
**Domain:** Hats Protocol v1, its claim and eligibility modules, Snapshot hat strategies, the sign-in service (WaaP); decision-record and hand-off work only (no product code, nothing installed, no wallet or money touched)
**Confidence:** HIGH for Hats contract behaviour (source read, plus the project's own test); MEDIUM for the modules (read from `main`, not release tags) and Snapshot; no observation for WaaP recovery

Short names: `SG` = `safe_governance` 1.0.0-alpha3, `SIWE` = `siwe_login`, both read in `/home/dev/orca/workspaces/fresh3-orca/p253-templates/html/modules/contrib/`. `HS` = `Hats-Protocol/hats-protocol` `src/Hats.sol` and `src/HatsIdUtilities.sol` on `main`, fetched 2026-11-24 (last commit touching `Hats.sol`: 2023-07-10, sha `b23340f8`; release `v1` published 2023-07-11). `MCH`, `ALW`, `AGR` = `multi-claims-hatter`, `allowlist-eligibility`, `agreement-eligibility` `src/*.sol` on `main` (releases v0.2.0 2024-05-22, v0.3.0 2024-09-11, v0.4.0 2024-10-14), **read from `main`, not from the release tags**. External source files were fetched with `curl` and read as files; docs pages were read through a summarising fetch, so docs statements are `[CITED]` summaries, never verbatim.

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions
### Role relations, source of truth and direction (ROLE-01)
- **D-01:** Six role relations, each with one source of truth. **Group membership and Group roles:** Drupal Group (roles on the membership); direction site → chain only. **Decision roster:** `localnodes_consensus` roster (p253, C253 D-09), approved by the group's managers; no role grants roster status by itself. **Role tokens (Hats):** a mirror of Group roles, written site → chain through the queue the fund's owners approve, never read back into Group roles (A8 confirmed). **Fund approvers:** see D-02. **Site roles:** map to nothing on chain and open no group (G1). **Connected outside groups (CONN-03):** see D-04. Evidence: `SG/modules/safe_governance_group/src/MembershipQueue.php:89-127` reacts to membership insert, update and delete; `:336-366` reads the chain only to avoid duplicate rows; p253 R-01 (chief, 11-24): "the organizer is the Group's own manager role; a template names which roles it shows; no site-wide role grants anything". Reason: one writer per relation; a web3-off site (A9) has the same role model, and no permission check needs a chain read.
- **D-02 (lane decision; corrects the "organiser = approver" link):** **Approver is its own catalogue role**, separate from organiser. The first organiser is made the first approver when the fund is created, so F8 holds (he said it would be just the organizer at first, and they may add another person). Intent flows site → chain: granting or removing the approver role proposes an owner change that the current owners approve; authority stays the fund's owners on chain, read back for display, the F11 nudge and the proposer token; chain owners never create a Group role. **For the Community Safe the sync is switched off from handover step 1** (owners become Group Safes; phase 4). Today `GT/group_treasury.module:359-441` (`_group_treasury_sync_signers`) proposes owner changes from the manager role, and `SG/src/Service/SignerSync.php` reads owners back (D-28). Reason: "runs the group" and "approves money" differ across kinds (guild steward vs treasurer, giving project), and an organiser grant on the everyone-group after the handover must not propose a Community Safe owner (F32: "No temporary owner remains"). Cost: a `group_treasury` release (our module, on drupal.org) later; nothing changes tonight (p38 keeps today's organiser sync on the practice network; see BUILD-GUIDANCE §1, §4).
- **D-03 (lane decision, end state with an interim):** **One "may decide" list per group.** End state: approving a member onto it (pre-selected by default for request and invite groups, D14) puts them on the decision roster and, where voting is on and they have a linked wallet, queues their member token. Interim (until a `safe_governance` release and p253's agreement): two lists as today (roster and member token, C253 D-09), and the member's page shows both. Reason: G3 ("only the roster responds") and PITFALLS R1 (one place per purpose): otherwise someone could vote on payments but not answer a decision, or the reverse. Hand-off, not tonight's build.
- **D-04 (lane decision):** Connected outside groups map **chain → site as suggestions only**. Their wearers show as "roles held elsewhere"; a wearer who signs in is offered the mapped Group role, granted only on an organiser's approval; a wearer losing the outside role is flagged to the organiser, never removed automatically; a wearer with no site account is never shown on a non-public group (G1, G11). Reason: keeps the Group role the single source of site permissions (D-01) while meeting v4 CONN-03's "hats mapped to member, proposer and moderator roles and wearers read" (`.planning/workstreams/v4/REQUIREMENTS.md:127`). No CONN code exists; proposed CONN-03 wording goes to `V4-NOTES.md`.

### Role catalogue and per-kind role-token trees (ROLE-02, O9)
- **D-05:** **One shared role catalogue** on `flexible_group`. Each entry: a capability Group role (existing `flexible_group-member` and `flexible_group-group_manager`, plus `approver` per D-02, and a new Group role only where the permission set really differs), per-kind display names (e.g. approver shown as "treasurer"; organiser as "host" for a meetup), and a token rule (none, member, proposer, or a named branch). A group template names its subset ("roles shown", phase 1 D-04); the set-up record holds the subset and the role-token map (phase 1 D-02). Site roles are never catalogue entries. Evidence: `OS-FG/install/group.role.flexible_group-{member,group_manager,outsider,verified,anonymous}.yml`. Resolves research disagreement (STACK area 2 "labels over a few capability roles" vs ARCHITECTURE §4.3 "treasurer has to exist as a Group role config"): labels by default, a real role only for a different permission set; approver qualifies. Todo folded: optional modules that grant by staff role **name** (`social_course` `SocialCourseAccessService.php:39`, `social_featured_items` `Hooks/EntityAccess.php:20,50`) stay out of the install set or are patched (D-13).
- **D-06 (O9, lane decision under L8):** The role-token tree is template data. Default: member plus proposer (C25 D-13 and D-34, lead text, "minimal"). A kind may add a branch only for a role that needs authority on chain (vote, propose, sign); site-only roles (key-holder, moderator, host) carry no token. Deeper trees are the advanced path (U8). Each token in a template carries a cost line, because every mint is paid by the community's fee account (F2). Evidence: `SG/src/Codec/HatsCodec.php:9-15` ("A group's tree is minimal (D-17)"); `SG/src/Service/SetupPlanner.php:37-44,237-246`; `SG/src/Codec/HatId.php:39` (`MAX_CHILD_LEVELS = 14`). His words (11-23, `LHM/architecture-for-all-group-kinds.md:12`): a fixed member-and-proposer structure is somewhat prescriptive. Not his question unless a design forks into spending (L8).
- **D-07:** Whether tokens are minted depends on the group having voting ready on a fund, not on its kind; the kind supplies only the default tree. Evidence: `MembershipQueue::readyRecord()` `:378-395`; `SG/modules/safe_governance_group/src/Form/VotingSetupForm.php:237-248` ("Set up the group fund first"). Phase 3 may decouple votes from funds; this decision follows whatever phase 3 decides.
- **D-08:** Vote weight stays "strategy as data" (D15); per-role weighting is deferred to research (spike S9 in STACK). Evidence: `SG/src/Entity/SafeGovernance.php:159-161` (`voting_strategy`), `SetupPlanner.php:277`.

### Lifecycle, reconcile and who pays (ROLE-04, F1, F2)
- **D-09 Joining:** joining queues "let them vote", pre-selected per D14, approved by organisers in a batch at the fund's threshold; the community's fee account pays; the host never mints; linking a wallet later queues the same row. Evidence: `MembershipQueue.php:27-52,272-282`; `SG/src/Service/MembershipRunner.php:33-60,447-457`.
- **D-10 Leaving and removal:** one code path today (`MembershipQueue.php:192-210`, `left()` queues token removal unselected). The record separates them: **leaving** → token removal pre-selected in the next batch; **removal against the member's will** → a decision of the group under its rules (D3; v4 SANC-04 planned) before the token is removed. A site-level account block (`html/modules/custom/localnodes_platform/src/Account/MemberManagement.php`) never touches tokens; it flags that account's rows in each group for its organisers. Reading after leaving follows G4 and G5, independent of tokens.
- **D-11 Lost wallet (no path today):** (1) if the sign-in service's own recovery keeps the same address, nothing changes (unverified: build-lane spike); (2) otherwise **replace my wallet**: a link to the account's verified email plus a signature from the new wallet replaces the account's wallet, with no site role able to do it for someone else (a site organiser who could swap wallets could take over votes); then each group queues remove-old plus add-new tokens as one batch its owners approve. A lost approver is swapped out by the remaining owners; a sole one-of-one approver cannot be recovered, which is why F11's nudge exists. Old consensus signatures stay valid because they are bound to the address used at signing (p40 D-08). Evidence: `SIWE/src/Service/EthereumUserManager.php:210-213` refuses with `AccountHasWallet`; the wallet field is locked for everyone (`SIWE/siwe_login.module:123-129`, `safe_smart_accounts.module:236-241`); `MembershipQueue::onWallet()` `:131-147` queues only the new address; today only the host (drush) can rewrite the field. Needs `siwe_login` and `safe_governance` releases (build lanes).
- **D-12 Drift:** a periodic reconcile read compares the may-decide list (D-03) with token wearers, and the approver role with the fund's owners. The site shows "waiting" or "differs" to the group's organisers and **never auto-corrects either side**. Covered drift: owners changed outside the site; a wallet linked after a role was granted (the approver sync must re-run on wallet link, as `onWallet` does for members; p38 D-18); blocked accounts. Today the chain is read only at queue time (`wears()`) and by `SignerSync`.
- **D-13 Who pays (F1, F2):** token mint and removal, the proposer token and the setup batch are paid by the community's fee account (`MembershipRunner.php:447-457`; `SG/src/Service/SetupRunner.php:10-14`); owner changes go through the sponsored send path like payments; signing costs approvers nothing; an empty fee account leaves rows waiting with a plain "the community's fee account is low" notice, never a silent stall (PITFALLS R3). Owner-change sponsorship is traced only in part (`GT/group_treasury.module:890-892`): unverified detail for the build lane.

### Web3 off, site roles and private groups (ROLE-03, O10)
- **D-14 Web3 off:** every role is a Group role and the roster works; approvers and tokens do not exist; the role-token map is inert and shows "not available on this site" (phase 1 D-03). Evidence: `localnodes_web3` gates the stack (CLAUDE.md); C253:13; p40 D-20.
- **D-15 G1 holds only while nobody holds `administrator`:** the record rules that `administrator` is never granted on a live site; the phase 1 D-11 privacy service refuses the `is_admin` bypass; the two optional modules in D-05 stay out or are patched; sites installed before the narrowing follow CLAUDE.md "After launch". Evidence: the narrowing re-runs on every module install (`localnodes_platform.module:714-718`) but covers only `sitemanager` and `contentmanager` (`localnodes_platform.install:117-145`, allow-list `:148-258`); `OS-FG/install/group.role.flexible_group-a416e6833.yml` and `OS-FG/static/group.role.flexible_group-admin-insider.yml` (global `administrator`, `admin: true`) are untouched; `localnodes_platform.module:163-165` returns neutral for any `is_admin` role; S6 blocks account 1; organisers get `sitemanager` only (`OrganizerCommands.php:927`). Todo folded: `2026-11-12-existing-sites-keep-wide-roles.md`.
- **D-16 (O10, lane decision; not filed with the owner):** for a **non-public group** (house, studio), voting with member tokens is an **opt-in at voting setup**, with a plain "How this works" note that the group's voters become readable outside the site. By default such a group decides by consensus (salted fingerprint, no addresses on chain: p40 D-13; BUILD-GUIDANCE §3) and pays through approvers. Two guards: on-chain labels for a non-public group never carry its name (today `SG/src/Service/SetupApprovals.php:222` passes the group name to the top token, and `VotingSetupForm.php:318` names the voting page after the group; a `safe_governance` release); and a **secret** (members-only) group cannot turn token voting on until that release lands (G11: "A signed-out visitor never sees a members-only group's name"). D14's default applies once voting is on. Reason: G2 ("disclose only what cannot be fixed yet") and G1. Not filed: it adds an opt-in and a disclosure but changes no public promise; if published copy ever promises member privacy for voting groups, it becomes his (H4).

### Claude's Discretion
- Machine names of new roles (`flexible_group-approver` is the obvious one); the layout of the role-relations table and the per-kind display-name table.

### Deferred Ideas (OUT OF SCOPE)

- Claims hatter (automatic member tokens through a contract): later option; the contract reviewer is his (todo `2026-11-08-member-hat-auto-grant-contract.md`, spike S6).
- Per-role weighted votes (spike S9; D15 strategy as data is enough now).
- Reading outside token trees and matching wearers to site accounts (CONN-03 build).
- Whether a voting page and its name can be unlisted or private (decides the wording of D-16's note).

### Reviewed Todos (not folded)
- `todo.match-phase` keyword matches (relayer, export, assistant and pilot items) — not in this phase's scope.

### Build-lane conflicts found (recorded, handed on)
1. p38 D-06 uses the organiser-to-owner sync as its add path; p41 D-10 and BUILD-GUIDANCE §4 say "never organiser = owner". Harmless tonight (practice network, before any handover); D-02 settles the end state; BUILD-GUIDANCE §1/§4 say so.
2. p253 R-03 ("Removed members lose reading at once") against G4 (a person who left keeps reading the pages they wrote) for decision items they wrote; main's test also conflicts. Listed in BUILD-GUIDANCE §7 so the build does not foreclose G4; not picked here.
3. C253 D-09 keeps two lists; D-03's end state needs a `safe_governance` release and p253's agreement (hand-off).
4. p40 D-08 and D-13 and p41 D-02: compatible.

### Unverified (carried to research)
- Hats facts beyond the calls in our code: whether wearers can be listed (events, subgraph) rather than only checked one by one; re-mint after `setHatWearerStatus(false, true)`; admin transfer; tree linking for X5 and nesting.
- Whether the sign-in service's recovery keeps the same address (decides D-11 step 1).
- Relayer cost per mint on candidate networks (R3 figures are estimates).
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| ROLE-01 | Source of truth per role relation, direction of every mapping, incl. connected outside DAOs | Corrections C4, C7: outside trees are read with known-wallet checks and a tree walk, no indexer needed; spike S12 for unknown wearers |
| ROLE-02 | Catalogue, per-kind subsets, per-kind token tree (member and proposer default, not limit) | Hats limits settled (14 child levels, one id space, mutable hats); S6 and S9 cards say what a bigger tree or automatic tokens cost |
| ROLE-03 | Web3 off; site roles never read private groups (G1) | No Hats finding changes D-14/D-15; C6 fixes the wording of D-16's note |
| ROLE-04 | Lifecycle with who pays (F1, F2) | Lifecycle table (what each event does on chain), cost table, C2, C3, C8 |
</phase_requirements>

## Summary

Seven open facts were put to the contract source, the project's own test and official docs. **Settled on paper:** a hat removed with `setHatWearerStatus(hat, wearer, false, true)` is burned and the same address can be given it again (the Hats project's own test does exactly this); a mutable hat can be moved to another wallet only by its admin, in one call; wearers cannot be listed from the contract, but nothing in D-04 or D-12 needs a list; two Hats trees that are linked stop being independent (the group loses its own control of its top hat); a private-flagged Snapshot space is only left off the front-page ranking, its votes stay readable. **Handed to build lanes as spikes:** S6 (claims hatter, narrowed to three hard requirements), S9 (weighted roles, expressible with existing strategies, not run), S11 (does WaaP recovery keep the address: no observation), S12 (fork checks: re-mint with the Safe as eligibility, `transferHat`, drift read, unknown-wearer listing).

No locked decision D-01..D-16 is contradicted. Two refinements (C2 for D-10, C3 for D-11 step 2) and one wording consequence (C6 for D-16's note) are listed first. One finding contradicts **research** `STACK.md`'s Hats tree-linking row and bears on phase 1 D-15 (a group that leaves "cannot be blocked") if tree linking were ever used: C1.

**Primary recommendation:** write the record on D-01..D-16 as locked; keep every group's Hats tree separate (never link trees to model nesting or a community); use chain reads only for known site wallets plus a tree walk, never an indexer; carry S6, S9, S11, S12 as spike cards with pass and fail, and say in the record that the claims hatter stays a later option whose contract reviewer is the owner's.

## Corrections and refinements (read before planning)

| # | Where | Finding | Evidence | Effect |
|---|-------|---------|----------|--------|
| C1 | `research/STACK.md` Hats row "tree linking ... matches nesting and 'a group that leaves keeps its fund'"; phase 1 D-15 and L16 | Linking is one-sided. Once a top hat is linked, its wearer is no longer its admin; unlinking needs an admin of the tree root, which is on the parent side; the approver can replace the linked top hat's eligibility and toggle; relinking to a different tree is refused except inside one super tree. So a linked group cannot leave on its own. | `HS:714` "The wearer of an unlinked tophat is also the admin of same; once a tophat is linked, its wearer is no longer its admin"; `HS:759` "This can only be called by an admin of the tree root."; `HS:867-870` `if (_eligibility != address(0)) { hat.eligibility = _eligibility;`; `HS:844-845` "disallow relinking to separate tree" / `if (linkedAdmin > 0) {`; `HS:951-968` `isAdminOfHat` | The record keeps each group's tree unlinked. X5 stays easy: a tree lives on chain with no tie to a site. If nesting is ever unparked (G7), linking is a decision with these three costs written in, not a default. The Safe still administers every hat under its own top hat (`HS:986-988` walks up to the local top hat), so only the top hat itself changes hands. |
| C2 | D-10 (leaving) | Re-minting after removal is supported. `setHatWearerStatus(hat, w, false, true)` burns the token and leaves good standing; `mintHat` only checks `isEligible`. `(false, false)` records bad standing, after which `mintHat` reverts until standing is restored. So **leaving = reversible, sanction = bad standing** is a real distinction on chain. | `HS:486-492` "revoke/burn the hat if _wearer has a positive balance" / `if (!_eligible \|\| !_standing) { _burnHat(_wearer, _hatId); }`; `HS:500-505` standing marker; `HS:250` `if (!isEligible(_wearer, _hatId)) revert NotEligible();`. The project's own test: `test/Hats.t.sol:850-859` `testRemintAfterRevokeHatFromWearerInGoodStanding`, `hats.setHatWearerStatus(secondHatId, secondWearer, false, true);` then `hats.mintHat(secondHatId, secondWearer);` | D-10 stands; the record may say "a person who left can be given the token again". Caveat: in that test the eligibility address answers no `getWearerStatus`. Our eligibility is the group Safe; whether a Safe answers in a way `_isEligible` ignores is `[ASSUMED]` (rule at `HS:1108-1124`: anything but a 64-byte valid answer falls back to `!badStandings`); S12 checks it on a fork. |
| C3 | D-11 step 2 ("remove-old plus add-new tokens as one batch") | A one-call move exists: `transferHat(hat, from, to)`, admin only, mutable hats only (top hats always), `from` must still hold the stored token, `to` must be eligible and not already wearing. The wearer cannot move it. Our member and proposer hats are created mutable. | `HS:554-573`; `HS:556` "cannot transfer immutable hats, except for tophats"; `HS:561` `if (_staticBalanceOf(_from, _hatId) < 1) revert NotHatWearer();`; `SetupPlanner.php:238-239` (Read) `createHat($top_hat, self::MEMBER_HAT_DETAILS, HatsCodec::MAX_SUPPLY, $safe, $safe, TRUE)`; docs `[CITED: docs.hatsprotocol.xyz/for-developers/hats-protocol-for-developers/transfering-hats.md]` | Refinement only: where the old wallet still holds the token use one `transferHat`; otherwise remove plus mint. `HatsCodec.php:25-61` (Read) has seven selectors (`MINT_TOP_HAT`, `CREATE_HAT`, `MINT_HAT`, `BATCH_MINT_HATS`, `SET_HAT_WEARER_STATUS`, `IS_WEARER_OF_HAT`, `LAST_TOP_HAT_ID`) and no `transferHat`, `balanceOfBatch`, `viewHat` or `changeHatEligibility`: a `safe_governance` release. |
| C4 | D-04, D-12 (the "unverified" wearer listing) | The contract cannot list wearers: no wearer array; a mint, burn or move is an ERC-1155 `TransferSingle` whose hat id is not an indexed topic. The official subgraph exists and lists `Hat.wearers`, but its README warns its status and standing fields do not track eligibility modules. **No decision needs a list:** D-04 and D-12 compare against site accounts' linked wallets, which `balanceOfBatch` answers in one read; `viewHat` returns `supply` for a cheap count check. Listing wearers the site does not know is spike S12, with log scan and subgraph as the two candidates. | `HS:770-772` "since we cannot search the entire address space for a wearer, we require the caller to provide the wearer"; solmate `ERC1155.sol` `event TransferSingle(address indexed operator, address indexed from, address indexed to, uint256 id, uint256 amount);` (Hats imports `lib/ERC1155/ERC1155.sol`, `HS:19`, a copy not read: `[ASSUMED]` same event); `HS:910-935` `viewHat` returns `supply`, `lastHatId`; `HS:1384-1400` `balanceOfBatch`; subgraph `schema.graphql` `wearers: [Wearer!]!`, README "NOT tracking the eligibility and toggle modules"; docs `[CITED: .../for-developers/v1-sdk/subgraph/fetching-wearers.md]` `getWearersOfHatPaginated` | PITFALLS R2's "unverified" is resolved the other way: assume wearers and every mint and burn are public and permanent. Leaving erases the token, not the trace (`TransferSingle` stays in the logs). The record must not call tokens "private" or "removed from the chain". |
| C5 | D-09's later option, S6 | Three hard requirements narrow S6 (card below): the eligibility address must give a real answer; the claims hatter must wear an admin of the hat (a new hat id, so a new tree layout); an Allowlist owned by the Safe saves nothing, owned by a host key breaks "the host holds none". | card S6 | S6 stays later; the record states these three as what any automatic-token design must meet. |
| C6 | D-16 note wording | A space flagged `private` is dropped from Snapshot's ranked list only; its proposals and votes (voter address and choice) still answer on the public API. Shielded (Shutter) voting hides choices until close, per the docs summary, not who voted. Our voting page's name is "part of the voting page's public address and can't be changed later". | `snapshot.js` `src/schemas/space.json:15-17` `"private": { "type": "boolean" }` (no description); hub `src/helpers/spaces.ts:85` `.filter(space => !space.private && !space.flagged)`; **probe 2026-11-24** (below); `VotingSetupForm.php:316` (Read) quoted; docs `[CITED: docs.snapshot.box/user-guides/spaces/settings.md]` | D-16's "How this works" note must say: hidden from Snapshot's lists is not hidden; anyone who has the page's address, or reads the service's public data, sees voter addresses and choices; the address is permanent. Never promise "unlisted". Fits H4: if copy ever promises voter privacy, it is his. |
| C7 | D-08, S9 | The `hats-protocol-hat-ids` code calls `.map` on `options.hatIds`, and its `examples.json` passes an array, but its README shows a JSON string. STACK's "takes a JSON string" is therefore doubtful. | `score-api` `src/strategies/strategies/hats-protocol-hat-ids/index.ts` `const hatIds = options.hatIds.map(hatId => BigNumber.from(HatIpToHex(hatId)));`; `examples.json` `"hatIds": ["68", "68.1", ...]`; README `"hatIds": "[\"68\", \"68.1\"]"` | The record says "array"; the S9 spike must run a real score request to settle it. |
| C8 | D-12 (drift), D-09 | Three more ways site and chain drift with no site event: a wearer renounces (`renounceHat`, burns own token); anyone can call `checkHatWearerStatus`, which burns when the eligibility address says ineligible; and a hat's balance is dynamic: `balanceOf` is 0 whenever the hat is inactive or the wearer ineligible, before any burn. Switching a hat's eligibility address (S6) can silently zero every current wearer. | `HS:409-415` `renounceHat`; `HS:372` `function checkHatWearerStatus(uint256 _hatId, address _wearer) public returns (bool updated)`; `HS:1297-1310` `if (_isActive(hat, _hatId) && _isEligible(_wearer, hat, _hatId)) { balance = super.balanceOf(_wearer, _hatId); }` | The reconcile read must use `isWearerOfHat`/`balanceOfBatch` (dynamic), never `supply` alone, and list "renounced on chain" as a drift cause. |

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| Who holds a group role (intent) | Database (Group roles on the membership) | — | D-01: one writer; web3 off works (D-14) |
| Role token mint, remove, move | Chain (Hats, admin = group Safe) | API/Backend (queue the owners approve; relayer pays) | Site proposes, owners approve; nothing flows back (A8) |
| Reconcile read (site list vs token wearers) | API/Backend (cron, known wallets only) | Chain (RPC reads) | No indexer on the critical path (R6, C4) |
| Outside tree read (CONN-03) | API/Backend (tree walk, known wallets) | Chain | Suggestions only (D-04) |
| Vote weight from roles | Snapshot (reads chain at the proposal block) | Database (strategy stored as data, D15) | Strategy runs on their side |
| Private-group labels, voting page name | API/Backend (`safe_governance` release) | — | D-16 guards |

## Standard Stack

Nothing is installed or added. The record builds on what is pinned and on public contracts the project only calls.

| Contract or service | Version / ref | Role | Tag |
|---------------------|---------------|------|-----|
| Hats Protocol v1 at `0x3bc1A0Ad72417f2d411118085256fC53CBdDd137` | `HS` main = release `v1` (2023-07-11) | role tokens | Code present on Gnosis, Arbitrum One, Sepolia, Base `[VERIFIED: public RPC eth_getCode, 2026-11-24]`; that deployed code equals tag `v1` is `[ASSUMED]` (not compared byte for byte); address and "nine chains" from `research/STACK.md` |
| `MultiClaimsHatter` | v0.2.0 (main pushed 2025-01-30) | spike S6 | read from `main` |
| `AllowlistEligibility` / `AgreementEligibility` | v0.3.0 / v0.4.0 | spike S6 | read from `main` |
| Snapshot hat strategies, `math` | `score-api` master (hat-ids last changed 2026-07-06) | spike S9 | read from `master` |
| Hats subgraph (`Hats-Protocol/subgraph`) | repo pushed 2025-05-09 | optional listing, spike S12 | hosting: docs call the endpoints "development"; the company closure (24 Jun 2026, hosted resources until year end) rests on one secondary source `[CITED: rootdata.com via search]`, consistent with `research/PITFALLS.md` R6 |

**Package Legitimacy Audit:** not applicable, no package is installed. `research/STACK.md` rules out the Hats SDKs and `hats-strategy`; this research found no reason to change that. The three module contracts need the owner's reviewer before any use (S6).

## Spike cards and settled facts

| Fact | Status |
|------|--------|
| 1a Wearer listing | **Settled** for D-04/D-12 (C4); unknown-wearer listing = S12 |
| 1b `(false, true)` re-mint | **Settled** (C2); Safe-as-eligibility detail = S12 |
| 1c Admin transfer of mutable hats | **Settled** (C3) |
| 1d Tree linking | **Settled** (C1) |
| 2 Claims hatter (S6) | **Spike S6**, narrowed; lane funds/voting; contract reviewer is the owner's |
| 3 Weighted roles (S9) | **Spike S9**; lane funds/voting |
| 4 WaaP same address | **No observation; spike S11**; lane platform/sign-in |
| 5 Snapshot private | **Settled** (C6, probe) |
| 6 Cost per mint | **Settled to order of magnitude** (table) |
| 7 CONN-03 | **Settled for known wallets; S12** for unknown wearers |

### S6 claims hatter (D-09 later option)
- **Today:** the Safe is each hat's eligibility and toggle, `SetupPlanner.php:238-239`. `MCH._mint` reverts unless the eligibility address returns a valid `getWearerStatus`: `mch.sol:353-358` `// revert if _wearer is not explicitly eligible` / `if (!_isExplicitlyEligible(_hatId, _account)) revert MultiClaimsHatter_NotExplicitlyEligible(...)`, and `:360-390` "false since _wearer is not explicitly eligible" for every non-answer. A Safe gives none. So the member hat needs an `ALW` or `AGR` address first.
- **Admin:** `claimHat` natspec "This contract must be wearing an admin hat of the hat to claim or else it will revert" (`mch.sol:225-229`); docs `[CITED: docs.hatsprotocol.xyz/hats-integrations/hatter-modules/making-hats-claimable.md]` suggest a hatter hat between top hat and role hat. Member hat today is `<top>.1` under the top hat the Safe wears (`SetupPlanner.php:237-238`), so the claim route needs a **new** member hat id under a hatter hat (todo `2026-11-08-member-hat-auto-grant-contract.md` says the same). Old hat ids stay in each group's stored voting strategy; new layout is a `safe_governance` release and a Snapshot strategy change for groups that adopt it.
- **Allowlist (`ALW`):** `addAccount(address _account) public onlyOwner` (`allow.sol:183`), owner = a hat worn by someone. Safe-owned: still a Safe transaction per batch, no gain over today's mint batch. Host-key-owned: the host decides who may vote, against the `SetupPlanner.php` class docblock (printed with `sed`, not `Read`): "Every authority the batch creates belongs to the Safe; the host holds none (TM-110)". A middle option worth the reviewer's time: owner hat worn by organisers' own wallets (each organiser sends and pays their own call, so gas needs the sponsor path).
- **Agreement (`AGR`):** `signAgreementAndClaimHat` and `signAgreement` write `claimerAgreements[msg.sender]` (`agree.sol:139-165`): the member must send the transaction, which meets F1 only if someone else pays. WaaP's Gas Tank sponsors only ETH-native chains (not Gnosis) and never testnets, with project-set target and domain allowlists `[CITED: docs.waap.human.tech/for-apps/gastank]`; the relayer (`gas_sponsor`) has no such intent today (README seam: `registerGroup`, `sponsorSafeExecution`, `registerName`, `startExecution`/`postAnswer`/`execute`). Agreement alone checks signing an agreement, not membership of the group.
- **Spike must show (Sepolia or fork, no money):** a hatter hat, an MCH clone, one hat with each eligibility module; (1) `claimHatFor` by the relayer mints to a signed or listed account and reverts for any other; (2) an existing wearer survives the eligibility switch only if added first (C8); (3) who can add or revoke, as a table; (4) whether the sponsor can carry the call. **Pass:** (1)-(4) recorded and the three hard requirements confirmed. **Fail:** any mint without a prior owner approval, or any path where the host key decides membership. **Lane:** funds/voting; the contract and package reviewer is the owner's (H4) and is named only as "his". **Record assumes meanwhile:** no automatic tokens; today's batch.

### S9 per-role weighted voting (D15, D-08)
- **On paper it is expressible with existing strategies:** a space's strategies are summed (`[CITED: docs.snapshot.box/user-guides/voting-strategies.md]`: "Total voting power = voting power from strategy A + voting power from strategy B + ..."); `hats-protocol-hat-id` returns 1 or 0 per hat and reads `isWearerOfHat` at the proposal's block (`index.ts` `const blockTag = typeof snapshot === 'number' ? snapshot : 'latest';`); `math` offers `multiply` over another strategy (`math/README.md` table `multiply | 2 | x * a`; not run).
- **Limits:** the docs give two numbers, "up to 4 strategies ... or upgrade your space to combine up to 12" and "up to 8"; a weighted tree of more than a few roles hits it. The strategy list is per space and applies to proposals created after a change.
- **Spike must show:** on a throwaway Sepolia hat tree and a throwaway space, a request to the public scores endpoint for two wearers of different hats with weights 1 and 3; the array-versus-string option format (C7); that a removed wearer's weight drops at a later proposal block. **Pass:** scores 1 and 3, array format accepted. **Fail:** string-only or non-summing result, then D15 stays data with no weighting. **Lane:** funds/voting. **Record assumes:** one member token, one vote; strategy stored as data.

### S11 does sign-in recovery keep the address (D-11 step 1)
- **No observation.** The docs index has no recovery page; the FAQ line is "WaaP users can mint a Proof of Personhood and recover their wallet by proving their identity in ZK" and the architecture page says "No key material is held on the user's device" (both `[CITED: docs.waap.human.tech/support, /overview/architecture-security-model/architecture]`, summaries). Neither says the address survives. Keys held off-device make a lost device a login problem, not a key problem: `[ASSUMED]`.
- **Spike must show** (practice account, no money): the same address after (a) a new browser, (b) loss of the email or social login and recovery by the documented route, (c) the sign-in service's `eth_accounts` after each. **Pass:** identical address in all three. **Fail:** any change, then D-11 step 2 is the only path for that cause. **Lane:** platform/sign-in (`siwe_login`). **Record assumes:** step 2 is needed (the safe reading).

### S12 Hats fork checks (build lane, one session)
On a Sepolia fork or live test tree: (1) `setHatWearerStatus(hat, w, false, true)` from a **Safe** eligibility address, then `mintHat` to the same wearer succeeds (C2); (2) `transferHat` by the Safe moves a token and the strategy still sees the new holder; (3) `balanceOfBatch` over a site's linked wallets equals the site list after a join, a leave and a renounce; (4) listing unknown wearers: a log scan of `TransferSingle` from the Hats address, filtered by hat id, against the hosted subgraph, with block range, RPC cost and result count. **Pass:** 1-3 as stated; 4 gives a method that needs no hosted service or a finding "not worth it". **Lane:** funds/voting. **Record assumes:** reads of known wallets only; no unknown-wearer list.

### CONN-03 on chain (D-04)
Reading an outside group's tree needs: its top hat id and chain; a walk from the top hat using `viewHat` (`lastHatId` per hat gives the children `X.1 ... X.lastHatId`, `HS:236-238,910-935`; limit 14 child levels, `HatsIdUtilities.sol:62` `uint256 internal constant MAX_LEVELS = 14;`, matching `HatId.php:39` `private const MAX_CHILD_LEVELS = 14;`); `linkedTreeAdmins(domain)` (public, `HatsIdUtilities.sol:36`) to see a parent; and `balanceOfBatch` over the site accounts' linked wallets. No indexer, no key. Not shown: wearers with no site account, which matches G1/G11 anyway. Mapping hats to member, proposer and moderator is a stored table per connection (suggestions only), written by the organiser.

## Cost per mint (estimates, not measured)

Gas units come from the Hats project's forge snapshot, which measures **whole test functions**, not a relayed Safe transaction: `MintHatsTest:testMintHat() (gas: 86467)`, `CreateHatsTest:testMutableHatCreated() (gas: 177290)`, `CreateTopHatTest:testTopHatMinted() (gas: 198163)` (`.gas-snapshot` on `main`). The record should plan on about **100,000 gas per mint** and about **180,000 per created hat**, labelled estimates. Prices are one reading of `eth_gasPrice` from public RPCs on 2026-11-24 and **omit the L1 data fee** that Arbitrum, Base and Optimism add (and that `PITFALLS` R3 says the relayer's cap misses on Base, Optimism and Celo).

| Network | `eth_gasPrice` read | Execution cost of ~100k gas |
|---------|--------------------|------------------------------|
| Gnosis | `0x12` (18 wei) | effectively zero |
| Arbitrum One | `0x1322ed0` (about 0.02 gwei) | about $0.003 (+ L1 data fee, not measured) |
| Ethereum | `0xbfd6d24` (about 0.2 gwei) | about $0.03 (ETH $1,693 at CoinGecko, same day); can move 10x or more |
| Base / Optimism | about 0.006 / 0.001 gwei | about $0.001 / $0.0002 (+ L1 data fee) |
| Celo | about 202 gwei of CELO | about $0.001 |
| Sepolia | free test coins | n/a |

Order of magnitude: under a few cents per mint on every candidate at today's prices, so PITFALLS R3's "cents or less" holds. The costs that matter are the owners' batch signatures (human time), the daily cap, and an empty fee account; the record keeps D-13's "fee account is low" notice. A 98-hat tree is about 17 million gas of hat creation, still small in money and large in signatures.

## Lifecycle: what the record must put in each row (ROLE-04)

| Event | Site action | Chain action (who pays) | Reconcile |
|-------|-------------|-------------------------|-----------|
| joining | member on the may-decide list (D-03), wallet linked | `mintHat` or `batchMintHats` in the owners' batch; the community's fee account | `onWallet` re-queues; read `balanceOfBatch` |
| leaving | membership ends | `setHatWearerStatus(hat, w, false, true)` after the owners approve, only if the wallet still wears it (`MembershipQueue.php:200-202` (Read) `if ($this->wears($record, $address, 'member_hat') === FALSE) { return; }`); the fee account | re-mint allowed (C2) |
| removal | a decision (D3) first, then the same call; a sanction sets standing false `(false, false)`; no token change without the decision | the fee account | standing restored only by a later owner call |
| lost wallet | replace-my-wallet (D-11) | `transferHat` if the old wallet still holds, else remove plus mint (C3); the fee account | S11 decides step 1 |
| drift | the "waiting" or "differs" flag to organisers | none; never auto-corrected | `balanceOfBatch` per site wallet; causes listed in C8 |

## Architecture Patterns

```
Group role change (Drupal, source of truth)
        |  intent only
        v
 MembershipQueue rows (selected per D14) --> organisers/approvers batch --> Safe owners sign
        |                                                                   |
        |                                          relayer sends, fee account pays (F1, F2)
        v                                                                   v
 reconcile cron <------ reads only: balanceOfBatch(known wallets), viewHat(count) ---- Hats on chain
        |  shows "waiting" / "differs" to organisers, never writes either side
        v
 outside tree (CONN-03): tree walk + known wallets --> suggestions --> organiser approves --> Group role
```

**Record layout for `02-DECISION-RECORD.md`** (fixed so the checks below work): relation table; catalogue and per-kind subsets; token trees and cost lines; lifecycle table with the row labels above; web3-off row; private-group fork (D-16 with C6); spike cards S6, S9, S11, S12; paper test; hand-off list; `## Files written`.

**Paper test (record):** six rows `| <name> |` with columns roles shown, tokens, recovery, web3-off summary, then a `| <name>, web3-off |` row each, taken from CONTEXT `<specifics>` and refined by the facts here: house and studio mint nothing by default (D-16); the guild's deep tree is bounded at 14 child levels and four to twelve weighted strategies (S9); the meetup chapter has no tokens at all. Gaps found stay listed, not smoothed.

**Anti-patterns:** reading Group roles back from chain (A8); auto-correcting drift either way; a host-held key as allowlist owner or hatter-hat wearer (C5); linking trees to model a community or nesting (C1); an indexer on the critical path (R6); counting `supply` as "who may vote" (C8); calling a flagged Snapshot space private (C6).

## Don't Hand-Roll

| Problem | Don't build | Use instead | Why |
|---------|-------------|-------------|-----|
| Listing wearers | a log indexer in our module | `balanceOfBatch` over known wallets; S12 for the rest | The hosted subgraph's future is uncertain (R6) and ignores eligibility modules |
| Automatic tokens | a site writer that mints on a Drupal fact | `MultiClaimsHatter` after S6 and the owner's review | Host would decide who votes (todo, TM-110) |
| Role weights | a site-side weighting of ballots | stacked Snapshot hat strategies, `math` | Snapshot reads the chain at the block |
| Moving a token | remove plus mint by hand each time | `transferHat` (C3) | One admin call, supply unchanged |

## Common Pitfalls

1. **Switching eligibility silently removes voters** (C8). A hat's balance is dynamic. Warning sign: a group's wearer count on the site is right and `isWearerOfHat` is false.
2. **"Removed" is not "erased"** (C4). The mint and burn stay in public logs. The plain-words note says so (W1 applies to labels, not to the disclosure).
3. **Check V4 trips on the register's own words.** The register quotes contain "open": G1 ("feel open to communicate") and D14 ("off for open groups"); CONTEXT D-01 says "open no group (G1)". The record must reword D-01 (for example "give no group access") and may quote the two register phrases only as written in the strips below.
4. **README against code** (C7). Test the real option format.
5. **The L1 data fee** is not in the relayer's cap on Base and Optimism; Gnosis and Arbitrum are the first two networks (R3). Keep it in the cost line.
6. **Sole approver lost** stays unrecoverable (R4, D-11); S11 does not change that.
7. **`find -newer` on `~/Code/localnodes/lead-handoff/`** already lists other agents' files (checked 2026-11-24: `CHIEF-STATUS.md`, `chief/...`). It cannot be a pass or fail check; use the declared-files check (V5c).

## Code Examples (record level, not build tasks)

Reconcile read, per group (`[VERIFIED: Hats.sol signatures]`, shape only): `balanceOfBatch(address[] wearers, uint256[] hatIds)` for every site account with a linked wallet, one hat id repeated; `viewHat(hatId)` for `supply`. Result states: same, "waiting" (queued row open), "differs".

Snapshot probe (read only, public API, run this session; part of V-evidence, repeat in the spike): `{ spaces(first: 1000, orderBy: "created", orderDirection: desc) { id private proposalsCount } }` returned `private: true` entries; then `{ proposals(first: 2, where:{space:"<id>"}) { id votes author space { private } } }` and `{ votes(first: 3, where:{proposal:"<id>"}) { voter choice } }` returned rows for such a space, with voter addresses `[VERIFIED: probe https://hub.snapshot.org/graphql, 2026-11-24]`.

Weighted roles, cited and not run (`score-api` `math/README.md`, `hats-protocol-hat-id/README.md`): one `hats-protocol-hat-id` strategy per role, `{"address": "<Hats>", "hatId": "<dotted id>"}`, each optionally wrapped in `math` `multiply`.

## State of the Art

| Old | Current | Impact |
|-----|---------|--------|
| Hats app and subgraph as management layer | Company closed 24 Jun 2026 `[CITED: single secondary source]`; contracts immutable | Keep every read on RPC (R6) |
| `hats-protocol-single-vote-per-org` (subgraph read) | `hats-protocol-hat-id(s)` (chain read) | Use the chain-read ones (STACK) |

Runtime State Inventory: not a rename or migration phase; omitted.

## Assumptions Log

| # | Claim | Section | Risk if Wrong |
|---|-------|---------|---------------|
| A1 | Deployed Hats v1 bytecode equals tag `v1` source | Standard Stack | Behaviour differs; S12 on the live contract covers it |
| A2 | A group Safe as eligibility address falls back to `!badStandings` (re-mint works) | C2 | Leaving would not be reversible; S12 check 1 |
| A3 | The ERC-1155 copy Hats imports emits the standard `TransferSingle` (hat id not indexed) | C4 | A topic filter by hat id would work; S12 check 4 |
| A4 | Keys held off the device mean a lost device keeps the same address | S11 | D-11 step 1 never applies; spike S11 |
| A5 | Module behaviour on release tags equals `main` | S6 | Spike must pin a tag |
| A6 | `math` `multiply` composes over a hat strategy as the README table says | S9 | Weights need another route; spike S9 |

## Open Questions

1. **Should a group ever link its tree under a community hat?** Known: three costs (C1). Unclear: whether nesting (G7, parked) wants it. Recommendation: no link by default; revisit with the nesting design.
2. **Who is the claims-hatter reviewer?** His (H4). No question file now: nothing builds before S6; the record names the gate.

## Environment Availability

| Dependency | Required By | Available | Version | Fallback |
|------------|------------|-----------|---------|----------|
| Public JSON-RPC (Gnosis, Arbitrum, Ethereum, Base, Optimism, Celo, Sepolia) | cost, deployed-code check | yes (read only) | n/a | none needed |
| GitHub raw, docs sites, Snapshot hub API | sources, C6 probe | yes | n/a | none needed |
| `forge`, `cast`, `anvil` | spikes S6, S12 | no | n/a | the build lane installs; nothing here runs them |
| Node 24, PHP | not used | yes | n/a | n/a |
| Running Drupal, Docker, drush | not used | not touched | n/a | n/a |
| `~/Code/localnodes/lead-handoff/questions/` | question files, if any | yes (not a git repo) | n/a | n/a |

## Validation Architecture

Deliverables are documents, so validation is repo-root shell. `REC` is `.planning/workstreams/architecture/phases/02-roles-role-tokens-and-source-of-truth/02-DECISION-RECORD.md`. Fixed strings: ruling citations as `ID (MM-DD)`; paper-test rows `| co-op house |`, `| market vendor |`, `| maker space studio |`, `| meetup chapter |`, `| online guild |`, `| giving project |`, each with `| <same name>, web3-off |`; lifecycle rows `| joining |`, `| leaving |`, `| removal |`, `| lost wallet |`, `| drift |`, each naming the payer as `fee account` or `no chain change`; requirement ids `ROLE-01` to `ROLE-04`; owner questions written "not yet answered" on any line naming a ruled id. I ran V1-V4, V5c, V6, V7 and V8 against planted good and bad files this session: the good file printed nothing (V6 printed `notes ok`); a missing ruling, a missing web3-off row, a missing spike, a payer-less row and an out-of-lane path each printed a line; the register's own phrases pass only because of the explicit strips in V4.

### Test Framework
| Property | Value |
|----------|-------|
| Framework | shell (`grep`, `perl`, `test`, `git`) |
| Config file | none; Wave 0 may write `02-checks.sh` holding V1-V8 |
| Quick run command | V1-V4 |
| Full suite command | V1-V8 |

### Phase Requirements → Test Map
| Req ID | Behavior | Test Type | Automated Command | File Exists? |
|--------|----------|-----------|-------------------|-------------|
| ROLE-01..04 | each id referenced | doc | V3 | Wave 0 (record) |
| ROLE-02 | six groups plus web3-off rows | doc | V2 | Wave 0 |
| ROLE-04 | five lifecycle rows each name who pays | doc | V8 | Wave 0 |
| ROLE-01, 02, 03 | spikes S6, S9, S11, S12 carried | doc | V7 | Wave 0 |
| all | rulings dated, none called open | doc | V1, V4 | Wave 0 |
| all | nothing outside the lane changed | repo | V5 | yes |
| hand-off | notes exist | doc | V6 | partly yes |

```sh
REC=.planning/workstreams/architecture/phases/02-roles-role-tokens-and-source-of-truth/02-DECISION-RECORD.md
# V1 rulings quoted with register dates (prints MISSING lines only)
for p in G1:11-12 G2:11-12 G3:11-12 G4:11-12 G5:11-12 F1:11-03 F2:11-11 F8:11-12 F11:11-12 S9:11-20 D14:11-08 D15:11-08 F32:11-24; do
  id=${p%%:*}; d=${p##*:}; n=$(grep -cE "\b$id \($d\)" "$REC"); [ "$n" -ge 1 ] || echo "MISSING $id ($d)"; done
# V2 six groups, each with a web3-off row
for g in "co-op house" "market vendor" "maker space studio" "meetup chapter" "online guild" "giving project"; do
  a=$(grep -c "^| $g |" "$REC"); b=$(grep -c "^| $g, web3-off |" "$REC"); { [ "$a" -ge 1 ] && [ "$b" -ge 1 ]; } || echo "MISSING $g ($a/$b)"; done
# V3 requirements referenced
for r in ROLE-01 ROLE-02 ROLE-03 ROLE-04; do grep -q "$r" "$REC" || echo "MISSING $r"; done
# V4 no ruled id on a line that also says "open" (must print nothing); strips: "Open Social" and the register's own words
perl -pe 's/Open Social//gi; s/feel open to communicate//g; s/off for open groups//g; s/open circle//gi' "$REC" | grep -nE '\b(G1|G2|G3|G4|G5|F1|F2|F8|F11|S9|D14|D15|F32)\b' | grep -niE '\bopen\b'
# V5a/b scope: base f6630a11; ignores the two untracked files (must print nothing)
git diff --name-only f6630a11 HEAD | grep -v '^\.planning/workstreams/architecture/'
git status --porcelain | grep -v '^.. \.planning/workstreams/architecture/' | grep -v '^?? \.planning/workstreams/v4/\.verification-ledger\.json$'
# V5c files outside git: the record ends with "## Files written", one path per bullet; each must be inside the lane (must print nothing)
sed -n '/^## Files written/,$p' "$REC" | grep -E '^- ' | grep -vE '^- (`?\.planning/workstreams/architecture/|`?~/Code/localnodes/lead-handoff/questions/)'
# V6 hand-off notes exist and carry the phase 2 items
grep -q "CONN-03" .planning/workstreams/architecture/V4-NOTES.md && grep -q "member-hat-auto-grant" .planning/workstreams/architecture/TODO-MAP.md && echo "notes ok"
# V7 spike cards in the record
for s in S6 S9 S11 S12; do grep -q "\b$s\b" "$REC" || echo "MISSING spike $s"; done
# V8 lifecycle rows name who pays
for l in joining leaving removal "lost wallet" drift; do r=$(grep -E "^\| $l \|" "$REC" | head -1); [ -n "$r" ] || { echo "MISSING row $l"; continue; }; echo "$r" | grep -qE 'fee account|no chain change' || echo "NO PAYER in row $l"; done
```
V1-V5 and V7-V8 print nothing when green; V6 prints `notes ok`. V5a/b were run against the current tree and printed nothing. `find ~/Code/localnodes/lead-handoff -newer ...` is **not** used: it prints other agents' files (pitfall 7).

### Sampling Rate
- **Per task commit:** V1-V4 once the record exists; V5 always.
- **Per wave merge:** V1-V8.
- **Phase gate:** all green, then a read-through that each ruling quote matches `.planning/RULINGS-REGISTER.md` (G11 is a lead decision, not his) and that no tag in the record is stronger than here.

### Wave 0 Gaps
- [ ] `02-DECISION-RECORD.md` with the fixed row labels and a final `## Files written`
- [ ] optional `02-checks.sh` with V1-V8
- [ ] `V4-NOTES.md` and `TODO-MAP.md` already carry the phase 2 items (V6 checks); add S6, S9, S11, S12 and C1 to `V4-NOTES.md` for the chief

## Security Domain

`security_enforcement` is not set in `.planning/config.json` (treated as enabled).

| ASVS Category | Applies | Standard Control |
|---------------|---------|------------------|
| V4 Access Control | yes | Group roles are the only site permission source (D-01); site roles never read a private group (G1, D-15); chain owners never create a Group role; no host key holds a hat or an allowlist (C5) |
| V8 Data Protection | yes | tokens, mints and burns are public and permanent (C4); voting pages are readable by address (C6); the disclosure says so |
| V5 Input Validation | no | no input surface designed here |
| V2/V3/V6 | no | no sign-in, session or cryptography design; recovery is spike S11 |

| Threat | STRIDE | Mitigation |
|--------|--------|------------|
| Host key decides who may vote | Elevation of privilege | no allowlist or hatter hat held by a host key (C5) |
| Linked tree lets the parent take a group's top hat | Elevation of privilege | never link trees by default (C1) |
| Membership of a private group read from the chain | Information disclosure | D-16: no tokens by default for non-public groups; labels without the group's name; secret groups wait for the release |
| A flagged-private voting space presented as private | Information disclosure | never say "unlisted" or "private" about it (C6) |
| Wallet swapped by a site role | Spoofing | replace-my-wallet needs the account's own email plus the new wallet's signature (D-11) |
| Silent loss of votes after an eligibility switch | Denial of service | pre-fill, then switch; reconcile read (C8) |

## Sources

### Primary (HIGH, read as files this session)
- `Hats.sol`, `HatsIdUtilities.sol`, `Interfaces/HatsEvents.sol`, `test/Hats.t.sol`, `.gas-snapshot` at `https://raw.githubusercontent.com/Hats-Protocol/hats-protocol/main/...` (sha `b23340f8`, 2023-07-10)
- `multi-claims-hatter/src/MultiClaimsHatter.sol`, `allowlist-eligibility/src/AllowlistEligibility.sol`, `agreement-eligibility/src/AgreementEligibility.sol` on `main`; `Hats-Protocol/subgraph` README and `schema.graphql`
- `snapshot-labs/score-api` strategies `hats-protocol-hat-id`, `hats-protocol-hat-ids`, `math`; `snapshot-labs/snapshot.js` `src/schemas/space.json`; `snapshot-labs/snapshot-hub` `src/helpers/spaces.ts`, `src/graphql/operations/proposals.ts`, `src/graphql/schema.gql`
- In-repo, `Read` this session: `SG/src/Codec/HatsCodec.php:9-70`, `SG/src/Service/SetupPlanner.php:236-243`, `SG/src/Codec/HatId.php:36-39`, `SG/modules/safe_governance_group/src/MembershipQueue.php:192-211`, `SIWE/src/Service/EthereumUserManager.php:210-213`, `SG/modules/safe_governance_group/src/Form/VotingSetupForm.php:314-316`; printed with `sed` (not `Read`), so cited only as "from CONTEXT, not re-read": `MembershipQueue.php:125-150` (`onWallet`), `SIWE/siwe_login.module:120-130`, `gas_sponsor/README.md` seam table
- Public RPCs and `hub.snapshot.org/graphql` (probes, 2026-11-24); `.planning/RULINGS-REGISTER.md` rows G1-G5, F1, F2, F8, F11, S9, D14, D15, F32
### Secondary (MEDIUM, docs read through a summary)
- `docs.hatsprotocol.xyz` pages: linking trees, transferring hats, making hats claimable, agreement and allow-list eligibility, v1 subgraphs, fetching wearers, sitemap
- `docs.snapshot.box` voting strategies, space settings, API; `docs.waap.human.tech` support, architecture, gas tank, `llms.txt`
### Tertiary (LOW)
- RootData project page (Hats Protocol closure), via search summary; CoinGecko price reading; `research/STACK.md` rows not re-read against code

## Metadata

**Confidence breakdown:**
- Standard stack: MEDIUM (contract source read; module tags and deployed bytecode not matched)
- Architecture: HIGH (the design follows locked decisions; facts here only refine)
- Pitfalls: HIGH where tied to source lines; A2, A3, A4 are inference

**Research date:** 2026-11-24
**Valid until:** 2026-12-08 (module repos, Snapshot strategies and WaaP docs move; Hats contracts are immutable)
