# Phase 1: Kinds, templates and the group record - Research

**Researched:** 2026-11-24
**Domain:** Drupal Group 2.3.2 on Open Social 13.1.0; decision-record and hand-off work only (no product code, nothing installed)
**Confidence:** HIGH for the code counts and access facts (read this session); MEDIUM for S2/S3 (modules not installed, from `research/`, not re-read)

Short names: `OS/` = `html/profiles/contrib/social/modules/` and `G/` = `html/modules/contrib/group/`, both read in the installed copy at `/home/dev/orca/workspaces/fresh3-orca/voted-fund-refusal` (HEAD `8d3f4255`; its `composer.json`, `composer.lock` and `patches/` are identical to this branch's, checked with `git diff --stat`, so Open Social 13.1.0, Group 2.3.2 and core 10.6.21 are the same). `P/` = `html/modules/custom/localnodes_platform/` in this worktree. `AS` = `MILESTONE-ASSUMPTIONS.md`, `C253` = 25.3 `CONTEXT.md` on branch `p253-templates`.

<user_constraints>
## User Constraints (from CONTEXT.md)

### Locked Decisions
- **D-01 (working assumption under H37, owner gate ARCH-05):** Every kind of group is one Open Social `flexible_group`; the kind is data on each group, not a Drupal group type. A separate type is allowed only with a written structural reason (a permission set no subset of the shared role catalogue can express), and that reason must include re-running the G1 narrowing and extending the private-group tests (K3 escape). Costs counted from code: 12 non-test files and 5 yml files in our modules name `flexible_group` (`GuideController.php:171` is the one comparison; `OrganizerCommands.php:293,314,412-444,434`; `localnodes_platform.install:172,220,227,240,436-451`); `social_group_treasury.install:48`; 18 hard-coded sites in 12 Open Social files; about 50 config files and 11 roles per extra type; a group's type can never change (core `ContentEntityBase.php:1448-1460`, bundle read-only). **If he chooses a type per kind:** the set-up record is still needed; each kind adds the costs above; kind changes become "new group and move everything".
- **D-02 (kept by the chief 11-24, late: own module, separate from consensus; p253-templates told):** The set-up record is its own revisioned record, one per group, not fields on the group, in a new storage module enabled at fresh install, separate from `localnodes_consensus`. It holds kind, template id and version, the applied snapshot (what the template set and what the organiser changed on the gentle screen), feature switches, roles shown, the role-token map, apply/resume status, and the marker "community-wide group and Community Safe home". Open Social's `field_group_type` term may display the label but never holds the kind. Reason: D3 needs history; the Community Safe home must be marked by data (BUILD-GUIDANCE §4), not "lowest group id" (`GuideController.php:177-190`).
- **D-02a (reconciled with what p253 built 11-24, branch `p253-templates` R-04; lane decision):** each live value has one owning record, and the set-up record never keeps a second copy of a live rule. The **decision rules** (method, quorum, threshold, response period per everyday, money and rule-change type, D3/D6/D7) live in p253's per-group decision-rules record in `localnodes_consensus`, where a rule change is itself a decision. The **small-payment allowance** lives in the per-group allowance record owned by the fund-state module (BUILD-GUIDANCE §2). The set-up record seeds both from the template at application, keeps the applied snapshot for history and template previews (D-06, D-14), and links to them. Reason: two live copies of a rule drift (PITFALLS K5); p253 already owns the decision-rules record and lane p39 the allowance.
- **D-03:** With `WEB3_ENABLED=false`, the set-up record and templates work unchanged; fund, votes, allowance and role-token entries show as "not available on this site", never as "off"; nothing errors (A9).
- **D-04:** A **group template** is a new versioned config entity in `config/install` (what `house_v1` names today). It carries: kind and label; per-kind wording (unit noun, audience words, section names such as "Guides"); features as on, offered or absent; roles shown as a subset of one shared catalogue (phase 2); decision rules as everyday, money and rule-change defaults (D3, D6, D4); allowance off at $0, with a template allowed to ship it on (F24); starting audience as three settings (group visibility, join method, item default always group-only per G3); a role-token tree that does nothing with web3 off.
- **D-05:** A **community template** stays a thin recipe: starting groups (each with a `kind` and a group template), kinds that may be added later, and a few site defaults; tour nouns move from community level to group templates. The record includes a table giving each setting exactly one owning level (site, community template, group template, group). Recorded as the lane's design, not as his ruling (A7 is "not ruled by him", `todo 2026-11-12-umbrella-community-and-market.md:22`).
- **D-06:** Template changes never reach a live group. On application, rules, switches, audience and wording are copied into the set-up record; helper questions and starter outlines are suggestions and are not stored. Afterwards rules change only by a group decision (D3, F24), wording only by the organiser with history. A new template version is offered as a preview to accept item by item, never reapplied automatically (C253 D-03). Pre-launch, a fresh deploy carries template changes; after launch, the CLAUDE.md "After launch" routes.
- **D-07:** The community template is applied once at install from the invite's suggestion (today's route). Group templates are applied inside the live site by that group's manager on one gentle confirmation screen with "Change details" (U8, U11, C253 D-02). The advanced path edits the same set-up record: separate everyday, money and rule-change rules (D3) and quorum and threshold (D7). C25 D-06/D-31 "Nothing is preselected" is overridden by U8. `group_permissions` is not the advanced path unless spike S2 passes.
- **D-08:** Labels map on two axes. **Community shape:** S (one group, one site), N (a network: a common group plus unit groups) or W (one organisation with working groups) → picks the community template. **Group shape:** one of five bundles (private home, open circle, storefront, work guild, public project) or a real "something else" plain group → picks the group template. The record reuses `.planning/gtm/package/COMMUNITY-LABELS-TO-SHAPES-1112.md` (40 rows; orchestrator's reading, not his ruling) and adds meetup network with chapters, giving project, community gathering (E2) and anonymous fellowship (W19, stress case). A new label maps to existing shapes, or a new shape needs a written lane decision. No exclusions (G8); fraternity houses stay absent (W12).
- **D-09:** Per-kind wording lives in the group template and is copied into the set-up record, replacing the site-wide noun map in `GroupTour.php:45-54,145-149` (which lacks `single_house`). Until he answers the mockup, new surfaces use neutral words: "This group only" and "Whole community". Lane recommendation for the mockup: per-kind nouns from the template with "group" as fallback, editable on the gentle screen. No exclusion words, no chain words (W1). Interim market noun: "vendor" (code and `market.yml`); "Stall" goes into the mockup as the alternative.
- **D-10 (owner's look and flow, KIND-05):** The mockup is wording only, three frames: the audience choice on a document or decision form (in a house, a vendor, a group with no noun); the tour's first line; the "Add a ___" link. The gentle set-up screen and label picker are not in it.
- **D-11:** No privacy check reads the kind; group visibility and item audience decide. The record specifies one "may this account read this group's item" service used by the access hook, the node query alter, the report audience check and the assistant's filter, refusing by default any group type it does not know. Reason: today three deciders disagree (`localnodes_platform.module:191-202` and `QueryAccess/PrivateHouseQuerySubscriber.php:62-78` let an unknown type through; `localnodes_import/src/Service/ReportAudience.php:161-185` fails closed), and G1's narrowing (`localnodes_platform.install:117-145`) runs once at install over the roles that exist then.
- **D-12:** "Private" in a template is three settings. A house starts at `community` visibility, invitation or request joining, group-only items (C253 D-17). `members` visibility ("Group members only (secret)") is an opt-in for a group whose existence must be hidden (G11); the record states that a secret group cannot hold G3 "Whole community" items, because the guard adds members-only to every item in it (`localnodes_platform.module:193-194`).
- **D-13 (G7 parked, attachment point only):** If nesting is ever unparked, the parent link is a group-to-group relation on the one group type (ggroup 2.0.0-rc5 allows `flexible_group` in `flexible_group`; Subgroup 2.1.0 does not). **No `parent` field on the set-up record** (lane choice over ARCHITECTURE §3.4: one source of truth for the tree). The privacy service would read that relation; a parent's roles open no child's private items by default (G1). Wording never says "groups can't nest".
- **D-14:** A group changes kind by a new version of its set-up record (who, when, why) plus a preview of the new template's defaults, accepted item by item. Adopted rules change only by a group decision (D3, F24); features the new kind lacks are hidden, never deleted; a fund holding money is never switched off. A wording-only relabel is an organiser edit. This extends C253 D-03's "one application per group" (lead text).
- **D-15 (X5):** A group moving to another site keeps its fund (the same Safe re-linked on the same network; nothing moves money or signing power); its set-up record travels in a group-only package so the destination rebuilds kind, rules and features; members are invited, never copied; private items travel encrypted to the receiving site (X3's copy to move); if its fund owns part of the Community Safe, an owner swap comes first (phase 4). **Authorisation (working assumption, owner question ARCH-07 filed 11-24 on the chief's ruling; L16):** a decision of the leaving group under its rule-change rule; the site organiser is notified and cannot block. Reason: X5 (his enthusiasm for panarchy) means a site must not hold a group hostage; the group's own rule-change rule is the D3 route for its biggest decision. If he picks a waiting period (B), add a notice period before the private part is handed over; if he picks a joint decision (C), the move needs the organiser's yes as well; nothing built tonight depends on it.

### Claude's Discretion
- Exact field names of the set-up record and group template entity; the owning-level table's layout; which of the 40 label rows need edits.

### Deferred Ideas (OUT OF SCOPE)
- Community templates for makerspace, meetup/network, guild and giving project (build lanes, after his look at the meetup defaults).
- A group lifecycle (close, archive) for gatherings that end (phase 9 stress case).
- Nesting design (G7 parked).
- Join method in the schema; "Add a ___" shown on screen; fund title per kind ("Group Fund" fixed in group_treasury alpha8) — build-lane items.
- Gap to carry to phase 3: on today's code a web3-off group cannot decide anything (consensus not built, votes need a fund).
</user_constraints>

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|------------------|
| KIND-01 | How a kind is modelled, costs counted from code, ARCH-05 stated | Recount: 25 hard-coded Open Social sites in 19 files (18 in 12 on member paths); 50 config files and 11 roles per `flexible_group`, 33 files and 11 roles for Open Social's own second type; bundle and relationship `group_type` read-only; three privacy deciders quoted; flags 1-3 below |
| KIND-02 | What group and community templates carry; editable with advanced path (U8) | Owning-level table (draft), live-owner corrections C7/C8, p253 R-04/R-12 reconciliation, S2 card for the advanced path |
| KIND-03 | Label-to-shape mapping, no refusal (G8) | 40 rows plus 8 sign-up labels read; rows to add and rows to edit listed; paper-test rows for the six groups |
| KIND-04 | Nesting attachment (G7), change of kind, moving site (X5) | S3 card; D-14 evidence; `GROUP-MOVE-PLAN-1112.md` facts (export is whole-site today); ARCH-07 consequences |
| KIND-05 | Wording mockup with recommendation | Three frames with the strings that exist today; noun source columns; interim words |
</phase_requirements>

## Summary

Phase 1 needs no new design from research: every decision in CONTEXT stands. Research settled flags 2 and 3 and the tab alter point from code, split flag 1 into what source reading settles and one runtime clone spike (S10, new), and turned S2 and S3 into spike cards for a build lane. Nothing was installed. The installed Open Social 13.1.0 and Group 2.3.2 at `voted-fund-refusal` were read directly.

Eight refinements to CONTEXT wording are listed first. None flips a decision; three change the reason given (C2, C3, C8), and C4/C5 correct earlier research and the p253 plan. The record's plans should carry them as corrections, so the record does not repeat a number or reason that the code does not support.

**Primary recommendation:** write the record around K1 with the K3 escape exactly as D-01, one privacy service that refuses unknown types (D-11), one owner per live value including the Group's own audience fields (C7), and carry S2, S3 and S10 as three spike cards with pass/fail and the working position the record takes until each is run.

## Corrections and refinements to CONTEXT (read before planning)

| # | Where | Finding | Evidence | Effect |
|---|-------|---------|----------|--------|
| C1 | D-01, ARCH-05 file | The "18 sites in 12 files" is confirmed, but a strict count of `'flexible_group'` string literals finds **7 more runtime sites in 7 files** (`social_eda` `EntityReference.php:72` and six event-backfill handlers). Strict count: **25 sites in 19 files**. The 18 are the member-path sites. | flag 2 below | Say "18 on member paths, 25 in all". Raises K2's cost; no decision flips |
| C2 | D-11 reason | G1's narrowing is **not only at install**: `_localnodes_platform_protect_private_groups()` also runs from `hook_modules_installed` (`P/localnodes_platform.module:714-719`). But it is a point-in-time sweep of group roles whose `global_role` is `sitemanager` or `contentmanager` (`P/localnodes_platform.install:137-143`), keyed by global role, not by type, so a role created by config import or the UI after the last module install is not narrowed | quoted below | Decision stands; give this reason instead of "runs once" |
| C3 | D-11 reason | The three deciders disagree on **two** points, and they share a type-independent item clause. Item-level "group-only" private is decided whatever the group type (`module:175,183`; query subscriber `:78ff`; `ReportAudience:162`). Only the group-level test is type-bound (`closed_group`, `secret_group`, visibility `members`). `ReportAudience` also treats `community` as private and falls back to "can an anonymous visitor view the group" (`:173,180`) | quoted below | The service spec must say which of these it keeps; the fail-closed default sits on the group-level test |
| C4 | STACK area 1, `research/STACK.md` | STACK says the landing-tab registry "gates which tabs a group shows". It does not: it lists candidate **default landing tabs** for the group settings form (`GroupLandingTabManager.php:108-165`). Tab visibility follows **route access** (core `LocalTaskManager.php:327-333`) | flag 1 below | Feature switch = route requirement, not the registry |
| C5 | D-02, p253 | `25.3-02-PLAN.md` (last changed 04:46) still puts `TemplateApplication` and `house_v1` in `localnodes_consensus`; C253 R-12 (06:03) moves them to a new module **`localnodes_group_setup`**. No branch has landed code. R-12's field list differs from D-02 (table in "Reconcile with p253") | `git show p253-templates:...` | Use the module name `localnodes_group_setup`; a V4-NOTES item for the chief |
| C6 | D-12 | **G11** (11-20) is a lead decision "under the owner's 11-20 rule that leads decide and record", not his words (register row). Do not quote it as a ruling | `.planning/RULINGS-REGISTER.md:88` | Call it "lane/lead decision G11 (11-20)" |
| C7 | D-04, D-06 | "Starting audience" has **live owners outside the set-up record**: group visibility is the Group's `field_flexible_group_visibility` (set at creation, `OrganizerCommands.php:423-426`) and join method is `field_group_allowed_join_method` (`OS/social_group/social_group.module` `_social_group_get_join_methods`, field storage in `social_group_flexible_group/config/install/field.storage.group.field_group_allowed_join_method.yml`). The third setting, item default, is a constant (G3) | read | Application **writes** these two fields on the Group; the record keeps only a snapshot for history (same rule as D-02a). Otherwise two live copies drift |
| C8 | D-05, D-09 | `GroupTour` uses **three** nouns: `{kind}` (community: "co-op"), `{units}` and `unit` (`GroupTour.php:46-54,76-81,107-109`). D-05's "tour nouns move from community level to group templates" would lose the community noun | read | Keep one community noun on the community template; move `units`/`unit` to the group template |

## Architectural Responsibility Map

| Capability | Primary Tier | Secondary Tier | Rationale |
|------------|-------------|----------------|-----------|
| Group template and community template definitions | Database/Storage (config in `config/install`) | — | Source of truth, deploy fresh (CLAUDE.md) |
| Set-up record (kind, snapshot, switches, marker) | Database/Storage (revisioned content entity) | API/Backend (apply/resume service) | D3 needs history; marker by data |
| "May this account read this item" decision | API/Backend (one service) | Database (query alter) | Four consumers must share one answer (D-11) |
| Feature switch (hide tab, refuse route) | API/Backend (route requirement, own access check) | Frontend server (local task display follows route access) | Core local tasks already follow route access |
| Wording (nouns, audience words) | Frontend server (template strings read from record) | Database | Replaces the site-wide noun map |
| Move package for X5 | API/Backend (group-scoped export, not built) | CDN/Static: n/a | Existing export is whole-site (`GROUP-MOVE-PLAN-1112.md`) |

## Standard Stack

Nothing is installed or added by this phase. The record builds on what is already pinned.

| Library | Version | Purpose | Tag |
|---------|---------|---------|-----|
| Open Social (`goalgorilla/open_social`) | 13.1.0 | The platform; ships `flexible_group` and a second type, `course_basic` | `[VERIFIED: composer.lock]` read this session: `goalgorilla/open_social 13.1.0` |
| Group (`drupal/group`) | 2.3.2 | Group entity, roles, relationships; Open Social requires exactly `'drupal/group': '2.3.2'` | `[VERIFIED: composer.lock require block]` |
| Drupal core | 10.6.21 | End of life 2026-12-09 (cross-cutting risk, phase 9) | `[VERIFIED: composer.lock]`; EOL date from `research/STACK.md`, not re-read |
| `group_permissions` 2.0.0-rc4, `ggroup` 2.0.0-rc5, `subgroup` 2.1.0 | as named | Spike candidates only (S2, S3); not installed anywhere (`ls html/modules/contrib` shows none) | names and versions `[ASSUMED]` from `research/STACK.md`, not re-read |

**Package Legitimacy Audit:** not applicable. This phase installs no package. The three candidate module names above are `[ASSUMED]`; the build lane that runs S2 or S3 must run the legitimacy check and add a `checkpoint:human-verify` before any install.

## Flag settlements

| Flag | Status | Evidence and what the record says |
|------|--------|-----------------------------------|
| 1a. Second type: what source reading settles | **Settled** | below |
| 1b. Second type: runtime behaviour (join, request, invite, posts, profile) | **Handed to a build lane as spike S10** | below |
| 1c. Tab alter point | **Settled** | below |
| 2. Recount of hard-coded sites | **Settled** (C1) | below |
| 3. Group 2.3.2 source vs 4.x docs; can a kind change | **Settled for 2.3.2** (4.x not needed); "no change operation exists" is `[ASSUMED]` | below |
| 4. S2 `group_permissions` | **Handed to a build lane** (card) | below |
| 5. S3 ggroup | **Handed to a build lane** (card) | below |

### Flag 1a. What a second type meets (source read)

- **Hooks exist; seven array defaults sit behind them** `[VERIFIED: OS/social_group/social_group.module:420,456,516,764; social_group_invite.module:402; SocialGroupRequestFormHooks.php:120; social_group_welcome_message.module:56]`, each of the form `$group_types = ['flexible_group'];` then `->alter('social_group_settings', ...)`. Open Social's own second type uses it: `function social_course_basic_social_group_settings_alter(array &$group_types): void { $group_types[] = 'course_basic'; }` `[VERIFIED: OS/features/social_course/modules/social_course_basic/social_course_basic.module:29-31]`. API docs `social_group.api.php:26,378` `[VERIFIED]`.
- **Cost of a type, counted:** `social_group_flexible_group/config/install` = **50 files, 11 `group.role.*`**; `social_course_basic/config/install` = **33 files (14 `group.*`, 11 `field.*`, 8 `core.*`), 11 group roles** `[VERIFIED: ls | wc -l]`. So a second type costs 33 to 50 config files and 11 roles. D-01's "about 50" is the upper figure.
- **Open Social does not enforce visibility for a non-flexible type; it steps aside.** `FlexibleGroupContentAccessCheck::access` applies the `members`/`community` permission test to any bundle with the visibility field (`:63-77`), then: `// Don't interfere if the group isn't a flexible group.` / `if ($type instanceof GroupTypeInterface && $type->id() !== 'flexible_group') { return AccessResult::allowed(); }` `[VERIFIED: social_group_flexible_group/src/Access/FlexibleGroupContentAccessCheck.php:79-83]`; the join check does the same at `FlexibleGroupJoinPermissionAccessCheck.php:58-60`. The anonymous-user and member-role rules after line 83 never run for another type. **Consequence for the record:** a new type's privacy rests entirely on our D-11 service; Open Social is not a backstop. This supports D-11 and the K3 condition "re-run G1 and extend the private-group tests".
- **The 18 sites are not all the same kind** (classified from the read lines; the effect on a new type is inferred from the code, not run): *event-dispatch only* (`social_group_invite.module:884,898,925`, `social_group_request.module:102,290,317`: `if ($group->bundle() === 'flexible_group') { $eda_handler = ...`); *join flows* (`SocialGroupInviteJoin.php:129` `return ['flexible_group'];` used at `:110`, `SocialGroupDirectJoin.php:103`, `SocialGroupRequestFormHooks.php:49,249`); *privacy-adjacent* (`GroupAffiliationWidget.php:361-363` removes `members`-visibility groups from a profile's group list **only** for `flexible_group`; `PostForm.php:199`; `PostAccessControlHandler.php:113`); *cosmetic* (`GroupAddBlock.php:172`, `social_group.module:2818,3006`, `FlexibleGroupContent.php:14`, `CommentGroupContentFormatter.php:168`).
- **G1 note, for the platform lane:** `PostAccessControlHandler.php:113-117` lets `['sitemanager', 'contentmanager', 'administrator']` through for `flexible_group` posts, after `$group->hasPermission('access posts in group', $account)`. G1's narrowing empties the synthetic roles first (`P/localnodes_platform.install:137-143`), so the check should fail before that branch `[ASSUMED: inference, not run]`. A kernel test for it is cheap.

**Spike S10 (new; a clone of a second type, runtime).** *Must show*, on a throwaway site with a probe type cloned from `flexible_group` config (the `course_basic` pattern) and nothing else changed: (1) a non-member and a site manager who is not a member cannot read a `members`-visibility group of the probe type: page, members tab, stream, a group-only page in it, search, and the assistant, with our D-11 service on and with the Open Social access check alone; (2) whether the direct, request and invite join actions appear for the probe type; (3) the profile group list leaks the probe type's secret groups (`GroupAffiliationWidget.php:361`); (4) post visibility options and post access for the probe type; (5) the "add group" block and stream tab. *Pass:* (1) refused everywhere with the service; (2)-(5) recorded as a defect list, each with a patch plan under `patches/` plus a draft in `patches/issues/<name>.md`. *Fail:* any leak in (1) with the service on, which blocks any K3 exception. *Lane:* platform/privacy, after phase 1. *Record assumes meanwhile:* no second type; the K3 escape is documented, not used.

### Flag 1c. The tab alter point (settled)

- Core hides a tab whose route the visitor cannot open: `$access = $this->accessManager->checkNamedRoute($route_name, $route_parameters, $this->account, TRUE);` then `'#access' => $access,` `[VERIFIED: html/core/lib/Drupal/Core/Menu/LocalTaskManager.php:327,333]`. Group tabs are core local tasks on `base_route: entity.group.canonical` (`OS/social_group/social_group.links.task.yml`: Stream, About, Events, Topics, Members). So **a route access requirement is the tab alter point**.
- Open Social's own alter points: `social_group_menu_local_tasks_alter(&$data, $route_name)` `[VERIFIED: social_group.module:1479]` (renames/removes tabs by key) and `hook_social_group_flexible_group_content_routes_alter(array &$content_routes)` `[VERIFIED: social_group_flexible_group.api.php:21]`, which our events calendar already implements (`localnodes_events_calendar.module:16`).
- **Pitfall (verified):** `Route::alterRoutes` does `$route->setRequirement('_custom_access', '\Drupal\social_group_flexible_group\Controller\FlexibleGroupController::access');` on every listed content route `[VERIFIED: social_group_flexible_group/src/Subscriber/Route.php:48-62]`. It **replaces** any `_custom_access`. A feature switch must use its **own requirement key** (an `access_check`-tagged service), not `_custom_access`. Keys AND together.
- The landing-tab registry is not a gate (C4): `getAllGroupManagementTabs` only builds the list of choices, filtered by optional `group_types` and field `conditions` (`GroupLandingTabManager.php:121,126-144`). **Pitfall:** a group whose chosen landing tab is a feature that is later switched off lands on a refused page; the record should say the switch resets the landing tab (a build item).
- Create-access for content in a switched-off feature: the best hook is not read here `[ASSUMED]`; phase 3 / platform lane (research flag already in `ARCHITECTURE.md` 5.1).

### Flag 2. Recount of hard-coded `flexible_group` sites (settled)

Counting rule (reproducible, run in `OS/`): quoted literals only, `*.php` and `*.module`, excluding `/tests/`, `*.api.php`, the `social_group_flexible_group/` module itself and `social_course*`:
`grep -rnE "['\"]flexible_group['\"]" --include=*.php --include=*.module . | grep -v '/tests/' | grep -v '\.api\.php' | grep -v 'social_group_flexible_group/' | grep -v 'social_course'` → **32 lines in 21 files**.
Subtract seven alter-backed array defaults (listed above) and one `@deprecated` docblock (`SocialGroupHelperServiceInterface.php:109`) → **24 literals**, which are the record's 17 literal sites plus 7 more; add `social_group.module:2818` (`'groups_type_flexible_group'`, a view-mode key, no `'flexible_group'` literal) → **25 sites in 19 files** `[VERIFIED: command output this session]`. The 18 in 12 files are each confirmed by reading the line (PostAccessControlHandler 113, PostForm 199, SocialGroupDirectJoin 103, SocialGroupInviteJoin 129, social_group_invite.module 884/898/925, social_group_request.module 102/290/317, SocialGroupRequestFormHooks 49/249, GroupAddBlock 172, social_group.module 2818/3006, GroupAffiliationWidget 361, FlexibleGroupContent 14, CommentGroupContentFormatter 168). The extra seven: `social_eda/src/Types/EntityReference.php:72` (`if ($bundle === 'flexible_group') { return 'group'; }`) and six backfill handlers each with `$query->condition('group_type', 'flexible_group');` (`GroupMembershipRequest{,Accept,Decline}BackfillHandler.php:37`, `GroupMembershipInvite{,Accept,Decline}BackfillHandler.php:37-38`): analytics/event backfill, not member-facing. `CommentGroupContentFormatter.php` is a file we patch (`composer.json` patch "CommentGroupContentFormatter: preserve #comment_type..."); the line 168 is untouched by it.
**Our own code** `[VERIFIED: grep]`: `grep -rIl flexible_group html/modules/custom | wc -l` = 65 files, 273 hits (includes tests); non-test: 12 files + 5 yml (4 demo `group.yml`, `localnodes_events_calendar.info.yml`). Matches D-01. The guard files: `GuideController.php:171` reads `if ($group->getGroupType()->id() !== 'flexible_group') {`.

### Flag 3. Group 2.3.2: can a group's kind change (settled for 2.3.2)

- Bundle is read-only: `->setReadOnly(TRUE);` at `html/core/lib/Drupal/Core/Entity/ContentEntityBase.php:1454` (entity-reference bundle) and `:1460` (string bundle), inside `if ($entity_type->hasKey('bundle')) {` at `:1448` `[VERIFIED: sed/nl read]`. Group declares `"bundle" = "type"` and `bundle_entity_type = "group_type"` (`G/src/Entity/Group.php:59,81`).
- Every relationship (membership, content) also carries the type: `$fields['group_type'] = BaseFieldDefinition::create('entity_reference')->setLabel(t('Group type'))->setSetting('target_type', 'group_type')->setRequired(TRUE)->setReadOnly(TRUE);` `[VERIFIED: G/src/Entity/GroupRelationship.php:417-421]`; relationships are bundled by `group_content_type` (`:71`), and group roles by type (`GroupRole::getGroupTypeId()` `:219-221`, role ids like `flexible_group-group_manager`). So a type change would rewrite the group, every relationship and every role assignment.
- `[ASSUMED]` that 2.3.2 has no supported type-change operation: a grep for change/convert/migrate-type in `G/src` and `group.module` returned nothing, and a web search found only an open "Needs review" feature request, "Ability to change group type after group creation: update all GroupContent types automatically", whose page I could not open `[CITED: drupal.org/project/issues/group list, via web search]`. This is absence evidence; the record says "no supported way", with that tag.
- 4.x docs: not needed. Open Social 13.1.0 requires exactly Group 2.3.2 (`composer.lock`, above), so the 4.x line (relationship renames, Drupal 11) is out of reach until Open Social moves `[CITED: research/STACK.md headline 3, not re-read]`.
- **Group 2.3.2 does not create synthetic (insider/outsider) roles when a type is created:** `GroupType::postSave` only installs enforced plugins (`G/src/Entity/GroupType.php:218-241`). Per-type site-role mirrors such as `flexible_group-sm-insider` (`admin: true`, `OS/.../group.role.flexible_group-sm-insider.yml:12`) come from config the type's module ships, so a new type's module ships its own `admin: true` roles unless we override them. G1 narrowing must then cover them (C2).

### Flag 4. Spike S2 card: `group_permissions` for the advanced path (hand to a build lane)

Project purpose `[CITED: drupal.org/project/group_permissions]`: "use group type permissions as default ones and completely override permissions on the group level". Version and constraints are from `research/STACK.md`, not re-read `[ASSUMED]`.
*Must show* (throwaway site, Open Social 13.1.0 and Group 2.3.2, no patch): (1) installs and enables for `flexible_group` only; (2) the per-group screen works for Open Social's synthetic roles (insider/outsider/member/group_manager), which STACK marks unverified; (3) **G1 holds**: with the install-time narrowing in place, a per-group override that grants a permission to the site-manager synthetic role does not let a site manager read a `members` group (the narrowing edits role config, an override entity sits outside that sweep); (4) who may edit an override, and whether it keeps history, against D3 (changing rules is a decision); (5) where an override is stored (affects the X5 package and fresh install); (6) caches clear on change. *Pass:* the advanced path may add a per-group permission set, which shrinks the K3 cases. *Fail:* the advanced path is the set-up record only (D-07 as written) and a kind that needs a different permission set is a K3 type. *Lane:* platform/privacy, after phase 1. *Record assumes meanwhile:* D-07, `group_permissions` not used.

### Flag 5. Spike S3 card: ggroup, only to place the nesting attachment (hand to a build lane, when G7 unparks)

ggroup 2.0.0-rc5 allowing `flexible_group` inside `flexible_group`, and Subgroup 2.1.0 (a tree stored on the group type) not allowing it, come from `research/STACK.md` area 1 and `SUBGROUP-FIT-1112.md` (source files were not read there either) `[ASSUMED]`; neither module is installed anywhere.
*Must show:* (1) installs on Open Social 13.1.0 and enables a parent-child relation on `flexible_group` without a new type; (2) adding a group as a child creates a relationship, not a field, so D-13's "no `parent` field" holds; (3) **no permission inheritance by default**: a parent's manager and a parent-only member read nothing private in a child (G1); (4) stream, member lists, notifications and the assistant's scope for parent-only members (the assistant collects membership group ids, `PermissionFilterService.php:88-111,164-182` per SUBGROUP-FIT, not re-read); (5) the one-fund-per-group rule (`GroupTreasuryService.php:91`) is unaffected. *Pass:* the attachment point is a group-to-group relation on the one type. *Fail:* the record keeps "a group-to-group relation, mechanism undecided" and never says groups cannot nest (G7). *Lane:* whoever unparks nesting; not tonight.

## Reconcile with p253 and the other lanes (what the record must match)

No lane has landed code: `git grep -E "localnodes_group_setup|localnodes_consensus" <branch> -- html` returns nothing on every local branch (checked this session). `main` already holds the string `group_template` only as a name in the community templates (`P/config/install/...community_template.*.yml`) and in the schema.

| p253 row (branch `p253-templates`, `4308a33f`) | Says | Phase 1 position |
|---|---|---|
| R-04 | per-Group decision-rules record in `localnodes_consensus`; rule change needs an agreed rule-change decision; set-up seeds it | matches D-02a; the record names it as owner of method, quorum, threshold, period |
| R-12 | new module `localnodes_group_setup` owns template definitions, the set-up record (group, `kind`, template id and version, **immutable snapshot "history only, never read as live values"**, generated-content ids, status, community-wide flag, history) and apply/resume; "one group-privacy/eligibility check refuses group types not listed in config by default" | adopt the module name. Differences to settle in the record: R-12 lacks feature switches, roles shown and the role-token map (D-02 has them); R-12 has generated-content ids (D-02 lacks them, needed for resume); R-12's snapshot is never read live, so **wording and switches (read live by the tour and the feature check) must be stored outside the snapshot** as live fields of the record. The decision-rules default "comes from its own config when a Group has no set-up record" |
| R-01 | no new `flexible_group` literal; allowed group types from module config | matches D-11 and the privacy service's allow-list |
| C253 D-03 / plan 02 | "one template application per Group"; `TemplateApplication` entity in `localnodes_consensus` | D-14 extends it (a kind change is a new record version). Plan 02 predates R-12: V4-NOTES item for the chief |
| BUILD-GUIDANCE §7 | if no lane builds the record tonight, nothing waits | unchanged |

Other existing state the record must reconcile `[VERIFIED: read]`: the site state key `localnodes.community_template` (`{id, version, groups:[{group, everyone, group_template}], repeatable}`) is written at `OrganizerCommands.php:339-344` and read for the community-wide group at `FirstLanding.php:62,245-272`; "lowest group id" is only `GuideController.php:177-195`. So a data marker for "community-wide group" **already exists in site state** for the first-landing and tour; D-02's marker should become the single source and the state key a record of what was applied. `ensureGroup` finds a group by type, label and owner (`OrganizerCommands.php:412-417`), so creating the set-up record must be idempotent in the same way. `groups[]` in the schema has no `kind` (only `repeatable[]` does; `P/config/schema/localnodes_platform.schema.yml:17-80`), and the `everyone` group in `housing_coop`, `market` and `neighbourhood_association` has `group_template: null`, so the community-wide group needs a `kind` value of its own (suggest `community`).

## Architecture Patterns

### System architecture (the record's own flow)

```
 invite / sign-up suggestion                       organiser on a live site
        |                                                    |
        v                                                    v
 community template (config)  --names-->  group template (config, versioned)
        |  applied ONCE at install               | applied by the group's manager,
        v                                        v  one gentle screen + "Change details"
 starting groups created -------------->  APPLY (copy, never reference)
                                            |-> Group fields: visibility, join method   (live owner: the Group)
                                            |-> decision-rules record (consensus)       (live owner: p253 R-04)
                                            |-> allowance record (fund-state)           (live owner: allowance module)
                                            '-> SET-UP RECORD (revisioned): kind, template id+version, snapshot,
                                                switches, roles shown, wording, marker, status
 reader asks "may this account read this item?" ---> ONE privacy service ---> refuse unknown group types
   (access hook, query alter, report audience, assistant filter)
 web3 off: record + templates unchanged; fund/votes/allowance/role-token entries say "not available on this site"
```

### Owning-level table (draft for D-05; one owner per setting)

| Setting | Site | Community template | Group template | Live owner after apply |
|---|---|---|---|---|
| Site name, slogan, first-landing join (`localnodes_platform.first_landing`) | owns | | | site config |
| Starting groups, which is community-wide, kinds addable later | | owns (copied at install) | | set-up record (marker) |
| Community noun (`{kind}`: "co-op") | | owns (C8) | | community template |
| Unit nouns (`units`, `unit`), audience words, section names | | | owns | set-up record, editable with history |
| Features on/offered/absent, roles shown | | | owns | set-up record |
| Group visibility, join method | | | owns (default) | **the Group's fields** (C7) |
| Item default | | | constant: group-only (G3) | per item |
| Decision rules | | | owns (default) | **decision-rules record** (R-04) |
| Small-payment allowance (off, $0) | | | owns (default; may ship on, F24) | **allowance record** |
| Role-token tree | | | owns (default) | phase 2 decides (candidate duplicate of `SafeGovernance.php:112` hat fields) |
| Kind label shown on cards | | | owns | `field_group_type` term shows it, never holds it |

### Label to shape (KIND-03 inputs, read)

- `COMMUNITY-LABELS-TO-SHAPES-1112.md`: **40 label rows** (20 network/single pairs) plus an **8-row sign-up label table**; shapes S, N, W; a "Their unit word" column (House, Stall, Makerspace, Team, Guild, ...) is the natural source of per-kind nouns; four helper questions are prompts, "no exclusion rule". It is the orchestrator's reading `[VERIFIED: file read]`. TA:131 says the same ("offered back, not ruled"); TA:145 (he said these are good) covers the further kinds; TA:161 withdraws "a place is not a group" (G8).
- **Add:** meetup network with chapters (unit word "chapter", from `MEETUP-DEFAULTS-1120.md:7-9`), giving project, community gathering (E2), anonymous fellowship (W19). **Edit:** "Farmers' market" unit word is "Stall" but code and `market.yml` say "vendor" (D-09 interim); maker-space rows say unit "Makerspace" where his example is two like groups, BLDG 61 and STUDIO 24 (TA:135), so add a "studio" unit word; "One online guild" S/W unit "Team" vs network "Guild". Five bundles from `FEATURES.md` §4.1 (private home, open circle, storefront, work guild, public project) plus a plain group. Cap the bundles; a new label maps to existing shapes (K5).
- Existing wording on this checkout: `grep` finds no "This house only" / "This group only" / "Whole community" string in `html/modules/custom` outside tests, so the audience words are a design for the 25.3 forms, not live text.

### Paper test (draft rows for the record; each also needs a web3-off row)

| Group | Community template | Kind / group template | Bundle | Starting audience (visibility; join; items) | Web3-off |
|---|---|---|---|---|---|
| co-op house | `housing_coop` (main) | `house` / `house_v1` (named, not applied) | private home | `community`; invitation or request; group-only | record, library, events work; fund, votes, allowance, tokens "not available on this site"; today it cannot decide anything (carry to phase 3) |
| market vendor | `market` (main) | `vendor` (or "stall") / none yet (`group_template: null`) | storefront | `public` page; request; group-only | public page, library, events; no fund |
| maker space studio | none; needs a makerspace template (N shape) | `studio` / none | private home, plus work guild for jobs | `community`; request; group-only | certified-for-X is a non-chain role (phase 2); fund absent |
| meetup chapter | none; waits on his review of `MEETUP-DEFAULTS-1120.md` | `chapter` / none | open circle | chapter `public`; join by choice; group-only; attendee names to chapter members only | events and light decisions work; small fund absent |
| online guild | none | `guild` / none | work guild | `community` or `public`; request; group-only | runs on group roles and consensus; may connect an existing Safe only with web3 on |
| giving project | none | `project` / none | public project | `public` updates; request; group-only | project page and updates; round participation is a page |

Single house: `single_house` (main), kind `house`, `everyone: true`, so the house is the community-wide group and the Community Safe home (BUILD-GUIDANCE §4). Stress cases to note for phase 9 only: gathering (E2, lifecycle gap), tool library (the word "library": per-kind section "Guides"), anonymous fellowship (W19: member list hidden even from members, the one case most likely to need S2 or a K3 type; D18 signatures against anonymity is phase 5/9).

### Wording mockup (KIND-05) inputs

Three frames only (D-10): (1) the audience choice on a document or decision form, shown for a house, a vendor and a group with no noun; (2) the tour's first line, today `"You're in @community. Take a quick look around, then find your other groups."` (`GroupTour.php:98`) and tips using `{kind}` and `{units}`; (3) the "Add a ___" link, today `label: 'Add a house'` / `'Add a vendor'` / `'Add a block'` in the community templates. Interim words: "This group only" / "Whole community"; market noun "vendor", with "Stall" as the alternative. No exclusion words (G8), no chain words (W1). The next free question number is **ARCH-09** (01-05 and 07 exist, 06 is in `questions/closed/`); `~/Code/localnodes/lead-handoff/questions/` is not a git repo.

## Don't Hand-Roll

| Problem | Don't build | Use instead | Why |
|---------|-------------|-------------|-----|
| Hiding a feature's tab | A custom tab list or the landing-tab registry | A route requirement with its own access-check key; core local tasks follow it | `LocalTaskManager.php:327-333` |
| Per-kind permissions | A per-group role entity | The shared role catalogue; per-group override only if S2 passes | duplicates Group's permission checker (ARCHITECTURE §4.3) |
| Private-group decision | Another type list in each consumer | The one service (D-11) with a config allow-list | four consumers, three answers today |
| Config for new defaults | `hook_update_N`, `drush config:set` in the entrypoint | `config/install`, `hook_install()` | CLAUDE.md |
| Changing a group's kind by changing its type | A type-changing script | New version of the set-up record (D-14) | bundle and relationship `group_type` are read-only |

## Common Pitfalls (K1-K8, M4, M5 and what this research adds)

| Id | Where the record handles it | Research note |
|----|----------------------------|---------------|
| K1 type escapes the guard | D-11 service, allow-list default refuse | OS access steps aside for another type (`FlexibleGroupContentAccessCheck.php:79-83`); S10 |
| K2 kind frozen in type | K1 model, D-14 | flag 3 evidence |
| K3 template drift | copy at apply, preview per item (D-06) | record per setting: copied, suggestion, or constant; name the post-launch routes in one line |
| K4 type sprawl | cap types by permission shape | 33 to 50 files per type; 25 sites in 19 files |
| K5 label table grows | small bundle set, "other" is a real shape | 40 rows map to S/N/W; keep bundles at five plus plain |
| K6 two levels hold one setting | owning-level table | C7, C8 |
| K7 rejected opinions in defaults | check `AS` §2 before quoting v4 text | C253 D-05, D-07, D-13 and C25 D-06/D-31 are overridden |
| K8 exclusion or chain words | mockup, plain words | no "not for ..." rows in the wording table |
| M4 demo content in templates | templates carry none | 4 demo `group.yml` name `flexible_group` (`boulder_demo`, `localnodes_demo`, `lanternrow`, `portland_demo`) |
| M5 type id in permission strings | generate from the type id in one place | `P/localnodes_platform.install:172,220,227,240` write `... flexible_group group` literally |
| New: `_custom_access` overwrite | own requirement key | `Route.php:62` |
| New: secret group and "Whole community" | D-12 | `module:193-194` makes every item in a `members` group private |
| New: landing tab pointing to a switched-off feature | switch resets landing tab | `GroupLandingTabManager` |

## Code Examples (record-level contract only; not a build task)

```php
// Illustration for the record. One service, four callers, refuses by default.
// Source of the facts it must keep: P/localnodes_platform.module:175,183,193-194.
interface GroupItemReadPolicy {
  /** TRUE only if the group type is on the configured allow-list AND the
   *  item/group audience lets $account read it; any unknown type: FALSE. */
  public function mayRead(AccountInterface $account, EntityInterface $item): bool;
}
```
Quoted guard lines the service replaces `[VERIFIED: P/localnodes_platform.module:193-194]`: `$private = $private || in_array($group->bundle(), ['closed_group', 'secret_group'], TRUE)` / `|| ($group->hasField('field_flexible_group_visibility') && $group->get('field_flexible_group_visibility')->value === 'members');`. `[VERIFIED: P/src/QueryAccess/PrivateHouseQuerySubscriber.php:68]`: `->condition('private_house.type', ['closed_group', 'secret_group'], 'IN');`. `[VERIFIED: P/localnodes_platform.install:137-142]` G1 sweep: `foreach ($entities->getStorage('group_role')->loadMultiple() as $role) { if (!in_array($role->getGlobalRoleId(), ['sitemanager', 'contentmanager'], TRUE)) continue;`, then `$role->set('admin', FALSE); $role->set('permissions', []);`.

## State of the Art / Runtime State Inventory

Not a rename or migration phase: Runtime State Inventory omitted. Move and kind change (X5, D-14) are designs only. Relevant facts: the existing export is whole-site (`GROUP-MOVE-PLAN-1112.md`: "Group-scoped export needs building"); fund address and network are stored in SQL, but "funds/signing authority: no" move with an export.

## Assumptions Log

| # | Claim | Section | Risk if Wrong |
|---|-------|---------|---------------|
| A1 | Group 2.3.2 has no supported type-change operation (empty grep plus an unopened issue listing) | flag 3 | If one exists, D-14 "new version of the record" could also offer a type swap; D-01 unchanged |
| A2 | Effect of each of the 18 sites on a new type (inferred from reading, not run) | flag 1a | Patch list for a K3 type differs; S10 settles |
| A3 | G1 narrowing empties the synthetic roles before the post-access branch is reached | flag 1a | A site manager could read group posts of a `flexible_group`; cheap kernel test |
| A4 | `group_permissions`, `ggroup`, `subgroup` names, versions and behaviour (not installed, from `research/`) | flags 4, 5 | S2/S3 results differ |
| A5 | Best create-access hook for a switched-off feature | flag 1c | Phase 3 / platform lane picks another |
| A6 | `community` as the `kind` of the community-wide group | Reconcile | Another name; cosmetic |

## Open Questions

1. **R-12 snapshot "never read live" against D-09 wording read from the record.** Decision for the record: wording and switches are live fields of the record, the snapshot is a separate history copy. Recommendation: say so in the field table.
2. **Role-token map owner** (record vs `SafeGovernance` hat fields): phase 2; the record lists it as "owner decided in phase 2".
3. **ARCH-05 and ARCH-07** stay working assumptions (K3, group alone decides); nothing here depends on his answer.

## Environment Availability

| Dependency | Required By | Available | Version | Fallback |
|------------|------------|-----------|---------|----------|
| Installed Open Social + Group source | flag counts | yes, at `voted-fund-refusal` | 13.1.0 / 2.3.2 | none needed |
| Contrib (`ggroup`, `subgroup`, `group_permissions`) | S2, S3 | no | — | spike cards; nothing installed |
| Running Drupal site | S10, S2, S3 | not used | — | build lane |
| `~/Code/localnodes/lead-handoff/questions/` | question and mockup files | yes (not a git repo) | — | — |

## Validation Architecture

Deliverables are documents, so validation is repo-root `grep`/`test`. Set `REC` to the decision-record file (propose `.planning/workstreams/architecture/phases/01-kinds-templates-and-the-group-record/01-DECISION-RECORD.md`). Fixed strings the plans must use, so the greps are deterministic: ruling citation as `ID (MM-DD)`; paper-test table rows begin `| co-op house |`, `| market vendor |`, `| maker space studio |`, `| meetup chapter |`, `| online guild |`, `| giving project |`, and the web3-off rows begin `| <same name>, web3-off |`; requirement ids as `KIND-01` to `KIND-05`.

### Test Framework
| Property | Value |
|----------|-------|
| Framework | shell (`grep`, `perl`, `test`, `git`) |
| Config file | none |
| Quick run command | the checks V1-V6 below |
| Full suite command | V1-V7 |

### Phase Requirements → Test Map
| Req ID | Behavior | Test Type | Automated Command | File Exists? |
|--------|----------|-----------|-------------------|-------------|
| KIND-01..05 | each id referenced | doc | V3 | Wave 0 (record) |
| KIND-03 | six groups plus web3-off rows | doc | V2 | Wave 0 |
| KIND-05 | mockup brief and question file exist | doc | V6 | Wave 0 |
| all | rulings dated, none called open | doc | V1, V4 | Wave 0 |
| all | nothing outside the lane changed | repo | V5 | yes |

```sh
REC=.planning/workstreams/architecture/phases/01-kinds-templates-and-the-group-record/01-DECISION-RECORD.md
# V1 each ruling quoted with its register date (all must print 1 or more)
for p in G1:11-12 G3:11-12 G6:11-12 G7:11-12 G8:11-12 U2:11-11 U8:11-12 U11:11-08 W8:11-05 W12:11-12 E2:11-12 X5:11-12 D3:11-12 F24:11-20; do
  id=${p%%:*}; d=${p##*:}; n=$(grep -cE "\b$id \($d\)" "$REC"); echo "$id ($d): $n"; [ "$n" -ge 1 ] || echo "MISSING $id"; done
# V2 six groups, each with a web3-off row
for g in "co-op house" "market vendor" "maker space studio" "meetup chapter" "online guild" "giving project"; do
  a=$(grep -c "^| $g |" "$REC"); b=$(grep -c "^| $g, web3-off |" "$REC"); echo "$g: $a / $b"; [ "$a" -ge 1 ] && [ "$b" -ge 1 ] || echo "MISSING $g"; done
# V3 requirements referenced
for r in KIND-01 KIND-02 KIND-03 KIND-04 KIND-05; do grep -q "$r" "$REC" && echo "$r ok" || echo "MISSING $r"; done
# V4 no ruled id on a line that also says "open" (strips "Open Social" and "open circle"; must print nothing)
perl -pe 's/Open Social//gi; s/open circle//gi' "$REC" | grep -nE '\b(G1|G3|G6|G7|G8|U2|U8|U11|W8|W12|E2|X5|D3|F24)\b' | grep -niE '\bopen\b'
# V5 scope: nothing outside the lane (BASE = HEAD at lane start, e6b5ecfe); the two untracked files below existed before
BASE=e6b5ecfe
git diff --name-only $BASE HEAD | grep -v '^\.planning/workstreams/architecture/'
git status --porcelain | grep -v '^.. \.planning/workstreams/architecture/' | grep -v '^?? \.planning/workstreams/v4/\.verification-ledger\.json$'
find ~/Code/localnodes/lead-handoff -type f -newer .planning/workstreams/architecture/phases/01-kinds-templates-and-the-group-record/01-CONTEXT.md | grep -v '/lead-handoff/questions/'
# V6 hand-off files exist and name the phase
test -s .planning/workstreams/architecture/V4-NOTES.md && grep -q "localnodes_group_setup" .planning/workstreams/architecture/V4-NOTES.md && echo "v4 note ok"
test -s ~/Code/localnodes/lead-handoff/questions/ARCH-09*.md && echo "mockup question ok"
# V7 the spike cards are in the record
for s in S2 S3 S10; do grep -q "\b$s\b" "$REC" && echo "$s ok" || echo "MISSING $s"; done
```
Each of V4 and V5 must print nothing. I ran the V4 pipeline on planted files this session: a clean file printed nothing (exit 0); lines `G1 (11-12) is still open on one point.` and `X5 (11-12): the authorisation is open (ARCH-07).` were both printed (exit 1); `G13 is open here` printed nothing (word boundary keeps G13 out). The record must therefore say "not yet answered" for owner questions on any line that names a ruled id, and keep `ARCH-07` sentences off X5's line. **Known false positive:** D-13 copied verbatim contains "a parent's roles open no child's private items" with G7 and G1 on the same line, and V4 flags it (run against this file). When the record quotes D-13, reword the verb ("give no read access to") or the line fails V4. V5 was run against the current tree and printed nothing besides this file.

### Sampling Rate
- **Per task commit:** V1-V4 on the record.
- **Per wave merge:** V1-V7.
- **Phase gate:** all green, then a read-through that each ruling quote matches `.planning/RULINGS-REGISTER.md` (G11 is a lead decision, C6).

### Wave 0 Gaps
- [ ] the record file (`01-DECISION-RECORD.md`) with the fixed row labels above
- [ ] mockup brief file and `questions/ARCH-09-*.md`
- [ ] V4-NOTES entry for C5 (p253 plan 02 against R-12)

## Security Domain

`security_enforcement` is not set in `.planning/config.json` (treated as enabled).

| ASVS Category | Applies | Standard Control |
|---------------|---------|------------------|
| V4 Access Control | yes | one read-policy service with an allow-list that refuses unknown types (D-11); feature switch as a route requirement; no site role reads a private group (G1) |
| V5 Input Validation | yes | config schema with constraints for the group template, as `localnodes_platform.community_template.*` does (`Regex`, `Range`, `Choice` in `schema.yml:17-80`) |
| V8 Data Protection | yes | the move package carries private items only encrypted (X3); the set-up record holds no member data |
| V2/V3/V6 | no | no sign-in, session or cryptography design here |

| Threat | STRIDE | Mitigation |
|--------|--------|------------|
| A new group type slips past the privacy guard | Information disclosure | deny by default; S10; tests per type |
| Site role reads a private group via a per-group override | Elevation of privilege | S2 test 3; G1 narrowing re-run on module install |
| Template edit silently changes a live group's rules | Tampering | copy at apply; rules change only by decision (D3) |
| Secret group item shown as "Whole community" | Information disclosure | D-12: a secret group cannot hold such items |

## Sources

### Primary (HIGH, read this session)
- `voted-fund-refusal/html/profiles/contrib/social/modules/...` (`social_group.module`, `social_group.links.task.yml`, `social_group_flexible_group/src/{Access,Subscriber}`, `social_course_basic`, the 18+7 sites), `html/modules/contrib/group/src/Entity/{GroupRelationship,GroupType,GroupRole,Group}.php`, `html/core/lib/Drupal/Core/Entity/ContentEntityBase.php:1448-1460`, `html/core/lib/Drupal/Core/Menu/LocalTaskManager.php:327-333`, `composer.lock` (both worktrees)
- This worktree: `P/localnodes_platform.module:160-204,710-719`, `P/localnodes_platform.install:105-145`, `P/src/QueryAccess/PrivateHouseQuerySubscriber.php:62-80`, `localnodes_import/src/Service/ReportAudience.php:160-185`, `P/src/Drush/Commands/OrganizerCommands.php:286-347,405-445`, `P/src/GroupTour.php`, `P/src/FirstLanding.php`, community templates and schema
- `git show p253-templates:.planning/workstreams/v4/phases/25.3-group-templates/25.3-CONTEXT.md` (R-01..R-12), `25.3-02-PLAN.md`; `.planning/RULINGS-REGISTER.md` rows; `.planning/gtm/package/{COMMUNITY-LABELS-TO-SHAPES,GROUP-MOVE-PLAN,SUBGROUP-FIT}-1112.md`; `~/Code/localnodes/lead-handoff/questions/ARCH-05,ARCH-07`
### Secondary (MEDIUM)
- `[CITED: drupal.org/project/group_permissions]` project purpose; `[CITED: drupal.org/project/issues/group]` open "Needs review" type-change request (web search summary only)
### Tertiary (LOW)
- `research/STACK.md` (S2, S3, ggroup, Subgroup, EOL date), `research/ARCHITECTURE.md` §2-3, 11, 13 (not re-read against code where not stated above)

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH (lock files read)
- Architecture: HIGH for access and counts; MEDIUM for S2/S3 (not installed)
- Pitfalls: HIGH where quoted; A2, A3 are inference

**Research date:** 2026-11-24
**Valid until:** 2026-12-08 (before Open Social or Group move; p253 rows may change tonight)
