# Phase 1: Kinds, templates and the group record - Context

**Gathered:** 2026-11-24 (assumptions mode; no person present: the lane lead decided each gate and recorded the reason, H6/H37)
**Status:** Ready for planning (decision-record and hand-off work only; no product code)

<domain>
## Phase Boundary

Fix how any kind of group is modelled, what a group template and a community template carry, how any label an organiser uses maps onto a shape, and where nesting, a change of kind and moving a group to another site would attach, so phases 2 to 9 build on one model. Requirements KIND-01..05 (`../../REQUIREMENTS.md`). Roles detail is phase 2; feature switches and money are phase 3; the directory's organisation record is phase 7.

Owner rulings in force (quoted in `../../MILESTONE-ASSUMPTIONS.md` §1, never open): G1, G3, G6, G7, G8, U2, U8, U11, W8, W12, E2, D3, D4, D6, D7, F24 (amended), X5. G13 belongs to phase 7.
</domain>

<decisions>
## Implementation Decisions

### Kinds model and the group set-up record
- **D-01 (working assumption under H37, owner gate ARCH-05):** Every kind of group is one Open Social `flexible_group`; the kind is data on each group, not a Drupal group type. A separate type is allowed only with a written structural reason (a permission set no subset of the shared role catalogue can express), and that reason must include re-running the G1 narrowing and extending the private-group tests (K3 escape). Costs counted from code: 12 non-test files and 5 yml files in our modules name `flexible_group` (`GuideController.php:171` is the one comparison; `OrganizerCommands.php:293,314,412-444,434`; `localnodes_platform.install:172,220,227,240,436-451`); `social_group_treasury.install:48`; 18 hard-coded sites in 12 Open Social files; about 50 config files and 11 roles per extra type; a group's type can never change (core `ContentEntityBase.php:1448-1460`, bundle read-only). **If he chooses a type per kind:** the set-up record is still needed; each kind adds the costs above; kind changes become "new group and move everything".
- **D-02 (kept by the chief 11-24, late: own module, separate from consensus; p253-templates told):** The set-up record is its own revisioned record, one per group, not fields on the group, in a new storage module enabled at fresh install, separate from `localnodes_consensus`. It holds kind, template id and version, the applied snapshot (what the template set and what the organiser changed on the gentle screen), feature switches, roles shown, the role-token map, apply/resume status, and the marker "community-wide group and Community Safe home". Open Social's `field_group_type` term may display the label but never holds the kind. Reason: D3 needs history; the Community Safe home must be marked by data (BUILD-GUIDANCE §4), not "lowest group id" (`GuideController.php:177-190`).
- **D-02a (reconciled with what p253 built 11-24, branch `p253-templates` R-04; lane decision):** each live value has one owning record, and the set-up record never keeps a second copy of a live rule. The **decision rules** (method, quorum, threshold, response period per everyday, money and rule-change type, D3/D6/D7) live in p253's per-group decision-rules record in `localnodes_consensus`, where a rule change is itself a decision. The **small-payment allowance** lives in the per-group allowance record owned by the fund-state module (BUILD-GUIDANCE §2). The set-up record seeds both from the template at application, keeps the applied snapshot for history and template previews (D-06, D-14), and links to them. Reason: two live copies of a rule drift (PITFALLS K5); p253 already owns the decision-rules record and lane p39 the allowance. **p253 R-12 (branch `p253-templates`, 11-24) agrees:** module `localnodes_group_setup`, snapshot immutable and "never read as live values". Its field list lacks the live values this record owns (wording, feature switches, roles shown, role-token map); those are separate live fields, never in the snapshot (BUILD-GUIDANCE §7). `25.3-02-PLAN.md` still puts `TemplateApplication` in `localnodes_consensus`; R-12 supersedes it (V4-NOTES).
- **D-03:** With `WEB3_ENABLED=false`, the set-up record and templates work unchanged; fund, votes, allowance and role-token entries show as "not available on this site", never as "off"; nothing errors (A9).

### Group templates and community templates
- **D-04:** A **group template** is a new versioned config entity in `config/install` (what `house_v1` names today). It carries: kind and label; per-kind wording (unit noun, audience words, section names such as "Guides"); features as on, offered or absent; roles shown as a subset of one shared catalogue (phase 2); decision rules as everyday, money and rule-change defaults (D3, D6, D4); allowance off at $0, with a template allowed to ship it on (F24); starting audience as three settings (group visibility, join method, item default always group-only per G3); a role-token tree that does nothing with web3 off.
- **D-05:** A **community template** stays a thin recipe: starting groups (each with a `kind` and a group template), kinds that may be added later, and a few site defaults; tour nouns move from community level to group templates. The record includes a table giving each setting exactly one owning level (site, community template, group template, group). Recorded as the lane's design, not as his ruling (A7 is "not ruled by him", `todo 2026-11-12-umbrella-community-and-market.md:22`).
- **D-06:** Template changes never reach a live group. On application, rules, switches, audience and wording are copied into the set-up record; helper questions and starter outlines are suggestions and are not stored. Afterwards rules change only by a group decision (D3, F24), wording only by the organiser with history. A new template version is offered as a preview to accept item by item, never reapplied automatically (C253 D-03). Pre-launch, a fresh deploy carries template changes; after launch, the CLAUDE.md "After launch" routes.
- **D-07:** The community template is applied once at install from the invite's suggestion (today's route). Group templates are applied inside the live site by that group's manager on one gentle confirmation screen with "Change details" (U8, U11, C253 D-02). The advanced path edits the same set-up record: separate everyday, money and rule-change rules (D3) and quorum and threshold (D7). C25 D-06/D-31 "Nothing is preselected" is overridden by U8. `group_permissions` is not the advanced path unless spike S2 passes.

### Labels, shapes and wording
- **D-08:** Labels map on two axes. **Community shape:** S (one group, one site), N (a network: a common group plus unit groups) or W (one organisation with working groups) → picks the community template. **Group shape:** one of five bundles (private home, open circle, storefront, work guild, public project) or a real "something else" plain group → picks the group template. The record reuses `.planning/gtm/package/COMMUNITY-LABELS-TO-SHAPES-1112.md` (40 rows; orchestrator's reading, not his ruling) and adds meetup network with chapters, giving project, community gathering (E2) and anonymous fellowship (W19, stress case). A new label maps to existing shapes, or a new shape needs a written lane decision. No exclusions (G8); fraternity houses stay absent (W12).
- **D-09:** Per-kind wording lives in the group template and is copied into the set-up record, replacing the site-wide noun map in `GroupTour.php:45-54,145-149` (which lacks `single_house`). Until he answers the mockup, new surfaces use neutral words: "This group only" and "Whole community". Lane recommendation for the mockup: per-kind nouns from the template with "group" as fallback, editable on the gentle screen. No exclusion words, no chain words (W1). Interim market noun: "vendor" (code and `market.yml`); "Stall" goes into the mockup as the alternative.
- **D-10 (owner's look and flow, KIND-05):** The mockup is wording only, three frames: the audience choice on a document or decision form (in a house, a vendor, a group with no noun); the tour's first line; the "Add a ___" link. The gentle set-up screen and label picker are not in it.

### Privacy, nesting, change of kind, moving site
- **D-11:** No privacy check reads the kind; group visibility and item audience decide. The record specifies one "may this account read this group's item" service used by the access hook, the node query alter, the report audience check and the assistant's filter, refusing by default any group type it does not know. Reason: today three deciders disagree (`localnodes_platform.module:191-202` and `QueryAccess/PrivateHouseQuerySubscriber.php:62-78` let an unknown type through; `localnodes_import/src/Service/ReportAudience.php:161-185` fails closed), and G1's narrowing (`localnodes_platform.install:117-145`) is a point-in-time sweep keyed by global role: it re-runs from `hook_modules_installed` (`localnodes_platform.module:714-719`), but a role or permission added any other way is not caught (corrected by `01-RESEARCH.md` C2/C3; Open Social's own check allows a non-flexible type, `FlexibleGroupContentAccessCheck.php:79-83`).
- **D-12:** "Private" in a template is three settings. A house starts at `community` visibility, invitation or request joining, group-only items (C253 D-17). `members` visibility ("Group members only (secret)") is an opt-in for a group whose existence must be hidden (G11); the record states that a secret group cannot hold G3 "Whole community" items, because the guard adds members-only to every item in it (`localnodes_platform.module:193-194`). **Owner ruling 11-24, late (via the chief; register row to follow):** every proposal and decision carries the same visibility choice as other group content (public, community or group), limited to what its group allows, with the group's usual default. His question, paraphrased: is that not something each piece of content in an open social group already has, a visibility field with the options public, community or group, and is there a reason to lock the visibility config so users cannot choose? So a group's allowed visibilities are the ceiling for every item in it, decisions included; 25.3 D-13 (members-only) is replaced.
- **D-13 (G7 parked, attachment point only):** If nesting is ever unparked, the parent link is a group-to-group relation on the one group type (ggroup 2.0.0-rc5 allows `flexible_group` in `flexible_group`; Subgroup 2.1.0 does not). **No `parent` field on the set-up record** (lane choice over ARCHITECTURE §3.4: one source of truth for the tree). The privacy service would read that relation; a parent's roles give no reading of a child's private items by default (G1). Wording never says "groups can't nest".
- **D-14:** A group changes kind by a new version of its set-up record (who, when, why) plus a preview of the new template's defaults, accepted item by item. Adopted rules change only by a group decision (D3, F24); features the new kind lacks are hidden, never deleted; a fund holding money is never switched off. A wording-only relabel is an organiser edit. This extends C253 D-03's "one application per group" (lead text).
- **D-15 (X5):** A group moving to another site keeps its fund (the same Safe re-linked on the same network; nothing moves money or signing power); its set-up record travels in a group-only package so the destination rebuilds kind, rules and features; members are invited, never copied; private items travel encrypted to the receiving site (X3's copy to move); if its fund owns part of the Community Safe, an owner swap comes first (phase 4). **Authorisation (working assumption, owner question ARCH-07 filed 11-24 on the chief's ruling; L16):** a decision of the leaving group under its rule-change rule; the site organiser is notified and cannot block. Reason: X5 (his enthusiasm for panarchy) means a site must not hold a group hostage; the group's own rule-change rule is the D3 route for its biggest decision. If he picks a waiting period (B), add a notice period before the private part is handed over; if he picks a joint decision (C), the move needs the organiser's yes as well; nothing built tonight depends on it.

### Claude's Discretion
- Exact field names of the set-up record and group template entity; the owning-level table's layout; which of the 40 label rows need edits.

### Folded Todos
- `2026-11-20-gentle-defaults-for-kinds.md` (meetup and network kinds become group templates under D-04/D-05; his look at `MEETUP-DEFAULTS-1120.md` still pending).
- `2026-11-12-umbrella-community-and-market.md` (D-05, D-08).
- `2026-11-08-community-recipes-setup-wizards.md` (D-07).
- `2026-11-11-pilot-store-house-group-id.md` (D-02 marker replaces "lowest id").
</decisions>

<canonical_refs>
## Canonical References

**Downstream agents MUST read these before planning or implementing.**

- `.planning/workstreams/architecture/MILESTONE-ASSUMPTIONS.md` — rulings (§1), overrides of lead text (§2), assumptions, lane decisions L1-L14, working assumptions (§4a)
- `.planning/workstreams/architecture/research/ARCHITECTURE.md` §2-3, 11, 13 — kind options, costs, integration points
- `.planning/workstreams/architecture/research/PITFALLS.md` K1-K8 — privacy escape, frozen type, drift, sprawl
- `.planning/workstreams/architecture/research/FEATURES.md` §4-5 — six-group matrix, shape bundles
- `.planning/workstreams/architecture/research/STACK.md` area 1 — Open Social, Group 2.3.2, ggroup/Subgroup
- `.planning/RULINGS-REGISTER.md` rows G1, G3, G6-G8, G11, U2, U8, U11, D3, D4, D6, D7, F24, X3, X5, W1, W8, W12, E2
- `.planning/workstreams/v4/phases/25.3-group-templates/25.3-CONTEXT.md` D-01..D-04, D-17, D-19 (D-05, D-07, D-13 overridden); on branch `p253-templates` (not yet on main) its 11-24 reconciliation rows R-01..R-10, R-04 decision-rules record
- `.planning/workstreams/v4/phases/25.3-group-templates/25.3-TOM-ANSWERS-1112.md` (community shape, TA:71-161)
- `.planning/gtm/package/COMMUNITY-LABELS-TO-SHAPES-1112.md`, `SUBGROUP-FIT-1112.md`, `GROUP-MOVE-PLAN-1112.md`
- `~/Code/localnodes/lead-handoff/MEETUP-DEFAULTS-1120.md`; `~/Code/localnodes/lead-handoff/questions/ARCH-05-group-kinds.md`, `ARCH-07-group-leaves-site-who-decides.md`
- `html/modules/custom/localnodes_platform/config/install/localnodes_platform.community_template.*.yml`; `config/schema/localnodes_platform.schema.yml:17-80`
</canonical_refs>

<code_context>
## Existing Code Insights

### Reusable Assets
- Four community templates on main (housing_coop, market, neighbourhood_association, single_house); `single_house`'s one group is `everyone: true`.
- `OrganizerCommands.php:286-347` creates starting groups and records (never applies) the group template; `:367-390` the invite-to-install route.
- `GroupTour.php:45-54` noun map; `FirstLanding.php:62,245-272` everyone-group ids in site state.
- Open Social `field_group_type` term (cards, filter) and `field_group_posts_enabled` (per-group switch precedent).

### Established Patterns
- Config in module `config/install`; install-time logic in `hook_install()`; no update hooks, no entrypoint config (CLAUDE.md).
- Private-group guard by type list plus `field_flexible_group_visibility` (three deciders, see D-11).

### Integration Points
- `OrganizerCommands::ensureGroup :412-444` (create the set-up record with `kind`), schema `groups[]` (add `kind`, join method), GroupTour (read nouns from the record), the privacy service (D-11) across access hook, query alter, ReportAudience and the assistant filter.
</code_context>

<specifics>
## Specific Ideas

- What he said that frames this phase (paraphrased): the build should consider all possible group types; he asked whether different group types will certainly have different roles; BLDG 61 and STUDIO 24 would be two groups in a Boulder makerspace community (TA:135); he said the further kinds are good (TA:145 kinds).
- Paper test (from the analysis, to be completed in the record): co-op house (`housing_coop`, house, private home, community/invite-or-request/group-only); single house (`single_house`, the house is the everyone-group and the Community Safe home); market vendor (`market`, storefront, public page, request); maker-space studio (needs a makerspace community template; private home plus work guild); meetup chapter (needs the meetup/network kinds, his review pending; public everyone-group, chapters by choice); online guild (no community template yet; work guild, may connect an existing Safe); giving project (public project, updates public, round participation as a page); web3 off: everything except fund, votes, allowance, role tokens and the Community Safe works.
</specifics>

<deferred>
## Deferred Ideas

- Community templates for makerspace, meetup/network, guild and giving project (build lanes, after his look at the meetup defaults).
- A group lifecycle (close, archive) for gatherings that end (phase 9 stress case).
- Nesting design (G7 parked).
- Join method in the schema; "Add a ___" shown on screen; fund title per kind ("Group Fund" fixed in group_treasury alpha8) — build-lane items.
- Gap to carry to phase 3: on today's code a web3-off group cannot decide anything (consensus not built, votes need a fund).

### Reviewed Todos (not folded)
- `2026-11-06-explore-codifying-rules-and-hierarchies.md` — rules as data are in D-04; hierarchies stay parked (G7); roles part goes to phase 2.
- `todo.match-phase` keyword matches (assistant actions, model choice) — not in this phase's scope.
</deferred>

---

*Phase: 01-kinds-templates-and-the-group-record*
*Context gathered: 2026-11-24*
