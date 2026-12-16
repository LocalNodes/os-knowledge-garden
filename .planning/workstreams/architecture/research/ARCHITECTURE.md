# Architecture Research: A1.0 "Architecture for every kind of group"

**Domain:** Drupal install profile (Open Social 13.1.0 on Group 2.3.2) with an optional Safe/Hats/Snapshot web3 stack, deployed per community (LocalNodes)
**Researched:** 2026-11-24 (architecture workstream, discuss-and-research only, no product code)
**Overall confidence:** MEDIUM-HIGH. Code facts are HIGH where marked VERIFIED. Every design is a recommendation, and the owner rules the open questions listed in section 10.

## How to read this file

Evidence labels used on every claim that carries weight:

- **[V]** VERIFIED: the line was opened in this run (read-only), in the architecture worktree (hub main `52ea0d90`) or in the pinned contrib worktrees under `voted-fund-refusal/` (`git status` clean in all four; HEADs `group_treasury 1.0.0-alpha8`, `safe_governance 1.0.0-alpha3`, `safe_smart_accounts 1.0.0-alpha7`, `gas_sponsor eae1283`) or Open Social 13.1.0.
- **[S]** per sweep: taken from `SOURCES-SWEEP-1124.md` or a research note and not re-opened here. Line numbers in the other lane's notes may be from another worktree.
- **[U]** UNVERIFIED: not in any file I could open (the relayer repo is not in these worktrees; no Hats, EAS, Safe-module or protocol-kit behaviour is asserted from memory). Each [U] is a research flag for the phase that depends on it.

Short names: `AS` = `MILESTONE-ASSUMPTIONS.md` (section 1 is locked and is never contradicted here), `SW` = `SOURCES-SWEEP-1124.md`, `C253` / `C25` = phase 25.3 / 25 CONTEXT, `REQ` = `v4/REQUIREMENTS.md`, `LADDER` = `COMMUNITY-LADDER-1112.md`, `FED` = `regen-1124/federation-and-hubs.md`, `QF` = `regen-1124/qf-round-options.md`, `DIR` = `regen-1124/directory-skeleton.md`, `LH/` = `~/Code/localnodes/lead-handoff/`, `OS` = Open Social 13.1.0 at `voted-fund-refusal/html/profiles/contrib/social/modules`. Register ids (G3, D18, F24, ...) are quoted from AS section 1.

Where an option needs an owner decision this file lays out the options and a recommendation and says "OWNER". Where it is a lane or lead choice it says "LANE".

---

## 1. Recommended architecture in one page

```
                       SITE (one LocalNodes install = one community, G6/U2)
 ┌──────────────────────────────────────────────────────────────────────────────┐
 │ TEMPLATES (config/install, source of truth, deploy fresh)                     │
 │   community_template.*  ──names──►  group_template.*  (NEW config entity)     │
 │   (exists, 4 files)                 kind wording, feature defaults,           │
 │                                     role catalogue subset, hat tree,          │
 │                                     decision rules, allowance default ($0)    │
 ├──────────────────────────────────────────────────────────────────────────────┤
 │ PER-GROUP RECORD  group_setup (NEW content entity, revisioned, 1 per Group)   │
 │   kind · template id+version · confirmed values · feature switches ·          │
 │   fund policy (allowance, default OFF/$0) · decision method · hat map         │
 ├──────────────┬───────────────┬──────────────────┬────────────────────────────┤
 │ Group (one   │ FeatureAccess │ DecisionRecords  │ Roles                      │
 │ type: flexi- │ (route/tab/   │ (interface;      │ Group roles = intent       │
 │ ble_group)   │  relation     │  providers:      │ Hats = projection via the  │
 │ + Open Social│  create-      │  consensus round,│ approval queue; Safe       │
 │ stock        │  access gate) │  passed vote,    │ owners = chain truth for   │
 │              │               │  meeting report) │ signing                    │
 ├──────────────┴───────────────┴────────┬─────────┴────────────────────────────┤
 │ web3 layer (WEB3_ENABLED only)        │ Spend front door (one form, two       │
 │  Community Safe (home: everyone-group)│ executors: approver signatures |      │
 │  Group Safes · Hats · Snapshot/Reality│ passed vote) + decision-link          │
 │  fee wallet (key-held relayer)        │ precondition + allowance check        │
 │  anchor intent (D18) · funding rounds │                                       │
 ├───────────────────────────────────────┴──────────────────────────────────────┤
 │ PUBLIC SURFACE                                                                │
 │  public feed (list of signed-out-readable pages) ─► hubs read it (pull)       │
 │  directory_entry (own entity, optional link to a Group)                       │
 └──────────────────────────────────────────────────────────────────────────────┘
```

Seven recommendations, each argued below:

1. **Kinds (section 3):** keep one Drupal group type, `flexible_group`. Record the kind per group in a new revisioned `group_setup` entity. Per-group feature switches and per-group fund policy live there. A Drupal group type per kind costs 18 hard-coded Open Social sites to patch, about 50 config files and 11 group roles per kind, and fixes a group's kind for life. OWNER (he leans toward types being legitimate).
2. **Roles (section 4):** Group roles are the source of truth for intent; Hats are a projection reconciled through the existing Safe-approved queue; Safe owners stay the on-chain truth for signing; connected DAOs are read-only chain-to-Drupal. A per-kind hat tree is generated from the template's role list, which requires generalising three fixed hat fields and one fixed batch.
3. **Features and spending (section 5):** one front door for payments with two executors (approver signatures, passed vote), a server-checked decision link, and a per-group allowance record that starts at $0. Decisions without a fund are consensus rounds and meeting reports; a majority vote without a fund needs a new engine and is not recommended in this cycle.
4. **Community Safe (section 6):** make the Community Safe the fund of the existing everyone-group (`{site}`), which reuses fund creation, the relation, voting and the host-power check. The handover to Group Safes needs nested (contract) signatures that the verifier rejects today. Who pays the first creation is OWNER (A13).
5. **Public record (section 7):** signed responses plus one fingerprint per closed decision, anchored by a new fee-wallet intent. Private groups need a salted commitment. Without web3 the record stays a site record and says so.
6. **Funding rounds (section 8):** own pages, a matching pool held in the Community Safe, payout through the same spend door. Blocked on the network choice (F16) and not ruled (F28 words).
7. **Directory and federation (sections 9, 10):** the directory entry is its own entity; sharing public pages is built first as a public feed plus a hub reader (pull), and the shared public pair is an optional later optimisation. Both are OWNER.

**Web3-off rule for the whole milestone (AS A9):** every area below has a "web3 off" line. The Setup record, templates, features, roles (Group and site), consensus decisions without signing, the directory and the public feed work on a site with `WEB3_ENABLED=false` (the default, `CLAUDE.md`). Funds, votes, hats, the Community Safe, signed responses, anchoring and rounds exist only when web3 is on.

---

## 2. What exists today (verified integration facts)

### 2.1 Group type, templates, setup

| Fact | Evidence |
|---|---|
| Every group is `flexible_group`. Our non-test code names it in 12 files; 48 test files; 5 non-test yml (4 demo `group.yml`, 1 `info.yml` module dependency). | counted this run [V] |
| Only one literal comparison in our own runtime code. | `localnodes_platform/src/Controller/GuideController.php:171` [V] |
| Hard-coded creation of every starting group. | `OrganizerCommands.php:293,314,412,423,739,743` [V]; role id `flexible_group-group_manager` at `:434` [V]; `localnodes_import.install:58` [V] |
| Per-type permission names granted to site roles. | `localnodes_platform.install:172` (`create flexible_group group`), `:220` (`view community flexible_group group`), `:227` (`view members ...`), `:240` (`view public ...`) [V]; group-feature switches written for this type only at `:440,450-451` [V] |
| Visibility field is tied by name, not by bundle. | `field_flexible_group_visibility` read at `localnodes_platform.module:194`, `PackCommunityGroup.php:72-73`, `ReportAudience.php:169-172`, `PrivateHouseQuerySubscriber.php:71-73` [V]. Open Social's course types attach the same field storage to their own bundle (`field.field.group.course_basic.field_flexible_group_visibility`) [V], so the field can serve another type. |
| Other group-type names compared. | `localnodes_platform.module:193` (`closed_group`, `secret_group`), `ReportAudience.php:166` [V] |
| A community template is a thin recipe; the kind of a group is recorded nowhere per group. | `OrganizerCommands.php:286-347` creates the starting groups and stores one state key `localnodes.community_template` holding `{id, version, groups:[{group id, everyone, group_template}], repeatable}` [V]; the schema `localnodes_platform.community_template.*` has `groups[]` and `repeatable[]` with `kind`, `label`, `group_template` strings [V]; the four templates `housing_coop`, `market`, `neighbourhood_association`, `single_house` exist (market and housing_coop opened) [V]. `group_template` is named, never applied (`house_v1` is a name only). |
| Per-kind wording today is site-level, keyed by community template id. | `GroupTour.php:46-54` (`housing_coop` -> co-op/houses, `market` -> market/vendors, `neighbourhood_association` -> neighbourhood/blocks; `DEFAULT_NOUNS`) [V]; template state read at `FirstLanding.php:62,245` [V] |

### 2.2 Open Social 13.1.0: what a second group type would meet

- **Hooks exist:** `hook_social_group_types_alter` (`social_group.api.php:26`) and `hook_social_group_settings_alter` (`:378`) [V], invoked at `social_group.module:421,457,517,768` and in the invite, request and welcome modules (`social_group_invite.module:408`, `SocialGroupRequestFormHooks.php:124`, `social_group_welcome_message.module:61`) [V]. No module of ours implements either (`git grep` exits 1, SW [S]).
- **Behind an alter hook (default arrays you can extend):** `social_group.module:420,456,516,764`, `social_group_invite.module:402`, `SocialGroupRequestFormHooks.php:120`, `social_group_welcome_message.module:56` = 7 sites [V].
- **Hard-coded, not reachable by any hook** (a new type falls into the "other" branch or is excluded): 18 sites in 12 files [V]:

| File | Lines |
|---|---|
| `social_post/src/PostAccessControlHandler.php` | 113 |
| `social_post/src/Form/PostForm.php` | 199 |
| `social_group/src/Plugin/Join/SocialGroupDirectJoin.php` | 103 |
| `social_group_invite/src/Plugin/Join/SocialGroupInviteJoin.php` | 129 |
| `social_group_invite/social_group_invite.module` | 884, 898, 925 |
| `social_group_request/social_group_request.module` | 102, 290, 317 |
| `social_group_request/src/Hooks/SocialGroupRequestFormHooks.php` | 49, 249 |
| `social_group/src/Plugin/Block/GroupAddBlock.php` | 172 |
| `social_group/social_group.module` | 2818 (view-mode key `groups_type_flexible_group`), 3006 (`field_group_address` load) |
| `social_profile/.../GroupAffiliationWidget.php` | 361 |
| `social_content_block/.../FlexibleGroupContent.php` | 14 (plugin annotation `bundle`) |
| `custom/group_core_comments/.../CommentGroupContentFormatter.php` | 168 |

  What each does to a non-flexible type was not exercised (a clone spike was recommended in the owner's note, `LH/laptop-memory-1124/architecture-for-all-group-kinds.md`). The join plugins and the request and invite branches matter most: they decide whether a person can request to join or be invited. **This means AS A2's "if wrong" cost partly applies: the hooks exist, but a type per kind still needs patches in `patches/` (Open Social is "someone else's code", `CLAUDE.md`), each with a draft issue in `patches/issues/<name>.md`.**
- **What one type costs in config:** `social_group_flexible_group/config/install` has 50 files [V]: 11 group roles (`83776d798`, `a416e6833`, `admin-insider`, `anonymous`, `ba5854c29`, `cm-insider`, `group_manager`, `member`, `outsider`, `sm-insider`, `verified`), three relation configs (`group_membership`, `group_node:event`, `group_node:topic`), field configs, nine form and view displays [V]. Open Social's own `social_course_basic` repeats the pattern for a second type [V], which is the best available cost estimate.
- **Where site roles meet Group roles:** as synthetic Group roles with a `global_role`. `flexible_group-sm-insider` has `scope: insider`, `global_role: sitemanager`, **`admin: true`**, `permissions: {}`; `ba5854c29` is the outsider twin; `83776d798`/`a416e6833` do the same for contentmanager and administrator [V]. A site manager therefore passes every group permission check in every group. This is the surface G1 wants narrowed. `localnodes_import.install:53-58` relies on it [V].
- **The bundle cannot change:** the bundle key is created read-only (`core/lib/Drupal/Core/Entity/ContentEntityBase.php:1450-1454`) [V].
- **Relation plugins (features) are per type:** `social_group_treasury.install:48` loops `['flexible_group']` only and calls `createFromPlugin($group_type, 'group_safe_account:safe_account')` [V]. Group permissions are per role per type. The treasury default-permission loop at `social_group_treasury.install` (the `loadMultiple` over all types) grants by `{type}-group_manager` and `{type}-member` role ids [V].
- **A per-group switch precedent exists in Open Social:** `field_group_posts_enabled` is a boolean on the group (default 1, `field.field.group.flexible_group.field_group_posts_enabled.yml` [V]) read by `PostGroupBlock.php:81-83` to refuse posting for non-editors [V]. The pattern is "a per-group field, checked in an access path, default on".

### 2.3 Our contrib modules (pinned)

| Fact | Evidence |
|---|---|
| Fund = Group relation `group_safe_account:safe_account`, cardinality 1, one fund per group (second one throws "Group already has a treasury"). | `GroupSafeAccount.php` `defaultConfiguration()` [V]; `GroupTreasuryService.php:55,75,94` [V] |
| Votes need a fund: `safe_governance_group` depends on `group_treasury`; setup refuses with "Set up the group fund first". | `safe_governance_group.info.yml` [V]; `VotingSetupForm.php:237-248` [V]; `MembershipQueue::readyRecord` `:391-403` [V] |
| Voting record is per Safe+network, not per group. | `UniqueSafeNetwork` constraint in `src/Plugin/Validation/Constraint/` [V listing]; `VotingSetupForm::recordFor($em, $safe)` [V] |
| The hat tree is fixed in schema and in the setup batch: `top_hat`, `member_hat`, `proposer_hat` fields. | `SafeGovernance.php:112` [V]; `SetupPlanner.php:238-239` (two `createHat`), `:242,246` (mint to owners) [V]; `HatId.php` constants `MEMBER_INDEX=1`, `PROPOSER_INDEX=2`, 14 child levels at 16 bits each [V] |
| Queue changes are a fixed list of five. | `GovernanceMemberChange.php:66-75` (`add_member`, `remove_member`, `add_proposer`, `remove_proposer`, `remove_member_and_proposer`) [V] |
| Join/leave queue a hat; managers get the proposer hat; site-role insiders do not. | `MembershipQueue.php:89-127` (reacts only to `group_membership`), `isManager :178-190` matches `{bundle}-admin` and `{bundle}-group_manager` only [V]. Note `flexible_group-admin` does not exist in the 13.1.0 config list (only `admin-insider`) [V], so only the stored `group_manager` role counts, which is correct for the host-never-owner rule. |
| Signers: proposer hat follows the chain's owner list. | `SignerSync.php:80,142,157` [V listing]; extension hook `hook_safe_governance_keeps_proposer_role` (`safe_governance.api.php:34`) [V] |
| Two payment paths share one builder. Approver: `TreasuryTransactionProposeForm::submitForm :352` saves a `safe_transaction` with `description` only (no decision reference) then signers approve and the execute route runs (`safe_smart_accounts.routing.yml:178-184`). Voted: `PaymentProposalForm` (`:60,143` use `group_treasury.payment_builder`) makes a Snapshot proposal; `ExecutionPipeline` carries it out through the Reality module. | [V] |
| `GovernanceProposal` already has a `kind` (payment or decision). A passed decision "stops at passed: nothing on the chain happens for it". | `GovernanceProposal.php:65` [V]; `ExecutionPipeline` class docblock [V] |
| Pre-send hooks: none. `safe_smart_accounts.api.php` offers only `signer_candidates :47`, `group_funds :70`, `send_held :113`, `approve_help :144`. | [V] |
| Signature verifier accepts ECDSA only; a contract signature (v=0), an approved hash (v=1) or anything else is `BAD_SIGNATURE`. | `SignatureVerifier.php:262-277` [V] |
| Settings changes (`addOwnerWithThreshold`, `removeOwner`, `swapOwner`, `changeThreshold`) are recognised call kinds. | `CallKind.php:25-26,72-75` [V] |
| Fund creation is group-scoped, journaled, and paid by the fee service when `require_sponsored_deployment` is on (fail-closed default: only an explicit FALSE lets a member wallet deploy). | `SponsoredFundCreation.php:40ff` [V]; `DeploymentMode.php:13-28` [V]; `SelfHostedRelayer::createFund :406`, `fundCreation(string $group_uuid) :430` [V] |
| Sponsorship of a group's Safe registers a voting `space` (non-empty). Whether a Safe with no space can be sponsored is not visible here. | `SelfHostedRelayer::registerGroup :143-170` [V]; relayer allowlist behaviour [U] (relayer repo not in these worktrees) |
| `GasSponsorInterface` is intent-only; no method receives or returns a key. | `GasSponsorInterface.php` docblock [V] |
| Host-power check exists and takes a list of configured host addresses. | `HostPowerCheck.php:182` (`check`), `:550` (`configuredHosts`) [V] |
| `GroupRoleAssignSubscriber` (group_treasury) is a stub: `getSubscribedEvents()` returns `[]`. | file read [V] |

### 2.4 Web3 on and off

`localnodes_web3` is the only module that depends on the contrib stack (`localnodes_web3.info.yml`: `siwe_login`, `safe_smart_accounts`, `safe_governance(_group)`, `gas_sponsor`, `group_treasury`, `social_group_treasury`) [V]. It is enabled only when `WEB3_ENABLED=true` (`CLAUDE.md`). A seam for "sign with the sign-in wallet" exists: `SignatureSession.php:235` calls `validator->validateMessage($message, $signature, self::PURPOSE, $uid)` (siwe_login's `SiweMessageValidator`, `localnodes_web3.services.yml:11,26`) [V], and `ExportSignatureProofInterface` in `localnodes_platform/src/Export/` is the precedent for "an optional proof the platform also works without" [V]. `siwe_login` itself is not in the architecture worktree; its verification internals are [U].

---

## 3. Area 1: kind modelling

### 3.1 The question restated

Is a kind of group (house, vendor, chapter, guild, giving project) a Drupal group type, or a record on one group type?

### 3.2 Options and costs

| | K1: one `flexible_group` + per-group Setup record (recommended) | K2: one Drupal group type per kind | K3: one type now, a type only where a kind needs a structural difference a record cannot express |
|---|---|---|---|
| Kind is changeable | Yes (record edit, with history). | **No.** Bundle read-only (`ContentEntityBase.php:1454` [V]); changing kind means a new group and a move. Runs against U8's "gentle default, advanced path" and X5 (a group that moves). | Mixed. |
| Per-kind roles | One shared catalogue on the type; a template shows a subset (UI filter). A kind-specific role exists on every group's role list. This is the honest cost against his "different types will def have different roles". | Natural: roles are per type (`group.role.{type}-*` with `group_type:` [V]). 11 roles to clone and keep in step. | Only for the exceptions. |
| Per-kind features | Per-group switch needed (section 5). | Native: relation plugins are per type [V]. But a type without a plugin is a structural exclusion, against G8, and adding a feature later to an existing group needs the plugin on its type anyway. | Mixed. |
| Open Social | No change. | 18 hard-coded sites in 12 files to patch plus upstream issues; 7 hook-backed arrays to extend via our own `hook_social_group_*_alter` (first implementations of those hooks in our code). Behaviour of join, request, invite and post access on a new type unproven [U]. | Same cost for each exception. |
| Our config and code | One record type, one config entity type, one access layer. | Plus ~50 config files and 11 roles per kind (the `social_course_basic` pattern [V]), four permission lines per site role per type at `localnodes_platform.install:172,220,227,240` [V], `social_group_treasury.install:48` array [V], demo content, `GuideController.php:171` branch [V]. | Same, per exception. |
| Contrib | `isManager` and the manager role id work unchanged. | `isManager` is bundle-derived (`MembershipQueue.php:183` [V]) so it works; `social_group_treasury.install:48` needs the new type (contrib change, a release). | Same. |
| Everything else (template version, applied state, wording, allowance, hat map) | Lives in the Setup record. | **Still needs the Setup record** (25.3 D-03 stores applied template id and version per group, history retained [S]). | Same. |

The last row is the key finding: **K2 is K1 plus the clone and patch cost.** The Setup record is required either way, so choosing K1 first loses nothing and defers the type decision to the first kind that genuinely cannot be expressed. K3 is therefore the safe landing: build K1, and treat a new type as an exception that needs a written reason.

### 3.3 The honest case for types (what the owner is weighing)

His words, paraphrased: he asked whether different group types will surely have different roles, and said that a fixed member-plus-proposer hat tree is somewhat opinionated (AS section 1, architecture direction; not a ruling). K1 meets this through a role catalogue plus a per-kind hat tree (section 4), but the Group roles list is shared, and Group permissions per role are shared. If a kind needs a **different permission set that cannot be expressed by choosing a subset of catalogue roles** (for example a kind where "member" may not see the member list), only K2 gives it natively. The paper test (phase 9) should look for exactly that case. OWNER decides K1, K2 or K3 (AS L8: a question file with the options and consequences).

### 3.4 Recommended design (K1)

**New config entity `localnodes_group_template`** (in `config/install`, versioned, id like `house_v1`), the missing "group template" that community templates already name:

```yaml
id: house_v1
version: 1
kind: house                 # machine name, recorded on the Group
label: 'House'              # what people call themselves; label -> shape (TA:131)
wording: {unit: house, plural: houses, ...}   # replaces GroupTour's site-level nouns
features: {library: on, events: on, decisions: on, fund: offered, votes: off, shop: absent}
roles:                      # subset of the type's role catalogue, in display order
  - {key: member, group_role: member}
  - {key: manager, group_role: group_manager}
hat_tree: [...]             # section 4; inert when web3 is off
decision_rules: {everyday: {...}, money: {...}, rule_change: {...}}   # D3, D4-D7 defaults
fund_policy: {allowance: {enabled: false, per_payment: 0, period_limit: 0, period_days: 30}}
```

**New content entity `group_setup`**, one per Group, revisionable (history of every change, who and why), holding: the group reference, `kind`, `template_id` and `template_version` applied, the confirmed values (a snapshot, so a later template edit never changes a live group), feature switches, fund policy (the allowance record), decision method, role display subset, hat map, and an `applied_status` for resume (25.3 D-03: one application per group, resume without duplicate starter pages [S]).

Why an entity and not fields on the group (the `field_group_posts_enabled` precedent): the record needs history, a one-application rule and a snapshot. Fields are acceptable for one boolean, not for this. LANE choice; reason recorded here.

**Module placement (LANE):** a new `localnodes_groups` module (Setup record, template entity, feature registry, FeatureAccess) that works with web3 off and consensus absent. C253 D-03 puts "application storage" in the same new module as consensus rounds; this file recommends splitting them because the Setup record is needed by sites that never run consensus rounds and by K2/K3 alike. This is lead text, not an owner ruling, so the lane lead can rule it.

**Community template vs group template (AS A7, medium confidence):** keep the community template thin (names groups, their group template, site defaults), as proposed at TA:87 [S]. It is not recorded that his "agree" covered it. Moving the per-kind wording out of `GroupTour.php:46-54` into the group template is the one place the split matters; if he wants community templates to carry more (rules, funds, roles), the data moves up a level and the Setup record is unchanged.

**G7 (nesting parked, placed):** no code now. The Setup record is where a `parent` reference would attach; Subgroup (ggroup) is installed on no hub branch (SW [S]) and, as a Group relation, would itself be enabled per type, so K2 multiplies its cost. The alignment of a subgroup tree with a hat tree is open (SW row 15 [S]). Never describe this as "groups can't nest".

**G8:** the template offers shapes and helper questions; the Setup record lets any feature be switched on later by the organizer, so no kind excludes a feature.

**U8:** gentle screen with sane editable defaults plus an advanced path = the template supplies defaults; the confirmation screen edits the Setup record; the advanced path edits the same record (separate everyday, money and rule-change rules). C25 D-06/D-31 "nothing preselected" is overridden by U8 and D6 (house default two-thirds respond, someone agrees, nobody blocks).

**Web3 off:** unchanged. Template entries `fund`/`votes` are shown as unavailable and no hat tree is built.

### 3.5 What changes in existing code under K1

| Component | Change |
|---|---|
| `OrganizerCommands::ensureGroup :412-444` | After creating the group, create its `group_setup` with `kind` from the starting group entry (needs a `kind` key on `groups[]`; today only `repeatable[]` has `kind`). Remove the `flexible_group` literals only if K2 is ruled; under K1 they stay. |
| `localnodes_platform.community_template.*` schema | Add `kind` to starting groups. Raise version. |
| `GroupTour.php:46-54` | Read nouns from the group template instead of a site-level map. |
| `localnodes_platform.install:440-451` | Unchanged under K1. |
| `GuideController.php:171` | Unchanged under K1. |

---

## 4. Area 2: roles

### 4.1 Where roles meet today

```
 Site roles (user.role.*)      Group roles (group.role.{type}-*)         Hats (chain)
 sitemanager, contentmanager,  group_manager (individual, stored on      top hat (Safe), member hat <top>.1,
 administrator                 the membership), member (insider),        proposer hat <top>.2
        │                      outsider, anonymous, verified                  ▲            ▲
        │ global_role           ▲                                             │ queue      │ chain read
        └────────────► insider/outsider roles, admin:true  [V]        MembershipQueue    SignerSync
          (sm-insider etc.: pass every check)                        join/leave/manager  (Safe owner ⇒
                                 │                                    ⇒ member/proposer    proposer hat)
                                 └──── group_membership relation ───► rows, Safe threshold approves
```

- Site roles are mapped into Group roles by config with `admin: true` (section 2.2). That is how a site manager reads a private group today; G1 asks for it to be narrowed (a later build job; this milestone only records that the hat tree must never derive from these roles).
- Join and leave of a membership queue a member-hat row only once the group's voting is ready (`MembershipQueue.php:89-127`, `readyRecord :391-403` [V]); a stored `group_manager` role queues the proposer hat (`managerGained :218`, `managerLost :234` [V]); a Safe owner keeps it from the chain (`SignerSync`, D-28 amendment [S]; `hook_safe_governance_keeps_proposer_role` [V]). C25 D-34 (managers get the proposer hat automatically) and D-28 (owners always wear it) are the two directions in use.
- Rows wait for the organizers' batch; the Safe threshold authorises (C25 D-05 [S]); the host only sponsors the gas.

### 4.2 Source of truth: recommendation

There are three kinds of fact and each gets one source:

| Fact | Source of truth | Mirror | Direction |
|---|---|---|---|
| Who holds a role in a group (intent) | **Drupal Group roles** (membership `group_roles`, insider member role) | Hats | Drupal to chain, through the approval queue |
| Who may sign for a Safe | **Safe owners on chain** (read through `SafeReader`) | Drupal approver lists; proposer hat for owners | chain to Drupal |
| Roles of a connected DAO we did not create (CONN-03, REQ:127) | **The chain** | Drupal display roles | chain to Drupal, read-only |
| Site-wide staff powers | Site roles | never a hat | none: site roles never become on-chain authority (host never an owner, HOST-01 REQ:136) |

Reason: his wish is that hats "match site/Group roles, with display and actions based on them" (AS direction), and a site with web3 off must keep working (A9). If the chain were the source, a site without web3 would have a different role model. A mapping record therefore carries a **direction per entry**: `drupal_to_chain | chain_to_drupal | none`. CONN-03 needs `chain_to_drupal`; created governance uses `drupal_to_chain`. This is the "per-mapping direction" requirement.

### 4.3 Per-kind hat tree: how it is generated

Today the tree is two `createHat` calls and three named fields. The generalisation:

```
group_template.hat_tree:
  - {key: member,   name: "Member",   parent: top, group_role: member,        mode: queue}
  - {key: proposer, name: "Proposer", parent: top, group_role: group_manager, mode: queue, also: safe_owner}
  - {key: treasurer,name: "Treasurer",parent: top, group_role: treasurer,      mode: queue}      # a kind with a treasurer
  - {key: steward,  name: "Steward",  parent: member, group_role: steward,     mode: queue}      # nested level
         ▼ applied once when voting is set up (SetupPlanner), copied into group_setup.hat_map
SetupPlanner.plan():  top hat mint, then createHat for each tree entry in order (HatId packs up to 14 levels), mint to owners as today
SafeGovernance:       top_hat / member_hat / proposer_hat  ──►  hats: map (key => {dotted, uint})    (entity already uses a 'map' field for voting_strategy, SafeGovernance.php:159 [V])
GovernanceMemberChange.change: 5 fixed values ──► (hat_key, action: add|remove)
MembershipQueue:      desired hats for a membership = tree entries whose group_role the membership holds; diff against open rows and chain wear status (existing `wears()` read) ──► queue add/remove rows
```

The queue, the Safe-threshold approval and the chain-read reconciliation already exist and stay. What changes:

| Piece | Today | Change |
|---|---|---|
| `SafeGovernance` fields `top_hat`, `member_hat`, `proposer_hat` (`:112`) | three fixed fields | one `hats` map keyed by role key; `top_hat` stays |
| `SetupPlanner.php:238-239,242,246` | two fixed `createHat`, mint member to all owners, proposer to owners under the rule | loop over tree entries; minting rule per entry (`mode`) |
| `GovernanceMemberChange.php:66-75` | five `change` values | `hat_key` + `action` |
| `MembershipQueue` | member/proposer hard-wired | map-driven diff |
| Snapshot strategy | hat id of the member hat | the voting strategy stays "data" (D39/D15 [S]); the template names which hat votes |

Because the project is pre-launch and deploys fresh (`CLAUDE.md`), these entity changes need no update hook; they are a release of `safe_governance` (our module, published on drupal.org, so a review round is attached to any release).

**Role catalogue under K1:** a role such as "treasurer" has to exist as a Group role config on `flexible_group` to carry permissions. The catalogue is therefore the union of all kinds' roles, and each template names its subset (the UI shows only that subset). This is the cost of K1 stated in 3.2. Under K2 the roles would be per type. A per-group role entity that synthesises permissions is not recommended: it duplicates Group's permission checker.

**Examples (paper, for phase 9):** co-op house (`member`, `manager`=proposer, `treasurer`); market (`vendor` as member, `market_manager`); guild (`member`, `steward`, `proposer`, `moderator`); the 98-hat example he gave is the advanced path of the same mechanism (14 levels already fit in `HatId`). Maker space: member, shop-steward, key-holder (non-chain role, `mode: none`).

**Privacy G1:** the hat tree and role mapping never read `*-insider` or outsider roles. `isManager :178-190` already encodes this and should be carried into the generalised version as a rule with a test.

**Web3 off:** Group roles and site roles work, shape the UI and permissions, and the template's `hat_tree` is simply unused data. No Hats read or write runs. This is the answer to "what holds with web3 off".

**Decision gates:** none new for the owner if K1 holds. If K2 is chosen the role catalogue question disappears and the clone cost appears. Whether the hat tree is allowed to differ per kind beyond member and proposer is his (he called the fixed tree somewhat opinionated); recommend yes, as a template field with the minimal tree as default (C25 D-13 minimal tree = the default, not a limit).

---

## 5. Area 3: per-group features, decisions without a fund, one way to spend

### 5.1 Feature matrix and switch mechanism

| Feature | Where it lives today | Gate today | Per-group switch (recommended) |
|---|---|---|---|
| Library (pages and topics) | `group_node:topic` relation, page types | per type (relation) and permissions | tab visible plus create access via FeatureAccess |
| Events | `group_node:event`; `localnodes_events_calendar` hooks `hook_social_group_flexible_group_content_routes_alter` (`localnodes_events_calendar.module:16` [V]) | per type | same |
| Posts / stream | `field_group_posts_enabled` | per-group field [V] | keep as is |
| Decisions | consensus rounds (not built, `git grep` empty, SW [S]) | n/a | switch plus method |
| Fund | `group_safe_account` relation | type-level relation; routes `group_treasury.*` by Group permission `view group_treasury` etc. [V] | switch hides tab and refuses routes when off |
| Votes | `safe_governance_group` routes `safe_governance_group.votes/setup/...` by permissions `view group votes`, `vote`, `propose`, `manage group voting` [V] | permission per type; needs fund | switch plus a "needs fund" rule |
| Shop, bounty board | not built | n/a | present only if the template lists them (his: a Shop tab on every group is not fine; a fund tab everywhere is) |

**Mechanism (new, in `localnodes_groups`):**

- A **feature registry**: each feature is declared by its owning module (a config entity or plugin: id, label, `requires_web3`, `requires` other features, the route names it owns, the relation plugin id if any). Shop and bounty add themselves without touching core.
- A **FeatureAccess** access check (an `access_check` service, requirement `_group_feature: fund`) added to the routes of each feature by a RouteSubscriber, AND-ed with the contrib route's existing `_custom_access` (the contrib routes use `GovernanceAccess` and `TreasuryAccessControlHandler` [V], which we do not edit). Tabs follow the same check. Creating content in a switched-off feature is refused by a create-access hook on the relationship. The exact Open Social tab alter point and the best create-access hook are [U]: phase-1/3 research flag.
- Switching **off hides, never deletes**. Existing funds, votes and pages stay in the database.
- Switching **on** is an organizer action recorded in the Setup record's history. Fund and Votes can only be turned on when web3 is on; Votes needs a fund unless the decision method is consensus (5.2).
- Open Social already treats a per-group boolean this way (`PostGroupBlock.php:81-83` [V]), so the pattern is native to the platform.

**Why not a type per feature set:** relation plugins make features per type, but a group cannot move type (3.2) and a house that later wants a fund would be stuck unless every type carried the fund plugin anyway, which makes the type distinction pointless for features.

**Web3 off:** fund and votes are "unavailable on this site", not "off"; library, events, decisions, posts work.

### 5.2 Decisions without a fund

There are three decision constructs; only one is built today.

| Construct | Status | Needs a fund/Safe | Notes |
|---|---|---|---|
| Majority vote: Snapshot proposal, `GovernanceProposal` kind `decision` or `payment` | built (alpha3) | Yes: record is per Safe, setup refuses without a fund, info.yml depends on `group_treasury` (section 2.3) | Passes by `PassRule` (quorum plus For > Against); cannot express a consensus block |
| Consensus round (`localnodes_consensus`) | designed (C253 D-03, D-08), not built | No (C253:13: works without a fund or the optional stack) | Six terminal states (D-08 table, C253:35-46 [S]) |
| Human-confirmed meeting report | designed (C253 D-16) | No | Provenance kept distinct from online responses |
| A `decision` node behind an `AcceptedDecisions` service | proposed in `LH/decision-link-CONTEXT.md` D-20 | No | The same file warns a node is weaker than D-13 against staff who hold node bypass |

**Recommendation:**

1. Decisions without a fund = consensus rounds plus meeting reports. This is already the design and needs no new engine.
2. Add one small **DecisionRecords** interface, implemented by each provider (consensus round, passed vote, meeting report), returning: id, group, audience (G3), type (everyday, money, rule change), terminal state, closed time, a stable content hash, and for a money decision the stated amount (D17). Consumers are the spend precondition (5.3), the register, the public record (section 7) and the directory. This is the seam that lets one spend path link to any decision source without the consumers knowing which engine made it. `AcceptedDecisions` from the lead-handoff draft is the right name for the service; storage should be the consensus entities (access handler with no staff bypass, consistent with G1/G2) rather than a `decision` node. LANE choice; reason: privacy.
3. A **majority vote without a fund** would need a database-only majority engine. C253:150,193 [S] explicitly adds none and defers "fundless online majority". Do not build it in this cycle. OWNER/LANE: if a kind (for example a guild with no money) wants votes and no fund, the options are consensus, or a group fund that holds no money but anchors the voting record (cost: a Safe and fee-wallet creation for a group that does not need one). Flag for phase 3.
4. Decoupling `safe_governance` from the fund is high cost: the record is keyed to the Safe+network, the Snapshot space name is registered to the Safe, and the top hat is worn by the Safe (HostPowerCheck's job is to prove those belong to the Safe). Not recommended.

The D1 boundary holds: "a consensus decision records only; money moves by a separate step" and the C253 D-20 test (a planted bridge from a consensus record to the payment pipeline must fail the build) applies to every provider.

**Web3 off:** consensus and meeting reports work (C253:13); responses are unsigned (section 7).

### 5.3 One way to spend

**What exists:** two executors behind a shared builder (2.3 table). The approver path executes when enough signers approve; the voted path executes through the Reality module after a passed vote. Neither stores a decision reference on the approver side. A signer can still pay around a vote on chain until a guard exists (A11, F20, F31), so nothing here may be described as "enforced".

| Option | What it is | Cost | Fit |
|---|---|---|---|
| **S1: one front door, two executors, decision-link precondition (recommended)** | One "Propose a payment" form. The group's decision method and fund state pick the executor: approver signatures, or passed vote (on a voted fund the approver route is refused at site level). Every payment carries a server-checked reference to a decision (or to the allowance). | Medium: one linkage entity, one precondition service, form alter, one new hook in a published contrib module. | Matches F9, F21, F22, F24 and "isn't one just a more better version of another?" |
| S2: voted path only | Retire the approver path | High and wrong: removes the path F31 recommends for first real funds, and voting needs setup, a space and a sponsored registration | Not recommended |
| S3: approver path only, with a decision link; votes become decisions only | Remove Reality execution | Loses the only mechanism on file that makes "only a passed vote moves money" true once a guard lands (GOV-06 direction) | Not recommended; revisit only if the owner drops on-chain vote execution |

Whether the approver path survives at all is the question he asked about having one way to spend. S1 answers "yes, as one executor of one front door". OWNER (AS L8: question file). The two paused money cards fit S1 without being blocked by it (AS L6): voted-fund-refusal becomes the "voted funds refuse the approver executor" rule with the allowance defaulting to off; approver-asset-choice (practice dollars on the approver path, F12) is an executor detail.

**The linkage record (new, `localnodes_spend`, web3 only):** `payment_authorisation`: `{payment (safe_transaction id or governance proposal id), decision provider, decision id, decision revision, stated amount, mode: decision | vote | allowance, reason}`. The revision is locked once anyone approves and a stale revision is refused (`LH/decision-link-CONTEXT.md` D-12 [S], proposed). Several payments on one decision, and what counts as "used", are open owner questions in that draft (D-14, D-16).

**Where the checks run:** at validate, at submit under the existing nonce lock (`TreasuryTransactionProposeForm::submitForm :352` calls `getNextNonce` under the lock [V]), and before send. **The third place has no hook today** (`safe_smart_accounts.api.php` list above). It needs a new hook (for example a payment-precondition hook) in `safe_smart_accounts` or a route access service in `localnodes_web3` on `safe_smart_accounts.api_transaction_execute` (`routing.yml:178-184`). A change in our published contrib module is a release; the diff must stay to what its plan says (`CLAUDE.md`, "moves money"). The form-side fields come from a `hook_form_alter` in our module, not a contrib edit.

**The allowance (F24 as amended, off by default, $0):**

- Lives in `group_setup.fund_policy.allowance`: `{enabled: false, per_payment: 0, period_limit: 0, period_days: 30, reason_required: true}`. A **per-group record**, never a site setting and never a type default. A template may ship it on (his words allow it); suggested values 50, 200, 30 apply only when a group turns it on.
- While off, the fund and payment form render no small-payment parts.
- Turning it on or changing a limit is itself a decision: the service that writes the record requires a rule-change or money decision reference and writes a revision (D3: changing rules is a decision).
- With it off, "refuse every direct payment on a voted fund" (F21) and F24 agree: every payment needs a passed decision or vote.
- The server-side check is not on-chain enforcement. The guard (SignerGuard or an allowance module) is the launch gate (F24, F31); which on-chain mechanism is [U] and a phase-3 research flag. The record stores the policy in plain data so a guard can read it later.

**D17:** a money decision states an amount. The `DecisionRecords` entry for a money decision carries `amount` and asset; the precondition checks the payment against the amount (and cumulative use). No blank checks.

**D1 / consensus boundary:** the link is a reference check (a precondition the server verifies), not a trigger. No decision provider calls into the payment pipeline. The 25.3 planted-bridge test applies to `payment_authorisation`.

**Community-level and authority decisions use the same door:** owner changes on a Safe are `settings_change` call kinds (`CallKind.php:25-26`), so the ladder's "protected authority decisions" (LADDER step 4) reuse the same precondition with `mode: decision` and a rule-change decision type.

**Web3 off:** no fund, no spend. Decisions exist and are recorded; nothing is linked.

---

## 6. Area 4: Community Safe at set-up, handover, fee wallet

### 6.1 Constraints from the register and requirements

- F32 (11-24): created at set-up, organisers as first owners, handed over to the groups later; "No temporary owner remains" must hold at the end, and the host is never an owner (NEST-01, `REQ:99`; HOST-01, `REQ:136`).
- F2, F1: members never pay network fees; no host-sponsored fees (the host cannot afford to sponsor communities). He might have some funds to sponsor gas and AI for the first few pilot communities, but the process cannot depend on him (AS section 1; spending is his).
- A13: who pays creation of the first community-level Safe is not ruled and is his (`td/2026-11-11-practice-round-then-real-fund.md:27,33` [S]). No design here assumes the host pays.
- LADDER: five steps; "It can stop at a step"; ordinary Safe owner changes are one of seven separate powers (T5), never conflated with export ownership (T2) or host powers (T7).

### 6.2 Where the Community Safe lives

| Option | Description | Cost | Notes |
|---|---|---|---|
| **H1 (recommended): the fund of the everyone-group** | The `{site}` group (`everyone: true` in the community templates, `housing_coop.yml`) holds the Community Safe through the existing relation. | Lowest. Reuses `GroupSafeAccount` (cardinality 1), `SponsoredFundCreation` (group-scoped intent, `fundCreation($group_uuid)`), the fund tab, the propose form, `HostPowerCheck`, and the voting stack for community votes. | Needs the generalised hat tree (section 4.3): NEST-02 wants one vote per Group (a Group Safe wears a hat), but the everyone-group's membership would otherwise mint a member hat per person (`MembershipQueue::joined`). The community kind's tree must say "wearers are Group Safes" and the membership queue must not mint person hats there. Single-group sites (`single_house`) have no Group Safe to hand to; they stop at the ladder step that fits (LADDER section 2: "It can stop at a step"). |
| H2: a site-level Safe not tied to a group | New record, new creation path, new relayer intent | Higher: `createFund` and `fundCreation` are keyed by a group uuid (`SelfHostedRelayer.php:406,430` [V]); a non-group intent may not exist in the relayer [U]. New tab, permission model and voting setup. | Only if the everyone-group cannot hold it. |

H1 is a LANE choice with a clear fallback (H2). It is a design recommendation, not a ruling.

### 6.3 Creation and payment

In sponsored mode the community's fee service already pays for fund creation and the organizer never sends a transaction (`SponsoredFundCreation.php:40ff` [V]; refusal text "Set up the fund from your group's page" `DeploymentMode.php`). The Community Safe therefore costs the fee wallet one deployment. The open question is **what funds the fee wallet at first**: the organizer, the community (nothing exists yet), or the host for the first pilots (his word needed). Options to put to him, not decided: (a) the organizer tops up the fee wallet first; (b) the host sponsors the first N pilot communities (his spending, H4); (c) the organizer's own wallet deploys (`require_sponsored_deployment = FALSE`, which F7 allows: he thought both possibilities may be wanted). OWNER (A13).

S9 means every member on a funds-on site has a wallet from the first session, so organiser wallets exist as Safe owners without extra steps. Organisers can be plain EOA owners, which the verifier supports.

### 6.4 The handover, step by step

```
 Step 1  Safe owners: {organiser A}, threshold 1.                    (EOA ECDSA, verifiable today)
 Step 2  add organiser B, threshold 2.                                (settings_change, signed by A; B has a working signing method first - LADDER step 2)
 Step 3  community rules adopted (consensus in the everyone-group)   (decision records; no chain)
 Step 4  owner changes require a linked protected decision           (same precondition as 5.3; site-level only, host can bypass: label "policy only" where true)
 Step 5  Group Safes created for >= 2 groups (each its own fund)
         add Group Safe 1..n as owners; raise threshold; THEN remove organisers one by one
 End     owners = Group Safes only; threshold chosen at set-up; no organiser, no host. HostPowerCheck passes at every step (daily + at each owner change).
```

- Add Group Safes before removing organisers so the threshold is satisfiable at every moment. Removing the last organiser is the first time a **Group Safe must sign**.
- **Gap:** `SignatureVerifier.php:262-277` rejects a v=0 contract signature [V], so a Group Safe cannot act as a Community Safe owner on the approver path today. NEST-01 names the mechanism (nested owner signatures, protocol-kit v8 `SAFE_SIGNATURE` and `buildContractSignature`, `REQ:99`); its behaviour is [U] here and is Phase 28's own research flag (`ROADMAP.md:1126`). The verifier needs a contract-signature branch (EIP-1271 check of the Group Safe's own owners/threshold) before step 5 can complete and before any community spend after handover.
- Every community spend after step 5 is a Group decision first (NEST-02: "decided by a Group proposal, so its members decide, not its signers"), then signed by the Group Safe: this is the spend door of 5.3 with an extra hop.
- **Draft invariants for NEST-01's new text (goes to `V4-NOTES.md`, not edited here):** (1) created at set-up with named organiser owners; (2) host address (`HostPowerCheck::configuredHosts`) is never an owner at any step; (3) after handover every owner is a Group Safe and the organiser wallets have been removed on chain; (4) a community with fewer than two Group Safes may stop at an earlier step and the authority page says which; (5) each owner change links a protected decision.

### 6.5 The fee wallet relationship

- The fee wallet is a key-held wallet in its own container, not a Safe; its key and token are created for every new site (FED:52 [S], `CLAUDE.md`: ready callback carries `relayer_address`; `registerGroup` returns a `relayer` address `SelfHostedRelayer.php:143-170` [V]). It holds a sponsor key, not a fund-owner key (LADDER T7).
- **Refill by decision:** a refill is an ordinary payment from the Community Safe to the fee wallet address through the spend door (5.3), with a stated amount (D17). No new mechanism.
- **Easy top-up of the Community Safe (F32):** needs a deposit view on the fund page. Showing an address or QR to members collides with F13 and W1 (no wallet words on member screens); the look and flow is the owner's (H4). Phase 4 should produce a mockup question, not decide.
- The fee wallet's spend cap is per community today (C25 D-19, D-38: no design may block a later per-group sub-cap, F27 [S]).

**Web3 off:** no Community Safe. The authority page still names organisers, export owner and host (LADDER step 1). Steps 1 and 2 are meaningful as site roles; steps 4 and 5 are not.

---

## 7. Area 5: public consensus record (D18)

### 7.1 Data flow

```
 member ──respond──► consensus_response (append-only history)
        │  optional: sign with sign-in wallet
        │    challenge: SIWE-style message, purpose-bound, single-use nonce  (SignatureSession.php:235 pattern; siwe_login validator [U] for internals)
        │    message binds: decision id, round version, text hash, response, reason hash, time
        ▼
 round reaches a terminal state (agreed | closed_blocked | closed_participation | closed_no_agree | withdrawn | replaced; C253 D-08)
        ▼  (queue worker, same as C253 D-14: cron finalises; ConsensusRoundClosed event)
 RecordBuilder: canonical JSON = {text version(s), frozen roster, method, participation rule, deadline, every response + signature, outcome}
        ▼
 fingerprint = H( canonical record  ||  per-record salt )        # salt stays in the site DB; private groups never publish the record
        ▼  (web3 on only)
 gas_sponsor: new intent  anchorFingerprint(chain, fingerprint, ref)      ──► fee wallet sends ONE transaction per closed decision
        ▼  receipt read server-side (same rule as ExecutionPipeline: "carried_out only when the server reads the receipt")
 record.anchor = {tx hash, block, status: anchored | pending | failed}
        ▼
 anyone holding the record + salt recomputes the fingerprint and compares it to chain; recovers each signer address from the signatures
```

- **Public groups:** the record content is published at the decision's audience (G3); the fingerprint is on chain.
- **Private groups (D18):** only the fingerprint is on chain; the record and the salt stay in the site. A later change shows because the recomputed fingerprint no longer matches. A bare hash of guessable content is not private, hence the salted commitment. (OWNER/phase 5 to confirm; A15 is medium confidence.)
- **Tamper-evidence only starts at anchoring.** Until the transaction is confirmed the record is a database row that staff with database access could change; the UI must say "not yet on the public record" (W4 honesty rule).

### 7.2 New and modified components

| Component | New or modified | Notes |
|---|---|---|
| `localnodes_consensus` (rounds, responses, history, RecordBuilder, `ConsensusRoundClosed` event) | New (25.3 / the build lane) | Core works without web3; no dependency on `siwe_login` (C253:13) |
| `ConsensusSignatureProofInterface` | New, optional seam | Precedent: `ExportSignatureProofInterface` in `localnodes_platform/src/Export/` [V]; implemented in `localnodes_web3` |
| Response signing implementation | New, in `localnodes_web3` | Reuses the SIWE message validator and nonce store as `SignatureSession` does [V]; a purpose-bound message per response; EIP-712 vs EIP-191 is a phase-5 research flag [U] |
| `GasSponsorInterface::anchor*` intent | Modified (our contrib, a release) | Interface is intent-only and never takes a key [V]; add one intent |
| Relayer allowlist for the anchor target | Outside these worktrees [U] | Must be a fixed target and a fixed data shape (a 32-byte value plus a short reference), never a generic "send data anywhere" intent; a generic one would be a hole in the cap logic |
| Anchor medium | Decision needed in phase 5 | Options: calldata to a fixed no-op address; an EAS attestation (Phase 27 plans one schema and a relayer submit path, ATT-01/02 `REQ:94-95`; EAS behaviour [U]); a new registry contract is out (REQ out-of-scope rows `REQ:182,184`; only the GOV-06 handler is approved) |
| Anchor worker and status | New | Queue worker with the same one-final-result retry rule as C253 D-14 |

### 7.3 Costs and leaks to put to the owner, not decide

- **Cost per decision** grows with decisions and is paid by the fee wallet, which is capped per community (C25 D-19 testnet caps; real-money caps are his). Network cost is unpriced (FED:54) and the network is not chosen (F16).
- **Count and timing leak:** a per-community fee wallet issuing one transaction per closed decision shows an observer how many decisions the community closes and when, across all its groups, even for private ones. A daily Merkle batch would reduce the leak but departs from "one fingerprint per closed decision" (D18's words). OWNER.
- **Address linkage:** a public record with signed responses publishes signer wallet addresses. Members are not otherwise listed (DAO-02 lists only opted-in members, `REQ:144`). Whether public-decision signatures publish addresses or only counts and the fingerprint is a public-promise question. OWNER.
- C253 D-13's "no outside-publication path" is overridden by G3 and D18 (AS section 2). The lane keeps the no-staff-bypass access handler because it supports G1/G2, not because of D-13.

**Web3 off (S9: such sites keep password sign-in):** responses are stored unsigned and the record is never anchored. Surfaces say "kept by this site". The record structure is identical, so enabling web3 later can sign new decisions and anchor closed ones going forward; back-signing old responses is not possible.

---

## 8. Area 6: funding rounds with real money (F28)

Status in the register: F28 is that this would be a real-money thing, not a practice-money one (his words, paraphrased); rounds on our own pages are the lead's recommendation, **not ruled**. A16: network not chosen (F16, `NETWORK-CHOICE-1112.md`).

**Findings carried from `QF` (primary-source research on file):** linking out to Octant is not workable for our members (role-gated round creation, own registry, mainnet WETH, half of wallet donations burned, no WaaP support) [S]; no hosted self-serve QF fits 20 to 300 members [S]; the lead's recommendation is to compute QF ourselves (about 20 lines; capital-constrained form) with a fixed USDC pool in the community Safe, member donations from our pages and one batch payout from the Safe (`QF:13,148` [S]). The row "Sponsored by us on mainnet" (`QF:41`) reads against F2 and is not adopted: fees come from the community fee wallet.

**Data flow:**

```
 round proposed ─► money decision (stated pool amount, D17) ─► pool funded in the Community Safe (or a group fund, F28 todo)
 round opens: group entries (each group's fund address) on OUR page          [funding_round, round_entry entities]
 member contributes (real money from the member's own wallet, member-hat holders only per the todo [S]) ─► ERC-20 transfer to the group's Safe
        fees for the transfer paid by the fee wallet (F1/F2); mechanism for sponsoring a member-signed transfer is [U]
 round closes ─► server computes matches (publishable table) ─► result decision (consensus or vote) ─► payout = Community Safe batch via the spend door (5.3)
```

| Component | New or modified |
|---|---|
| `localnodes_funding` (round, entry, contribution, result entities; calculator; page) | New, web3 only |
| Spend door (5.3) for the payout, with `mode: decision` and amount | Reused |
| MultiSend codec for batch payout | Exists in `safe_governance/src/Codec/MultiSendCodec.php` [V listing]; reuse |
| Contribution sponsorship | New relayer intent [U] |
| Network registry (CHAIN-04) | Reused; the round must read USDC and the network from the registry, no literals |

**Constraints to carry:** no practice money (F28), so a round can never be a member-facing rehearsal; test networks are for developers only. Contributions are on-chain and public by nature, which sits against G1/G2 for the contributor's identity: a look-and-flow and public-promise question for the owner. A round's eligible contributors, collusion handling (match cap, later COCM-style discounting, `QF:9`) and Snapshot QV as an external record are options in `QF`, not decided.

**Dependencies:** Community Safe (section 6, as the pool), spend door (5.3), network choice (F16/F17), decision records (5.2). Cannot be completed on paper without the network, so phase 6 states the dependency instead of guessing.

**Web3 off:** no rounds.

---

## 9. Area 7: directory entry as its own entity or a Group

### 9.1 What a Group brings (all assumptions a directory entry would inherit)

Owner (`uid`), memberships and the creator manager role, the 11 per-type roles, relation plugins (topic, event, fund), the visibility field and per-type view permissions, join methods, affiliation on member profiles, notifications and activity, `manage all groups` powers, the search index for groups, and the group assistant (the platform's core value). A directory entry is none of those: most entries are Listed from public sources with no account on the site, kinds include Book, Tool and Library (`DIR` section C), entries never nest (`DIR:232`), and N3 says claims show "their team", never a person.

### 9.2 Options

| | E1: own entity (recommended) | E2: a Group (a new type or a kind on `flexible_group`) | E3: own entity with an optional Group link |
|---|---|---|---|
| Fits Listed/Claimed/Has-own-site states | Yes (field `state`) | Needs fake owner and membership for unclaimed entries | Yes |
| Pollutes groups, search, assistant, profile lists | No | Yes: about 70 entries (DIR C) appear in group lists, counts and retrieval unless filtered everywhere | No |
| Roles for claimants | Entry-level access from `claimed_by` (org, not a person) | Group roles | Entry-level |
| Own-site entries | Signpost (`own_site`) | A Group for a site it does not host | Signpost, plus a link to the Group when the group is on this site |
| Nesting (DIR constraint 4) | Never nests by design | Group nesting is parked (G7) and would collide | Never nests |
| Cost | One revisioned entity (fields from DIR section D), one claim flow, public list and filters | If a new type: the K2 clone and patch cost (section 3.2) | E1 plus one reference field |

G13 is his (an organisation should not be a kind of topic, but its own entity type or simply a Group), and "Own record versus a Group is his, open." Recommend **E3**: own entity, with an optional `group` reference for entries that describe a group on the same site (for example local groups the hosting garden itself runs). Reason: it pays none of the Group costs, keeps N3's rule structural, and keeps the door open. OWNER.

**What the entry entity needs (new, `localnodes_directory`):** the fields in `DIR` section D (kind, state, about and `about_by`, links, reuse status, last checked, sources, claim proof and date, own site, hidden upstream map), a revision history (each change dated), N1's four-part own-entry rule as editorial guidance, N2's funder filter with a `fund` kind only for a named pot, N3 claim proof by link-back or domain email, N4 credits exactly as printed. Still his: entry states, the hidden draft state (choice 2), the garden's name and whether the garden or a demo network site is first, how upstream MIT files are credited (choice 6).

**Placement:** the directory is a feature of a LocalNodes site (A17, medium), an optional module like web3 (an enable switch; name and mechanism LANE). It works with web3 off. Entries are public content; the group assistant does not retrieve them (they are not group content), and the public search path can include them.

**Web3 off:** unchanged. A claim by a group that publishes a daoURI is one optional proof later; the default proofs need no wallet.

---

## 10. Area 8: sharing public pages between sites (federation, hubs)

### 10.1 What is true (per FED, [S] unless marked)

- Every site has its own Solr and Qdrant; Qdrant has no key and no published port; hosted sites share the embedding model today. `search_api_solr` multisite exists; the hash filter is applied by the querying site, so it prevents accidents, not a misbehaving site. `ai_search` results carry `drupal_entity_id` and the backend loads the local entity and checks access, so **a hub cannot cite another site's vectors without new work on either route** (A18).
- FED-01 (REQ:158): node A's assistant finds and cites node B's public content, discovers B through the daoURI, and what is never shared. FED-03 (REQ:160): nesting across instances, built the way the community layer is built from Groups.

### 10.2 The two routes and what they share

| | A. Hub pull | B. Shared public pair |
|---|---|---|
| Sites publish | A feed of signed-out-readable pages | Write public pages into one shared Solr+Qdrant |
| Hub work | Fetch, copy, prepare with its own model, index locally | Read the pair; results come from another site so they have no local entity |
| New components | Public feed (site); remote page entity with own access handler (hub); fetcher (hub) | Public feed or an indexer push (site); a shared always-on service with per-site write credentials; a result renderer that does not load a local entity (hub) |
| Embedding model | Hub re-embeds every page | Same model assumed; no re-embedding |
| Who runs what | The hub owner (a normal site with the reader on) | A shared service someone owns and pays for, which sits against the agreed line "Nobody owns it, pays for it or sets its rules" (FED:9, G6) |
| Self-hosted and other-model sites | Work | Need their own pair or a connector |
| Withdrawal (public to private) | Gone at the next pull | A delete in a shared store; stale copies possible |

**Key architectural point:** both routes need the same two parts: **(1) a public feed on every site** and **(2) a hub-side representation that passes the access check**. Route A is the minimal set; route B adds a shared store and a different result path. So build the feed first. It is useful by itself (a signpost for the directory's `Has its own site` state) and keeps either route open.

**Recommended build (not ruled; his: pull, shared pair, or both):**

```
 SITE:  public_feed (new route, e.g. a well-known path)  =  list of pages a signed-out visitor can read
        {url, title, updated, license, kind, hash}     built from node access for the anonymous role, never from private indexes
 HUB:   hub_reader (normal site, reader switched on)  ─ fetches lists ─► remote_page entity (public by construction, access handler = allowed)
        └► hub's own search_api index ─► answers cite the source site by name and link
        deletion: a page missing from the next list is deleted
 later: route B = the feed's pages also pushed to a shared pair (an optimisation for hosted sites)
```

**Discovery without web3:** a site names its hubs, a hub names its sites (no central registry, FED lead view). The daoURI is one optional discovery path for sites that have one (FED-01). The hub reading other sites' lists is "how a hub reads other sites", still his (register line 296 [S]).

**What stays outside this milestone (riffs, not rules):** hub ownership (owned by member sites, one vote per site), hub-to-hub search, hubs offering hosting, AT Protocol events. They are noted so the feed does not close them off: the feed format should carry a `kind` so events can be published to an optional AT Protocol adapter later (FED says events first, optional; deletes are weaker there, FED:32).

**Never leaves the site:** anything not readable by a signed-out visitor; private groups; consensus records except the public fingerprint; vectors (A18).

**Web3 off:** federation by feed works fully. The feed, directory and hubs do not need a wallet.

---

## 11. Cross-cutting patterns and anti-patterns

### Pattern 1: template to record, then forget the template
A template is applied once into a Setup record snapshot; the live group reads the record, not the template. Editing a template never changes a live group. Matches `CLAUDE.md` (deploy fresh; no update hooks pre-launch) and C253 D-03.

### Pattern 2: interface at the seam, implementation in the optional module
The platform defines a small interface (`ConsensusSignatureProofInterface`, `DecisionRecords`, `FeatureAccess`); `localnodes_web3` implements it. The precedent already ships (`ExportSignatureProofInterface`). It is how every area keeps the web3-off line true.

### Pattern 3: reference, never trigger
A decision link, a fingerprint and a feed entry are references the server checks. They never call into the payment pipeline (D1; C253 D-20 planted-bridge test; F20: no "enforced" wording until the guard exists).

### Pattern 4: projection with a reconcile loop
Hats mirror Group roles through the existing approval queue and the chain-read check (`wears()`), not through a write-and-hope sync. Chain truth is read for signing and for connected DAOs.

### Anti-pattern 1: a type per kind by default
Fixes a group's kind for life, multiplies patches and config, and still needs the Setup record. Use only for a written structural reason (K3).

### Anti-pattern 2: deriving authority from site roles
Site roles are staff powers, `admin: true` in every group today. Mapping them to hats would put site staff on chain, against the host-never-owner rule. Keep `isManager`'s narrow match.

### Anti-pattern 3: a generic "send this data" relayer intent
The anchor and the contribution sponsor must each be a fixed-target, fixed-shape intent with an allowlist entry; a general one defeats the cap and the allowlist the relayer enforces (C25 D-01, D-09).

### Anti-pattern 4: a feature switch that deletes
Switching a feature off must hide, never delete, or turning a fund tab off loses history.

### Anti-pattern 5: config fixes in the entrypoint or update hooks
`CLAUDE.md` forbids `drush config:set` in `docker/entrypoint.sh` and `hook_update_N()` for config pre-launch. All defaults go in `config/install` or `hook_install()`.

---

## 12. Scaling considerations

| Concern | One house (1 group) | A network (10 to 100 groups, G6) | Many sites and hubs |
|---|---|---|---|
| Setup record and feature checks | one row | one row per group; cache by group cache tag, no per-request template read | n/a |
| Membership queue | trivial | a join storm queues many rows; batch approval already exists (`MembershipBatcher`) | n/a |
| Safes and fee wallet | one fund | up to one fund per group plus the Community Safe; fee wallet cap is per community (a per-group sub-cap is a later option, F27) | n/a |
| Anchoring | few per year | one transaction per closed decision across all groups: cost and the observable count grow | per-community fee wallet each |
| Feed and hub | feed is a list | feed size grows with public pages; paginate and use `updated` | hub work grows as sites x pages (unmeasured, FED); route B moves that cost to a shared store |
| Pricing of a many-group site | n/a | U3, his, deferred | n/a |

First bottleneck: the approval queue and anchoring cost on busy networks. Second: hub re-preparation volume.

---

## 13. Integration points (new vs modified, explicit)

### New components

| Component | Module | Needs web3 | Depends on |
|---|---|---|---|
| `localnodes_group_template` config entity and the template files | `localnodes_groups` | no | none |
| `group_setup` content entity (revisioned) and apply service | `localnodes_groups` | no | template entity |
| Feature registry and `FeatureAccess` (route, tab, create-access) | `localnodes_groups` | no | Setup record |
| `DecisionRecords` interface and `AcceptedDecisions` service | `localnodes_groups` or `localnodes_consensus` (LANE) | no | consensus entities |
| `localnodes_consensus` (rounds, responses, record builder) | new (25.3) | no | Setup record optional |
| `payment_authorisation` entity, `AllowanceCheck`, precondition service | `localnodes_spend` | yes | DecisionRecords, fund policy |
| Role-to-hat map, tree generator | `safe_governance` (release) | yes | Setup record's hat map |
| Contract-signature branch in the verifier | `safe_smart_accounts` (release) | yes | none |
| Anchor intent, anchor worker, response signer | `gas_sponsor` (release), `localnodes_web3` | yes | consensus close event |
| Community Safe creation at set-up | `localnodes_web3` (calls `group_treasury` creation for the everyone-group) | yes | fee wallet funded |
| `localnodes_funding` | new | yes | Community Safe, spend door |
| `localnodes_directory` (`directory_entry`) | new | no | none |
| `public_feed`, `hub_reader`, `remote_page` | new modules | no | none |

### Modified components

| Component | Change | Cite |
|---|---|---|
| `OrganizerCommands` starting-group creation | create a Setup record per group, take `kind` from the template | `:286-347` [V] |
| Community template schema | `kind` on starting groups | `localnodes_platform.schema.yml` [V] |
| `GroupTour` nouns | read from the group template | `GroupTour.php:46-54` [V] |
| `SafeGovernance`, `GovernanceMemberChange`, `SetupPlanner`, `MembershipQueue` | tree generalisation | `SafeGovernance.php:112`, `GovernanceMemberChange.php:66-75`, `SetupPlanner.php:238-246`, `MembershipQueue.php:89-127,178-190` [V] |
| `safe_smart_accounts` execute route or a new hook | pre-send precondition | `safe_smart_accounts.routing.yml:178-184`, `safe_smart_accounts.api.php` [V] |
| `SignatureVerifier` | accept contract signatures | `SignatureVerifier.php:262-277` [V] |
| `social_group_treasury.install` | only if K2: add new types to the loop | `:48` [V] |
| `HostPowerCheck::configuredHosts` | also checked against the Community Safe at each handover step | `HostPowerCheck.php:182,550` [V] |
| Open Social | only if K2: 18 hard-coded sites patched (list in 2.2) | [V] |

### Internal boundaries

| Boundary | Communication | Notes |
|---|---|---|
| `localnodes_groups` to contrib funds and votes | route access requirement and tab alter, no contrib edit | the contrib access handlers stay authoritative; the switch only adds a refusal |
| consensus to web3 | event (`ConsensusRoundClosed`) and the optional proof interface | consensus never imports web3 |
| decision records to spend | reference check | D1; planted-bridge test |
| web3 to relayer | `GasSponsorInterface` intents only | no key crosses; receipt read by the server |
| Setup record to hats | template's `hat_tree` copied into `group_setup.hat_map` at voting setup | one direction, then queue |

---

## 14. Suggested phase order (A1.0 decision records)

Each phase delivers `CONTEXT.md` (assumptions-mode discuss) and `RESEARCH.md`; criteria are paper tests against the six groups (AS L2, brief).

### 14.1 Decision order, with the owner answer that gates each

| Phase | Decision record | Depends on | Owner answer that gates it | Research flags |
|---|---|---|---|---|
| 1 | Kinds, templates, label-to-shape, Setup record, K1/K2/K3 | none | **Group kinds** (question file; his lean toward types); look and wording via a mockup (L9) | Open Social behaviour of a second type (clone spike on paper); tab alter point |
| 2 | Roles and hat tree, source of truth, per-mapping direction | 1 | follows from phase 1; asked only if the design forks (L8) | Hats facts only from on-file code; CONN-03 direction |
| 3 | Features, decisions without a fund, one way to spend, allowance, decision link | 1, 2 | **One way to spend** (question file); amounts per D17; allowance stays $0 | on-chain guard mechanism [U]; pre-send hook design; fundless majority engine (OWNER/LANE) |
| 4 | Community Safe, handover ladder, fee wallet, NEST-01 text | 2, 3 | **A13: who pays first creation** (his yes, spending); F32 already ruled | nested contract signatures [U]; relayer behaviour for a non-group intent [U]; top-up look and flow |
| 5 | Public consensus record | 3, 4 (fee wallet funding) | batch versus one-per-decision, address publication (public promises) | anchor medium (calldata or EAS) [U]; signature format [U] |
| 6 | Funding rounds | 3, 4 | rounds on own pages (not ruled); network (F16) | member-signed transfer sponsorship [U]; network fit |
| 7 | Directory entity | 1 | **G13 own record or Group**; entry states; garden-first | none beyond the owner's list |
| 8 | Federation: feed, hub reader, pull vs shared pair | 7 (directory states), 1 | **pull, shared pair, or both**; AT Protocol; hub ownership are riffs | Qdrant and `ai_search` behaviour for remote entities |
| 9 | End-state paper test and hand-off | all | none | stress cases: anonymous fellowship, tool library, gathering |

Phases 5 and 6 can run in parallel after 4. Phase 7 needs only phase 1 and may start earlier if capacity allows; it is placed after 6 to keep the owner's questions batched and short (H36).

### 14.2 Build-order dependencies for later lanes (separate from the milestone; nothing here is built in A1.0)

```
 B1  localnodes_groups: template entity + group_setup + FeatureAccess        (web3 off; unblocks everything)
 B2  consensus module (25.3) using DecisionRecords                           (web3 off)
 B3  hat-tree generalisation (safe_governance release)                       (needs B1)
 B4  payment_authorisation + precondition hook + allowance record            (needs B1, B2; web3; safe_smart_accounts release; money diff reviewed to its plan)
 B5  contract-signature verification + Community Safe at set-up + HostPowerCheck extended   (needs B3, B4; owner's A13 answer)
 B6  anchor intent + relayer allowlist + response signing                    (needs B2, B5 funding; relayer repo)
 B7  directory entity                                                        (needs B1 for vocabulary; web3 off)
 B8  public feed + hub reader                                                (web3 off; independent of B3-B6)
 B9  funding rounds                                                          (needs B4, B5, network choice)
```

B1, B2, B7 and B8 are the web3-off lane and can ship before any of the web3 work; this ordering keeps sites with funds off complete (A9).

---

## 15. Open owner decisions (consolidated; this file does not decide them)

| # | Question | Options | Recommendation |
|---|---|---|---|
| O1 | Kinds: one type with a record, one type per kind, or hybrid | K1, K2, K3 (section 3) | K1, with K3 as the escape hatch |
| O2 | One way to spend | S1, S2, S3 (section 5.3) | S1 |
| O3 | Who pays to create the first Community Safe (A13) | organiser tops up the fee wallet; host sponsors first pilots (his spending); organiser's wallet deploys | his call; none assumed |
| O4 | Public record: one fingerprint per decision versus daily batch; publishing signer addresses on public decisions | section 7.3 | one per decision (his words) unless he prefers the batch |
| O5 | Rounds on our own pages; network | section 8 | own pages; blocked on F16 |
| O6 | Directory: own record versus Group (G13); entry states; garden first | E1, E2, E3 | E3 |
| O7 | Sharing public pages: pull, shared pair, or both; AT Protocol; hub ownership | section 10 | feed first, pull; the rest are riffs |
| O8 | Fundless groups that want majority votes | consensus, or a no-money fund, or a new engine | consensus |
| O9 | Per-kind hat tree beyond member and proposer | yes as advanced path / no | yes, minimal tree as default |

Lane choices made here, with reasons: module split (`localnodes_groups` separate from consensus); decision storage in consensus entities instead of a node; Community Safe home H1 with H2 as fallback; Setup record as an entity, not fields.

---

## 16. Sources

- Code read this run: `html/modules/custom/localnodes_platform` (`GuideController`, `OrganizerCommands`, `GroupTour`, `FirstLanding`, `localnodes_platform.install/.module`, schema, community templates, `localnodes_web3` info, services, `SignatureSession`, `Web3CheckCommands`); contrib pins `group_treasury 1.0.0-alpha8`, `safe_governance 1.0.0-alpha3`, `safe_smart_accounts 1.0.0-alpha7`, `gas_sponsor eae1283` (all worktrees clean); Open Social 13.1.0 `social_group`, `social_group_flexible_group`, `social_group_invite`, `social_group_request`, `social_post`, `social_course_basic`; Drupal core `ContentEntityBase.php`.
- Planning: `MILESTONE-BRIEF.md`, `MILESTONE-ASSUMPTIONS.md` (section 1 locked), `SOURCES-SWEEP-1124.md`, `v4/REQUIREMENTS.md`, `25.3-CONTEXT.md`, `25-CONTEXT.md`, `COMMUNITY-LADDER-1112.md`, `regen-1124/{federation-and-hubs,qf-round-options,owner-rulings-1124,directory-skeleton}.md`, `PROJECT.md`, `CLAUDE.md`.
- Lead handoff (outside the repo): `architecture-for-all-group-kinds.md`, `community-safe-at-setup.md`, `decision-link-CONTEXT.md`, `MEETUP-DEFAULTS-1120.md`.
- Not available here, so [U]: the relayer repo (`gas-sponsor-relayer`), `siwe_login` source, Hats, EAS, Safe module, protocol-kit and Snapshot behaviours beyond what the on-file notes and requirements state, the runtime behaviour of any second group type, and which Open Social hook is the right tab alter point.

---
*Architecture research for: A1.0 "Architecture for every kind of group" (LocalNodes)*
*Researched: 2026-11-24*
