# Phase 2: Roles, role tokens and source of truth - Context

**Gathered:** 2026-11-24 late (assumptions mode; no person present: the lane lead decided each gate and recorded the reason, H6/H37)
**Status:** Ready for planning (decision-record and hand-off work only; no product code)

<domain>
## Phase Boundary

Name the source of truth for every role relation and the direction of every mapping, give each kind of group a role structure from one shared catalogue, state what holds with web3 off, and cover the whole role lifecycle (joining, leaving, removal, lost wallet, drift) with who pays each on-chain change, so the funds/voting and platform lanes build one role model. Requirements ROLE-01..04 (`../../REQUIREMENTS.md`). Kinds and the set-up record are phase 1; features, decisions without a fund and spending are phase 3; the Community Safe handover is phase 4.

Owner rulings in force (quoted in `../../MILESTONE-ASSUMPTIONS.md` §1 and below, never open): G1, G2, G3, G4, G5, F1, F2, F8, F11, F13, W1, S6, S9, D14, D15, F32, X5. Lead rule in force: G11 (11-20, lead).

Path roots used below: `SG` = safe_governance 1.0.0-alpha3, `GT` = group_treasury 1.0.0-alpha8, `SIWE` = siwe_login (pinned releases, read in the `p253-templates` worktree under `html/modules/contrib/`); `OS-FG` = Open Social 13.1.0 `social_group_flexible_group/config`.
</domain>

<decisions>
## Implementation Decisions

### Role relations, source of truth and direction (ROLE-01)
- **D-01:** Six role relations, each with one source of truth. **Group membership and Group roles:** Drupal Group (roles on the membership); direction site → chain only. **Decision roster:** `localnodes_consensus` roster (p253, C253 D-09), approved by the group's managers; no role grants roster status by itself. **Role tokens (Hats):** a mirror of Group roles, written site → chain through the queue the fund's owners approve, never read back into Group roles (A8 confirmed). **Fund approvers:** see D-02. **Site roles:** map to nothing on chain and give no reading of any group (G1). **Connected outside groups (CONN-03):** see D-04. Evidence: `SG/modules/safe_governance_group/src/MembershipQueue.php:89-127` reacts to membership insert, update and delete; `:336-366` reads the chain only to avoid duplicate rows; p253 R-01 (chief, 11-24): "the organizer is the Group's own manager role; a template names which roles it shows; no site-wide role grants anything". Reason: one writer per relation; a web3-off site (A9) has the same role model, and no permission check needs a chain read.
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
- **D-16 (O10, lane decision; not filed with the owner):** for a **non-public group** (house, studio), voting with member tokens is an **opt-in at voting setup**, with a plain "How this works" note that the group's voters become readable outside the site (research: a voting space flagged private is only left off a front-page list, and its votes and voter addresses stay readable, so the note never says "unlisted" or "private"). By default such a group decides by consensus (salted fingerprint, no addresses on chain: p40 D-13; BUILD-GUIDANCE §3) and pays through approvers. Two guards: on-chain labels for a non-public group never carry its name (today `SG/src/Service/SetupApprovals.php:222` passes the group name to the top token, and `VotingSetupForm.php:318` names the voting page after the group; a `safe_governance` release); and a **secret** (members-only) group cannot turn token voting on until that release lands (G11: "A signed-out visitor never sees a members-only group's name"). D14's default applies once voting is on. Reason: G2 ("disclose only what cannot be fixed yet") and G1. Not filed: it adds an opt-in and a disclosure but changes no public promise; if published copy ever promises member privacy for voting groups, it becomes his (H4). **Amended 2026-11-24 (fifth lead, phase 9 discuss, conflict X4):** the secret-group guard ("cannot turn token voting on until that release lands") applies only if he picks B on ARCH-08. While ARCH-08 is not yet answered, nothing is blocked and nothing is hidden (the laptop lead's standing instruction; phase 3 D-04a, phase 5 D-12, BUILD-GUIDANCE §6). The opt-in, the "How this works" note and the no-name label release stand. Plan 02-02's "While B holds" lines read "if he picks B".

### Claude's Discretion
- Machine names of new roles (`flexible_group-approver` is the obvious one); the layout of the role-relations table and the per-kind display-name table.

### Folded Todos
- `2026-11-12-staff-role-names-in-optional-modules.md` (D-05, D-15).
- `2026-11-12-existing-sites-keep-wide-roles.md` (D-15).
- `2026-11-08-member-hat-auto-grant-contract.md` (claims hatter: stays a later option for D-09; the contract reviewer is his; spike S6).
- `2026-11-08-reputation-weighted-votes.md` (D-08, strategy as data only).
- `2026-11-12-leaver-keeps-reading-own-pages.md` (D-10: reading follows G4/G5; the conflict with main's test stays listed, not picked here; p253 R-03 note in BUILD-GUIDANCE §7).
</decisions>

<canonical_refs>
## Canonical References

**Downstream agents MUST read these before planning or implementing.**

- `.planning/workstreams/architecture/MILESTONE-ASSUMPTIONS.md` — rulings (§1), A5, A8, lane decisions, working assumptions (§4a)
- `.planning/workstreams/architecture/phases/01-kinds-templates-and-the-group-record/01-CONTEXT.md` D-01..D-04, D-02a, D-11 (set-up record, catalogue subset, privacy service)
- `.planning/workstreams/architecture/research/ARCHITECTURE.md` §4 (roles); `research/PITFALLS.md` R1-R7; `research/STACK.md` area 2 and spikes S6, S9
- `.planning/RULINGS-REGISTER.md` rows G1, G2, G3, G4, G5, G11, F1, F2, F8, F11, F13, W1, S6, S9, D14, D15, F32, X5
- `.planning/workstreams/v4/phases/25-group-governance-snapshot-zodiac-hats/25-CONTEXT.md` D-05, D-13, D-17, D-28, D-34 (lead text)
- `.planning/workstreams/v4/phases/25.3-group-templates/25.3-CONTEXT.md` D-09, D-11; on branch `p253-templates` rows R-01, R-03
- `.planning/workstreams/v4/REQUIREMENTS.md:127` (CONN-03), SANC-04
- Lane branches read-only: `p38-approver-nudge` (38-CONTEXT D-06, D-18), `p40-consensus-record` (40-CONTEXT D-08, D-13, D-20), `p41-community-safe` (41-CONTEXT D-02, D-10; 41-RESEARCH:300,405)
- Code: `SG/modules/safe_governance_group/src/MembershipQueue.php`, `SG/src/Service/{SetupPlanner,SetupApprovals,SignerSync,MembershipRunner,SetupRunner}.php`, `SG/src/Codec/{HatsCodec,HatId}.php`, `GT/group_treasury.module:359-441,890-892`, `SIWE/src/Service/EthereumUserManager.php:210-213`, `html/modules/custom/localnodes_platform/localnodes_platform.install:117-258`, `localnodes_platform.module:163-165,714-718`
</canonical_refs>

<code_context>
## Existing Code Insights

### Reusable Assets
- `MembershipQueue` (queue of token mints and removals approved by owners, D14 pre-selection), `SignerSync` (owners read back), `_group_treasury_sync_signers` (role → proposed owner change), `HatsCodec`/`SetupPlanner` (minimal tree, up to 14 child levels).
- G1 narrowing in `localnodes_platform.install` re-applied on every module install.

### Established Patterns
- Site → chain changes are always proposals that the fund's owners approve; nothing on chain changes a site role.
- Gas for members is paid by the community's sponsor (gas_sponsor relayer).

### Integration Points
- Approver role (D-02) replaces the manager-role trigger in `group_treasury`'s signer sync; the Community Safe opts out after handover step 1.
- The may-decide list (D-03) joins p253's roster with `MembershipQueue` triggers.
- Replace-my-wallet (D-11) touches `siwe_login` (field lock, `AccountHasWallet`) and `MembershipQueue::onWallet()`.
- Private-group labels (D-16) touch `SetupApprovals.php:222` and `VotingSetupForm.php:318`.
</code_context>

<specifics>
## Specific Ideas

- His words that frame this phase (11-23, paraphrased): he asked whether different group types will certainly have different roles; the member-and-proposer tree is somewhat prescriptive (RaidGuild's large tree as his example); "he wants Hats roles to match site/Group roles, with display and actions based on them" (laptop note, `LHM/architecture-for-all-group-kinds.md:12`).
- Paper test (to be completed in the record):

| Group | Roles shown | Tokens | Recovery | Web3 off |
|---|---|---|---|---|
| Co-op house (community visibility, invite or request) | member, organiser, approver; roster approved by organisers | none by default (non-public, D-16); if voting is opted in: member and proposer, D14 pre-selects | replace my wallet (D-11); approver swapped by the other approvers; F11 nudge | member, organiser, roster, consensus |
| Market vendor (public page, request) | vendor (member), vendor organiser, approver; the market steward sits in the everyone-group | member and proposer only if the vendor turns voting on | same | same roles, no fund |
| Maker-space studio | member, organiser, key-holder (site-only), shop steward | none by default (non-public); a steward branch only on the advanced path | same | all roles as Group roles |
| Meetup chapter (public) | member, host (organiser), co-host | none (no fund, D-07) | site account only | same |
| Online guild (public) | member, steward, proposer, moderator (site-only) | member and proposer plus branches (up to 14 levels); a connected outside tree is suggestions only (D-04) | own tree: re-mint approved by owners; connected tree: outside our site | roles work, no tokens |
| Giving project (public) | member, organiser, approver; donors are not members | member and proposer if voting is on | same | same |
| Web3-off site | every row above as Group roles plus roster | none; map inert, "not available on this site" | password or site account | n/a |
</specifics>

<deferred>
## Deferred Ideas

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

### From phase research (02-RESEARCH.md, 11-24 late)
- Re-minting after removal works (D-10); `transferHat` is the one-call wallet swap for D-11 step 2; drift (D-12) also covers a wearer renouncing, a status check burning a token and an eligibility switch zeroing voters.
- **Keep each group's token tree unlinked:** a linked tree's top is no longer its own admin and only the parent can unlink, which would break phase 1 D-15 (a leaving group cannot be blocked). research/STACK.md's linking row is wrong on this.
- Spikes for build lanes: S6 claims hatter, S9 weighted roles, S11 sign-in recovery keeps the address, S12 fork checks.

### Unverified (carried to research)
- Hats facts beyond the calls in our code: whether wearers can be listed (events, subgraph) rather than only checked one by one; re-mint after `setHatWearerStatus(false, true)`; admin transfer; tree linking for X5 and nesting.
- Whether the sign-in service's recovery keeps the same address (decides D-11 step 1).
- Relayer cost per mint on candidate networks (R3 figures are estimates).
</deferred>

---

*Phase: 02-roles-role-tokens-and-source-of-truth*
*Context gathered: 2026-11-24*
