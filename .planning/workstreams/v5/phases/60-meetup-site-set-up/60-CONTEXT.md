# Phase 60: Meetup site set-up - Context

**Gathered:** 2026-11-28
**Status:** Ready for planning

<domain>
## Phase Boundary

A fresh site comes up as a meetup site from two Drupal recipes kept beside Open Social's install profile (base and meetup). Every group created on it starts with a welcome discussion. An optional practice-fund recipe turns on the practice-money stack that already exists. Pressure features (streaks, random rewards, fear-of-missing-out prompts, leaderboards) are off from the first page.

Requirements: SETUP-01, SETUP-02, SETUP-04, SETUP-05. SETUP-03 (the seeded practice sense check) is Phase 65.

Boundary from the roadmap: recipes, defaults and welcome seeding, built on the provisioning and fund code that already exists. Nothing more. The feature settings each later phase needs (event places and calendar wording, report handling, email frequency, export columns) are tuned by that phase, which adds them to the meetup recipe. Phase 60 switches the stock modules on and leaves them working.

</domain>

<decisions>
## Implementation Decisions

Discuss was run by the journey lead. The answers come from the owner's go file, the rulings register, the stock check table and the code, not from a live interview. Each answer names its source.

### Recipes: where they live and how a fresh install applies them
- **D-01:** Three recipes sit in a top-level `recipes/` folder beside the install profile: `localnodes_base`, `localnodes_meetup` (which requires base) and `localnodes_practice_fund`. Source: owner's go file, "Drupal recipes beside Open Social's install profile: base, meetup, later house, optional practice fund"; stock row 56 shows core 10.6.21 applies recipes on an installed `social` site.
- **D-02:** The entrypoint step that enables modules (`docker/entrypoint.sh` line 367, `$DRUSH en localnodes_platform -y`, in the fresh-install block) applies the meetup recipe in its place. Applying a recipe counts as enabling modules, which is infrastructure. Every setting value lives in the recipe files or in a module's `config/install`/`hook_install`, never as a `drush config:set` line or an update hook. After the recipe step, the install reads back the module list and checks the expected modules are on, because a success line is not proof (repo CLAUDE.md; `patches/issues/drush-enable-reports-dependencies-not-installed.md`). If research finds that a recipe cannot run at this point in the install, the fallback is to apply it from `localnodes_platform_install()` through core's recipe runner. The planner records which way it went. — **Reversibility:** reversible — one install step and one hook
- **D-03:** Recipes are applied once, on a fresh install only (stock row 64). A redeploy (`updatedb` + `cr`) never re-applies them, and nothing migrates an existing site (pre-launch; repo CLAUDE.md). The walk's existing-site leg still runs: a site built from main and moved to the new image must come up and serve its pages. It is not expected to gain the new defaults.
- **D-04:** The base recipe installs `localnodes_platform` and leaves its configuration where it is. Existing install defaults are not moved out of the module into recipe config in this phase. This keeps the profile-email default (`social_profile_show_email: false`, set in `localnodes_platform.install`, with `ProfileEmailPrivacyTest`) and every other tested default, and satisfies the privacy todo by not moving them. A test on a site built from the recipes asserts the email default is still false. Source: todo `2026-11-28-stock-profile-email-stays-off-when-defaults-move-to-recipes.md`.
- **D-05:** The meetup recipe switches on the stock modules our install still leaves off (Sol's read of main, `lead-handoff/journey-v5/reconcile-1128/sol-output.md` §2): `social_event_an_enroll`, `social_event_max_enroll`, `social_event_enrolments_export` and `social_content_report`. `social_event_addtocal` is already a dependency of `localnodes_platform` and `localnodes_events`, and its two settings are set by the platform install. `localnodes_events` already serves `/event/{node}/calendar.ics`. Private messages stay off (A6-1128; `MessagesOffByDefaultTest`). It also sets the site-wide email default to a daily digest instead of "Immediately" for the kinds of notice that stock leaves on Immediately (stock row 53). A member's own choice still wins (row 17). The laptop lead ruled this into Phase 60 on 11-28, after the second outside read of the roadmap. It does not tune behaviour that a later requirement owns: the report's "unpublish immediately" setting is Phase 62's, and places, sign-up without an account, the confirmation mail and export columns are Phase 63's. Search needs the Solr service, which the base already wires; stock has no database fallback (row 33). The phase states this dependency, and the fresh-install check confirms that search answers. Source: todo `2026-11-28-stock-modules-and-defaults-the-meetup-needs-switched-on.md`; stock rows 2, 6, 7, 16, 17, 29, 37, 38, 49, 53.
- **D-06:** Every fresh install gets base plus meetup, sign-up sites and demo sites alike (`DEMO_MODULE` still picks the content). No recipe-choice setting is added now; house and other recipes come later (owner's go file; OLD-PHASES 25.3 "base and meetup in Set-up; broader recipes wait").

### Welcome discussion in every new group (SETUP-02)
- **D-07:** Seeded content, not a feature (owner's addition 3). When any group is created, one stock topic, the welcome discussion, is created inside it. This covers every path: the create form, demo content loading and code. The group's creator is its author, so the organiser can edit or delete it like any of their own topics. Its visibility follows the group's own default for new content, so a members-only group's welcome stays inside the group.
- **D-08:** Exactly one welcome per group. The seed records that it ran, so a re-save, a retry or a demo reload does not add a second one. If the organiser deletes the welcome, it is not recreated.
- **D-09:** The seed point is written as a small list of seeds, so Phase 65 can add the practice sense check at the same place without a second hook. Only the welcome is built now.
- **D-10:** The wording is our own, plain and short. It is an invitation to say hello and say what brought you, with no planning words, product names, chain words or pressure. It follows the "plain words for visitors" rule (memory, 11-20). It is a stock topic shown on stock screens, which is no new pattern, so it ships without the owner's look.

### Practice-fund recipe (SETUP-04)
- **D-11:** The practice-fund recipe only switches on what exists today: it installs `localnodes_web3`, which brings the five web3 modules on the Sepolia test network with practice money. It is applied in the existing `WEB3_ENABLED=true` branch of the fresh install (`docker/entrypoint.sh` about line 397, in place of `drush en localnodes_web3`). The redeploy branch (about line 611, "Ensuring localnodes_web3 enabled") keeps its `drush en localnodes_web3` unchanged, because recipes are never applied on a redeploy (D-03). Both branches run when `WEB3_ENABLED=true`, which the provision workflow's `web3: practice` input already sets. The web3 check (`drush localnodes-web3:check`), the ready callback, and the funds-on and funds-off provisioning rules stay exactly as they are. Ruling U14 (new demo sites come up with practice funds on) is not built: the provision workflow still defaults `web3` to off. Phase 60 makes it true for new demo sites. If that needs more than the input's default value (the workflow's key and token steps), that part waits for the read-only money pass.
- **D-12:** Money boundary, which blocks if crossed. The milestone's entry gate (a read-only pass over the money modules) is not on LANDED.md yet. Phase 60 therefore changes no file inside `siwe_login`, `safe_smart_accounts`, `group_treasury`, `safe_governance`, `gas_sponsor` or `localnodes_web3`, and no relayer, key or provisioning-secret code. If the practice-fund plan finds it needs such a change, that plan stops and waits for the gate; the rest of the phase goes ahead. The branch `wip/demo-practice-seed` (7e3fab6f3: untested, unreviewed, adds code inside `localnodes_web3`) is not used in this phase for that reason.
- **D-13:** "A site where it is not turned on offers no funds anywhere" is checked on a funds-off fresh site: `localnodes_web3` and the five modules read back as off, and no fund, wallet or payment link or block shows on the home page, a group page or a profile, signed in as a member and as an organiser.

### Pressure features off (SETUP-05)
- **D-14:** A grep of `html/modules/custom` for leaderboard, streak, gamification and userpoints finds nothing. A wider grep that included "badge" and "points" hit only styles, templates and tests (visual badges and the like), and nobody read those hits as features. Whether stock 13.1.0 carries any ranking or streak block is still to be read on a running stock site in research. SETUP-05 is held by a guard: a test on a site built from the recipes that fails if a named list of pressure modules is enabled, or if a stock block that ranks members or counts a run of activity is placed. The research step reads a running stock site for any such stock block or view ("most active", "top members" and the like); each one found is unplaced by the meetup recipe and added to the guard. The guard has to be shown to fire: enable or place one item and watch the test fail (guard-test skill).
- **D-15:** A person checks criterion 4 on a running site by signing in as a member and opening the home page, a group, an event and a profile. None shows a streak, a points count, a ranking of members, a "you're missing out" or "don't break your streak" prompt, or a random reward.

### Amendments after research (journey lead, 2026-11-28, from 60-RESEARCH.md)
- **D-02a (replaces D-02's mechanism; D-02's rule that every value lives in files stands):** a recipe's `install:` runs the module installer in config-syncing mode (core `RecipeRunner`). That mode skips a module's config entities, its `config/optional` and its alterations, and runs `hook_install` before the recipe's config import. Modules such as `social_content_report` (its install writes report reasons into a vocabulary that does not exist yet) and `localnodes_web3` (its network entities) would break. D-02's fallback (the runner inside `localnodes_platform_install()`) has the same defect. The entrypoint therefore gets one helper, `apply_recipe <name>`:
  1. Read the recipe's own `install:` list.
  2. Run an ordinary `drush en` on that list.
  3. Read the module list back.
  4. Run `drush recipe` for the recipe's config actions.
  5. Mark the step done, so a resumed install skips it.

  `drush en localnodes_platform -y` (line 367) stays. The meetup helper runs after it and before the cache rebuild. The image copies `recipes/` (a new Dockerfile line). The probe proves this path before the phase builds on it. Amended after planning (journey lead, 28 November): the probe needs something to run, so the first plan is a minimal tracer (the recipe files, the Dockerfile line and the helper, on one site), and the second plan is the throwaway-site probe that reads that site back. Nothing past the tracer is built before the probe's verdict. If the probe disproves the research, the tracer and the later plans are revised before anything else is built. — **Reversibility:** reversible — one helper and one Dockerfile line
- **D-11a (replaces D-11's "in place of"):** in the fresh install's `WEB3_ENABLED=true` branch, `apply_recipe localnodes_practice_fund` takes the place of `drush en localnodes_web3`. It still runs an ordinary `drush en localnodes_web3`, so the network entities and every existing check stay as they are. The redeploy branch is untouched. Failure reasons reuse `platform_enable_failed` and `web3_enable_failed`, because the sign-up app's list of failure reasons is closed.
- **D-12a (gate status):** the read-only money pass landed on hub main (bfea34b7e), so the entry gate is met. D-12's boundary still holds for Phase 60's scope: no file changes inside the money modules. `wip/demo-practice-seed` stays out because it is untested, has no plan and is not needed here, not because of the gate. The money pass did not read the provisioning workflow, so U14's plan (D-19) carries its own reads.
- **D-16 (daily default, criterion 6):** the recipe sets `social_swiftmail.settings` `template_frequencies.<id>` to `daily` (one dotted key per id, so sibling entries are never dropped) for every kind a member can change on their own email form, with two exceptions that stay immediate. First, a mention of the member, which Phase 69 lists as an interruption. Second, mail that confirms the member's own act (an event sign-up confirmation; a request of theirs that was approved). Kinds that are not on the member form keep stock's setting, since a member could not change them back. The probe reads the stored settings and the member form, which also explains stock row 53's "19 of 21". Members' own saved choices win (`user_activity_send`; row 17).
- **D-17 (the organiser's draft):** the organiser's existing "Draft: welcome post" (an unpublished sticky topic that `organizer-setup`/`organizer-welcome` makes in the first group, for the organiser's own words) stays as it is, beside the seeded welcome. Members see only the seeded welcome; the draft is the organiser's until they publish it. The two entrypoint calls get `LOCALNODES_DEFER_INDEXING=1` (research F3), so an embedding failure during seeding cannot end them non-zero.
- **D-18 (member export):** `social_event_enrolments_export` brings `social_user_export` in as a dependency. Its permissions are granted to no role beyond what stock grants, and every new permission is classified in `AdministratorPermissions` (research Pitfall 7). Anything it opens to staff only is a launch-gate todo at its rating (A9-1128, A13-1128); it does not stop Phase 60.
- **D-19 (U14, new demo sites with practice funds):** its own plan, last in the phase, with its own gate: tests green (`scripts/ops/tests/provision-workflow.test.sh`, `funds-on-workflow.test.sh`) and Codex twice on its ref, covering the key and token steps. Flipping the `web3` input's default to `practice` is rejected, because sign-up runs that omit the input would silently get funds. The plan resolves the input once in a first step (demo runs: practice; sign-up runs: their own choice, unchanged), and later steps read the resolved value. The funds-on/funds-off rules in the repo CLAUDE.md stay word for word. If it does not close in one fix round, it becomes a todo, and the rest of the phase ships without it.
- **D-20 (reports before Phase 62):** with `social_content_report` on, site managers get stock's report queue before old 49's members-only handling lands. That gap exists only inside members-only groups, so it is a launch-gate todo (A13-1128) and blocks nothing.
- **D-21 (wording):** the welcome topic's title is in Title Case, because it is the topic page's title; its body is in sentence case (W13). It is written for an ordinary neighbour (W1, W2, W5).

- **D-22 (no "Register" before Phase 63's wording; A2-1128):** switching `social_event_an_enroll` on must not put "Register" (or any wording A2-1128 rules out) in front of a signed-out visitor. The probe reads what a signed-out visitor sees on an event with the module on, with the per-event tick off and on. If stock's wording would break A2-1128, the per-event tick stays at stock's default (off): no event offers account-free sign-up until Phase 63's approved Going wording lands. Phase 60 restyles no event screen.
- **D-23 (test sites):** probes and walks use at most two Docker test sites at a time. Each one is deleted when done, and its own networks are removed by name (lane rule of 11-26); never a volume, image, prune or another lane's site. No `.env` is read or printed. The phase gate is the repo's: tests green on the cut, the fresh walk and the existing-site leg (`tests/walk/local.sh`, `tests/walk/existing.sh`), then Codex twice on the same ref with no open HIGH.
- **D-24 (export waits for its rules; journey lead, 2026-11-29, after the review gate):** replaces D-18 and takes `social_event_enrolments_export` out of D-05's list. Codex rated HIGH on both passes (review ref 543f2a5e0): the module pulls in `social_user_export`, whose People-list export gives every column, members-only group names included, to anyone holding `administer users`, so withholding its own permission does not close it. Rulings E8 and E16 put the switch-on and its access rules together, and EVENT-06 is Phase 63's, so Phase 63 switches the module on together with a project-owned restriction and the reviewer's Functional test. The meetup recipe turns on `social_event_an_enroll`, `social_event_max_enroll` and `social_content_report` only, and a recipe-built site is checked to have neither export module and no export action on the People list. The laptop lead's 11-28 ruling of the module list into Phase 60 is changed here for that reason; he is told in the LANDED line.

### Claude's Discretion
- Which module holds the welcome seed (`localnodes_group_setup`, which is already a platform dependency, or a small new module required by the meetup recipe), the exact recipe file layout, and the test kinds (kernel versus functional).
- The welcome topic's exact title and body, within D-10.

### Folded Todos
- `2026-11-28-stock-modules-and-defaults-the-meetup-needs-switched-on.md` (P1, recipes): Phase 60 does the switching on (D-05). The per-feature settings stay with the phases that own them, and the todo stays open until those phases close.
- `2026-11-28-stock-profile-email-stays-off-when-defaults-move-to-recipes.md` (P2, privacy): handled by D-04 plus a recipe-site test.

</decisions>

<canonical_refs>
## Canonical References

**Downstream agents MUST read these before planning or implementing.**

### What the owner decided
- `~/Code/localnodes/lead-handoff/journey-v5/reconcile-1128/sol-output.md` — every requirement against main and the register (read before stock, by the laptop lead's rule of 11-28)
- `.planning/research/REQUIREMENTS-PASS-1128/OWNER-GO-AND-ADDITIONS-1128.md` — the owner's go; wins over everything below
- `.planning/workstreams/v5/ROADMAP.md` §Phase 60 — goal, success criteria, boundary, carries
- `.planning/workstreams/v5/REQUIREMENTS.md` — SETUP-01..05 and the fixed rules
- `.planning/workstreams/v5/OLD-PHASES.md` rows 23 and 25.3 — what is carried
- `.planning/RULINGS-REGISTER.md` rows U11, U14, G6, F13 — recipes inside the site, demo sites with practice funds on, one site per community, no chain words on member screens

### Rulings the prototype must obey (read before stock)
- `.planning/RULINGS-SORTED-1128.md` part 3 ("What the prototype must obey"), § "Across all ten phases" and § "Phase 60": the evening file's recipes, G6, G8, D32 (General/House choice on the group form stays; Save confirms), U8 (gentle, editable defaults), U14 and DC7 (new demos with practice funds), W23 (the "<Community name> Commons" group), DC4, DC5, DC9, W17, U9, U10, and the cross-phase rows W13, H1, H8, R1-1128 and A13-1128
- `.planning/workstreams/v5/phases/60-meetup-site-set-up/60-RESEARCH.md` — the recipe mechanism, the email-frequency config, the seed hook and the pitfalls

### Stock behaviour
- `.planning/research/REQUIREMENTS-PASS-1128/STOCK-CHECK.md` rows 2, 8 (modules switched on for the check), 17, 18, 21, 33, 53, 56, 57, 60, 64
- `~/Code/localnodes/lead-handoff/neon-roadmap-1128/NEON.md` — the second outside read of the roadmap; the laptop lead's rulings on it are folded into ROADMAP.md and REQUIREMENTS.md
- `.planning/todos/pending/2026-11-28-stock-modules-and-defaults-the-meetup-needs-switched-on.md`
- `.planning/todos/pending/2026-11-28-stock-profile-email-stays-off-when-defaults-move-to-recipes.md`

### Install, config and money rules
- `CLAUDE.md` (repo) — config management, entrypoint scope, install and redeploy flow, web3 practice provisioning, "a tool's success line is not proof"
- `docker/entrypoint.sh` — the install block (site:install, enabling modules, the `WEB3_ENABLED` branch, demo loading)
- `patches/issues/drush-enable-reports-dependencies-not-installed.md` — why the module list is read back
- `.planning/LAND-OR-KILL-1128.md` rows `architecture`, `lane/23.1-summaries`, `wip/demo-practice-seed` — starting material folded into Phase 60 (notes only, notes only, and untested and held under D-12)
- `~/Code/localnodes/lead-handoff/chief/RULES-FOR-LANES-1125.md`, `~/Code/localnodes/lead-handoff/chief/R7-1128.md` — standing rules for every lane

</canonical_refs>

<code_context>
## Existing Code Insights

### Reusable Assets
- `localnodes_platform` (`localnodes_platform.install`, `config/install`): every current site default, including the profile-email privacy setting with its test. The base recipe installs it as it is.
- `localnodes_group_setup`: group-template set-up confirmed once by a group manager, with house_v1 starter pages created as members-only topics. Its topic-creation code inside a group is the nearest pattern for the welcome seed. Note the difference: its pages wait for the manager to confirm, while the welcome seeds on create.
- `localnodes_consensus`: installed today as a platform dependency (with `localnodes_proposal_feed`); stays installed as it is, untouched, until the house recipe. House consensus has left this milestone (laptop lead's ruling 6, 11-28).
- `OrganizerCommands` (`localnodes:topic-types`): page types from sign-up. The welcome uses a stock topic type that exists on every site.

### Established Patterns
- Config lives in module `config/install` or `hook_install`; no update hooks; no `config:set` in the entrypoint; no `config/sync`.
- Install steps can be resumed (step markers in the entrypoint). A recipe step has to be safe to run again on a resumed install, or be marked as done.
- Demo content is loaded by `social-demo:add` plugins after the modules are on. Demo groups are created after the seed exists, so they get welcomes too (D-07).

### Integration Points
- `docker/entrypoint.sh` fresh-install block: the module-enablement line becomes the recipe step (D-02), and the `WEB3_ENABLED` branch applies the practice-fund recipe (D-11).
- Group creation: one seed hook (D-07..D-09).

</code_context>

<specifics>
## Specific Ideas

- The ladder for later phases is sense check, then proposal, then outcome (owner's addition 1). The seed list in D-09 is where the practice sense check goes in Phase 65.
- Recognition yes, pressure no (owner's addition 6) is the frame for SETUP-05.

</specifics>

<deferred>
## Deferred Ideas

- House, market and neighbourhood recipes, and a recipe choice at sign-up: later, after the pilot's first rung (owner's go file; U11).
- Moving `localnodes_platform`'s install defaults into recipe config: not in this phase (D-04). If it is done later, the profile-email default moves with its test.
- The practice demo seed (`wip/demo-practice-seed`): waits for the money entry gate and its own plan and read.
- The Open Social 14.0 upgrade: its own issue (owner's go file).

### Reviewed Todos (not folded)
- `2026-11-08-community-recipes-setup-wizards.md`: wizards inside a live site (U11). These are later recipes, not this phase.
- `2026-11-20-gentle-defaults-for-kinds.md`, `2026-11-12-umbrella-community-and-market.md`, `2026-11-12-reserve-fund-from-dues.md`: mention recipes but belong to later rungs or to money work.
- The todo matcher's AI and onboarding-repository matches scored on common words only and are unrelated.

</deferred>

---

*Phase: 60-meetup-site-set-up*
*Context gathered: 2026-11-28*
